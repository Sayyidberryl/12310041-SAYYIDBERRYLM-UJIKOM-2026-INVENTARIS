<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function loginUser(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = $request->only('email', 'password');

        if (Auth::attempt($user)) {
            return redirect()->route('landing');
        } else {
            return redirect()->back()->with('error', 'gagal login, silahkan coba lagi');
        }
    }

    public function logoutUser(Request $request)
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'Berhasil logout');
    }
}