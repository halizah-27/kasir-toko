<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $cred = $request->validate([
            'username' => ['required'],
            'password' => ['required']
        ]);

        $user = \App\Models\User::where('username', $request->username)->first();

if (!$user) {
    return back()->withErrors([
        'username' => 'Username tidak ditemukan.',
    ])->onlyInput('username');
}

if (!\Hash::check($request->password, $user->password)) {
    return back()->withErrors([
        'password' => 'Password yang diberikan salah.',
    ])->withInput();
}

Auth::login($user, $request->remember);
return redirect('/');


        if (Auth::attempt($cred, $request->remember)) {
            return redirect('/');
        }

        return back()->withErrors([
            'username' => 'Username atau Password yang diberikan salah.',
        ])->onlyInput('username');
    }   

    public function logout(Request $request) 
    {   
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
