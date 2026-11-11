@extends('layouts.app')

@section('title', 'Detail Sewa & Pembayaran - ' . $sewa->kode_sewa)

@section('content')
<section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <!-- Top Status Header -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 border-b border-slate-100 pb-6">
            <div>
                <span class="text-xs text-slate-400 font-medium">Nomor Kode Sewa:</span>
                <h1 class="text-2xl font-black text-blue-600 font-mono">{{ $sewa->kode_sewa }}</h1>
                <span class="text-xs text-slate-400">Diajukan pada {{ $sewa->created_at->format('d M Y, H:i') }} WIB</span>
            </div>
            <div>
                @if($sewa->status === 'disetujui' || $sewa->status === 'aktif')
                    <span class="px-4 py-2 rounded-xl bg-emerald-100 text-emerald-800 text-xs font-bold inline-block">
                        ✓ Pengajuan Disetujui Pemilik
                    </span>
                @elseif($sewa->status === 'ditolak')
                    <span class="px-4 py-2 rounded-xl bg-rose-100 text-rose-800 text-xs font-bold inline-block">
                        ✕ Pengajuan Ditolak
                    </span>
                @else
                    <span class="px-4 py-2 rounded-xl bg-amber-100 text-amber-800 text-xs font-bold inline-block">
                        ⏳ Menunggu Persetujuan Pemilik Kost
                    </span>
                @endif
            </div>
        </div>

        <!-- Rincian Properti & Jadwal Sewa -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-xs">
            <div class="p-4 bg-slate-50 rounded-2xl space-y-1">
                <span class="text-slate-400 font-bold block text-[10px] uppercase">Tempat Kos & Kamar</span>
                <strong class="text-slate-900 text-sm block">{{ $sewa->kamar->kost->nama }}</strong>
                <div class="text-blue-600 font-bold">Kamar {{ $sewa->kamar->nomor_kamar }} ({{ $sewa->kamar->tipe }})</div>
                <p class="text-slate-500 text-[11px]">{{ $sewa->kamar->kost->alamat }}</p>
                <div class="text-slate-400 pt-1">Pemilik: {{ $sewa->kamar->kost->pemilik->name }} ({{ $sewa->kamar->kost->pemilik->no_hp }})</div>
            </div>

            <div class="p-4 bg-slate-50 rounded-2xl space-y-1">
                <span class="text-slate-400 font-bold block text-[10px] uppercase">Durasi & Tagihan</span>
                <div class="text-slate-800 font-bold">{{ $sewa->tanggal_mulai->format('d M Y') }} s/d {{ $sewa->tanggal_selesai->format('d M Y') }}</div>
                <div class="text-slate-500">Durasi: <strong>{{ $sewa->durasi_bulan }} Bulan</strong></div>
                <div class="pt-2 text-slate-900 font-black text-lg">
                    Total: Rp {{ number_format($sewa->total_harga, 0, ',', '.') }}
                </div>
            </div>
        </div>

        @if($sewa->catatan_pemilik)
            <div class="p-4 bg-slate-100 rounded-2xl text-xs text-slate-700">
                <strong>Catatan Pemilik Kost:</strong> {{ $sewa->catatan_pemilik }}
            </div>
        @endif

        <!-- BAGIAN PEMBAYARAN: PAYMENT GATEWAY & RIWAYAT -->
        <div class="border-t border-slate-100 pt-6 space-y-6" x-data="{
            openGateway: false,
            loadingGateway: false,
            selectedChannel: 'qris',
            gatewayData: null,
            copied: false,
            timeLeft: 900,
            timerInterval: null,
            formatTime(seconds) {
                const m = Math.floor(seconds / 60);
                const s = seconds % 60;
                return `${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
            },
            startTimer() {
                if (this.timerInterval) clearInterval(this.timerInterval);
                this.timeLeft = 900;
                this.timerInterval = setInterval(() => {
                    if (this.timeLeft > 0) {
                        this.timeLeft--;
                    } else {
                        clearInterval(this.timerInterval);
                    }
                }, 1000);
            },
            copyText(text) {
                navigator.clipboard.writeText(text);
                this.copied = true;
                setTimeout(() => this.copied = false, 2000);
            },
            async initPaymentGateway() {
                this.loadingGateway = true;
                this.openGateway = true;
                this.startTimer();
                try {
                    const response = await fetch('{{ route('payment.gateway.init', $sewa->kode_sewa) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    });
                    const data = await response.json();
                    if (data.success) {
                        this.gatewayData = data;
                        if (data.is_configured && window.snap && data.mode === 'midtrans_live') {
                            window.snap.pay(data.snap_token, {
                                onSuccess: (result) => {
                                    alert('Pembayaran via Midtrans Sukses!');
                                    window.location.reload();
                                },
                                onPending: (result) => {
                                    window.location.reload();
                                },
                                onError: (result) => {
                                    alert('Pembayaran gagal atau dibatalkan.');
                                },
                                onClose: () => {
                                    // Modal snap ditutup
                                }
                            });
                        }
                    } else {
                        alert(data.message || 'Gagal memulai payment gateway.');
                    }
                } catch (err) {
                    console.error('Error init payment gateway:', err);
                } finally {
                    this.loadingGateway = false;
                }
            }
        }">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Pembayaran Sewa</h2>
                    <p class="text-xs text-slate-500">Gunakan Payment Gateway untuk verifikasi pembayaran instan tanpa verifikasi manual.</p>
                </div>
                <div class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 border border-blue-200 text-blue-700 text-[11px] font-bold">
                    <span>🛡️</span> Payment Gateway Secured
                </div>
            </div>

            <!-- Riwayat Transaksi -->
            @if($sewa->pembayaran->count() > 0)
                <div class="space-y-3">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Riwayat Transaksi:</span>
                    @foreach($sewa->pembayaran as $p)
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row justify-between sm:items-center gap-3 text-xs">
                            <div class="space-y-0.5">
                                <div class="flex items-center gap-2">
                                    <span class="font-mono text-blue-600 font-bold">{{ $p->kode_transaksi }}</span>
                                    <span class="px-2 py-0.5 rounded-md bg-slate-200/70 text-slate-700 text-[10px] font-semibold">{{ $p->metode_pembayaran }}</span>
                                </div>
                                <div class="font-extrabold text-slate-900 text-sm">Rp {{ number_format($p->jumlah, 0, ',', '.') }}</div>
                                <span class="text-slate-400 text-[10px]">Waktu: {{ $p->created_at->format('d M Y, H:i') }} WIB</span>
                                @if($p->catatan)
                                    <p class="text-[11px] text-slate-600 italic mt-1">{{ $p->catatan }}</p>
                                @endif
                            </div>
                            <div class="flex items-center gap-3">
                                @if($p->status === 'lunas')
                                    <span class="px-3.5 py-1.5 rounded-full bg-emerald-100 text-emerald-800 font-bold text-xs flex items-center gap-1.5 shadow-xs">
                                        <span>✓</span> Lunas Terverifikasi
                                    </span>
                                @elseif($p->status === 'ditolak')
                                    <span class="px-3.5 py-1.5 rounded-full bg-rose-100 text-rose-800 font-bold text-xs">
                                        ✕ Pembayaran Ditolak
                                    </span>
                                @else
                                    <span class="px-3.5 py-1.5 rounded-full bg-amber-100 text-amber-800 font-bold text-xs flex items-center gap-1.5">
                                        <span>⏳</span> Menunggu Penyelesaian
                                    </span>
                                @endif

                                @if($p->bukti_transfer)
                                    <a href="{{ asset('storage/' . $p->bukti_transfer) }}" target="_blank" class="text-blue-600 font-bold hover:underline">
                                        Lihat Berkas &rarr;
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- PANEL PEMBAYARAN JIKA BELUM LUNAS -->
            @php $isLunas = $sewa->pembayaran->where('status', 'lunas')->count() > 0; @endphp
            @if(!$isLunas && in_array($sewa->status, ['disetujui', 'aktif', 'menunggu_persetujuan']))
                <div class="space-y-4">
                    <!-- 1. KOTAK UTAMA: BAYAR MENGGUNAKAN PAYMENT GATEWAY -->
                    <div class="p-6 bg-gradient-to-br from-blue-600 to-indigo-700 text-white rounded-3xl shadow-lg relative overflow-hidden space-y-4">
                        <div class="absolute -right-8 -top-8 w-40 h-40 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>

                        <div class="flex flex-col sm:flex-row justify-between sm:items-start gap-4">
                            <div class="space-y-1">
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/20 text-white text-[10px] font-bold backdrop-blur-xs">
                                    <span>⚡</span> Payment Gateway Otomatis
                                </div>
                                <h3 class="text-lg font-extrabold text-white">Selesaikan Pembayaran Anda</h3>
                                <p class="text-blue-100 text-xs max-w-md">
                                    Pilih metode pembayaran favorit Anda: QRIS (GoPay, OVO, Dana, ShopeePay), Virtual Account Bank (BCA, Mandiri, BRI, BNI), atau E-Wallet.
                                </p>
                            </div>
                            <div class="text-left sm:text-right bg-white/10 p-3.5 rounded-2xl border border-white/20 backdrop-blur-xs">
                                <span class="text-[10px] text-blue-200 block font-bold uppercase">Total Tagihan:</span>
                                <div class="text-2xl font-black text-white">
                                    Rp {{ number_format($sewa->total_harga, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>

                        <!-- Badge Channel yang Didukung -->
                        <div class="pt-2 flex flex-wrap items-center gap-2 text-[10px] font-bold text-blue-900">
                            <span class="px-2.5 py-1 bg-white rounded-lg shadow-xs">📱 QRIS</span>
                            <span class="px-2.5 py-1 bg-white rounded-lg shadow-xs">🏦 BCA VA</span>
                            <span class="px-2.5 py-1 bg-white rounded-lg shadow-xs">🏦 Mandiri VA</span>
                            <span class="px-2.5 py-1 bg-white rounded-lg shadow-xs">🏦 BRI VA</span>
                            <span class="px-2.5 py-1 bg-white rounded-lg shadow-xs">🏦 BNI VA</span>
                            <span class="px-2.5 py-1 bg-white rounded-lg shadow-xs">🟢 GoPay / E-Wallet</span>
                        </div>

                        <div class="pt-2">
                            <button type="button" @click="initPaymentGateway()" :disabled="loadingGateway" class="w-full sm:w-auto px-6 py-3 bg-white text-blue-700 hover:bg-blue-50 font-black rounded-2xl text-xs shadow-md transition flex items-center justify-center gap-2 cursor-pointer active:scale-95 disabled:opacity-75">
                                <span x-show="!loadingGateway">💳 Buka Payment Gateway Sekarang &rarr;</span>
                                <span x-show="loadingGateway" style="display: none;">⏳ Menyiapkan Payment Gateway...</span>
                            </button>
                        </div>
                    </div>

                    <!-- 2. ALTERNATIF TRANSFER MANUAL (COLLAPSIBLE) -->
                    <div x-data="{ openManual: false }" class="bg-white rounded-2xl border border-slate-200 overflow-hidden text-xs">
                        <button type="button" @click="openManual = !openManual" class="w-full px-5 py-3.5 flex items-center justify-between text-left font-bold text-slate-700 hover:bg-slate-50 transition">
                            <span class="flex items-center gap-2">
                                <span>📄</span> Atau Unggah Bukti Transfer Manual ke Rekening Pemilik
                            </span>
                            <span x-text="openManual ? '▲ Tutup' : '▼ Tampilkan'"></span>
                        </button>

                        <div x-show="openManual" x-transition class="p-5 border-t border-slate-100 bg-slate-50/50 space-y-4" style="display: none;">
                            <div class="p-3 bg-white rounded-xl border border-slate-200 space-y-1">
                                <span class="text-[10px] text-slate-400 block font-bold uppercase">Rekening Tujuan Pemilik Kost:</span>
                                <div class="font-mono text-sm font-bold text-slate-800">BCA 8277-0812-3456 (a.n {{ $sewa->kamar->kost->pemilik->name }})</div>
                                <div class="text-[11px] text-slate-500">Nominal: <strong>Rp {{ number_format($sewa->total_harga, 0, ',', '.') }}</strong></div>
                            </div>

                            <form action="{{ route('akun.sewa_bayar', $sewa->kode_sewa) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                                @csrf
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block font-bold text-slate-700 mb-1">Metode Transfer</label>
                                        <select name="metode_pembayaran" required class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl font-semibold">
                                            <option value="Transfer Bank BCA">Transfer Bank BCA</option>
                                            <option value="Transfer Bank Mandiri">Transfer Bank Mandiri</option>
                                            <option value="Transfer Bank Lain">Transfer Bank Lain</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-700 mb-1">Unggah Struk / Bukti Transfer</label>
                                        <input type="file" name="bukti_transfer" accept="image/*,application/pdf" required class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white cursor-pointer">
                                    </div>
                                </div>
                                <button type="submit" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-900 text-white font-bold rounded-xl shadow-xs transition">
                                    Kirim Bukti Transfer Manual
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- MODAL / CHECKOUT DIALOG PAYMENT GATEWAY -->
                <div x-show="openGateway" x-cloak class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                    <!-- Backdrop -->
                    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="openGateway = false"></div>

                    <!-- Modal Box -->
                    <div class="min-h-screen px-4 text-center flex items-center justify-center p-0">
                        <div class="inline-block w-full max-w-xl my-8 text-left align-middle transition-all transform bg-white shadow-2xl rounded-3xl overflow-hidden border border-slate-100 z-10" @click.stop>

                            <!-- Modal Header -->
                            <div class="bg-gradient-to-r from-blue-700 to-indigo-700 px-6 py-5 text-white flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-xl font-bold border border-white/20">
                                        💳
                                    </div>
                                    <div>
                                        <h3 class="font-extrabold text-base leading-tight">Payment Gateway Checkout</h3>
                                        <p class="text-xs text-blue-100 font-medium">Transaksi Aman & Terenkripsi 256-bit</p>
                                    </div>
                                </div>
                                <button type="button" @click="openGateway = false" class="text-white/80 hover:text-white text-2xl font-bold leading-none p-1">
                                    &times;
                                </button>
                            </div>

                            <!-- Order Summary Strip -->
                            <div class="bg-blue-50/70 px-6 py-3 border-b border-blue-100 flex items-center justify-between text-xs">
                                <div>
                                    <span class="text-slate-500 font-medium">Order: </span>
                                    <strong class="text-blue-700 font-mono" x-text="gatewayData?.kode_transaksi || '{{ $sewa->kode_sewa }}'"></strong>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-slate-500 font-medium">Sisa Waktu:</span>
                                    <span class="px-2 py-0.5 rounded-md bg-rose-100 text-rose-700 font-mono font-bold" x-text="formatTime(timeLeft)"></span>
                                </div>
                            </div>

                            <!-- Modal Body -->
                            <div class="p-6 space-y-5 text-xs">
                                <!-- Nominal Total -->
                                <div class="text-center py-3 bg-slate-50 rounded-2xl border border-slate-200 space-y-1">
                                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Total Pembayaran</span>
                                    <div class="text-2xl font-black text-slate-900" x-text="gatewayData?.jumlah_format || 'Rp {{ number_format($sewa->total_harga, 0, ',', '.') }}'"></div>
                                    <span class="text-[10px] text-slate-500">Sewa {{ $sewa->kamar->kost->nama }} - Kamar {{ $sewa->kamar->nomor_kamar }} ({{ $sewa->durasi_bulan }} Bulan)</span>
                                </div>

                                <!-- Pilih Channel Pembayaran (Tabs) -->
                                <div>
                                    <label class="block font-bold text-slate-700 mb-2">Pilih Jalur Pembayaran:</label>
                                    <div class="grid grid-cols-3 gap-2">
                                        <button type="button" @click="selectedChannel = 'qris'" :class="selectedChannel === 'qris' ? 'bg-blue-600 text-white font-bold border-blue-600 shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'" class="p-2.5 rounded-xl border text-center transition cursor-pointer">
                                            <div class="text-sm mb-0.5">📱</div>
                                            <span class="text-[11px] block">QRIS</span>
                                        </button>
                                        <button type="button" @click="selectedChannel = 'bca_va'" :class="selectedChannel === 'bca_va' ? 'bg-blue-600 text-white font-bold border-blue-600 shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'" class="p-2.5 rounded-xl border text-center transition cursor-pointer">
                                            <div class="text-sm mb-0.5">🏦</div>
                                            <span class="text-[11px] block">BCA VA</span>
                                        </button>
                                        <button type="button" @click="selectedChannel = 'mandiri_va'" :class="selectedChannel === 'mandiri_va' ? 'bg-blue-600 text-white font-bold border-blue-600 shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'" class="p-2.5 rounded-xl border text-center transition cursor-pointer">
                                            <div class="text-sm mb-0.5">🏦</div>
                                            <span class="text-[11px] block">Mandiri VA</span>
                                        </button>
                                        <button type="button" @click="selectedChannel = 'bri_va'" :class="selectedChannel === 'bri_va' ? 'bg-blue-600 text-white font-bold border-blue-600 shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'" class="p-2.5 rounded-xl border text-center transition cursor-pointer">
                                            <div class="text-sm mb-0.5">🏦</div>
                                            <span class="text-[11px] block">BRI VA</span>
                                        </button>
                                        <button type="button" @click="selectedChannel = 'bni_va'" :class="selectedChannel === 'bni_va' ? 'bg-blue-600 text-white font-bold border-blue-600 shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'" class="p-2.5 rounded-xl border text-center transition cursor-pointer">
                                            <div class="text-sm mb-0.5">🏦</div>
                                            <span class="text-[11px] block">BNI VA</span>
                                        </button>
                                        <button type="button" @click="selectedChannel = 'ewallet'" :class="selectedChannel === 'ewallet' ? 'bg-blue-600 text-white font-bold border-blue-600 shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'" class="p-2.5 rounded-xl border text-center transition cursor-pointer">
                                            <div class="text-sm mb-0.5">🟢</div>
                                            <span class="text-[11px] block">E-Wallet</span>
                                        </button>
                                    </div>
                                </div>

                                <!-- KONTEN TAB: QRIS -->
                                <div x-show="selectedChannel === 'qris'" class="p-4 bg-slate-50 rounded-2xl border border-slate-200 text-center space-y-3">
                                    <div class="flex items-center justify-center gap-2">
                                        <span class="font-extrabold text-slate-800 text-xs uppercase">Scan QRIS Nasional</span>
                                    </div>
                                    <div class="inline-block p-3 bg-white rounded-2xl border-2 border-slate-200 shadow-xs">
                                        <!-- Real QR Code Image -->
                                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=00020101021226670014ID.LINKAJA.WWW01189360091100223400000215{{ $sewa->kode_sewa }}5802ID5303360540{{ (int)$sewa->total_harga }}5802ID6304A1B2" alt="QRIS Code" class="w-44 h-44 mx-auto object-contain">
                                    </div>
                                    <p class="text-[11px] text-slate-500 max-w-xs mx-auto">
                                        Dapat dipindai dari <strong>GoPay, OVO, ShopeePay, Dana, LinkAja, BCA Mobile, Livin Mandiri, BRImo</strong>, dan semua aplikasi perbankan berlogo QRIS.
                                    </p>
                                </div>

                                <!-- KONTEN TAB: BCA VA -->
                                <div x-show="selectedChannel === 'bca_va'" style="display: none;" class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-3">
                                    <span class="text-[10px] text-slate-400 font-bold uppercase block">Nomor BCA Virtual Account</span>
                                    <div class="flex items-center justify-between bg-white p-3 rounded-xl border border-slate-200">
                                        <span class="font-mono text-base font-bold text-slate-900" x-text="gatewayData?.data?.va_numbers?.bca || '8277{{ str_pad((string)$sewa->id, 8, '0', STR_PAD_LEFT) }}'"></span>
                                        <button type="button" @click="copyText(gatewayData?.data?.va_numbers?.bca || '8277{{ str_pad((string)$sewa->id, 8, '0', STR_PAD_LEFT) }}')" class="px-3 py-1 bg-blue-50 text-blue-600 font-bold rounded-lg border border-blue-200 hover:bg-blue-100 transition cursor-pointer">
                                            <span x-text="copied ? '✓ Tersalin!' : 'Salin VA'"></span>
                                        </button>
                                    </div>
                                    <p class="text-[11px] text-slate-500 leading-relaxed">
                                        Pilih menu <strong>m-Transfer &rarr; BCA Virtual Account</strong> pada BCA Mobile, lalu tempel nomor di atas.
                                    </p>
                                </div>

                                <!-- KONTEN TAB: MANDIRI VA -->
                                <div x-show="selectedChannel === 'mandiri_va'" style="display: none;" class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-3">
                                    <span class="text-[10px] text-slate-400 font-bold uppercase block">Nomor Mandiri Virtual Account (Bill)</span>
                                    <div class="flex items-center justify-between bg-white p-3 rounded-xl border border-slate-200">
                                        <span class="font-mono text-base font-bold text-slate-900" x-text="gatewayData?.data?.va_numbers?.mandiri || '7001{{ str_pad((string)$sewa->id, 8, '0', STR_PAD_LEFT) }}'"></span>
                                        <button type="button" @click="copyText(gatewayData?.data?.va_numbers?.mandiri || '7001{{ str_pad((string)$sewa->id, 8, '0', STR_PAD_LEFT) }}')" class="px-3 py-1 bg-blue-50 text-blue-600 font-bold rounded-lg border border-blue-200 hover:bg-blue-100 transition cursor-pointer">
                                            <span x-text="copied ? '✓ Tersalin!' : 'Salin VA'"></span>
                                        </button>
                                    </div>
                                    <p class="text-[11px] text-slate-500 leading-relaxed">
                                        Pilih menu <strong>Bayar &rarr; Pembayaran Baru &rarr; Virtual Account</strong> pada aplikasi Livin' by Mandiri.
                                    </p>
                                </div>

                                <!-- KONTEN TAB: BRI VA -->
                                <div x-show="selectedChannel === 'bri_va'" style="display: none;" class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-3">
                                    <span class="text-[10px] text-slate-400 font-bold uppercase block">Nomor BRIVA (BRI Virtual Account)</span>
                                    <div class="flex items-center justify-between bg-white p-3 rounded-xl border border-slate-200">
                                        <span class="font-mono text-base font-bold text-slate-900" x-text="gatewayData?.data?.va_numbers?.bri || '0129{{ str_pad((string)$sewa->id, 8, '0', STR_PAD_LEFT) }}'"></span>
                                        <button type="button" @click="copyText(gatewayData?.data?.va_numbers?.bri || '0129{{ str_pad((string)$sewa->id, 8, '0', STR_PAD_LEFT) }}')" class="px-3 py-1 bg-blue-50 text-blue-600 font-bold rounded-lg border border-blue-200 hover:bg-blue-100 transition cursor-pointer">
                                            <span x-text="copied ? '✓ Tersalin!' : 'Salin VA'"></span>
                                        </button>
                                    </div>
                                    <p class="text-[11px] text-slate-500 leading-relaxed">
                                        Pilih menu <strong>BRIVA &rarr; Pembayaran Baru</strong> pada aplikasi BRImo.
                                    </p>
                                </div>

                                <!-- KONTEN TAB: BNI VA -->
                                <div x-show="selectedChannel === 'bni_va'" style="display: none;" class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-3">
                                    <span class="text-[10px] text-slate-400 font-bold uppercase block">Nomor BNI Virtual Account</span>
                                    <div class="flex items-center justify-between bg-white p-3 rounded-xl border border-slate-200">
                                        <span class="font-mono text-base font-bold text-slate-900" x-text="gatewayData?.data?.va_numbers?.bni || '8801{{ str_pad((string)$sewa->id, 8, '0', STR_PAD_LEFT) }}'"></span>
                                        <button type="button" @click="copyText(gatewayData?.data?.va_numbers?.bni || '8801{{ str_pad((string)$sewa->id, 8, '0', STR_PAD_LEFT) }}')" class="px-3 py-1 bg-blue-50 text-blue-600 font-bold rounded-lg border border-blue-200 hover:bg-blue-100 transition cursor-pointer">
                                            <span x-text="copied ? '✓ Tersalin!' : 'Salin VA'"></span>
                                        </button>
                                    </div>
                                    <p class="text-[11px] text-slate-500 leading-relaxed">
                                        Pilih menu <strong>Transfer &rarr; Virtual Account Billing</strong> pada BNI Mobile Banking.
                                    </p>
                                </div>

                                <!-- KONTEN TAB: E-WALLET -->
                                <div x-show="selectedChannel === 'ewallet'" style="display: none;" class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-3 text-center">
                                    <span class="text-[10px] text-slate-400 font-bold uppercase block">Pembayaran Instan E-Wallet</span>
                                    <div class="flex justify-center items-center gap-3">
                                        <span class="px-3 py-1.5 bg-emerald-100 text-emerald-800 rounded-xl font-bold">GoPay</span>
                                        <span class="px-3 py-1.5 bg-orange-100 text-orange-800 rounded-xl font-bold">ShopeePay</span>
                                        <span class="px-3 py-1.5 bg-sky-100 text-sky-800 rounded-xl font-bold">Dana</span>
                                    </div>
                                    <p class="text-[11px] text-slate-500">
                                        Buka aplikasi dompet digital Anda dan scan QRIS atau klik tombol simulasi di bawah untuk verifikasi instan.
                                    </p>
                                </div>

                                <!-- TOMBOL AKSI SIMULASI & VERIFIKASI INSTAN -->
                                <div class="pt-2 border-t border-slate-100 space-y-2">
                                    <form action="{{ route('payment.gateway.simulate', $sewa->kode_sewa) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="channel" :value="'Payment Gateway (' + selectedChannel.toUpperCase() + ')'">
                                        <button type="submit" class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-2xl shadow-md transition flex items-center justify-center gap-2 cursor-pointer active:scale-98">
                                            <span>✓</span> Bayar Sekarang & Verifikasi Otomatis (Instant Settlement)
                                        </button>
                                    </form>
                                    <p class="text-[10px] text-slate-400 text-center">
                                        Klik tombol di atas untuk mensimulasikan notifikasi sukses dari Payment Gateway secara instan tanpa perlu kartu kredit/rekening riil.
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            @endif

        </div>

    </div>

</section>
@endsection

