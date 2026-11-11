@extends('layouts.app')

@section('title', $kost->name . " - The Maliques' Kost Platform")

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-slate-500 font-medium">
        <a href="{{ route('home') }}" class="hover:text-blue-600">Beranda</a>
        <span>/</span>
        <a href="{{ route('kost.index') }}" class="hover:text-blue-600">Daftar Tempat Kost</a>
        <span>/</span>
        <span class="text-slate-800 font-bold truncate">{{ $kost->name }}</span>
    </nav>

    <!-- Header Profil Tempat Kos -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs">
        <div class="flex flex-col lg:flex-row justify-between lg:items-center gap-4 border-b border-slate-100 pb-6">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    @if($kost->gender_type === 'Putra')
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-bold rounded-lg">Khusus Putra</span>
                    @elseif($kost->gender_type === 'Putri')
                        <span class="px-3 py-1 bg-pink-100 text-pink-800 text-xs font-bold rounded-lg">Khusus Putri</span>
                    @else
                        <span class="px-3 py-1 bg-purple-100 text-purple-800 text-xs font-bold rounded-lg">Kos Campur</span>
                    @endif
                    <span class="px-3 py-1 bg-emerald-100 text-emerald-800 text-xs font-bold rounded-lg">
                        {{ $available_rooms->count() }} Kamar Tersedia
                    </span>
                    <span class="text-xs text-slate-400">• Wilayah {{ $kost->city }}</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $kost->name }}</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>{{ $kost->address }}</span>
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

        <!-- Galeri Foto Tempat Kos -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
            <div class="md:col-span-2 h-72 sm:h-96 rounded-2xl overflow-hidden shadow-xs">
                <img src="{{ $kost->thumbnail }}" alt="{{ $kost->name }}" class="w-full h-full object-cover">
            </div>
            <div class="grid grid-cols-2 md:grid-cols-1 gap-4 h-72 sm:h-96">
                @if($kost->images && count($kost->images) > 1)
                    @foreach(array_slice($kost->images, 1, 2) as $img)
                        <div class="rounded-2xl overflow-hidden h-full shadow-xs">
                            <img src="{{ $img }}" alt="Suasana Kost" class="w-full h-full object-cover">
                        </div>
                    @endforeach
                @else
                    <div class="rounded-2xl overflow-hidden h-full shadow-xs bg-slate-100 flex items-center justify-center text-xs text-slate-400">
                        Area Dapur & Parkir
                    </div>
                @endif
            </div>
        </div>

        <!-- Rincian Deskripsi, Fasilitas Bersama & Aturan Kos -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mt-8 pt-8 border-t border-slate-100">
            <div class="lg:col-span-2 space-y-6">
                <div>
                    <h2 class="text-base font-bold text-slate-900 mb-2">Tentang Tempat Kost Ini</h2>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $kost->description }}</p>
                </div>

                <div>
                    <h2 class="text-base font-bold text-slate-900 mb-3">Fasilitas Bersama di Tempat Kost</h2>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                        @foreach(explode(',', $kost->facilities) as $facility)
                            <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/60 flex items-center gap-2 text-xs font-medium text-slate-700">
                                <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                                <span>{{ trim($facility) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h2 class="text-base font-bold text-slate-900 mb-2">Aturan & Tata Tertib Tempat Kost</h2>
                    <div class="p-4 bg-amber-50/60 border border-amber-200/60 rounded-2xl text-xs sm:text-sm text-amber-900 leading-relaxed whitespace-pre-line">
                        {{ $kost->rules }}
                    </div>
                </div>
            </div>

            <!-- Sidebar Informasi Pengelola -->
            <div class="space-y-4">
                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-200 space-y-4">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Kontak Pengelola</h3>
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center text-base">
                            {{ substr($kost->manager_name ?? 'M', 0, 1) }}
                        </div>
                        <div>
                            <div class="font-bold text-slate-900 text-sm">{{ $kost->manager_name ?? 'Pengelola The Maliques' }}</div>
                            <div class="text-xs text-slate-500">Penanggung Jawab Lokasi</div>
                        </div>
                    </div>
                    <div class="text-xs text-slate-600 space-y-1 pt-2 border-t border-slate-200">
                        <div>No. WhatsApp: <strong>{{ $kost->manager_phone ?? '0812-3456-7890' }}</strong></div>
                        <div class="text-slate-400">Jam Operasional Layanan: 08.00 - 20.00 WIB</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- BAGIAN DAFTAR KAMAR DI TEMPAT KOST INI -->
    <div id="pilihan-kamar" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
        <div>
            <span class="text-xs font-bold text-blue-600 uppercase tracking-wider">Unit Kamar</span>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1">Daftar Kamar di {{ $kost->name }}</h2>
            <p class="text-slate-500 text-xs sm:text-sm mt-1">
                Pilih kamar yang berstatus <strong>Tersedia</strong> untuk melanjutkan pengajuan penyewaan. Kamar yang berstatus <strong>Terisi</strong> tidak dapat dipilih.
            </p>
        </div>

        <!-- Daftar Kamar -->
        <div class="space-y-4">
            @forelse($kost->rooms as $room)
                <div class="p-4 sm:p-6 rounded-2xl border {{ $room->status === 'tersedia' ? 'border-slate-200 bg-white hover:border-blue-400 hover:shadow-md' : 'border-slate-100 bg-slate-50/70 opacity-75' }} transition flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                    <!-- Foto & Spek Kamar -->
                    <div class="flex items-start gap-4 flex-1">
                        <div class="w-24 h-20 sm:w-32 sm:h-24 bg-slate-200 rounded-xl overflow-hidden shrink-0 relative">
                            <img src="{{ $room->image ?? $kost->thumbnail }}" alt="{{ $room->room_number }}" class="w-full h-full object-cover">
                            @if($room->status !== 'tersedia')
                                <div class="absolute inset-0 bg-slate-900/60 flex items-center justify-center text-white text-[10px] font-bold uppercase">Terisi</div>
                            @endif
                        </div>
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <h3 class="font-extrabold text-slate-900 text-base sm:text-lg">{{ $room->room_number }}</h3>
                                <span class="text-xs font-semibold text-slate-500">({{ $room->type_name }})</span>
                                @if($room->status === 'tersedia')
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">Tersedia</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 text-[10px] font-bold">Sudah Terisi</span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-500">Ukuran Kamar: <strong>{{ $room->size }}</strong></p>
                            <p class="text-xs text-slate-600 line-clamp-1">Fasilitas Kamar: {{ $room->facilities }}</p>
                        </div>
                    </div>

                    <!-- Harga & Tombol Pengajuan -->
                    <div class="flex items-center justify-between md:justify-end gap-6 w-full md:w-auto pt-4 md:pt-0 border-t md:border-t-0 border-slate-100">
                        <div class="text-left md:text-right">
                            <span class="text-[10px] text-slate-400 font-medium block">Biaya Sewa</span>
                            <div class="text-lg sm:text-xl font-black text-blue-600">
                                Rp {{ number_format($room->price_per_month, 0, ',', '.') }}
                                <span class="text-[10px] font-normal text-slate-400">/bln</span>
                            </div>
                        </div>

                        <div>
                            @if($room->status === 'tersedia')
                                <a href="{{ route('booking.create', ['kost_id' => $kost->id, 'room_id' => $room->id]) }}" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-sm shadow-blue-600/20 transition inline-flex items-center gap-1.5">
                                    <span>Pilih Kamar Ini</span>
                                    <span>&rarr;</span>
                                </a>
                            @else
                                <button disabled class="px-5 py-2.5 bg-slate-200 text-slate-400 rounded-xl text-xs font-bold cursor-not-allowed">
                                    Kamar Terisi
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-slate-400 text-xs">
                    Belum ada data kamar di tempat kost ini.
                </div>
            @endforelse
        </div>
    </div>

</section>
@endsection

