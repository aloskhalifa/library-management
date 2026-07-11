<?php

use App\Http\Middleware\GlobalApiKey;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->api(prepend: [
            GlobalApiKey::class,
        ]);

        $middleware->priority([
            GlobalApiKey::class,
            Authenticate::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) => $request->is('api/*'),
        );

        $exceptions->render(function (
            ValidationException $e,
        ) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors(),
            ], 422);
        });

        $exceptions->render(function (
            MethodNotAllowedHttpException $e,
        ) {
            return response()->json([
                'status' => false,
                'message' => 'Method not allowed.',
            ], 405);
        });

        $exceptions->render(function (
            \Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException $e,
            Request $request
        ) {
            return response()->json([
                'status' => false,
                'message' => $message = $request->header('Authorization')
                    ? 'Invalid username or password.'
                    : 'Unauthenticated.',
            ], 401);
        });
    })->create();
