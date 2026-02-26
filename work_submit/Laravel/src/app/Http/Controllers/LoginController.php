<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Auth;


class LoginController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function authenticator(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');
       

        if (Auth::attempt($credentials)) {

            if (!Auth::user()->hasVerifiedEmail()) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'メール認証が完了していません。'
                ]);
            }
            return redirect()->route('apparel.index');
        }
        return back()->withErrors([
            'email' => 'ログイン情報が正しくありません。'
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('apparel.index');
    }
}
