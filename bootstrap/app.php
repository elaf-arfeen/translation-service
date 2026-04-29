<?php

use App\Enums\HttpStatusEnum;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\HandleCors;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Validation\ValidationException;
use App\Services\ResponseService;
use Illuminate\Auth\AuthenticationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // API middleware group
        $middleware->group('api', [
            HandleCors::class,
            EnsureFrontendRequestsAreStateful::class,
            ThrottleRequests::class . ':api', // uses "api" limiter
            SubstituteBindings::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Authentication  Error
        $exceptions->render(function (AuthenticationException $e, $request) {

            if ($request->expectsJson()) {
                return ResponseService::error(
                    config('app.debug') ? $e->getMessage() : 'Unauthenticated.',
                    null,
                    HttpStatusEnum::UNAUTHORIZED
                );
            }
            return null;
        });

        // Validation Error
        $exceptions->render(function (ValidationException $e, $request) {
            if ($request->expectsJson()) {
                $errors = $e->errors();
                $firstMessage = collect($errors)->flatten()->first();
                return ResponseService::error(
                    $firstMessage ?: 'Validation failed',
                    $errors,
                    HttpStatusEnum::VALIDATION_ERROR
                );
            }
            return null;
        });

        // Not found Error
        $exceptions->render(function (NotFoundHttpException $e, $request) {
            if ($request->expectsJson()) {
                return ResponseService::error(
                    $e->getMessage() ?: 'Resource not found',
                    null,
                    HttpStatusEnum::NOT_FOUND
                );
            }
            return null;
        });

        // invalid argumetnexception Error
        $exceptions->render(function (InvalidArgumentException $e, $request) {
            if ($request->expectsJson()) {
                return ResponseService::error(
                    $e->getMessage() ?: 'Bad Request',
                    null,
                    HttpStatusEnum::BAD_REQUEST
                );
            }
            return null;
        });

        $exceptions->render(function (AccessDeniedHttpException $e,$request) {
            if ($request->expectsJson()) {
                 return ResponseService::error(
                    config('app.debug') ? $e->getMessage() : 'Unauthorize.',
                    null,
                    HttpStatusEnum::FORBIDDEN
                );
            }
             return null;
        });

        // All other errors
        $exceptions->render(function (\Throwable $e, $request) {
            if ($request->expectsJson()) {
                return ResponseService::error(
                    config('app.debug') ? $e->getMessage() : 'Server error',
                    null,
                    HttpStatusEnum::SERVER_ERROR
                );
            }
            return null;
        });
    })->create();
