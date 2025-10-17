<?php

namespace Database\Seeders;

use App\Models\Guide;
use App\Models\HuntingBooking;
use Illuminate\Database\Seeder;

class HuntingBookingSeeder extends Seeder
{
    public function run(): void
    {
        $guides = Guide::active()->get();

        // Создаем несколько бронирований для тестирования
        HuntingBooking::create([
            'tour_name' => 'Охота на лося',
            'hunter_name' => 'Андрей Новиков',
            'guide_id' => $guides[0]->id,
            'date' => now()->addDays(10)->format('Y-m-d'),
            'participants_count' => 4,
        ]);

        HuntingBooking::create([
            'tour_name' => 'Охота на кабана',
            'hunter_name' => 'Павел Белов',
            'guide_id' => $guides[1]->id,
            'date' => now()->addDays(15)->format('Y-m-d'),
            'participants_count' => 2,
        ]);

        HuntingBooking::create([
            'tour_name' => 'Охота на медведя',
            'hunter_name' => 'Николай Соколов',
            'guide_id' => $guides[2]->id,
            'date' => now()->addDays(20)->format('Y-m-d'),
            'participants_count' => 6,
        ]);
    }
}