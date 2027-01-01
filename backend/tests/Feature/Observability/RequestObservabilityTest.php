<?php

namespace Tests\Feature\Observability;

use App\Exceptions\GitCommandException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Mockery;
use Tests\TestCase;

class RequestObservabilityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::get(
            '/observability-test',
            function () {
                return response()->json([
                    'status' => 'ok',
                ]);
            },
        )->name(
            'observability.test',
        );
    }

    public function test_private_route_parameters_and_exception_contents_are_not_logged(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'gitforge-private-log-');
        try {
            config(['logging.default' => 'privacy-test', 'logging.channels.privacy-test' => [
                'driver' => 'single', 'path' => $path, 'level' => 'debug',
            ]]);
            Route::get('/api/v1/privacy-fixture/{name}', function () {
                throw new GitCommandException('private-read', 1, 'PRIVATE-FIXTURE-CONTENT',
                    new \RuntimeException('PRIVATE-FIXTURE-TOKEN'));
            })->name('api.v1.repositories.privacy-test');

            $response = $this->getJson('/api/v1/privacy-fixture/PRIVATE-FIXTURE-REPOSITORY', [
                'Authorization' => 'Bearer PRIVATE-FIXTURE-AUTH',
            ])->assertStatus(500);
            $this->assertTrue($response->headers->hasCacheControlDirective('no-store'));
            $log = file_get_contents($path);
            $this->assertStringContainsString('sensitive_operation_failed', $log);
            $this->assertStringContainsString('api.v1.repositories.privacy-test', $log);
            $this->assertStringNotContainsString('PRIVATE-FIXTURE-', $log);
        } finally {
            unlink($path);
        }
    }

    public function test_request_receives_server_generated_correlation_id(): void
    {
        Log::spy();

        $response = $this->getJson(
            '/observability-test',
            [
                'X-Request-ID' => 'client-controlled-id',
            ],
        );

        $response->assertOk()
            ->assertJson([
                'status' => 'ok',
            ]);

        $requestId = $response->headers->get(
            'X-Request-ID',
        );

        $this->assertIsString(
            $requestId,
        );

        $this->assertNotSame(
            '',
            $requestId,
        );

        $this->assertNotSame(
            'client-controlled-id',
            $requestId,
        );

        $this->assertMatchesRegularExpression(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i',
            $requestId,
        );
    }

    public function test_request_start_and_completion_use_same_request_id(): void
    {
        Log::spy();

        $response = $this->getJson(
            '/observability-test',
        );

        $response->assertOk();

        $requestId = $response->headers->get(
            'X-Request-ID',
        );

        Log::shouldHaveReceived(
            'info',
        )->with(
            'request_started',
            Mockery::on(
                function (array $context) use ($requestId): bool {
                    return $context['event'] === 'request_started'
                        && $context['request_id'] === $requestId
                        && $context['method'] === 'GET'
                        && $context['path'] === null
                        && $context['actor_state'] === 'anonymous';
                },
            ),
        )->once();

        Log::shouldHaveReceived(
            'info',
        )->with(
            'request_completed',
            Mockery::on(
                function (array $context) use ($requestId): bool {
                    return $context['event'] === 'request_completed'
                        && $context['request_id'] === $requestId
                        && $context['route'] === 'observability.test'
                        && $context['path'] === 'observability-test'
                        && $context['status_code'] === 200
                        && $context['result'] === 'completed'
                        && is_float($context['duration_ms'])
                        && $context['duration_ms'] >= 0;
                },
            ),
        )->once();
    }

    public function test_sensitive_request_data_is_not_in_request_log_context(): void
    {
        Log::spy();

        $this->postJson(
            '/observability-test',
            [
                'password' => 'do-not-log-password',
                'token' => 'do-not-log-token',
            ],
            [
                'Authorization' => 'Bearer do-not-log-authorization',
            ],
        );

        Log::shouldHaveReceived(
            'info',
        )->with(
            'request_started',
            Mockery::on(
                function (array $context): bool {
                    $serialized = json_encode(
                        $context,
                    );

                    return ! str_contains(
                        $serialized,
                        'do-not-log-password',
                    )
                        && ! str_contains(
                            $serialized,
                            'do-not-log-token',
                        )
                        && ! str_contains(
                            $serialized,
                            'do-not-log-authorization',
                        )
                        && ! array_key_exists(
                            'authorization',
                            $context,
                        )
                        && ! array_key_exists(
                            'body',
                            $context,
                        );
                },
            ),
        )->once();
    }
}
