@extends('layouts.admin')

@section('title', 'Verifikasi KTP Penyewa - Admin KosHub')
@section('page_title', 'Verifikasi Dokumen Identitas KTP Penyewa')

@section('admin_content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <div>
            <h2 class="text-base font-extrabold text-slate-900">Antrean Verifikasi KTP (UU PDP Compliance)</h2>
            <p class="text-xs text-slate-500">Tinjau foto KTP dan NIK terenkripsi. Seluruh pembukaan file dicatat dalam audit access log.</p>
        </div>
        <div>
            <form action="{{ route('admin.verifikasi_ktp') }}" method="GET" class="text-xs">
                <select name="status" onchange="this.form.submit()" class="px-3 py-2 bg-white border border-slate-200 rounded-xl font-semibold">
                    <option value="menunggu" {{ $status === 'menunggu' ? 'selected' : '' }}>Menunggu Verifikasi (Antrean)</option>
                    <option value="terverifikasi" {{ $status === 'terverifikasi' ? 'selected' : '' }}>Sudah Terverifikasi</option>
                    <option value="ditolak" {{ $status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    <option value="semua" {{ $status === 'semua' ? 'selected' : '' }}>Semua Status</option>
                </select>
            </form>
        </div>
    </div>

    <!-- Daftar Antrean KTP -->
    <div class="space-y-4">
        @forelse($penyewas as $p)
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4">
                <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-bold text-slate-900 text-sm">{{ $p->nama_lengkap }}</h3>
                            <span class="text-xs text-slate-400">({{ $p->user->email }})</span>
                        </div>
                        <div class="text-xs text-slate-500 mt-0.5">
                            No. HP: <strong>{{ $p->no_hp }}</strong> • Pekerjaan: {{ $p->pekerjaan ?? '-' }}
                        </div>
                        <div class="mt-2 text-xs">
                            NIK (Tersamarkan): <strong class="font-mono text-slate-800 bg-slate-100 px-2 py-0.5 rounded">{{ $p->masked_nik }}</strong>
                            <span class="text-[10px] text-emerald-600 font-bold ml-1">Terenkripsi AES-256</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        @if($p->foto_ktp)
                            <a href="{{ route('secure.ktp_file', $p->id) }}" target="_blank" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl text-xs transition inline-flex items-center gap-1.5 shadow-sm">
                                <span>👁️</span>
                                <span>Buka Foto KTP Asli &rarr;</span>
                            </a>
                        @else
                            <span class="text-xs text-slate-400 font-bold">Belum Ada Foto</span>
                        @endif
                    </div>
                </div>

                @if($p->catatan_verifikasi)
                    <div class="p-3 bg-slate-50 rounded-xl text-xs text-slate-600">
                        <strong>Catatan Admin Sebelumnya:</strong> {{ $p->catatan_verifikasi }}
                    </div>
                @endif

                <!-- Form Keputusan Verifikasi KTP -->
                <form action="{{ route('admin.verifikasi_ktp.action', $p->id) }}" method="POST" class="pt-3 border-t border-slate-100 flex flex-wrap items-center gap-3 text-xs">
                    @csrf
                    @method('PUT')

                    <span class="font-bold text-slate-700">Tindakan Admin:</span>
                    <select name="status_verifikasi_ktp" class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg font-bold">
                        <option value="terverifikasi" {{ $p->status_verifikasi_ktp === 'terverifikasi' ? 'selected' : '' }}>Setujui (KTP Sah & Valid)</option>
                        <option value="ditolak" {{ $p->status_verifikasi_ktp === 'ditolak' ? 'selected' : '' }}>Tolak (Foto Buram / Tidak Cocok)</option>
                    </select>

                    <input type="text" name="catatan_verifikasi" value="{{ $p->catatan_verifikasi }}" placeholder="Alasan penolakan / instruksi foto ulang..." class="flex-1 min-w-[200px] px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg">

                    <button type="submit" class="px-4 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-lg transition">
                        Simpan Status KTP
                    </button>
                </form>
            </div>
        @empty
            <div class="text-center py-12 bg-white rounded-3xl border border-slate-200 text-slate-400 text-xs">
                Tidak ada data verifikasi KTP dalam status ini.
            </div>
        @endforelse
    </div>

    <div>
        {{ $penyewas->links() }}
    </div>

    <!-- AUDIT TRAIL LOG AKSES KTP (UU PDP COMPLIANCE) -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4 mt-8">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div>
                <h3 class="font-bold text-slate-900 text-sm">Audit Trail: Riwayat Akses File KTP (UU PDP)</h3>
                <p class="text-[11px] text-slate-500">Log pencatatan siapa saja yang membuka foto KTP penyewa, waktu akses, dan alamat IP.</p>
            </div>
            <span class="text-[10px] bg-slate-100 text-slate-600 px-2.5 py-1 rounded-full font-bold">Security Log</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold">
                        <th class="py-2.5 px-3">Waktu Akses</th>
                        <th class="py-2.5 px-3">Diakses Oleh</th>
                        <th class="py-2.5 px-3">Role</th>
                        <th class="py-2.5 px-3">KTP Milik Siapa</th>
                        <th class="py-2.5 px-3">Alasan Akses</th>
                        <th class="py-2.5 px-3">IP Address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 text-[11px]">
                    @forelse($accessLogs as $log)
                        <tr>
                            <td class="py-2.5 px-3 font-mono text-slate-500">{{ $log->created_at->format('d M Y, H:i:s') }}</td>
                            <td class="py-2.5 px-3 font-bold text-slate-900">{{ $log->user->name }}</td>
                            <td class="py-2.5 px-3">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $log->user->role === 'pemilik_kost' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ $log->user->role }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 font-semibold text-slate-800">{{ $log->penyewa->nama_lengkap }}</td>
                            <td class="py-2.5 px-3 text-slate-600">{{ $log->alasan_akses }}</td>
                            <td class="py-2.5 px-3 font-mono text-slate-400">{{ $log->ip_address }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-6 text-slate-400">Belum ada catatan pembukaan dokumen KTP.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

