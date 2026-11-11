@extends('layouts.admin')

@section('title', 'Edit Tempat Kost - Admin')
@section('page_title', 'Edit Tempat Kost: ' . $kost->name)

@section('admin_content')
<div class="max-w-2xl bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-6">
    <form action="{{ route('admin.kosts.update', $kost->id) }}" method="POST" class="space-y-4 text-xs">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-bold text-slate-700 mb-1">Nama Tempat Kost</label>
            <input type="text" name="name" value="{{ $kost->name }}" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block font-bold text-slate-700 mb-1">Kategori Gender</label>
                <select name="gender_type" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none">
                    <option value="Campur" {{ $kost->gender_type === 'Campur' ? 'selected' : '' }}>Campur</option>
                    <option value="Putra" {{ $kost->gender_type === 'Putra' ? 'selected' : '' }}>Khusus Putra</option>
                    <option value="Putri" {{ $kost->gender_type === 'Putri' ? 'selected' : '' }}>Khusus Putri</option>
                </select>
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">Kota / Kawasan Kampus</label>
                <input type="text" name="city" value="{{ $kost->city }}" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none">
            </div>
        </div>

        <div>
            <label class="block font-bold text-slate-700 mb-1">Alamat Lengkap</label>
            <textarea name="address" rows="2" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none">{{ $kost->address }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block font-bold text-slate-700 mb-1">Harga Mulai (Rp)</label>
                <input type="number" name="starting_price" value="{{ $kost->starting_price }}" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none">
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">URL Foto Thumbnail</label>
                <input type="url" name="thumbnail" value="{{ $kost->thumbnail }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none">
            </div>
        </div>

        <div>
            <label class="block font-bold text-slate-700 mb-1">Fasilitas Bersama (Pisahkan dengan koma)</label>
            <input type="text" name="facilities" value="{{ $kost->facilities }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none">
        </div>

        <div class="pt-4 flex gap-3">
            <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-xs transition">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.kosts') }}" class="px-5 py-2.5 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection

