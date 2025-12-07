<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('username', 'password');

        $user = User::where('email', $credentials['username'])->first();

        if (!$user) {
            return back()->with('error', 'User not found. Check your email.');
        }

        // PLAINTEXT PASSWORD CHECK
        if ($user->password !== $credentials['password']) {
            return back()->with('error', 'Password does not match.');
        }

        Auth::login($user);

        // ⭐ REDIRECT BASED ON ROLE
        if ($user->role === 'admin') {
            return redirect()->route('admin.home');   // correct admin home 
        }

        return redirect()->route('student.home');      // correct student home
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
