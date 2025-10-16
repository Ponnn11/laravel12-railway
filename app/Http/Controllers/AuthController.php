<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::guard('client')->attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('clients.vchome')); // arahkan ke vchome
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    public function logout(Request $request)
{
    /* 1. Logout semua guard yang mungkin dipakai */
    Auth::guard('web')->logout();
    Auth::guard('client')->logout();

    /* 2. Hapus session & regenerasi token */
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    /* 3. Redirect ke halaman login */
    return redirect()->route('login');
}
}