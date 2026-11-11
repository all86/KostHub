@extends('layouts.pemilik')

@section('title', 'Tambah Tempat Kost Baru - KosHub')
@section('page_title', 'Tambah Tempat Kost Baru')

@section('pemilik_content')
<div class="max-w-4xl bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-6">
    
    <form action="{{ route('pemilik.kost.store') }}" method="POST" class="space-y-6 text-xs" x-data="kostFormMap()">
        @csrf

        <div class="space-y-4">
            <h3 class="font-bold text-slate-900 text-sm border-b border-slate-100 pb-2">Informasi Umum Properti</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Nama Tempat Kost</label>
                    <input type="text" name="nama" required placeholder="Cth: Kost Graha Pogung Asri" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Jenis Kos</label>
                    <select name="jenis" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                        <option value="campur">Campur</option>
                        <option value="putra">Khusus Putra</option>
                        <option value="putri">Khusus Putri</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Alamat Lengkap</label>
                <textarea name="alamat" rows="2" required placeholder="Jl. Pogung Baru No. 12, Sleman..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-medium"></textarea>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Deskripsi & Peraturan Kost</label>
                <textarea name="deskripsi" rows="3" placeholder="Jelaskan kenyamanan, jam malam gerbang, dan akses lingkungan..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-medium"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Fasilitas Bersama (Pisahkan dengan koma)</label>
                    <input type="text" name="fasilitas" placeholder="Wi-Fi, Parkir Mobil, CCTV, Dapur Bersama" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-medium">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">URL Foto Utama</label>
                    <input type="url" name="foto_utama" placeholder="https://images.unsplash.com/..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-medium">
                </div>
            </div>
        </div>

        <!-- FITUR PIN LOKASI DI PETA (LEAFLET INTERAKTIF) -->
        <div class="space-y-3 pt-4 border-t border-slate-100">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 text-sm">Pin Lokasi di Peta (Latitude & Longitude)</h3>
                    <p class="text-slate-500 text-[11px]">Geser atau klik peta untuk menentukan titik koordinat lokasi kos Anda secara akurat.</p>
                </div>
                <span class="text-[10px] text-blue-600 font-bold bg-blue-50 px-2 py-1 rounded">Leaflet Map Pin</span>
            </div>

            <!-- Peta Leaflet Picker -->
            <div id="pickerMap" class="w-full h-72 rounded-2xl overflow-hidden border border-slate-200 shadow-inner"></div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Latitude</label>
                    <input type="text" name="latitude" id="latInput" x-model="lat" required readonly class="w-full px-3.5 py-2 bg-slate-100 border border-slate-200 rounded-xl font-mono font-bold text-slate-700">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Longitude</label>
                    <input type="text" name="longitude" id="lngInput" x-model="lng" required readonly class="w-full px-3.5 py-2 bg-slate-100 border border-slate-200 rounded-xl font-mono font-bold text-slate-700">
                </div>
            </div>
        </div>

        <div class="pt-4 flex gap-3">
            <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-xs transition">
                Simpan Tempat Kost
            </button>
            <a href="{{ route('pemilik.kost.index') }}" class="px-5 py-2.5 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50">
                Batal
            </a>
        </div>
    </form>

</div>

<script>
function kostFormMap() {
    return {
        lat: 1.483600,
        lng: 102.132400,
        init() {
            const map = L.map('pickerMap').setView([this.lat, this.lng], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);

            let marker = L.marker([this.lat, this.lng], { draggable: true }).addTo(map);

            marker.on('dragend', (e) => {
                const pos = marker.getLatLng();
                this.lat = pos.lat.toFixed(7);
                this.lng = pos.lng.toFixed(7);
            });

            map.on('click', (e) => {
                marker.setLatLng(e.latlng);
                this.lat = e.latlng.lat.toFixed(7);
                this.lng = e.latlng.lng.toFixed(7);
            });
        }
    };
}
</script>
@endsection

