<?php

namespace App\Models;
use App\Models\Tagihan;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';

    protected $fillable = [

        'nama_pelanggan',
        'nomor_telepon',
        'alamat',
        'paket_internet',
        'harga_paket',
        'status_pelanggan'

    ];

    public function tagihan()
    {
        return $this->hasMany(
            Tagihan::class
        );
    }
}