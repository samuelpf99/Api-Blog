<?php

use App\Modules\Auth\Exceptions\UserInvalidCredentialsException;
use App\Modules\Shared\Contracts\LogExceptionInterface;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Routing\Exception\RouteNotFoundException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {})
    ->withExceptions(function (Exceptions $exceptions): void {

        // $exceptions->dontReport([Exception::class]);
        $exceptions->shouldRenderJsonWhen(fn(Request $request, Throwable $e): bool => ($request->is('api/*') || $request->expectsJson()));
        $exceptions->render(function (LogExceptionInterface $e, Request $request) {

            if ($e instanceof LogExceptionInterface && $e instanceof Exception) {
                if (!$e->getPrevious()) {
                    Log::error($e->getMessageToLog());
                    return HttpResponseHelper::error(message: 'An unexpected error ocurred', status: Response::HTTP_INTERNAL_SERVER_ERROR);
                } else {
                    if ($e->getPrevious() instanceof UserInvalidCredentialsException) {
                        Log::error($e->getMessageToLog());
                        return HttpResponseHelper::error(message: 'Invalid credentials', status: Response::HTTP_UNAUTHORIZED);
                    } else {
                        Log::error($e->getMessageToLog());
                        return HttpResponseHelper::error(message: 'An unexpected error ocurred', status: Response::HTTP_INTERNAL_SERVER_ERROR);
                    }
                }
            }
        });

        $exceptions->render(function (RouteNotFoundException $e, Request $request) {
            if (str_contains($e->getMessage(), 'login')) {
                return HttpResponseHelper::error(message: 'User not authenticated', status: Response::HTTP_FORBIDDEN);
            }
        });
    })->create();
