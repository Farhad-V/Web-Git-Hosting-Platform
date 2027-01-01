<?php

namespace Tests\Feature\Api\V1;

use App\Exceptions\GitCommandException;
use App\Jobs\RunRepositoryChecks;
use App\Models\PullRequest;
use App\Models\Repository;
use App\Models\RepositoryActionRun;
use App\Models\User;
use App\Services\Git\BranchProtectionService;
use App\Services\Git\GitCommandRunner;
use App\Services\Git\RepositoryBrowserService;
use App\Services\Git\RepositoryMutationLock;
use App\Services\Git\RepositoryRefGeneration;
use App\Services\Git\RepositoryStorageService;
use App\Services\Git\RepositoryWorkflowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class RepositoryWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private string $temporaryRoot;

    private string $storageRoot;

    private string $worktreePath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->temporaryRoot = sys_get_temp_dir()
            .DIRECTORY_SEPARATOR
            .'gitforge-browser-api-tests-'
            .Str::uuid();

        $this->storageRoot = $this->temporaryRoot
            .DIRECTORY_SEPARATOR
            .'storage';

        $this->worktreePath = $this->temporaryRoot
            .DIRECTORY_SEPARATOR
            .'worktree';

        config([
            'git.binary' => 'git',
            'git.timeout_seconds' => 10,
            'git.storage_root' => $this->storageRoot,
            'git.repositories_directory' => 'repositories',
            'git.initial_branch' => 'main',
            'git.browser_max_blob_bytes' => 1048576,
        ]);
    }

    protected function tearDown(): void
    {
        if (
            isset($this->temporaryRoot)
            && File::isDirectory($this->temporaryRoot)
        ) {
            File::deleteDirectory(
                $this->temporaryRoot,
            );
        }

        parent::tearDown();
    }

    private function git(array $arguments): string
    {
        return app(GitCommandRunner::class)->run(operation: 'workflow-test', arguments: $arguments, workingDirectory: $this->worktreePath);
    }

    private function propose(User $owner, Repository $repository): array
    {
        $this->git(['checkout', '-b', 'feature']);
        File::put($this->worktreePath.DIRECTORY_SEPARATOR.'README.md', "Feature content\n");
        $this->git(['add', 'README.md']);
        $this->git(['commit', '-m', 'Feature content']);
        $this->git(['push', 'origin', 'feature']);
        $response = $this->actingAs($owner, 'web')->postJson(route('api.v1.repositories.pulls.store', $repository), ['title' => 'Improve documentation', 'description' => 'A useful change', 'base_branch' => 'main', 'head_branch' => 'feature'])->assertCreated();

        return $response->json('data');
    }

    public function test_owner_can_create_branch_and_change_git_default(): void
    {
        $owner = User::factory()->create();
        $repository = $this->createRepositoryWithHistory($owner);
        $this->actingAs($owner, 'web')->postJson(route('api.v1.repositories.branches.store', $repository), ['name' => 'feature/new-ui', 'source' => 'main'])->assertCreated();
        $this->postJson(route('api.v1.repositories.branches.store', $repository), ['name' => 'feature/new-ui', 'source' => 'main'])->assertConflict();
        $this->patchJson(route('api.v1.repositories.branches.default', $repository), ['name' => 'feature/new-ui'])->assertOk();
        $this->getJson(route('api.v1.repositories.branches', $repository))->assertOk()->assertJsonPath('default_branch', 'feature/new-ui')->assertJsonCount(2, 'data');
        $this->postJson(route('api.v1.repositories.branches.store', $repository), ['name' => '../unsafe', 'source' => 'main'])->assertUnprocessable();
        $this->actingAs(User::factory()->create(), 'web')->postJson(route('api.v1.repositories.branches.store', $repository), ['name' => 'other', 'source' => 'main'])->assertForbidden();
    }

    public function test_pull_request_comparison_discussion_and_real_merge(): void
    {
        $owner = User::factory()->create();
        $repository = $this->createRepositoryWithHistory($owner);
        $pull = $this->propose($owner, $repository);
        $url = route('api.v1.repositories.pulls.show', [$repository, $pull['id']]);
        $comparison = $this->getJson($url)->assertOk()->assertJsonPath('comparison.commit_count', 1)->json('comparison');
        $this->assertStringContainsString('+Feature content', $comparison['diff']);
        $this->postJson(route('api.v1.repositories.pulls.comments.store', [$repository, $pull['id']]), ['body' => 'Ready for review'])->assertCreated();
        $this->getJson(route('api.v1.repositories.pulls.comments', [$repository, $pull['id']]))->assertOk()->assertJsonPath('data.0.body', 'Ready for review');
        $this->postJson(route('api.v1.repositories.pulls.store', $repository), ['title' => 'Duplicate', 'base_branch' => 'main', 'head_branch' => 'feature'])->assertConflict();
        $response = $this->postJson(route('api.v1.repositories.pulls.merge', [$repository, $pull['id']]), ['expected_base' => $comparison['base_commit'], 'expected_head' => $comparison['head_commit']])->assertOk()->assertJsonPath('data.status', 'merged');
        $hash = $response->json('data.merge_commit');
        $commit = app(RepositoryBrowserService::class)->commit($repository, $hash);
        $this->assertSame([$comparison['base_commit'], $comparison['head_commit']], $commit['parents']);
        $this->assertSame($hash, array_column(app(RepositoryBrowserService::class)->branches($repository), 'commit', 'name')['main']);
        $this->patchJson(route('api.v1.repositories.pulls.update', [$repository, $pull['id']]), ['status' => 'open'])->assertConflict();
        // Simulate the database write being interrupted after the Git transaction.
        PullRequest::findOrFail($pull['id'])->update(['status' => 'merging', 'merged_at' => null]);
        $this->getJson($url)->assertOk()->assertJsonPath('data.status', 'merged');
    }

    public function test_contending_merge_cannot_change_refs_and_retry_is_idempotent(): void
    {
        $owner = User::factory()->create();
        $repository = $this->createRepositoryWithHistory($owner);
        $pull = $this->propose($owner, $repository);
        $comparison = $this->getJson(route('api.v1.repositories.pulls.show', [$repository, $pull['id']]))->json('comparison');
        $url = route('api.v1.repositories.pulls.merge', [$repository, $pull['id']]);
        $payload = ['expected_base' => $comparison['base_commit'], 'expected_head' => $comparison['head_commit']];
        $lock = Cache::lock('repository-merge-'.$repository->id, 120);
        $this->assertTrue($lock->get());
        try {
            $this->postJson($url, $payload)->assertStatus(503);
            $this->assertSame($comparison['base_commit'], array_column(app(RepositoryBrowserService::class)->branches($repository), 'commit', 'name')['main']);
            $this->assertSame('open', PullRequest::findOrFail($pull['id'])->status);
        } finally {
            $lock->release();
        }
        $merged = $this->postJson($url, $payload)->assertOk()->json('data.merge_commit');
        $this->postJson($url, $payload)->assertOk()->assertJsonPath('data.merge_commit', $merged);
        $this->assertSame($merged, array_column(app(RepositoryBrowserService::class)->branches($repository), 'commit', 'name')['main']);
    }

    public function test_unreviewed_branch_changes_and_conflicts_do_not_move_base(): void
    {
        $owner = User::factory()->create();
        $repository = $this->createRepositoryWithHistory($owner);
        $pull = $this->propose($owner, $repository);
        $url = route('api.v1.repositories.pulls.show', [$repository, $pull['id']]);
        $comparison = $this->getJson($url)->json('comparison');
        $this->git(['commit', '--allow-empty', '-m', 'Unreviewed change']);
        $this->git(['push', 'origin', 'feature']);
        $mergeUrl = route('api.v1.repositories.pulls.merge', [$repository, $pull['id']]);
        $this->postJson($mergeUrl, ['expected_base' => $comparison['base_commit'], 'expected_head' => $comparison['head_commit']])->assertConflict();
        $this->git(['checkout', 'main']);
        File::put($this->worktreePath.DIRECTORY_SEPARATOR.'README.md', "Conflicting base content\n");
        $this->git(['add', 'README.md']);
        $this->git(['commit', '-m', 'Base change']);
        $this->git(['push', 'origin', 'main']);
        $comparison = $this->getJson($url)->json('comparison');
        $this->postJson($mergeUrl, ['expected_base' => $comparison['base_commit'], 'expected_head' => $comparison['head_commit']])->assertConflict();
        $this->assertSame('open', PullRequest::findOrFail($pull['id'])->status);
        $this->assertSame($comparison['base_commit'], array_column(app(RepositoryBrowserService::class)->branches($repository), 'commit', 'name')['main']);
    }

    public function test_public_contributors_can_discuss_but_only_owner_can_merge(): void
    {
        $owner = User::factory()->create();
        $repository = $this->createRepositoryWithHistory($owner, public: true);
        $pull = $this->propose($owner, $repository);
        $this->actingAs(User::factory()->create(), 'web');
        $this->postJson(route('api.v1.repositories.pulls.comments.store', [$repository, $pull['id']]), ['body' => 'Public review'])->assertCreated();
        $this->postJson(route('api.v1.repositories.pulls.merge', [$repository, $pull['id']]), [])->assertForbidden();
        $this->patchJson(route('api.v1.repositories.pulls.update', [$repository, $pull['id']]), ['status' => 'closed'])->assertForbidden();
        $this->actingAs($owner, 'web')->patchJson(route('api.v1.repositories.pulls.update', [$repository, $pull['id']]), ['status' => 'closed'])->assertOk();
        $this->postJson(route('api.v1.repositories.pulls.merge', [$repository, $pull['id']]), ['expected_base' => str_repeat('a', 40), 'expected_head' => str_repeat('b', 40)])->assertConflict();
        $this->patchJson(route('api.v1.repositories.pulls.update', [$repository, $pull['id']]), ['status' => 'open'])->assertOk();
        $other = Repository::factory()->publicRepository()->create(['owner_id' => $owner->id]);
        $this->getJson(route('api.v1.repositories.pulls.comments', [$other, $pull['id']]))->assertNotFound();
    }

    public function test_actions_pin_commit_and_persist_real_checks(): void
    {
        Queue::fake();
        $owner = User::factory()->create();
        $repository = $this->createRepositoryWithHistory($owner);
        $run = $this->actingAs($owner, 'web')->postJson(route('api.v1.repositories.actions.store', $repository), ['branch' => 'main'])->assertAccepted()->assertJsonPath('data.status', 'queued')->json('data');
        Queue::assertPushed(RunRepositoryChecks::class, fn ($job) => $job->runId === $run['id'] && $job->queue === 'gitforge-actions');
        $this->postJson(route('api.v1.repositories.actions.store', $repository), ['branch' => 'main'])->assertConflict();
        $this->git(['commit', '--allow-empty', '-m', 'Later commit']);
        $this->git(['push', 'origin', 'main']);
        (new RunRepositoryChecks($run['id']))->handle(app(GitCommandRunner::class), app(RepositoryStorageService::class));
        $this->getJson(route('api.v1.repositories.actions.show', [$repository, $run['id']]))->assertOk()->assertJsonPath('data.status', 'success')->assertJsonPath('data.commit', $run['commit'])->assertJsonCount(3, 'data.steps');
        $this->getJson(route('api.v1.repositories.actions', $repository))->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_cancelled_and_failed_actions_are_not_reported_as_success(): void
    {
        Queue::fake();
        $owner = User::factory()->create();
        $repository = $this->createRepositoryWithHistory($owner);
        $run = $this->actingAs($owner, 'web')->postJson(route('api.v1.repositories.actions.store', $repository), ['branch' => 'main'])->assertAccepted()->json('data');
        $this->postJson(route('api.v1.repositories.actions.cancel', [$repository, $run['id']]))->assertOk();
        (new RunRepositoryChecks($run['id']))->handle(app(GitCommandRunner::class), app(RepositoryStorageService::class));
        $this->assertSame('cancelled', RepositoryActionRun::findOrFail($run['id'])->status);
        $failed = RepositoryActionRun::create(['repository_id' => $repository->id, 'actor_id' => $owner->id, 'branch' => 'main', 'commit' => str_repeat('a', 40)]);
        (new RunRepositoryChecks($failed->id))->handle(app(GitCommandRunner::class), app(RepositoryStorageService::class));
        $this->assertSame('failure', $failed->fresh()->status);
        $this->assertStringNotContainsString($this->storageRoot, $failed->fresh()->log);
        $this->actingAs(User::factory()->create(), 'web')->postJson(route('api.v1.repositories.actions.store', $repository), ['branch' => 'main'])->assertForbidden();
    }

    public function test_private_workflow_reads_are_concealed_and_anonymous_writes_denied(): void
    {
        $repository = Repository::factory()->create();
        foreach (['repositories.pulls', 'repositories.actions'] as $route) {
            $response = $this->getJson(route('api.v1.'.$route, $repository))->assertNotFound();
            $this->assertTrue($response->headers->hasCacheControlDirective('no-store'));
        }
        $this->postJson(route('api.v1.repositories.pulls.store', $repository), ['title' => 'No'])->assertUnauthorized();
        $this->postJson(route('api.v1.repositories.actions.store', $repository), ['branch' => 'main'])->assertUnauthorized();
    }

    public function test_closing_or_pushing_during_merge_cannot_update_base(): void
    {
        $owner = User::factory()->create();
        $repository = $this->createRepositoryWithHistory($owner);
        $data = $this->propose($owner, $repository);
        $pull = PullRequest::findOrFail($data['id']);
        $service = app(RepositoryWorkflowService::class);
        $comparison = $service->comparison($repository, 'main', 'feature');
        $storage = app(RepositoryStorageService::class);
        $path = $storage->resolveExisting($repository);
        foreach (['close', 'push'] as $race) {
            $pull->refresh()->update(['status' => 'open']);
            $runner = new class($race, $pull->id, $path, $comparison['base_commit']) extends GitCommandRunner
            {
                private bool $triggered = false;

                public function __construct(private string $race, private int $pullId, private string $path, private string $base) {}

                public function run(string $operation, array $arguments, ?string $workingDirectory = null, mixed $input = null): string
                {
                    $result = parent::run($operation, $arguments, $workingDirectory, $input);
                    if (! $this->triggered && in_array('merge-tree', $arguments, true)) {
                        $this->triggered = true;
                        if ($this->race === 'close') {
                            PullRequest::whereKey($this->pullId)->update(['status' => 'closed']);
                        } else {
                            parent::run('concurrent-push-test', ['--git-dir='.$this->path, 'update-ref', 'refs/heads/feature', $this->base]);
                        }
                    }

                    return $result;
                }
            };
            try {
                (new RepositoryWorkflowService($runner, $storage, app(RepositoryMutationLock::class), app(BranchProtectionService::class), app(RepositoryRefGeneration::class)))->merge($repository, $pull, $owner, $comparison['base_commit'], $comparison['head_commit']);
                $this->fail('A concurrent change must prevent merging.');
            } catch (HttpException $exception) {
                $this->assertSame(409, $exception->getStatusCode());
            }
            $this->assertSame($comparison['base_commit'], array_column(app(RepositoryBrowserService::class)->branches($repository), 'commit', 'name')['main']);
            $this->assertSame($race === 'close' ? 'closed' : 'open', $pull->fresh()->status);
        }
    }

    public function test_large_non_utf8_diff_has_a_safe_bounded_preview(): void
    {
        $owner = User::factory()->create();
        $repository = $this->createRepositoryWithHistory($owner);
        $pull = $this->propose($owner, $repository);
        File::put($this->worktreePath.DIRECTORY_SEPARATOR.'README.md', str_repeat("Text \xff\n", 45000));
        $this->git(['add', 'README.md']);
        $this->git(['commit', '-m', 'Large text change']);
        $this->git(['push', 'origin', 'feature']);
        $response = $this->getJson(route('api.v1.repositories.pulls.show', [$repository, $pull['id']]))->assertOk()->assertJsonPath('comparison.diff_truncated', true);
        $this->assertTrue(mb_check_encoding($response->json('comparison.diff'), 'UTF-8'));
    }

    public function test_cancelling_a_running_check_preserves_cancelled_status(): void
    {
        $owner = User::factory()->create();
        $repository = $this->createRepositoryWithHistory($owner);
        $hash = $this->git(['rev-parse', 'HEAD']);
        $run = RepositoryActionRun::create(['repository_id' => $repository->id, 'actor_id' => $owner->id, 'branch' => 'main', 'commit' => $hash]);
        $runner = new class($run->id) extends GitCommandRunner
        {
            public function __construct(private int $runId) {}

            public function run(string $operation, array $arguments, ?string $workingDirectory = null, mixed $input = null): string
            {
                $result = parent::run($operation, $arguments, $workingDirectory, $input);
                if ($operation === 'repository-action-check') {
                    RepositoryActionRun::whereKey($this->runId)->update(['status' => 'cancelled', 'finished_at' => now(), 'log' => 'Cancelled by owner.']);
                }

                return $result;
            }
        };
        (new RunRepositoryChecks($run->id))->handle($runner, app(RepositoryStorageService::class));
        $this->assertSame('cancelled', $run->fresh()->status);
        $this->assertSame('Cancelled by owner.', $run->fresh()->log);
    }

    public function test_a_lost_git_response_after_commit_is_reconciled_as_merged(): void
    {
        $owner = User::factory()->create();
        $repository = $this->createRepositoryWithHistory($owner);
        $data = $this->propose($owner, $repository);
        $pull = PullRequest::findOrFail($data['id']);
        $service = app(RepositoryWorkflowService::class);
        $comparison = $service->comparison($repository, 'main', 'feature');
        $runner = new class extends GitCommandRunner
        {
            public function run(string $operation, array $arguments, ?string $workingDirectory = null, mixed $input = null): string
            {
                $result = parent::run($operation, $arguments, $workingDirectory, $input);
                if (in_array('update-ref', $arguments, true) && in_array('--stdin', $arguments, true)) {
                    throw new GitCommandException('simulated-lost-response', 124, '');
                }

                return $result;
            }
        };
        $merged = (new RepositoryWorkflowService($runner, app(RepositoryStorageService::class), app(RepositoryMutationLock::class), app(BranchProtectionService::class), app(RepositoryRefGeneration::class)))->merge($repository, $pull, $owner, $comparison['base_commit'], $comparison['head_commit']);
        $this->assertSame('merged', $merged->status);
        $this->assertSame($merged->merge_commit, array_column(app(RepositoryBrowserService::class)->branches($repository), 'commit', 'name')['main']);
    }

    public function test_protected_branch_requires_current_non_author_review_and_latest_successful_checks(): void
    {
        $owner = User::factory()->create();
        $reviewer = User::factory()->create();
        $outsider = User::factory()->create();
        $repo = $this->createRepositoryWithHistory($owner);
        $pull = $this->propose($owner, $repo);
        $ruleUrl = route('api.v1.repositories.branch-protections.save', $repo);
        $detailUrl = route('api.v1.repositories.pulls.show', [$repo, $pull['id']]);
        $reviewUrl = route('api.v1.repositories.pulls.reviews.store', [$repo, $pull['id']]);
        $mergeUrl = route('api.v1.repositories.pulls.merge', [$repo, $pull['id']]);
        $actionUrl = route('api.v1.repositories.actions.store', $repo);
        $this->putJson($ruleUrl, ['branch' => 'missing', 'reviewer_username' => $reviewer->username])->assertUnprocessable();
        $rule = $this->putJson($ruleUrl, ['branch' => 'main', 'reviewer_username' => $reviewer->username])->assertOk()->json('data');
        $detail = $this->getJson($detailUrl)->assertOk()->assertJsonPath('protection.merge_allowed', false)->json();
        $comparison = $detail['comparison'];
        $payload = ['expected_base' => $comparison['base_commit'], 'expected_head' => $comparison['head_commit']];
        $review = ['decision' => 'approved', 'expected_head' => $comparison['head_commit'], 'expected_generation' => $detail['protection']['head_generation']];
        $this->postJson($mergeUrl, $payload)->assertConflict();
        $this->postJson($reviewUrl, $review)->assertForbidden();

        $this->actingAs($outsider, 'web')->getJson($detailUrl)->assertNotFound();
        $this->putJson($ruleUrl, ['branch' => 'main', 'reviewer_username' => $outsider->username])->assertForbidden();
        $this->postJson($reviewUrl, $review)->assertNotFound();
        $this->actingAs($reviewer, 'web')->getJson($detailUrl)->assertOk()->assertJsonPath('protection.can_review', true);
        $this->getJson(route('api.v1.repositories.index'))->assertOk()->assertJsonPath('data.0.id', $repo->id);
        $this->postJson($mergeUrl, $payload)->assertForbidden();
        $this->postJson($actionUrl, ['branch' => 'feature'])->assertForbidden();
        $this->postJson($reviewUrl, $review)->assertOk();

        $this->actingAs($owner, 'web')->getJson($detailUrl)->assertJsonPath('protection.review_status', 'approved')->assertJsonPath('protection.check_status', 'missing');
        $this->postJson($mergeUrl, $payload)->assertConflict();
        $run = $this->postJson($actionUrl, ['branch' => 'feature'])->assertAccepted()->json('data');
        (new RunRepositoryChecks($run['id']))->handle(app(GitCommandRunner::class), app(RepositoryStorageService::class));
        $this->getJson($detailUrl)->assertJsonPath('protection.merge_allowed', true);

        // A newer failed run supersedes success even when the exact head is unchanged.
        $latest = $this->postJson($actionUrl, ['branch' => 'feature'])->assertAccepted()->json('data');
        RepositoryActionRun::whereKey($latest['id'])->update(['status' => 'failure', 'finished_at' => now()]);
        $this->getJson($detailUrl)->assertJsonPath('protection.check_status', 'failure');
        $this->postJson($mergeUrl, $payload)->assertConflict();

        // Simulate push-away/back using the same reviewed object; generation still changes.
        app(RepositoryRefGeneration::class)->rotate($repo, 'feature');
        $this->getJson($detailUrl)->assertJsonPath('protection.review_status', 'stale')->assertJsonPath('protection.check_status', 'stale');
        $this->postJson($mergeUrl, $payload)->assertConflict();
        $detail = $this->actingAs($reviewer, 'web')->getJson($detailUrl)->json();
        $this->postJson($reviewUrl, $review)->assertConflict();
        $review['expected_generation'] = $detail['protection']['head_generation'];
        $this->postJson($reviewUrl, $review)->assertOk();

        // Owner nomination change dismisses the previous approval; author cannot self-approve.
        $this->actingAs($owner, 'web')->putJson($ruleUrl, ['branch' => 'main', 'reviewer_username' => $owner->username])->assertOk();
        $this->postJson($reviewUrl, $review)->assertForbidden();
        $this->actingAs($reviewer, 'web')->getJson($detailUrl)->assertNotFound();
        $this->actingAs($owner, 'web')->putJson($ruleUrl, ['branch' => 'main', 'reviewer_username' => $reviewer->username])->assertOk();
        $this->getJson($detailUrl)->assertJsonPath('protection.merge_allowed', false);
        $this->actingAs($reviewer, 'web')->postJson($reviewUrl, $review)->assertOk();
        $this->actingAs($owner, 'web');
        $run = $this->postJson($actionUrl, ['branch' => 'feature'])->assertAccepted()->json('data');
        (new RunRepositoryChecks($run['id']))->handle(app(GitCommandRunner::class), app(RepositoryStorageService::class));
        $this->getJson($detailUrl)->assertJsonPath('protection.merge_allowed', true);
        $response = $this->postJson($mergeUrl, $payload)->assertOk()->assertJsonPath('data.status', 'merged');
        $this->assertSame($rule['id'], $response->json('data.merge_policy.rule_id'));
        $this->assertSame($run['id'], $response->json('data.merge_policy.check_run_id'));
        $this->assertSame('approved', $response->json('data.merge_policy.review_decision'));
        $this->assertSame('success', $response->json('data.merge_policy.check_result'));
        $this->assertSame($comparison['head_commit'], $response->json('data.merge_policy.head_commit'));
        $this->postJson($mergeUrl, $payload)->assertOk()->assertJsonPath('data.merge_commit', $response->json('data.merge_commit'));
        $this->actingAs($reviewer, 'web')->postJson($reviewUrl, $review)->assertConflict();
    }

    public function test_protection_rule_scope_and_review_withdrawal_block_prepared_merge_retry(): void
    {
        $owner = User::factory()->create();
        $reviewer = User::factory()->create();
        $repo = $this->createRepositoryWithHistory($owner);
        $pull = $this->propose($owner, $repo);
        $ruleUrl = route('api.v1.repositories.branch-protections.save', $repo);
        $rule = $this->putJson($ruleUrl, ['branch' => 'main', 'reviewer_username' => $reviewer->username])->assertOk()->json('data');
        $detailUrl = route('api.v1.repositories.pulls.show', [$repo, $pull['id']]);
        $reviewUrl = route('api.v1.repositories.pulls.reviews.store', [$repo, $pull['id']]);
        $mergeUrl = route('api.v1.repositories.pulls.merge', [$repo, $pull['id']]);
        $detail = $this->actingAs($reviewer, 'web')->getJson($detailUrl)->json();
        $comparison = $detail['comparison'];
        $review = ['decision' => 'approved', 'expected_head' => $comparison['head_commit'], 'expected_generation' => $detail['protection']['head_generation']];
        $this->postJson($reviewUrl, $review)->assertOk();
        $review['expected_generation'] = $this->getJson($detailUrl)->json('protection.head_generation');
        $this->actingAs($owner, 'web');
        $run = $this->postJson(route('api.v1.repositories.actions.store', $repo), ['branch' => 'feature'])->assertAccepted()->json('data');
        (new RunRepositoryChecks($run['id']))->handle(app(GitCommandRunner::class), app(RepositoryStorageService::class));

        // Durable prepared state, without committing the native target ref.
        $path = app(RepositoryStorageService::class)->resolveExisting($repo);
        $runner = app(GitCommandRunner::class);
        $tree = $runner->run('test-prepared-tree', ['--git-dir='.$path, 'merge-tree', '--write-tree', $comparison['base_commit'], $comparison['head_commit']]);
        $prepared = $runner->run('test-prepared-commit', ['--git-dir='.$path, '-c', 'user.name=QA', '-c', 'user.email=qa@example.test', 'commit-tree', $tree, '-p', $comparison['base_commit'], '-p', $comparison['head_commit'], '-m', 'Prepared merge']);
        PullRequest::whereKey($pull['id'])->update(['status' => 'merging', 'merge_base' => $comparison['base_commit'], 'merge_head' => $comparison['head_commit'], 'merge_commit' => $prepared]);
        $this->actingAs($reviewer, 'web')->postJson($reviewUrl, [...$review, 'decision' => 'changes_requested'])->assertOk();
        $this->actingAs($owner, 'web')->postJson($mergeUrl, ['expected_base' => $comparison['base_commit'], 'expected_head' => $comparison['head_commit']])->assertConflict();
        $this->assertSame($comparison['base_commit'], array_column(app(RepositoryBrowserService::class)->branches($repo), 'commit', 'name')['main']);
        $this->postJson(route('api.v1.repositories.branches.store', $repo), ['name' => 'main', 'source' => 'feature'])->assertConflict();
        $this->postJson(route('api.v1.repositories.branches.store', $repo), ['name' => 'main-preview', 'source' => 'feature'])->assertCreated();
        $otherRepo = Repository::factory()->create(['owner_id' => $owner->id]);
        app(RepositoryStorageService::class)->initialize($otherRepo);
        $this->deleteJson(route('api.v1.repositories.branch-protections.destroy', [$otherRepo, $rule['id']]))->assertNotFound();
        $this->actingAs($reviewer, 'web')->postJson($reviewUrl, $review)->assertOk();
        $this->actingAs($owner, 'web')->postJson($mergeUrl, ['expected_base' => $comparison['base_commit'], 'expected_head' => $comparison['head_commit']])->assertOk()->assertJsonPath('data.merge_commit', $prepared)->assertJsonPath('data.merge_policy.check_run_id', $run['id']);
        $this->deleteJson(route('api.v1.repositories.branch-protections.destroy', [$repo, $rule['id']]))->assertOk();
        $this->actingAs($reviewer, 'web')->getJson($detailUrl)->assertNotFound();
    }

    public function test_interrupted_native_writer_marker_fails_closed_until_verified_local_recovery(): void
    {
        $owner = User::factory()->create();
        $reviewer = User::factory()->create();
        $repo = $this->createRepositoryWithHistory($owner);
        $path = app(RepositoryStorageService::class)->resolveExisting($repo);
        $marker = $path.DIRECTORY_SEPARATOR.'gitforge-mutation-inflight';
        File::put($marker, 'simulated-orphaned-native-request');
        $this->actingAs($owner, 'web')->putJson(route('api.v1.repositories.branch-protections.save', $repo), ['branch' => 'main', 'reviewer_username' => $reviewer->username])->assertStatus(503);
        $this->assertFileExists($marker);
        // In this fixture no child writer exists. An operator must establish that
        // fact before removing a marker on a real single-host deployment.
        File::delete($marker);
        $this->putJson(route('api.v1.repositories.branch-protections.save', $repo), ['branch' => 'main', 'reviewer_username' => $reviewer->username])->assertOk();
        $this->assertFileDoesNotExist($marker);
    }

    private function createRepositoryWithHistory(
        User $owner,
        bool $public = false,
    ): Repository {
        $factory = Repository::factory();

        if ($public) {
            $factory = $factory->publicRepository();
        } else {
            $factory = $factory->privateRepository();
        }

        $repository = $factory->create([
            'owner_id' => $owner->id,
        ]);

        $storage = app(
            RepositoryStorageService::class,
        );

        $runner = app(
            GitCommandRunner::class,
        );

        $barePath = $storage->initialize(
            $repository,
        );

        File::ensureDirectoryExists(
            $this->worktreePath,
        );

        $runner->run(
            operation: 'initialize-browser-api-worktree',
            arguments: [
                'init',
                '--initial-branch=main',
            ],
            workingDirectory: $this->worktreePath,
        );

        $runner->run(
            operation: 'configure-browser-api-user-name',
            arguments: [
                'config',
                'user.name',
                'Repository Browser API Test',
            ],
            workingDirectory: $this->worktreePath,
        );

        $runner->run(
            operation: 'configure-browser-api-user-email',
            arguments: [
                'config',
                'user.email',
                'browser-api@example.test',
            ],
            workingDirectory: $this->worktreePath,
        );

        File::put(
            $this->worktreePath
                .DIRECTORY_SEPARATOR
                .'README.md',
            "# Repository Browser\n\nAPI verification.\n",
        );

        File::ensureDirectoryExists(
            $this->worktreePath
                .DIRECTORY_SEPARATOR
                .'src',
        );

        File::put(
            $this->worktreePath
                .DIRECTORY_SEPARATOR
                .'src'
                .DIRECTORY_SEPARATOR
                .'app.php',
            "<?php\n\necho 'GitForge';\n",
        );

        $runner->run(
            operation: 'stage-browser-api-files',
            arguments: [
                'add',
                'README.md',
                'src/app.php',
            ],
            workingDirectory: $this->worktreePath,
        );

        $runner->run(
            operation: 'commit-browser-api-files',
            arguments: [
                'commit',
                '-m',
                'Initial repository content',
            ],
            workingDirectory: $this->worktreePath,
        );

        $runner->run(
            operation: 'add-browser-api-remote',
            arguments: [
                'remote',
                'add',
                'origin',
                $barePath,
            ],
            workingDirectory: $this->worktreePath,
        );

        $runner->run(
            operation: 'push-browser-api-history',
            arguments: [
                'push',
                'origin',
                'main',
            ],
            workingDirectory: $this->worktreePath,
        );

        return $repository->fresh();
    }
}
