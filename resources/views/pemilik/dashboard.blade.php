@extends('layouts.pemilik')

@section('title', 'Dashboard Pemilik Kost - KosHub')
@section('page_title', 'Ringkasan Pengelolaan Properti Kost')

@section('pemilik_content')
<div class="space-y-6">

    <!-- KPI Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-1">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Properti Kost</span>
            <div class="text-3xl font-black text-slate-900">{{ $totalKost }}</div>
            <p class="text-xs text-blue-600 font-semibold">Tempat Kos Aktif</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-1">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kamar Terisi / Kosong</span>
            <div class="text-3xl font-black text-emerald-600">{{ $kamarTerisi }} <span class="text-slate-400 text-lg font-normal">/ {{ $totalKamar }}</span></div>
            <p class="text-xs text-slate-500">{{ $kamarKosong }} Kamar Siap Huni</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-1">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pendapatan Bulan Ini</span>
            <div class="text-2xl font-black text-slate-900">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</div>
            <p class="text-xs text-emerald-600 font-semibold">Sewa Lunas Terverifikasi</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-1">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Perlu Tindakan Anda</span>
            <div class="text-3xl font-black text-amber-500">{{ $pengajuanMenunggu + $pembayaranMenunggu }}</div>
            <p class="text-xs text-slate-500">{{ $pengajuanMenunggu }} Pengajuan, {{ $pembayaranMenunggu }} Pembayaran</p>
        </div>
    </div>

    <!-- Menu Cepat 4 Modul Utama -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <a href="{{ route('pemilik.dashboard') }}" class="p-3.5 bg-blue-50 border border-blue-200 rounded-2xl hover:bg-blue-100 transition flex items-center gap-3">
            <span class="text-2xl">📊</span>
            <div>
                <strong class="text-xs text-blue-900 block leading-tight">Dashboard</strong>
                <span class="text-[10px] text-blue-600 font-medium">Ringkasan Utama</span>
            </div>
        </a>

        <a href="{{ route('pemilik.kamar.index') }}" class="p-3.5 bg-white border border-slate-200 rounded-2xl hover:border-blue-400 hover:shadow-xs transition flex items-center gap-3">
            <span class="text-2xl">🛏️</span>
            <div>
                <strong class="text-xs text-slate-800 block leading-tight">Kelola Kamar</strong>
                <span class="text-[10px] text-slate-400 font-medium">{{ $totalKamar }} Unit Terdaftar</span>
            </div>
        </a>

        <a href="{{ route('pemilik.keuangan.index') }}" class="p-3.5 bg-white border border-slate-200 rounded-2xl hover:border-emerald-400 hover:shadow-xs transition flex items-center gap-3">
            <span class="text-2xl">💰</span>
            <div>
                <strong class="text-xs text-slate-800 block leading-tight">Keuangan</strong>
                <span class="text-[10px] text-slate-400 font-medium">{{ $pembayaranMenunggu }} Perlu Verifikasi</span>
            </div>
        </a>

        <a href="{{ route('pemilik.laporan.index') }}" class="p-3.5 bg-white border border-slate-200 rounded-2xl hover:border-purple-400 hover:shadow-xs transition flex items-center gap-3">
            <span class="text-2xl">📑</span>
            <div>
                <strong class="text-xs text-slate-800 block leading-tight">Laporan</strong>
                <span class="text-[10px] text-slate-400 font-medium">Okupansi & Cetak</span>
            </div>
        </a>
    </div>

    <!-- Tabel Pengajuan Sewa & Pembayaran Masuk -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-bold text-slate-900 text-sm">Pengajuan Sewa Masuk Terbaru</h2>
            <a href="{{ route('pemilik.sewa.index') }}" class="text-xs font-bold text-blue-600 hover:underline">Lihat Semua Sewa &rarr;</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold">
                        <th class="py-3 px-4">Kode</th>
                        <th class="py-3 px-4">Calon Penyewa</th>
                        <th class="py-3 px-4">Tempat Kos & Kamar</th>
                        <th class="py-3 px-4">Durasi & Tagihan</th>
                        <th class="py-3 px-4">Status Pengajuan</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($recentSewa as $s)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-4 font-mono font-bold text-blue-600">{{ $s->kode_sewa }}</td>
                            <td class="py-3 px-4">
                                <strong class="text-slate-900 block">{{ $s->penyewa->nama_lengkap }}</strong>
                                <span class="text-[10px] text-slate-400">NIK: {{ $s->penyewa->masked_nik }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-medium text-slate-800">{{ $s->kamar->kost->nama }}</div>
                                <div class="text-[10px] text-blue-600 font-semibold">Kamar {{ $s->kamar->nomor_kamar }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900">Rp {{ number_format($s->total_harga, 0, ',', '.') }}</div>
                                <span class="text-[10px] text-slate-400">{{ $s->durasi_bulan }} Bulan</span>
                            </td>
                            <td class="py-3 px-4">
                                @if($s->status === 'disetujui' || $s->status === 'aktif')
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-bold text-[10px]">Disetujui</span>
                                @elseif($s->status === 'ditolak')
                                    <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 font-bold text-[10px]">Ditolak</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold text-[10px]">Menunggu Verifikasi</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('pemilik.sewa.review', $s->id) }}" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-bold text-[11px] transition">
                                    Tinjau Berkas &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-slate-400">Belum ada pengajuan sewa masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

