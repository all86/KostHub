@extends('layouts.pemilik')

@section('title', 'Kelola Kamar Kos - KosHub')
@section('page_title', 'Kelola Unit Kamar Kos')

@section('pemilik_content')
<div class="space-y-6">

    <!-- Sub Nav Tab: Unit Kamar & Properti Kost -->
    <div class="flex items-center gap-2 border-b border-slate-200 pb-3 text-xs font-bold">
        <a href="{{ route('pemilik.kamar.index') }}" class="px-3.5 py-2 rounded-xl bg-blue-600 text-white shadow-xs">
            🛏️ Daftar Unit Kamar
        </a>
        <a href="{{ route('pemilik.kost.index') }}" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition">
            🏢 Kelola Properti Kost
        </a>
    </div>

    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <div>
            <h2 class="text-base font-extrabold text-slate-900">Daftar Kamar</h2>
            <p class="text-xs text-slate-500">Atur ketersediaan (Tersedia / Terisi / Pemeliharaan) dan harga sewa per bulan.</p>
        </div>
        <div class="flex items-center gap-2">
            <!-- Filter by kost -->
            <form action="{{ route('pemilik.kamar.index') }}" method="GET" class="inline-block">
                <select name="kost_id" onchange="this.form.submit()" class="text-xs font-semibold px-3 py-2 bg-white border border-slate-200 rounded-xl focus:outline-none">
                    <option value="">Semua Tempat Kost Saya</option>
                    @foreach($kosts as $k)
                        <option value="{{ $k->id }}" {{ $kostId == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                    @endforeach
                </select>
            </form>
            <a href="{{ route('pemilik.kamar.create', ['kost_id' => $kostId]) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-sm transition">
                + Tambah Kamar Baru
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold">
                        <th class="py-3 px-4">Tempat Kost</th>
                        <th class="py-3 px-4">Nomor & Tipe Kamar</th>
                        <th class="py-3 px-4">Ukuran</th>
                        <th class="py-3 px-4">Harga / Bulan</th>
                        <th class="py-3 px-4">Status Ketersediaan</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($kamars as $r)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-4 font-semibold text-slate-900">
                                {{ $r->kost->nama }}
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2.5">
                                    <img src="{{ $r->foto }}" alt="Kamar {{ $r->nomor_kamar }}" class="w-10 h-10 object-cover rounded-lg border border-slate-200 shrink-0">
                                    <div>
                                        <strong class="text-blue-600 block text-xs">Kamar {{ $r->nomor_kamar }}</strong>
                                        <span class="text-[10px] text-slate-400">{{ $r->tipe }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4">{{ $r->ukuran }}</td>
                            <td class="py-3 px-4 font-bold text-slate-900">
                                Rp {{ number_format($r->harga_bulanan, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4">
                                <form action="{{ route('pemilik.kamar.toggle', $r->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" title="Klik untuk beralih status ketersediaan" class="px-2.5 py-1 rounded-full text-[10px] font-bold cursor-pointer transition {{ $r->status === 'tersedia' ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-rose-100 text-rose-800 hover:bg-rose-200' }}">
                                        {{ $r->status === 'tersedia' ? '● Tersedia (Klik Ubah)' : '✖ Terisi (Klik Ubah)' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3 px-4 text-right space-x-2">
                                <a href="{{ route('pemilik.kamar.edit', $r->id) }}" class="text-blue-600 hover:underline font-bold">Edit</a>
                                <form action="{{ route('pemilik.kamar.destroy', $r->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus unit kamar ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline font-bold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-slate-400">Belum ada unit kamar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">
            {{ $kamars->links() }}
        </div>
    </div>

</div>
@endsection

