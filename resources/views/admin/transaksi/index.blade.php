@extends('layouts.admin')

@section('title', 'Monitoring Transaksi - Admin KosHub')
@section('page_title', 'Monitoring Transaksi Sewa & Pembayaran')

@section('admin_content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <div>
            <h2 class="text-base font-extrabold text-slate-900">Rekap Transaksi Platform</h2>
            <p class="text-xs text-slate-500">Seluruh pencatatan sewa kamar dan mutasi pembayaran oleh penyewa ke pemilik kost.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.export_csv') }}" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold shadow-xs transition inline-flex items-center gap-1.5">
                <span>📥</span>
                <span>Ekspor CSV</span>
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold">
                        <th class="py-3 px-4">Kode Sewa</th>
                        <th class="py-3 px-4">Tempat Kost & Kamar</th>
                        <th class="py-3 px-4">Pemilik Kost</th>
                        <th class="py-3 px-4">Penyewa (NIK Masked)</th>
                        <th class="py-3 px-4">Jadwal Sewa</th>
                        <th class="py-3 px-4">Nominal Tagihan</th>
                        <th class="py-3 px-4">Status Sewa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($sewas as $s)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-4 font-mono font-bold text-blue-600">{{ $s->kode_sewa }}</td>
                            <td class="py-3 px-4">
                                <strong class="text-slate-900 block">{{ $s->kamar->kost->nama ?? '-' }}</strong>
                                <span class="text-[10px] text-slate-400">Kamar {{ $s->kamar->nomor_kamar ?? '-' }}</span>
                            </td>
                            <td class="py-3 px-4">{{ $s->kamar->kost->pemilik->name ?? '-' }}</td>
                            <td class="py-3 px-4">
                                <span class="block font-semibold text-slate-800">{{ $s->penyewa->nama_lengkap ?? '-' }}</span>
                                <span class="text-[10px] font-mono text-slate-400">{{ $s->penyewa->masked_nik ?? '-' }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <div>{{ $s->tanggal_mulai ? $s->tanggal_mulai->format('d/m/Y') : '-' }} s/d {{ $s->tanggal_selesai ? $s->tanggal_selesai->format('d/m/Y') : '-' }}</div>
                                <span class="text-[10px] text-slate-400">({{ $s->durasi_bulan }} Bulan)</span>
                            </td>
                            <td class="py-3 px-4 font-black text-slate-900">
                                Rp {{ number_format($s->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $s->status === 'aktif' || $s->status === 'disetujui' ? 'bg-emerald-100 text-emerald-800' : ($s->status === 'ditolak' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                    {{ strtoupper($s->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-slate-400">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">
            {{ $sewas->links() }}
        </div>
    </div>

</div>
@endsection

