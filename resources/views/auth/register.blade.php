@extends('layouts.app')

@section('title', 'Pendaftaran Akun Baru - KosHub')

@section('content')
<section class="max-w-lg mx-auto px-4 py-12 sm:py-16">
    <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
        <div class="text-center space-y-3">
            <a href="{{ route('home') }}" class="inline-block hover:opacity-95 transition">
                <img src="{{ asset('images/logo.png') }}" alt="KostHub" class="h-11 w-auto object-contain mx-auto">
            </a>
            <h1 class="text-2xl font-extrabold text-slate-900">Daftar Akun KostHub</h1>
            <p class="text-xs text-slate-500">Cari kos impian atau sewakan properti kos Anda dengan aman</p>
        </div>

        @if($errors->any())
            <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-xs space-y-1">
                @foreach($errors->all() as $err)
                    <div>• {{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" class="space-y-4 text-xs">
            @csrf

            <!-- Pilihan Tipe Akun (Penyewa vs Pemilik Kost) -->
            <div>
                <label class="block font-bold text-slate-700 mb-1.5">Saya mendaftar sebagai:</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-center gap-2 p-3 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-50 has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50/50">
                        <input type="radio" name="role" value="penyewa" checked class="text-blue-600 focus:ring-blue-500">
                        <div>
                            <strong class="block text-slate-800 text-xs">Pencari / Penyewa Kos</strong>
                            <span class="text-[10px] text-slate-400">Ingin menyewa kamar kos</span>
                        </div>
                    </label>
                    <label class="flex items-center gap-2 p-3 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-50 has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50/50">
                        <input type="radio" name="role" value="pemilik_kost" {{ old('role') === 'pemilik_kost' ? 'checked' : '' }} class="text-blue-600 focus:ring-blue-500">
                        <div>
                            <strong class="block text-slate-800 text-xs">Pemilik Kost</strong>
                            <span class="text-[10px] text-slate-400">Punya properti kos</span>
                        </div>
                    </label>
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Cth: Muhammad Farhan" class="w-full font-medium px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com" class="w-full font-medium px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Nomor WhatsApp / HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp') }}" required placeholder="08xxxxxxxxxx" class="w-full font-medium px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Kata Sandi (Min 8 Karakter)</label>
                    <input type="password" name="password" required class="w-full font-medium px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Ulangi Kata Sandi</label>
                    <input type="password" name="password_confirmation" required class="w-full font-medium px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <!-- Pernyataan UU Perlindungan Data Pribadi (PDP) -->
            <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl">
                <label class="flex items-start gap-2 cursor-pointer text-slate-600">
                    <input type="checkbox" name="persetujuan" value="1" required class="rounded text-blue-600 focus:ring-blue-500 mt-0.5">
                    <span class="text-[11px] leading-relaxed">
                        Saya menyetujui <a href="#" class="text-blue-600 underline">Syarat & Ketentuan</a> KosHub dan mengizinkan pemrosesan data pribadi secara aman sesuai ketentuan Undang-Undang Pelindungan Data Pribadi (UU PDP).
                    </span>
                </label>
            </div>

            <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-md shadow-blue-600/20 transition">
                Daftar Sekarang &rarr;
            </button>
        </form>

        <div class="text-center text-xs text-slate-500 pt-2 border-t border-slate-100">
            Sudah memiliki akun? <a href="{{ route('login') }}" class="text-blue-600 font-bold hover:underline">Masuk di sini</a>
        </div>
    </div>
</section>
@endsection
