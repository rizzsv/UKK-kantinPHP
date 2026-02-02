<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menu';

    protected $fillable = [
        'nama_makanan',
        'harga',
        'jenis',
        'foto',
        'deskripsi',
        'id_stan'
    ];
}
