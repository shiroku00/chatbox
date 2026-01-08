<?php

use App\Http\Controllers\ChatController;


Route::get('/', [ChatController::class, 'index']);
Route::post('/chat-bot/send', [ChatController::class, 'send']);
Route::get('/chat-bot/fetch', [ChatController::class, 'fetch']);

Route::get('/chat/{user}', [ChatController::class, 'index']);
Route::post('/chat/send', [ChatController::class, 'send']);
Route::get('/chat/fetch/{user}', [ChatController::class, 'fetch']);
