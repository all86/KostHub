@extends('layouts.pemilik')

@section('title', 'Tinjau Pengajuan Sewa - ' . $sewa->kode_sewa)
@section('page_title', 'Tinjau Pengajuan Sewa: ' . $sewa->kode_sewa)

@section('pemilik_content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
        
        <!-- Header Rincian Sewa -->
        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 border-b border-slate-100 pb-6">
            <div>
                <span class="text-xs text-blue-600 font-mono font-bold">{{ $sewa->kode_sewa }}</span>
                <h2 class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $sewa->kamar->kost->nama }} - Kamar {{ $sewa->kamar->nomor_kamar }}</h2>
                <p class="text-xs text-slate-500">Masa sewa: {{ $sewa->tanggal_mulai->format('d M Y') }} s/d {{ $sewa->tanggal_selesai->format('d M Y') }} ({{ $sewa->durasi_bulan }} Bulan)</p>
            </div>
            <div class="text-left sm:text-right">
                <span class="text-xs text-slate-400 block font-semibold">Total Tagihan Sewa</span>
                <span class="text-2xl font-black text-slate-900">Rp {{ number_format($sewa->total_harga, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- KEAMANAN IDENTITAS PENYEWA & AKSES KTP TERPROTEKSI POLICY -->
        <div class="p-6 bg-slate-50 rounded-2xl border border-slate-200 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 text-sm flex items-center gap-2">
                        <span>🛡️</span>
                        <span>Identitas Calon Penyewa Terverifikasi</span>
                    </h3>
                    <p class="text-[11px] text-slate-500">Sebagai pemilik kost yang menerima pengajuan ini, Anda diizinkan meninjau identitas penyewa.</p>
                </div>
                <span class="px-2.5 py-1 bg-emerald-100 text-emerald-800 rounded-lg text-[10px] font-bold">KTP Terverifikasi</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs pt-2">
                <div class="p-3 bg-white rounded-xl border border-slate-200">
                    <span class="text-[10px] text-slate-400 block">Nama Lengkap</span>
                    <strong class="text-slate-800 text-sm">{{ $sewa->penyewa->nama_lengkap }}</strong>
                </div>
                <div class="p-3 bg-white rounded-xl border border-slate-200">
                    <span class="text-[10px] text-slate-400 block">Nomor HP / WhatsApp</span>
                    <strong class="text-slate-800 text-sm">{{ $sewa->penyewa->no_hp }}</strong>
                </div>
                <div class="p-3 bg-white rounded-xl border border-slate-200">
                    <span class="text-[10px] text-slate-400 block">NIK (Tersamarkan)</span>
                    <strong class="font-mono text-slate-800 text-sm">{{ $sewa->penyewa->masked_nik }}</strong>
                </div>
            </div>

            <!-- Tautan Aman Dokumen Foto KTP Penyewa -->
            <div class="pt-3 border-t border-slate-200 flex items-center justify-between">
                <span class="text-xs text-slate-600 font-medium">Dokumen Foto KTP Calon Penghuni:</span>
                @if($sewa->penyewa->foto_ktp)
                    <a href="{{ route('secure.ktp_file', $sewa->penyewa->id) }}" target="_blank" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl text-xs transition inline-flex items-center gap-1.5">
                        <span>📄</span>
                        <span>Buka Foto KTP Penyewa (Storage Terproteksi) &rarr;</span>
                    </a>
                @else
                    <span class="text-xs text-slate-400">Belum ada file KTP.</span>
                @endif
            </div>
        </div>

        <!-- FORM KEPUTUSAN PERSETUJUAN SEWA -->
        <form action="{{ route('pemilik.sewa.action', $sewa->id) }}" method="POST" class="p-6 bg-blue-50/50 rounded-2xl border border-blue-200 space-y-4 text-xs">
            @csrf
            @method('PUT')

            <h3 class="font-bold text-blue-950 text-sm">Tindakan Persetujuan Pengajuan Sewa:</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Keputusan Pemilik</label>
                    <select name="status" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl font-bold">
                        <option value="disetujui" {{ $sewa->status === 'disetujui' ? 'selected' : '' }}>Setujui Pengajuan Sewa</option>
                        <option value="aktif" {{ $sewa->status === 'aktif' ? 'selected' : '' }}>Aktifkan Sewa (Kamar Dihuni)</option>
                        <option value="ditolak" {{ $sewa->status === 'ditolak' ? 'selected' : '' }}>Tolak Pengajuan Sewa</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Catatan Tambahan untuk Penyewa</label>
                    <input type="text" name="catatan_pemilik" value="{{ $sewa->catatan_pemilik }}" placeholder="Cth: Kunci kamar bisa diambil di pos satpam..." class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl">
                </div>
            </div>

            <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-xs transition">
                Simpan Keputusan &rarr;
            </button>
        </form>

        <!-- VERIFIKASI PEMBAYARAN TRANSFER -->
        @if($sewa->pembayaran->count() > 0)
            <div class="space-y-4 pt-4 border-t border-slate-100">
                <h3 class="font-bold text-slate-900 text-sm">Bukti Pembayaran Masuk</h3>

                @foreach($sewa->pembayaran as $p)
                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-4 text-xs">
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="font-mono text-blue-600 font-bold">{{ $p->kode_transaksi }}</span>
                                <div class="font-bold text-slate-800 text-sm">Rp {{ number_format($p->jumlah, 0, ',', '.') }} via {{ $p->metode_pembayaran }}</div>
                                <span class="text-slate-400 text-[10px]">Waktu Unggah: {{ $p->created_at->format('d M Y, H:i') }} WIB</span>
                            </div>
                            <div class="flex items-center gap-3">
                                @if($p->bukti_transfer)
                                    <a href="{{ asset('storage/' . $p->bukti_transfer) }}" target="_blank" class="px-3 py-1.5 bg-white border border-slate-300 text-blue-600 font-bold rounded-lg hover:bg-blue-50">
                                        Lihat Gambar Bukti Transfer &rarr;
                                    </a>
                                @elseif(str_contains(strtolower($p->metode_pembayaran), 'gateway') || str_contains(strtolower($p->metode_pembayaran), 'midtrans'))
                                    <span class="px-3 py-1.5 bg-emerald-50 border border-emerald-200 text-emerald-700 font-bold rounded-lg text-xs inline-flex items-center gap-1">
                                        <span>⚡</span> Pembayaran Otomatis via Payment Gateway
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Form Verifikasi Pembayaran -->
                        <form action="{{ route('pemilik.sewa.verify_payment', $p->id) }}" method="POST" class="pt-3 border-t border-slate-200 flex flex-wrap items-center gap-3">
                            @csrf
                            <span class="font-bold text-slate-700">Verifikasi Status:</span>
                            <select name="status" class="px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg font-bold">
                                <option value="lunas" {{ $p->status === 'lunas' ? 'selected' : '' }}>Tandai Lunas Terverifikasi</option>
                                <option value="ditolak" {{ $p->status === 'ditolak' ? 'selected' : '' }}>Tolak Bukti Pembayaran</option>
                            </select>
                            <input type="text" name="catatan" value="{{ $p->catatan }}" placeholder="Catatan verifikasi..." class="flex-1 min-w-[200px] px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg">
                            <button type="submit" class="px-4 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg transition">
                                Konfirmasi Pembayaran
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif

    </div>

</div>
@endsection

