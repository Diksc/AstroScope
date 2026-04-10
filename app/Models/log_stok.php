<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class log_stok extends Model
{
    protected $fillable = [
        'alat_id',
        'transaksi_id',
        'user_id',
        'tipe',
        'jumlah',
        'keterangan'
    ];
    public function alat()
    {
        return $this->belongsTo(alat::class);
    }
    public function Transaksi()
    {
        return $this->belongsTo(Transaksi::class);
    }
    public function user()
    {
        return $this->belongsTo(user::class);
    }
}
