
<?php

use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\IsEmployer;
use App\Http\Middleware\IsJobSeeker;
use App\Http\Middleware\IsRegistrationCompleted;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

        $middleware->web(append: [
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);

        $middleware->redirectTo(users: fn() => route('login'));

        $middleware->alias([
            'is_registration_completed' => IsRegistrationCompleted::class,
            'is_job_seeker' => IsJobSeeker::class,
            'is_employer' => IsEmployer::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) =>
                $request->is('api/*') || $request->expectsJson()
        );

        $exceptions->render(function (
           AccessDeniedHttpException $exception,
            Request $request
        ) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'message' => $exception->getMessage() ?: 'Unauthorized',
                ], 403);
            }

            return redirect()->back()->with(
                'authorization_issue',
                'cannot access this page'
            );
        });

    })
    ->create();
