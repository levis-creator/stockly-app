<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocumentationController;
use App\Http\Controllers\SwaggerController;

Route::get('/', function () {
    return view('welcome');
});

// Swagger UI routes
Route::get('/api-docs', [SwaggerController::class, 'index'])->name('swagger-ui');
Route::get('/api-docs/spec', [SwaggerController::class, 'spec'])->name('api-spec');
Route::get('/api-docs/test', [SwaggerController::class, 'test'])->name('swagger-test');

// Documentation routes
Route::middleware(['auth'])->group(function () {
    Route::get('/docs', [DocumentationController::class, 'index'])->name('docs.index');
    Route::get('/docs/{version}/{page?}', [DocumentationController::class, 'show'])->name('docs.show');
});
