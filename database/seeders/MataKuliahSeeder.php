<?php

namespace Database\Seeders;

use App\Models\MataKuliah;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MataKuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('mata_kuliah')->insert([
            ['kode_mk' => 'MK001', 'nama' => 'Algoritma dan Pemrograman', 'sks' => 3],
            ['kode_mk' => 'MK002', 'nama' => 'Struktur Data', 'sks' => 3],
            ['kode_mk' => 'MK003', 'nama' => 'Basis Data', 'sks' => 3],
            ['kode_mk' => 'MK004', 'nama' => 'Pemrograman Web', 'sks' => 3],
            ['kode_mk' => 'MK005', 'nama' => 'Pemrograman Mobile', 'sks' => 3],
            ['kode_mk' => 'MK006', 'nama' => 'Sistem Operasi', 'sks' => 3],
            ['kode_mk' => 'MK007', 'nama' => 'Jaringan Komputer', 'sks' => 3],
            ['kode_mk' => 'MK008', 'nama' => 'Kecerdasan Buatan', 'sks' => 3],
            ['kode_mk' => 'MK009', 'nama' => 'Rekayasa Perangkat Lunak', 'sks' => 3],
            ['kode_mk' => 'MK010', 'nama' => 'Manajemen Proyek TI', 'sks' => 2],
            ['kode_mk' => 'MK011', 'nama' => 'Etika Profesi TI', 'sks' => 2],
            ['kode_mk' => 'MK012', 'nama' => 'Keamanan Informasi', 'sks' => 3],
            ['kode_mk' => 'MK013', 'nama' => 'Data Mining', 'sks' => 3],
            ['kode_mk' => 'MK014', 'nama' => 'Big Data', 'sks' => 3],
            ['kode_mk' => 'MK015', 'nama' => 'Pemrograman Python', 'sks' => 2],
            ['kode_mk' => 'MK016', 'nama' => 'Machine Learning', 'sks' => 3],
            ['kode_mk' => 'MK017', 'nama' => 'Cloud Computing', 'sks' => 3],
            ['kode_mk' => 'MK018', 'nama' => 'Interaksi Manusia dan Komputer', 'sks' => 2],
            ['kode_mk' => 'MK019', 'nama' => 'Komputer Grafis', 'sks' => 3],
            ['kode_mk' => 'MK020', 'nama' => 'Manajemen Basis Data', 'sks' => 3],
        ]);
    }
}
