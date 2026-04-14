<?php

namespace App\Http\Controllers;

use App\Models\Login;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index() {
        if (Auth::check()) return redirect('/buku');
        return view('auth.login');
    }

    public function showRegisterForm() {
        return view('auth.rlogin');
    }

    public function register(Request $request) {
        Login::create([
            'gmail' => $request->gmail,
            'sandi' => Hash::make($request->sandi),
        ]);
        return redirect('/')->with('success', 'Berhasil daftar! Silakan Login.');
    }

    public function login(Request $request) {
        $credentials = [
            'gmail'    => $request->gmail,
            'password' => $request->sandi,
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            // Redirect ke /buku (ini akan memanggil BukuController@index)
            return redirect()->intended('/buku');
        }

        return back()->with('error', 'Gmail atau Password salah!');
    }
    public function logout(Request $request)
    {
        Auth::logout(); // Hapus status login di server

        $request->session()->invalidate(); // Hapus session
        $request->session()->regenerateToken(); // Buat token baru demi keamanan

        // Lempar ke route bernama 'login'
        return redirect()->route('login');
    }
}
