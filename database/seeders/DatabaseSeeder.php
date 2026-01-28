<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Guardian;
use App\Models\Classroom;
use App\Models\Subject;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Guardian::factory()->count(50)->create();

        Classroom::factory(4)
        ->hasStudents(5)
        ->create();
        
        Subject::factory(5)
        ->hasTeachers() 
        ->create();
    }
    
}