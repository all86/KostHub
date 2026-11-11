@extends('layouts.app')

@section('title', 'Masuk ke Akun - KosHub')

@section('content')
<section class="max-w-md mx-auto px-4 py-12 sm:py-16">
    <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
        <div class="text-center space-y-3">
            <a href="{{ route('home') }}" class="inline-block hover:opacity-95 transition">
                <img src="{{ asset('images/logo.png') }}" alt="KostHub" class="h-11 w-auto object-contain mx-auto">
            </a>
            <h1 class="text-2xl font-extrabold text-slate-900">Masuk ke KostHub</h1>
            <p class="text-xs text-slate-500">Pilih salah satu akun demo atau masukkan email terdaftar</p>
        </div>

        @if($errors->any())
            <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-xs space-y-1">
                @foreach($errors->all() as $err)
                    <div>• {{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-slate-700 mb-1">Alamat Email</label>
                <input type="email" name="email" id="inputEmail" value="{{ old('email', 'admin@koshub.id') }}" required class="w-full font-medium px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <div class="flex justify-between items-center mb-1">
                    <label class="block font-bold text-slate-700">Kata Sandi</label>
                </div>
                <input type="password" name="password" id="inputPassword" value="admin123" required class="w-full font-medium px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center gap-2 cursor-pointer text-slate-600">
                    <input type="checkbox" name="remember" class="rounded text-blue-600 focus:ring-blue-500">
                    <span>Ingat saya di perangkat ini</span>
                </label>
            </div>

            <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-md shadow-blue-600/20 transition">
                Masuk Sekarang &rarr;
            </button>
        </form>

        <!-- Pilihan Cepat Akun Demo (4 Role) -->
        <div class="pt-4 border-t border-slate-100 space-y-2">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block text-center">Login Cepat dengan Role Demo:</span>
            <div class="grid grid-cols-2 gap-2 text-[11px]">
                <button type="button" onclick="setDemo('admin@koshub.id', 'admin123')" class="p-2 text-left bg-slate-50 hover:bg-blue-50 hover:border-blue-300 border border-slate-200 rounded-lg transition">
                    <strong class="block text-slate-800">1. Admin Web</strong>
                    <span class="text-[10px] text-slate-500">admin@koshub.id</span>
                </button>
                <button type="button" onclick="setDemo('owner@koshub.id', 'owner123')" class="p-2 text-left bg-slate-50 hover:bg-blue-50 hover:border-blue-300 border border-slate-200 rounded-lg transition">
                    <strong class="block text-slate-800">2. Pemilik Web</strong>
                    <span class="text-[10px] text-slate-500">owner@koshub.id</span>
                </button>
                <button type="button" onclick="setDemo('pemilik.budi@koshub.id', 'password123')" class="p-2 text-left bg-slate-50 hover:bg-blue-50 hover:border-blue-300 border border-slate-200 rounded-lg transition">
                    <strong class="block text-slate-800">3. Pemilik Kost (6 Kos)</strong>
                    <span class="text-[10px] text-slate-500">Budi (Kelola 6 Kost Sekaligus)</span>
                </button>
                <button type="button" onclick="setDemo('penyewa.andi@koshub.id', 'password123')" class="p-2 text-left bg-slate-50 hover:bg-blue-50 hover:border-blue-300 border border-slate-200 rounded-lg transition">
                    <strong class="block text-slate-800">4. Penyewa</strong>
                    <span class="text-[10px] text-slate-500">Andi (KTP Verified)</span>
                </button>
            </div>
        </div>

        <div class="text-center text-xs text-slate-500 pt-2">
            Belum punya akun? <a href="{{ route('register') }}" class="text-blue-600 font-bold hover:underline">Daftar Akun Baru</a>
        </div>
    </div>
</section>

<script>
function setDemo(email, pass) {
    document.getElementById('inputEmail').value = email;
    document.getElementById('inputPassword').value = pass;
}
</script>
@endsection
