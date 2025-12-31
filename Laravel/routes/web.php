<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login.login');
})->name('login');

Route::get('/signup', function () {
    return view('login.signup');
})->name('signup');

require __DIR__ . '/admin.php';
