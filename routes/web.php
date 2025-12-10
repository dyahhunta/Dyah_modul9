<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return response()->json(['message' => 'Anda harus login terlebih dahulu (Unauthorized)'], 401);
})->name('login');