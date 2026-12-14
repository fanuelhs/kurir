<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kurir extends Model
{
     use HasFactory;

    protected $table = 'kurir';
    protected $primaryKey = 'id_kurir';

    protected $fillable = [
        'nama',
        'telepon',
        'tipe_kendaraan',
        'level',
    ];

    protected $casts = [
        'level' => 'integer',
    ];
}
