<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penonton extends Model
{
    protected $table = 'penonton';

    public $timestamps = false;

    protected $fillable = [
        'nama',
        'no_hp',
        'tipe_tiket',
        'jumlah_tiket',
        'tanggal_pesan'
    ];
}
