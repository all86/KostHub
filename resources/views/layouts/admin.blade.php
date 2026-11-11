<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Platform KostHub')</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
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
<body class="bg-slate-100 text-slate-800 antialiased flex min-h-screen">

    <!-- Sidebar Admin Platform -->
    <aside class="w-64 bg-slate-900 text-white shrink-0 hidden md:flex flex-col justify-between p-6">
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="bg-white px-2.5 py-1.5 rounded-xl shadow-xs block hover:opacity-90 transition">
                    <img src="{{ asset('images/logo.png') }}" alt="KostHub" class="h-6 w-auto object-contain">
                </a>
                <span class="text-[9px] text-amber-400 font-bold uppercase tracking-wider bg-amber-950/80 px-2 py-1 rounded-md border border-amber-800/50">Admin</span>
            </div>

            <nav class="space-y-1.5 text-xs font-semibold">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                    <span>📊</span>
                    <span>Ringkasan & Statistik</span>
                </a>
                <a href="{{ route('admin.verifikasi_kost') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.verifikasi_kost*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                    <span>🏢</span>
                    <span>Verifikasi Kost Baru</span>
                </a>
                <a href="{{ route('admin.verifikasi_ktp') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.verifikasi_ktp*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                    <span>🛡️</span>
                    <span>Verifikasi Identitas KTP</span>
                </a>
                <a href="{{ route('admin.users') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.users*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                    <span>👥</span>
                    <span>Kelola Pengguna</span>
                </a>
                <a href="{{ route('admin.transaksi') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.transaksi*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                    <span>💳</span>
                    <span>Monitoring Transaksi</span>
                </a>
                <a href="{{ route('admin.pengaturan') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.pengaturan*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                    <span>⚙️</span>
                    <span>Pengaturan Website</span>
                </a>
            </nav>
        </div>

        <div class="pt-6 border-t border-slate-800 space-y-2 text-xs">
            <a href="{{ route('home') }}" class="block text-slate-400 hover:text-white py-1">
                &larr; Ke Halaman Utama Publik
            </a>
            <div class="text-[10px] text-slate-500">Admin: {{ Auth::user()->name }} ({{ Auth::user()->role }})</div>
        </div>
    </aside>

    <!-- Main Container -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Topbar -->
        <header class="bg-white border-b border-slate-200 h-16 px-6 flex items-center justify-between">
            <h1 class="font-extrabold text-slate-900 text-base">@yield('page_title', 'Dashboard Administrator')</h1>
            <div class="flex items-center gap-4 text-xs">
                <span class="text-slate-500 hidden sm:inline">Role: <strong class="uppercase text-blue-600">{{ str_replace('_', ' ', Auth::user()->role) }}</strong></span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 border border-slate-200 text-slate-600 hover:bg-slate-50 rounded-lg font-semibold">Keluar</button>
                </form>
            </div>
        </header>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="px-6 pt-4">
                <div class="p-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-xs font-semibold">
                    ✓ {{ session('success') }}
                </div>
            </div>
        @endif
        @if(session('error'))
            <div class="px-6 pt-4">
                <div class="p-3 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-xs font-semibold">
                    ✕ {{ session('error') }}
                </div>
            </div>
        @endif

        <main class="p-6 flex-grow">
            @yield('admin_content')
        </main>
    </div>

</body>
</html>
