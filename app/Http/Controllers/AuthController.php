<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\user;

class AuthController extends Controller
{
    public function showlogin()
    {
        return view('auth.login');
    }
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
$request->validate([
    'username' => 'required|unique:users,username',
    'nama' =>'required',
    'password' =>'required|min:6|confirmed',
    'kelas' =>'nullable',
]);

User::create([
     'username' => $request->username,
    'nama' => $request->nama,
    'password' => Hash::make($request->password),
    'role' => 'user',
    'kelas' =>$request->kelas,
]);

return redirect()->route('login')
->with('succes', 'registrasi berhasil, silahkan login');
    }
    public function login(Request $request)
    {
        $credentials = [
            'username' => $request->username,
            'password' => $request->password
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }
        return back()->with('error', 'username atau password salah');
    }
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
