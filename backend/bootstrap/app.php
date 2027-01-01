<?php

use App\Exceptions\GitCommandException;
use App\Exceptions\RepositoryBrowserException;
use App\Exceptions\RepositoryStorageException;
use App\Http\Middleware\PreventSensitiveCaching;
use App\Http\Middleware\RequestObservability;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function (): void {
            Route::middleware('api')
                ->group(base_path('routes/git.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(
            RequestObservability::class,
        );
        $middleware->append(PreventSensitiveCaching::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->report(function (Throwable $exception): ?bool {
            $request = app()->bound('request') ? request() : null;
            $route = $request?->route()?->getName();

            // Exception messages, previous exceptions and SQL bindings can contain
            // private repository contents or credentials. Retain only safe diagnostics.
            if ($exception instanceof GitCommandException
                || $exception instanceof RepositoryBrowserException
                || $exception instanceof RepositoryStorageException
                || $exception instanceof QueryException
                || (is_string($route) && Str::startsWith($route, ['api.v1.repositories.', 'git.', 'api.v1.auth.', 'api.v1.personal-access-tokens.']))) {
                Log::error('sensitive_operation_failed', [
                    'event' => 'sensitive_operation_failed',
                    'request_id' => $request?->attributes->get('request_id'),
                    'route' => $route,
                    'exception_class' => $exception::class,
                ]);

                return false;
            }

            return null;
        });

        $exceptions->respond(fn (Response $response): Response => PreventSensitiveCaching::apply(request(), $response));
    })
    ->create();
