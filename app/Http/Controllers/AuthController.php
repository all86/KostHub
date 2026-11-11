<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Penyewa;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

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
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if (!$user->status_aktif) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors(['email' => 'Akun Anda sedang dinonaktifkan oleh administrator.']);
            }

            return $this->redirectBasedOnRole($user)
                ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan salah.',
        ])->onlyInput('email');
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
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'no_hp' => ['required', 'string', 'max:20'],
            'role' => ['required', 'in:penyewa,pemilik_kost'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'persetujuan' => ['accepted'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar di KosHub.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'persetujuan.accepted' => 'Anda wajib menyetujui syarat & ketentuan layanan.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'no_hp' => $request->no_hp,
            'role' => $request->role,
            'status_aktif' => true,
        ]);

        // Buat record profil penyewa awal jika mendaftar sebagai penyewa
        if ($user->role === 'penyewa') {
            Penyewa::create([
                'user_id' => $user->id,
                'nama_lengkap' => $user->name,
                'no_hp' => $user->no_hp,
                'status_verifikasi_ktp' => 'belum_diunggah',
                'persetujuan_pdp' => false,
            ]);
        }

        Auth::login($user);

        return $this->redirectBasedOnRole($user)
            ->with('success', 'Pendaftaran berhasil! Selamat datang di platform KosHub.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah berhasil keluar dari sistem.');
    }

    private function redirectBasedOnRole(User $user)
    {
        return match ($user->role) {
            'admin', 'pemilik_web' => redirect()->route('admin.dashboard'),
            'pemilik_kost' => redirect()->route('pemilik.dashboard'),
            default => redirect()->route('akun.dashboard'),
        };
    }
}
