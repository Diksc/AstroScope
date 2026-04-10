<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\alat;
use Barryvdh\DomPDF\Facade\Pdf;

class laporanController extends Controller
{
    public function index()
    {
        $laporans = Transaksi::with(['user', 'details.alat', ])
        ->latest()
        ->get();
        return view('laporan.index', compact('laporans'));
    }

    public function exportPdf()
    {
        $laporans = Transaksi::with(['user', 'details.alat'])
        ->latest()
        ->get();

        $pdf = Pdf::loadView('laporan.pdf', compact('laporans'));
        return $pdf->download('laporan-NebulaSkyTools.pdf');
    }
}
