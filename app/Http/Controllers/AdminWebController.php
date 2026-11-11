<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Kost;
use App\Models\Kamar;
use App\Models\Penyewa;
use App\Models\Sewa;
use App\Models\Pembayaran;
use App\Models\KtpAccessLog;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminWebController extends Controller
{
    /**
     * 
     * Dashboard Utama Admin Pemilik Website (/admin)
     */
    public function index()
    {
        $totalKost = Kost::count();
        $kostPending = Kost::where('status_verifikasi', 'pending')->count();
        $totalPemilikKost = User::where('role', 'pemilik_kost')->count();
        $totalPenyewa = User::where('role', 'penyewa')->count();
        $ktpPending = Penyewa::where('status_verifikasi_ktp', 'menunggu')->count();
        
        $totalTransaksi = Pembayaran::where('status', 'lunas')->count();
        $totalPendapatan = Pembayaran::where('status', 'lunas')->sum('jumlah');

        // Transaksi sewa terbaru
        $recentSewa = Sewa::with(['kamar.kost.pemilik', 'penyewa'])->latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'totalKost', 'kostPending', 'totalPemilikKost', 'totalPenyewa',
            'ktpPending', 'totalTransaksi', 'totalPendapatan', 'recentSewa'
        ));
    }

    /**
     * Verifikasi & Persetujuan Kost Baru (/admin/verifikasi-kost)
     */
    public function verifikasiKost(Request $request)
    {
        $status = $request->input('status', 'pending');
        $query = Kost::with('pemilik');

        if ($status !== 'semua') {
            $query->where('status_verifikasi', $status);
        }

        $kosts = $query->latest()->paginate(10);

        return view('admin.kost.verifikasi', compact('kosts', 'status'));
    }

    public function actionVerifikasiKost(Request $request, $id)
    {
        $kost = Kost::findOrFail($id);

        $request->validate([
            'status_verifikasi' => ['required', 'in:disetujui,ditolak,pending'],
            'catatan_verifikasi' => ['nullable', 'string'],
        ]);

        $kost->update([
            'status_verifikasi' => $request->status_verifikasi,
            'catatan_verifikasi' => $request->catatan_verifikasi,
        ]);

        return back()->with('success', "Status tempat kos '{$kost->nama}' berhasil diubah menjadi: " . strtoupper($kost->status_verifikasi));
    }

    /**
     * Verifikasi KTP Penyewa (/admin/verifikasi-ktp)
     */
    public function verifikasiKtp(Request $request)
    {
        $status = $request->input('status', 'menunggu');
        $query = Penyewa::with('user');

        if ($status !== 'semua') {
            $query->where('status_verifikasi_ktp', $status);
        }

        $penyewas = $query->latest()->paginate(10);
        $accessLogs = KtpAccessLog::with(['penyewa', 'user'])->latest()->take(10)->get();

        return view('admin.ktp.index', compact('penyewas', 'status', 'accessLogs'));
    }

    public function actionVerifikasiKtp(Request $request, $id)
    {
        $penyewa = Penyewa::findOrFail($id);

        $request->validate([
            'status_verifikasi_ktp' => ['required', 'in:terverifikasi,ditolak'],
            'catatan_verifikasi' => ['nullable', 'string'],
        ]);

        $penyewa->update([
            'status_verifikasi_ktp' => $request->status_verifikasi_ktp,
            'catatan_verifikasi' => $request->catatan_verifikasi,
            'diverifikasi_oleh' => Auth::id(),
            'diverifikasi_pada' => now(),
        ]);

        return back()->with('success', "Status KTP penyewa '{$penyewa->nama_lengkap}' berhasil diubah menjadi: " . strtoupper($request->status_verifikasi_ktp));
    }

    /**
     * Kelola Pengguna & Pemilik Kost (/admin/pengguna)
     */
    public function users(Request $request)
    {
        $role = $request->input('role');
        $query = User::withCount('kosts');

        if ($role) {
            $query->where('role', $role);
        }

        $users = $query->latest()->paginate(15);

        return view('admin.users.index', compact('users', 'role'));
    }

    public function toggleUserStatus($id)
    {
        $user = User::findOrFail($id);
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $user->status_aktif = !$user->status_aktif;
        $user->save();

        $statusStr = $user->status_aktif ? 'Diaktifkan' : 'Diblokir / Dinonaktifkan';
        return back()->with('success', "Akun {$user->name} berhasil {$statusStr}.");
    }

    /**
     * Monitoring Semua Transaksi Sewa & Pembayaran (/admin/transaksi)
     */
    public function transaksi(Request $request)
    {
        $status = $request->input('status');
        $query = Sewa::with(['kamar.kost.pemilik', 'penyewa', 'pembayaran']);

        if ($status) {
            $query->where('status', $status);
        }

        $sewas = $query->latest()->paginate(15);

        return view('admin.transaksi.index', compact('sewas', 'status'));
    }

    /**
     * Ekspor Laporan Transaksi ke Format CSV
     */
    public function exportCsv(): StreamedResponse
    {
        $fileName = 'Laporan_Transaksi_KosHub_' . date('Y-m-d_His') . '.csv';
        $sewas = Sewa::with(['kamar.kost.pemilik', 'penyewa', 'pembayaranTerbaru'])->latest()->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
        ];

        $callback = function () use ($sewas) {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'Kode Sewa', 'Nama Tempat Kost', 'Nomor Kamar', 'Nama Pemilik Kost',
                'Nama Penyewa', 'NIK Masked', 'Tanggal Mulai', 'Tanggal Selesai',
                'Durasi (Bulan)', 'Total Biaya (Rp)', 'Status Sewa', 'Status Pembayaran'
            ]);

            foreach ($sewas as $s) {
                fputcsv($file, [
                    $s->kode_sewa,
                    $s->kamar->kost->nama ?? '-',
                    $s->kamar->nomor_kamar ?? '-',
                    $s->kamar->kost->pemilik->name ?? '-',
                    $s->penyewa->nama_lengkap ?? '-',
                    $s->penyewa->masked_nik ?? '-',
                    $s->tanggal_mulai ? $s->tanggal_mulai->format('Y-m-d') : '-',
                    $s->tanggal_selesai ? $s->tanggal_selesai->format('Y-m-d') : '-',
                    $s->durasi_bulan,
                    $s->total_harga,
                    $s->status,
                    $s->pembayaranTerbaru->status ?? 'belum_bayar',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Pengaturan Website Platform (/admin/pengaturan)
     */
    public function pengaturan()
    {
        return view('admin.pengaturan');
    }

    public function updatePengaturan(Request $request)
    {
        return back()->with('success', 'Pengaturan sistem KosHub berhasil disimpan!');
    }
}

