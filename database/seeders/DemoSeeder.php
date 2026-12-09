<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::forceCreate([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now()
        ]);

        User::forceCreate([
            'name' => 'Student',
            'email' => 'student@example.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'email_verified_at' => now()
        ]);

        $courses = [
            ['Dasar Pemrograman Web dengan Laravel', 'Routing, controller, Blade, dan Eloquent dari nol.', 'published'],
            ['Pengantar Basis Data MySQL', 'Merancang tabel, relasi, dan query dasar.', 'published'],
            ['HTML dan CSS untuk Pemula', 'Membangun halaman web responsif langkah demi langkah.', 'published'],
            ['Git dan GitHub Dasar', 'Version control untuk kerja tim.', 'draft'],
        ];

        foreach ($courses as [$title, $description, $status]) {
            Course::create([
                'created_by' => $admin->id,
                'title' => $title,
                'description' => $description,
                'status' => $status,
            ]);
        }
    }
}