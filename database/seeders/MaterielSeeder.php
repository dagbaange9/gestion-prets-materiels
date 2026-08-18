<?php

namespace Database\Seeders;

use App\Models\Materiel;
use Illuminate\Database\Seeder;

class MaterielSeeder extends Seeder
{
    public function run(): void
    {
        Materiel::factory()->count(30)->create();
    }
}