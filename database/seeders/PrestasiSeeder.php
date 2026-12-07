<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Prestasi;

class PrestasiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'judul' => 'Juara 1 LIDM Nasional',
                'divisi' => 'Video Digital',
                'lomba' => 'LIDM',
                'hadiah' => 5000000,
                'tanggal' => '2026-08-20',
            ],
            [
                'judul' => 'Juara 2 LIDM Nasional',
                'divisi' => 'Inovasi Digital',
                'lomba' => 'LIDM',
                'hadiah' => 4000000,
                'tanggal' => '2026-08-18',
            ],
            [
                'judul' => 'Juara 1 Kompetisi UI/UX',
                'divisi' => 'Desain Digital',
                'lomba' => 'UI/UX Competition',
                'hadiah' => 3500000,
                'tanggal' => '2026-08-15',
            ],
            [
                'judul' => 'Juara 3 LIDM Nasional',
                'divisi' => 'Video Digital',
                'lomba' => 'LIDM',
                'hadiah' => 2500000,
                'tanggal' => '2026-08-12',
            ],
            [
                'judul' => 'Finalis LIDM Nasional',
                'divisi' => 'Inovasi Digital',
                'lomba' => 'LIDM',
                'hadiah' => 1500000,
                'tanggal' => '2026-08-10',
            ],
            [
                'judul' => 'Juara 1 Digital Innovation',
                'divisi' => 'Inovasi Digital',
                'lomba' => 'Digital Innovation Competition',
                'hadiah' => 4500000,
                'tanggal' => '2026-08-05',
            ],
            [
                'judul' => 'Juara 2 Video Kreatif',
                'divisi' => 'Video Digital',
                'lomba' => 'Video Competition',
                'hadiah' => 3000000,
                'tanggal' => '2026-08-01',
            ],
            [
                'judul' => 'Juara 1 Desain Digital',
                'divisi' => 'Desain Digital',
                'lomba' => 'Digital Design Competition',
                'hadiah' => 2800000,
                'tanggal' => '2026-07-28',
            ],
            [
                'judul' => 'Juara 2 Inovasi Teknologi',
                'divisi' => 'Teknologi',
                'lomba' => 'Technology Competition',
                'hadiah' => 3200000,
                'tanggal' => '2026-07-25',
            ],
            [
                'judul' => 'Finalis Video Digital',
                'divisi' => 'Video Digital',
                'lomba' => 'Creative Video',
                'hadiah' => 1000000,
                'tanggal' => '2026-07-20',
            ],
            [
                'judul' => 'Juara 3 Desain Digital',
                'divisi' => 'Desain Digital',
                'lomba' => 'Design Competition',
                'hadiah' => 1800000,
                'tanggal' => '2026-07-15',
            ],
            [
                'judul' => 'Juara 1 Teknologi Digital',
                'divisi' => 'Teknologi',
                'lomba' => 'Technology Innovation',
                'hadiah' => 4200000,
                'tanggal' => '2026-07-10',
            ],
            [
                'judul' => 'Juara 2 Inovasi Digital',
                'divisi' => 'Inovasi Digital',
                'lomba' => 'Innovation Competition',
                'hadiah' => 2700000,
                'tanggal' => '2026-07-05',
            ],
            [
                'judul' => 'Juara 3 Video Kreatif',
                'divisi' => 'Video Digital',
                'lomba' => 'Creative Video',
                'hadiah' => 1600000,
                'tanggal' => '2026-06-28',
            ],
            [
                'judul' => 'Juara 1 Desain Kreatif',
                'divisi' => 'Desain Digital',
                'lomba' => 'Creative Design',
                'hadiah' => 3800000,
                'tanggal' => '2026-06-20',
            ],
            [
                'judul' => 'Finalis Teknologi Digital',
                'divisi' => 'Teknologi',
                'lomba' => 'Technology Competition',
                'hadiah' => 1200000,
                'tanggal' => '2026-06-15',
            ],
            [
                'judul' => 'Juara 2 Video Nasional',
                'divisi' => 'Video Digital',
                'lomba' => 'National Video Competition',
                'hadiah' => 3300000,
                'tanggal' => '2026-06-10',
            ],
            [
                'judul' => 'Juara 1 Inovasi Mahasiswa',
                'divisi' => 'Inovasi Digital',
                'lomba' => 'Student Innovation',
                'hadiah' => 5000000,
                'tanggal' => '2026-06-05',
            ],
            [
                'judul' => 'Juara 2 Desain Nasional',
                'divisi' => 'Desain Digital',
                'lomba' => 'National Design Competition',
                'hadiah' => 2900000,
                'tanggal' => '2026-05-28',
            ],
            [
                'judul' => 'Juara 3 Teknologi Nasional',
                'divisi' => 'Teknologi',
                'lomba' => 'National Technology Competition',
                'hadiah' => 2200000,
                'tanggal' => '2026-05-20',
            ],
        ];

        foreach ($data as $item) {
            Prestasi::create($item);
        }
    }
}