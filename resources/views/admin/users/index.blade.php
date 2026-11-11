@extends('layouts.admin')

@section('title', 'Kelola Pengguna - Admin KosHub')
@section('page_title', 'Kelola Pengguna & Pemilik Kost')

@section('admin_content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <div>
            <h2 class="text-base font-extrabold text-slate-900">Daftar Pengguna Terdaftar</h2>
            <p class="text-xs text-slate-500">Kelola hak akses pemilik kost dan penyewa, serta fitur blokir/aktifkan akun.</p>
        </div>
        <div>
            <form action="{{ route('admin.users') }}" method="GET" class="text-xs">
                <select name="role" onchange="this.form.submit()" class="px-3 py-2 bg-white border border-slate-200 rounded-xl font-semibold">
                    <option value="">Semua Peran (Role)</option>
                    <option value="pemilik_kost" {{ $role === 'pemilik_kost' ? 'selected' : '' }}>Pemilik Kost</option>
                    <option value="penyewa" {{ $role === 'penyewa' ? 'selected' : '' }}>Penyewa</option>
                    <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Admin Web</option>
                </select>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold">
                        <th class="py-3 px-4">Nama & Email</th>
                        <th class="py-3 px-4">Role</th>
                        <th class="py-3 px-4">No. HP</th>
                        <th class="py-3 px-4">Jumlah Kost Milik</th>
                        <th class="py-3 px-4">Status Akun</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($users as $u)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-4">
                                <strong class="text-slate-900 block">{{ $u->name }}</strong>
                                <span class="text-[10px] text-slate-400">{{ $u->email }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $u->role === 'admin' || $u->role === 'pemilik_web' ? 'bg-purple-100 text-purple-800' : ($u->role === 'pemilik_kost' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800') }}">
                                    {{ str_replace('_', ' ', $u->role) }}
                                </span>
                            </td>
                            <td class="py-3 px-4">{{ $u->no_hp ?? '-' }}</td>
                            <td class="py-3 px-4 font-bold text-slate-900">
                                {{ $u->role === 'pemilik_kost' ? $u->kosts_count . ' Kost' : '-' }}
                            </td>
                            <td class="py-3 px-4">
                                @if($u->status_aktif)
                                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">Aktif</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-800 text-[10px] font-bold">Diblokir</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right">
                                @if($u->id !== Auth::id())
                                    <form action="{{ route('admin.users.toggle', $u->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 rounded-lg text-[11px] font-bold transition {{ $u->status_aktif ? 'bg-rose-50 text-rose-700 hover:bg-rose-100' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                                            {{ $u->status_aktif ? 'Blokir Akun' : 'Aktifkan Akun' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="text-slate-400 text-[10px]">Akun Anda</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-slate-400">Tidak ada pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">
            {{ $users->links() }}
        </div>
    </div>

</div>
@endsection

