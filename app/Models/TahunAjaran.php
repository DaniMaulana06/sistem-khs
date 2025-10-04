<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    protected $table = "tahun_ajaran";
    public function nilai(){
        return $this->hasMany(Nilai::class);
    }
    protected $fillable = [
        'tahun',
        'semester',
    ];
}
