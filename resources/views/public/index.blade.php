@extends('layouts.app')

@section('title', 'KosHub - Cari & Sewa Kamar Kos Berdasarkan Radius Terdekat')

@section('content')
<div x-data="koshubMap()" x-init="initMap()">

    <!-- Hero Section dengan Pencarian & Radius Jarak -->
    <section class="relative bg-gradient-to-b from-blue-900 via-slate-900 to-slate-900 text-white py-14 sm:py-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto text-center space-y-6">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-blue-500/20 border border-blue-400/30 text-blue-200 text-xs font-semibold backdrop-blur-sm">
                <span>📍</span> Pencarian Kos Berdasarkan Radius Jarak Nyata (Haversine Formula)
            </div>

            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                Temukan Kost, <span class="text-blue-400">Temukan Kenyamanan</span>
            </h1>
            <p class="text-sm sm:text-base text-slate-300 max-w-2xl mx-auto font-normal">
                Pilih kampus atau gunakan lokasi GPS Anda saat ini untuk melihat kamar kos dalam radius 500m hingga 10km secara real-time.
            </p>

            <!-- Box Pencarian & Filter Radius -->
            <div class="bg-white p-4 sm:p-5 rounded-3xl shadow-2xl text-slate-800 text-left border border-slate-100 max-w-4xl mx-auto mt-6">
                <form action="{{ route('home') }}" method="GET" id="searchForm" class="space-y-4 text-xs">
                    
                    <!-- Hidden input koordinat acuan -->
                    <input type="hidden" name="lat" id="formLat" value="{{ $lat }}">
                    <input type="hidden" name="lng" id="formLng" value="{{ $lng }}">

                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                        <!-- Keyword input -->
                        <div class="sm:col-span-5">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Cari Nama Kos / Jalan</label>
                            <input type="text" name="search" value="{{ $search }}" placeholder="Cth: Pogung, Kaliurang, Seturan..." class="w-full font-semibold px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <!-- Pilihan Radius Jarak -->
                        <div class="sm:col-span-4">
                            <label class="block text-[10px] font-bold text-blue-600 uppercase tracking-wider mb-1 flex items-center justify-between">
                                <span>Radius Jarak Maksimal</span>
                                <span class="text-[9px] text-slate-400">Rumus Haversine</span>
                            </label>
                            <select name="radius" onchange="this.form.submit()" class="w-full font-bold px-3 py-2 bg-blue-50/50 border border-blue-200 text-blue-900 rounded-xl focus:outline-none">
                                <option value="semua" {{ $radius === 'semua' || empty($radius) ? 'selected' : '' }}>Semua Jarak</option>
                                <option value="0.5" {{ $radius == '0.5' ? 'selected' : '' }}>Maksimal 500 Meter (&le; 500 m)</option>
                                <option value="1" {{ $radius == '1' ? 'selected' : '' }}>Maksimal 1 Kilometer (&le; 1 km)</option>
                                <option value="2" {{ $radius == '2' ? 'selected' : '' }}>Maksimal 2 Kilometer (&le; 2 km)</option>
                                <option value="3" {{ $radius == '3' ? 'selected' : '' }}>Maksimal 3 Kilometer (&le; 3 km)</option>
                                <option value="5" {{ $radius == '5' ? 'selected' : '' }}>Maksimal 5 Kilometer (&le; 5 km)</option>
                                <option value="10" {{ $radius == '10' ? 'selected' : '' }}>Maksimal 10 Kilometer (&le; 10 km)</option>
                            </select>
                        </div>

                        <!-- Tombol Cari -->
                        <div class="sm:col-span-3 flex items-end">
                            <button type="submit" class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-md shadow-blue-600/20 transition flex items-center justify-center gap-1.5">
                                <span>Terapkan Filter</span>
                                <span>&rarr;</span>
                            </button>
                        </div>
                    </div>

                    <!-- 3 Metode Menentukan Titik Acuan Lokasi -->
                    <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs">
                        <div class="flex items-center gap-2">
                            <span class="text-slate-400 text-[11px] font-medium">Titik Acuan Sekarang:</span>
                            <span class="px-2.5 py-1 bg-slate-100 text-slate-800 rounded-lg font-bold text-[11px]" id="labelLandmark">
                                {{ $landmark ?? 'Pusat Kota Bengkalis' }}
                            </span>
                            @if($autoDetect)
                            <span class="text-[10px] text-emerald-600 font-medium" id="gpsStatus">📡 Mendeteksi GPS...</span>
                            @endif
                        </div>

                        <!-- Tombol Lokasi Saya & Quick Landmarks -->
                        <div class="flex flex-wrap items-center gap-1.5">
                            <button type="button" @click="getMyLocation()" class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 rounded-lg font-bold flex items-center gap-1.5 transition">
                                <span>📍</span>
                                <span>Gunakan Lokasi Saya (GPS)</span>
                            </button>

                            <button type="button" @click="setPoint(1.483600, 102.132400, 'Pusat Kota Bengkalis')" class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 rounded-lg font-semibold text-slate-700">
                                Kota Bengkalis
                            </button>
                            <button type="button" @click="setPoint(1.487200, 102.140800, 'Pelabuhan Bengkalis')" class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 rounded-lg font-semibold text-slate-700">
                                Pelabuhan
                            </button>
                            <button type="button" @click="setPoint(1.485000, 102.128500, 'RSUD Bengkalis')" class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 rounded-lg font-semibold text-slate-700">
                                RSUD
                            </button>
                            <button type="button" @click="setPoint(1.490200, 102.135700, 'Pasar Bengkalis')" class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 rounded-lg font-semibold text-slate-700">
                                Pasar
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </section>

    <!-- SECTION PETA & RADIUS INTERAKTIF (LEAFLET + OPENSTREETMAP) -->
    <section id="peta-section" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 relative z-20">
        <div class="bg-white rounded-3xl p-4 sm:p-6 border border-slate-200 shadow-xl space-y-4">
            <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-2">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                        <span>🗺️</span>
                        <span>Peta Sebaran Kos & Lingkaran Radius</span>
                    </h2>
                    <p class="text-xs text-slate-500">Klik sembarang titik pada peta untuk mengubah titik acuan Anda.</p>
                </div>
                <div class="flex items-center gap-3 text-xs">
                    <span class="flex items-center gap-1 text-blue-700 font-bold">
                        <span class="w-3 h-3 rounded-full bg-blue-600"></span> Marker Kos
                    </span>
                    <span class="flex items-center gap-1 text-emerald-700 font-bold">
                        <span class="w-3 h-3 rounded-full bg-emerald-500"></span> Titik Acuan Anda
                    </span>
                </div>
            </div>

            <!-- Container Peta Leaflet -->
            <div id="leafletMap" class="w-full h-80 sm:h-96 rounded-2xl overflow-hidden border border-slate-200 shadow-inner"></div>
        </div>
    </section>

    <!-- SECTION DAFTAR KARTU KOST -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
        
        <!-- Baris Pengurutan & Ringkasan Hasil -->
        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 border-b border-slate-200 pb-4">
            <div>
                <span class="text-xs font-bold text-blue-600 uppercase tracking-wider">Hasil Pencarian</span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">
                    Daftar Kamar Kos Ditemukan ({{ $kosts->total() }})
                </h2>
                @if($radius && $radius !== 'semua')
                    <p class="text-xs text-slate-500 mt-0.5">
                        Menampilkan kos dalam jangkauan <strong>&le; {{ $radius }} km</strong> dari titik acuan Anda.
                    </p>
                @endif
            </div>

            <!-- Sorting Dropdown -->
            <div class="flex items-center gap-2 text-xs">
                <span class="text-slate-500 font-medium">Urutkan:</span>
                <select onchange="updateSort(this.value)" class="px-3 py-1.5 bg-white border border-slate-200 rounded-xl font-bold text-slate-800 focus:outline-none">
                    <option value="terdekat" {{ $sort === 'terdekat' ? 'selected' : '' }}>Jarak Terdekat</option>
                    <option value="termurah" {{ $sort === 'termurah' ? 'selected' : '' }}>Harga Termurah</option>
                    <option value="terbaru" {{ $sort === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                </select>
            </div>
        </div>

        <!-- Grid Kartu Kos -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($kosts as $k)
                <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col group" data-kost-lat="{{ $k->latitude }}" data-kost-lng="{{ $k->longitude }}">
                    
                    <!-- Thumbnail & Jarak Badge -->
                    <div class="relative h-56 bg-slate-100 overflow-hidden">
                        <img src="{{ $k->foto_utama ?? 'https://images.unsplash.com/photo-1555854877-bab0e564b8d5?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $k->nama }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent"></div>

                        <!-- Badge Jenis Kelamin -->
                        <div class="absolute top-3 left-3">
                            <span class="px-2.5 py-1 bg-white/95 backdrop-blur-md text-slate-900 text-[10px] font-extrabold rounded-lg shadow-sm">
                                Kos {{ ucfirst($k->jenis) }}
                            </span>
                        </div>

                        <!-- BADGE JARAK RADIUS NYATA -->
                        @if(isset($k->distance))
                            <div class="absolute top-3 right-3">
                                <span class="px-3 py-1 bg-blue-600/95 backdrop-blur-md text-white text-[11px] font-extrabold rounded-lg shadow-sm flex items-center gap-1">
                                    <span>📍</span>
                                    <span class="distance-label">
                                        @if($k->distance < 1)
                                            {{ round($k->distance * 1000) }} m dari Anda
                                        @else
                                            {{ number_format($k->distance, 1) }} km dari Anda
                                        @endif
                                    </span>
                                </span>
                            </div>
                        @endif

                        <!-- Sisa Kamar Tersedia -->
                        <div class="absolute bottom-3 left-3">
                            @php $avail = $k->kamarTersedia->count(); @endphp
                            @if($avail > 0)
                                <span class="px-2.5 py-1 bg-emerald-500 text-white text-[10px] font-bold rounded-lg shadow-sm">
                                    ● Sisa {{ $avail }} Kamar Tersedia
                                </span>
                            @else
                                <span class="px-2.5 py-1 bg-rose-500 text-white text-[10px] font-bold rounded-lg shadow-sm">
                                    Kamar Penuh
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Informasi Detail Kartu -->
                    <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                        <div>
                            <h3 class="font-extrabold text-slate-900 text-base group-hover:text-blue-600 transition leading-snug">
                                <a href="{{ route('kost.detail', $k->slug) }}">{{ $k->nama }}</a>
                            </h3>
                            <p class="text-xs text-slate-500 mt-1 line-clamp-1">{{ $k->alamat }}</p>

                            <!-- Fasilitas Ringkas -->
                            <div class="mt-4 pt-3 border-t border-slate-100">
                                <div class="flex flex-wrap gap-1">
                                    @foreach(array_slice(explode(',', $k->fasilitas), 0, 3) as $fac)
                                        <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-medium">{{ trim($fac) }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] text-slate-400 block font-semibold">Harga Sewa Mulai</span>
                                <div class="text-base font-black text-blue-600">
                                    Rp {{ number_format($k->harga_termurah, 0, ',', '.') }}
                                    <span class="text-[10px] font-normal text-slate-400">/bln</span>
                                </div>
                            </div>

                            <a href="{{ route('kost.detail', $k->slug) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-sm shadow-blue-600/20 transition">
                                Lihat Kamar &rarr;
                            </a>
                        </div>
                    </div>

                </div>
            @empty
                <div class="col-span-3 text-center py-16 bg-white rounded-3xl border border-slate-200 space-y-3">
                    <div class="text-3xl">🔍</div>
                    <h3 class="font-bold text-slate-800 text-base">Tidak ada kos dalam radius ini</h3>
                    <p class="text-xs text-slate-500 max-w-md mx-auto">
                        Coba perbesar radius jarak menjadi 5 km atau 10 km, atau ubah kata kunci pencarian Anda.
                    </p>
                    <a href="{{ route('home', ['radius' => 'semua']) }}" class="inline-block px-4 py-2 bg-blue-600 text-white text-xs font-bold rounded-xl">
                        Lihat Semua Kost
                    </a>
                </div>
            @endforelse
        </div>

        <div class="pt-6">
            {{ $kosts->links() }}
        </div>

    </section>

    <!-- CARA KERJA SECTION -->
    <section id="cara-kerja" class="bg-blue-50/60 py-16 px-4 sm:px-6 lg:px-8 border-y border-blue-100">
        <div class="max-w-7xl mx-auto">
            <div class="text-center max-w-xl mx-auto mb-12 space-y-2">
                <span class="text-xs font-bold text-blue-600 uppercase tracking-wider">Langkah Sederhana</span>
                <h2 class="text-2xl font-extrabold text-slate-900">Cara Sewa Kos di KosHub</h2>
                <p class="text-xs sm:text-sm text-slate-500">Seluruh proses sewa terintegrasi dengan verifikasi KTP demi keamanan kedua belah pihak.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-6 text-center text-xs">
                <div class="bg-white p-6 rounded-2xl border border-blue-100 shadow-xs space-y-2">
                    <div class="w-10 h-10 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center mx-auto text-sm">1</div>
                    <h3 class="font-bold text-sm text-slate-900">Tentukan Lokasi & Radius</h3>
                    <p class="text-slate-500">Pilih kampus atau gunakan lokasi GPS Anda untuk memfilter kos terdekat.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-blue-100 shadow-xs space-y-2">
                    <div class="w-10 h-10 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center mx-auto text-sm">2</div>
                    <h3 class="font-bold text-sm text-slate-900">Verifikasi KTP</h3>
                    <p class="text-slate-500">Unggah foto KTP Anda sekali saja di Dashboard Pengguna. NIK Anda terenkripsi aman.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-blue-100 shadow-xs space-y-2">
                    <div class="w-10 h-10 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center mx-auto text-sm">3</div>
                    <h3 class="font-bold text-sm text-slate-900">Pilih Kamar & Ajukan</h3>
                    <p class="text-slate-500">Pilih kamar yang tersedia dan kirim permohonan sewa ke pemilik kos.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-blue-100 shadow-xs space-y-2">
                    <div class="w-10 h-10 rounded-full bg-emerald-600 text-white font-bold flex items-center justify-center mx-auto text-sm">4</div>
                    <h3 class="font-bold text-sm text-slate-900">Bayar & Check-in</h3>
                    <p class="text-slate-500">Setelah disetujui, unggah bukti bayar dan peroleh tiket check-in digital resmi.</p>
                </div>
            </div>
        </div>
    </section>

</div>

<!-- Alpine & Leaflet Script Logic -->
<script>
function koshubMap() {
    return {
        map: null,
        circle: null,
        userMarker: null,
        userLat: {{ $lat }},
        userLng: {{ $lng }},
        radiusKm: {{ $radius && $radius !== 'semua' ? (float) $radius : 0 }},
        kostList: @json($mapData),
        autoDetect: {{ $autoDetect ? 'true' : 'false' }},

        initMap() {
            // Inisialisasi peta Leaflet
            this.map = L.map('leafletMap').setView([this.userLat, this.userLng], 14);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(this.map);

            // Marker Titik Acuan Pengguna
            this.updateUserMarker();

            // Render Marker Kos
            this.renderKostMarkers();

            // Klik di peta untuk mengubah titik acuan
            this.map.on('click', (e) => {
                this.setPoint(e.latlng.lat, e.latlng.lng, 'Titik Pilihan Peta');
            });

            // Auto-detect lokasi GPS saat pertama kali buka (belum ada lat/lng)
            if (this.autoDetect && navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;

                        // Update peta secara real-time tanpa submit form
                        this.userLat = lat;
                        this.userLng = lng;
                        document.getElementById('formLat').value = lat;
                        document.getElementById('formLng').value = lng;
                        document.getElementById('labelLandmark').innerText = 'Lokasi Anda (GPS)';

                        const gpsEl = document.getElementById('gpsStatus');
                        if (gpsEl) gpsEl.innerHTML = '✅ Lokasi terdeteksi';

                        // Pindahkan peta ke lokasi user
                        this.map.setView([lat, lng], 14);
                        this.updateUserMarker();

                        // Hitung ulang jarak di tampilan kartu kost
                        this.recalcDistances(lat, lng);
                    },
                    (error) => {
                        const gpsEl = document.getElementById('gpsStatus');
                        if (gpsEl) gpsEl.innerHTML = '⚠️ GPS ditolak, pakai default';
                    },
                    { enableHighAccuracy: true, timeout: 8000 }
                );
            }
        },

        recalcDistances(lat, lng) {
            // Hitung ulang jarak setiap kartu kost menggunakan Haversine di JS
            document.querySelectorAll('[data-kost-lat]').forEach(card => {
                const kLat = parseFloat(card.dataset.kostLat);
                const kLng = parseFloat(card.dataset.kostLng);
                const dist = this.haversine(lat, lng, kLat, kLng);
                const label = card.querySelector('.distance-label');
                if (label) {
                    label.textContent = dist < 1
                        ? Math.round(dist * 1000) + ' m dari Anda'
                        : dist.toFixed(1) + ' km dari Anda';
                }
            });
        },

        haversine(lat1, lng1, lat2, lng2) {
            const R = 6371; // km
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLng = (lng2 - lng1) * Math.PI / 180;
            const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                      Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                      Math.sin(dLng/2) * Math.sin(dLng/2);
            return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        },

        updateUserMarker() {
            if (this.userMarker) this.map.removeLayer(this.userMarker);
            if (this.circle) this.map.removeLayer(this.circle);

            // Icon kustom untuk user
            const userIcon = L.divIcon({
                className: 'custom-div-icon',
                html: `<div style="background-color:#10b981; width:20px; height:20px; border-radius:50%; border:3px solid white; box-shadow:0 0 8px rgba(0,0,0,0.4);"></div>`,
                iconSize: [20, 20],
                iconAnchor: [10, 10]
            });

            this.userMarker = L.marker([this.userLat, this.userLng], { icon: userIcon })
                .addTo(this.map)
                .bindPopup('<strong>Titik Acuan Anda</strong>')
                .openPopup();

            // Buat lingkaran radius jika ada radius yang dipilih
            if (this.radiusKm > 0) {
                this.circle = L.circle([this.userLat, this.userLng], {
                    color: '#2563eb',
                    fillColor: '#3b82f6',
                    fillOpacity: 0.12,
                    radius: this.radiusKm * 1000 // meter
                }).addTo(this.map);

                this.map.fitBounds(this.circle.getBounds());
            }
        },

        renderKostMarkers() {
            this.kostList.forEach(k => {
                const kostIcon = L.divIcon({
                    className: 'kost-icon',
                    html: `<div style="background-color:#2563eb; color:white; font-size:10px; font-weight:bold; padding:3px 7px; border-radius:8px; border:2px solid white; box-shadow:0 2px 6px rgba(0,0,0,0.3); text-align:center;">${k.harga}</div>`,
                    iconSize: [80, 24],
                    iconAnchor: [40, 24]
                });

                const popupHtml = `
                    <div style="width:200px; font-family:'Plus Jakarta Sans',sans-serif;">
                        <img src="${k.foto}" style="width:100%; height:90px; object-fit:cover; border-radius:10px; margin-bottom:6px;">
                        <strong style="font-size:12px; display:block; color:#0f172a;">${k.nama}</strong>
                        <span style="font-size:10px; color:#64748b;">${k.alamat}</span>
                        <div style="margin-top:6px; display:flex; justify-content:space-between; align-items:center;">
                            <span style="font-size:11px; font-weight:bold; color:#2563eb;">${k.harga}/bln</span>
                            <a href="${k.url}" style="font-size:10px; font-weight:bold; background:#2563eb; color:white; padding:3px 8px; border-radius:6px; text-decoration:none;">Detail</a>
                        </div>
                    </div>
                `;

                L.marker([k.lat, k.lng], { icon: kostIcon })
                    .addTo(this.map)
                    .bindPopup(popupHtml);
            });
        },

        setPoint(lat, lng, name) {
            this.userLat = lat;
            this.userLng = lng;
            document.getElementById('formLat').value = lat;
            document.getElementById('formLng').value = lng;
            document.getElementById('labelLandmark').innerText = name;
            document.getElementById('searchForm').submit();
        },

        getMyLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        this.setPoint(position.coords.latitude, position.coords.longitude, 'Lokasi GPS Saya');
                    },
                    (error) => {
                        alert('Gagal mengambil lokasi browser. Pastikan izin GPS diaktifkan.');
                    }
                );
            } else {
                alert('Browser Anda tidak mendukung Geolocation.');
            }
        }
    };
}

function updateSort(val) {
    const url = new URL(window.location.href);
    url.searchParams.set('sort', val);
    window.location.href = url.toString();
}
</script>
@endsection

