<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        // Cek apakah user sebelumnya login tapi sesi telah habis
        if (!Auth::check() && session()->has('was_logged_in')) {
            return view('Auth.login')->with('session_expired', true);
        }

        return view('Auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password harus diisi'
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            // Cek status user
            switch ($user->status) {
                case 0:
                    Auth::logout();
                    return back()
                        ->withErrors([
                            'email' => 'Akun Anda belum diaktifkan. Silakan hubungi Sekretaris Nagari.',
                        ])
                        ->withInput($request->only('email'));
                
                case 1:
                    Auth::logout();
                    return back()
                        ->withErrors([
                            'email' => 'Akun Anda telah ditangguhkan. Silakan hubungi Sekretaris Nagari.',
                        ])
                        ->withInput($request->only('email'));
                
                case 2:
                    $request->session()->regenerate();
                    // Tandai bahwa user telah login
                    $request->session()->put('was_logged_in', true);

                    // Redirect berdasarkan role
                    return match ($user->role) {
                        'Sekretaris Nagari' => redirect()->route('dashboard')
                            ->with('success', 'Selamat Datang Sekretaris Nagari!'),
                        'Wali Nagari' => redirect()->route('dashboard')
                            ->with('success', 'Selamat Datang Wali Nagari!'),
                        'Wali Korong' => redirect()->route('dashboard')
                            ->with('success', 'Selamat Datang Wali Korong!'),
                        'Kasi Kesejahteraan' => redirect()->route('dashboard')
                            ->with('success', 'Selamat Datang Kasi Kesejahteraan!'),
                        default => $this->handleInvalidRole()
                    };
                
                default:
                    Auth::logout();
                    return back()
                        ->withErrors([
                            'email' => 'Status akun tidak valid. Silakan hubungi Sekretaris Nagari.',
                        ])
                        ->withInput($request->only('email'));
            }
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password yang Anda masukkan salah',
            ])
            ->withInput($request->only('email'));
    }

    private function handleInvalidRole()
    {
        Auth::logout();
        return redirect()->route('login')
            ->with('error', 'Akun Anda tidak memiliki akses yang valid.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Pertahankan informasi bahwa user sebelumnya login
        $request->session()->put('was_logged_in', true);

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil logout.');
    }
}
