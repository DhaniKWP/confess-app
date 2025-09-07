<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MessageController;

Route::get('/', [MessageController::class, 'index'])->name('messages.index');
Route::get('/create', [MessageController::class, 'create'])->name('messages.create');
Route::post('/create', [MessageController::class, 'store'])->name('messages.store');
Route::get('/search-spotify', [MessageController::class, 'searchSpotify'])->name('spotify.search');
