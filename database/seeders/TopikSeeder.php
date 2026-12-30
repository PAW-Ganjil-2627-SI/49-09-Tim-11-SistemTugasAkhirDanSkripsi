<?php

namespace Database\Seeders;

use App\Models\Topik;
use Illuminate\Database\Seeder;

class TopikSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_topik' => 'Pengembangan Aplikasi Website', 'bidang_ilmu' => 'Sistem Informasi', 'kata_kunci' => 'web, Laravel', 'deskripsi' => 'Pembuatan aplikasi website dengan Laravel.'],
            ['nama_topik' => 'Pemodelan Proses Bisnis', 'bidang_ilmu' => 'Sistem Informasi', 'kata_kunci' => 'BPMN, proses', 'deskripsi' => 'Pemodelan alur proses bisnis dengan BPMN.'],
            ['nama_topik' => 'Statistika Industri', 'bidang_ilmu' => 'Sistem Informasi', 'kata_kunci' => 'sampling, estimasi', 'deskripsi' => 'Analisis data dengan metode statistik.'],
        ];

        foreach ($data as $row) {
            Topik::updateOrCreate(['nama_topik' => $row['nama_topik']], $row);
        }
    }
}