<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Static pages
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');

// Dashboard (only for authenticated + verified users)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Public Contact Form
Route::get('/contact', [ContactController::class, 'create'])->name('contacts.create');
Route::post('/contact', [ContactController::class, 'store'])->name('contacts.store');

// Authenticated User Routes

Route::middleware(['auth'])->group(function () {

    // Admin Contact Messages
    Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');
    Route::get('/contacts/{contact}', [ContactController::class, 'show'])->name('contacts.show');
    Route::delete('/contacts/{contact}', [ContactController::class, 'destroy'])->name('contacts.destroy');

    //  Admin Dashboard
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    //  Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //  Movies
    Route::get('/movies', [MovieController::class, 'index'])->name('movies.index'); 
    Route::get('/movies/create', [MovieController::class, 'create'])->name('movies.create'); 
    Route::post('/movies', [MovieController::class, 'store'])->name('movies.store');
    Route::get('/movies/{slug}', [MovieController::class, 'show'])->name('movies.show');
    Route::get('/movies/{movie}/edit', [MovieController::class, 'edit'])->name('movies.edit'); 
    Route::put('/movies/{movie}', [MovieController::class, 'update'])->name('movies.update'); 
    Route::delete('/movies/{movie}', [MovieController::class, 'destroy'])->name('movies.destroy'); 

    //  Comments
    Route::post('/movies/{movie}/comments', [CommentController::class, 'store'])->name('movies.comments.store');
});

require __DIR__.'/auth.php';
