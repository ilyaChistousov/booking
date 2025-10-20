<?php

declare(strict_types=1);

use App\Http\Controllers\GuideController;
use App\Http\Controllers\HuntingBookingController;

Route::get('/guides', [GuideController::class, 'index'])->name('guide.index');

Route::post('/bookings', [HuntingBookingController::class, 'create'])->name('booking.create');
