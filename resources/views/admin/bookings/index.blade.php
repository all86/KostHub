@extends('layouts.admin')

@section('title', 'Pengajuan Sewa & Pembayaran - Admin')
@section('page_title', 'Kelola Pengajuan Sewa & Verifikasi Pembayaran')

@section('admin_content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <div>
            <h2 class="text-base font-extrabold text-slate-900">Daftar Pengajuan Masuk</h2>
            <p class="text-xs text-slate-500">Verifikasi berkas calon penyewa, bukti pembayaran simulasi, dan perbarui status.</p>
        </div>
        <div class="flex gap-2">
            <!-- Filter Status -->
            <form action="{{ route('admin.bookings') }}" method="GET" class="flex gap-2 text-xs">
                <select name="status" onchange="this.form.submit()" class="px-3 py-2 bg-white border border-slate-200 rounded-xl font-medium focus:outline-none">
                    <option value="">Semua Status Pengajuan</option>
                    <option value="menunggu_verifikasi" {{ request('status') === 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                    <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </form>
        </div>
    </div>

    <div class="space-y-4">
        @forelse($bookings as $b)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
                <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 border-b border-slate-100 pb-4">
                    <div>
                        <span class="text-blue-600 font-mono font-black text-sm block">{{ $b->booking_code }}</span>
                        <div class="font-bold text-slate-900 text-sm mt-0.5">{{ $b->tenant_name }} ({{ $b->tenant_phone }})</div>
                        <div class="text-xs text-slate-400">Email: {{ $b->tenant_email }} • NIK/NIM: {{ $b->tenant_id_number }}</div>
                    </div>
                    <div class="text-left sm:text-right">
                        <div class="text-lg font-black text-slate-900">Rp {{ number_format($b->total_amount, 0, ',', '.') }}</div>
                        <span class="text-[10px] text-slate-400 block">{{ $b->duration_months }} Bulan Sewa + Deposit Rp 200.000</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                    <div class="p-3 bg-slate-50 rounded-xl space-y-1">
                        <span class="text-slate-400 font-bold block text-[10px]">Tempat Kost & Kamar</span>
                        <div class="font-bold text-slate-800">{{ $b->kost->name }}</div>
                        <div class="text-blue-600 font-semibold">{{ $b->room->room_number }} ({{ $b->room->type_name }})</div>
                        <div class="text-slate-400">Rencana Masuk: {{ $b->check_in_date->format('d M Y') }}</div>
                    </div>

                    <div class="p-3 bg-slate-50 rounded-xl space-y-1">
                        <span class="text-slate-400 font-bold block text-[10px]">Status Pembayaran Simulasi</span>
                        <div class="font-bold text-slate-800">{{ strtoupper(str_replace('_', ' ', $b->payment_status)) }}</div>
                        <div class="text-slate-500">Metode: {{ $b->payment_method ?? 'Belum memilih metode' }}</div>
                        @if($b->payment_proof_file)
                            <a href="{{ $b->payment_proof_file }}" target="_blank" class="text-blue-600 font-bold underline block mt-1">
                                [Lihat Simulasi Bukti Transfer]
                            </a>
                        @endif
                    </div>

                    <div class="p-3 bg-slate-50 rounded-xl space-y-2">
                        <span class="text-slate-400 font-bold block text-[10px]">Status Pengajuan Saat Ini</span>
                        <div>
                            @if($b->status === 'disetujui')
                                <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 font-bold text-[11px]">✓ Disetujui</span>
                            @elseif($b->status === 'ditolak')
                                <span class="px-2.5 py-1 rounded-full bg-rose-100 text-rose-800 font-bold text-[11px]">✖ Ditolak</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 font-bold text-[11px]">⏳ Menunggu Verifikasi</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Form Aksi Admin Update Status -->
                <form action="{{ route('admin.bookings.update_status', $b->id) }}" method="POST" class="pt-3 border-t border-slate-100 flex flex-wrap items-center gap-3 text-xs">
                    @csrf
                    @method('PUT')
                    
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-slate-700">Set Status Pengajuan:</span>
                        <select name="status" class="px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-lg font-semibold focus:outline-none">
                            <option value="menunggu_verifikasi" {{ $b->status === 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                            <option value="disetujui" {{ $b->status === 'disetujui' ? 'selected' : '' }}>Setujui Pengajuan</option>
                            <option value="ditolak" {{ $b->status === 'ditolak' ? 'selected' : '' }}>Tolak Pengajuan</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="font-bold text-slate-700">Verifikasi Bayar:</span>
                        <select name="payment_status" class="px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-lg font-semibold focus:outline-none">
                            <option value="belum_bayar" {{ $b->payment_status === 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                            <option value="menunggu_konfirmasi" {{ $b->payment_status === 'menunggu_konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                            <option value="lunas" {{ $b->payment_status === 'lunas' ? 'selected' : '' }}>Lunas Terverifikasi</option>
                        </select>
                    </div>

                    <div class="flex-1 min-w-[200px]">
                        <input type="text" name="admin_note" value="{{ $b->admin_note }}" placeholder="Catatan untuk penyewa..." class="w-full px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-lg">
                    </div>

                    <button type="submit" class="px-4 py-1.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition">
                        Perbarui Status
                    </button>
                </form>
            </div>
        @empty
            <div class="text-center py-12 bg-white rounded-2xl border border-slate-200 text-slate-400 text-xs">
                Belum ada data pengajuan sewa yang sesuai.
            </div>
        @endforelse
    </div>

    <div>
        {{ $bookings->links() }}
    </div>

</div>
@endsection

