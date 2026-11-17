<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $table = 'dosen';

    // Primary key berupa NIDN (string), bukan id auto increment
    protected $primaryKey = 'nidn';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'nidn',
        'nama',
        'jabatan',
        'kepakaran',
    ];
}
