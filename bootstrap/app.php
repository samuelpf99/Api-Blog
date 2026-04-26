<?php

use App\Modules\Shared\Contracts\LogExceptionInterface;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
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
        $exceptions->render(function (LogExceptionInterface $e, Request $request) {
            Log::error($e->getMessageToLog());
            return HttpResponseHelper::error(message: 'An server error ocurred');
        });
        
        $exceptions->render(function (RouteNotFoundException $e, Request $request) {
            if (str_contains($e->getMessage(), 'login')) {
                Log::error($e->__toString());
                return HttpResponseHelper::error(message: 'User not authenticated', status: 403);
            }
        });
    })->create();
