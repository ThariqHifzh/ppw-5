<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestasi extends Model
{
    protected $fillable = [
        'judul',
        'divisi',
        'lomba',
        'hadiah',
        'tanggal',
        'foto',
        'jenis',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'hadiah' => 'integer',
    ];

}