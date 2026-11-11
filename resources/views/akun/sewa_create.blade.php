@extends('layouts.app')

@section('title', 'Formulir Pengajuan Sewa Kamar - KosHub')

@section('content')
<section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <div class="space-y-1">
        <nav class="text-xs text-slate-400 font-medium mb-2">
            <a href="{{ route('home') }}" class="hover:text-blue-600">Beranda</a> / 
            <a href="{{ route('kost.detail', $kamar->kost->slug) }}" class="hover:text-blue-600">{{ $kamar->kost->nama }}</a> / Pengajuan Sewa
        </nav>
        <h1 class="text-2xl font-extrabold text-slate-900">Formulir Pengajuan Sewa Kamar</h1>
        <p class="text-xs text-slate-500">KTP Anda telah terverifikasi. Silakan tentukan tanggal mulai sewa dan durasi.</p>
    </div>

    <!-- Informasi Kamar Yang Dipilih -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <span class="text-xs text-blue-600 font-bold uppercase">{{ $kamar->kost->nama }}</span>
            <h2 class="text-lg font-black text-slate-900">Kamar {{ $kamar->nomor_kamar }} ({{ $kamar->tipe }})</h2>
            <p class="text-xs text-slate-500">{{ $kamar->kost->alamat }}</p>
            <div class="text-xs text-slate-600 mt-2">Ukuran: <strong>{{ $kamar->ukuran }}</strong> • Fasilitas: {{ $kamar->fasilitas }}</div>
        </div>
        <div class="text-left sm:text-right">
            <span class="text-xs text-slate-400 block font-semibold">Harga Sewa</span>
            <span class="text-2xl font-black text-blue-600">Rp {{ number_format($kamar->harga_bulanan, 0, ',', '.') }}</span>
            <span class="text-xs text-slate-400 font-normal">/bulan</span>
        </div>
    </div>

    <!-- Form Pengajuan Sewa -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
        <form action="{{ route('sewa.store') }}" method="POST" class="space-y-6 text-xs" x-data="{
            priceMonth: {{ $kamar->harga_bulanan }},
            duration: 1,
            get total() { return this.priceMonth * this.duration; }
        }">
            @csrf
            <input type="hidden" name="kamar_id" value="{{ $kamar->id }}">

            <!-- Data Penyewa Terverifikasi -->
            <div class="space-y-3">
                <h3 class="font-bold text-slate-900 text-sm border-b border-slate-100 pb-2">Identitas Penyewa Terverifikasi</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-3 bg-slate-50 rounded-xl">
                        <span class="text-[10px] text-slate-400 block">Nama Lengkap Sesuai KTP</span>
                        <strong class="text-slate-800 text-xs">{{ $penyewa->nama_lengkap }}</strong>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl">
                        <span class="text-[10px] text-slate-400 block">NIK Tersamarkan</span>
                        <strong class="font-mono text-slate-800 text-xs">{{ $penyewa->masked_nik }}</strong>
                    </div>
                </div>
            </div>

            <!-- Detail Sewa & Anti Double Booking Protection -->
            <div class="space-y-4">
                <h3 class="font-bold text-slate-900 text-sm border-b border-slate-100 pb-2">Jadwal & Durasi Sewa</h3>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Tanggal Mulai Sewa (Check-in)</label>
                        <input type="date" name="tanggal_mulai" min="{{ date('Y-m-d') }}" value="{{ old('tanggal_mulai', date('Y-m-d', strtotime('+2 days'))) }}" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Durasi Sewa</label>
                        <select name="durasi_bulan" x-model="duration" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800 focus:outline-none">
                            <option value="1">1 Bulan</option>
                            <option value="3">3 Bulan (1 Triwulan)</option>
                            <option value="6">6 Bulan (1 Semester)</option>
                            <option value="12">12 Bulan (1 Tahun Penuh)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Estimasi Total -->
            <div class="p-4 bg-blue-50/60 rounded-2xl border border-blue-100 flex items-center justify-between">
                <div>
                    <span class="text-[10px] text-slate-400 block uppercase font-bold">Total Biaya Sewa</span>
                    <span class="text-xs text-slate-500">Rp {{ number_format($kamar->harga_bulanan, 0, ',', '.') }} &times; <span x-text="duration"></span> Bulan</span>
                </div>
                <div class="text-2xl font-black text-blue-600">
                    Rp <span x-text="new Intl.NumberFormat('id-ID').format(total)"></span>
                </div>
            </div>

            <button type="submit" class="w-full py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl text-xs shadow-md shadow-blue-600/20 transition">
                Kirim Pengajuan Sewa ke Pemilik Kost &rarr;
            </button>
        </form>
    </div>

</section>
@endsection

