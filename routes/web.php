<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

use App\Http\Controllers\ClassifiedsController;
use App\Http\Controllers\SellerAdController;

Route::get('/', [ClassifiedsController::class, 'index'])->name('home');
Route::get('/ads/{slug}', [ClassifiedsController::class, 'show'])->name('ads.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [SellerAdController::class, 'showLogin'])->name('login');
    Route::post('/login', [SellerAdController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [SellerAdController::class, 'showRegister'])->name('register');
    Route::post('/register', [SellerAdController::class, 'register'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [SellerAdController::class, 'logout'])->name('logout');
    Route::get('/my-ads', [SellerAdController::class, 'myAds'])->name('seller.ads');
    Route::get('/post-ad', [SellerAdController::class, 'create'])->name('seller.create');
    Route::post('/post-ad', [SellerAdController::class, 'store'])->name('seller.store');
    Route::patch('/my-ads/{ad}/sold', [SellerAdController::class, 'markSold'])->name('seller.sold');
    Route::delete('/my-ads/{ad}', [SellerAdController::class, 'destroy'])->name('seller.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/my-ads/{ad}/edit', [SellerAdController::class, 'edit'])->name('seller.edit');
    Route::put('/my-ads/{ad}', [SellerAdController::class, 'update'])->name('seller.update');
    Route::post('/ads/{ad}/favorite', [SellerAdController::class, 'toggleFavorite'])->name('ads.favorite');
    Route::get('/saved-ads', [SellerAdController::class, 'savedAds'])->name('seller.saved');
});

Route::middleware('guest')->whereIn('provider', ['google', 'facebook'])->group(function () {
    Route::get('/auth/{provider}', [\App\Http\Controllers\SocialController::class, 'redirect'])->name('social.redirect');
    Route::get('/auth/{provider}/callback', [\App\Http\Controllers\SocialController::class, 'callback']);
});