@extends('layouts.pemilik')

@section('title', 'Laporan & Rekapitulasi - KosHub')
@section('page_title', 'Laporan Operasional & Keuangan')

@section('pemilik_content')
<div class="space-y-6">

    <!-- Header Actions (Cetak & Ekspor CSV) -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <div>
            <h2 class="text-base font-extrabold text-slate-900">Rekapitulasi Laporan Pemilik Kos</h2>
            <p class="text-xs text-slate-500">Pantau tingkat keterisian unit kamar, tren pemasukan berkala, dan data penghuni.</p>
        </div>

        <div class="flex items-center gap-2">
            <!-- Filter Kost -->
            <form action="{{ route('pemilik.laporan.index') }}" method="GET" class="inline-block">
                <select name="kost_id" onchange="this.form.submit()" class="text-xs font-semibold px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none">
                    <option value="">Semua Tempat Kost</option>
                    @foreach($kosts as $k)
                        <option value="{{ $k->id }}" {{ $selectedKostId == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                    @endforeach
                </select>
            </form>

            <!-- Tombol Cetak / Print -->
            <button type="button" onclick="window.print()" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition inline-flex items-center gap-1.5 shadow-xs">
                <span>🖨️</span>
                <span>Cetak Laporan</span>
            </button>

            <!-- Tombol Ekspor CSV -->
            <a href="{{ route('pemilik.laporan.export', ['kost_id' => $selectedKostId]) }}" class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition inline-flex items-center gap-1.5 shadow-xs">
                <span>📥</span>
                <span>Ekspor CSV</span>
            </a>
        </div>
    </div>

    <!-- Ringkasan Statistik Laporan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-1">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Pendapatan Terverifikasi</span>
            <div class="text-2xl font-black text-slate-900">Rp {{ number_format($totalPemasukanLunas, 0, ',', '.') }}</div>
            <p class="text-xs text-emerald-600 font-semibold">Pemasukan Uang Sewa Lunas</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-1">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Penyewa Aktif Saat Ini</span>
            <div class="text-3xl font-black text-blue-600">{{ $totalSewaAktif }}</div>
            <p class="text-xs text-slate-500">Kamar Sedang Dihuni</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-1">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Riwayat Sewa Selesai</span>
            <div class="text-3xl font-black text-slate-700">{{ $totalSewaSelesai }}</div>
            <p class="text-xs text-slate-500">Masa Sewa Berakhir</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-1">
            @php
                $totKamar = $kosts->sum('kamar_count');
                $totTerisi = $kosts->sum('kamar_terisi_count');
                $pctOkupansi = $totKamar > 0 ? round(($totTerisi / $totKamar) * 100) : 0;
            @endphp
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tingkat Okupansi Keseluruhan</span>
            <div class="text-3xl font-black text-emerald-600">{{ $pctOkupansi }}%</div>
            <p class="text-xs text-slate-500">{{ $totTerisi }} dari {{ $totKamar }} Kamar Terisi</p>
        </div>
    </div>

    <!-- Section Okupansi Kamar per Properti Kost -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
        <h3 class="font-extrabold text-slate-900 text-sm">Tingkat Keterisian (Okupansi) per Tempat Kost</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($kosts as $k)
                @php
                    $occupancy = $k->kamar_count > 0 ? round(($k->kamar_terisi_count / $k->kamar_count) * 100) : 0;
                @endphp
                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/60 space-y-3">
                    <div class="flex justify-between items-start">
                        <div>
                            <strong class="text-slate-900 block text-xs">{{ $k->nama }}</strong>
                            <span class="text-[10px] text-slate-400 line-clamp-1">{{ $k->alamat }}</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $occupancy >= 80 ? 'bg-emerald-100 text-emerald-800' : ($occupancy >= 40 ? 'bg-blue-100 text-blue-800' : 'bg-slate-200 text-slate-700') }}">
                            {{ $occupancy }}% Terisi
                        </span>
                    </div>

                    <!-- Progress Bar Okupansi -->
                    <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                        <div class="bg-blue-600 h-2 rounded-full transition-all duration-500" style="width: {{ $occupancy }}%"></div>
                    </div>

                    <div class="flex justify-between items-center text-[11px] text-slate-600">
                        <span>Total: <strong>{{ $k->kamar_count }} Kamar</strong></span>
                        <span class="text-emerald-700 font-semibold">{{ $k->kamar_tersedia_count }} Siap Huni</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Section Tren Pendapatan 6 Bulan Terakhir -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
        <h3 class="font-extrabold text-slate-900 text-sm">Tren Pendapatan 6 Bulan Terakhir</h3>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            @foreach($pendapatanBulanan as $pb)
                <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-xl text-center space-y-1">
                    <span class="text-[11px] font-bold text-slate-500 block">{{ $pb['label'] }}</span>
                    <strong class="text-xs font-black text-slate-900 block">Rp {{ number_format($pb['amount'], 0, ',', '.') }}</strong>
                    <span class="text-[9px] text-emerald-600 font-semibold">Lunas</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Section Tabel Rincian Data Penyewa & Riwayat Sewa -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden space-y-2">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-extrabold text-slate-900 text-sm">Rincian Data Sewa & Penghuni Kost</h3>
                <p class="text-xs text-slate-500">Rekapitulasi riwayat penyewa dan masa sewa aktif.</p>
            </div>
            <span class="text-[11px] text-slate-400 font-semibold">Total {{ $sewaLaporan->count() }} Transaksi</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold">
                        <th class="py-3 px-4">Kode Sewa</th>
                        <th class="py-3 px-4">Tempat Kost & Kamar</th>
                        <th class="py-3 px-4">Nama Penghuni</th>
                        <th class="py-3 px-4">Kontak & NIK</th>
                        <th class="py-3 px-4">Masa Sewa</th>
                        <th class="py-3 px-4">Durasi</th>
                        <th class="py-3 px-4">Total Biaya</th>
                        <th class="py-3 px-4">Status Sewa</th>
                        <th class="py-3 px-4">Pembayaran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($sewaLaporan as $s)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-blue-600">
                                {{ $s->kode_sewa }}
                            </td>
                            <td class="py-3.5 px-4">
                                <strong class="text-slate-900 block">{{ $s->kamar->kost->nama ?? '-' }}</strong>
                                <span class="text-[10px] text-slate-500">Kamar {{ $s->kamar->nomor_kamar ?? '-' }} ({{ $s->kamar->tipe ?? '-' }})</span>
                            </td>
                            <td class="py-3.5 px-4 font-bold text-slate-800">
                                {{ $s->penyewa->nama_lengkap ?? '-' }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="block text-slate-600">{{ $s->penyewa->no_hp ?? '-' }}</span>
                                <span class="text-[10px] text-slate-400 font-mono">NIK: {{ $s->penyewa->masked_nik ?? '-' }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                {{ $s->tanggal_mulai ? $s->tanggal_mulai->format('d M Y') : '-' }} s/d <br>
                                {{ $s->tanggal_selesai ? $s->tanggal_selesai->format('d M Y') : '-' }}
                            </td>
                            <td class="py-3.5 px-4 font-semibold">
                                {{ $s->durasi_bulan }} Bulan
                            </td>
                            <td class="py-3.5 px-4 font-bold text-slate-900">
                                Rp {{ number_format($s->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4">
                                @if($s->status === 'aktif')
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 font-bold text-[10px]">Aktif Huni</span>
                                @elseif($s->status === 'disetujui')
                                    <span class="px-2.5 py-1 rounded-full bg-blue-100 text-blue-800 font-bold text-[10px]">Disetujui</span>
                                @elseif($s->status === 'selesai')
                                    <span class="px-2.5 py-1 rounded-full bg-slate-200 text-slate-700 font-bold text-[10px]">Selesai</span>
                                @elseif($s->status === 'ditolak')
                                    <span class="px-2.5 py-1 rounded-full bg-rose-100 text-rose-800 font-bold text-[10px]">Ditolak</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 font-bold text-[10px]">Menunggu</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                @if(isset($s->pembayaranTerbaru) && $s->pembayaranTerbaru->status === 'lunas')
                                    <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-bold text-[10px] border border-emerald-200">✓ Lunas</span>
                                @elseif(isset($s->pembayaranTerbaru) && $s->pembayaranTerbaru->status === 'menunggu_konfirmasi')
                                    <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-700 font-bold text-[10px] border border-amber-200">⏳ Menunggu</span>
                                @else
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-500 text-[10px]">Belum Bayar</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-12 text-slate-400">
                                Belum ada data riwayat sewa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

