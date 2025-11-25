<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,verifikator,keuangan,kepala_sekolah,siswa',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'role.required' => 'Silakan pilih role login.',
            'role.in' => 'Role yang dipilih tidak valid.',
        ]);

        $credentials = $request->only('email', 'password');
        
        // Cek apakah user ada dan aktif
        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            return back()->withErrors([
                'email' => 'Email tidak terdaftar dalam sistem.',
            ])->withInput($request->except('password'));
        }
        
        if (!$user->is_active) {
            return back()->withErrors([
                'email' => 'Akun Anda tidak aktif. Hubungi administrator.',
            ])->withInput($request->except('password'));
        }
        
        // Mapping role untuk kompatibilitas
        $roleMapping = [
            'admin' => 'admin_panitia',
            'verifikator' => 'verifikator',
            'keuangan' => 'bagian_keuangan',
            'kepala_sekolah' => 'kepala_sekolah',
            'siswa' => 'pendaftar'
        ];
        
        $expectedRole = $roleMapping[$request->role] ?? $request->role;
        
        // Cek role sebelum attempt login
        if ($user->role !== $expectedRole) {
            $roleNames = [
                'admin' => 'Admin Panitia',
                'verifikator' => 'Verifikator',
                'keuangan' => 'Keuangan',
                'kepala_sekolah' => 'Kepala Sekolah',
                'siswa' => 'Siswa',
                'admin_panitia' => 'Admin Panitia',
                'bagian_keuangan' => 'Bagian Keuangan'
            ];
            
            $userRoleName = $roleNames[$user->role] ?? $user->role;
            $requestRoleName = $roleNames[$request->role] ?? $request->role;
            
            return back()->withErrors([
                'role' => "Akun Anda terdaftar sebagai {$userRoleName}, bukan {$requestRoleName}.",
            ])->withInput($request->except('password'));
        }
        
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            
            // Reset login attempts on successful login
            $request->session()->forget(['login_attempts', 'login_blocked_until']);
            
            Log::info('User logged in', [
                'user_id' => Auth::id(),
                'email' => Auth::user()->email,
                'role' => Auth::user()->role,
                'ip' => $request->ip()
            ]);
            
            return redirect()->intended(Auth::user()->getDashboardRoute());
        }

        // Tambahan attempt counter untuk security
        $attempts = $request->session()->get('login_attempts', 0) + 1;
        $request->session()->put('login_attempts', $attempts);
        
        if ($attempts >= 5) {
            $request->session()->put('login_blocked_until', now()->addMinutes(15));
            return back()->withErrors([
                'email' => 'Terlalu banyak percobaan login. Coba lagi dalam 15 menit.',
            ]);
        }
        
        return back()->withErrors([
            'password' => 'Password yang Anda masukkan salah.',
        ])->withInput($request->except('password'));
    }

    public function logout(Request $request)
    {
        Log::info('User logged out', [
            'user_id' => Auth::id(),
            'email' => Auth::user()->email ?? 'Unknown',
            'ip' => $request->ip()
        ]);
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/')->with('success', 'Anda telah berhasil logout.');
    }
}