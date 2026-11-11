@extends('layouts.admin')

@section('title', 'Verifikasi Kost Baru - Admin KosHub')
@section('page_title', 'Verifikasi & Persetujuan Properti Kost')

@section('admin_content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <div>
            <h2 class="text-base font-extrabold text-slate-900">Antrean Tempat Kost Baru</h2>
            <p class="text-xs text-slate-500">Tinjau kelengkapan alamat, jenis kelamin, koordinat peta, dan setujui untuk tayang di publik.</p>
        </div>
        <div>
            <form action="{{ route('admin.verifikasi_kost') }}" method="GET" class="text-xs">
                <select name="status" onchange="this.form.submit()" class="px-3 py-2 bg-white border border-slate-200 rounded-xl font-semibold">
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Menunggu Persetujuan (Pending)</option>
                    <option value="disetujui" {{ $status === 'disetujui' ? 'selected' : '' }}>Sudah Disetujui (Tayang)</option>
                    <option value="ditolak" {{ $status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    <option value="semua" {{ $status === 'semua' ? 'selected' : '' }}>Semua Status</option>
                </select>
            </form>
        </div>
    </div>

    <div class="space-y-4">
        @forelse($kosts as $k)
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4">
                <div class="flex flex-col sm:flex-row justify-between sm:items-start gap-4">
                    <div class="flex items-start gap-4">
                        <img src="{{ $k->foto_utama }}" class="w-20 h-16 object-cover rounded-xl border border-slate-200 shrink-0">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-bold text-slate-900 text-sm">{{ $k->nama }}</h3>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $k->jenis === 'putra' ? 'bg-blue-100 text-blue-800' : ($k->jenis === 'putri' ? 'bg-pink-100 text-pink-800' : 'bg-purple-100 text-purple-800') }}">
                                    {{ $k->jenis }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $k->alamat }}</p>
                            <div class="text-[11px] text-slate-400 mt-1">
                                Pemilik: <strong class="text-slate-700">{{ $k->pemilik->name }}</strong> ({{ $k->pemilik->email }}) • Koordinat: {{ $k->latitude }}, {{ $k->longitude }}
                            </div>
                        </div>
                    </div>

                    <div>
                        @if($k->status_verifikasi === 'disetujui')
                            <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-bold text-xs">✓ Tayang (Disetujui)</span>
                        @elseif($k->status_verifikasi === 'ditolak')
                            <span class="px-3 py-1 rounded-full bg-rose-100 text-rose-800 font-bold text-xs">✕ Ditolak</span>
                        @else
                            <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 font-bold text-xs">⏳ Pending Review</span>
                        @endif
                    </div>
                </div>

                <div class="p-3 bg-slate-50 rounded-xl text-xs text-slate-600">
                    <span class="font-bold text-slate-700 block mb-1">Fasilitas & Deskripsi:</span>
                    <div>{{ $k->fasilitas }}</div>
                    <p class="text-slate-400 text-[11px] mt-1 line-clamp-2">{{ $k->deskripsi }}</p>
                </div>

                <!-- Form Aksi Keputusan Admin -->
                <form action="{{ route('admin.verifikasi_kost.action', $k->id) }}" method="POST" class="pt-3 border-t border-slate-100 flex flex-wrap items-center gap-3 text-xs">
                    @csrf
                    @method('PUT')
                    
                    <span class="font-bold text-slate-700">Keputusan:</span>
                    <select name="status_verifikasi" class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg font-bold">
                        <option value="disetujui" {{ $k->status_verifikasi === 'disetujui' ? 'selected' : '' }}>Setujui & Publikasikan</option>
                        <option value="ditolak" {{ $k->status_verifikasi === 'ditolak' ? 'selected' : '' }}>Tolak Properti</option>
                        <option value="pending" {{ $k->status_verifikasi === 'pending' ? 'selected' : '' }}>Tunda (Pending)</option>
                    </select>

                    <input type="text" name="catatan_verifikasi" value="{{ $k->catatan_verifikasi }}" placeholder="Catatan untuk pemilik kos..." class="flex-1 min-w-[200px] px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg">

                    <button type="submit" class="px-4 py-1.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition">
                        Simpan Verifikasi
                    </button>
                </form>
            </div>
        @empty
            <div class="text-center py-12 bg-white rounded-3xl border border-slate-200 text-slate-400 text-xs">
                Tidak ada data tempat kos dalam status ini.
            </div>
        @endforelse
    </div>

    <div>
        {{ $kosts->links() }}
    </div>

</div>
@endsection

