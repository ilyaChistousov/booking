<?php

namespace Database\Seeders;

use App\Models\HuntingBooking;
use Illuminate\Database\Seeder;

class HuntingBookingSeeder extends Seeder
{

    public function run(): void
    {
        HuntingBooking::factory()->count(10)->create();
    }
}
