<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama_depan'  => 'required|string|max:255',
            'nama_belakang' => 'nullable|string|max:255',
            'user_name'   => 'required|string|max:255|unique:penulis,user_name',
            'password'    => 'required|min:6|confirmed',
        ], [
            'nama_depan.required'  => 'Nama depan wajib diisi.',
            'user_name.required'   => 'Username wajib diisi.',
            'user_name.unique'     => 'Username sudah digunakan.',
            'password.required'    => 'Password wajib diisi.',
            'password.min'         => 'Password minimal 6 karakter.',
            'password.confirmed'   => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'nama_depan'   => $request->nama_depan,
            'nama_belakang' => $request->nama_belakang ?? '',
            'user_name'    => $request->user_name,
            'password'     => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Akun berhasil dibuat! Silakan login.');
    }
}