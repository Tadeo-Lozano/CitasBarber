<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServicesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Service::query()->updateOrCreate(
            ['name' => 'Completo'],
            ['price' => 150, 'duration_minutes' => 45, 'is_active' => true]
        );

        Service::query()->updateOrCreate(
            ['name' => 'Barba'],
            ['price' => 200, 'duration_minutes' => 45, 'is_active' => true]
        );
    }
}
