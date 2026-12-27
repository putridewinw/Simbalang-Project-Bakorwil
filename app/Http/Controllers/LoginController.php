<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function form() { return view('auth.login'); }

    public function login(Request $r)
    {
        $d = $r->validate(['login' => 'required|string', 'password' => 'required|string'],
            ['login.required' => 'Username atau email wajib diisi.', 'password.required' => 'Kata sandi wajib diisi.']);
        $kolom = filter_var($d['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        if (Auth::attempt([$kolom => $d['login'], 'password' => $d['password']], $r->boolean('ingat'))) {
            $r->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }
        return back()->withInput($r->only('login'))->withErrors(['login' => 'Username/email atau kata sandi salah.']);
    }

    public function logout(Request $r)
    {
        Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken();
        return redirect()->route('login');
    }
}
