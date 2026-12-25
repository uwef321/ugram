<?php

use App\Http\Controllers\FollowController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/people', [UserController::class, 'index'])->name('users.index');
    Route::get('/settings/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/settings/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/@{user}', [UserController::class, 'show'])->name('users.show');
    Route::get('/@{user}/followers', [FollowController::class, 'followers'])->name('users.followers');
    Route::get('/@{user}/following', [FollowController::class, 'following'])->name('users.following');
    Route::post('/@{user}/follow', [FollowController::class, 'toggle'])->name('follows.toggle');
});
