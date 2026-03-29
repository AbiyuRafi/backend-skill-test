<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [TestController::class, 'index']);

Route::get('/soal1', [TestController::class, 'soal1']);
Route::get('/soal2', [TestController::class, 'soal2']);
Route::get('/soal3', [TestController::class, 'soal3']);
