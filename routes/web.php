<?php

use App\Http\Controllers\ToolController;
use App\Support\ToolCatalog;
use Illuminate\Support\Facades\Route;

Route::get('/', [ToolController::class, 'index'])->name('home');

Route::prefix('tools')->name('tools.')->group(function () {
    Route::get('/csv', [ToolController::class, 'csv'])->name('csv');
    Route::get('/yaml', [ToolController::class, 'yaml'])->name('yaml');
    Route::get('/json', [ToolController::class, 'json'])->name('json');
    Route::get('/markdown', [ToolController::class, 'markdown'])->name('markdown');
    Route::get('/sql', [ToolController::class, 'sql'])->name('sql');
    Route::get('/base64', [ToolController::class, 'base64'])->name('base64');
    Route::get('/uuid', [ToolController::class, 'uuid'])->name('uuid');
    Route::get('/hash', [ToolController::class, 'hash'])->name('hash');
    Route::get('/url', [ToolController::class, 'url'])->name('url');
    Route::get('/code-editor', [ToolController::class, 'codeEditor'])->name('code-editor');
    Route::get('/regex', [ToolController::class, 'regex'])->name('regex');
    Route::get('/base-converter', [ToolController::class, 'baseConverter'])->name('base-converter');
    Route::get('/slug-generator', [ToolController::class, 'slugGenerator'])->name('slug-generator');
    Route::get('/color-picker', [ToolController::class, 'colorPicker'])->name('color-picker');
    Route::get('/qr-code', [ToolController::class, 'qrCode'])->name('qr-code');
    Route::get('/html-entity', [ToolController::class, 'htmlEntity'])->name('html-entity');
    Route::get('/text-case', [ToolController::class, 'textCase'])->name('text-case');
    Route::get('/password', [ToolController::class, 'password'])->name('password');
    Route::get('/lorem', [ToolController::class, 'lorem'])->name('lorem');
    Route::get('/cron', [ToolController::class, 'cron'])->name('cron');
    Route::get('/jwt', [ToolController::class, 'jwt'])->name('jwt');
    Route::get('/timestamp', [ToolController::class, 'timestamp'])->name('timestamp');
    Route::get('/diff', [ToolController::class, 'diff'])->name('diff');
    Route::get('/sort-lines', [ToolController::class, 'sortLines'])->name('sort-lines');
    Route::get('/json-to-typescript', [ToolController::class, 'jsonToTypescript'])->name('json-to-typescript');
    Route::get('/chmod', [ToolController::class, 'chmod'])->name('chmod');
    Route::get('/subnet', [ToolController::class, 'subnet'])->name('subnet');
    Route::get('/http-status', [ToolController::class, 'httpStatus'])->name('http-status');
});

// Static Pages
Route::view('/privacy', 'privacy')->name('privacy');
Route::view('/about', 'about')->name('about');

// Discovery files for search and answer engines (robots.txt is a static file)
Route::get('/sitemap.xml', function () {
    $tools = ToolCatalog::all();
    $latest = max(array_column($tools, 'updated'));

    $urls = [
        ['loc' => url('/'), 'lastmod' => $latest],
        ...array_map(fn (array $tool) => [
            'loc' => route($tool['route']),
            'lastmod' => $tool['updated'],
        ], array_values($tools)),
        ['loc' => route('about'), 'lastmod' => $latest],
        ['loc' => route('privacy')],
    ];

    return response()
        ->view('sitemap', compact('urls'))
        ->header('Content-Type', 'application/xml');
})->name('sitemap');

Route::get('/llms.txt', function () {
    return response()
        ->view('llms', ['tools' => ToolCatalog::all()])
        ->header('Content-Type', 'text/plain; charset=UTF-8');
})->name('llms');
