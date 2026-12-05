<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

class AuthController extends Controller
{
    public function loginForm() { return view('auth.login', ['seo' => ['title' => site_setting('login_seo_title', 'Sign In | Mentawai Surf Journey'), 'description' => site_setting('login_seo_description', 'Sign in to comment on and like Mentawai Surf Journey journal articles.'), 'robots' => 'noindex,nofollow']]); }
    public function registerForm() { return view('auth.register', ['seo' => ['title' => site_setting('register_seo_title', 'Create an Account | Mentawai Surf Journey'), 'description' => site_setting('register_seo_description', 'Create a guest account to join the Mentawai Surf Journey journal community.'), 'robots' => 'noindex,nofollow']]); }

    public function login(Request $request)
    {
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'These credentials do not match our records.'])->onlyInput('email');
        }
        $request->session()->regenerate();
        return redirect()->intended(route('home'))->with('status', 'Welcome back. You are signed in.');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'], 'email' => ['required', 'string', 'email', 'max:190', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(10)->letters()->numbers()], 'terms' => ['accepted'],
        ]);
        unset($data['terms']);
        $user = User::create($data);
        Role::findOrCreate('guest', 'web');
        $user->assignRole('guest');
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('home')->with('status', 'Your guest account is ready. You can now comment on and like journal articles.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('status', 'You have been signed out.');
    }
}
