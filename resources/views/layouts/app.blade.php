<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KostHub - Platform Pencarian & Sewa Kamar Kos Terverifikasi')</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Leaflet CSS & JS (Gratis OpenStreetMap) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    
    <!-- Midtrans Snap Payment Gateway JS -->
    @if(config('midtrans.client_key'))
        <script src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ config('midtrans.client_key') }}"></script>
    @endif
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .leaflet-popup-content-wrapper { border-radius: 16px; padding: 4px; }
    </style>

    <!-- Global Client-side Image Compressor -->
    <script>
    window.compressImage = function(file, maxWidth = 1920, quality = 0.85) {
        return new Promise((resolve) => {
            if (!file || !file.type.startsWith('image/')) {
                resolve(file);
                return;
            }
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = new Image();
                img.onload = function() {
                    let width = img.width;
                    let height = img.height;
                    if (width > maxWidth) {
                        height = Math.round((height * maxWidth) / width);
                        width = maxWidth;
                    }
                    const canvas = document.createElement('canvas');
                    canvas.width = width;
                    canvas.height = height;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, width, height);
                    canvas.toBlob((blob) => {
                        if (blob && blob.size < file.size) {
                            const newFile = new File([blob], file.name.replace(/\.[^/.]+$/, ".jpg"), {
                                type: 'image/jpeg',
                                lastModified: Date.now()
                            });
                            resolve(newFile);
                        } else {
                            resolve(file);
                        }
                    }, 'image/jpeg', quality);
                };
                img.onerror = () => resolve(file);
                img.src = e.target.result;
            };
            reader.onerror = () => resolve(file);
            reader.readAsDataURL(file);
        });
    };
    </script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    <!-- Navbar Publik -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-18 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center group py-1">
                <img src="{{ asset('images/logo.png') }}" alt="KostHub Logo" class="h-9 sm:h-11 w-auto object-contain transition group-hover:scale-105">
            </a>

            <!-- Menu Tengah -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-600">
                <a href="{{ route('home') }}" class="hover:text-blue-600 transition {{ request()->routeIs('home') ? 'text-blue-600 font-bold' : '' }}">Cari Kost</a>
                <a href="#cara-kerja" class="hover:text-blue-600 transition">Cara Kerja</a>
                <a href="#peta-section" class="hover:text-blue-600 transition">Peta & Radius</a>
            </nav>

            <!-- Nav Kanan / Auth -->
            <div class="flex items-center gap-3">
                @auth
                    <div class="flex items-center gap-3">
                        <a href="{{ Auth::user()->role === 'admin' || Auth::user()->role === 'pemilik_web' ? route('admin.dashboard') : (Auth::user()->role === 'pemilik_kost' ? route('pemilik.dashboard') : route('akun.dashboard')) }}" 
                           class="flex items-center gap-2 px-3.5 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-xl text-xs font-bold transition">
                            <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="w-5 h-5 rounded-full object-cover">
                            <span>{{ Auth::user()->name }}</span>
                            <span class="px-1.5 py-0.5 bg-blue-600 text-white rounded text-[10px] uppercase font-bold">{{ str_replace('_', ' ', Auth::user()->role) }}</span>
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-3 py-2 border border-slate-200 text-slate-600 hover:bg-slate-100 rounded-xl text-xs font-semibold transition">
                                Keluar
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-bold text-slate-700 hover:text-blue-600 px-3 py-2 transition">Masuk</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl bg-blue-600 text-white text-xs font-bold shadow-sm shadow-blue-600/20 hover:bg-blue-700 transition">
                        Daftar Akun
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
            <div class="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-xs font-semibold flex items-center justify-between">
                <span>✓ {{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-emerald-700 font-bold">&times;</button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
            <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-xs font-semibold flex items-center justify-between">
                <span>! {{ session('error') }}</span>
                <button onclick="this.parentElement.remove()" class="text-rose-700 font-bold">&times;</button>
            </div>
        </div>
    @endif

    <!-- Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 mt-16 text-slate-600 text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="space-y-3">
                    <div class="flex items-center">
                        <img src="{{ asset('images/logo.png') }}" alt="KostHub" class="h-8 w-auto object-contain">
                    </div>
                    <p class="text-slate-500 leading-relaxed">
                        Sistem informasi direktori dan sewa kamar kos berbasis radius jarak terdekat, dengan proteksi identitas KTP terenkripsi sesuai UU Perlindungan Data Pribadi (UU PDP).
                    </p>
                </div>
                <div>
                    <h4 class="font-bold text-slate-900 uppercase tracking-wider mb-3">Area Kampus Populer</h4>
                    <ul class="space-y-2 text-slate-500">
                        <li>Kawasan UGM (Pogung & Sekip)</li>
                        <li>Kawasan UNY & Sanata Dharma (Colombo)</li>
                        <li>Kawasan UPN & Atma Jaya (Seturan)</li>
                        <li>Kawasan UII (Kaliurang)</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-slate-900 uppercase tracking-wider mb-3">Keamanan & Privasi</h4>
                    <ul class="space-y-2 text-slate-500">
                        <li>Enkripsi Kolom NIK (AES-256)</li>
                        <li>Penyimpanan Foto KTP di Storage Privat</li>
                        <li>Audit Log Akses KTP Terpantau</li>
                        <li>Anti Double-Booking System</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-slate-900 uppercase tracking-wider mb-3">Portal Akses Pengguna</h4>
                    <div class="space-y-2">
                        <a href="{{ route('admin.dashboard') }}" class="block p-2 rounded-lg bg-slate-50 hover:bg-slate-100 text-slate-700 font-bold">1. Dashboard Admin Web &rarr;</a>
                        <a href="{{ route('pemilik.dashboard') }}" class="block p-2 rounded-lg bg-slate-50 hover:bg-slate-100 text-slate-700 font-bold">2. Dashboard Pemilik Kost &rarr;</a>
                        <a href="{{ route('akun.dashboard') }}" class="block p-2 rounded-lg bg-slate-50 hover:bg-slate-100 text-slate-700 font-bold">3. Dashboard Penyewa &rarr;</a>
                    </div>
                </div>
            </div>
            <div class="mt-8 pt-6 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-center gap-3 text-slate-400">
                <p>&copy; 2026 KosHub Inc. All rights reserved.</p>
                <p>Mobile-First • Leaflet OpenStreetMap • Laravel Herd Environment</p>
            </div>
        </div>
    </footer>

</body>
</html>
