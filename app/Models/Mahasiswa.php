<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = "mahasiswa";

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function nilai()
    {
        return $this->hasMany(Nilai::class, 'mahasiswa_id');
    }
   
    public function mataKuliah()
    {
        return $this->belongsToMany(Matakuliah::class); // atau table penghubung KRS Anda
    }

    protected $fillable = [
        'id',
        'nim',
        'nama',
        'prodi',
        'tahun_masuk',
        'kelas',
    ];
}
