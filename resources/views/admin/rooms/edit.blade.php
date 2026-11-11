@extends('layouts.admin')

@section('title', 'Edit Kamar - Admin')
@section('page_title', 'Edit Unit Kamar: ' . $room->room_number)

@section('admin_content')
<div class="max-w-2xl bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-6" x-data="{
    fotoPreview: null,
    async previewFoto(e) {
        const file = e.target.files[0];
        if (!file) {
            this.fotoPreview = null;
            return;
        }
        this.fotoPreview = URL.createObjectURL(file);
        if (file.size > 1024 * 1024 && window.compressImage) {
            try {
                const compressed = await window.compressImage(file, 1600, 0.85);
                const dt = new DataTransfer();
                dt.items.add(compressed);
                e.target.files = dt.files;
                this.fotoPreview = URL.createObjectURL(compressed);
            } catch (err) {}
        }
    }
}">
    <form action="{{ route('admin.rooms.update', $room->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-bold text-slate-700 mb-1">Milik Tempat Kost Mana?</label>
            <select name="kost_id" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none">
                @foreach($kosts as $k)
                    <option value="{{ $k->id }}" {{ $room->kost_id == $k->id ? 'selected' : '' }}>
                        {{ $k->name }} ({{ $k->city }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-bold text-slate-700 mb-1">Nomor / Identitas Kamar</label>
                <input type="text" name="room_number" value="{{ old('room_number', $room->room_number) }}" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none">
                @error('room_number') <span class="text-rose-600 text-[11px] font-semibold">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">Tipe Kamar</label>
                <input type="text" name="type_name" value="{{ old('type_name', $room->type_name) }}" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none">
                @error('type_name') <span class="text-rose-600 text-[11px] font-semibold">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-bold text-slate-700 mb-1">Harga Sewa / Bulan (Rp)</label>
                <input type="number" name="price_per_month" value="{{ old('price_per_month', $room->price_per_month) }}" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none">
                @error('price_per_month') <span class="text-rose-600 text-[11px] font-semibold">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">Ukuran Kamar</label>
                <input type="text" name="size" value="{{ old('size', $room->size) }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-bold text-slate-700 mb-1">Status Ketersediaan</label>
                <select name="status" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none">
                    <option value="tersedia" {{ $room->status === 'tersedia' ? 'selected' : '' }}>Tersedia (Bisa Disewa)</option>
                    <option value="terisi" {{ $room->status === 'terisi' ? 'selected' : '' }}>Terisi (Tidak Bisa Disewa)</option>
                    <option value="perbaikan" {{ $room->status === 'perbaikan' ? 'selected' : '' }}>Dalam Perbaikan</option>
                </select>
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">Unggah Foto Kamar</label>
                <input type="file" name="image" accept="image/jpeg,image/png,image/jpg,image/webp" @change="previewFoto($event)" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl font-medium file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                <span class="text-[10px] text-slate-400 mt-1 block">Biarkan kosong jika tidak ingin mengubah foto saat ini.</span>
                @error('image') <span class="text-rose-600 text-[11px] font-semibold">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Pratinjau Foto Kamar -->
        <div class="p-3 bg-slate-50 rounded-2xl border border-slate-200 flex items-center gap-4">
            <img :src="fotoPreview || '{{ $room->image }}'" class="w-24 h-18 object-cover rounded-xl border border-slate-300 shadow-xs">
            <div class="text-xs">
                <span class="font-bold text-slate-800 block" x-text="fotoPreview ? 'Pratinjau Foto Baru yang Dipilih' : 'Foto Kamar Saat Ini'"></span>
                <span class="text-slate-500 text-[11px]" x-text="fotoPreview ? 'Foto baru ini akan menggantikan foto lama setelah disimpan.' : 'Foto kamar yang saat ini aktif.'"></span>
            </div>
        </div>

        <div>
            <label class="block font-bold text-slate-700 mb-1">Fasilitas Khusus Kamar</label>
            <input type="text" name="facilities" value="{{ old('facilities', $room->facilities) }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none">
        </div>

        <div class="pt-4 flex gap-3">
            <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-xs transition">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.rooms') }}" class="px-5 py-2.5 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection

