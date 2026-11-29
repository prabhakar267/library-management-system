<?php

use App\Exceptions\DomainHttpException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Equivalentes aos filtros `auth` e `guest` do app/filters.php do 4.2.
        $middleware->redirectGuestsTo('/sign-in');
        $middleware->redirectUsersTo('/');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $rendersJson = fn (Request $request) => $request->is('api/*') || $request->expectsJson();

        $exceptions->shouldRenderJsonWhen($rendersJson);

        // Fora do AJAX devolve null e o Laravel trata como HttpException comum.
        $exceptions->render(function (DomainHttpException $e, Request $request) use ($rendersJson) {
            if ($rendersJson($request)) {
                return response()->json(['message' => $e->getMessage()], $e->getStatusCode());
            }
        });
    })->create();
