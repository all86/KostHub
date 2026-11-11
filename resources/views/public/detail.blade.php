@extends('layouts.app')

@section('title', $kost->nama . ' - Detail & Pilihan Kamar KosHub')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-slate-500 font-medium">
        <a href="{{ route('home') }}" class="hover:text-blue-600">Beranda</a>
        <span>/</span>
        <span class="text-slate-800 font-bold truncate">{{ $kost->nama }}</span>
    </nav>

    <!-- Header Profil Tempat Kos -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
        <div class="flex flex-col lg:flex-row justify-between lg:items-center gap-4 border-b border-slate-100 pb-6">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-bold rounded-lg uppercase">
                        Kos {{ ucfirst($kost->jenis) }}
                    </span>
                    <span class="px-3 py-1 bg-emerald-100 text-emerald-800 text-xs font-bold rounded-lg">
                        ● {{ $kamarTersedia->count() }} Kamar Tersedia
                    </span>
                    <span class="text-xs text-slate-400">Koordinat: {{ $kost->latitude }}, {{ $kost->longitude }}</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $kost->nama }}</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 flex items-center gap-1.5">
                    <span>📍</span>
                    <span>{{ $kost->alamat }}</span>
                </p>
            </div>
            
            <div class="text-left lg:text-right">
                <span class="text-xs font-semibold text-slate-400 block">Harga Sewa Kamar Mulai</span>
                <span class="text-2xl sm:text-3xl font-extrabold text-blue-600">
                    Rp {{ number_format($kost->starting_price, 0, ',', '.') }}
                </span>
                <span class="text-xs text-slate-400">/bulan</span>
            </div>
        </div>

        <!-- Galeri Foto -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="md:col-span-2 h-72 sm:h-96 rounded-2xl overflow-hidden shadow-xs">
                <img src="{{ $kost->foto_utama ?? 'https://images.unsplash.com/photo-1555854877-bab0e564b8d5?auto=format&fit=crop&w=800&q=80' }}" class="w-full h-full object-cover">
            </div>
            <div class="grid grid-cols-2 md:grid-cols-1 gap-4 h-72 sm:h-96">
                @if($kost->foto && count($kost->foto) > 1)
                    @foreach(array_slice($kost->foto, 1, 2) as $img)
                        <div class="rounded-2xl overflow-hidden h-full shadow-xs">
                            <img src="{{ $img }}" class="w-full h-full object-cover">
                        </div>
                    @endforeach
                @else
                    <div class="rounded-2xl overflow-hidden h-full shadow-xs bg-slate-100 flex items-center justify-center text-xs text-slate-400">
                        Area Dapur & Fasilitas Bersama
                    </div>
                @endif
            </div>
        </div>

        <!-- Deskripsi, Fasilitas & Peta Mini Lokasi Leaflet -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 pt-6 border-t border-slate-100">
            <div class="lg:col-span-2 space-y-6">
                <div>
                    <h2 class="text-base font-bold text-slate-900 mb-2">Deskripsi Tempat Kos</h2>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $kost->deskripsi }}</p>
                </div>

                <div>
                    <h2 class="text-base font-bold text-slate-900 mb-3">Fasilitas Bersama di Kost</h2>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs">
                        @foreach(explode(',', $kost->fasilitas) as $fac)
                            <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center gap-2 font-medium text-slate-700">
                                <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                                <span>{{ trim($fac) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Peta Lokasi Spesifik Kost ini -->
                <div>
                    <h2 class="text-base font-bold text-slate-900 mb-2">Lokasi di Peta</h2>
                    <div id="detailMap" class="w-full h-56 rounded-2xl overflow-hidden border border-slate-200"></div>
                </div>
            </div>

            <!-- Sidebar Informasi Pemilik Kost & Syarat KTP -->
            <div class="space-y-4">
                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-200 space-y-4">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pemilik / Pengelola Kost</h3>
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center text-lg">
                            {{ substr($kost->pemilik->name ?? 'P', 0, 1) }}
                        </div>
                        <div>
                            <div class="font-bold text-slate-900 text-sm">{{ $kost->pemilik->name ?? 'Pemilik Kost' }}</div>
                            <div class="text-xs text-slate-500">Terdaftar Resmi di KosHub</div>
                        </div>
                    </div>
                    <div class="text-xs text-slate-600 space-y-1 pt-2 border-t border-slate-200">
                        <div>No. Kontak: <strong>{{ $kost->pemilik->no_hp ?? '08xxxxxxxxxx' }}</strong></div>
                        <div class="text-slate-400">Verifikasi Properti: <span class="text-emerald-600 font-bold">Terverifikasi Admin</span></div>
                    </div>
                </div>

                <!-- Info Aturan Syarat KTP Sebelum Booking -->
                <div class="p-5 rounded-2xl {{ $isKtpVerified ? 'bg-emerald-50 border border-emerald-200 text-emerald-900' : 'bg-amber-50 border border-amber-200 text-amber-900' }} text-xs space-y-2">
                    <div class="font-bold flex items-center gap-2">
                        <span>🛡️</span>
                        <span>Kebijakan Keamanan KosHub:</span>
                    </div>
                    @if($isKtpVerified)
                        <p class="text-emerald-800 leading-relaxed">
                            KTP Anda telah <strong>Terverifikasi</strong>. Anda dapat langsung memilih kamar dan mengajukan sewa di bawah ini!
                        </p>
                    @else
                        <p class="text-amber-800 leading-relaxed">
                            Pengajuan sewa hanya dapat dikirim jika identitas KTP Anda sudah berstatus <strong>Terverifikasi</strong> demi kenyamanan pemilik dan penyewa.
                        </p>
                        <a href="{{ route('akun.verifikasi_ktp') }}" class="inline-block mt-1 font-bold text-blue-600 underline">
                            Unggah / Cek Status KTP Saya &rarr;
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- DAFTAR KAMAR DI KOST INI -->
    <div id="pilihan-kamar" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
        <div>
            <span class="text-xs font-bold text-blue-600 uppercase tracking-wider">Pilihan Unit</span>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1">Daftar Kamar di {{ $kost->nama }}</h2>
            <p class="text-slate-500 text-xs sm:text-sm mt-1">
                Kamar yang berstatus <strong>Tersedia</strong> dapat diajukan penyewaannya secara langsung.
            </p>
        </div>

        <div class="space-y-4">
            @forelse($kost->kamar as $k)
                <div class="p-4 sm:p-6 rounded-2xl border {{ $k->status === 'tersedia' ? 'border-slate-200 bg-white hover:border-blue-400 hover:shadow-md' : 'border-slate-100 bg-slate-50/70 opacity-75' }} transition flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                    <!-- Foto & Spek Kamar -->
                    <div class="flex items-start gap-4 flex-1">
                        <div class="w-24 h-20 sm:w-32 sm:h-24 bg-slate-200 rounded-xl overflow-hidden shrink-0 relative">
                            <img src="{{ $k->foto ?? $kost->foto_utama }}" class="w-full h-full object-cover">
                            @if($k->status !== 'tersedia')
                                <div class="absolute inset-0 bg-slate-900/60 flex items-center justify-center text-white text-[10px] font-bold uppercase">
                                    {{ $k->status }}
                                </div>
                            @endif
                        </div>
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <h3 class="font-extrabold text-slate-900 text-base sm:text-lg">Kamar {{ $k->nomor_kamar }}</h3>
                                <span class="text-xs font-semibold text-slate-500">({{ $k->tipe }} • {{ $k->ukuran }})</span>
                                @if($k->status === 'tersedia')
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">Tersedia</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 text-[10px] font-bold">Terisi</span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-600 line-clamp-1">Fasilitas: {{ $k->fasilitas }}</p>
                        </div>
                    </div>

                    <!-- Harga & Tombol Ajukan Sewa -->
                    <div class="flex items-center justify-between md:justify-end gap-6 w-full md:w-auto pt-4 md:pt-0 border-t md:border-t-0 border-slate-100">
                        <div class="text-left md:text-right">
                            <span class="text-[10px] text-slate-400 block font-semibold">Harga Sewa</span>
                            <div class="text-lg sm:text-xl font-black text-blue-600">
                                Rp {{ number_format($k->harga_bulanan, 0, ',', '.') }}
                                <span class="text-[10px] font-normal text-slate-400">/bln</span>
                            </div>
                        </div>

                        <div>
                            @if($k->status === 'tersedia')
                                @if(Auth::check() && $isKtpVerified)
                                    <a href="{{ route('sewa.create', ['kamar_id' => $k->id]) }}" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-sm shadow-blue-600/20 transition inline-flex items-center gap-1.5">
                                        <span>Ajukan Sewa</span>
                                        <span>&rarr;</span>
                                    </a>
                                @elseif(Auth::check() && !$isKtpVerified)
                                    <a href="{{ route('akun.verifikasi_ktp') }}" class="px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl text-xs font-bold shadow-sm transition inline-flex items-center gap-1.5">
                                        <span>Verifikasi KTP Dulu</span>
                                        <span>&rarr;</span>
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold shadow-sm transition inline-flex items-center gap-1.5">
                                        <span>Masuk untuk Sewa</span>
                                        <span>&rarr;</span>
                                    </a>
                                @endif
                            @else
                                <button disabled class="px-5 py-2.5 bg-slate-200 text-slate-400 rounded-xl text-xs font-bold cursor-not-allowed">
                                    Kamar Tidak Tersedia
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-slate-400 text-xs">
                    Belum ada data unit kamar di kost ini.
                </div>
            @endforelse
        </div>
    </div>

</section>

<!-- Leaflet Mini Map Script -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const lat = {{ $kost->latitude }};
    const lng = {{ $kost->longitude }};
    const map = L.map('detailMap').setView([lat, lng], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    L.marker([lat, lng]).addTo(map)
        .bindPopup('<strong>{{ $kost->nama }}</strong><br>{{ $kost->alamat }}')
        .openPopup();
});
</script>
@endsection

