<?php

namespace Database\Seeders;

use App\Models\Emprunt;
use Illuminate\Database\Seeder;

class EmpruntSeeder extends Seeder
{
    public function run(): void
    {
        Emprunt::factory()->count(40)->create();
    }
}