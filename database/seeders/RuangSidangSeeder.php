<?php

namespace Database\Seeders;

use App\Models\RuangSidang;
use Illuminate\Database\Seeder;

class RuangSidangSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_ruang' => 'TULT-0910', 'gedung' => 'TULT', 'proyektor' => 'Ada', 'pc' => 'Ada'],
            ['nama_ruang' => 'KU3-13-03', 'gedung' => 'Cacuk', 'proyektor' => 'Ada', 'pc' => 'Tidak Ada'],
            ['nama_ruang' => 'KU2-04-04', 'gedung' => 'GKU', 'proyektor' => 'Tidak Ada', 'pc' => 'Ada'],
        ];

        foreach ($data as $row) {
            RuangSidang::updateOrCreate(['nama_ruang' => $row['nama_ruang']], $row);
        }
    }
}