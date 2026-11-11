<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Penyewa;
use App\Models\Kost;
use App\Models\Kamar;
use App\Models\Sewa;
use App\Models\Pembayaran;
use App\Models\KtpAccessLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UserDashboardController extends Controller
{
    /**
     * Dashboard Utama Pengguna / "Akun Saya" (/akun)
     */
    public function index()
    {
        $user = Auth::user();
        $penyewa = $user->penyewa ?? Penyewa::firstOrCreate(
            ['user_id' => $user->id],
            ['nama_lengkap' => $user->name, 'no_hp' => $user->no_hp ?? '']
        );

        // Sewa aktif penyewa
        $sewaAktif = Sewa::with(['kamar.kost', 'pembayaranTerbaru'])
            ->where('penyewa_id', $penyewa->id)
            ->whereIn('status', ['aktif', 'disetujui'])
            ->latest()
            ->first();

        // Riwayat semua pengajuan sewa
        $sewaRiwayat = Sewa::with(['kamar.kost', 'pembayaranTerbaru'])
            ->where('penyewa_id', $penyewa->id)
            ->latest()
            ->paginate(5);

        // Kost favorit tersimpan
        $favoritKosts = $user->favorites()->with('kamarTersedia')->take(4)->get();

        return view('akun.dashboard', compact('user', 'penyewa', 'sewaAktif', 'sewaRiwayat', 'favoritKosts'));
    }

    /**
     * Halaman Profil & Ubah Password (/akun/profil)
     */
    public function profil()
    {
        $user = Auth::user();
        $penyewa = $user->penyewa;
        return view('akun.profil', compact('user', 'penyewa'));
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();
        $penyewa = $user->penyewa ?? Penyewa::firstOrCreate(
            ['user_id' => $user->id],
            ['nama_lengkap' => $user->name, 'no_hp' => $user->no_hp ?? '']
        );

        // Deteksi pesan error spesifik jika server PHP menolak berkas sebelum validasi Laravel
        $uploadErrors = [];
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] !== UPLOAD_ERR_OK && $_FILES['avatar']['error'] !== UPLOAD_ERR_NO_FILE) {
            $err = $_FILES['avatar']['error'];
            if ($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE) {
                $uploadErrors['avatar'] = 'Ukuran berkas foto profil melebihi kapasitas server PHP (' . ini_get('upload_max_filesize') . '). Harap pilih ulang foto (sistem otomatis mengompresi gambar).';
            } else {
                $uploadErrors['avatar'] = 'Foto profil gagal diproses server (Kode error PHP: ' . $err . ').';
            }
        }
        if (isset($_FILES['foto_ktp']) && $_FILES['foto_ktp']['error'] !== UPLOAD_ERR_OK && $_FILES['foto_ktp']['error'] !== UPLOAD_ERR_NO_FILE) {
            $err = $_FILES['foto_ktp']['error'];
            if ($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE) {
                $uploadErrors['foto_ktp'] = 'Ukuran berkas foto KTP melebihi kapasitas server PHP (' . ini_get('upload_max_filesize') . '). Harap pilih ulang foto (sistem otomatis mengompresi gambar).';
            } else {
                $uploadErrors['foto_ktp'] = 'Foto KTP gagal diproses server (Kode error PHP: ' . $err . ').';
            }
        }
        if (!empty($uploadErrors)) {
            return back()->withErrors($uploadErrors)->withInput();
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20'],
            'pekerjaan' => ['nullable', 'string', 'max:100'],
            'jenis_kelamin' => ['nullable', 'in:L,P'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp'],
            'nik' => ['nullable', 'digits:16'],
            'foto_ktp' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf'],
        ], [
            'nik.digits' => 'NIK harus tepat terdiri dari 16 digit angka.',
            'avatar.image' => 'File foto profil harus berupa gambar.',
            'avatar.mimes' => 'Format foto profil harus JPG, PNG, atau WebP.',
            'avatar.uploaded' => 'Foto profil gagal diunggah.',
            'foto_ktp.mimes' => 'Format file KTP harus berupa gambar JPG, PNG, WebP, atau PDF.',
            'foto_ktp.uploaded' => 'Foto KTP gagal diunggah.',
        ]);

        // 1. Simpan Foto Profil (Avatar)
        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $avatarFilename = 'avatar_' . $user->id . '_' . Str::random(12) . '.' . $request->file('avatar')->getClientOriginalExtension();
            $avatarPath = $request->file('avatar')->storeAs('avatars', $avatarFilename, 'public');
            $user->avatar = $avatarPath;
        }

        $user->name = $request->name;
        $user->no_hp = $request->no_hp;
        $user->save();

        // 2. Data Dasar Penyewa
        $penyewa->nama_lengkap = $request->name;
        $penyewa->no_hp = $request->no_hp;
        $penyewa->pekerjaan = $request->pekerjaan;
        $penyewa->jenis_kelamin = $request->jenis_kelamin;

        // 3. Update NIK jika diisi
        $nikUpdated = false;
        if ($request->filled('nik')) {
            $nikHash = hash('sha256', (string) $request->nik);
            $duplicate = Penyewa::where('nik_hash', $nikHash)
                ->where('id', '!=', $penyewa->id)
                ->exists();

            if ($duplicate) {
                return back()->withErrors(['nik' => 'NIK ini telah terdaftar pada akun lain.'])->withInput();
            }

            if ($penyewa->nik !== $request->nik) {
                $penyewa->nik = $request->nik;
                $nikUpdated = true;
            }
        }

        // 4. Update Foto KTP jika diunggah
        $ktpUpdated = false;
        if ($request->hasFile('foto_ktp')) {
            if ($penyewa->foto_ktp && Storage::disk('local')->exists($penyewa->foto_ktp)) {
                Storage::disk('local')->delete($penyewa->foto_ktp);
            }
            $filename = 'ktp_' . Str::random(32) . '.' . $request->file('foto_ktp')->getClientOriginalExtension();
            $path = $request->file('foto_ktp')->storeAs('private/ktp', $filename, 'local');
            $penyewa->foto_ktp = $path;
            $penyewa->persetujuan_pdp = true;
            $ktpUpdated = true;
        }

        // Jika NIK atau KTP diperbarui, ubah status verifikasi menjadi menunggu verifikasi admin
        if ($nikUpdated || $ktpUpdated) {
            $penyewa->status_verifikasi_ktp = 'menunggu';
            $penyewa->catatan_verifikasi = 'Menunggu verifikasi identitas terbaru oleh admin.';
            $penyewa->persetujuan_pdp = true;
        }

        $penyewa->save();

        return back()->with('success', 'Profil, NIK, dan dokumen identitas Anda berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.current_password' => 'Kata sandi saat ini tidak cocok.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        Auth::user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Kata sandi berhasil diubah!');
    }

    /**
     * Halaman Verifikasi KTP (/akun/verifikasi-ktp)
     */
    public function verifikasiKtp()
    {
        $user = Auth::user();
        $penyewa = $user->penyewa ?? Penyewa::firstOrCreate(
            ['user_id' => $user->id],
            ['nama_lengkap' => $user->name, 'no_hp' => $user->no_hp ?? '']
        );

        return view('akun.verifikasi_ktp', compact('penyewa'));
    }

    public function uploadKtp(Request $request)
    {
        $user = Auth::user();
        $penyewa = $user->penyewa ?? Penyewa::firstOrCreate(
            ['user_id' => $user->id],
            ['nama_lengkap' => $user->name, 'no_hp' => $user->no_hp ?? '']
        );

        if (isset($_FILES['foto_ktp']) && $_FILES['foto_ktp']['error'] !== UPLOAD_ERR_OK && $_FILES['foto_ktp']['error'] !== UPLOAD_ERR_NO_FILE) {
            $err = $_FILES['foto_ktp']['error'];
            if ($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE) {
                return back()->withErrors(['foto_ktp' => 'Ukuran berkas foto KTP melebihi kapasitas server PHP (' . ini_get('upload_max_filesize') . '). Harap pilih ulang foto (sistem otomatis mengompresi gambar).'])->withInput();
            }
            return back()->withErrors(['foto_ktp' => 'Foto KTP gagal diproses server (Kode error: ' . $err . ').'])->withInput();
        }

        $request->validate([
            'nik' => ['required', 'digits:16'],
            'foto_ktp' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf'],
            'persetujuan_pdp' => ['accepted'],
        ], [
            'nik.digits' => 'NIK harus tepat terdiri dari 16 digit angka.',
            'foto_ktp.mimes' => 'Format file KTP harus berupa gambar JPG, PNG, WebP, atau PDF.',
            'foto_ktp.uploaded' => 'Foto KTP gagal diunggah.',
            'persetujuan_pdp.accepted' => 'Anda wajib menyetujui pernyataan perlindungan data pribadi (UU PDP).',
        ]);

        // Cek duplikasi NIK via nik_hash
        $nikHash = hash('sha256', (string) $request->nik);
        $duplicate = Penyewa::where('nik_hash', $nikHash)
            ->where('id', '!=', $penyewa->id)
            ->exists();

        if ($duplicate) {
            return back()->withErrors(['nik' => 'NIK ini telah terdaftar pada akun lain.'])->withInput();
        }

        // Hapus file KTP lama jika ada
        if ($penyewa->foto_ktp && Storage::disk('local')->exists($penyewa->foto_ktp)) {
            Storage::disk('local')->delete($penyewa->foto_ktp);
        }

        // Simpan foto KTP di disk privat (storage/app/private/ktp) dengan nama acak
        $filename = 'ktp_' . Str::random(32) . '.' . $request->file('foto_ktp')->getClientOriginalExtension();
        $path = $request->file('foto_ktp')->storeAs('private/ktp', $filename, 'local');

        // Update data penyewa
        $penyewa->nik = $request->nik; // Terenkripsi otomatis via cast
        $penyewa->foto_ktp = $path;
        $penyewa->status_verifikasi_ktp = 'menunggu';
        $penyewa->catatan_verifikasi = 'Menunggu verifikasi oleh admin.';
        $penyewa->persetujuan_pdp = true;
        $penyewa->save();

        return redirect()->route('akun.verifikasi_ktp')
            ->with('success', 'Dokumen KTP berhasil dikirim! Tim administrator akan memverifikasi identitas Anda segera.');
    }

    public function deleteKtp()
    {
        $penyewa = Auth::user()->penyewa;
        if ($penyewa && $penyewa->foto_ktp) {
            if (Storage::disk('local')->exists($penyewa->foto_ktp)) {
                Storage::disk('local')->delete($penyewa->foto_ktp);
            }
            $penyewa->foto_ktp = null;
            $penyewa->nik = null;
            $penyewa->nik_hash = null;
            $penyewa->status_verifikasi_ktp = 'belum_diunggah';
            $penyewa->catatan_verifikasi = null;
            $penyewa->save();

            return back()->with('success', 'Data KTP Anda telah berhasil dihapus dari sistem.');
        }

        return back();
    }

    /**
     * Tampilkan Foto KTP dari Disk Privat dengan Verifikasi Policy
     */
    public function viewKtpFile($penyewaId)
    {
        $user = Auth::user();
        $penyewa = Penyewa::findOrFail($penyewaId);

        // Otorisasi: Pemilik data sendiri ATAU Admin/Pemilik Web ATAU Pemilik Kost yang kamarnya diajukan oleh penyewa
        $isOwner = $user->id === $penyewa->user_id;
        $isAdmin = in_array($user->role, ['admin', 'pemilik_web']);
        $isRelatedPemilikKost = false;

        if ($user->role === 'pemilik_kost') {
            $isRelatedPemilikKost = Sewa::where('penyewa_id', $penyewa->id)
                ->whereHas('kamar.kost', function ($q) use ($user) {
                    $q->where('pemilik_id', $user->id);
                })
                ->exists();
        }

        if (!$isOwner && !$isAdmin && !$isRelatedPemilikKost) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat dokumen KTP ini.');
        }

        if (!$penyewa->foto_ktp || !Storage::disk('local')->exists($penyewa->foto_ktp)) {
            abort(404, 'File foto KTP tidak ditemukan.');
        }

        // Catat Audit Trail Log Akses KTP (UU PDP Compliance)
        if (!$isOwner) {
            KtpAccessLog::create([
                'penyewa_id' => $penyewa->id,
                'accessed_by' => $user->id,
                'alasan_akses' => $isAdmin ? 'Verifikasi Identitas Penyewa oleh Admin' : 'Pemeriksaan Berkas Pengajuan Sewa oleh Pemilik Kost',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        }

        return response()->file(Storage::disk('local')->path($penyewa->foto_ktp));
    }

    /**
     * Formulir Pengajuan Sewa Kamar (/akun/sewa/ajukan/{kamar_id})
     */
    public function createSewa($kamar_id)
    {
        $kamar = Kamar::with('kost')->findOrFail($kamar_id);
        $penyewa = Auth::user()->penyewa;

        // SYARAT MUTLAK: Hanya bisa jika KTP sudah terverifikasi
        if (!$penyewa || $penyewa->status_verifikasi_ktp !== 'terverifikasi') {
            return redirect()->route('akun.verifikasi_ktp')
                ->with('error', 'Pengajuan sewa hanya dapat dikirim jika identitas KTP Anda sudah berstatus Terverifikasi.');
        }

        return view('akun.sewa_create', compact('kamar', 'penyewa'));
    }

    public function storeSewa(Request $request)
    {
        $penyewa = Auth::user()->penyewa;

        if (!$penyewa || $penyewa->status_verifikasi_ktp !== 'terverifikasi') {
            return redirect()->route('akun.verifikasi_ktp')
                ->with('error', 'Status KTP belum terverifikasi.');
        }

        $request->validate([
            'kamar_id' => ['required', 'exists:kamar,id'],
            'tanggal_mulai' => ['required', 'date', 'after_or_equal:today'],
            'durasi_bulan' => ['required', 'integer', 'min:1', 'max:12'],
        ]);

        $kamar = Kamar::findOrFail($request->kamar_id);
        $tanggalMulai = $request->tanggal_mulai;
        $durasi = (int) $request->durasi_bulan;
        $tanggalSelesai = date('Y-m-d', strtotime("+$durasi months -1 day", strtotime($tanggalMulai)));

        // ATURAN ANTI DOUBLE BOOKING
        if (!$kamar->isAvailableBetween($tanggalMulai, $tanggalSelesai)) {
            return back()->with('error', 'Maaf, kamar ini tidak tersedia pada rentang tanggal yang Anda pilih. Silakan pilih tanggal lain atau kamar lain.')->withInput();
        }

        $totalHarga = $kamar->harga_bulanan * $durasi;
        $kodeSewa = 'SEWA-' . date('Ym') . '-' . strtoupper(Str::random(5));

        $sewa = Sewa::create([
            'kode_sewa' => $kodeSewa,
            'kamar_id' => $kamar->id,
            'penyewa_id' => $penyewa->id,
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_selesai' => $tanggalSelesai,
            'durasi_bulan' => $durasi,
            'total_harga' => $totalHarga,
            'status' => 'menunggu_persetujuan',
        ]);

        return redirect()->route('akun.sewa_detail', $sewa->kode_sewa)
            ->with('success', 'Pengajuan sewa Anda berhasil dikirim! Menunggu persetujuan pemilik kost.');
    }

    /**
     * Detail Sewa & Halaman Pembayaran (/akun/sewa/{kode_sewa})
     */
    public function detailSewa($kode_sewa)
    {
        $penyewa = Auth::user()->penyewa;
        $sewa = Sewa::with(['kamar.kost.pemilik', 'pembayaran'])
            ->where('kode_sewa', $kode_sewa)
            ->where('penyewa_id', $penyewa->id)
            ->firstOrFail();

        return view('akun.sewa_detail', compact('sewa'));
    }

    /**
     * Unggah Bukti Pembayaran (/akun/sewa/{kode_sewa}/bayar)
     */
    public function uploadPembayaran(Request $request, $kode_sewa)
    {
        $penyewa = Auth::user()->penyewa;
        $sewa = Sewa::where('kode_sewa', $kode_sewa)
            ->where('penyewa_id', $penyewa->id)
            ->firstOrFail();

        $request->validate([
            'metode_pembayaran' => ['required', 'string'],
            'bukti_transfer' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf'],
        ], [
            'bukti_transfer.uploaded' => 'Bukti transfer gagal diunggah.',
        ]);

        $filename = 'bukti_' . Str::random(24) . '.' . $request->file('bukti_transfer')->getClientOriginalExtension();
        $path = $request->file('bukti_transfer')->storeAs('pembayaran', $filename, 'public');

        Pembayaran::create([
            'sewa_id' => $sewa->id,
            'kode_transaksi' => 'TRX-' . date('Ym') . '-' . strtoupper(Str::random(6)),
            'jumlah' => $sewa->total_harga,
            'metode_pembayaran' => $request->metode_pembayaran,
            'bukti_transfer' => $path,
            'status' => 'menunggu_konfirmasi',
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah! Pemilik kost akan segera memverifikasi pembayaran Anda.');
    }
}

