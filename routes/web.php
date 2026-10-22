<?php

use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Dashboard\NotificationController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;


Route::get('/',[HomeController::class,'index'])->name('home');

Route::get('/notifications/read/{id}', [NotificationController::class, 'read'])
    ->name('notifications.read');

Route::get('projects/view/all',[HomeController::class,'projects'])->name('all');

Route::post('/contact', [\App\Http\Controllers\Dashboard\ContactController::class, 'store'])->name('dashboard.contacts.store');


// ══════════════════════════════════════════════════════════════════
// Utility Routes — محمية بـ secret token من .env
// الاستخدام: /seeder-admin?token=xxxx  أو  /clear-cache?token=xxxx
// ══════════════════════════════════════════════════════════════════
Route::middleware('throttle:5,1')->group(function () {

    // ── Run AdminUserSeeder ────────────────────────────────────────
    Route::get('/seeder-admin', function () {
        $token = config('app.admin_utility_token');
        if (!$token || request('token') !== $token) {
            abort(403, 'Forbidden: Invalid or missing token.');
        }
        try {
            Artisan::call('db:seed', ['--class' => 'AdminUserSeeder', '--force' => true]);
            $output = Artisan::output();
            return response()->json([
                'status'  => 'success',
                'message' => 'AdminUserSeeder ran successfully.',
                'output'  => trim($output),
                'time'    => now()->toDateTimeString(),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    })->name('utility.seeder');

    // ── Clear All Caches ───────────────────────────────────────────
    Route::get('/clear-cache', function () {
        $token = config('app.admin_utility_token');
        if (!$token || request('token') !== $token) {
            abort(403, 'Forbidden: Invalid or missing token.');
        }
        try {
            Artisan::call('cache:clear');
            Artisan::call('view:clear');
            Artisan::call('config:clear');
            Artisan::call('route:clear');
            Cache::flush();
            return response()->json([
                'status'  => 'success',
                'message' => 'All caches cleared successfully.',
                'cleared' => ['application cache', 'view cache', 'config cache', 'route cache'],
                'time'    => now()->toDateTimeString(),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    })->name('utility.clear-cache');

});


require __DIR__.'/auth.php';
require __DIR__.'/dashboard.php';
