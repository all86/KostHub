@extends('layouts.app')

@section('title', 'Pengaturan Profil & Identitas - KosHub')

@section('content')
<section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8" x-data="profileForm()">

    <div class="space-y-1">
        <nav class="text-xs text-slate-400 font-medium mb-2">
            <a href="{{ route('akun.dashboard') }}" class="hover:text-blue-600">Dashboard Akun</a> / Profil Pengguna
        </nav>
        <h1 class="text-2xl font-extrabold text-slate-900">Pengaturan Profil & Identitas</h1>
        <p class="text-xs text-slate-500">Perbarui data profil, foto profil, NIK, dan dokumen KTP Anda untuk keperluan verifikasi sewa.</p>
    </div>

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl text-xs space-y-1">
            <strong>Terjadi kesalahan saat menyimpan:</strong>
            @foreach($errors->all() as $err)
                <div>• {{ $err }}</div>
            @endforeach
        </div>
    @endif

    <!-- Form Profil Lengkap (Kontak, Foto Profil, NIK, Foto KTP) -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
        <form action="{{ route('akun.profil_update') }}" method="POST" enctype="multipart/form-data" class="space-y-6 text-xs">
            @csrf

            <!-- 1. FOTO PROFIL (AVATAR) -->
            <div class="space-y-3 pb-6 border-b border-slate-100">
                <h2 class="font-bold text-slate-900 text-sm">Foto Profil</h2>
                <div class="flex items-center gap-5">
                    <!-- Avatar Preview -->
                    <div class="relative">
                        <img :src="avatarPreview || '{{ $user->avatar_url }}'" 
                             alt="{{ $user->name }}" 
                             class="w-20 h-20 rounded-2xl object-cover border-2 border-slate-200 shadow-sm">
                    </div>
                    
                    <div class="space-y-1.5 flex-1">
                        <label class="block font-bold text-slate-700">Pilih Foto Profil Baru</label>
                        <input type="file" 
                               name="avatar" 
                               id="avatarInput" 
                               accept="image/jpeg,image/png,image/jpg" 
                               @change="previewAvatar($event)" 
                               class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                        <p class="text-[11px] text-slate-400">Format JPG atau PNG (Bebas ukuran berkas).</p>
                    </div>
                </div>
            </div>

            <!-- 2. INFORMASI KONTAK DASAR -->
            <div class="space-y-4 pb-6 border-b border-slate-100">
                <h2 class="font-bold text-slate-900 text-sm">Informasi Kontak Penyewa</h2>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Nama Lengkap Sesuai KTP <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Alamat Email (Akun)</label>
                        <input type="email" disabled value="{{ $user->email }}" class="w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-slate-500 font-medium cursor-not-allowed">
                        <span class="text-[10px] text-slate-400 mt-0.5 block">Email digunakan untuk login dan tidak dapat diubah.</span>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Nomor WhatsApp / HP <span class="text-rose-500">*</span></label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Pekerjaan / Instansi</label>
                        <input type="text" name="pekerjaan" value="{{ old('pekerjaan', $penyewa->pekerjaan ?? '') }}" placeholder="Cth: Mahasiswa Polbeng / Karyawan" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L" {{ ($penyewa->jenis_kelamin ?? '') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ ($penyewa->jenis_kelamin ?? '') === 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- 3. IDENTITAS KEPENDUDUKAN (NIK & FOTO KTP) -->
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="font-bold text-slate-900 text-sm">Identitas Kependudukan (NIK & KTP)</h2>
                        <p class="text-[11px] text-slate-500">Data identitas wajib diverifikasi sebelum Anda dapat mengajukan sewa kamar kos.</p>
                    </div>
                    
                    <!-- Status Verifikasi KTP -->
                    @if($penyewa && $penyewa->status_verifikasi_ktp === 'terverifikasi')
                        <span class="px-3 py-1 bg-emerald-100 text-emerald-800 font-bold rounded-lg text-xs flex items-center gap-1">
                            <span>✓</span> KTP Terverifikasi
                        </span>
                    @elseif($penyewa && $penyewa->status_verifikasi_ktp === 'menunggu')
                        <span class="px-3 py-1 bg-amber-100 text-amber-800 font-bold rounded-lg text-xs flex items-center gap-1">
                            <span>⏳</span> Menunggu Verifikasi Admin
                        </span>
                    @elseif($penyewa && $penyewa->status_verifikasi_ktp === 'ditolak')
                        <span class="px-3 py-1 bg-rose-100 text-rose-800 font-bold rounded-lg text-xs">
                            ✕ Verifikasi Ditolak
                        </span>
                    @else
                        <span class="px-3 py-1 bg-slate-100 text-slate-700 font-bold rounded-lg text-xs">
                            ⚠️ Belum Diunggah
                        </span>
                    @endif
                </div>

                @if($penyewa && $penyewa->status_verifikasi_ktp === 'ditolak' && $penyewa->catatan_verifikasi)
                    <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 text-xs">
                        <strong>Alasan Penolakan:</strong> {{ $penyewa->catatan_verifikasi }}
                    </div>
                @endif

                <!-- Input NIK -->
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <label class="block font-bold text-slate-700">Nomor Induk Kependudukan (NIK 16 Digit)</label>
                        @if($penyewa && $penyewa->nik)
                            <span class="text-[11px] text-slate-400 font-mono">Tersimpan: {{ $penyewa->masked_nik }}</span>
                        @endif
                    </div>
                    <input type="text" 
                           name="nik" 
                           maxlength="16" 
                           pattern="\d{16}"
                           value="{{ old('nik', $penyewa->nik ?? '') }}" 
                           placeholder="Masukkan 16 digit angka NIK" 
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-mono font-bold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="text-[10px] text-slate-400 mt-1">🔒 NIK disimpan terenkripsi dan hash SHA-256 digunakan untuk mendeteksi duplikasi tanpa memperlihatkan NIK asli.</p>
                </div>

                <!-- Input Foto KTP -->
                <div class="space-y-2">
                    <div class="flex justify-between items-center">
                        <label class="block font-bold text-slate-700">Unggah Foto / Scan KTP Asli</label>
                        @if($penyewa && $penyewa->foto_ktp)
                            <a href="{{ route('secure.ktp_file', $penyewa->id) }}" target="_blank" class="text-blue-600 font-bold hover:underline flex items-center gap-1 text-[11px]">
                                <span>📄</span> Lihat Foto KTP Saat Ini &rarr;
                            </a>
                        @endif
                    </div>

                    <input type="file" 
                           name="foto_ktp" 
                           accept="image/jpeg,image/png,image/jpg" 
                           @change="previewKtp($event)" 
                           class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                    <p class="text-[10px] text-slate-400">File berupa gambar (JPG, JPEG, PNG). Disimpan di direktori privat terproteksi.</p>

                    <!-- KTP Live Preview -->
                    <template x-if="ktpPreview">
                        <div class="mt-3 p-3 bg-slate-50 border border-slate-200 rounded-2xl">
                            <span class="text-[10px] font-bold text-slate-500 block mb-1">Pratinjau KTP Baru yang Dipilih:</span>
                            <img :src="ktpPreview" class="max-h-48 rounded-xl object-contain border border-slate-300">
                        </div>
                    </template>
                </div>

                <!-- UU PDP Consent Notice -->
                <div class="p-3.5 bg-blue-50/60 border border-blue-200 rounded-2xl text-[11px] text-blue-900 leading-relaxed">
                    ⚖️ <strong>Pernyataan Kepatuhan UU PDP (Pelindungan Data Pribadi):</strong> Data NIK dan foto KTP Anda disimpan secara terenkripsi di server privat dan hanya digunakan untuk verifikasi keabsahan identitas penyewa oleh administrator serta pemilik kost terkait saat pengajuan sewa berlangsung.
                </div>
            </div>

            <div class="pt-4 flex gap-3">
                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-xs transition">
                    Simpan Perubahan Profil & Identitas
                </button>
                <a href="{{ route('akun.dashboard') }}" class="px-5 py-2.5 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 font-medium">
                    Kembali
                </a>
            </div>
        </form>
    </div>

    <!-- Form Ubah Password -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
        <h2 class="font-bold text-slate-900 text-sm border-b border-slate-100 pb-3">Ubah Kata Sandi</h2>

        <form action="{{ route('akun.password_update') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-slate-700 mb-1">Kata Sandi Saat Ini</label>
                <input type="password" name="current_password" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Kata Sandi Baru (Min 8 Karakter)</label>
                    <input type="password" name="password" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Ulangi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl shadow-xs transition">
                Perbarui Kata Sandi
            </button>
        </form>
    </div>

</section>

<script>
function compressImage(file, maxWidth = 1920, quality = 0.85) {
    return new Promise((resolve) => {
        if (!file || !file.type.startsWith('image/')) {
            resolve(file);
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            const img = new Image();
            img.onload = function() {
                let width = img.width;
                let height = img.height;

                if (width > maxWidth) {
                    height = Math.round((height * maxWidth) / width);
                    width = maxWidth;
                }

                const canvas = document.createElement('canvas');
                canvas.width = width;
                canvas.height = height;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0, width, height);

                canvas.toBlob((blob) => {
                    if (blob) {
                        const newFile = new File([blob], file.name.replace(/\.[^/.]+$/, ".jpg"), {
                            type: 'image/jpeg',
                            lastModified: Date.now()
                        });
                        resolve(newFile);
                    } else {
                        resolve(file);
                    }
                }, 'image/jpeg', quality);
            };
            img.onerror = () => resolve(file);
            img.src = e.target.result;
        };
        reader.onerror = () => resolve(file);
        reader.readAsDataURL(file);
    });
}

function profileForm() {
    return {
        avatarPreview: null,
        ktpPreview: null,

        async previewAvatar(event) {
            const file = event.target.files[0];
            if (!file) {
                this.avatarPreview = null;
                return;
            }
            this.avatarPreview = URL.createObjectURL(file);

            // Jika foto lebih dari 1 MB, otomatis kompresi di browser agar selalu lolos upload server
            if (file.size > 1024 * 1024) {
                try {
                    const compressed = await compressImage(file, 1200, 0.85);
                    const dt = new DataTransfer();
                    dt.items.add(compressed);
                    event.target.files = dt.files;
                    this.avatarPreview = URL.createObjectURL(compressed);
                } catch (err) {
                    console.log('Kompresi dilewati:', err);
                }
            }
        },

        async previewKtp(event) {
            const file = event.target.files[0];
            if (!file) {
                this.ktpPreview = null;
                return;
            }
            this.ktpPreview = URL.createObjectURL(file);

            // Jika foto lebih dari 1 MB, otomatis kompresi di browser agar selalu lolos upload server
            if (file.size > 1024 * 1024) {
                try {
                    const compressed = await compressImage(file, 1600, 0.85);
                    const dt = new DataTransfer();
                    dt.items.add(compressed);
                    event.target.files = dt.files;
                    this.ktpPreview = URL.createObjectURL(compressed);
                } catch (err) {
                    console.log('Kompresi dilewati:', err);
                }
            }
        }
    };
}
</script>
@endsection
