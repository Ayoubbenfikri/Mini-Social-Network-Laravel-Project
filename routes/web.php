<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\FriendController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Storage;

// Route publique pour les fichiers uploadés
Route::get('/uploads/{path}', function ($path) {
    $fullPath = 'public/' . $path;
    if (!Storage::exists($fullPath)) {
        abort(404);
    }
    return response()->file(storage_path('app/' . $fullPath));
})->where('path', '.*');

// Routes publiques (non connecté)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Routes protégées (connecté)
Route::middleware('auth')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Accueil
    Route::get('/', [HomeController::class, 'index'])->name('home');
    
    // Profil
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile/{user?}', [ProfileController::class, 'show'])->name('profile');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/upload-avatar', [ProfileController::class, 'uploadAvatar'])->name('profile.avatar');
    Route::post('/profile/upload-cover', [ProfileController::class, 'uploadCover'])->name('profile.cover');
    Route::post('/profile/delete-avatar', [ProfileController::class, 'deleteAvatar'])->name('profile.delete-avatar');
    Route::post('/profile/delete-cover', [ProfileController::class, 'deleteCover'])->name('profile.delete-cover');
    
    // Posts
    Route::resource('posts', PostController::class);
    Route::post('/posts/{post}/like', [PostController::class, 'like'])->name('posts.like');
    Route::post('/posts/{post}/comment', [PostController::class, 'comment'])->name('posts.comment');
    
    // Amis
    Route::get('/friends', [FriendController::class, 'index'])->name('friends');
    Route::get('/friends/requests', [FriendController::class, 'requests'])->name('friends.requests');
    Route::post('/friends/{user}/add', [FriendController::class, 'add'])->name('friends.add');
    Route::post('/friends/{user}/accept', [FriendController::class, 'accept'])->name('friends.accept');
    Route::post('/friends/{user}/reject', [FriendController::class, 'reject'])->name('friends.reject');
    Route::delete('/friends/{user}/remove', [FriendController::class, 'remove'])->name('friends.remove');




    // Chat
    Route::get('/chat', [ChatController::class, 'index'])->name('chat');
    Route::get('/chat/{conversation}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{conversation}/send', [ChatController::class, 'send'])->name('chat.send');
    Route::get('/chat/{user}/start', [ChatController::class, 'start'])->name('chat.start');
    Route::get('/chat/{conversation}/messages', [ChatController::class, 'getNewMessages'])->name('chat.messages');
    Route::get('/chat/{conversation}/load', [ChatController::class, 'load'])->name('chat.load');
    Route::post('/chat/{conversation}/mark-seen', [ChatController::class, 'markSeen'])->name('chat.mark-seen');
    

    // Recherche
    Route::get('/search', [SearchController::class, 'index'])->name('search');
    Route::get('/search/ajax', [SearchController::class, 'ajax'])->name('search.ajax');
});