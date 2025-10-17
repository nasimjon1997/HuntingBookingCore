<?php

namespace Database\Seeders;

use App\Models\Guide;
use Illuminate\Database\Seeder;

class GuideSeeder extends Seeder
{
    public function run(): void
    {
        Guide::create([
            'name' => 'Иван Петров',
            'experience_years' => 8,
            'is_active' => true,
        ]);

        Guide::create([
            'name' => 'Алексей Смирнов',
            'experience_years' => 3,
            'is_active' => true,
        ]);

        Guide::create([
            'name' => 'Дмитрий Козлов',
            'experience_years' => 12,
            'is_active' => true,
        ]);

        Guide::create([
            'name' => 'Михаил Орлов',
            'experience_years' => 5,
            'is_active' => false, // Неактивный гид
        ]);

        Guide::create([
            'name' => 'Сергей Волков',
            'experience_years' => 7,
            'is_active' => true,
        ]);
    }
}