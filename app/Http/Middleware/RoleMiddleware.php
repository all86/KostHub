<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu untuk mengakses halaman ini.');
        }

        $user = Auth::user();

        // Cek status aktif akun
        if (!$user->status_aktif) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->with('error', 'Akun Anda sedang dinonaktifkan oleh administrator.');
        }

        // Khusus grup 'admin': mencakup 'admin' dan 'pemilik_web'
        if (in_array('admin', $roles) && in_array($user->role, ['admin', 'pemilik_web'])) {
            return $next($request);
        }

        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // Pengalihan berdasarkan role pengguna jika tidak memiliki izin
        return match ($user->role) {
            'admin', 'pemilik_web' => redirect()->route('admin.dashboard')->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.'),
            'pemilik_kost' => redirect()->route('pemilik.dashboard')->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.'),
            default => redirect()->route('akun.dashboard')->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.'),
        };
    }
}

