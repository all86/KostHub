<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kost;
use App\Models\Kamar;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;

class PublicKostController extends Controller
{
    /**
     * Halaman Utama Publik (/) dengan Fitur Radius Jarak Haversine & Peta Leaflet
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $jenis = $request->input('jenis');
        $max_price = $request->input('max_price');
        $fasilitas = $request->input('fasilitas');
        $radius = $request->input('radius'); // dalam km: 0.5, 1, 2, 3, 5, 10
        $lat = $request->filled('lat') ? (float)$request->input('lat') : 1.483600;
        $lng = $request->filled('lng') ? (float)$request->input('lng') : 102.132400;
        $landmark = $request->input('landmark', 'Pusat Kota Bengkalis');
        $sort = $request->input('sort', 'terdekat');
        $autoDetect = !$request->filled('lat'); // true jika user belum pernah kirim koordinat

        // Query kost yang sudah disetujui admin
        $query = Kost::where('status_verifikasi', 'disetujui')
            ->with(['pemilik', 'kamar', 'kamarTersedia']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($jenis && $jenis !== 'semua') {
            $query->where('jenis', $jenis);
        }

        if ($fasilitas) {
            $query->where('fasilitas', 'like', "%{$fasilitas}%");
        }

        $allKosts = $query->get();

        // Hitung jarak menggunakan rumus Haversine (Aman di SQLite maupun MySQL)
        $filtered = $allKosts->map(function ($k) use ($lat, $lng) {
            $k->distance = Kost::calculateDistance($lat, $lng, (float)$k->latitude, (float)$k->longitude);
            return $k;
        });

        // Filter batas radius jarak jika dipilih
        if ($radius && $radius !== 'semua') {
            $radiusLimit = (float)$radius;
            $filtered = $filtered->filter(function ($k) use ($radiusLimit) {
                return $k->distance <= $radiusLimit;
            });
        }

        // Pengurutan
        if ($sort === 'termurah') {
            $filtered = $filtered->sortBy('harga_termurah');
        } elseif ($sort === 'terbaru') {
            $filtered = $filtered->sortByDesc('created_at');
        } else {
            // default: terdekat
            $filtered = $filtered->sortBy('distance');
        }

        // Manual Pagination untuk Collection
        $page = LengthAwarePaginator::resolveCurrentPage('page');
        $perPage = 9;
        $currentItems = $filtered->slice(($page - 1) * $perPage, $perPage)->values();

        $kosts = new LengthAwarePaginator(
            $currentItems,
            $filtered->count(),
            $perPage,
            $page,
            ['path' => LengthAwarePaginator::resolveCurrentPath(), 'query' => $request->query()]
        );

        // Data JSON untuk render marker di Leaflet Map
        $mapData = $filtered->map(function ($k) {
            return [
                'id' => $k->id,
                'nama' => $k->nama,
                'slug' => $k->slug,
                'alamat' => $k->alamat,
                'lat' => (float) $k->latitude,
                'lng' => (float) $k->longitude,
                'jenis' => ucfirst($k->jenis),
                'harga' => 'Rp ' . number_format($k->harga_termurah, 0, ',', '.'),
                'foto' => $k->foto_utama ?? 'https://images.unsplash.com/photo-1555854877-bab0e564b8d5?auto=format&fit=crop&w=400&q=80',
                'sisa_kamar' => $k->kamarTersedia->count(),
                'distance' => isset($k->distance) ? round($k->distance, 2) : null,
                'url' => route('kost.detail', $k->slug),
            ];
        })->values();

        $totalKost = Kost::where('status_verifikasi', 'disetujui')->count();
        $totalKamarTersedia = Kamar::where('status', 'tersedia')->count();

        return view('public.index', compact(
            'kosts', 'mapData', 'search', 'jenis', 'max_price', 'fasilitas',
            'radius', 'lat', 'lng', 'landmark', 'sort', 'totalKost', 'totalKamarTersedia',
            'autoDetect'
        ));
    }

    /**
     * Halaman Detail Kost (/kost/{slug})
     */
    public function show($slug)
    {
        $kost = Kost::where('slug', $slug)
            ->where('status_verifikasi', 'disetujui')
            ->with(['pemilik', 'kamar' => function ($q) {
                $q->orderBy('harga_bulanan', 'asc');
            }])
            ->firstOrFail();

        $kamarTersedia = $kost->kamar->where('status', 'tersedia');
        $kamarTerisi = $kost->kamar->where('status', '!=', 'tersedia');

        $penyewa = Auth::check() ? Auth::user()->penyewa : null;
        $isKtpVerified = $penyewa ? ($penyewa->status_verifikasi_ktp === 'terverifikasi') : false;

        return view('public.detail', compact('kost', 'kamarTersedia', 'kamarTerisi', 'penyewa', 'isKtpVerified'));
    }

    /**
     * Fitur Favorit Kost (Toggle Bookmark)
     */
    public function toggleFavorite($id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan masuk untuk menyimpan kost favorit.');
        }

        $user = Auth::user();
        $user->favorites()->toggle($id);

        return back()->with('success', 'Daftar kost tersimpan berhasil diperbarui!');
    }
}
