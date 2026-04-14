<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class alat extends Model
{

use softDeletes;
protected $dates = ['deleted_at'];
    protected $table = 'alats';

  protected $fillable = [
        'nama_alat',
        'kategori_id',
        'stok',
        'kode_alat',
        'tarif_denda_per_hari', // Ini biaya keterlambatan
        'biaya_pinjam',         // <-- Tambahan Baru
        'biaya_rusak',          // <-- Tambahan Baru
        'poto'
    ];
    public function details()
    {
        return $this->hasMany(DetailTransaksi::class);
    }
    public function kategori()
    {
        return $this->belongsTo(kategori::class, 'kategori_id');
    }
    public function logStok()
    {
        return $this->hasMany(log_stok::class);
    }
}
