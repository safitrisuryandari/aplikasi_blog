<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'user_name' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt([
            'user_name' => $request->user_name,
            'password' => $request->password
        ])) {

            session([
                'waktu_login' => now()->format('d-m-Y H:i:s')
            ]);

            return redirect()->route('dashboard');
        }

        return back()->with('gagal', 'Username atau Password salah');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}