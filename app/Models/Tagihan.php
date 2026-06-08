<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    protected $table = 'tagihan';

    protected $fillable = [

        'pelanggan_id',
        'bulan',
        'tahun',
        'jumlah_tagihan',
        'jatuh_tempo',
        'status_bayar'

    ];

    public function pelanggan()
    {
        return $this->belongsTo(
            Pelanggan::class
        );
    }
}