<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $registered = $request->only('email','password');

        if(Auth::attempt($registered)){
            $request->session()->regenerate();
            return redirect()->intended('/weight_logs');
        }

        return back()->withErrors([
            'email'=>'メールアドレスを入力してください',
            'password'=>'パスワードを入力してください',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
