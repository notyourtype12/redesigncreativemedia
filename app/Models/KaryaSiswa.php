<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KaryaSiswa extends Model
{
    protected $table = 'karyasiswa';

    protected $fillable = [

        'nama',
        'deskripsi',
        'image'

    ];
}
