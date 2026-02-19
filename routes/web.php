<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('landing');
});

Route::get('/dashboard', function () {
    app()->setLocale('en');
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::get('/sales-dashboard', function () {
    app()->setLocale('en');
    return view('sales_dashboard');
})->middleware(['auth'])->name('sales.dashboard');

Route::get('/purchase-dashboard', function () {
    app()->setLocale('en');
    return view('purchase_dashboard');
})->middleware(['auth'])->name('purchase.dashboard');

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
