<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Study extends Model
{
    protected $table = 'bidangstudi';
    protected $fillable = [
    'nama_bidang',
    'deskripsi',
    'slug'
];
}
