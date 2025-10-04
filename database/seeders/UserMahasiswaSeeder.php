<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use App\Models\User;
use Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserMahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mahasiswa = Mahasiswa::all();
        foreach($mahasiswa as $mhs){

            $email = strtolower(($mhs->nim).'@polsri.ac.id');

            if(!User::where('email', $mhs->email)->exists()){
                User::create([
                    'name'=> $mhs->nama,
                    'email'=>$email,
                    'password'=> Hash::make('password123'),
                    'role' => 'mahasiswa',
                ]);
            }
        }
    }
}
