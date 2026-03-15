<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Services extends Model
{
    protected $table = 'layananjasa';
    protected $fillable = [
    'layanan',
    'detail',
    'deskripsi',
    'slug',
    'icon'
    ];
}
