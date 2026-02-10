<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\RegisterRequest;
use App\Models\ApparelUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function register(Request $request)
    {
        $request->session()->forget('form_data');
        return view('register');
    }

    public function back(Request $request)
    {
        return view('register');
    }

    public function confirm(RegisterRequest $request)
    {
        $validated = $request->validated();
        $request->session()->put('form_data', $validated);
        return view('confirm', ['data' => $validated]);
    }

    public function complete(Request $request)
    {
        $data = $request->session()->get('form_data');
        if (!$data) {
            return redirect()->route('register');
        }


        $user=ApparelUser::create([
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        $user->sendEmailVerificationNotification();
        $request->session()->forget('form_data');

        return redirect()-> route('verification.notice');
    }
}
