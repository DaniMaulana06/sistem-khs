<?php

namespace Database\Seeders;

use App\Models\MataKuliah;
use App\Models\TahunAjaran;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            // DosenSeeder::class,
            // MahasiswaSeeder::class,
            // MataKuliahSeeder::class,
            // TahunAjaranSeeder::class,
            UserMahasiswaSeeder::class,
        ]);
    }
}
