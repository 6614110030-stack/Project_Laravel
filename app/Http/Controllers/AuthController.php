<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    function showLogin()
    {
        return view('contents.login');
    }

   
    public function showLoginMember()
    {
        $user = Auth::user(); 
        return view('contents.welcomelogin', compact('user'));
    }


    function checkLogin(Request $request)
    {
        $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required']
        ]);

        if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        return redirect('/welcome')->with('status', 'You have been login successfully.');
        }

        return back()->withErrors([
            'message' => 'Email or Password incorrect.'
        ]);
    }

    public function Logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/')->with('status', 'You have been logged out successfully.');
    }
}
