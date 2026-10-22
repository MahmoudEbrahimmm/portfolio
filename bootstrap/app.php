<?php

use App\Http\Middleware\CheckAdmin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
         $middleware->alias([
            'checkAdmin' => CheckAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (\Illuminate\Http\Exceptions\PostTooLargeException $e, $request) {
            return back()
                ->withInput()
                ->withErrors(['image' => 'حجم الملف المرفوع كبير جداً ويتجاوز الحد الأقصى المسموح به في السيرفر. يرجى اختيار ملف بحجم أصغر (أقل من 8 ميجابايت).'])
                ->with('error', 'حجم الملف المرفوع كبير جداً ويتجاوز الحد الأقصى المسموح به في السيرفر. يرجى اختيار صورة أصغر.');
        });
    })->create();
