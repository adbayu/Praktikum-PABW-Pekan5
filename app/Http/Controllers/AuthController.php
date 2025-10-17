<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
  
    public function showLogin()
    {
        return view('Login'); 
    }


    public function login(Request $request)
    {
        
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        
        $users = [
            'admin' => '123456',
            'user'  => 'password',
        ];

        $username = $request->input('username');
        $password = $request->input('password');

        
        if (isset($users[$username]) && $users[$username] === $password) {
            $request->session()->put('username', $username);
            return redirect()->route('dashboard');
        }
        
        return redirect()
            ->route('login.show')
            ->with('error', 'Username atau password salah.');
    }

    // method untuk menampilkan Dashboard dan mengirim variabel username ke view
    public function dashboard(Request $request)
    {
        $username = $request->session()->get('username'); // ambil dari session
        if (!$username) {
            return redirect()->route('login.show')->with('error', 'Silakan login dulu.');
        }
        return view('Dashboard', ['username' => $username]);
    }
}