<?php

namespace App\Http\Controllers;

use App\Models\Sewa;
use App\Models\Pembayaran;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PaymentGatewayController extends Controller
{
    protected MidtransService $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }

    /**
     * Inisialisasi Transaksi Payment Gateway Snap (QRIS, VA, E-Wallet)
     */
    public function initTransaction(Request $request, $kode_sewa)
    {
        $user = Auth::user();
        $penyewa = $user->penyewa;

        $sewa = Sewa::with(['kamar.kost.pemilik', 'penyewa'])
            ->where('kode_sewa', $kode_sewa)
            ->where('penyewa_id', $penyewa->id)
            ->firstOrFail();

        // Cek apakah sudah lunas
        if ($sewa->pembayaran()->where('status', 'lunas')->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Tagihan sewa ini sudah lunas sebelumnya.',
            ], 400);
        }

        // Ambil atau buat record pembayaran yang sedang menunggu
        $pembayaran = Pembayaran::firstOrCreate(
            [
                'sewa_id' => $sewa->id,
                'status' => 'menunggu_konfirmasi',
            ],
            [
                'kode_transaksi' => 'TRX-' . date('Ym') . '-' . strtoupper(Str::random(6)),
                'jumlah' => $sewa->total_harga,
                'metode_pembayaran' => 'Payment Gateway',
            ]
        );

        // Jika jumlah berubah (misal durasi diupdate), sesuaikan jumlahnya
        if ($pembayaran->jumlah != $sewa->total_harga) {
            $pembayaran->jumlah = $sewa->total_harga;
            $pembayaran->save();
        }

        $result = $this->midtransService->createSnapTransaction($sewa, $pembayaran);

        return response()->json([
            'success' => true,
            'kode_transaksi' => $pembayaran->kode_transaksi,
            'jumlah' => $pembayaran->jumlah,
            'jumlah_format' => 'Rp ' . number_format($pembayaran->jumlah, 0, ',', '.'),
            'snap_token' => $result['token'],
            'mode' => $result['mode'],
            'redirect_url' => $result['redirect_url'] ?? null,
            'client_key' => $this->midtransService->getClientKey(),
            'snap_js' => $this->midtransService->getSnapJsUrl(),
            'is_configured' => $this->midtransService->isConfigured(),
            'data' => $result['data'] ?? null,
        ]);
    }

    /**
     * Konfirmasi Pembayaran / Simulasi Sukses Instan (Untuk Pengujian & Demo)
     */
    public function simulatePay(Request $request, $kode_sewa)
    {
        $penyewa = Auth::user()->penyewa;
        $sewa = Sewa::with(['kamar.kost.pemilik', 'penyewa'])
            ->where('kode_sewa', $kode_sewa)
            ->where('penyewa_id', $penyewa->id)
            ->firstOrFail();

        // Cari atau buat record pembayaran
        $pembayaran = Pembayaran::firstOrCreate(
            [
                'sewa_id' => $sewa->id,
                'status' => 'menunggu_konfirmasi',
            ],
            [
                'kode_transaksi' => 'TRX-' . date('Ym') . '-' . strtoupper(Str::random(6)),
                'jumlah' => $sewa->total_harga,
                'metode_pembayaran' => 'Payment Gateway (Simulasi)',
            ]
        );

        $channel = $request->input('channel', 'Payment Gateway (QRIS / VA Otomatis)');
        $this->midtransService->processSettlement($pembayaran, $channel, 'Simulasi Pembayaran Terverifikasi');

        return redirect()->route('akun.sewa_detail', $kode_sewa)
            ->with('success', 'Pembayaran sebesar Rp ' . number_format($pembayaran->jumlah, 0, ',', '.') . ' via Payment Gateway BERHASIL diverifikasi! Status sewa kamar Anda kini AKTIF.');
    }

    /**
     * Webhook Endpoint Notifikasi HTTP dari Midtrans (Public API)
     */
    public function webhook(Request $request)
    {
        $payload = $request->all();
        $handled = $this->midtransService->handleNotification($payload);

        if ($handled) {
            return response()->json(['status' => 'success', 'message' => 'Notification processed successfully.']);
        }

        return response()->json(['status' => 'ignored', 'message' => 'Order not found or invalid notification.'], 404);
    }
}

