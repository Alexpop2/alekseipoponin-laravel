<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn () => Inertia::render('Home'))->name('home');

Route::post('/mail', ContactController::class)->middleware('throttle:contact')->name('mail');

// jhome (App Store app): the support and privacy pages its listing and the app itself link to.
Route::view('/jhome', 'jhome.support')->name('jhome.support');
Route::view('/jhome/privacy', 'jhome.privacy')->name('jhome.privacy');
