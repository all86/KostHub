@extends('layouts.app')

@section('title', "Daftar Tempat Kost - The Maliques' Kost Platform")

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <span class="text-xs font-bold text-blue-600 uppercase tracking-wider">Direktori Lengkap</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Pilihan Tempat Kost The Maliques'</h1>
        <p class="text-slate-500 text-sm mt-1">Pilih salah satu tempat kost untuk melihat profil, aturan, dan daftar kamar yang tersedia di dalamnya.</p>
    </div>

    <!-- Filter & Pencarian Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs mb-8">
        <form action="{{ route('kost.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <div class="sm:col-span-4">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama kost atau alamat..." class="w-full text-xs font-medium px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="sm:col-span-3">
                <select name="gender" class="w-full text-xs font-medium px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none">
                    <option value="Semua">Semua Kategori (Putra/Putri/Campur)</option>
                    <option value="Campur" {{ request('gender') == 'Campur' ? 'selected' : '' }}>Campur</option>
                    <option value="Putra" {{ request('gender') == 'Putra' ? 'selected' : '' }}>Khusus Putra</option>
                    <option value="Putri" {{ request('gender') == 'Putri' ? 'selected' : '' }}>Khusus Putri</option>
                </select>
            </div>
            <div class="sm:col-span-3">
                <select name="sort" class="w-full text-xs font-medium px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none">
                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Urutkan: Terbaru</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga: Terendah ke Tertinggi</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga: Tertinggi ke Terendah</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <button type="submit" class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition">
                    Terapkan Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Grid List Kost -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($kosts as $kost)
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-xl transition flex flex-col group">
                <div class="relative h-52 bg-slate-100 overflow-hidden">
                    <img src="{{ $kost->thumbnail }}" alt="{{ $kost->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent"></div>
                    
                    <div class="absolute top-3 left-3">
                        @if($kost->gender_type === 'Putra')
                            <span class="px-2.5 py-1 bg-blue-600 text-white text-[10px] font-bold rounded-lg shadow-sm">Khusus Putra</span>
                        @elseif($kost->gender_type === 'Putri')
                            <span class="px-2.5 py-1 bg-pink-600 text-white text-[10px] font-bold rounded-lg shadow-sm">Khusus Putri</span>
                        @else
                            <span class="px-2.5 py-1 bg-purple-600 text-white text-[10px] font-bold rounded-lg shadow-sm">Kos Campur</span>
                        @endif
                    </div>

                    <div class="absolute top-3 right-3">
                        @php $avail = $kost->availableRooms->count(); @endphp
                        @if($avail > 0)
                            <span class="px-2.5 py-1 bg-emerald-500 text-white text-[10px] font-bold rounded-lg shadow-sm">Sisa {{ $avail }} Kamar</span>
                        @else
                            <span class="px-2.5 py-1 bg-rose-500 text-white text-[10px] font-bold rounded-lg shadow-sm">Penuh</span>
                        @endif
                    </div>
                </div>

                <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-lg hover:text-blue-600 transition">
                            <a href="{{ route('kost.show', $kost->slug) }}">{{ $kost->name }}</a>
                        </h3>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $kost->address }}</p>

                        <div class="mt-4 pt-3 border-t border-slate-100">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Fasilitas Kost:</span>
                            <div class="flex flex-wrap gap-1">
                                @foreach(array_slice(explode(',', $kost->facilities), 0, 3) as $fac)
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px]">{{ trim($fac) }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] text-slate-400 block">Mulai</span>
                            <div class="text-sm font-extrabold text-blue-600">
                                Rp {{ number_format($kost->starting_price, 0, ',', '.') }}<span class="text-[10px] text-slate-400 font-normal">/bln</span>
                            </div>
                        </div>
                        <a href="{{ route('kost.show', $kost->slug) }}" class="px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition">
                            Lihat Detail & Kamar &rarr;
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-16 bg-white rounded-2xl border border-slate-200">
                <p class="text-slate-500 text-sm">Belum ada tempat kost yang terdaftar.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $kosts->links() }}
    </div>
</section>
@endsection

