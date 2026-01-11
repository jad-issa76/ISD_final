<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Auth;

// Login page
Route::get('/', function () {
    return view('login');
})->name('login');

// Registration page (GET)
Route::get('/register', function () {
    return view('register');
})->name('register');

// Registration form submission (POST)
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

// Login POST
Route::post('/login', function(Request $request) {
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect('/user');
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ]);
});

// User dashboard
Route::get('/user', function () {
    return view('user');
})->middleware('auth');

// Logout
Route::post('/logout', function(Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');
