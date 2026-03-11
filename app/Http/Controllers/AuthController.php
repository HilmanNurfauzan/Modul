<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        // Cek jika sudah login, lempar ke index
        if (session()->has('username')) return redirect()->route('home');

        $saved_username = $request->cookie('remember_user', '');
        return view('login', compact('saved_username'));
    }

    public function login(Request $request)
    {
        $username = trim($request->input('username', ''));
        $password = trim($request->input('password', ''));
        $remember = $request->has('remember');

        $valid_username = 'admin';
        $valid_password = 'admin123';

        if ($username === $valid_username && $password === $valid_password) {
            // Set Session Laravel
            session(['log_in' => true, 'username' => $username]);

            if ($remember) {
                Cookie::queue('remember_user', $username, 43200); // 30 hari
            } else {
                Cookie::queue(Cookie::forget('remember_user'));
            }

            return redirect()->route('home');
        }

        // Jika gagal, kembalikan ke login dengan pesan error
        return back()->with('error', 'Login gagal! Username atau password salah.');
    }

    public function logout()
    {
        session()->flush(); // Hapus semua session
        return redirect()->route('login');
    }
}
