<?php

namespace Database\Seeders;

use App\Models\Dosen;
use Illuminate\Database\Seeder;

class DosenSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nidn' => '15830041', 'nama' => 'Nur Ichsan Utama, S.T., M.T., Ph.D.', 'jabatan' => 'Asisten Ahli', 'kepakaran' => 'Digital Enterprise and Technology'],
            ['nidn' => '05820066', 'nama' => 'Murahartawaty, S.T., M.T., Ph.D.', 'jabatan' => 'Lektor', 'kepakaran' => 'Digital Enterprise and Technology'],
            ['nidn' => '14850055', 'nama' => 'Muhammad Azani Hasibuan, S.Kom., M.T.I', 'jabatan' => 'Asisten Ahli', 'kepakaran' => 'Digital Enterprise and Technology'],
        ];

        foreach ($data as $row) {
            Dosen::updateOrCreate(['nidn' => $row['nidn']], $row);
        }
    }
}