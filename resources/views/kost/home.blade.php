@extends('layouts.app')

@section('title', "Beranda - The Maliques' Kost Platform")

@section('content')
<!-- Hero Section & Pencarian -->
<section class="relative bg-gradient-to-b from-blue-900 via-blue-800 to-slate-900 text-white py-16 sm:py-24 px-4 sm:px-6 lg:px-8 overflow-hidden">
    <!-- Decorative background glow -->
    <div class="absolute inset-0 opacity-20 pointer-events-none">
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-blue-400 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-indigo-500 rounded-full blur-3xl"></div>
    </div>

    <div class="max-w-5xl mx-auto text-center relative z-10 space-y-6">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-500/20 border border-blue-400/30 text-blue-200 text-xs font-semibold uppercase tracking-wider backdrop-blur-sm">
            <span>✨</span> Platform Terpercaya Pencarian Multi-Kost
        </div>
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight max-w-4xl mx-auto">
            Temukan Kenyamanan Kost Idaman di <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-300 via-blue-200 to-indigo-200">The Maliques' Kost</span>
        </h1>
        <p class="text-sm sm:text-base text-blue-100/90 max-w-2xl mx-auto font-normal leading-relaxed">
            Jelajahi berbagai pilihan tempat kost di lokasi strategis. Bandingkan fasilitas gedung, pantau ketersediaan kamar secara real-time, dan ajukan penyewaan kamar secara langsung.
        </p>

        <!-- Search Box Terpadu -->
        <div class="bg-white p-3 sm:p-4 rounded-2xl shadow-2xl text-slate-800 max-w-4xl mx-auto mt-8 border border-slate-100">
            <form action="{{ route('kost.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                <!-- Kolom Kata Kunci / Lokasi -->
                <div class="sm:col-span-5 text-left px-3 py-1">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Cari Lokasi / Nama Kost</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cth: Pogung, Seturan, UGM..." class="w-full text-sm font-semibold text-slate-800 focus:outline-none placeholder-slate-400 mt-0.5">
                </div>

                <!-- Kolom Tipe Gender -->
                <div class="sm:col-span-3 text-left px-3 py-1 border-t sm:border-t-0 sm:border-l border-slate-200">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kategori Kos</label>
                    <select name="gender" class="w-full text-sm font-semibold text-slate-800 bg-transparent focus:outline-none mt-0.5">
                        <option value="Semua">Semua Kategori</option>
                        <option value="Campur">Campur</option>
                        <option value="Putra">Khusus Putra</option>
                        <option value="Putri">Khusus Putri</option>
                    </select>
                </div>

                <!-- Filter Budget -->
                <div class="sm:col-span-2 text-left px-3 py-1 border-t sm:border-t-0 sm:border-l border-slate-200">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Max Budget</label>
                    <select name="max_price" class="w-full text-sm font-semibold text-slate-800 bg-transparent focus:outline-none mt-0.5">
                        <option value="">Semua</option>
                        <option value="1200000">&le; 1.2 Juta</option>
                        <option value="1600000">&le; 1.6 Juta</option>
                        <option value="2000000">&le; 2.0 Juta</option>
                    </select>
                </div>

                <!-- Tombol Submit -->
                <div class="sm:col-span-2">
                    <button type="submit" class="w-full py-3.5 px-4 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-md shadow-blue-600/30 transition flex items-center justify-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <span>Cari Kost</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Quick Stats Badge -->
        <div class="pt-4 flex flex-wrap items-center justify-center gap-6 text-xs text-blue-200 font-medium">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                <span><strong>{{ $total_kosts }}</strong> Pilihan Tempat Kost</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                <span><strong>{{ $available_rooms_count }}</strong> Kamar Siap Huni</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-indigo-400"></span>
                <span>Verifikasi Transparan 100%</span>
            </div>
        </div>
    </div>
</section>

<!-- Section Alur Penggunaan Platform -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-blue-50/50 rounded-2xl p-6 sm:p-8 border border-blue-100">
        <div class="text-center max-w-xl mx-auto mb-8">
            <span class="text-xs font-bold text-blue-600 uppercase tracking-wider">Mudah & Transparan</span>
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 mt-1">Bagaimana Cara Menyewa di The Maliques' Kost?</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-6 text-center">
            <div class="space-y-2">
                <div class="w-10 h-10 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center mx-auto text-sm shadow-sm">1</div>
                <h3 class="font-bold text-sm text-slate-800">Pilih Tempat Kost</h3>
                <p class="text-xs text-slate-500">Jelajahi berbagai cabang tempat kost sesuai lokasi kampus atau kantor Anda.</p>
            </div>
            <div class="space-y-2">
                <div class="w-10 h-10 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center mx-auto text-sm shadow-sm">2</div>
                <h3 class="font-bold text-sm text-slate-800">Pilih Kamar Tersedia</h3>
                <p class="text-xs text-slate-500">Buka detail kost dan pilih tipe kamar yang berstatus kosong/tersedia.</p>
            </div>
            <div class="space-y-2">
                <div class="w-10 h-10 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center mx-auto text-sm shadow-sm">3</div>
                <h3 class="font-bold text-sm text-slate-800">Ajukan & Bayar</h3>
                <p class="text-xs text-slate-500">Isi formulir data diri singkat dan selesaikan simulasi pembayaran.</p>
            </div>
            <div class="space-y-2">
                <div class="w-10 h-10 rounded-full bg-emerald-600 text-white font-bold flex items-center justify-center mx-auto text-sm shadow-sm">4</div>
                <h3 class="font-bold text-sm text-slate-800">Pantau & Check-in</h3>
                <p class="text-xs text-slate-500">Pantau status verifikasi oleh admin hingga tiket check-in siap digunakan.</p>
            </div>
        </div>
    </div>
</section>

<!-- Section Daftar Tempat Kost Unggulan -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
        <div>
            <span class="text-xs font-bold text-blue-600 uppercase tracking-wider">Pilihan Terbaik</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Daftar Tempat Kost The Maliques'</h2>
            <p class="text-slate-500 text-xs sm:text-sm mt-1">Setiap tempat kost memiliki fasilitas lingkungan, alamat, dan unit kamar masing-masing.</p>
        </div>
        <a href="{{ route('kost.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-600 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 px-4 py-2.5 rounded-xl transition">
            Lihat Semua Kost ({{ $total_kosts }}) &rarr;
        </a>
    </div>

    <!-- Grid Kartu Tempat Kos (Komponen Multi-Kost) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($featured_kosts as $kost)
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col group">
                <!-- Thumbnail & Badges -->
                <div class="relative h-56 bg-slate-100 overflow-hidden">
                    <img src="{{ $kost->thumbnail }}" alt="{{ $kost->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent"></div>
                    
                    <!-- Badge Kategori Gender -->
                    <div class="absolute top-3 left-3">
                        @if($kost->gender_type === 'Putra')
                            <span class="px-3 py-1 bg-blue-600/90 backdrop-blur-md text-white text-[11px] font-bold rounded-lg shadow-sm">Khusus Putra</span>
                        @elseif($kost->gender_type === 'Putri')
                            <span class="px-3 py-1 bg-pink-600/90 backdrop-blur-md text-white text-[11px] font-bold rounded-lg shadow-sm">Khusus Putri</span>
                        @else
                            <span class="px-3 py-1 bg-purple-600/90 backdrop-blur-md text-white text-[11px] font-bold rounded-lg shadow-sm">Kos Campur</span>
                        @endif
                    </div>

                    <!-- Badge Ketersediaan Kamar -->
                    <div class="absolute top-3 right-3">
                        @php $avail = $kost->availableRooms->count(); @endphp
                        @if($avail > 0)
                            <span class="px-3 py-1 bg-emerald-500 text-white text-[11px] font-bold rounded-lg shadow-sm flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                Sisa {{ $avail }} Kamar
                            </span>
                        @else
                            <span class="px-3 py-1 bg-rose-500 text-white text-[11px] font-bold rounded-lg shadow-sm">Kamar Penuh</span>
                        @endif
                    </div>

                    <div class="absolute bottom-3 left-3 right-3 text-white">
                        <span class="text-xs text-blue-200 font-medium">{{ $kost->city }}</span>
                    </div>
                </div>

                <!-- Konten Kartu -->
                <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-lg hover:text-blue-600 transition leading-snug">
                            <a href="{{ route('kost.show', $kost->slug) }}">{{ $kost->name }}</a>
                        </h3>
                        <p class="text-xs text-slate-500 flex items-center gap-1 mt-1.5">
                            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="truncate">{{ $kost->address }}</span>
                        </p>

                        <!-- Fasilitas Bersama -->
                        <div class="mt-4 pt-4 border-t border-slate-100">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1.5">Fasilitas Tempat Kost:</span>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach(array_slice(explode(',', $kost->facilities), 0, 3) as $fac)
                                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[11px] font-medium">{{ trim($fac) }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Footer Kartu: Harga & Tombol -->
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider block">Mulai dari</span>
                            <div class="text-base font-extrabold text-blue-600">
                                Rp {{ number_format($kost->starting_price, 0, ',', '.') }}
                                <span class="text-[10px] font-normal text-slate-400">/bln</span>
                            </div>
                        </div>
                        <a href="{{ route('kost.show', $kost->slug) }}" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm shadow-blue-600/20 transition">
                            Lihat Detail &rarr;
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-16 bg-white rounded-2xl border border-slate-200">
                <p class="text-slate-500 text-sm">Tidak ada data tempat kost yang sesuai dengan filter pencarian.</p>
                <a href="{{ route('kost.index') }}" class="mt-3 inline-block text-xs font-bold text-blue-600 underline">Reset Pencarian</a>
            </div>
        @endforelse
    </div>
</section>
@endsection

