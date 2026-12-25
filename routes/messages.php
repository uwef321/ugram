<?php

use App\Http\Controllers\MessageController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{user}', [MessageController::class, 'show'])->name('messages.show');
    Route::get('/messages/{user}/new', [MessageController::class, 'poll'])->name('messages.poll');
    Route::post('/messages/{user}', [MessageController::class, 'store'])->middleware('throttle:60,1')->name('messages.store');
});
