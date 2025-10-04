<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

    public function canAccessPanel(Panel $panel): bool
    {
        return (($panel->getId() === 'admin' && $this->role === 'admin') || 
        ($panel->getId() === 'mahasiswa'&& $this->role === 'mahasiswa') || 
        ($panel->getId() === 'dosen' && $this->role === 'dosen'));
    }
    public function dosen(){
        return $this->hasOne(Dosen::class, 'user_id');
    }
    public function mahasiswa(){
        return $this->hasOne(Mahasiswa::class);
    }

    public function hasRole(array|string $roles):bool{
        return in_array($this->role, (array)$roles);
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
