<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function userRegister(Request $request)
    {
        abort(403, 'Self-registration is disabled. Please contact an admin.');
    }

    public function userLogin(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, (bool) $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();
            $request->session()->put([
                'managed_user_name' => $user->name,
                'managed_user_role_name' => $user->role,
            ]);

            return redirect()->intended(route('dashboard'))->with('success', 'Welcome back.');
        }

        return back()
            ->withErrors(['username' => 'Invalid username or password.'])
            ->withInput();
    }

    public function adminRegister(Request $request)
    {
        abort(403, 'Admin registration is disabled.');
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, (bool) $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (!Auth::user()->isAdmin()) {
                Auth::logout();
                return back()
                    ->withErrors(['username' => 'This account is not an admin.'])
                    ->withInput();
            }

            $user = Auth::user();
            $request->session()->put([
                'managed_user_name' => $user->name,
                'managed_user_role_name' => $user->role,
            ]);

            return redirect()->route('dashboard')->with('success', 'Welcome, admin.');
        }

        return back()
            ->withErrors(['username' => 'Invalid username or password.'])
            ->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->forget(['managed_user_name', 'managed_user_role_name']);

        return redirect('/')->with('success', 'Logged out.');
    }
}
