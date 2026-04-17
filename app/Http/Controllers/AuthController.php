<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $response = Http::withHeaders([
            'Authorization' => 'Bearer BbUtQABn8nHhYWjjs3bQT-dz2G7TzBO-',
            'Accept' => 'application/json'
        ])
            ->asForm() // ini penting (karena pakai form-data)
            ->post('https://hrisservice.hc-kbu.com/v1/security/validate', [
                'username' => $request->username,
                'password' => $request->password
            ]);

        if ($response->failed()) {
            return back()->with('error', 'Login gagal');
        }

        $data = $response->json();

        // cek response dari API (sesuaikan dengan response asli)
        if (!isset($data['status']) || $data['status'] != true) {
            return back()->with('error', 'Username / Password salah');
        }

        // simpan session
        Session::put('user', $data['data']);

        return redirect('/dashboard');
    }

    public function logout(Request $request)
    {
        Session::forget('user'); // hapus user
    
        $request->session()->invalidate(); // hancurkan semua session
        $request->session()->regenerateToken(); // keamanan CSRF
    
        return redirect()->route('login'); // ✅ FIX
    }
}
