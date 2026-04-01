<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/about/story', [AboutController::class, 'story'])->name('about.story');
Route::get('/about/host-story', [AboutController::class, 'hostStory'])->name('about.host-story');

Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
Route::get('/rooms/{slug}', [RoomController::class, 'show'])->name('rooms.show');

Route::get('/experience', [ExperienceController::class, 'index'])->name('experience.index');

Route::get('/reservation', [ReservationController::class, 'index'])->name('reservation.index');
Route::get('/reservation/airbnb', [ReservationController::class, 'airbnb'])->name('reservation.airbnb');
Route::get('/reservation/booking', [ReservationController::class, 'booking'])->name('reservation.booking');
Route::get('/reservation/whatsapp', [ReservationController::class, 'whatsapp'])->name('reservation.whatsapp');

Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');