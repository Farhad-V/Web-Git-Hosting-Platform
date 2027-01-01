<?php

namespace Tests\Feature\Api\V1;

use App\Models\Repository;
use App\Models\User;
use App\Services\Git\GitCommandRunner;
use App\Services\Git\RepositoryBrowserService;
use App\Services\Git\RepositoryStorageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\TestCase;

class RepositoryBrowserTest extends TestCase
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

    public function test_owner_can_list_repository_branches(): void
    {
        $owner = User::factory()->create();

        $repository = $this->createRepositoryWithHistory(
            owner: $owner,
        );

        $this
            ->actingAs(
                $owner,
                'web',
            )
            ->getJson(
                route(
                    'api.v1.repositories.branches',
                    $repository,
                ),
            )
            ->assertOk()
            ->assertJsonPath(
                'default_branch',
                'main',
            )
            ->assertJsonCount(
                1,
                'data',
            )
            ->assertJsonPath(
                'data.0.name',
                'main',
            )
            ->assertJsonPath(
                'data.0.subject',
                'Initial repository content',
            );
    }

    public function test_owner_can_list_repository_commits(): void
    {
        $owner = User::factory()->create();

        $repository = $this->createRepositoryWithHistory(
            owner: $owner,
        );

        $this
            ->actingAs(
                $owner,
                'web',
            )
            ->getJson(
                route(
                    'api.v1.repositories.commits',
                    [
                        'repository' => $repository,
                        'branch' => 'main',
                        'limit' => 10,
                    ],
                ),
            )
            ->assertOk()
            ->assertJsonPath(
                'branch',
                'main',
            )
            ->assertJsonCount(
                1,
                'data',
            )
            ->assertJsonPath(
                'data.0.subject',
                'Initial repository content',
            )
            ->assertJsonPath(
                'data.0.author.name',
                'Repository Browser API Test',
            );
    }

    public function test_owner_can_view_repository_commit_details(): void
    {
        $owner = User::factory()->create();

        $repository = $this->createRepositoryWithHistory(
            owner: $owner,
        );

        $commit = app(
            RepositoryBrowserService::class,
        )->commits(
            repository: $repository,
            branch: 'main',
            limit: 1,
        )[0];

        $this
            ->actingAs(
                $owner,
                'web',
            )
            ->getJson(
                route(
                    'api.v1.repositories.commit',
                    [
                        'repository' => $repository,
                        'commit' => $commit['hash'],
                    ],
                ),
            )
            ->assertOk()
            ->assertJsonPath(
                'commit.id',
                $commit['hash'],
            )
            ->assertJsonPath(
                'commit.author_name',
                'Repository Browser API Test',
            )
            ->assertJsonPath(
                'commit.author_email',
                'browser-api@example.test',
            )
            ->assertJsonPath(
                'commit.committer_name',
                'Repository Browser API Test',
            )
            ->assertJsonPath(
                'commit.committer_email',
                'browser-api@example.test',
            )
            ->assertJsonPath(
                'commit.message',
                'Initial repository content',
            )
            ->assertJsonCount(
                0,
                'commit.parents',
            );

        $response = $this
            ->actingAs(
                $owner,
                'web',
            )
            ->getJson(
                route(
                    'api.v1.repositories.commit',
                    [
                        'repository' => $repository,
                        'commit' => $commit['hash'],
                    ],
                ),
            );

        $this->assertMatchesRegularExpression(
            '/\A[0-9a-f]{40,64}\z/',
            $response->json('commit.tree'),
        );

        $this->assertNotSame(
            '',
            $response->json('commit.authored_at'),
        );

        $this->assertNotSame(
            '',
            $response->json('commit.committed_at'),
        );
    }

    public function test_invalid_commit_identifier_is_rejected(): void
    {
        $owner = User::factory()->create();

        $repository = $this->createRepositoryWithHistory(
            owner: $owner,
        );

        $this
            ->actingAs(
                $owner,
                'web',
            )
            ->getJson(
                route(
                    'api.v1.repositories.commit',
                    [
                        'repository' => $repository,
                        'commit' => 'not-a-valid-commit',
                    ],
                ),
            )
            ->assertUnprocessable()
            ->assertJson([
                'message' => 'The requested commit identifier is invalid.',
                'error' => 'invalid_commit',
            ]);
    }

    public function test_unknown_commit_identifier_returns_not_found(): void
    {
        $owner = User::factory()->create();

        $repository = $this->createRepositoryWithHistory(
            owner: $owner,
        );

        $this
            ->actingAs(
                $owner,
                'web',
            )
            ->getJson(
                route(
                    'api.v1.repositories.commit',
                    [
                        'repository' => $repository,
                        'commit' => str_repeat(
                            'f',
                            40,
                        ),
                    ],
                ),
            )
            ->assertNotFound()
            ->assertJson([
                'message' => 'The requested commit was not found.',
                'error' => 'commit_not_found',
            ]);
    }

    public function test_owner_can_browse_repository_tree(): void
    {
        $owner = User::factory()->create();

        $repository = $this->createRepositoryWithHistory(
            owner: $owner,
        );

        $this
            ->actingAs(
                $owner,
                'web',
            )
            ->getJson(
                route(
                    'api.v1.repositories.tree',
                    [
                        'repository' => $repository,
                        'branch' => 'main',
                    ],
                ),
            )
            ->assertOk()
            ->assertJsonPath(
                'branch',
                'main',
            )
            ->assertJsonPath(
                'path',
                '',
            )
            ->assertJsonCount(
                2,
                'data',
            )
            ->assertJsonPath(
                'data.0.name',
                'src',
            )
            ->assertJsonPath(
                'data.0.type',
                'directory',
            )
            ->assertJsonPath(
                'data.1.name',
                'README.md',
            )
            ->assertJsonPath(
                'data.1.type',
                'file',
            );

        $this
            ->actingAs(
                $owner,
                'web',
            )
            ->getJson(
                route(
                    'api.v1.repositories.tree',
                    [
                        'repository' => $repository,
                        'branch' => 'main',
                        'path' => 'src',
                    ],
                ),
            )
            ->assertOk()
            ->assertJsonPath(
                'path',
                'src',
            )
            ->assertJsonCount(
                1,
                'data',
            )
            ->assertJsonPath(
                'data.0.path',
                'src/app.php',
            );
    }

    public function test_owner_can_read_repository_blob(): void
    {
        $owner = User::factory()->create();

        $repository = $this->createRepositoryWithHistory(
            owner: $owner,
        );

        $this
            ->actingAs(
                $owner,
                'web',
            )
            ->getJson(
                route(
                    'api.v1.repositories.blob',
                    [
                        'repository' => $repository,
                        'branch' => 'main',
                        'path' => 'README.md',
                    ],
                ),
            )
            ->assertOk()
            ->assertJsonPath(
                'branch',
                'main',
            )
            ->assertJsonPath(
                'data.path',
                'README.md',
            )
            ->assertJsonPath(
                'data.encoding',
                'utf-8',
            )
            ->assertJsonPath(
                'data.content',
                "# Repository Browser\n\nAPI verification.\n",
            );
    }

    public function test_git_native_default_branch_is_used_when_branch_is_omitted(): void
    {
        $owner = User::factory()->create();

        $repository = $this->createRepositoryWithHistory(
            owner: $owner,
        );

        $this
            ->actingAs(
                $owner,
                'web',
            )
            ->getJson(
                route(
                    'api.v1.repositories.commits',
                    $repository,
                ),
            )
            ->assertOk()
            ->assertJsonPath(
                'branch',
                'main',
            );
    }

    public function test_empty_repository_returns_controlled_responses(): void
    {
        $owner = User::factory()->create();

        $repository = Repository::factory()->create([
            'owner_id' => $owner->id,
        ]);

        app(RepositoryStorageService::class)
            ->initialize($repository);

        $this
            ->actingAs(
                $owner,
                'web',
            )
            ->getJson(
                route(
                    'api.v1.repositories.branches',
                    $repository,
                ),
            )
            ->assertOk()
            ->assertJsonCount(
                0,
                'data',
            )
            ->assertJsonPath(
                'default_branch',
                null,
            );

        $this
            ->actingAs(
                $owner,
                'web',
            )
            ->getJson(
                route(
                    'api.v1.repositories.tree',
                    $repository,
                ),
            )
            ->assertConflict()
            ->assertJson([
                'message' => 'The repository is empty.',
                'error' => 'empty_repository',
            ]);

        $this
            ->actingAs(
                $owner,
                'web',
            )
            ->getJson(
                route(
                    'api.v1.repositories.commits',
                    $repository,
                ),
            )
            ->assertConflict()
            ->assertJsonPath(
                'error',
                'empty_repository',
            );
    }

    public function test_private_repository_cannot_be_browsed_by_another_user(): void
    {
        $owner = User::factory()->create();

        $viewer = User::factory()->create();

        $repository = $this->createRepositoryWithHistory(
            owner: $owner,
        );

        $commit = app(
            RepositoryBrowserService::class,
        )->commits(
            repository: $repository,
            branch: 'main',
            limit: 1,
        )[0];

        $this
            ->actingAs(
                $viewer,
                'web',
            )
            ->getJson(
                route(
                    'api.v1.repositories.branches',
                    $repository,
                ),
            )
            ->assertNotFound();

        $this
            ->actingAs(
                $viewer,
                'web',
            )
            ->getJson(
                route(
                    'api.v1.repositories.tree',
                    $repository,
                ),
            )
            ->assertNotFound();

        $this
            ->actingAs(
                $viewer,
                'web',
            )
            ->getJson(
                route(
                    'api.v1.repositories.commits',
                    $repository,
                ),
            )
            ->assertNotFound();

        $this
            ->actingAs(
                $viewer,
                'web',
            )
            ->getJson(
                route(
                    'api.v1.repositories.commit',
                    [
                        'repository' => $repository,
                        'commit' => $commit['hash'],
                    ],
                ),
            )
            ->assertNotFound();

        $this
            ->actingAs(
                $viewer,
                'web',
            )
            ->getJson(
                route(
                    'api.v1.repositories.blob',
                    [
                        'repository' => $repository,
                        'path' => 'README.md',
                    ],
                ),
            )
            ->assertNotFound();
    }

    public function test_anonymous_visitor_cannot_browse_private_repository(): void
    {
        $owner = User::factory()->create();

        $repository = $this->createRepositoryWithHistory(
            owner: $owner,
        );

        $commit = app(
            RepositoryBrowserService::class,
        )->commits(
            repository: $repository,
            branch: 'main',
            limit: 1,
        )[0];

        $this
            ->getJson(
                route(
                    'api.v1.repositories.branches',
                    $repository,
                ),
            )
            ->assertNotFound();

        $this
            ->getJson(
                route(
                    'api.v1.repositories.tree',
                    $repository,
                ),
            )
            ->assertNotFound();

        $this
            ->getJson(
                route(
                    'api.v1.repositories.commits',
                    $repository,
                ),
            )
            ->assertNotFound();

        $this
            ->getJson(
                route(
                    'api.v1.repositories.commit',
                    [
                        'repository' => $repository,
                        'commit' => $commit['hash'],
                    ],
                ),
            )
            ->assertNotFound();

        $this
            ->getJson(
                route(
                    'api.v1.repositories.blob',
                    [
                        'repository' => $repository,
                        'path' => 'README.md',
                    ],
                ),
            )
            ->assertNotFound();
    }

    public function test_authenticated_user_can_browse_public_repository(): void
    {
        $owner = User::factory()->create();

        $viewer = User::factory()->create();

        $repository = $this->createRepositoryWithHistory(
            owner: $owner,
            public: true,
        );

        $this
            ->actingAs(
                $viewer,
                'web',
            )
            ->getJson(
                route(
                    'api.v1.repositories.tree',
                    $repository,
                ),
            )
            ->assertOk()
            ->assertJsonPath(
                'branch',
                'main',
            );
    }

    public function test_anonymous_visitor_can_browse_public_repository(): void
    {
        $owner = User::factory()->create();

        $repository = $this->createRepositoryWithHistory(
            owner: $owner,
            public: true,
        );

        $commit = app(
            RepositoryBrowserService::class,
        )->commits(
            repository: $repository,
            branch: 'main',
            limit: 1,
        )[0];

        $this
            ->getJson(
                route(
                    'api.v1.repositories.branches',
                    $repository,
                ),
            )
            ->assertOk()
            ->assertJsonPath(
                'default_branch',
                'main',
            );

        $this
            ->getJson(
                route(
                    'api.v1.repositories.commits',
                    $repository,
                ),
            )
            ->assertOk()
            ->assertJsonPath(
                'branch',
                'main',
            );

        $this
            ->getJson(
                route(
                    'api.v1.repositories.commit',
                    [
                        'repository' => $repository,
                        'commit' => $commit['hash'],
                    ],
                ),
            )
            ->assertOk()
            ->assertJsonPath(
                'commit.id',
                $commit['hash'],
            );

        $this
            ->getJson(
                route(
                    'api.v1.repositories.tree',
                    $repository,
                ),
            )
            ->assertOk()
            ->assertJsonPath(
                'branch',
                'main',
            );

        $this
            ->getJson(
                route(
                    'api.v1.repositories.blob',
                    [
                        'repository' => $repository,
                        'path' => 'README.md',
                    ],
                ),
            )
            ->assertOk()
            ->assertJsonPath(
                'data.path',
                'README.md',
            );
    }

    public function test_browser_query_parameters_are_validated(): void
    {
        $owner = User::factory()->create();

        $repository = $this->createRepositoryWithHistory(
            owner: $owner,
        );

        $this
            ->actingAs(
                $owner,
                'web',
            )
            ->getJson(
                route(
                    'api.v1.repositories.commits',
                    [
                        'repository' => $repository,
                        'limit' => 101,
                    ],
                ),
            )
            ->assertUnprocessable()
            ->assertJsonValidationErrors(
                'limit',
            );

        $this
            ->actingAs(
                $owner,
                'web',
            )
            ->getJson(
                route(
                    'api.v1.repositories.blob',
                    $repository,
                ),
            )
            ->assertUnprocessable()
            ->assertJsonPath(
                'error',
                'path_required',
            );
    }

    public function test_unknown_branch_and_path_return_not_found(): void
    {
        $owner = User::factory()->create();

        $repository = $this->createRepositoryWithHistory(
            owner: $owner,
        );

        $this
            ->actingAs(
                $owner,
                'web',
            )
            ->getJson(
                route(
                    'api.v1.repositories.commits',
                    [
                        'repository' => $repository,
                        'branch' => 'missing',
                    ],
                ),
            )
            ->assertNotFound()
            ->assertJsonPath(
                'error',
                'branch_not_found',
            );

        $this
            ->actingAs(
                $owner,
                'web',
            )
            ->getJson(
                route(
                    'api.v1.repositories.blob',
                    [
                        'repository' => $repository,
                        'path' => 'missing.txt',
                    ],
                ),
            )
            ->assertNotFound()
            ->assertJsonPath(
                'error',
                'path_not_found',
            );
    }

    public function test_repository_browser_rejects_path_traversal_attempt(): void
    {
        $owner = User::factory()->create();

        $repository = $this->createRepositoryWithHistory(
            owner: $owner,
        );

        $this
            ->actingAs(
                $owner,
                'web',
            )
            ->getJson(
                route(
                    'api.v1.repositories.blob',
                    [
                        'repository' => $repository,
                        'branch' => 'main',
                        'path' => '../README.md',
                    ],
                ),
            )
            ->assertUnprocessable()
            ->assertJsonPath(
                'error',
                'invalid_path',
            );
    }

    public function test_missing_repository_storage_fails_closed(): void
    {
        $owner = User::factory()->create();

        $repository = Repository::factory()->create([
            'owner_id' => $owner->id,
        ]);

        $this
            ->actingAs(
                $owner,
                'web',
            )
            ->getJson(
                route(
                    'api.v1.repositories.branches',
                    $repository,
                ),
            )
            ->assertInternalServerError()
            ->assertJson([
                'message' => 'The repository could not be browsed.',
                'error' => 'storage_not_found',
            ]);
    }

    /**
     * Create a managed repository containing one commit.
     */
    public function test_owner_can_preview_pdf_larger_than_text_limit(): void
    {
        $owner = User::factory()->create();
        $repository = $this->createRepositoryWithHistory($owner);
        $content = "%PDF-1.7\n".str_repeat('x', 1048577);
        File::put($this->worktreePath.DIRECTORY_SEPARATOR.'manual.pdf', $content);
        $runner = app(GitCommandRunner::class);
        foreach ([['add', 'manual.pdf'], ['commit', '-m', 'Add PDF'], ['push', 'origin', 'main']] as $arguments) {
            $runner->run(operation: 'seed-pdf-preview', arguments: $arguments, workingDirectory: $this->worktreePath);
        }
        $url = route('api.v1.repositories.pdf', ['repository' => $repository, 'branch' => 'main', 'path' => 'manual.pdf']);
        $response = $this->actingAs($owner, 'web')->get($url);
        $response->assertOk()->assertHeader('Content-Type', 'application/pdf')->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertTrue($response->headers->hasCacheControlDirective('private'));
        $this->assertTrue($response->headers->hasCacheControlDirective('no-store'));
        $temporary = $response->baseResponse->getFile()->getPathname();
        try {
            $this->assertSame(hash('sha256', $content), hash_file('sha256', $temporary));
        } finally {
            unlink($temporary);
        }
        config(['git.browser_max_pdf_bytes' => 10]);
        $this->getJson($url)->assertStatus(413);
        $this->getJson(route('api.v1.repositories.pdf', ['repository' => $repository, 'path' => '../manual.pdf']))->assertStatus(422);
        config(['git.browser_max_pdf_bytes' => 104857600]);
        $this->getJson(route('api.v1.repositories.pdf', ['repository' => $repository, 'path' => 'README.md']))->assertStatus(415);
    }

    public function test_pdf_endpoint_denies_anonymous_and_non_owner_private_access(): void
    {
        $repository = Repository::factory()->privateRepository()->create();
        $url = route('api.v1.repositories.pdf', ['repository' => $repository, 'path' => 'manual.pdf']);
        foreach ([null, User::factory()->create()] as $actor) {
            if ($actor !== null) {
                $this->actingAs($actor, 'web');
            }
            $response = $this->getJson($url)->assertNotFound();
            $this->assertTrue($response->headers->hasCacheControlDirective('private'));
            $this->assertTrue($response->headers->hasCacheControlDirective('no-store'));
        }
    }

    public function test_tags_are_paginated_and_rename_preserves_git_history(): void
    {
        $owner = User::factory()->create();
        $repository = $this->createRepositoryWithHistory($owner);
        $runner = app(GitCommandRunner::class);
        foreach ([['tag', 'v1.0.0'], ['tag', '-a', 'v1.1.0', '-m', 'Second release'], ['push', 'origin', '--tags']] as $arguments) {
            $runner->run(operation: 'test-tags', arguments: $arguments, workingDirectory: $this->worktreePath);
        }
        $hash = $runner->run(operation: 'test-head', arguments: ['rev-parse', 'HEAD'], workingDirectory: $this->worktreePath);
        $this->actingAs($owner, 'web')->patchJson(route('api.v1.repositories.update', $repository), ['name' => ' Renamed-Project '])
            ->assertOk()->assertJsonPath('repository.name', 'renamed-project');
        $this->getJson(route('api.v1.repositories.tags', $repository).'?limit=1')
            ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('has_more', true)
            ->assertJsonPath('data.0.name', 'v1.1.0')->assertJsonPath('data.0.annotated', true)->assertJsonPath('data.0.commit', $hash);
        $this->getJson(route('api.v1.repositories.tags', $repository).'?limit=1&page=2')
            ->assertOk()->assertJsonPath('has_more', false)->assertJsonPath('data.0.name', 'v1.0.0')->assertJsonPath('data.0.annotated', false);
        $this->getJson(route('api.v1.repositories.commits', $repository))->assertOk()->assertJsonPath('data.0.hash', $hash);
    }

    public function test_commit_pages_have_no_gaps_or_duplicates(): void
    {
        $owner = User::factory()->create();
        $repository = $this->createRepositoryWithHistory($owner);
        $runner = app(GitCommandRunner::class);
        foreach ([['commit', '--allow-empty', '-m', 'Second commit'], ['commit', '--allow-empty', '-m', 'Third commit'], ['push', 'origin', 'main']] as $arguments) {
            $runner->run(operation: 'test-history-pages', arguments: $arguments, workingDirectory: $this->worktreePath);
        }
        $this->actingAs($owner, 'web');
        foreach ([1 => 'Third commit', 2 => 'Second commit', 3 => 'Initial repository content'] as $page => $subject) {
            $this->getJson(route('api.v1.repositories.commits', $repository).'?limit=1&page='.$page)
                ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.subject', $subject)->assertJsonPath('has_more', $page < 3);
        }
        $this->getJson(route('api.v1.repositories.commits', $repository).'?page=0')->assertUnprocessable();
    }

    public function test_tags_obey_private_repository_access_controls(): void
    {
        $owner = User::factory()->create();
        $repository = Repository::factory()->create(['owner_id' => $owner->id]);
        $this->getJson(route('api.v1.repositories.tags', $repository))->assertNotFound();
        $this->actingAs(User::factory()->create(), 'web')->getJson(route('api.v1.repositories.tags', $repository))->assertNotFound();
    }

    public function test_public_tags_can_be_read_without_signing_in(): void
    {
        $repository = $this->createRepositoryWithHistory(User::factory()->create(), public: true);
        $this->getJson(route('api.v1.repositories.tags', $repository))->assertOk()->assertJsonPath('data', [])->assertJsonPath('has_more', false);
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
