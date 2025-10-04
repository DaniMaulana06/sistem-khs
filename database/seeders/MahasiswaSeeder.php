<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kelasList = ['MIA', 'MIB', 'MIC', 'MID', 'MIM', 'MIN', 'MIO'];
        $prodi = 'D4 Manajemen Informatika';
        $tahun = 2023;

        $mahasiswa = [];
        $counter = 1;

        foreach ($kelasList as $kelas) {
            for ($i = 1; $i <= 23; $i++) {
                $mahasiswa[] = [
                    'nim' => '23' . str_pad($counter, 4, '0', STR_PAD_LEFT),
                    'nama' => 'Mahasiswa ' . $kelas . ' #' . $i,
                    'prodi' => $prodi,
                    'tahun_masuk' => $tahun,
                    'kelas' => $kelas,
                ];
                $counter++;
            }
        }

        DB::table('mahasiswa')->insert($mahasiswa);
    }
}
