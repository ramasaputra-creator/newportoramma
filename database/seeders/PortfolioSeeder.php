<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        Profile::query()->updateOrCreate(
            ['id' => 1],
            [
                'full_name' => 'Ramma Saputra',
                'headline' => 'Mahasiswa Informatika',
                'bio' => 'Saya Ramma Saputra, mahasiswa Informatika di Universitas Teknokrat Indonesia yang tertarik pada pengembangan aplikasi web. Saya terus belajar membangun pengalaman digital yang responsif dan bermanfaat melalui proyek-proyek praktikum.',
                'photo_url' => 'images/profile.jpeg',
                'cv_url' => null,
                'email' => 'ramasaputratekno@gmail.com',
                'phone' => null,
                'location' => null,
                'github_url' => 'https://github.com/ramasaputra-creator',
                'linkedin_url' => null,
                'instagram_url' => null,
            ],
        );

        $skills = collect([
            ['name' => 'HTML5', 'category' => 'Frontend', 'level' => 'Advanced'],
            ['name' => 'Tailwind CSS', 'category' => 'Frontend', 'level' => 'Intermediate'],
            ['name' => 'JavaScript', 'category' => 'Frontend', 'level' => 'Intermediate'],
            ['name' => 'PHP', 'category' => 'Backend', 'level' => 'Intermediate'],
            ['name' => 'Laravel', 'category' => 'Backend', 'level' => 'Intermediate'],
            ['name' => 'MySQL', 'category' => 'Database', 'level' => 'Intermediate'],
            ['name' => 'Git & GitHub', 'category' => 'Tools', 'level' => 'Intermediate'],
        ])->mapWithKeys(function (array $skill): array {
            $model = Skill::query()->updateOrCreate(
                ['name' => $skill['name']],
                $skill,
            );

            return [$skill['name'] => $model->id];
        });

        $this->call(ProjectSeeder::class);

        $projectSkills = [
            'Sistem Inventaris Toko' => ['Laravel', 'MySQL', 'Tailwind CSS'],
            'Catatan Kuliah — Aplikasi Mobile' => ['JavaScript', 'Git & GitHub'],
            'Website Company Profile UMKM' => ['HTML5', 'Tailwind CSS', 'JavaScript'],
        ];

        foreach ($projectSkills as $title => $skillNames) {
            $project = Project::query()->where('title', $title)->firstOrFail();
            $project->skills()->sync($skills->only($skillNames)->values());
        }

        Experience::query()->updateOrCreate(
            ['title' => 'Mahasiswa Informatika'],
            [
                'organization' => 'Perguruan Tinggi / Universitas',
                'type' => 'Pendidikan',
                'start_date' => '2024-01-01',
                'end_date' => null,
                'is_current' => true,
                'description' => 'Mempelajari dasar pemrograman dan mengembangkan proyek perkuliahan berbasis web dan mobile.',
            ],
        );

        Experience::query()->updateOrCreate(
            ['title' => 'Student Web Developer'],
            [
                'organization' => 'Proyek Praktikum & Pribadi',
                'type' => 'Magang',
                'start_date' => '2024-01-01',
                'end_date' => null,
                'is_current' => true,
                'description' => 'Mengerjakan antarmuka website dan aplikasi sebagai bagian dari proyek pembelajaran.',
            ],
        );

        Certificate::query()->updateOrCreate(
            ['title' => 'Pelatihan Web Development'],
            [
                'issuer' => 'Lembaga penyelenggara pelatihan',
                'issued_date' => '2024-01-01',
                'credential_url' => null,
                'description' => 'Data contoh; ganti dengan sertifikat asli sebelum dipublikasikan.',
            ],
        );

        Certificate::query()->updateOrCreate(
            ['title' => 'Workshop UI/UX Dasar (Contoh)'],
            [
                'issuer' => 'Penyelenggara contoh — ganti dengan data asli',
                'issued_date' => '2024-06-01',
                'credential_url' => null,
                'description' => 'Data latihan sementara, bukan bukti sertifikat asli.',
            ],
        );
    }
}
