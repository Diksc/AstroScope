<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LogAktivitas;
class LogController extends Controller
{
    public function index()
    {
        $logs = LogAktivitas::with('user')
        ->latest()
        ->get();
        return view('log.index', compact('logs'));
    }
}
