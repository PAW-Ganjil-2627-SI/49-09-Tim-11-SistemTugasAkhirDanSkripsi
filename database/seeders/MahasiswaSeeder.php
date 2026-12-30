<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nim' => '102022500141', 'nama' => 'Rakha Koosha', 'angkatan' => 2025, 'sks_lulus' => 48, 'status' => 'Aktif'],
            ['nim' => '102022500178', 'nama' => 'Anisa Ramadhani', 'angkatan' => 2025, 'sks_lulus' => 48, 'status' => 'Aktif'],
            ['nim' => '102022500192', 'nama' => 'Firda Hafidza', 'angkatan' => 2025, 'sks_lulus' => 48, 'status' => 'Aktif'],
        ];

        foreach ($data as $row) {
            Mahasiswa::updateOrCreate(['nim' => $row['nim']], $row);
        }
    }
}