<?php

use App\Http\Controllers\SalesController;
use App\Http\Controllers\ScanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sales', [SalesController::class, 'index']);
Route::post('/send-mail', [SalesController::class, 'sendMail'])->name('send.email');
Route::get('/scan', [ScanController::class, 'index'])->name('scan.index');
