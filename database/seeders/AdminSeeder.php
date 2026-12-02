<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Seed the application's admin account.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@bukutamu.test'],
            [
                'name' => 'Administrator',
                'password' => 'password',
            ],
        );
    }
}
