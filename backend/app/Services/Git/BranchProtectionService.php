<?php

namespace App\Services\Git;

use App\Models\PullRequest;
use App\Models\PullRequestReview;
use App\Models\Repository;
use App\Models\RepositoryActionRun;
use App\Models\RepositoryBranchProtection;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BranchProtectionService
{
    private const CHECK_NAMES = ['Commit object exists', 'Commit tree is readable', 'Git object connectivity'];

    public function __construct(private readonly RepositoryRefGeneration $generations) {}

    public function rule(Repository $repository, string $branch): ?RepositoryBranchProtection
    {
        $query = RepositoryBranchProtection::where('repository_id', $repository->id);

        // Windows refs may share a case-insensitive physical path. Never allow
        // a case-alias to evade a rule; Linux keeps exact, case-sensitive names.
        return (PHP_OS_FAMILY === 'Windows'
            ? $query->whereRaw('LOWER(branch) = ?', [mb_strtolower($branch)])
            : $query->where('branch', $branch))->first();
    }

    public function rules(Repository $repository): array
    {
        return RepositoryBranchProtection::where('repository_id', $repository->id)
            ->with('reviewer:id,username,name')->orderBy('branch')->get()->toArray();
    }

    /** Caller holds the mutation lock and has checked that the exact branch exists. */
    public function save(Repository $repository, string $branch, User $reviewer): RepositoryBranchProtection
    {
        if (PHP_OS_FAMILY === 'Windows' && preg_match('/[^\x20-\x7e]/', $branch)) {
            throw ValidationException::withMessages(['branch' => 'Protected branch names on Windows must use ASCII characters.']);
        }

        return DB::transaction(function () use ($repository, $branch, $reviewer) {
            $rule = $this->rule($repository, $branch);
            abort_if($rule && $rule->branch !== $branch, 409, 'Use the existing protected branch name to update its rule.');
            if ($rule && $rule->reviewer_id !== $reviewer->id) {
                PullRequestReview::where('repository_branch_protection_id', $rule->id)->update(['decision' => 'withdrawn']);
            }
            $rule = RepositoryBranchProtection::updateOrCreate(['repository_id' => $repository->id, 'branch' => $branch], ['reviewer_id' => $reviewer->id]);

            return $rule->load('reviewer:id,username,name');
        });
    }

    /** Native receive-pack gets a trusted temporary hook and exact protected refs. */
    public function withPushPolicy(Repository $repository, callable $receive): mixed
    {
        $branches = RepositoryBranchProtection::where('repository_id', $repository->id)->pluck('branch');
        // No rules or tracked generations: retain the original native transport.
        if ($branches->isEmpty() && ! is_dir($this->generations->directory($repository))) {
            return $receive(null);
        }
        $this->generations->directory($repository, true);
        $directory = sys_get_temp_dir().DIRECTORY_SEPARATOR.'gitforge-receive-'.bin2hex(random_bytes(16));
        abort_unless(@mkdir($directory, 0700), 503, 'Unable to prepare branch protection.');
        try {
            $refs = $branches->map(fn (string $branch) => 'refs/heads/'.$branch)->implode("\n");
            $hook = $directory.DIRECTORY_SEPARATOR.'pre-receive';
            abort_unless(copy(resource_path('git/pre-receive'), $hook)
                && chmod($hook, 0700)
                && file_put_contents($directory.DIRECTORY_SEPARATOR.'protected-refs', $refs."\n") !== false
                && file_put_contents($directory.DIRECTORY_SEPARATOR.'nonce', bin2hex(random_bytes(16))) !== false
                && (PHP_OS_FAMILY !== 'Windows' || file_put_contents($directory.DIRECTORY_SEPARATOR.'case-insensitive', '') !== false),
                503, 'Unable to prepare branch protection.');

            return $receive(str_replace('\\', '/', $directory));
        } finally {
            foreach (['pre-receive', 'protected-refs', 'nonce', 'commands', 'case-insensitive'] as $name) {
                $path = $directory.DIRECTORY_SEPARATOR.$name;
                if (is_file($path)) {
                    @unlink($path);
                }
            }
            @rmdir($directory);
        }
    }

    public function status(Repository $repository, PullRequest $pull, ?string $head, ?int $actorId): array
    {
        $rule = $this->rule($repository, $pull->base_branch);
        if (! $rule) {
            return ['protected' => false, 'merge_allowed' => true];
        }
        $supported = PHP_OS_FAMILY !== 'Windows' || ! preg_match('/[^\x20-\x7e]/', $pull->head_branch);
        $generation = $head === null || ! $supported ? null : $this->generations->current($repository, $pull->head_branch);
        $review = PullRequestReview::where('pull_request_id', $pull->id)->where('repository_branch_protection_id', $rule->id)->first();
        $reviewCurrent = $review && $generation !== null && $review->head_commit === $head && $review->head_generation === $generation && $review->reviewer_id === $rule->reviewer_id && $review->reviewer_id !== $pull->author_id;
        $reviewStatus = $reviewCurrent ? $review->decision : ($review ? 'stale' : 'missing');
        $run = $head === null ? null : RepositoryActionRun::where('repository_id', $repository->id)->where('branch', $pull->head_branch)->where('commit', $head)->latest('id')->first();
        $runCurrent = $run && $generation !== null && $run->head_generation === $generation;
        $checkStatus = $runCurrent ? $run->status : ($run ? 'stale' : 'missing');
        $checksSuccessful = $runCurrent && $run->status === 'success'
            && array_column($run->steps ?? [], 'name') === self::CHECK_NAMES
            && array_column($run->steps ?? [], 'status') === ['success', 'success', 'success'];
        if ($checkStatus === 'success' && ! $checksSuccessful) {
            $checkStatus = 'incomplete';
        }

        return [
            'protected' => true,
            'rule_id' => $rule->id,
            'reviewer' => $rule->reviewer()->first(['id', 'username', 'name']),
            'head_generation' => $generation,
            'review_status' => $supported ? $reviewStatus : 'unsupported_branch_name',
            'review_id' => $review?->id,
            'check_status' => $supported ? $checkStatus : 'unsupported_branch_name',
            'check_run_id' => $run?->id,
            'can_review' => $actorId === $rule->reviewer_id && $actorId !== $pull->author_id
                && in_array($pull->status, ['open', 'merging'], true) && $head !== null && $supported,
            'merge_allowed' => $reviewStatus === 'approved' && $checksSuccessful,
        ];
    }

    /** The caller holds the lock and has verified the current native head. */
    public function review(Repository $repository, PullRequest $pull, User $actor, string $head, ?string $expectedGeneration, string $decision): PullRequestReview
    {
        $rule = $this->rule($repository, $pull->base_branch);
        abort_unless($rule && $rule->reviewer_id === $actor->id && $pull->author_id !== $actor->id, 403, 'Only the nominated non-author reviewer may review this pull request.');
        abort_unless(in_array($pull->status, ['open', 'merging'], true), 409, 'Only an open pull request can be reviewed.');
        abort_if(PHP_OS_FAMILY === 'Windows' && preg_match('/[^\x20-\x7e]/', $pull->head_branch), 422, 'Protected pull request source names on Windows must use ASCII characters.');
        $current = $this->generations->current($repository, $pull->head_branch);
        abort_unless($current === $expectedGeneration, 409, 'The branch changed. Refresh and review the current changes.');
        $generation = $this->generations->ensure($repository, $pull->head_branch);

        return PullRequestReview::updateOrCreate(['pull_request_id' => $pull->id, 'repository_branch_protection_id' => $rule->id], [
            'reviewer_id' => $actor->id, 'decision' => $decision, 'head_commit' => $head, 'head_generation' => $generation,
        ]);
    }

    /** Persist evidence before the native compare-and-swap ref commit. */
    public function mergeEvidence(Repository $repository, PullRequest $pull, string $head): ?array
    {
        $status = $this->status($repository, $pull, $head, null);
        if (! $status['protected']) {
            return null;
        }
        abort_unless($status['review_status'] === 'approved', 409, 'Protected branch requires approval of the current head from its nominated non-author reviewer.');
        abort_unless($status['merge_allowed'], 409, 'Protected branch requires the latest successful built-in Actions checks for the current head.');

        return [
            'rule_id' => $status['rule_id'],
            'review_id' => $status['review_id'],
            'reviewer_id' => $status['reviewer']->id,
            'check_run_id' => $status['check_run_id'],
            'head_commit' => $head,
            'head_generation' => $status['head_generation'],
            'review_decision' => 'approved',
            'check_result' => 'success',
            'required_checks' => self::CHECK_NAMES,
            'verified_at' => now()->toIso8601String(),
        ];
    }
}
