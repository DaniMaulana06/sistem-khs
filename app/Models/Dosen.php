<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $table = "dosen";
    protected $fillable = [
        'id',
        'user_id',
        'nip',
        'nama',
    ];
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function nilai(){
        return $this->hasMany(Nilai::class);
    }

    public function mataKuliah()
{
    return $this->belongsToMany(Matakuliah::class, 'dosen');
}

}
