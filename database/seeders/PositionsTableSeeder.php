<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Position;

class PositionsTableSeeder extends Seeder
{
    public function run(): void
    {
        Position::create([
            'titel' => 'Projekt Manager',
            'gehalt' => 5000,
        ]);

        Position::create([
            'titel' => 'Mitarbeiter',
            'gehalt' => 3000,
        ]);
    }
}
