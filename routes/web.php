<?php

use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EventDispatchController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::controller(DocumentController::class)->group(function () {
    Route::get('/upload', 'upload');
});

Route::controller(EventDispatchController::class)->group(function () {
    Route::post('/dispatch', 'dispatch')->withoutMiddleware([Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);
});
