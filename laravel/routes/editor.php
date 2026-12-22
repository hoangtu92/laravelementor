<?php

use Illuminate\Support\Facades\Route;
use LaravElementor\Http\Controllers\EditorController;

Route::prefix(config('elementor.route'))
    ->middleware(config('elementor.middleware'))
    ->group(function () {
        // Behind <x-elementor::builder>: creates the model's document if needed, then edits it.
        Route::get('open', [EditorController::class, 'open'])->middleware('signed:relative')->name('elementor.open');
        Route::get('edit/{post}', [EditorController::class, 'edit'])->whereNumber('post')->name('elementor.edit');
        Route::get('preview', [EditorController::class, 'preview'])->name('elementor.preview');

        // Elementor sends its nonce (our CSRF token) in its own fields; the controller checks it.
        // The class Laravel uses for CSRF was renamed between versions.
        $csrf = array_filter([
            'Illuminate\\Foundation\\Http\\Middleware\\PreventRequestForgery',
            'Illuminate\\Foundation\\Http\\Middleware\\ValidateCsrfToken',
            'Illuminate\\Foundation\\Http\\Middleware\\VerifyCsrfToken',
        ], 'class_exists');

        // Template export is a plain download link; Elementor checks the token in it.
        Route::get('admin-ajax.php', [EditorController::class, 'download']);
        Route::post('admin-ajax.php', [EditorController::class, 'ajax'])->withoutMiddleware($csrf);
        Route::post('async-upload.php', [EditorController::class, 'upload'])->withoutMiddleware($csrf);
        Route::any('wp-json/{path?}', [EditorController::class, 'rest'])->where('path', '.*')->withoutMiddleware($csrf);
    });
