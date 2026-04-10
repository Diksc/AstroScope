<?php

namespace app\helpers;

use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Auth;

class logHelper
{
    public static function simpan($aktivitas)
    {
        LogAktivitas::create([
            'user_id' => Auth::id(),
            'aktivitas' => $aktivitas
        ]);
    }
}
