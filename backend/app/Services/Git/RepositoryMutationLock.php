<?php

namespace App\Services\Git;

use App\Models\Repository;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;

class RepositoryMutationLock
{
    public function __construct(private readonly RepositoryStorageService $storage) {}

    /** A cache lease is an admission gate; a local file lock survives lease expiry. */
    public function run(Repository $repository, callable $operation): mixed
    {
        return Cache::lock('repository-merge-'.$repository->id, 120)->block(5, function () use ($repository, $operation) {
            $path = $this->storage->resolveExisting($repository).DIRECTORY_SEPARATOR.'gitforge-mutation.lock';
            abort_if(is_link($path), 503, 'Repository mutation lock is unavailable.');
            $handle = @fopen($path, 'c+b');
            abort_if($handle === false, 503, 'Repository mutation lock is unavailable.');
            try {
                $deadline = microtime(true) + 5;
                do {
                    if (flock($handle, LOCK_EX | LOCK_NB)) {
                        $marker = dirname($path).DIRECTORY_SEPARATOR.'gitforge-mutation-inflight';
                        try {
                            // A hard-killed PHP parent could leave its Git subprocess alive.
                            // Refuse subsequent mutations until an operator verifies that no
                            // orphaned writer remains. Normal exceptions clear the marker.
                            abort_if(file_exists($marker) || is_link($marker), 503, 'A previous repository mutation was interrupted. Verify writer shutdown before recovery.');
                            $lease = @fopen($marker, 'x+b');
                            abort_if($lease === false, 503, 'Repository mutation marker is unavailable.');
                            try {
                                $token = bin2hex(random_bytes(16));
                                abort_unless(fwrite($lease, $token) === strlen($token) && fflush($lease) && fsync($lease), 503, 'Repository mutation marker cannot be persisted.');
                            } finally {
                                fclose($lease);
                            }
                            try {
                                return $operation();
                            } finally {
                                // Only this locked operation owns the marker. Failure to
                                // remove it leaves the repository safely blocked.
                                @unlink($marker);
                            }
                        } finally {
                            flock($handle, LOCK_UN);
                        }
                    }
                    usleep(50_000);
                } while (microtime(true) < $deadline);
                throw new LockTimeoutException;
            } finally {
                fclose($handle);
            }
        });
    }
}
