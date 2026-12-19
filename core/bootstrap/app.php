<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Throwable;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(fn () => route('dashboard.login'));
        $middleware->redirectUsersTo(fn () => route('dashboard.home'));
        // behind nginx (the host's, then the container's): trust X-Forwarded-Proto so URLs come out as https.
        // Safe: the app port is published on 127.0.0.1 only, so only the proxies reach it.
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // dashboard forms only: the website (API) keeps the plain 422 message
        $exceptions->render(function (\App\Exceptions\PhoneAlreadyTaken $e, Request $request) {
            return $request->is('dashboard/*') && ! $request->expectsJson()
                ? \App\Support\DuplicatePhoneReply::redirect($e, $request->user())
                : null;
        });
        // «(وفي N أخطاء تانية)» with the right Arabic wording for N
        $exceptions->respond(function ($response, Throwable $e) {
            if ($e instanceof \Illuminate\Validation\ValidationException && $response instanceof \Illuminate\Http\JsonResponse) {
                $data = $response->getData(true);
                if (is_string($data['message'] ?? null)) {
                    $data['message'] = \App\Support\ArabicCount::fixMessage($data['message']);
                    $response->setData($data);
                }
            }

            return $response;
        });
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
