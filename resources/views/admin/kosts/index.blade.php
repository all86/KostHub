@extends('layouts.admin')

@section('title', 'Kelola Tempat Kost - Admin')
@section('page_title', 'Kelola Data Tempat Kost (Multi-Kost)')

@section('admin_content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-base font-extrabold text-slate-900">Daftar Tempat Kost The Maliques'</h2>
            <p class="text-xs text-slate-500">Kelola properti/cabang tempat kost yang ditampilkan pada website.</p>
        </div>
        <a href="{{ route('admin.kosts.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-sm transition">
            + Tambah Tempat Kost Baru
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold">
                        <th class="py-3 px-4">Foto & Nama Tempat Kost</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Kota / Lokasi</th>
                        <th class="py-3 px-4">Jumlah Kamar</th>
                        <th class="py-3 px-4">Harga Mulai</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($kosts as $k)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $k->thumbnail }}" class="w-12 h-10 object-cover rounded-lg">
                                    <div>
                                        <strong class="text-slate-900 block">{{ $k->name }}</strong>
                                        <span class="text-[10px] text-slate-400 truncate max-w-xs block">{{ $k->address }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $k->gender_type === 'Putra' ? 'bg-blue-100 text-blue-800' : ($k->gender_type === 'Putri' ? 'bg-pink-100 text-pink-800' : 'bg-purple-100 text-purple-800') }}">
                                    {{ $k->gender_type }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-medium">{{ $k->city }}</td>
                            <td class="py-3 px-4">
                                <span class="font-bold text-slate-900">{{ $k->rooms_count }} Kamar</span>
                                <span class="text-[10px] text-emerald-600 block">({{ $k->available_rooms_count }} tersedia)</span>
                            </td>
                            <td class="py-3 px-4 font-bold text-blue-600">
                                Rp {{ number_format($k->starting_price, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-right space-x-2">
                                <a href="{{ route('admin.rooms', ['kost_id' => $k->id]) }}" class="px-2 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded font-semibold text-[11px]">Kamar</a>
                                <a href="{{ route('admin.kosts.edit', $k->id) }}" class="text-blue-600 hover:underline font-bold">Edit</a>
                                <form action="{{ route('admin.kosts.destroy', $k->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus tempat kost ini beserta seluruh kamarnya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline font-bold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-slate-400">Belum ada tempat kost.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

