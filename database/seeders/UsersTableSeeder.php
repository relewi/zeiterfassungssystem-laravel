<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
    'name' => 'Max Mustermann',
    'vorname' => 'Max',
    'nachname' => 'Mustermann',
    'email' => 'max@ooew.de',
    'password' => Hash::make('password123'),
    'position_id' => 1,
    'standort_id' => 1,
]);


    }
}
