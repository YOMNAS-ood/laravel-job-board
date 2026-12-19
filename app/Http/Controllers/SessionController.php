<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }
    public function store()
    {
        //validation
        $attributes = request()->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        //attempt to authenticate the user
        if (! Auth::attempt($attributes)) {
            throw ValidationException::withMessages([
                'email' => 'you dont have an account with us, please register first',
            ]);
        }
        //regenerate the session
        request()->session()->regenerate();
        //redirect
        return redirect('/jobs');
    }
    public function destroy()
    {
        Auth::logout();
        return redirect('/');
    }
}
