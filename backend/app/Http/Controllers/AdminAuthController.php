<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    private $adminCredentials = [
        'email' => 'admin@petdiagnosis.com',
        'password' => 'admin123' // In real app, use env variables
    ];

    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if ($request->email === $this->adminCredentials['email'] && 
            $request->password === $this->adminCredentials['password']) {
            
            session(['admin_logged_in' => true]);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid admin credentials.'
        ]);
    }

    public function logout(Request $request)
    {
        session()->forget('admin_logged_in');
        $request->session()->regenerate();
        return redirect('/');
    }
}