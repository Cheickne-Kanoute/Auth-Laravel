<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeMail;


class AuthController extends Controller
{
    public function showLogin(){
        if (auth()->check()) {
            return redirect()->route('dashboard');
        } else {
            return view('auth.login');
        }
    }

    public function showRegister(){
        if (auth()->check()) {
            return redirect()->route('dashboard');
        } else {
            return view('auth.register');
        }
    }

    public function login(Request $request){
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard')->with('success', 'Connexion réussie');
        } else {
            return back()->withErrors(['error' => 'Mot de passe ou email incorrect']);
        }
    }

    public function register(Request $request){

        $data = $request->only('name', 'email', 'password', 'password_confirmation');
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $data['password'] = Hash::make($data['password']);
        $user = User::create($data);

        Mail::to($user->email)->send(new WelcomeMail($user));

        return redirect()->route('login')->with('success', 'Inscription réussie, vous pouvez maintenant vous connecter');
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
