<?php

namespace App\Http\Controllers\Api\V1;

use App\Exceptions\GitCommandException;
use App\Exceptions\RepositoryStorageException;
use App\Http\Controllers\Controller;
use App\Models\PullRequest;
use App\Models\Repository;
use App\Models\RepositoryBranchProtection;
use App\Models\User;
use App\Services\Git\BranchProtectionService;
use App\Services\Git\RepositoryMutationLock;
use App\Services\Git\RepositoryWorkflowService;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class RepositoryBranchProtectionController extends Controller
{
    public function __construct(
        private readonly BranchProtectionService $protections,
        private readonly RepositoryMutationLock $lock,
        private readonly RepositoryWorkflowService $workflow,
    ) {}

    public function index(Repository $repository): JsonResponse
    {
        Gate::authorize('view', $repository);

        return response()->json(['data' => $this->protections->rules($repository)]);
    }

    public function save(Request $request, Repository $repository): JsonResponse
    {
        Gate::authorize('write', $repository);
        $input = $request->validate(['branch' => ['required', 'string', 'max:255'], 'reviewer_username' => ['required', 'string', 'max:39', 'exists:users,username']]);

        return $this->mutate($repository, function () use ($repository, $input) {
            $this->workflow->branchCommit($repository, $input['branch']);
            $reviewer = User::where('username', $input['reviewer_username'])->firstOrFail();

            return response()->json(['data' => $this->protections->save($repository, $input['branch'], $reviewer)]);
        });
    }

    public function destroy(Repository $repository, int $rule): JsonResponse
    {
        Gate::authorize('write', $repository);

        return $this->mutate($repository, function () use ($repository, $rule) {
            RepositoryBranchProtection::where('repository_id', $repository->id)->findOrFail($rule)->delete();

            return response()->json(['message' => 'Branch protection removed.']);
        });
    }

    public function review(Request $request, Repository $repository, int $pull): JsonResponse
    {
        Gate::authorize('view', $repository);
        $input = $request->validate([
            'decision' => ['required', Rule::in(['approved', 'changes_requested', 'withdrawn'])],
            'expected_head' => ['required', 'regex:/\A[0-9a-f]{40,64}\z/'],
            'expected_generation' => ['present', 'nullable', 'regex:/\A[0-9a-f]{32}\z/'],
        ]);

        return $this->mutate($repository, function () use ($request, $repository, $pull, $input) {
            // Recheck read eligibility under the same lock as nomination changes.
            Gate::authorize('view', $repository);
            $record = PullRequest::where('repository_id', $repository->id)->findOrFail($pull);
            $record = $this->workflow->reconcile($repository, $record);
            $head = $this->workflow->branchCommit($repository, $record->head_branch);
            abort_unless($head === $input['expected_head'], 409, 'The branch changed. Refresh and review the current changes.');
            $review = $this->protections->review($repository, $record, $request->user(), $head, $input['expected_generation'], $input['decision']);

            return response()->json(['data' => $review]);
        });
    }

    private function mutate(Repository $repository, callable $operation): JsonResponse
    {
        try {
            return $this->lock->run($repository, $operation);
        } catch (GitCommandException|RepositoryStorageException|LockTimeoutException $exception) {
            report($exception);
            abort(503, 'Repository storage is temporarily unavailable. Try again later.');
        }
    }
}
