<?php

namespace App\Services;

use App\Models\Sewa;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MidtransService
{
    protected string $serverKey;
    protected string $clientKey;
    protected bool $isProduction;

    public function __construct()
    {
        $this->serverKey = config('midtrans.server_key', '');
        $this->clientKey = config('midtrans.client_key', '');
        $this->isProduction = (bool) config('midtrans.is_production', false);
    }

    /**
     * Cek apakah Midtrans API Live/Sandbox terkonfigurasi
     */
    public function isConfigured(): bool
    {
        return !empty($this->serverKey) && !str_contains($this->serverKey, 'demo');
    }

    /**
     * Dapatkan Snap JS URL sesuai mode (Sandbox / Production)
     */
    public function getSnapJsUrl(): string
    {
        return $this->isProduction
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    /**
     * Dapatkan Client Key publik
     */
    public function getClientKey(): string
    {
        return $this->clientKey;
    }

    /**
     * Generate Snap Token dari Midtrans atau Simulator
     */
    public function createSnapTransaction(Sewa $sewa, Pembayaran $pembayaran): array
    {
        $orderId = $pembayaran->kode_transaksi;
        $grossAmount = (int) round($pembayaran->jumlah);

        // Jika Midtrans API Keys sudah dikonfigurasi, kirim HTTP Request resmi ke Midtrans Snap API
        if ($this->isConfigured()) {
            try {
                $endpoint = $this->isProduction
                    ? 'https://app.midtrans.com/snap/v1/transactions'
                    : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

                $payload = [
                    'transaction_details' => [
                        'order_id' => $orderId,
                        'gross_amount' => $grossAmount,
                    ],
                    'customer_details' => [
                        'first_name' => $sewa->penyewa->nama_lengkap ?? $sewa->penyewa->user->name ?? 'Penyewa',
                        'email' => $sewa->penyewa->user->email ?? 'penyewa@koshub.id',
                        'phone' => $sewa->penyewa->no_hp ?? $sewa->penyewa->user->no_hp ?? '081234567890',
                    ],
                    'item_details' => [
                        [
                            'id' => 'KAMAR-' . $sewa->kamar_id,
                            'price' => $grossAmount,
                            'quantity' => 1,
                            'name' => 'Sewa ' . ($sewa->kamar->kost->nama ?? 'Kost') . ' - Kamar ' . ($sewa->kamar->nomor_kamar ?? ''),
                        ],
                    ],
                    'callbacks' => [
                        'finish' => route('akun.sewa_detail', $sewa->kode_sewa),
                    ],
                ];

                $response = Http::withBasicAuth($this->serverKey, '')
                    ->withHeaders(['Content-Type' => 'application/json', 'Accept' => 'application/json'])
                    ->post($endpoint, $payload);

                if ($response->successful()) {
                    $data = $response->json();
                    $token = $data['token'] ?? null;
                    $redirectUrl = $data['redirect_url'] ?? null;

                    $pembayaran->update([
                        'snap_token' => $token,
                        'gateway_order_id' => $orderId,
                        'gateway_payload' => json_encode($data),
                    ]);

                    return [
                        'success' => true,
                        'mode' => 'midtrans_live',
                        'token' => $token,
                        'redirect_url' => $redirectUrl,
                    ];
                }

                Log::warning('Midtrans Snap API response error: ' . $response->body());
            } catch (\Exception $e) {
                Log::error('Midtrans Snap Exception: ' . $e->getMessage());
            }
        }

        // Mode Simulasi Payment Gateway Terintegrasi (Bekerja 100% tanpa registrasi API Key)
        $simulatedToken = 'SIM-SNAP-' . strtoupper(Str::random(24));
        $vaNumberBca = '8277' . str_pad((string) $sewa->id, 8, '0', STR_PAD_LEFT);
        $vaNumberMandiri = '7001' . str_pad((string) $sewa->id, 8, '0', STR_PAD_LEFT);
        $vaNumberBri = '0129' . str_pad((string) $sewa->id, 8, '0', STR_PAD_LEFT);
        $vaNumberBni = '8801' . str_pad((string) $sewa->id, 8, '0', STR_PAD_LEFT);

        $simulatedData = [
            'token' => $simulatedToken,
            'va_numbers' => [
                'bca' => $vaNumberBca,
                'mandiri' => $vaNumberMandiri,
                'bri' => $vaNumberBri,
                'bni' => $vaNumberBni,
            ],
            'qris_code' => '00020101021226670014ID.LINKAJA.WWW01189360091100223400000215' . $orderId . '5802ID5303360540' . $grossAmount . '5802ID6304A1B2',
        ];

        $pembayaran->update([
            'snap_token' => $simulatedToken,
            'gateway_order_id' => $orderId,
            'gateway_payload' => json_encode($simulatedData),
        ]);

        return [
            'success' => true,
            'mode' => 'simulator',
            'token' => $simulatedToken,
            'data' => $simulatedData,
        ];
    }

    /**
     * Memproses Status Notifikasi / Webhook / Simulasi
     */
    public function processSettlement(Pembayaran $pembayaran, string $channel = 'Payment Gateway (QRIS / VA)', string $catatanTambahan = ''): bool
    {
        $pembayaran->update([
            'status' => 'lunas',
            'metode_pembayaran' => $channel,
            'channel_pembayaran' => $channel,
            'diverifikasi_pada' => now(),
            'catatan' => 'Lunas otomatis via Payment Gateway ' . $channel . ($catatanTambahan ? ' - ' . $catatanTambahan : ''),
        ]);

        // Aktifkan masa sewa
        if ($pembayaran->sewa) {
            $pembayaran->sewa->update(['status' => 'aktif']);

            // Update status unit kamar menjadi terisi
            if ($pembayaran->sewa->kamar) {
                $pembayaran->sewa->kamar->update(['status' => 'terisi']);
            }
        }

        return true;
    }

    /**
     * Handle Webhook Notifikasi Resmi dari Midtrans
     */
    public function handleNotification(array $payload): bool
    {
        $orderId = $payload['order_id'] ?? null;
        $transactionStatus = $payload['transaction_status'] ?? null;
        $paymentType = $payload['payment_type'] ?? 'payment_gateway';
        $fraudStatus = $payload['fraud_status'] ?? 'accept';

        if (!$orderId) {
            return false;
        }

        $pembayaran = Pembayaran::where('kode_transaksi', $orderId)
            ->orWhere('gateway_order_id', $orderId)
            ->first();

        if (!$pembayaran) {
            return false;
        }

        if ($transactionStatus == 'capture') {
            if ($fraudStatus == 'accept') {
                $this->processSettlement($pembayaran, 'Midtrans Credit Card', 'Capture Accept');
            }
        } elseif ($transactionStatus == 'settlement') {
            $channelName = 'Midtrans ' . strtoupper($paymentType);
            $this->processSettlement($pembayaran, $channelName, 'Settlement Success');
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $pembayaran->update([
                'status' => 'ditolak',
                'catatan' => 'Pembayaran ditolak/kedaluwarsa oleh sistem payment gateway (' . $transactionStatus . ')',
            ]);
        } elseif ($transactionStatus == 'pending') {
            $pembayaran->update([
                'status' => 'menunggu_konfirmasi',
                'catatan' => 'Menunggu penyelesaian pembayaran oleh pembeli via ' . $paymentType,
            ]);
        }

        return true;
    }
}

