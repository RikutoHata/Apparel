<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\RegisterRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\Login;

class RegisterController extends Controller
{
    public function register()
    {
        return view('register');
    }

    public function confirm(RegisterRequest $request)
    {
        $validated = $request->validated();
        $request ->session()->put('form_data', $validated);
        return view('confirm', ['data' => $validated] );
    }
}
