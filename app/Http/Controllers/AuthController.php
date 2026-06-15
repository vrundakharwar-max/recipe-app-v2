<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Register Page
    public function register()
    {
        return view('auth.register');
    }

    // Store Register Data
    public function registerStore(Request $req)
    {
        $req->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:4'
        ]);

        User::create([
            'name' => $req->name,
            'email' => $req->email,
            'password' => Hash::make($req->password),
            'role' => 'user',
            'chef_status' => $request->role == 'chef'
                        ? 'pending'
                        : null,
        ]);

        return redirect('/login')->with('success', 'Register Successfully');
    }

    // Login Page
    public function login()
    {
        return view('auth.login');
    }

    // Login Check
    public function logincheck(Request $req)
    {
        $credentials = $req->only('email', 'password');

        if(Auth::attempt($credentials))
        {
            if(auth()->user()->role == 'admin')
            {
                return redirect('/admin/dashboard');
            }
            elseif(auth()->user()->role == 'chef')
            {
                return redirect('/chef/dashboard');
            }
            else
            {
                return redirect('/');
            }
        }

        return back()->with('error', 'Invalid Credentials');
    }

    // Logout
    public function logout()
    {
        Auth::logout();

        return redirect('/login');
    }
}