<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function login(){
        return view('auths.login');
    }

    public function authentication(Request $req){
        $credentials = $req->only('email', 'password');
        $remember = $req->has('remember') ? true : false;


    if (auth()->attempt($credentials, $remember)) {
        $req->session()->regenerate();
        return redirect()->intended('/posts')->with('success', 'Login successfully...');
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->onlyInput('email');
    }

    public function logout(){
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/login')->with('success', 'Logout successfully...');
    }

    public function register(){
        return view('auths.register');
    }

    public function store(Request $req){
        $validated = $req->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('login')->with('success', 'Registration successfully...');
    }
}
