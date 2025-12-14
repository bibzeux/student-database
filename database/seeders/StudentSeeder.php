<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        // Student 1
        Student::create([
            'name' => 'Juan dela Cruz',
            'email' => 'juan@student.com',
            'age' => 20,
            'course' => 'BSIT - Bachelor of Science in Information Technology',
        ]);

        // Student 2
        Student::create([
            'name' => 'Maria Santos',
            'email' => 'maria@student.com',
            'age' => 19,
            'course' => 'BSCS - Bachelor of Science in Computer Science',
        ]);

        // Student 3
        Student::create([
            'name' => 'Pedro Reyes',
            'email' => 'pedro@student.com',
            'age' => 21,
            'course' => 'BSCpE - Bachelor of Science in Computer Engineering',
        ]);

        // Student 4
        Student::create([
            'name' => 'Ana Garcia',
            'email' => 'ana@student.com',
            'age' => 20,
            'course' => 'BSIS - Bachelor of Science in Information Systems',
        ]);
    }
}
