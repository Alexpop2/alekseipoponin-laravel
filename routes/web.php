<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn () => Inertia::render('Home'))->name('home');

Route::post('/mail', ContactController::class)->middleware('throttle:contact')->name('mail');

// jhome (App Store app): the support and privacy pages its listing and the app itself link to.
Route::view('/jhome', 'jhome.support')->name('jhome.support');
Route::view('/jhome/privacy', 'jhome.privacy')->name('jhome.privacy');

// Music: one page per album with every store (config/music.php). /music opens the newest album.
Route::get('/music', fn () => to_route('music.album', array_key_first(config('music.albums'))))->name('music');
Route::get('/music/{slug}', function (string $slug) {
    abort_unless($album = config("music.albums.{$slug}"), 404);

    return view('music.album', compact('slug', 'album'));
})->where('slug', '[a-z0-9-]+')->name('music.album');
