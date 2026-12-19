<?php

use App\Http\Controllers\ProgramController;
use App\Http\Controllers\ToolController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ToolController::class, 'index'])->name('tools.index');
// TODO 4: Mendaftarkan route CRUD web untuk halaman program.
Route::resource('programs', ProgramController::class)->except(['show']);

Route::get('/sitemap.xml', function () {
    $urls = [
        url('/'),
        url('/programs'),
    ];

    $xml = view('seo.sitemap', compact('urls'))->render();

    return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
})->name('sitemap');

Route::get('/storage/{path}', function (string $path) {
    $baseDir = realpath(storage_path('app/public'));
    $fullPath = realpath(storage_path('app/public/' . $path));

    if (! $baseDir || ! $fullPath || ! str_starts_with($fullPath, $baseDir) || ! is_file($fullPath)) {
        abort(404);
    }

    return response()->file($fullPath);
})->where('path', '.*');
