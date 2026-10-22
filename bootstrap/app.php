<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\EnsureUserIsAdminOrMO;
use App\Http\Middleware\EnsureUserIsGM;
use App\Http\Middleware\EnsureUserIsAdminOrMOOrGM;
use App\Http\Middleware\EnsureUserIsSPV;
use App\Http\Middleware\EnsureUserIsAdminOrMOOrGMOrspv;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->validateCsrfTokens(except: [
            'chatbot/*',
            'chatbot/ask',
        ]);

        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
            'admin.or.mo' => \App\Http\Middleware\EnsureUserIsAdminOrMO::class,
            'admin.or.mo.or.gm' => EnsureUserIsAdminOrMOOrGM::class,
            'admin.or.mo.or.gm.or.spv' => EnsureUserIsAdminOrMOOrGMOrspv::class,
            'feature' => \App\Http\Middleware\CheckFeaturePermission::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
