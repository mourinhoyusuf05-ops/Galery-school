<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login/member', [AuthController::class, 'loginAsMember'])
    ->middleware('throttle:12,1')
    ->name('login.member');
Route::post('/login/admin', [AuthController::class, 'loginAsAdmin'])
    ->middleware('throttle:8,1')
    ->name('login.admin');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('visitor')->group(function () {
    Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');

    Route::post('/photos/{photo}/like', [LikeController::class, 'toggle'])->name('likes.toggle');
    Route::post('/photos/{photo}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::patch('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
});

Route::middleware(['visitor', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');

    Route::post('/photos', [PhotoController::class, 'store'])->name('photos.store');
    Route::delete('/photos/{photo}', [PhotoController::class, 'destroy'])->name('photos.destroy');
    Route::get('/photos/{photo}/edit', [PhotoController::class, 'edit'])->name('photos.edit');
    Route::patch('/photos/{photo}', [PhotoController::class, 'update'])->name('photos.update');

    Route::get('/albums/create', [AlbumController::class, 'create'])->name('albums.create');
    Route::post('/albums', [AlbumController::class, 'store'])->name('albums.store');
    Route::delete('/albums/{album}', [AlbumController::class, 'destroy'])->name('albums.destroy');
    Route::patch('/albums/{album}/comments', [AlbumController::class, 'toggleComments'])->name('albums.comments.toggle');

    Route::get('/locations/create', [LocationController::class, 'create'])->name('locations.create');
    Route::post('/locations', [LocationController::class, 'store'])->name('locations.store');
    Route::delete('/locations/{location}', [LocationController::class, 'destroy'])->name('locations.destroy');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/logo', [ProfileController::class, 'removeLogo'])->name('profile.logo.destroy');
});
