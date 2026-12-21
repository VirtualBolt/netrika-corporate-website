<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Serve uploaded public storage files from disk (local) OR MySQL uploaded_images table (Vercel)
Route::get('/storage/{path}', function (string $path) {
    $cleanPath = ltrim($path, '/');

    // Prevent path traversal
    if (str_contains($cleanPath, '..')) {
        abort(404);
    }

    $baseDir = realpath(storage_path('app/public'));
    $fullPath = $baseDir ? realpath($baseDir . DIRECTORY_SEPARATOR . $cleanPath) : false;

    if ($baseDir && $fullPath && str_starts_with($fullPath, $baseDir . DIRECTORY_SEPARATOR) && is_file($fullPath)) {
        return response()->file($fullPath, [
            'Cache-Control' => 'public, max-age=31536000',
        ]);
    }

    $record = \App\Models\UploadedImage::where('path', $cleanPath)->first();
    if (! $record) {
        abort(404);
    }

    $binary = base64_decode($record->data, true);
    if ($binary === false) {
        abort(404);
    }

    return response($binary, 200, [
        'Content-Type' => $record->mime ?: 'image/webp',
        'Cache-Control' => 'public, max-age=31536000',
    ]);
})->where('path', '.*')->name('storage.fallback');

// Public Landing Page & Contact Submission
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sub-services/{slug}', function (string $slug) {
    $groups = config('subservices', []);
    foreach ($groups as $groupKey => $group) {
        foreach ($group['items'] as $item) {
            if ($item['slug'] === $slug) {
                $related = array_values(array_filter(
                    $group['items'],
                    static fn (array $i) => $i['slug'] !== $slug
                ));

                return view('subservice', [
                    'subService' => $item,
                    'groupKey' => $groupKey,
                    'groupLabel' => $group['label'],
                    'groupHeroImage' => $group['hero_image'] ?? 'images/hero1.jpg',
                    'relatedItems' => $related,
                    'subServiceGroups' => $groups,
                    'settings' => \App\Models\SiteSetting::getAllKeyed(),
                    'allServices' => \App\Models\Service::active()->ordered()->get(),
                ]);
            }
        }
    }

    abort(404);
})->name('subservices.show');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact.store');

// Admin Authentication (Simple Username + Password)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.submit');

    Route::middleware('auth:admin')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Homepage Content Editor
        Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

        // Services Management
        Route::resource('services', ServiceController::class);

        // Contact Submissions
        Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{message}', [MessageController::class, 'show'])->name('messages.show');
        Route::post('/messages/{message}/read', [MessageController::class, 'markRead'])->name('messages.read');
        Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
    });
});
