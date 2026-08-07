<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Format email atau password tidak valid.'
            ], 422);
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            \App\Models\ActivityLog::create([
                'user_id' => $user->id,
                'activity' => $user->role === 'admin' ? 'Login Admin' : 'Login Investor',
                'description' => "Pengguna {$user->name} berhasil masuk ke sistem.",
                'ip_address' => $request->ip()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Login berhasil. Dialihkan...',
                'role' => $user->role,
                'name' => $user->name,
                'email' => $user->email,
                'redirect' => $user->role === 'admin' ? route('admin.dashboard') : route('dashboard')
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Email atau password salah.'
        ], 401);
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        \App\Models\ActivityLog::create([
            'user_id' => $user->id,
            'activity' => 'Login Investor',
            'description' => "Investor baru {$user->name} terdaftar dan masuk ke sistem.",
            'ip_address' => $request->ip()
        ]);

        // Notify Admin of new investor registration
        \App\Models\Notification::create([
            'user_id' => null,
            'title' => 'Investor Baru Terdaftar',
            'message' => "Investor baru dengan nama {$user->name} ({$user->email}) telah terdaftar di platform."
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pendaftaran berhasil. Dialihkan...',
            'role' => $user->role,
            'name' => $user->name,
            'email' => $user->email,
            'redirect' => route('dashboard')
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $cookie = cookie()->forget(Auth::getRecallerName());
        return redirect()->route('welcome')->withCookie($cookie);
    }

    private function redirectBasedOnRole($user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('dashboard');
    }
}
