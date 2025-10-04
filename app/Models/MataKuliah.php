<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    protected $table = "mata_kuliah";

    protected $primaryKey = 'kode_mk'; // Jika kode_mk adalah primary key
    public $incrementing = false;
    
    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }
    public function mahasiswa()
    {
        return $this->belongsToMany(Mahasiswa::class, 'nilai');
    }


    protected $fillable = [
        'kode_mk',
        'nama',
        'sks',
    ];
}
