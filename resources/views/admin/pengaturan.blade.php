@extends('layouts.admin')

@section('title', 'Pengaturan Website - Admin KosHub')
@section('page_title', 'Pengaturan Platform KosHub')

@section('admin_content')
<div class="max-w-3xl bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-6">
    
    <div>
        <h2 class="text-base font-extrabold text-slate-900">Konfigurasi Umum Platform</h2>
        <p class="text-xs text-slate-500">Atur parameter global, identitas brand, dan radius default pencarian kos.</p>
    </div>

    <form action="{{ route('admin.pengaturan.update') }}" method="POST" class="space-y-4 text-xs">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-bold text-slate-700 mb-1">Nama Platform Website</label>
                <input type="text" name="app_name" value="KosHub Platform" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">Tagline Layanan</label>
                <input type="text" name="tagline" value="Pencarian & Sewa Kamar Kos Terverifikasi" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-bold text-slate-700 mb-1">Radius Jarak Default (Km)</label>
                <select name="default_radius" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                    <option value="2">2 Kilometer (Rekomendasi Area Kampus)</option>
                    <option value="5">5 Kilometer</option>
                    <option value="10">10 Kilometer</option>
                </select>
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">Email Layanan Pelanggan</label>
                <input type="email" name="support_email" value="support@koshub.id" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
            </div>
        </div>

        <div class="p-4 bg-blue-50/60 rounded-2xl border border-blue-100 text-xs text-blue-900 space-y-1">
            <div class="font-bold">Keamanan Data & Privasi:</div>
            <p class="text-[11px] leading-relaxed">
                Platform KosHub telah mengaktifkan enkripsi tingkat kolom AES-256 pada database untuk NIK, hashing SHA-256 untuk pencegahan duplikasi NIK, isolasi foto KTP pada direktori privat, dan pencatatan audit log otomatis untuk setiap pembukaan berkas.
            </p>
        </div>

        <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-xs transition">
            Simpan Pengaturan Platform
        </button>
    </form>

</div>
@endsection

