<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class OwnerUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'tadeolozanog2@gmail.com'],
            [
                'name' => 'Dueño',
                'password' => Hash::make('RonPrecioso25!'),
                'is_owner' => true,
            ]
        );
    }
}
