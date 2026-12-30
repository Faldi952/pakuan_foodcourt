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
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');

        $middleware->validateCsrfTokens(except: [
            'chatbot/*',
            'chatbot/ask',
        ]);

        $middleware->redirectGuestsTo(function (\Illuminate\Http\Request $request) {
            if ($request->is('tenant') || $request->is('tenant/*')) {
                return route('tenant.login');
            }
            return route('login');
        });

        $middleware->redirectUsersTo(function (\Illuminate\Http\Request $request) {
            if ($request->is('tenant') || $request->is('tenant/*') || \Illuminate\Support\Facades\Auth::guard('tenant')->check()) {
                return route('tenant.dashboard');
            }
            return route('admin.dashboard');
        });

        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
            'admin.or.mo' => \App\Http\Middleware\EnsureUserIsAdminOrMO::class,
            'admin.or.mo.or.gm' => EnsureUserIsAdminOrMOOrGM::class,
            'admin.or.mo.or.gm.or.spv' => EnsureUserIsAdminOrMOOrGMOrspv::class,
            'feature' => \App\Http\Middleware\CheckFeaturePermission::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (\Illuminate\Http\Exceptions\ThrottleRequestsException $e, \Illuminate\Http\Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Terlalu banyak percobaan dalam waktu singkat. Mohon tunggu 1 menit lalu coba lagi.',
                ], 429);
            }

            return redirect()->back()
                ->withInput($request->except(['captcha_answer', 'website_url', '_form_started_at']))
                ->withErrors(['captcha_answer' => 'Terlalu banyak percobaan dalam waktu singkat. Mohon tunggu 1 menit lalu coba kirim kembali.']);
        });

        $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, \Illuminate\Http\Request $request) {
            if ($request->is('tenant') || $request->is('tenant/*')) {
                if (\Illuminate\Support\Facades\Auth::guard('tenant')->check()) {
                    return redirect()->route('tenant.dashboard');
                }
                return redirect()->route('tenant.login')
                    ->with('status', 'Sesi halaman telah diperbarui otomatis. Silakan klik Masuk kembali.');
            }
            if ($request->is('admin') || $request->is('admin/*')) {
                if (\Illuminate\Support\Facades\Auth::guard('web')->check()) {
                    return redirect()->route('admin.dashboard');
                }
                return redirect()->route('login')
                    ->with('status', 'Sesi halaman telah diperbarui. Silakan login kembali.');
            }
        });
    })->create();
