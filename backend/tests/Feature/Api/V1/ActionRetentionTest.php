<?php

namespace Tests\Feature\Api\V1;

use App\Models\Repository;
use App\Models\RepositoryActionRun;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ActionRetentionTest extends TestCase
{
    use RefreshDatabase;

    public function test_retention_is_opt_in_idempotent_and_preserves_active_and_recent_runs(): void
    {
        $this->freezeTime();
        config(['git.actions_retention_days' => 14]);
        $repository = Repository::factory()->create();
        $create = fn (string $status, $finishedAt) => RepositoryActionRun::create([
            'repository_id' => $repository->id,
            'actor_id' => $repository->owner_id,
            'branch' => 'main',
            'commit' => str_repeat('a', 40),
            'status' => $status,
            'steps' => [],
            'log' => str_repeat('x', 8192),
            'finished_at' => $finishedAt,
        ]);
        $old = collect(['success', 'failure', 'cancelled'])->map(fn ($status) => $create($status, now()->subDays(15)));
        $preserve = collect([
            $create('success', now()->subDays(13)),
            $create('queued', null),
            $create('in_progress', null),
            $create('failure', null),
        ]);
        $before = RepositoryActionRun::sum(DB::raw('length(log)'));
        $this->artisan('gitforge:prune-action-runs')->expectsOutputToContain('Dry run: 3')->assertSuccessful();
        $this->assertDatabaseCount('repository_action_runs', 7);
        $this->artisan('gitforge:prune-action-runs', ['--apply' => true])->expectsOutputToContain('Pruned 3')->assertSuccessful();
        foreach ($old as $run) {
            $this->assertModelMissing($run);
        }
        foreach ($preserve as $run) {
            $this->assertModelExists($run);
        }
        $this->assertSame(24576, (int) $before - (int) RepositoryActionRun::sum(DB::raw('length(log)')));
        $this->artisan('gitforge:prune-action-runs', ['--apply' => true])->expectsOutputToContain('Pruned 0')->assertSuccessful();
        $this->getJson('/api/v1/actions/prune')->assertNotFound();
        $this->postJson('/api/v1/actions/prune')->assertNotFound();
    }

    public function test_invalid_retention_does_not_prune(): void
    {
        config(['git.actions_retention_days' => 0]);
        $this->artisan('gitforge:prune-action-runs', ['--apply' => true])->expectsOutputToContain('must be between')->assertFailed();
    }
}
