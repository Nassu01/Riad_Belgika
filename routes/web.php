<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RoomController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/locale/{locale}', function (Request $request, string $locale) {
    abort_unless(in_array($locale, ['fr', 'en', 'ar'], true), 404);

    session(['locale' => $locale]);
    app()->setLocale($locale);

    return redirect()->back();
})->name('locale.switch');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('about')->name('about.')->controller(AboutController::class)->group(function () {
    Route::get('/story', 'story')->name('story');
    Route::get('/host-story', 'hostStory')->name('host-story');
});

Route::prefix('rooms')->name('rooms.')->controller(RoomController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{slug}', 'show')->name('show');
});

Route::prefix('experience')->name('experience.')->controller(ExperienceController::class)->group(function () {
    Route::get('/', 'index')->name('index');
});

Route::prefix('reservation')->name('reservation.')->controller(ReservationController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/airbnb', 'airbnb')->name('airbnb');
    Route::get('/booking', 'booking')->name('booking');
    Route::get('/whatsapp', 'whatsapp')->name('whatsapp');
});

Route::prefix('contact')->name('contact.')->controller(ContactController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->name('store');
});
