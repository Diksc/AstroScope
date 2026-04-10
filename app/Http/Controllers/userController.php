<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use  Illuminate\Support\Facades\Auth;
class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();
        return view('user.index', compact('users'));
    }

    public function create()
    {
        return view('user.create');
    }

    public function store(Request $request)
    {
        User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'nama' => $request->nama,
            'role' => $request->role,
            'kelas' => $request->kelas
        ]);

        return redirect()->route('user.index')
            ->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('user.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'username' => $request->username,
            'nama' => $request->nama,
            'role' => $request->role,
            'kelas' => $request->kelas
        ]);

        return redirect()->route('user.index')
            ->with('success', 'User berhasil diupdate');
    }

    public function destroy($id)
    {
       $user_dihapus = User::findOrFail($id)->delete();
$admin_dihapus = Auth::user();
if ($admin_dihapus->$id == $user_dihapus->$id) {
        return redirect()->back()->with('error', 'Anda tidak bisa menghapus akun sendiri!');
}
if ($user_dihapus->role == 'admin') {
        return redirect()->back()->with('error', 'Sesama Admin tidak diizinkan untuk saling menghapus!');
    }

    $user_dihapus->delete();
        return redirect()->route('user.index')
            ->with('success', 'User berhasil dihapus');
    }
}
