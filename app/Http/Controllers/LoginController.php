<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;


class LoginController extends Controller
{
    public function login() 
    {
       return view('login');
    }

    public function register()
    {
        return view('register');
    }

    public function getRegister(Request $request)
    {
        $request->validate([
            'full_name' => 'required',
            'email' => ['required', 'max:255', 'email', 'unique:users'],
            'password' => 'required',
        ]);
    
        $user = User::create([
            'full_name' => $request->input('full_name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')), 
            'remember_token' => Str::random(60),             
        ]);    
    
        if ($user) {
            Auth::login($user);
            return redirect()->intended('/dashboard'); // Ensure /dashboard is not redirecting back to /register
        } else {
            return redirect()->back()->with('error', 'Invalid Credentials');
        }
    }

    public function getLogin(Request $request)
    {
        $request->validate([
            'email'=>'required',
            'password'=>'required',
        ]);

        $validated=auth()->attempt([
            'email'=> $request->email,
            'password'=> $request->password,
        ],$request->password);

        if ($validated) {
            return redirect()->route('home')->with('success', 'Login Successfully');
            
        } else {
            return redirect()->back()->with('error', 'Invalid Credentials');
        }
    }
}
