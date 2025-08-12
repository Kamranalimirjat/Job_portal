<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegister() { return view('auth.register'); }
    public function register(Request $r)
    {
        $data = $r->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|confirmed|min:6',
            'role'=>'required|in:seeker,employer',
            'company'=>'nullable|string|max:255'
        ]);

        $user = User::create([
            'name'=>$data['name'],
            'email'=>$data['email'],
            'password'=>Hash::make($data['password']),
            'role'=>$data['role'],
            'company'=>$data['company'] ?? null,
        ]);

        Auth::login($user);
        return redirect()->route('home');
    }

    public function showLogin() { return view('auth.login'); }
    public function login(Request $r)
    {
        $credentials = $r->validate(['email'=>'required|email','password'=>'required']);
        if (Auth::attempt($credentials, $r->has('remember'))) {
            $r->session()->regenerate();
            return redirect()->intended(route('home'));
        }
        return back()->withErrors(['email'=>'Credentials not match.']);
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('home');
    }
}
