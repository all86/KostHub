@extends('layouts.app')

@section('title', 'Verifikasi Identitas KTP - KosHub')

@section('content')
<section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <!-- Header Section -->
    <div class="space-y-1">
        <nav class="text-xs text-slate-400 font-medium mb-2">
            <a href="{{ route('akun.dashboard') }}" class="hover:text-blue-600">Dashboard Akun</a> / Verifikasi Identitas
        </nav>
        <h1 class="text-2xl font-extrabold text-slate-900">Verifikasi Identitas KTP</h1>
        <p class="text-xs text-slate-500">
            Sesuai standar keamanan KosHub dan UU Pelindungan Data Pribadi (UU PDP), NIK Anda dienkripsi secara aman dan foto KTP disimpan dalam penyimpanan terisolasi.
        </p>
    </div>

    <!-- Status Box Saat Ini -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
        
        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 pb-6 border-b border-slate-100">
            <div>
                <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Status Verifikasi Identitas:</span>
                <div class="mt-1">
                    @if($penyewa->status_verifikasi_ktp === 'terverifikasi')
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-100 text-emerald-800 text-xs font-bold">
                            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                            ✓ KTP Terverifikasi (Diverifikasi oleh Administrator)
                        </span>
                    @elseif($penyewa->status_verifikasi_ktp === 'menunggu')
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-100 text-amber-800 text-xs font-bold">
                            <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                            ⏳ Menunggu Verifikasi Admin
                        </span>
                    @elseif($penyewa->status_verifikasi_ktp === 'ditolak')
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-rose-100 text-rose-800 text-xs font-bold">
                            ✕ Verifikasi Ditolak
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">
                            ⚠️ Belum Mengunggah Dokumen KTP
                        </span>
                    @endif
                </div>
            </div>

            <!-- Tampilan NIK Tersamarkan (Masked NIK) -->
            @if($penyewa->nik)
                <div class="text-left sm:text-right">
                    <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Nomor Induk Kependudukan (Tersamarkan):</span>
                    <span class="font-mono text-base font-extrabold text-slate-800 tracking-wider">
                        {{ $penyewa->masked_nik }}
                    </span>
                    <span class="text-[10px] text-emerald-600 font-semibold block">Terenkripsi AES-256</span>
                </div>
            @endif
        </div>

        @if($penyewa->catatan_verifikasi)
            <div class="p-4 rounded-2xl {{ $penyewa->status_verifikasi_ktp === 'ditolak' ? 'bg-rose-50 border border-rose-200 text-rose-800' : 'bg-slate-50 border border-slate-200 text-slate-700' }} text-xs">
                <strong>Catatan Admin:</strong> {{ $penyewa->catatan_verifikasi }}
            </div>
        @endif

        <!-- Formulir Unggah KTP (Jika belum diunggah atau ditolak) -->
        @if($penyewa->status_verifikasi_ktp !== 'terverifikasi')
            <form action="{{ route('akun.upload_ktp') }}" method="POST" enctype="multipart/form-data" class="space-y-6 pt-2" x-data="{ preview: null }">
                @csrf
                
                <div class="space-y-4 text-xs">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">
                            Nomor Induk Kependudukan (NIK 16 Digit)
                        </label>
                        <input type="text" name="nik" value="{{ old('nik') }}" required maxlength="16" placeholder="Masukkan 16 digit angka NIK Anda" class="w-full font-mono text-sm font-semibold px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="text-[11px] text-slate-400 mt-1">NIK Anda akan disimpan secara terenkripsi dan tidak akan ditampilkan secara publik.</p>
                        @error('nik') <span class="text-rose-600 text-[11px] font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <!-- Input Upload File & Pratinjau Gambar -->
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">
                            Foto KTP Asli (Format JPG/PNG)
                        </label>
                        <input type="file" name="foto_ktp" accept="image/jpeg,image/png" required 
                               @change="const file = $event.target.files[0]; if (file) { preview = URL.createObjectURL(file); }"
                               class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                        @error('foto_ktp') <span class="text-rose-600 text-[11px] font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <!-- Kotak Pratinjau Sebelum Kirim -->
                    <div x-show="preview" class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-2">
                        <span class="font-bold text-[11px] text-slate-700 block">Pratinjau Foto KTP Anda:</span>
                        <img :src="preview" class="max-h-56 rounded-xl border border-slate-300 shadow-sm object-contain mx-auto">
                        <p class="text-[10px] text-slate-400 text-center">Pastikan foto tidak blur, tulisan terbaca jelas, dan tidak terpotong.</p>
                    </div>

                    <!-- Checkbox Persetujuan UU PDP -->
                    <div class="p-4 bg-blue-50/60 border border-blue-200 rounded-2xl">
                        <label class="flex items-start gap-2.5 cursor-pointer text-slate-700">
                            <input type="checkbox" name="persetujuan_pdp" value="1" required class="rounded text-blue-600 focus:ring-blue-500 mt-0.5">
                            <span class="text-[11px] leading-relaxed">
                                Saya menyatakan bahwa data identitas dan foto KTP yang saya berikan adalah benar milik saya, dan saya menyetujui penggunaannya khusus untuk keperluan verifikasi pengajuan sewa kos sesuai ketentuan <strong>Undang-Undang Pelindungan Data Pribadi (UU PDP)</strong>.
                            </span>
                        </label>
                    </div>
                </div>

                <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl text-xs shadow-md shadow-blue-600/20 transition">
                    {{ $penyewa->status_verifikasi_ktp === 'ditolak' ? 'Kirim Ulang KTP' : 'Kirim Dokumen KTP' }} &rarr;
                </button>
            </form>
        @else
            <!-- Tampilan Jika Sudah Terverifikasi -->
            <div class="p-5 bg-emerald-50 rounded-2xl border border-emerald-200 text-xs text-emerald-900 space-y-2">
                <div class="font-bold flex items-center gap-2">
                    <span>🛡️</span>
                    <span>Identitas Anda Telah Terverifikasi Aman</span>
                </div>
                <p class="leading-relaxed">
                    Dokumen KTP Anda telah disetujui pada {{ $penyewa->diverifikasi_pada ? $penyewa->diverifikasi_pada->format('d F Y') : '-' }}. Anda memiliki akses penuh untuk memesan seluruh kamar kos di KosHub.
                </p>
                <div class="pt-3 flex gap-3">
                    <form action="{{ route('akun.delete_ktp') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data KTP Anda? Status verifikasi akan kembali menjadi belum diunggah.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-rose-600 hover:underline font-bold text-[11px]">
                            Hapus Data KTP Saya (Hak Hapus Data Pribadi)
                        </button>
                    </form>
                </div>
            </div>
        @endif

    </div>

</section>
@endsection

