<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class RegisterUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }
    public function store()
    {
        //validation

        $validationAttributes = request()->validate([
            'first_name' => ['required'],
            'email' => ['required'],
            'password' => ['required', Password::min(6), 'confirmed']
        ]);
        //create
        //$user = User::create($validationAttributes);
        $user = User::create([
            'first_name' => request('first_name'),
            'email' => request('email'),
            'password' => request('password')
        ]);
        //log in
        Auth::login($user);

        return redirect("/jobs");
    }
}
