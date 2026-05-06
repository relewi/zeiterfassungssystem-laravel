<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Standort;

class StandortsTableSeeder extends Seeder
{
    public function run(): void
    {
        Standort::create([
    'titel' => 'Neumünster',
    'straße' => 'Musterstraße',
    'hausnummer' => '1',
    'plz' => '24534',
    'ort' => 'Neumünster',
]);

    }
}
