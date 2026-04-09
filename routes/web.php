<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/register', function () {
    return view('auth.register');
});

Route::get('/dashboard', function () {
    return view('control_panel.dashboard');
});

Route::get('/movies', function () {
    return view('control_panel.movies');
});

Route::get('/favorites', function () {
    return view('control_panel.favorites');

});

