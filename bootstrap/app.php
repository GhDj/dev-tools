<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Tool input is data: trimming it changes hashes and encodings, and
        // turns a tab delimiter into an empty string.
        $middleware->trimStrings(except: [
            fn (Request $request) => $request->is('api/*'),
        ]);

        $middleware->web(prepend: [
            \App\Http\Middleware\CanonicalHost::class,
        ], append: [
            \Ghdj\VisitorTracker\Middleware\TrackVisitor::class,
            \App\Http\Middleware\VisitorPrivacy::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
