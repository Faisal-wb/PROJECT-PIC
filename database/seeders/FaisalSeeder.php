<?php

namespace Database\Seeders;

use App\Models\Faisal;
use Illuminate\Database\Seeder;

class FaisalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Faisal::factory(10)->create();
    }
}
