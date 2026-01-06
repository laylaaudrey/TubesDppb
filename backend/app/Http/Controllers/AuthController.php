<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    // =====================
    // SHOW PAGES
    // =====================
    public function showLogin()
    {
        return view('auth.login'); // resources/views/auth/login.blade.php
    }

    public function showRegister()
    {
        return view('auth.register'); // resources/views/auth/register.blade.php
    }

    // =====================
    // REGISTER
    // =====================
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        // Optional: batasi domain email (kalau mau)
        $email = strtolower($data['email']);
        $allowed = str_ends_with($email, '@gmail.com') || str_ends_with($email, '@mitigasi.plus');
        if (!$allowed) {
            return back()->withErrors([
                'email' => 'Domain email tidak diizinkan.'
            ])->withInput();
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $email,
            'password' => Hash::make($data['password']),
            'profile_completed' => false, // pastikan kolom ini ada di tabel users
        ]);

        auth()->login($user);

        // setelah register biasanya isi profil dulu
        return redirect()->route('profile.setup');
    }

    // =====================
    // LOGIN
    // =====================
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!auth()->attempt($credentials)) {
            return back()->withErrors([
                'email' => 'Email atau password salah.'
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = auth()->user();
        $email = strtolower($user->email);

        // wajib setup profil dulu
        if (!$user->profile_completed) {
            return redirect()->route('profile.setup');
        }

        // admin
        if (str_ends_with($email, '@mitigasi.plus')) {
            return redirect()->route('dashboard.admin');
        }

        // user
        if (str_ends_with($email, '@gmail.com')) {
            return redirect()->route('dashboard.user');
        }

        // domain tidak sah (safety fallback)
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->withErrors([
            'email' => 'Domain email tidak diizinkan.'
        ]);
    }

    // =====================
    // LOGOUT
    // =====================
    public function logout(Request $request)
    {
        auth()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // =====================
    // API METHODS (JSON Response)
    // =====================

    public function apiRegister(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:150'],
        ]);

        $email = strtolower($data['email']);
        $allowed = str_ends_with($email, '@gmail.com') || str_ends_with($email, '@mitigasi.plus');
        if (!$allowed) {
            return response()->json([
                'success' => false,
                'message' => 'Domain email tidak diizinkan. Hanya @gmail.com atau @mitigasi.plus yang diizinkan.'
            ], 422);
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $email,
            'password' => Hash::make($data['password']),
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'],
            'profile_completed' => true, // Langsung lengkap karena sudah ada phone dan address
        ]);

        // Generate token
        $token = $user->createToken('mobile-app')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'address' => $user->address,
                'profile_completed' => $user->profile_completed,
            ]
        ], 201);
    }

    public function apiLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', strtolower($credentials['email']))->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah.'
            ], 401);
        }

        // Generate token
        $token = $user->createToken('mobile-app')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'full_name' => $user->full_name,
                'phone' => $user->phone,
                'address' => $user->address,
                'location' => $user->location,
                'profile_completed' => $user->profile_completed ? true : false,
            ]
        ]);
    }

    public function apiLogout(Request $request)
    {
        // Revoke current token
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil'
        ]);
    }
}
