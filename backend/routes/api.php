<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/chats',       [ChatController::class, 'index']);
Route::post('/chats/send', [ChatController::class, 'send']);
Route::delete('/chats',    [ChatController::class, 'clear']);