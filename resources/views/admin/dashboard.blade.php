@extends('layouts.admin')

@section('title', 'Ringkasan Platform - Admin KosHub')
@section('page_title', 'Ringkasan Platform KosHub')

@section('admin_content')
<div class="space-y-6">

    <!-- KPI Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-1">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Tempat Kost</span>
            <div class="text-3xl font-black text-slate-900">{{ $totalKost }}</div>
            <p class="text-xs text-amber-600 font-semibold">{{ $kostPending }} Menunggu Verifikasi</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-1">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pengguna Platform</span>
            <div class="text-3xl font-black text-blue-600">{{ $totalPemilikKost + $totalPenyewa }}</div>
            <p class="text-xs text-slate-500">{{ $totalPemilikKost }} Pemilik, {{ $totalPenyewa }} Penyewa</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-1">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Antrean Verifikasi KTP</span>
            <div class="text-3xl font-black text-indigo-600">{{ $ktpPending }}</div>
            <p class="text-xs text-slate-500">Penyewa Menunggu Verifikasi</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-1">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pendapatan Transaksi</span>
            <div class="text-2xl font-black text-emerald-600">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
            <p class="text-xs text-slate-500">{{ $totalTransaksi }} Transaksi Lunas</p>
        </div>
    </div>

    <!-- Quick Action Bar -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs font-bold">
        <a href="{{ route('admin.verifikasi_kost') }}" class="p-4 bg-white rounded-2xl border border-slate-200 hover:border-blue-400 hover:shadow-md transition flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-lg">🏢</span>
                <div>
                    <strong class="text-slate-900 block">Verifikasi Kost Baru</strong>
                    <span class="text-[11px] text-slate-400 font-normal">{{ $kostPending }} pengajuan</span>
                </div>
            </div>
            <span class="text-blue-600">&rarr;</span>
        </a>

        <a href="{{ route('admin.verifikasi_ktp') }}" class="p-4 bg-white rounded-2xl border border-slate-200 hover:border-blue-400 hover:shadow-md transition flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-lg">🛡️</span>
                <div>
                    <strong class="text-slate-900 block">Verifikasi KTP Penyewa</strong>
                    <span class="text-[11px] text-slate-400 font-normal">{{ $ktpPending }} antrean</span>
                </div>
            </div>
            <span class="text-blue-600">&rarr;</span>
        </a>

        <a href="{{ route('admin.export_csv') }}" class="p-4 bg-slate-900 text-white rounded-2xl hover:bg-slate-800 shadow-sm transition flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-slate-800 text-white flex items-center justify-center text-lg">📥</span>
                <div>
                    <strong class="block">Ekspor Laporan Transaksi</strong>
                    <span class="text-[11px] text-slate-400 font-normal">Format CSV Spreadsheet</span>
                </div>
            </div>
            <span>&darr;</span>
        </a>
    </div>

    <!-- Transaksi Terbaru Seluruh Platform -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-bold text-slate-900 text-sm">Aktivitas Transaksi Sewa Terbaru di Seluruh Platform</h2>
            <a href="{{ route('admin.transaksi') }}" class="text-xs font-bold text-blue-600 hover:underline">Semua Transaksi &rarr;</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold">
                        <th class="py-3 px-4">Kode Sewa</th>
                        <th class="py-3 px-4">Tempat Kost</th>
                        <th class="py-3 px-4">Pemilik Kost</th>
                        <th class="py-3 px-4">Penyewa (KTP)</th>
                        <th class="py-3 px-4">Total Biaya</th>
                        <th class="py-3 px-4">Status Sewa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($recentSewa as $s)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-4 font-mono font-bold text-blue-600">{{ $s->kode_sewa }}</td>
                            <td class="py-3 px-4">
                                <strong class="text-slate-900 block">{{ $s->kamar->kost->nama ?? '-' }}</strong>
                                <span class="text-[10px] text-slate-400">Kamar {{ $s->kamar->nomor_kamar ?? '-' }}</span>
                            </td>
                            <td class="py-3 px-4 font-medium">{{ $s->kamar->kost->pemilik->name ?? '-' }}</td>
                            <td class="py-3 px-4">
                                <span class="block font-semibold text-slate-800">{{ $s->penyewa->nama_lengkap ?? '-' }}</span>
                                <span class="text-[10px] text-slate-400 font-mono">{{ $s->penyewa->masked_nik ?? '-' }}</span>
                            </td>
                            <td class="py-3 px-4 font-bold">Rp {{ number_format($s->total_harga, 0, ',', '.') }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $s->status === 'aktif' || $s->status === 'disetujui' ? 'bg-emerald-100 text-emerald-800' : ($s->status === 'ditolak' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                    {{ strtoupper($s->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-slate-400">Belum ada transaksi sewa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
