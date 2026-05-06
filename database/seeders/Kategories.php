<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Kategories extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('kategories')->insert([
            ['name' => 'Pause'],
            ['name' => 'Urlaub'],
            ['name' => 'Krankheit'],
        ]);
    }
}
