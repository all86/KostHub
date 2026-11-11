@extends('layouts.pemilik')

@section('title', 'Kelola Tempat Kost Saya - KosHub')
@section('page_title', 'Daftar Tempat Kost Saya')

@section('pemilik_content')
<div class="space-y-6">

    <!-- Sub Nav Tab: Unit Kamar & Properti Kost -->
    <div class="flex items-center gap-2 border-b border-slate-200 pb-3 text-xs font-bold">
        <a href="{{ route('pemilik.kamar.index') }}" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition">
            🛏️ Daftar Unit Kamar
        </a>
        <a href="{{ route('pemilik.kost.index') }}" class="px-3.5 py-2 rounded-xl bg-blue-600 text-white shadow-xs">
            🏢 Kelola Properti Kost
        </a>
    </div>

    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <div>
            <h2 class="text-base font-extrabold text-slate-900">Properti Kos Milik Anda</h2>
            <p class="text-xs text-slate-500">Hanya menampilkan data tempat kos yang terdaftar atas nama akun Anda.</p>
        </div>
        <a href="{{ route('pemilik.kost.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-sm transition inline-flex items-center gap-1.5">
            <span>+</span>
            <span>Tambah Tempat Kost Baru</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold">
                        <th class="py-3 px-4">Foto & Nama Kost</th>
                        <th class="py-3 px-4">Jenis</th>
                        <th class="py-3 px-4">Alamat & Koordinat</th>
                        <th class="py-3 px-4">Unit Kamar</th>
                        <th class="py-3 px-4">Status Verifikasi</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($kosts as $k)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $k->foto_utama }}" class="w-12 h-10 object-cover rounded-lg border border-slate-200">
                                    <div>
                                        <strong class="text-slate-900 block text-xs">{{ $k->nama }}</strong>
                                        <span class="text-[10px] text-blue-600 font-bold">Mulai Rp {{ number_format($k->harga_termurah, 0, ',', '.') }}/bln</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $k->jenis === 'putra' ? 'bg-blue-100 text-blue-800' : ($k->jenis === 'putri' ? 'bg-pink-100 text-pink-800' : 'bg-purple-100 text-purple-800') }}">
                                    {{ $k->jenis }}
                                </span>
                            </td>
                            <td class="py-3 px-4 max-w-xs">
                                <div class="truncate text-slate-800">{{ $k->alamat }}</div>
                                <span class="text-[10px] text-slate-400 font-mono">{{ $k->latitude }}, {{ $k->longitude }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-bold text-slate-900">{{ $k->kamar_count }} Kamar</span>
                                <span class="text-[10px] text-emerald-600 block">({{ $k->kamar_tersedia_count }} tersedia)</span>
                            </td>
                            <td class="py-3 px-4">
                                @if($k->status_verifikasi === 'disetujui')
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">Disetujui</span>
                                @elseif($k->status_verifikasi === 'ditolak')
                                    <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 text-[10px] font-bold">Ditolak</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold">Pending Admin</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right space-x-2">
                                <a href="{{ route('pemilik.kamar.index', ['kost_id' => $k->id]) }}" class="px-2 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded font-semibold text-[11px]">Kamar</a>
                                <a href="{{ route('pemilik.kost.edit', $k->id) }}" class="text-blue-600 hover:underline font-bold">Edit</a>
                                <form action="{{ route('pemilik.kost.destroy', $k->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus tempat kost ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline font-bold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-slate-400">Anda belum mendaftarkan tempat kost.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">
            {{ $kosts->links() }}
        </div>
    </div>

</div>
@endsection

