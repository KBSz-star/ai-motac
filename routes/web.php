<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;

Route::get('/', [ChatController::class, 'index'])->name('chat.index');

Route::post('/chat/message', [ChatController::class, 'message'])->name('chat.message');
Route::post('/chat/reset', [ChatController::class, 'reset'])->name('chat.reset');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
