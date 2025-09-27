<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Faculty;

class FacultySeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'Ingeniería en Sistemas',
            'Ingeniería Industrial',
            'Ciencias Económicas',
            'Derecho',
            'Arquitectura',
        ];
        foreach ($names as $n) {
            Faculty::firstOrCreate(['name' => $n]);
        }
    }
}
