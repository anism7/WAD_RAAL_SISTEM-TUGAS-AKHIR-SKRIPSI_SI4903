<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopikRiset extends Model
{
    protected $table = 'topik_riset';
    
    public $timestamps = false; 

    protected $fillable = [
        'namaTopik',
        'rumpunIlmu',
        'kataKunci',
        'deskripsi'
    ];
}