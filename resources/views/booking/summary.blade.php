@extends('layouts.app')

@section('title', "Ringkasan Pengajuan Sewa - " . $booking->booking_code)

@section('content')
<section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="mb-6 text-center space-y-1">
        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-bold uppercase tracking-wider">Tahap 2: Ringkasan</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">Ringkasan Pengajuan Sewa</h1>
        <p class="text-slate-500 text-xs sm:text-sm">Silakan periksa rincian data pemesanan kamar sebelum melanjutkan ke simulasi pembayaran.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs space-y-6">
        
        <!-- Header Info Tiket -->
        <div class="bg-gradient-to-r from-blue-900 to-indigo-900 text-white p-6 sm:p-8 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
            <div>
                <span class="text-xs text-blue-200 block font-medium">Nomor Kode Booking</span>
                <span class="text-2xl font-black tracking-wider text-white font-mono">{{ $booking->booking_code }}</span>
            </div>
            <div class="text-left sm:text-right">
                <span class="text-xs text-blue-200 block font-medium">Status Pengajuan</span>
                <span class="inline-block px-3 py-1 rounded-full bg-amber-400 text-slate-900 text-xs font-extrabold mt-1">
                    {{ strtoupper(str_replace('_', ' ', $booking->status)) }}
                </span>
            </div>
        </div>

        <div class="p-6 sm:p-8 space-y-8">
            <!-- Informasi Tempat Kost & Kamar Terpilih -->
            <div class="space-y-3">
                <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Tempat Kost & Kamar Yang Dipilih</h2>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row justify-between gap-4">
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-base">{{ $booking->kost->name }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $booking->kost->address }}</p>
                        <div class="mt-2 text-xs text-slate-700">
                            Unit Kamar: <strong class="text-blue-600">{{ $booking->room->room_number }}</strong> ({{ $booking->room->type_name }} • {{ $booking->room->size }})
                        </div>
                    </div>
                    <div class="text-left sm:text-right shrink-0">
                        <span class="text-xs text-slate-400 block">Kategori</span>
                        <span class="font-bold text-slate-800 text-xs">Kos {{ $booking->kost->gender_type }}</span>
                    </div>
                </div>
            </div>

            <!-- Informasi Data Diri Penyewa -->
            <div class="space-y-3">
                <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Data Diri Penyewa</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="p-3 bg-slate-50 rounded-xl">
                        <span class="text-slate-400 block">Nama Lengkap</span>
                        <span class="font-bold text-slate-800 text-sm">{{ $booking->tenant_name }}</span>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl">
                        <span class="text-slate-400 block">Nomor WhatsApp</span>
                        <span class="font-bold text-slate-800 text-sm">{{ $booking->tenant_phone }}</span>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl">
                        <span class="text-slate-400 block">Alamat Email</span>
                        <span class="font-bold text-slate-800">{{ $booking->tenant_email }}</span>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl">
                        <span class="text-slate-400 block">Rencana Tanggal Masuk (Check-in)</span>
                        <span class="font-bold text-slate-800">{{ $booking->check_in_date->format('d F Y') }}</span>
                    </div>
                </div>
            </div>

            <!-- Rincian Biaya -->
            <div class="space-y-3">
                <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Rincian Perhitungan Biaya</h2>
                <div class="p-4 rounded-2xl bg-blue-50/50 border border-blue-100 space-y-2 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Biaya Sewa Kamar (Rp {{ number_format($booking->price_per_month, 0, ',', '.') }} &times; {{ $booking->duration_months }} Bulan)</span>
                        <span class="font-bold text-slate-800">Rp {{ number_format($booking->price_per_month * $booking->duration_months, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Deposit Jaminan Kunci & Fasilitas (Dapat Kembali Saat Checkout)</span>
                        <span class="font-bold text-slate-800">Rp {{ number_format($booking->deposit_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="pt-3 border-t border-blue-200 flex justify-between items-center text-sm">
                        <span class="font-bold text-slate-900">Total Tagihan Awal</span>
                        <span class="text-xl font-black text-blue-600">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Aksi Selanjutnya -->
            <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('booking.status', $booking->booking_code) }}" class="flex-1 py-3 px-4 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold text-center shadow-md shadow-blue-600/20 transition">
                    Lanjut ke Informasi Pembayaran & Status &rarr;
                </a>
                <a href="{{ route('home') }}" class="py-3 px-4 border border-slate-200 text-slate-600 hover:bg-slate-100 rounded-xl text-xs font-semibold text-center transition">
                    Kembali ke Beranda
                </a>
            </div>
        </div>

    </div>

</section>
@endsection

