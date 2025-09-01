<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;

Route::get('/', function () {
    return view('guest.home');
});

Route::get('/home', function () {
    return view('guest.home');
});

Route::get('/info', function () {
    return view('guest.info');
});

Route::get('/about', function () {
    return view('guest.about');
});

Route::get('/faq', function () {
    return view('guest.faq');
});

Route::get('/contact', function () {
    return view('guest.contact');
});


Route::get('/profile', function () {
    return view('auth.profile');
});

Route::get('/todo', function () {
    return view('auth.todo');
});

Route::get('/dashboard', function () {
    return view('auth.dashboard');
});



Route::get('/register', [RegisterController::class, 'showRegistrationForm']);

Route::post('/register', [RegisterController::class, 'register']);



Route::get('/login', [LoginController::class, 'showLoginForm']);

Route::post('/login', [LoginController::class, 'login']);


Route::get('/calculator', function () {
    return view('auth.calculator');
});


Route::get('/logout', function () {
    Auth::logout();           // logs out the user
    return redirect('home'); // redirect to guest home
});