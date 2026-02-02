<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;

Route::get('/', function () {
    // Landing page (inspired layout, not copied)
    return view('landing');
});

// Pricing / plans page
Route::get('/pricing', function () {
    return view('pricing');
})->name('pricing');

// Language toggle (AR default)
Route::get('/lang/{locale}', function (Request $request, string $locale) {
    $locale = in_array($locale, ['ar', 'en'], true) ? $locale : 'ar';
    $request->session()->put('locale', $locale);
    return redirect()->back();
})->name('lang.switch');

// Auth (simple, without external packages)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
