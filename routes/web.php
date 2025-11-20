<?php

use App\Http\Controllers\SalesController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sales', [SalesController::class, 'index']);
Route::post('/send-mail', [SalesController::class, 'sendMail'])->name('send.email');
