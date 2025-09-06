<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiMovieController;
use App\Http\Controllers\Api\AuthController;

// Authentication routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// Protected route example
Route::get('/profile', [AuthController::class, 'profile'])->middleware('auth:sanctum');

Route::get('/movies', [ApiMovieController::class, 'index']);
Route::get('/movies/{id}', [ApiMovieController::class, 'show']);

//Route::middleware('auth:sanctum')->group(function () {
    Route::post('/movies', [ApiMovieController::class, 'store']);
    Route::put('/movies/{id}', [ApiMovieController::class, 'update']);
    Route::delete('/movies/{id}', [ApiMovieController::class, 'destroy']);
//});
