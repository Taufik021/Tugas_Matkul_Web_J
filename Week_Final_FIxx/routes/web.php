<?php

use App\Http\Controllers\AdminToolController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\ToolController;
use App\Http\Controllers\WebAuthController;
use Illuminate\Support\Facades\Route;

// Halaman utama katalog penyewaan alat bangunan (publik)
Route::get('/', [ToolController::class, 'index'])->name('tools.index');
Route::get('/alat/{tool}', [ToolController::class, 'show'])->name('tools.show');
Route::get('/cek-sewa', [RentalController::class, 'track'])->name('rentals.track');

// Autentikasi Pengguna & Admin
Route::middleware('guest')->group(function () {
    Route::get('/login', [WebAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [WebAuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [WebAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [WebAuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [WebAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Alur penyewaan alat (wajib login user/admin)
Route::middleware('auth')->group(function () {
    Route::post('/sewa', [RentalController::class, 'store'])->name('rentals.store');
    Route::get('/sewa/sukses/{rental}', [RentalController::class, 'success'])->name('rentals.success');
    Route::get('/sewa-saya', [RentalController::class, 'myRentals'])->name('rentals.my');
    Route::patch('/sewa-saya/{rental}/batal', [RentalController::class, 'cancel'])->name('rentals.cancel');
});

// Panel Admin: Kelola Penyewaan, Kelola Alat Sewa, dan Promosi
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/rentals', [RentalController::class, 'adminIndex'])->name('admin.rentals.index');
    Route::patch('/admin/rentals/{rental}/status', [RentalController::class, 'updateStatus'])->name('admin.rentals.updateStatus');
    Route::delete('/admin/rentals/{rental}', [RentalController::class, 'destroy'])->name('admin.rentals.destroy');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('tools', AdminToolController::class)->except(['show']);
    });

    Route::resource('programs', ProgramController::class)->except(['show']);
});

Route::get('/robots.txt', function () {
    $lines = [
        'User-agent: *',
        'Allow: /',
        'Disallow: /api/',
        'Disallow: /admin/',
        'Disallow: /sewa-saya',
        'Disallow: /programs/create',
        'Disallow: /programs/*/edit',
        '',
        'Sitemap: ' . url('/sitemap.xml'),
    ];

    return response(implode("\n", $lines) . "\n", 200, [
        'Content-Type' => 'text/plain; charset=UTF-8',
        'Cache-Control' => 'public, max-age=3600',
    ]);
})->name('robots');

Route::get('/sitemap.xml', function () {
    $urls = [
        url('/'),
        url('/cek-sewa'),
    ];

    $xml = view('seo.sitemap', compact('urls'))->render();

    return response($xml, 200, [
        'Content-Type' => 'application/xml; charset=UTF-8',
        'Cache-Control' => 'public, max-age=3600',
    ]);
})->name('sitemap');

Route::get('/storage/{path}', function (string $path) {
    $baseDir = realpath(storage_path('app/public'));
    $fullPath = realpath(storage_path('app/public/' . $path));

    if (! $baseDir || ! $fullPath || ! str_starts_with($fullPath, $baseDir) || ! is_file($fullPath)) {
        abort(404);
    }

    return response()->file($fullPath, [
        'Cache-Control' => 'public, max-age=604800',
    ]);
})->where('path', '.*');
