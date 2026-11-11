@extends('layouts.app')

@section('title', 'Dashboard Akun Saya - KosHub')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    <!-- Top Profile Welcome Card -->
    <div class="bg-gradient-to-r from-blue-900 to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl flex flex-col md:flex-row justify-between md:items-center gap-6">
        <div class="flex items-center gap-4">
            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-16 h-16 rounded-2xl object-cover border-2 border-white/20 shadow-lg">
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-xl sm:text-2xl font-extrabold">{{ $user->name }}</h1>
                    <span class="px-2 py-0.5 rounded-full bg-blue-500/30 text-blue-200 text-[10px] font-bold uppercase tracking-wider">Penyewa</span>
                </div>
                <p class="text-xs text-slate-300 mt-1">{{ $user->email }} • {{ $user->no_hp ?? 'Belum ada nomor HP' }}</p>
                <div class="mt-2 flex items-center gap-2">
                    @if($penyewa->status_verifikasi_ktp === 'terverifikasi')
                        <span class="px-2.5 py-1 bg-emerald-500/20 border border-emerald-400/40 text-emerald-300 rounded-lg text-[10px] font-bold flex items-center gap-1">
                            <span>✓</span> KTP Terverifikasi (Siap Sewa)
                        </span>
                    @elseif($penyewa->status_verifikasi_ktp === 'menunggu')
                        <span class="px-2.5 py-1 bg-amber-500/20 border border-amber-400/40 text-amber-300 rounded-lg text-[10px] font-bold flex items-center gap-1">
                            <span>⏳</span> KTP Menunggu Verifikasi Admin
                        </span>
                    @elseif($penyewa->status_verifikasi_ktp === 'ditolak')
                        <span class="px-2.5 py-1 bg-rose-500/20 border border-rose-400/40 text-rose-300 rounded-lg text-[10px] font-bold">
                            ✕ KTP Ditolak
                        </span>
                    @else
                        <span class="px-2.5 py-1 bg-slate-500/20 border border-slate-400/40 text-slate-300 rounded-lg text-[10px] font-bold">
                            ⚠️ Belum Unggah KTP
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 text-xs">
            <a href="{{ route('akun.verifikasi_ktp') }}" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-sm transition">
                Status KTP & Identitas &rarr;
            </a>
            <a href="{{ route('akun.profil') }}" class="px-4 py-2.5 bg-white/10 hover:bg-white/20 text-white font-semibold rounded-xl backdrop-blur-sm transition">
                Edit Profil
            </a>
        </div>
    </div>

    <!-- SEWA AKTIF CARD (JIKA ADA) -->
    @if($sewaAktif)
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-emerald-500 animate-pulse"></span>
                    <h2 class="font-bold text-slate-900 text-base">Sewa Aktif Anda Saat Ini</h2>
                </div>
                <span class="px-3 py-1 bg-emerald-100 text-emerald-800 rounded-full text-xs font-bold uppercase">
                    {{ $sewaAktif->status === 'aktif' ? 'Sedang Dihuni' : 'Disetujui Pemilik' }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs">
                <div class="p-4 bg-slate-50 rounded-2xl space-y-1">
                    <span class="text-slate-400 font-bold block text-[10px] uppercase">Tempat Kos & Kamar</span>
                    <strong class="text-slate-900 text-sm block">{{ $sewaAktif->kamar->kost->nama }}</strong>
                    <div class="text-blue-600 font-bold">Kamar {{ $sewaAktif->kamar->nomor_kamar }} ({{ $sewaAktif->kamar->tipe }})</div>
                    <p class="text-slate-500 text-[11px]">{{ $sewaAktif->kamar->kost->alamat }}</p>
                </div>

                <div class="p-4 bg-slate-50 rounded-2xl space-y-1">
                    <span class="text-slate-400 font-bold block text-[10px] uppercase">Masa Sewa & Durasi</span>
                    <div class="text-slate-800 font-bold">{{ $sewaAktif->tanggal_mulai->format('d M Y') }} s/d {{ $sewaAktif->tanggal_selesai->format('d M Y') }}</div>
                    <div class="text-slate-500">Durasi: <strong>{{ $sewaAktif->durasi_bulan }} Bulan</strong></div>
                    <div class="text-emerald-600 font-bold text-[11px] mt-1">
                        Sisa Waktu: {{ now()->diffInDays($sewaAktif->tanggal_selesai, false) > 0 ? now()->diffInDays($sewaAktif->tanggal_selesai) . ' hari lagi' : 'Masa sewa selesai' }}
                    </div>
                </div>

                <div class="p-4 bg-slate-50 rounded-2xl space-y-1">
                    <span class="text-slate-400 font-bold block text-[10px] uppercase">Status Pembayaran</span>
                    @if($sewaAktif->pembayaranTerbaru && $sewaAktif->pembayaranTerbaru->status === 'lunas')
                        <div class="text-emerald-600 font-bold text-sm">✓ Lunas Terverifikasi</div>
                        <div class="text-[11px] text-slate-500">{{ $sewaAktif->pembayaranTerbaru->metode_pembayaran }}</div>
                    @else
                        <div class="text-amber-600 font-bold text-sm">⏳ Menunggu Verifikasi Bayar</div>
                        <a href="{{ route('akun.sewa_detail', $sewaAktif->kode_sewa) }}" class="text-blue-600 font-bold underline block mt-1">
                            Unggah Bukti Transfer &rarr;
                        </a>
                    @endif
                    <div class="text-slate-900 font-bold text-base mt-2">
                        Total: Rp {{ number_format($sewaAktif->total_harga, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            <div class="pt-2 flex justify-end">
                <a href="{{ route('akun.sewa_detail', $sewaAktif->kode_sewa) }}" class="text-xs font-bold text-blue-600 hover:underline">
                    Lihat Rincian Sewa & Bukti Pembayaran &rarr;
                </a>
            </div>
        </div>
    @endif

    <!-- RIWAYAT PENGAJUAN SEWA -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <h2 class="font-bold text-slate-900 text-base">Riwayat Pengajuan Sewa Kamar</h2>
            <span class="text-xs text-slate-400">Total: {{ $sewaRiwayat->total() }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold">
                        <th class="py-3 px-4">Kode Sewa</th>
                        <th class="py-3 px-4">Tempat Kos & Kamar</th>
                        <th class="py-3 px-4">Tanggal Mulai</th>
                        <th class="py-3 px-4">Durasi</th>
                        <th class="py-3 px-4">Total Biaya</th>
                        <th class="py-3 px-4">Status Pengajuan</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($sewaRiwayat as $s)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-4 font-mono font-bold text-blue-600">{{ $s->kode_sewa }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-900">
                                {{ $s->kamar->kost->nama }}
                                <span class="text-[10px] text-slate-400 block">Kamar {{ $s->kamar->nomor_kamar }}</span>
                            </td>
                            <td class="py-3 px-4">{{ $s->tanggal_mulai->format('d M Y') }}</td>
                            <td class="py-3 px-4 font-medium">{{ $s->durasi_bulan }} Bulan</td>
                            <td class="py-3 px-4 font-bold">Rp {{ number_format($s->total_harga, 0, ',', '.') }}</td>
                            <td class="py-3 px-4">
                                @if($s->status === 'disetujui' || $s->status === 'aktif')
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-bold text-[10px]">Disetujui</span>
                                @elseif($s->status === 'ditolak')
                                    <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 font-bold text-[10px]">Ditolak</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold text-[10px]">Menunggu Pemilik</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('akun.sewa_detail', $s->kode_sewa) }}" class="text-blue-600 hover:underline font-bold">
                                    Detail & Bayar &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-slate-400">Belum ada riwayat pengajuan sewa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $sewaRiwayat->links() }}
        </div>
    </div>

</section>
@endsection

