<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'user_id',
        'petugas_id',
        'tanggal_pinjam',
        'tanggal_jatuh_tempo',
        'tanggal_kembali',
        'status',
        'total_denda',
        'catatan'
    ];
    public function user()
    {
        return $this->belongsTo(user::class, 'user_id');
    }
    public function petugas()
    {
        return $this->belongsTo(user::class, 'petugas_id');
    }
    public function details()
    {
        return $this->hasMany(DetailTransaksi::class);
    }
    public function logStok()
    {
        return $this->hasMany(log_stok::class);
    }
    public function alat()
    {
        return $this->hasMany(log_stok::class);
    }


}
