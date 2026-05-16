<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Training;

class TrainingSeeder extends Seeder
{
    public function run(): void
    {
        $trainings = [
            [
                'title' => 'Digital Business (AI-Driven Track)',
                'subtitle' => 'Program 1 Tahun: Jalur Karir Profesional',
                'description' => 'Fokus pada penguasaan pemasaran digital, konten, SEO, dan strategi AI untuk menjadi Digital Marketer hingga Agency Founder.',
                'image_main' => 'assets/pelatihan/pelatihan-1.webp',
                'image_hover' => 'assets/pelatihan/pelatihan-2.webp',
                'duration' => '12 Bulan',
                'path' => '/digital-business-track',
                'features' => [
                    "Strategi AI & Riset Pasar", 
                    "Konten Kreatif (Video & Desain)", 
                    "Performance Marketing (Meta Ads)"
                ],
                'color' => 'blue'
            ],
            [
                'title' => 'Manajemen Usaha Terapan',
                'subtitle' => 'Program 1 Tahun: Jalur Wirausaha Sukses',
                'description' => 'Pelatihan komprehensif dalam Business Planning, Operasional, Keuangan, dan Digitalisasi Bisnis untuk menjadi Manajer Operasional atau Wirausahawan.',
                'image_main' => 'assets/pelatihan/pelatihan-3.webp',
                'image_hover' => 'assets/pelatihan/pelatihan-4.webp',
                'duration' => '12 Bulan',
                'path' => '/manajemen-usaha-terapan',
                'features' => [
                    "Business Planning & Development", 
                    "Leadership & Keuangan", 
                    "Digitalisasi Bisnis (Aplikasi POS)"
                ],
                'color' => 'purple'
            ],
            [
                'title' => 'AI Digital Marketing Reguler',
                'subtitle' => 'Pelatihan Intensif Berbasis AI',
                'description' => 'Pelatihan 3 bulan (160 Jp) untuk menguasai keterampilan digital marketing fundamental, dari Sosmed Manager hingga Magang/Freelance.',
                'image_main' => 'assets/pelatihan/pelatihan-5.webp',
                'image_hover' => 'assets/pelatihan/pelatihan-6.webp',
                'duration' => '3 Bulan',
                'path' => '/ai-digital-marketing',
                'features' => [
                    "Profesional Digital Marketer AI", 
                    "Sosmed Manager & Live Streaming", 
                    "Sertifikasi BNSP (Uji Kompetensi)"
                ],
                'color' => 'orange'
            ]
        ];

        foreach ($trainings as $data) {
            Training::create($data);
        }
    }
}