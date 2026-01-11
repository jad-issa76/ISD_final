<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;

// Login page
Route::get('/', function () {
    return view('login');
})->name('login');

// Registration page
Route::get('/register', function () {
    return view('register');
})->name('register');

// Handle registration
Route::post('/register', [UserController::class, 'register'])->name('register-user');

// Handle login
Route::post('/login', [UserController::class, 'login'])->name('login-user');

// User dashboard
Route::get('/user', function () {
    return view('user');
});


// Admin dashboard
Route::get('/admin', function () {
    return view('admin');
})->name('admin');

// PHARMACIES
Route::get('/pharmacies', [UserController::class, 'pharmaciesIndex'])->name('pharmacies.index');
Route::get('/addpharmacy', [UserController::class, 'pharmacyCreate'])->name('pharmacies.create');
Route::post('/addpharmacy', [UserController::class, 'pharmacyStore'])->name('pharmacies.store');

// MEDICINES
Route::get('/medicines', [UserController::class, 'medicinesIndex'])->name('medicines.index');
Route::get('/medicinesadd', [UserController::class, 'medicineCreate'])->name('medicines.create');
Route::post('/medicinesadd', [UserController::class, 'medicineStore'])->name('medicines.store');


Route::get('/search', [UserController::class, 'search'])->name('medicine.search');

// Logout
Route::post('/logout', function (\Illuminate\Http\Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');
