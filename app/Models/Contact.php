<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $table = 'kontak';

    protected $fillable = [
        'daerah',
        'jalan',
        'kontak_kantor',
        'kontak_person',
        'nama_kontak_person',
        'email',
        'maps'
    ];
}
