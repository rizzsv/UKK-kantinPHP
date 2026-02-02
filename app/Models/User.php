<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'password',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * RELASI KE SISWA
     */
    public function siswa()
    {
        return $this->hasOne(Siswa::class, 'id_user');
    }

    /**
     * RELASI KE STAN (ADMIN_STAN)
     */
    public function stan()
    {
        return $this->hasOne(Stan::class, 'id_user');
    }
}
