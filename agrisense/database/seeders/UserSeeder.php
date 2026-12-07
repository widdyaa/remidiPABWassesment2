<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@agrisense.test'],
            [
                'name' => 'Admin AgriSense',
                'password' => 'password',
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'petani@agrisense.test'],
            [
                'name' => 'Petani Bandung',
                'password' => 'password',
                'role' => 'petani',
            ]
        );
    }
}