<?php

use App\Http\Controllers\PageViewerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('page.viewer.form');
});

Route::get('/page-viewer', [PageViewerController::class, 'form'])->name('page.viewer.form');
Route::post('/', [PageViewerController::class, 'fetch'])->name('page.viewer.fetch');
