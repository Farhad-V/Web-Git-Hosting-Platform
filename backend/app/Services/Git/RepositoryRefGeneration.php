<?php

namespace App\Services\Git;

use App\Models\Repository;

class RepositoryRefGeneration
{
    public function __construct(private readonly RepositoryStorageService $storage, private readonly GitCommandRunner $git) {}

    /** These server-owned markers are inside the managed bare repository and backed up with it. */
    public function directory(Repository $repository, bool $create = false): string
    {
        $path = $this->storage->resolveExisting($repository).DIRECTORY_SEPARATOR.'gitforge-generations';
        abort_if(is_link($path), 503, 'Repository review state is unavailable.');
        if ($create && ! is_dir($path)) {
            abort_unless(@mkdir($path, 0700) || is_dir($path), 503, 'Repository review state is unavailable.');
        }

        return $path;
    }

    private function marker(Repository $repository, string $branch, bool $create): string
    {
        $directory = $this->directory($repository, $create);
        $ref = 'refs/heads/'.$branch;
        if (PHP_OS_FAMILY === 'Windows') {
            $ref = strtolower($ref);
        }
        $key = $this->git->run(operation: 'review-ref-key', arguments: ['--git-dir='.$this->storage->resolveExisting($repository), 'hash-object', '--stdin'], input: $ref);
        abort_unless(preg_match('/\A[0-9a-f]{40,64}\z/', $key), 503, 'Repository review state is unavailable.');

        return $directory.DIRECTORY_SEPARATOR.$key;
    }

    public function current(Repository $repository, string $branch): ?string
    {
        $path = $this->marker($repository, $branch, false);
        abort_if(is_link($path), 503, 'Repository review state is unavailable.');
        if (! is_file($path)) {
            return null;
        }
        $value = @file_get_contents($path);
        abort_unless(is_string($value) && preg_match('/\A[0-9a-f]{32}\z/', trim($value)), 503, 'Repository review state is unavailable.');

        return trim($value);
    }

    /** Caller holds the repository mutation lock. Missing state never matches an old approval. */
    public function ensure(Repository $repository, string $branch): string
    {
        return $this->current($repository, $branch) ?? $this->rotate($repository, $branch);
    }

    public function rotate(Repository $repository, string $branch): string
    {
        $path = $this->marker($repository, $branch, true);
        $generation = bin2hex(random_bytes(16));
        $temporary = $path.'.'.$generation;
        abort_if(is_link($path), 503, 'Repository review state is unavailable.');
        try {
            abort_unless(file_put_contents($temporary, $generation."\n", LOCK_EX) !== false && @rename($temporary, $path), 503, 'Repository review state is unavailable.');
        } finally {
            if (is_file($temporary)) {
                @unlink($temporary);
            }
        }

        return $generation;
    }
}
