<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// Route::get('/', function() {
//     return "API";
// });

Route::apiResource('books', BookController::class);

Route::Post('/register', [AuthController::class, 'register']);
Route::Post('/login', [AuthController::class, 'login']);
Route::Post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');