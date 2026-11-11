@extends('layouts.pemilik')

@section('title', 'Manajemen Keuangan - KosHub')
@section('page_title', 'Keuangan & Riwayat Pembayaran')

@section('pemilik_content')
<div class="space-y-6">

    <!-- KPI Metric Cards Keuangan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-1">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Pemasukan Lunas</span>
            <div class="text-2xl font-black text-slate-900">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
            <p class="text-xs text-blue-600 font-semibold">Akumulasi Seluruh Waktu</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-1">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pemasukan Bulan Ini</span>
            <div class="text-2xl font-black text-emerald-600">Rp {{ number_format($pemasukanBulanIni, 0, ',', '.') }}</div>
            <p class="text-xs text-slate-500">{{ now()->translatedFormat('F Y') }}</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-1">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Menunggu Verifikasi</span>
            <div class="text-3xl font-black text-amber-500">{{ $pembayaranMenunggu }}</div>
            <p class="text-xs text-slate-500">Perlu Dicek & Dikonfirmasi</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-1">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Potensi Bulanan (Full)</span>
            <div class="text-2xl font-black text-slate-700">Rp {{ number_format($estimasiPotensiBulanan, 0, ',', '.') }}</div>
            <p class="text-xs text-slate-500">Jika Seluruh Kamar Terisi</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex flex-col sm:flex-row justify-between sm:items-center gap-3">
        <div>
            <h2 class="text-sm font-extrabold text-slate-900">Riwayat Pembayaran Uang Sewa</h2>
            <p class="text-xs text-slate-500">Daftar transfer pembayaran dari penyewa kost Anda.</p>
        </div>

        <form action="{{ route('pemilik.keuangan.index') }}" method="GET" class="flex flex-wrap items-center gap-2 text-xs">
            <!-- Filter Kost -->
            <select name="kost_id" onchange="this.form.submit()" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                <option value="">Semua Tempat Kost</option>
                @foreach($kosts as $k)
                    <option value="{{ $k->id }}" {{ $selectedKostId == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                @endforeach
            </select>

            <!-- Filter Status -->
            <select name="status" onchange="this.form.submit()" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                <option value="">Semua Status</option>
                <option value="menunggu_konfirmasi" {{ $status === 'menunggu_konfirmasi' ? 'selected' : '' }}>⏳ Menunggu Konfirmasi</option>
                <option value="lunas" {{ $status === 'lunas' ? 'selected' : '' }}>✓ Lunas</option>
                <option value="ditolak" {{ $status === 'ditolak' ? 'selected' : '' }}>✕ Ditolak</option>
            </select>

            @if($selectedKostId || $status)
                <a href="{{ route('pemilik.keuangan.index') }}" class="px-3 py-2 text-rose-600 hover:bg-rose-50 rounded-xl font-semibold transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Tabel Daftar Pembayaran -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold">
                        <th class="py-3 px-4">Transaksi & Waktu</th>
                        <th class="py-3 px-4">Penyewa</th>
                        <th class="py-3 px-4">Tempat Kost & Kamar</th>
                        <th class="py-3 px-4">Jumlah Bayar</th>
                        <th class="py-3 px-4">Metode Bayar</th>
                        <th class="py-3 px-4">Bukti Transfer</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($pembayarans as $p)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-4">
                                <span class="font-mono font-bold text-blue-600 block">{{ $p->kode_transaksi }}</span>
                                <span class="text-[10px] text-slate-400">{{ $p->created_at->format('d M Y, H:i') }} WIB</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <strong class="text-slate-900 block">{{ $p->sewa->penyewa->nama_lengkap ?? '-' }}</strong>
                                <span class="text-[10px] text-slate-400">{{ $p->sewa->penyewa->no_hp ?? '-' }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-800 block">{{ $p->sewa->kamar->kost->nama ?? '-' }}</span>
                                <span class="text-[10px] text-slate-500">Kamar {{ $p->sewa->kamar->nomor_kamar ?? '-' }} ({{ $p->sewa->kamar->tipe ?? '-' }})</span>
                            </td>
                            <td class="py-3.5 px-4 font-black text-slate-900 text-sm">
                                Rp {{ number_format($p->jumlah, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 font-medium text-slate-700">
                                <div class="flex items-center gap-1.5">
                                    @if(str_contains(strtolower($p->metode_pembayaran), 'gateway') || str_contains(strtolower($p->metode_pembayaran), 'midtrans'))
                                        <span class="px-1.5 py-0.5 rounded bg-blue-100 text-blue-800 font-bold text-[9px] uppercase tracking-wider shrink-0">⚡ Gateway</span>
                                    @endif
                                    <span>{{ $p->metode_pembayaran }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($p->bukti_transfer)
                                    <a href="{{ asset('storage/' . $p->bukti_transfer) }}" target="_blank" class="px-2.5 py-1 bg-blue-50 border border-blue-200 text-blue-700 font-bold rounded-lg hover:bg-blue-100 transition inline-flex items-center gap-1 text-[11px]">
                                        <span>📄</span>
                                        <span>Lihat Bukti</span>
                                    </a>
                                @elseif($p->status === 'lunas' && (str_contains(strtolower($p->metode_pembayaran), 'gateway') || str_contains(strtolower($p->metode_pembayaran), 'midtrans')))
                                    <span class="px-2 py-0.5 rounded bg-emerald-50 border border-emerald-200 text-emerald-700 font-semibold text-[10px] inline-flex items-center gap-1">
                                        <span>✓</span> Auto-Settled
                                    </span>
                                @else
                                    <span class="text-slate-400 text-[10px] italic">Tidak ada file</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                @if($p->status === 'lunas')
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 font-bold text-[10px]">✓ Lunas</span>
                                @elseif($p->status === 'ditolak')
                                    <span class="px-2.5 py-1 rounded-full bg-rose-100 text-rose-800 font-bold text-[10px]">✕ Ditolak</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 font-bold text-[10px]">⏳ Menunggu Konfirmasi</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                @if($p->status === 'menunggu_konfirmasi')
                                    <div class="flex items-center justify-end gap-1.5" x-data="{ openReject: false }">
                                        <!-- Form Terima / Lunas -->
                                        <form action="{{ route('pemilik.sewa.verify_payment', $p->id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="status" value="lunas">
                                            <button type="submit" onclick="return confirm('Tandai pembayaran ini LUNAS? Unit kamar akan otomatis berstatus Terisi.')" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg transition shadow-xs">
                                                ✓ Lunas
                                            </button>
                                        </form>

                                        <!-- Tombol Tolak Modal -->
                                        <button type="button" @click="openReject = !openReject" class="px-2.5 py-1 bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 font-bold rounded-lg transition">
                                            ✕ Tolak
                                        </button>

                                        <!-- Popover Form Alasan Tolak -->
                                        <div x-show="openReject" @click.away="openReject = false" class="absolute right-6 mt-32 z-30 bg-white p-3 rounded-xl border border-slate-300 shadow-xl w-64 text-left space-y-2">
                                            <strong class="text-slate-900 block text-xs">Alasan Penolakan:</strong>
                                            <form action="{{ route('pemilik.sewa.verify_payment', $p->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="ditolak">
                                                <textarea name="catatan" rows="2" placeholder="Cth: Bukti transfer buram/nominal salah..." required class="w-full p-2 text-xs border border-slate-200 rounded-lg"></textarea>
                                                <div class="flex justify-end gap-1 mt-2">
                                                    <button type="button" @click="openReject = false" class="px-2 py-1 bg-slate-100 rounded text-slate-600 text-[10px]">Batal</button>
                                                    <button type="submit" class="px-2 py-1 bg-rose-600 text-white font-bold rounded text-[10px]">Kirim Penolakan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-slate-400 text-[10px]">— Selesai —</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-12 text-slate-400">
                                <span class="text-2xl block mb-1">💳</span>
                                Belum ada data transaksi pembayaran sesuai filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pembayarans->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $pembayarans->links() }}
            </div>
        @endif
    </div>

</div>
@endsection

