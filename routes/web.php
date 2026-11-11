<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicKostController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\PemilikKostController;
use App\Http\Controllers\AdminWebController;
use App\Http\Controllers\PaymentGatewayController;

// 1. HALAMAN UTAMA PUBLIK (/)
Route::get('/', [PublicKostController::class, 'index'])->name('home');
Route::get('/kost/{slug}', [PublicKostController::class, 'show'])->name('kost.detail');
Route::post('/kost/{id}/favorite', [PublicKostController::class, 'toggleFavorite'])->name('kost.favorite');

// 2. AUTENTIKASI
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 4. DASHBOARD PENGGUNA / "AKUN SAYA" (/akun) - Role: penyewa
Route::prefix('akun')->middleware(['auth', 'role:penyewa'])->group(function () {
    Route::get('/', [UserDashboardController::class, 'index'])->name('akun.dashboard');
    Route::get('/profil', [UserDashboardController::class, 'profil'])->name('akun.profil');
    Route::post('/profil', [UserDashboardController::class, 'updateProfil'])->name('akun.profil_update');
    Route::post('/password', [UserDashboardController::class, 'updatePassword'])->name('akun.password_update');

    // Verifikasi Identitas KTP
    Route::get('/verifikasi-ktp', [UserDashboardController::class, 'verifikasiKtp'])->name('akun.verifikasi_ktp');
    Route::post('/verifikasi-ktp', [UserDashboardController::class, 'uploadKtp'])->name('akun.upload_ktp');
    Route::delete('/verifikasi-ktp', [UserDashboardController::class, 'deleteKtp'])->name('akun.delete_ktp');

    // Pengajuan Sewa & Pembayaran
    Route::get('/sewa/ajukan/{kamar_id}', [UserDashboardController::class, 'createSewa'])->name('sewa.create');
    Route::post('/sewa/ajukan', [UserDashboardController::class, 'storeSewa'])->name('sewa.store');
    Route::get('/sewa/{kode_sewa}', [UserDashboardController::class, 'detailSewa'])->name('akun.sewa_detail');
    Route::post('/sewa/{kode_sewa}/bayar', [UserDashboardController::class, 'uploadPembayaran'])->name('akun.sewa_bayar');

    // Integrasi Payment Gateway (QRIS, Virtual Account, E-Wallet)
    Route::post('/sewa/{kode_sewa}/payment-gateway/init', [PaymentGatewayController::class, 'initTransaction'])->name('payment.gateway.init');
    Route::post('/sewa/{kode_sewa}/payment-gateway/simulate', [PaymentGatewayController::class, 'simulatePay'])->name('payment.gateway.simulate');
});

// Webhook Notifikasi Payment Gateway (Midtrans)
Route::post('/payment/webhook', [PaymentGatewayController::class, 'webhook'])->name('payment.webhook');
Route::post('/api/payment/webhook', [PaymentGatewayController::class, 'webhook']);

// 5. DASHBOARD PEMILIK KOST (/pemilik) - Role: pemilik_kost
Route::prefix('pemilik')->middleware(['auth', 'role:pemilik_kost'])->group(function () {
    Route::get('/', [PemilikKostController::class, 'index'])->name('pemilik.dashboard');

    // CRUD Kost Milik Sendiri
    Route::get('/kost', [PemilikKostController::class, 'kostIndex'])->name('pemilik.kost.index');
    Route::get('/kost/tambah', [PemilikKostController::class, 'kostCreate'])->name('pemilik.kost.create');
    Route::post('/kost', [PemilikKostController::class, 'kostStore'])->name('pemilik.kost.store');
    Route::get('/kost/{id}/edit', [PemilikKostController::class, 'kostEdit'])->name('pemilik.kost.edit');
    Route::put('/kost/{id}', [PemilikKostController::class, 'kostUpdate'])->name('pemilik.kost.update');
    Route::delete('/kost/{id}', [PemilikKostController::class, 'kostDestroy'])->name('pemilik.kost.destroy');

    // CRUD Kamar
    Route::get('/kamar', [PemilikKostController::class, 'kamarIndex'])->name('pemilik.kamar.index');
    Route::get('/kamar/tambah', [PemilikKostController::class, 'kamarCreate'])->name('pemilik.kamar.create');
    Route::post('/kamar', [PemilikKostController::class, 'kamarStore'])->name('pemilik.kamar.store');
    Route::get('/kamar/{id}/edit', [PemilikKostController::class, 'kamarEdit'])->name('pemilik.kamar.edit');
    Route::put('/kamar/{id}', [PemilikKostController::class, 'kamarUpdate'])->name('pemilik.kamar.update');
    Route::post('/kamar/{id}/toggle-status', [PemilikKostController::class, 'toggleKamarStatus'])->name('pemilik.kamar.toggle');
    Route::delete('/kamar/{id}', [PemilikKostController::class, 'kamarDestroy'])->name('pemilik.kamar.destroy');

    // Kelola Pengajuan Sewa & Verifikasi Pembayaran
    Route::get('/sewa', [PemilikKostController::class, 'sewaIndex'])->name('pemilik.sewa.index');
    Route::get('/sewa/{id}/tinjau', [PemilikKostController::class, 'sewaReview'])->name('pemilik.sewa.review');
    Route::put('/sewa/{id}/aksi', [PemilikKostController::class, 'sewaAction'])->name('pemilik.sewa.action');
    Route::post('/pembayaran/{id}/verifikasi', [PemilikKostController::class, 'verifyPayment'])->name('pemilik.sewa.verify_payment');

    // Manajemen Keuangan
    Route::get('/keuangan', [PemilikKostController::class, 'keuanganIndex'])->name('pemilik.keuangan.index');

    // Laporan & Rekapitulasi Data
    Route::get('/laporan', [PemilikKostController::class, 'laporanIndex'])->name('pemilik.laporan.index');
    Route::get('/laporan/export-csv', [PemilikKostController::class, 'exportLaporanCsv'])->name('pemilik.laporan.export');
});

// 6. DASHBOARD ADMIN PEMILIK WEBSITE (/admin) - Role: admin & pemilik_web
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AdminWebController::class, 'index'])->name('admin.dashboard');

    // Verifikasi Kost Baru
    Route::get('/verifikasi-kost', [AdminWebController::class, 'verifikasiKost'])->name('admin.verifikasi_kost');
    Route::put('/verifikasi-kost/{id}', [AdminWebController::class, 'actionVerifikasiKost'])->name('admin.verifikasi_kost.action');

    // Verifikasi KTP Penyewa
    Route::get('/verifikasi-ktp', [AdminWebController::class, 'verifikasiKtp'])->name('admin.verifikasi_ktp');
    Route::put('/verifikasi-ktp/{id}', [AdminWebController::class, 'actionVerifikasiKtp'])->name('admin.verifikasi_ktp.action');

    // Manajemen Pengguna & Pemilik Kost
    Route::get('/pengguna', [AdminWebController::class, 'users'])->name('admin.users');
    Route::post('/pengguna/{id}/toggle-status', [AdminWebController::class, 'toggleUserStatus'])->name('admin.users.toggle');

    // Monitoring Transaksi & Ekspor CSV
    Route::get('/transaksi', [AdminWebController::class, 'transaksi'])->name('admin.transaksi');
    Route::get('/export-csv', [AdminWebController::class, 'exportCsv'])->name('admin.export_csv');

    // Pengaturan Platform
    Route::get('/pengaturan', [AdminWebController::class, 'pengaturan'])->name('admin.pengaturan');
    Route::post('/pengaturan', [AdminWebController::class, 'updatePengaturan'])->name('admin.pengaturan.update');
});

// Route Terproteksi untuk Akses File Foto KTP di Storage Privat
Route::get('/secure-files/ktp/{penyewaId}', [UserDashboardController::class, 'viewKtpFile'])
    ->middleware('auth')
    ->name('secure.ktp_file');

// Route Fallback Penyajian File Storage Publik (Kamar, Bukti Transfer, Avatar)
Route::get('/storage/{path}', function ($path) {
    $filePath = storage_path('app/public/' . $path);
    if (!file_exists($filePath)) {
        abort(404);
    }
    return response()->file($filePath);
})->where('path', '.*')->name('storage.file');
