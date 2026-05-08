<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ADMIN
    User::create([
        'name' => 'Admin',
        'email' => 'admin@gamelab.id',
        'password' => bcrypt('Admin12345'),
        'role' => 'admin',
    ]);

    // TEACHER
    User::create([
        'name' => 'Teacher 1',
        'email' => 'teacher@gamelab.id',
        'password' => bcrypt('Teacher12345'),
        'role' => 'teacher',
    ]);

    // STUDENT
    User::create([
        'name' => 'Student 1',
        'email' => 'student@gamelab.id',
        'password' => bcrypt('Student12345'),
        'role' => 'student',
    ]);

    }
}
