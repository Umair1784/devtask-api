<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'name' => 'Website Himpunan',
                'description' => 'Website informasi dan agenda himpunan mahasiswa.',
                'status' => 'in_progress',
                'tasks' => [
                    ['title' => 'Susun struktur halaman', 'status' => 'completed'],
                    ['title' => 'Siapkan konten agenda', 'status' => 'in_progress'],
                ],
            ],
            [
                'name' => 'Aplikasi Perpustakaan',
                'description' => 'Pencatatan koleksi dan peminjaman buku.',
                'status' => 'pending',
                'tasks' => [
                    ['title' => 'Rancang tabel peminjaman', 'status' => 'pending'],
                    ['title' => 'Catat kebutuhan petugas', 'status' => 'pending'],
                ],
            ],
            [
                'name' => 'Pendaftaran Seminar',
                'description' => 'Pendaftaran peserta seminar kampus.',
                'status' => 'completed',
                'tasks' => [
                    ['title' => 'Validasi data peserta', 'status' => 'completed'],
                    ['title' => 'Siapkan daftar hadir', 'status' => 'completed'],
                ],
            ],
        ];

        foreach ($projects as $data) {
            $project = Project::firstOrCreate(
                ['name' => $data['name']],
                ['description' => $data['description'], 'status' => $data['status']],
            );

            foreach ($data['tasks'] as $task) {
                $project->tasks()->firstOrCreate(
                    ['title' => $task['title']],
                    ['status' => $task['status']],
                );
            }
        }
    }
}
