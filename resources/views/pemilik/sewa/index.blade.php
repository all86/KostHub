@extends('layouts.pemilik')

@section('title', 'Pengajuan Sewa Masuk - KosHub')
@section('page_title', 'Kelola Pengajuan Sewa & Pembayaran')

@section('pemilik_content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <div>
            <h2 class="text-base font-extrabold text-slate-900">Pengajuan Sewa ke Kost Anda</h2>
            <p class="text-xs text-slate-500">Tinjau identitas calon penyewa terverifikasi dan konfirmasi pembayaran uang sewa.</p>
        </div>
        <div>
            <form action="{{ route('pemilik.sewa.index') }}" method="GET" class="text-xs">
                <select name="status" onchange="this.form.submit()" class="px-3 py-2 bg-white border border-slate-200 rounded-xl font-semibold">
                    <option value="">Semua Status Pengajuan</option>
                    <option value="menunggu_persetujuan" {{ $status === 'menunggu_persetujuan' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                    <option value="disetujui" {{ $status === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="aktif" {{ $status === 'aktif' ? 'selected' : '' }}>Aktif / Dihuni</option>
                    <option value="ditolak" {{ $status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </form>
        </div>
    </div>

    <div class="space-y-4">
        @forelse($sewas as $s)
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4">
                <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 border-b border-slate-100 pb-4">
                    <div>
                        <span class="text-blue-600 font-mono font-black text-sm">{{ $s->kode_sewa }}</span>
                        <div class="font-bold text-slate-900 text-sm mt-0.5">{{ $s->penyewa->nama_lengkap }} ({{ $s->penyewa->no_hp }})</div>
                        <div class="text-[11px] text-slate-400">NIK: <strong class="font-mono text-slate-600">{{ $s->penyewa->masked_nik }}</strong> • Pekerjaan: {{ $s->penyewa->pekerjaan ?? '-' }}</div>
                    </div>
                    <div class="text-left sm:text-right">
                        <div class="text-lg font-black text-slate-900">Rp {{ number_format($s->total_harga, 0, ',', '.') }}</div>
                        <span class="text-[10px] text-slate-400 block">{{ $s->durasi_bulan }} Bulan ({{ $s->tanggal_mulai->format('d M Y') }} s/d {{ $s->tanggal_selesai->format('d M Y') }})</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                    <div class="p-3 bg-slate-50 rounded-xl space-y-1">
                        <span class="text-slate-400 font-bold block text-[10px]">Tempat Kos & Kamar</span>
                        <strong class="text-slate-800">{{ $s->kamar->kost->nama }}</strong>
                        <div class="text-blue-600 font-semibold">Kamar {{ $s->kamar->nomor_kamar }} ({{ $s->kamar->tipe }})</div>
                    </div>

                    <div class="p-3 bg-slate-50 rounded-xl space-y-1">
                        <span class="text-slate-400 font-bold block text-[10px]">Status Pengajuan</span>
                        <div>
                            @if($s->status === 'disetujui' || $s->status === 'aktif')
                                <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 font-bold text-[11px]">✓ Disetujui</span>
                            @elseif($s->status === 'ditolak')
                                <span class="px-2.5 py-1 rounded-full bg-rose-100 text-rose-800 font-bold text-[11px]">✕ Ditolak</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 font-bold text-[11px]">⏳ Menunggu Persetujuan Anda</span>
                            @endif
                        </div>
                    </div>

                    <div class="p-3 bg-slate-50 rounded-xl space-y-1">
                        <span class="text-slate-400 font-bold block text-[10px]">Status Pembayaran</span>
                        @if($s->pembayaran->where('status', 'lunas')->count() > 0)
                            <span class="text-emerald-600 font-bold block">✓ Lunas Terverifikasi</span>
                        @elseif($s->pembayaran->where('status', 'menunggu_konfirmasi')->count() > 0)
                            <span class="text-amber-600 font-bold block">⏳ Bukti Transfer Masuk</span>
                        @else
                            <span class="text-slate-400 block">Belum Mengunggah Bukti</span>
                        @endif
                    </div>
                </div>

                <!-- Tombol Aksi Tinjau Berkas & KTP -->
                <div class="pt-3 border-t border-slate-100 flex justify-between items-center text-xs">
                    <span class="text-slate-400 text-[11px]">Diajukan: {{ $s->created_at->format('d M Y, H:i') }}</span>
                    <a href="{{ route('pemilik.sewa.review', $s->id) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-xs transition">
                        Tinjau Identitas KTP & Setujui Sewa &rarr;
                    </a>
                </div>
            </div>
        @empty
            <div class="text-center py-12 bg-white rounded-3xl border border-slate-200 text-slate-400 text-xs">
                Belum ada pengajuan sewa masuk.
            </div>
        @endforelse
    </div>

    <div>
        {{ $sewas->links() }}
    </div>

</div>
@endsection

