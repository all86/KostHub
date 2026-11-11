@extends('layouts.pemilik')

@section('title', 'Edit Unit Kamar - KosHub')
@section('page_title', 'Edit Unit Kamar')

@section('pemilik_content')
<div class="max-w-2xl bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-6" x-data="{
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
    <form action="{{ route('pemilik.kamar.update', $kamar->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-bold text-slate-700 mb-1">Tempat Kost</label>
            <select name="kost_id" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                @foreach($kosts as $k)
                    <option value="{{ $k->id }}" {{ $kamar->kost_id == $k->id ? 'selected' : '' }}>
                        {{ $k->nama }} ({{ $k->alamat }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-bold text-slate-700 mb-1">Nomor / Kode Kamar</label>
                <input type="text" name="nomor_kamar" value="{{ old('nomor_kamar', $kamar->nomor_kamar) }}" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                @error('nomor_kamar') <span class="text-rose-600 text-[11px] font-semibold">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">Tipe Kamar</label>
                <input type="text" name="tipe" value="{{ old('tipe', $kamar->tipe) }}" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                @error('tipe') <span class="text-rose-600 text-[11px] font-semibold">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-bold text-slate-700 mb-1">Harga Sewa / Bulan (Rp)</label>
                <input type="number" name="harga_bulanan" value="{{ old('harga_bulanan', $kamar->harga_bulanan) }}" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                @error('harga_bulanan') <span class="text-rose-600 text-[11px] font-semibold">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">Ukuran Kamar</label>
                <input type="text" name="ukuran" value="{{ old('ukuran', $kamar->ukuran) }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-bold text-slate-700 mb-1">Status Ketersediaan</label>
                <select name="status" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                    <option value="tersedia" {{ $kamar->status === 'tersedia' ? 'selected' : '' }}>Tersedia (Bisa Disewa)</option>
                    <option value="terisi" {{ $kamar->status === 'terisi' ? 'selected' : '' }}>Terisi (Tidak Tersedia)</option>
                    <option value="pemeliharaan" {{ $kamar->status === 'pemeliharaan' ? 'selected' : '' }}>Dalam Pemeliharaan</option>
                </select>
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">Unggah Foto Kamar</label>
                <input type="file" name="foto" accept="image/jpeg,image/png,image/jpg,image/webp" @change="previewFoto($event)" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl font-medium file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                <span class="text-[10px] text-slate-400 mt-1 block">Biarkan kosong jika tidak ingin mengganti foto saat ini.</span>
                @error('foto') <span class="text-rose-600 text-[11px] font-semibold">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Pratinjau Foto Kamar Saat Ini / Foto Baru -->
        <div class="p-3 bg-slate-50 rounded-2xl border border-slate-200 flex items-center gap-4">
            <img :src="fotoPreview || '{{ $kamar->foto }}'" class="w-24 h-18 object-cover rounded-xl border border-slate-300 shadow-xs">
            <div class="text-xs">
                <span class="font-bold text-slate-800 block" x-text="fotoPreview ? 'Pratinjau Foto Baru yang Dipilih' : 'Foto Kamar Saat Ini'"></span>
                <span class="text-slate-500 text-[11px]" x-text="fotoPreview ? 'Foto baru ini akan menggantikan foto lama setelah Anda menyimpan.' : 'Foto kamar yang sedang aktif di website.'"></span>
            </div>
        </div>

        <div>
            <label class="block font-bold text-slate-700 mb-1">Fasilitas Khusus Kamar</label>
            <input type="text" name="fasilitas" value="{{ old('fasilitas', $kamar->fasilitas) }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-medium">
        </div>

        <div class="pt-4 flex gap-3">
            <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-xs transition">
                Simpan Perubahan
            </button>
            <a href="{{ route('pemilik.kamar.index') }}" class="px-5 py-2.5 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection

