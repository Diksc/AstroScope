<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    protected $fillable = [
        'transaksi_id',
        'alat_id',
        'jumlah',
        'kondisi_awal',
        'kondisi_kembali',
        'denda'
    ];
    public function Transaksi()
    {
        return $this->belongsTo(Transaksi::class);
    }
    public function alat()
    {
        return $this->belongsTo(alat::class);
    }
}
