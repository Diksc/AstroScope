<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\alat;
class kategori extends Model
{
    protected $fillable = [
        'nama_kategori'
    ];
    public function alats()
    {
        return $this->hasMany(alat::class);
    }
}
