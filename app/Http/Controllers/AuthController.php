<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login guru.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle proses autentikasi / login guru.
     * Mendukung pemanggilan via antarmuka web maupun REST API.
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $guru = Guru::where('username', $validated['username'])->first();

        // Validasi kredensial pengguna
        if (! $guru || ! Hash::check($validated['password'], $guru->password)) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Username atau password salah.',
                ], 401);
            }

            return back()->withErrors([
                'username' => 'Username atau password salah.',
            ])->withInput($request->only('username'));
        }

        // Cek apakah status akun guru aktif
        if (isset($guru->status_aktif) && ! $guru->status_aktif) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akun guru tidak aktif. Silakan hubungi administrator.',
                ], 403);
            }

            return back()->withErrors([
                'username' => 'Akun guru tidak aktif. Silakan hubungi administrator.',
            ])->withInput($request->only('username'));
        }

        // Inisialisasi sesi login
        Auth::login($guru);

        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Login berhasil.',
                'data' => [
                    'id_guru' => $guru->id_guru,
                    'nama_guru' => $guru->nama_guru,
                    'username' => $guru->username,
                    'nip' => $guru->nip,
                    'email' => $guru->email,
                ],
            ], 200);
        }

        return redirect()->intended('/dashboard');
    }

    /**
     * Handle proses logout guru.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Logout berhasil.',
            ], 200);
        }

        return redirect()->route('login');
    }

    /**
     * Mendapatkan profil guru yang saat ini sedang terautentikasi.
     */
    public function me(Request $request): JsonResponse
    {
        $guru = Auth::user() ?? $request->user();

        if (! $guru) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak terautentikasi.',
            ], 401);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id_guru' => $guru->id_guru,
                'nama_guru' => $guru->nama_guru,
                'username' => $guru->username,
                'nip' => $guru->nip,
                'email' => $guru->email,
            ],
        ], 200);
    }
}
