<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            [
                'carnet' => '20250001',
                'first_name' => 'Ana',
                'last_name' => 'García',
                'dpi' => '1234567890101',
                'type' => 'estudiante',
                'faculty_id' => 1
            ],
            [
                'carnet' => '20250002',
                'first_name' => 'Luis',
                'last_name' => 'Martínez',
                'dpi' => '2234567890102',
                'type' => 'estudiante',
                'faculty_id' => 1
            ],
            [
                'carnet' => '20250003',
                'first_name' => 'María',
                'last_name' => 'López',
                'dpi' => '3234567890103',
                'type' => 'estudiante',
                'faculty_id' => 2
            ],
            [
                'carnet' => '20250004',
                'first_name' => 'Carlos',
                'last_name' => 'Ramírez',
                'dpi' => '4234567890104',
                'type' => 'estudiante',
                'faculty_id' => 2
            ],
            [
                'carnet' => '20250005',
                'first_name' => 'Sofía',
                'last_name' => 'Fernández',
                'dpi' => '5234567890105',
                'type' => 'estudiante',
                'faculty_id' => 1
            ],
        ];

        foreach ($students as $data) {
            Student::create($data);
        }
    }
}
