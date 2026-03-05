<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    public function index()
    {
        return view('admin.login');
    }

    // Show Login Form
    public function showLogin()
    {
        return view('admin.login');
    }

    // Login User
    public function login(Request $request)
    {
        // dd($request->all());die;
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
              notify()->success('⚡️ Login Successfully!');
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Invalid Credentials');
    }

    // Dashboard
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    // Logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
