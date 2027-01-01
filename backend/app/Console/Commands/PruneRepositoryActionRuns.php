<?php

namespace App\Console\Commands;

use App\Models\RepositoryActionRun;
use Illuminate\Console\Command;

class PruneRepositoryActionRuns extends Command
{
    protected $signature = 'gitforge:prune-action-runs {--apply : Permanently remove eligible terminal runs}';

    protected $description = 'Report or prune expired terminal repository action runs';

    public function handle(): int
    {
        $days = config('git.actions_retention_days');
        if (! is_int($days) || $days < 1 || $days > 3650) {
            $this->error('GIT_ACTIONS_RETENTION_DAYS must be between 1 and 3650.');

            return self::FAILURE;
        }
        $eligible = RepositoryActionRun::query()
            ->whereIn('status', ['success', 'failure', 'cancelled'])
            ->whereNotNull('finished_at')
            ->where('finished_at', '<', now()->subDays($days));
        if (! $this->option('apply')) {
            $this->info('Dry run: '.$eligible->count().' terminal action run(s) eligible. Use --apply to prune.');

            return self::SUCCESS;
        }
        // Single predicate-guarded delete: active or unfinished records cannot be removed.
        $this->info('Pruned '.$eligible->delete().' terminal action run(s).');

        return self::SUCCESS;
    }
}
