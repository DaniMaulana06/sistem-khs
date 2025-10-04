<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DosenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'name' => 'M. Arief Rahman, S.E., M.M.',
            'email' => 'marief@gmail.com',
            'password' => bcrypt('marief123'),
            'role' => 'dosen',
        ]);
    
        Dosen::create([
            'nama' => 'M. Arief Rahman, S.E., M.M.',
            'nip' => '199305282022031006',
            'user_id' => $user->id,
        ]);
    }
}
