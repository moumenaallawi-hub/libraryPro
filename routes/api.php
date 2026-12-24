<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\WalletController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:3,2');


Route::get('/categories', [CategoryController::class, 'index']);


Route::get('/books', [BookController::class, 'index']);
Route::get('/books/{book}', [BookController::class, 'show']);

Route::post('/verify-pin' , [AuthController::class, 'verifyPin'])->middleware('throttle:5,1');
Route::post('/resend-pin' , [AuthController::class, 'resendPin'])->middleware('throttle:3,2');

// Protected routes
Route::middleware('auth:sanctum')->group(function ()
{
Route::post('/logout', [AuthController::class, 'logout']);

// Profile
Route::get('/profile', [ProfileController::class, 'show']);
Route::patch('/profile', [ProfileController::class, 'update']);


Route::get('/orders', [OrderController::class, 'index']);
Route::post('/orders', [OrderController::class, 'store']);
Route::get('/orders/{order}', [OrderController::class, 'show']);
Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel']);


Route::get('/favorites', [FavoriteController::class, 'index']);
Route::post('/favorites/{book}', [FavoriteController::class, 'store']);
Route::delete('/favorites/{book}', [FavoriteController::class, 'destroy']);


Route::get('/notifications', [NotificationController::class, 'index']);
Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);
Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead']);


Route::middleware('role:owner')->group(function ()
{ 

Route::post('/categories', [CategoryController::class, 'store']);
Route::patch('/categories/{category}', [CategoryController::class, 'update']);
Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);

Route::post('/books', [BookController::class, 'store']);
Route::patch('/books/{book}', [BookController::class, 'update']);
Route::delete('/books/{book}', [BookController::class, 'destroy']);


Route::post('/users/{user}/wallet/deposit', [WalletController::class, 'deposit']);
Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus']);


});
   
});