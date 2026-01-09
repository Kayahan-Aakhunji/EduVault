<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Task;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Teachers
        User::factory()->create([
            'name' => 'Professor X',
            'email' => 'teacher1@example.com',
            'password' => Hash::make('password'),
            'role' => 'faculty',
        ]);

        User::factory()->create([
            'name' => 'Professor Y',
            'email' => 'teacher2@example.com',
            'password' => Hash::make('password'),
            'role' => 'faculty',
        ]);

        // Students
        User::factory(5)->create([
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        // Ensure at least specific students exist if needed for testing, or just rely on factory
        // Adding one known student for easier login
        User::factory()->create([
            'name' => 'Student Demo',
            'email' => 'student@example.com',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);
    }
}
