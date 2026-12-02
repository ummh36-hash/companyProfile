<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\chatController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/api/chat', [chatController::class, 'sendMessege']);
