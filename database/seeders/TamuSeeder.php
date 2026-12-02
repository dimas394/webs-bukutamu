<?php

namespace Database\Seeders;

use App\Models\Tamu;
use Illuminate\Database\Seeder;

class TamuSeeder extends Seeder
{
    /**
     * Seed demo guest data.
     */
    public function run(): void
    {
        if (Tamu::query()->exists()) {
            return;
        }

        Tamu::factory()->count(12)->create();
        Tamu::factory()->count(3)->sudahPulang()->create();
    }
}
