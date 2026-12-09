<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::forceCreate([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        User::forceCreate([
            'name' => 'Student',
            'email' => 'student@example.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'email_verified_at' => now(),
        ]);

        // [judul, deskripsi, status, [lesson: [judul, deskripsi]]]
        $courses = [
            [
                'Dasar Pemrograman Web dengan Laravel',
                'Routing, controller, Blade, dan Eloquent dari nol.',
                'published',
                [
                    ['Pengenalan Laravel dan Instalasi', 'Mengenal Laravel dan menyiapkan project pertama.'],
                    ['Routing dan Controller', 'Mendefinisikan route dan menghubungkannya ke controller.'],
                    ['Blade Template', 'Layout, komponen, dan directive dasar Blade.'],
                    ['Migration dan Eloquent', 'Membuat tabel lewat migration dan mengelola data dengan Eloquent.'],
                ],
            ],
            [
                'Pengantar Basis Data MySQL',
                'Merancang tabel, relasi, dan query dasar.',
                'published',
                [
                    ['Konsep Basis Data Relasional', 'Tabel, baris, kolom, dan primary key.'],
                    ['Perintah SELECT dan WHERE', 'Mengambil dan menyaring data dengan query dasar.'],
                    ['Relasi Antar Tabel', 'Foreign key dan JOIN.'],
                ],
            ],
            [
                'HTML dan CSS untuk Pemula',
                'Membangun halaman web responsif langkah demi langkah.',
                'published',
                [
                    ['Struktur Dasar HTML', 'Tag, atribut, dan struktur dokumen HTML.'],
                    ['Dasar-dasar CSS', 'Selector, warna, dan tipografi.'],
                    ['Layout dengan Flexbox', 'Menyusun tata letak halaman dengan Flexbox.'],
                    ['Desain Responsif', 'Media query dan tampilan di layar kecil.'],
                ],
            ],
            [
                'Git dan GitHub Dasar',
                'Version control untuk kerja tim.',
                'draft',
                [
                    ['Apa itu Version Control', 'Manfaat Git dalam pengembangan perangkat lunak.'],
                    ['Commit, Branch, dan Merge', 'Alur kerja dasar Git.'],
                ],
            ],
            [
                'Quality Assurance Engineer Dasar',
                'Dasar menjadi seorang QA Engineer',
                'published',
                [
                    ['Peran QA dalam Pengembangan Software', 'Tugas dan tanggung jawab seorang QA Engineer.'],
                    ['Membuat Test Case', 'Menyusun skenario pengujian yang jelas.'],
                    ['Menulis Bug Report', 'Format laporan bug yang mudah dipahami developer.'],
                ],
            ],
        ];

        // video contoh untuk semua lesson
        $sample = database_path('seeders/files/sample.mp4');
        $hasSample = is_file($sample);

        foreach ($courses as [$title, $description, $status, $lessons]) {
            $course = Course::create([
                'created_by' => $admin->id,
                'title' => $title,
                'description' => $description,
                'status' => $status,
            ]);

            foreach ($lessons as $index => [$lessonTitle, $lessonDescription]) {
                $video = [
                    'video_status' => 'failed',
                    'video_error' => 'Video belum diunggah (data demo).',
                ];

                if ($hasSample) {
                    $path = Storage::disk('local')->putFileAs(
                        "videos/{$course->id}",
                        new File($sample),
                        Str::uuid().'.mp4'
                    );

                    $video = [
                        'video_path' => $path,
                        'video_original_name' => 'sample.mp4',
                        'video_status' => 'ready',
                        'video_error' => null,
                    ];
                }

                Lesson::forceCreate([
                    'course_id' => $course->id,
                    'title' => $lessonTitle,
                    'description' => $lessonDescription,
                    'position' => $index + 1,
                    'created_by' => $admin->id,
                ] + $video);
            }
        }
    }
}