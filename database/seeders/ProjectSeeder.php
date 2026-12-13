<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Sistem Inventaris Toko',
                'category' => 'Web Development',
                'description' => 'Aplikasi web untuk mencatat stok barang masuk dan keluar, mengelola data supplier, serta menampilkan laporan stok.',
                'image_url' => 'https://images.unsplash.com/photo-1517842645767-c639042777db?auto=format&fit=crop&w=900&q=85',
                'repository_url' => null,
                'demo_url' => null,
                'tech_stack' => ['Laravel', 'MySQL', 'Tailwind CSS'],
                'is_published' => true,
            ],
            [
                'title' => 'Catatan Kuliah — Aplikasi Mobile',
                'category' => 'Mobile App',
                'description' => 'Aplikasi mobile untuk menyimpan catatan dan jadwal tugas kuliah, lengkap dengan status selesai dan penyimpanan data online.',
                'image_url' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=900&q=85',
                'repository_url' => null,
                'demo_url' => null,
                'tech_stack' => ['Flutter', 'Firebase', 'Dart'],
                'is_published' => true,
            ],
            [
                'title' => 'Website Company Profile UMKM',
                'category' => 'Web Development',
                'description' => 'Website profil usaha kecil yang menampilkan informasi produk, galeri, dan kontak dengan tampilan responsif.',
                'image_url' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=900&q=85',
                'repository_url' => null,
                'demo_url' => null,
                'tech_stack' => ['HTML', 'CSS', 'JavaScript'],
                'is_published' => true,
            ],
        ];

        foreach ($projects as $project) {
            Project::query()->updateOrCreate(
                ['title' => $project['title']],
                $project,
            );
        }
    }
}
