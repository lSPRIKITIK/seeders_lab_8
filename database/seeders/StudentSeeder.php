<?php

namespace Database\Seeders;
use App\Models\Student;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    
    Student::create([
        'name' => 'Juan Dela Cruz',
        'email' => 'juan@example.com',
        'age' => 20
    ]);
 
    Student::create([
        'name' => 'Maria Santos',
        'email' => 'maria@example.com',
        'age' => 22
    ]);

    Student::factory(10)->create();
}
}
