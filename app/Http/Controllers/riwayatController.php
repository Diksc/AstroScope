<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\alat;
class riwayatController extends Controller
{
     public function index()
    {
        $riwayats = Transaksi::with(['user', 'details.alat', 'nama_alat'])
        ->latest()
        ->get();
        return view('riwayat.index', compact('riwayats'));
    }
}
