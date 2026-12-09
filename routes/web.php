<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MessagesController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

// Login / register / reset mot de passe (laravel/ui)
Auth::routes();

Route::get('/users', [UsersController::class, 'index'])->name('users.index');
Route::get('/users/{user}', [UsersController::class, 'show'])->name('users.show');

Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/about', [UserController::class, 'show'])->name('about');
    Route::get('/profil', [UserController::class, 'edit']);
    Route::post('/profil', [UserController::class, 'update']);

    Route::prefix('messages')->group(function () {
        Route::get('/', [MessagesController::class, 'index'])->name('messages');
        Route::get('create', [MessagesController::class, 'create'])->name('messages.create');
        Route::post('/', [MessagesController::class, 'store'])->name('messages.store');
        Route::get('{id}', [MessagesController::class, 'show'])->name('messages.show');
        Route::put('{id}', [MessagesController::class, 'update'])->name('messages.update');
    });

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('mur', [Admin\MurController::class, 'index'])->name('mur.index');
        Route::post('mur/{post}', [Admin\MurController::class, 'store'])->name('mur.store');
        Route::delete('likes/{post}', [Admin\LikesController::class, 'destroy'])->name('likes.destroy');
        Route::delete('comments/{comment}', [Admin\CommentsController::class, 'destroy'])->name('comments.destroy');

        Route::get('posts', [Admin\PostsController::class, 'index'])->name('posts.index');

        Route::get('photos/create', [Admin\PhotosController::class, 'create'])->name('photos.create');
        Route::post('photos', [Admin\PhotosController::class, 'store'])->name('photos.store');
        Route::get('videos/create', [Admin\VideosController::class, 'create'])->name('videos.create');
        Route::post('videos', [Admin\VideosController::class, 'store'])->name('videos.store');

        Route::get('events', [Admin\EventsController::class, 'index'])->name('events.index');
        Route::get('events/create', [Admin\EventsController::class, 'create'])->name('events.create');
        Route::post('events', [Admin\EventsController::class, 'store'])->name('events.store');

        Route::get('users', [Admin\UsersController::class, 'index'])->name('users.index');
        Route::get('users/{user}', [Admin\UsersController::class, 'show'])->name('users.show');
        Route::delete('users/{user}', [Admin\UsersController::class, 'destroy'])->name('users.destroy')->middleware('super');

        Route::get('friends', [Admin\FriendsController::class, 'index'])->name('friends.index');
        Route::post('friends/{user}', [Admin\FriendsController::class, 'store'])->name('friends.store');
        Route::put('friends/{friends}/{status}', [Admin\FriendsController::class, 'update'])->name('friends.update');
        Route::delete('friends/{friend}', [Admin\FriendsController::class, 'destroy'])->name('friends.destroy');
    });
});
