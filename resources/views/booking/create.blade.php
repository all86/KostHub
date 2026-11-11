@extends('layouts.app')

@section('title', "Formulir Pengajuan Sewa Kamar - The Maliques' Kost")

@section('content')
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="mb-8 text-center max-w-xl mx-auto space-y-2">
        <span class="text-xs font-bold text-blue-600 uppercase tracking-wider">Tahap Pengajuan</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Formulir Pengajuan Sewa Kamar</h1>
        <p class="text-slate-500 text-xs sm:text-sm">Lengkapi data diri dan pilihan durasi sewa kamar di bawah ini.</p>
    </div>

    <!-- Progress Step Bar -->
    <div class="flex items-center justify-center gap-2 mb-8 text-xs font-bold">
        <div class="flex items-center gap-1.5 text-blue-600">
            <span class="w-6 h-6 rounded-full bg-blue-600 text-white flex items-center justify-center text-xs">1</span>
            <span>Pilih Kamar & Data</span>
        </div>
        <span class="w-8 h-0.5 bg-slate-200"></span>
        <div class="flex items-center gap-1.5 text-slate-400">
            <span class="w-6 h-6 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-xs">2</span>
            <span>Ringkasan Sewa</span>
        </div>
        <span class="w-8 h-0.5 bg-slate-200"></span>
        <div class="flex items-center gap-1.5 text-slate-400">
            <span class="w-6 h-6 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-xs">3</span>
            <span>Pembayaran & Status</span>
        </div>
    </div>

    <form action="{{ route('booking.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        @csrf

        <!-- Kolom Kiri: Form Data -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Box Pemilihan Tempat Kost & Kamar -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs space-y-4">
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                    1. Pilihan Tempat Kost & Kamar
                </h2>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tempat Kost Yang Dipilih</label>
                    <select name="kost_id" id="kostSelect" onchange="window.location.href='{{ route('booking.create') }}?kost_id=' + this.value" class="w-full text-xs font-semibold px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @foreach($kosts as $k)
                            <option value="{{ $k->id }}" {{ $selected_kost && $selected_kost->id == $k->id ? 'selected' : '' }}>
                                {{ $k->name }} ({{ $k->city }}) - Mulai Rp {{ number_format($k->starting_price, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Kamar Yang Tersedia di Kost Ini</label>
                    <select name="room_id" id="roomSelect" required class="w-full text-xs font-semibold px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @if($selected_kost && $selected_kost->availableRooms->count() > 0)
                            @foreach($selected_kost->availableRooms as $r)
                                <option value="{{ $r->id }}" data-price="{{ $r->price_per_month }}" {{ $selected_room && $selected_room->id == $r->id ? 'selected' : '' }}>
                                    {{ $r->room_number }} - {{ $r->type_name }} ({{ $r->size }}) - Rp {{ number_format($r->price_per_month, 0, ',', '.') }}/bulan
                                </option>
                            @endforeach
                        @else
                            <option value="">Tidak ada kamar yang tersedia saat ini di kost ini</option>
                        @endif
                    </select>
                    <p class="text-[11px] text-slate-400 mt-1">Catatan: Kamar yang berstatus 'Terisi' sengaja tidak ditampilkan di opsi pilihan.</p>
                </div>
            </div>

            <!-- Box Identitas Calon Penyewa -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs space-y-4">
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                    2. Data Diri Calon Penyewa
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap Sesuai KTP/KTM</label>
                        <input type="text" name="tenant_name" value="{{ Auth::user()->name ?? 'Rayhan Pratama' }}" required class="w-full text-xs font-medium px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">No. WhatsApp Aktif</label>
                        <input type="text" name="tenant_phone" value="{{ Auth::user()->phone ?? '082198765432' }}" required class="w-full text-xs font-medium px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Email</label>
                        <input type="email" name="tenant_email" value="{{ Auth::user()->email ?? 'mahasiswa@example.com' }}" required class="w-full text-xs font-medium px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Induk Mahasiswa / KTP</label>
                        <input type="text" name="tenant_id_number" value="3304123456780001" placeholder="Nomor KTP atau NIM" class="w-full text-xs font-medium px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Rencana Tanggal Masuk (Check-in)</label>
                        <input type="date" name="check_in_date" value="{{ now()->addDays(3)->format('Y-m-d') }}" required class="w-full text-xs font-medium px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Durasi Sewa</label>
                        <select name="duration_months" id="durationSelect" class="w-full text-xs font-semibold px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="1">1 Bulan</option>
                            <option value="3" selected>3 Bulan (Rekomendasi Mahasiswa)</option>
                            <option value="6">6 Bulan (1 Semester)</option>
                            <option value="12">12 Bulan (1 Tahun Penuh)</option>
                        </select>
                    </div>
                </div>
            </div>

        </div>

        <!-- Kolom Kanan: Rincian Estimasi Biaya & Tombol Submit -->
        <div class="space-y-4">
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs space-y-4 sticky top-24">
                <h3 class="font-extrabold text-slate-900 text-sm">Ringkasan Biaya Pengajuan</h3>

                <div class="space-y-2 text-xs text-slate-600 border-b border-slate-100 pb-4">
                    <div class="flex justify-between">
                        <span>Tempat Kost</span>
                        <strong class="text-slate-900 text-right">{{ $selected_kost->name ?? '-' }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Biaya Sewa / Bulan</span>
                        <span id="labelPriceMonth" class="font-bold text-slate-800">Rp {{ number_format($selected_room->price_per_month ?? 1500000, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Deposit Kunci (Dapat Kembali)</span>
                        <span class="font-bold text-slate-800">Rp 200.000</span>
                    </div>
                </div>

                <div class="space-y-1">
                    <span class="text-[10px] text-slate-400 uppercase tracking-wider block">Total Estimasi Awal</span>
                    <div id="labelTotalEstimate" class="text-2xl font-black text-blue-600">
                        Rp 4.700.000
                    </div>
                    <p class="text-[10px] text-slate-400">Termasuk uang sewa dan deposit jaminan fasilitas.</p>
                </div>

                <button type="submit" class="w-full py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-md shadow-blue-600/20 transition flex items-center justify-center gap-2">
                    <span>Kirim Pengajuan Sewa</span>
                    <span>&rarr;</span>
                </button>

                <p class="text-[10px] text-slate-400 text-center">
                    Dengan mengirim formulir, Anda menyetujui aturan tata tertib tempat kost yang dipilih.
                </p>
            </div>
        </div>

    </form>

</section>
@endsection

