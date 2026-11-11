@extends('layouts.app')

@section('title', "Status Pengajuan & Pembayaran - The Maliques' Kost")

@section('content')
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <!-- Form Pencarian Kode Booking Jika Belum Ada Parameter -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs">
        <form action="{{ route('booking.status') }}" method="GET" class="flex flex-col sm:flex-row gap-3 items-end">
            <div class="flex-1 w-full">
                <label class="block text-xs font-bold text-slate-700 mb-1">Cek Status Pengajuan Sewa</label>
                <input type="text" name="code" value="{{ $booking_code ?? request('code') }}" placeholder="Masukkan Kode Booking (Contoh: TMK-202611-001)" class="w-full text-xs font-semibold px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 uppercase">
            </div>
            <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition">
                Cari Pengajuan
            </button>
        </form>
    </div>

    @if($booking)
        <!-- Kartu Detail Status Pengajuan -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
            <!-- Header Status Bar -->
            <div class="p-6 sm:p-8 border-b border-slate-100 flex flex-col sm:flex-row justify-between sm:items-center gap-4 bg-slate-50/50">
                <div>
                    <span class="text-xs text-slate-400 font-medium">Nomor Booking</span>
                    <h2 class="text-2xl font-black text-slate-900 font-mono">{{ $booking->booking_code }}</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Dibuat pada {{ $booking->created_at->format('d F Y, H:i') }} WIB</p>
                </div>
                <div class="flex items-center gap-2">
                    <!-- Status Pengajuan Badge -->
                    @if($booking->status === 'menunggu_verifikasi')
                        <span class="px-3.5 py-1.5 rounded-full bg-amber-100 text-amber-800 text-xs font-bold flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                            Menunggu Verifikasi Admin
                        </span>
                    @elseif($booking->status === 'disetujui')
                        <span class="px-3.5 py-1.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            Pengajuan Disetujui!
                        </span>
                    @elseif($booking->status === 'ditolak')
                        <span class="px-3.5 py-1.5 rounded-full bg-rose-100 text-rose-800 text-xs font-bold">
                            Pengajuan Ditolak
                        </span>
                    @else
                        <span class="px-3.5 py-1.5 rounded-full bg-blue-100 text-blue-800 text-xs font-bold">
                            {{ ucfirst($booking->status) }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="p-6 sm:p-8 space-y-8">
                <!-- Rincian Properti Kos & Kamar -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-xs">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                        <span class="text-slate-400 font-bold uppercase tracking-wider block">Tempat Kost</span>
                        <div class="font-extrabold text-slate-900 text-sm">{{ $booking->kost->name }}</div>
                        <div class="text-slate-500">{{ $booking->kost->address }}</div>
                        <div class="text-slate-500">Pengelola: <strong>{{ $booking->kost->manager_name ?? 'The Maliques Management' }}</strong> ({{ $booking->kost->manager_phone }})</div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                        <span class="text-slate-400 font-bold uppercase tracking-wider block">Kamar Yang Dipesan</span>
                        <div class="font-extrabold text-blue-600 text-sm">{{ $booking->room->room_number }} - {{ $booking->room->type_name }}</div>
                        <div class="text-slate-500">Ukuran: {{ $booking->room->size }} • Durasi: <strong>{{ $booking->duration_months }} Bulan</strong></div>
                        <div class="text-slate-500">Mulai Check-in: <strong>{{ $booking->check_in_date->format('d F Y') }}</strong></div>
                    </div>
                </div>

                <!-- Status Pembayaran & Simulasi Pembayaran -->
                <div class="border-t border-slate-100 pt-6 space-y-6">
                    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
                        <div>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Status Pembayaran</span>
                            <div class="text-lg font-extrabold text-slate-900 mt-0.5">
                                @if($booking->payment_status === 'lunas')
                                    <span class="text-emerald-600">✓ Lunas Terverifikasi</span>
                                @elseif($booking->payment_status === 'menunggu_konfirmasi')
                                    <span class="text-amber-600">⏳ Bukti Terkirim (Menunggu Verifikasi Admin)</span>
                                @else
                                    <span class="text-rose-600">⚠️ Menunggu Pembayaran</span>
                                @endif
                            </div>
                        </div>
                        <div class="text-left sm:text-right">
                            <span class="text-xs text-slate-400 block">Total Tagihan</span>
                            <div class="text-2xl font-black text-blue-600">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</div>
                        </div>
                    </div>

                    <!-- Instruksi Rekening Virtual Account & Bank -->
                    <div class="p-5 rounded-2xl bg-blue-50/70 border border-blue-200 space-y-3 text-xs">
                        <div class="font-bold text-blue-900 flex items-center gap-2">
                            <span>💳</span>
                            <span>Instruksi Transfer Pembayaran Simulasi:</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
                            <div class="p-3 bg-white rounded-xl border border-blue-100">
                                <span class="text-slate-400 block text-[10px]">BCA Virtual Account</span>
                                <strong class="text-slate-900 text-sm font-mono">8277 0821 9876</strong>
                                <span class="text-[10px] text-slate-400 block">a.n The Maliques Kost</span>
                            </div>
                            <div class="p-3 bg-white rounded-xl border border-blue-100">
                                <span class="text-slate-400 block text-[10px]">Bank Mandiri</span>
                                <strong class="text-slate-900 text-sm font-mono">137 00 9821 554</strong>
                                <span class="text-[10px] text-slate-400 block">a.n The Maliques Kost</span>
                            </div>
                            <div class="p-3 bg-white rounded-xl border border-blue-100">
                                <span class="text-slate-400 block text-[10px]">QRIS All Payment</span>
                                <strong class="text-blue-600 text-xs">Scan via GoPay / OVO</strong>
                                <span class="text-[10px] text-slate-400 block">Biaya Transaksi Rp 0</span>
                            </div>
                        </div>
                    </div>

                    <!-- Simulasi Unggah Bukti Bayar -->
                    @if($booking->payment_status !== 'lunas')
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-4">
                            <div class="flex items-center justify-between">
                                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Simulasi Unggah Bukti Pembayaran</h3>
                                <span class="text-[10px] bg-slate-200 text-slate-600 px-2 py-0.5 rounded font-bold">Simulasi Interaktif</span>
                            </div>
                            
                            <form action="{{ route('booking.upload_payment', $booking->booking_code) }}" method="POST" class="space-y-4">
                                @csrf
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1">Metode Pembayaran Yang Digunakan</label>
                                        <select name="payment_method" required class="w-full text-xs font-semibold px-3 py-2 bg-white border border-slate-200 rounded-xl focus:outline-none">
                                            <option value="BCA Virtual Account">BCA Virtual Account</option>
                                            <option value="Mandiri Virtual Account">Mandiri Virtual Account</option>
                                            <option value="QRIS / E-Wallet">QRIS / E-Wallet</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1">Simulasi File Bukti Transfer</label>
                                        <input type="text" disabled value="transfer_receipt_{{ $booking->booking_code }}.png (Auto Generated)" class="w-full text-xs px-3 py-2 bg-slate-200 text-slate-500 rounded-xl font-mono">
                                    </div>
                                </div>
                                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-xs transition">
                                    Kirim Bukti Pembayaran (Simulasi)
                                </button>
                            </form>
                        </div>
                    @endif

                    @if($booking->admin_note)
                        <div class="p-4 bg-slate-100 rounded-2xl text-xs text-slate-700">
                            <strong>Catatan dari Admin:</strong> {{ $booking->admin_note }}
                        </div>
                    @endif
                </div>

                <!-- Bagian Tiket Masuk Jika Disetujui -->
                @if($booking->status === 'disetujui')
                    <div class="border-t border-slate-100 pt-6">
                        <div class="p-6 bg-emerald-50 border border-emerald-200 rounded-2xl text-center space-y-3">
                            <span class="w-12 h-12 bg-emerald-600 text-white rounded-full flex items-center justify-center mx-auto text-xl font-bold shadow-md">✓</span>
                            <h3 class="text-lg font-bold text-emerald-900">Tiket Check-in Digital Resmi</h3>
                            <p class="text-xs text-emerald-800 max-w-md mx-auto">
                                Tunjukkan kode booking <strong>{{ $booking->booking_code }}</strong> kepada penjaga kost ({{ $booking->kost->manager_name }}) saat kedatangan pada tanggal {{ $booking->check_in_date->format('d M Y') }}.
                            </p>
                            <button onclick="window.print()" class="px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-xs font-bold transition">
                                Cetak Tiket Bukti Sewa (PDF)
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="text-center py-16 bg-white rounded-3xl border border-slate-200">
            <p class="text-slate-500 text-sm">Silakan masukkan kode booking Anda untuk melihat status pengajuan.</p>
            <p class="text-slate-400 text-xs mt-1">Contoh kode yang tersedia di database demo: <code class="font-bold text-blue-600">TMK-202611-001</code></p>
        </div>
    @endif

</section>
@endsection

