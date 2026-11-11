<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kost;
use App\Models\Kamar;
use App\Models\Sewa;
use App\Models\Pembayaran;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PemilikKostController extends Controller
{
    /**
     * Dashboard Utama Pemilik Kost (/pemilik)
     */
    public function index()
    {
        $pemilik = Auth::user();
        
        // Kost milik sendiri
        $kostIds = Kost::where('pemilik_id', $pemilik->id)->pluck('id');
        $totalKost = $kostIds->count();

        // Kamar terisi vs kosong
        $totalKamar = Kamar::whereIn('kost_id', $kostIds)->count();
        $kamarTerisi = Kamar::whereIn('kost_id', $kostIds)->where('status', 'terisi')->count();
        $kamarKosong = Kamar::whereIn('kost_id', $kostIds)->where('status', 'tersedia')->count();

        // Pendapatan bulan ini dari sewa yang sudah lunas
        $pendapatanBulanIni = Pembayaran::whereHas('sewa.kamar', function ($q) use ($kostIds) {
                $q->whereIn('kost_id', $kostIds);
            })
            ->where('status', 'lunas')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('jumlah');

        // Pengajuan sewa yang butuh tindakan (menunggu persetujuan)
        $pengajuanMenunggu = Sewa::whereHas('kamar', function ($q) use ($kostIds) {
                $q->whereIn('kost_id', $kostIds);
            })
            ->where('status', 'menunggu_persetujuan')
            ->count();

        // Pembayaran yang butuh verifikasi (menunggu konfirmasi)
        $pembayaranMenunggu = Pembayaran::whereHas('sewa.kamar', function ($q) use ($kostIds) {
                $q->whereIn('kost_id', $kostIds);
            })
            ->where('status', 'menunggu_konfirmasi')
            ->count();

        // Daftar sewa terbaru
        $recentSewa = Sewa::with(['kamar.kost', 'penyewa', 'pembayaranTerbaru'])
            ->whereHas('kamar', function ($q) use ($kostIds) {
                $q->whereIn('kost_id', $kostIds);
            })
            ->latest()
            ->take(5)
            ->get();

        return view('pemilik.dashboard', compact(
            'totalKost', 'totalKamar', 'kamarTerisi', 'kamarKosong',
            'pendapatanBulanIni', 'pengajuanMenunggu', 'pembayaranMenunggu', 'recentSewa'
        ));
    }

    /**
     * CRUD Kost Milik Sendiri (/pemilik/kost)
     */
    public function kostIndex()
    {
        $kosts = Kost::where('pemilik_id', Auth::id())
            ->withCount(['kamar', 'kamarTersedia'])
            ->latest()
            ->paginate(10);

        return view('pemilik.kost.index', compact('kosts'));
    }

    public function kostCreate()
    {
        return view('pemilik.kost.create');
    }

    public function kostStore(Request $request)
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'jenis' => ['required', 'in:putra,putri,campur'],
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'fasilitas' => ['nullable', 'string'],
            'foto_utama' => ['nullable', 'url'],
        ]);

        $slug = Str::slug($request->nama) . '-' . rand(100, 999);

        Kost::create([
            'pemilik_id' => Auth::id(),
            'nama' => $request->nama,
            'slug' => $slug,
            'alamat' => $request->alamat,
            'deskripsi' => $request->deskripsi ?? 'Kost nyaman dengan fasilitas lengkap di lokasi strategis.',
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'jenis' => $request->jenis,
            'fasilitas' => $request->fasilitas ?? 'Wi-Fi, Kamar Mandi Dalam, Kasur, Dapur',
            'foto_utama' => $request->foto_utama ?? 'https://images.unsplash.com/photo-1555854877-bab0e564b8d5?auto=format&fit=crop&w=800&q=80',
            'status_verifikasi' => 'disetujui', // Langsung aktif atau pending admin
        ]);

        return redirect()->route('pemilik.kost.index')->with('success', 'Tempat kos baru berhasil didaftarkan!');
    }

    public function kostEdit($id)
    {
        $kost = Kost::where('pemilik_id', Auth::id())->findOrFail($id);
        return view('pemilik.kost.edit', compact('kost'));
    }

    public function kostUpdate(Request $request, $id)
    {
        $kost = Kost::where('pemilik_id', Auth::id())->findOrFail($id);

        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'jenis' => ['required', 'in:putra,putri,campur'],
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'fasilitas' => ['nullable', 'string'],
            'foto_utama' => ['nullable', 'url'],
        ]);

        $kost->update([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'deskripsi' => $request->deskripsi,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'jenis' => $request->jenis,
            'fasilitas' => $request->fasilitas,
            'foto_utama' => $request->foto_utama,
        ]);

        return redirect()->route('pemilik.kost.index')->with('success', 'Data kos berhasil diperbarui!');
    }

    public function kostDestroy($id)
    {
        $kost = Kost::where('pemilik_id', Auth::id())->findOrFail($id);
        $kost->delete();
        return back()->with('success', 'Data tempat kos berhasil dihapus.');
    }

    /**
     * CRUD Kamar (/pemilik/kamar)
     */
    public function kamarIndex(Request $request)
    {
        $pemilikId = Auth::id();
        $kosts = Kost::where('pemilik_id', $pemilikId)->get();
        $kostId = $request->input('kost_id');

        $query = Kamar::whereHas('kost', function ($q) use ($pemilikId) {
            $q->where('pemilik_id', $pemilikId);
        })->with('kost');

        if ($kostId) {
            $query->where('kost_id', $kostId);
        }

        $kamars = $query->latest()->paginate(12);

        return view('pemilik.kamar.index', compact('kamars', 'kosts', 'kostId'));
    }

    public function kamarCreate(Request $request)
    {
        $kosts = Kost::where('pemilik_id', Auth::id())->get();
        $selectedKostId = $request->input('kost_id');
        return view('pemilik.kamar.create', compact('kosts', 'selectedKostId'));
    }

    public function kamarStore(Request $request)
    {
        $request->validate([
            'kost_id' => ['required', 'exists:kost,id'],
            'nomor_kamar' => ['required', 'string', 'max:50'],
            'tipe' => ['required', 'string', 'max:100'],
            'harga_bulanan' => ['required', 'numeric'],
            'status' => ['required', 'in:tersedia,terisi,pemeliharaan'],
            'foto' => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg,webp'],
        ]);

        // Verifikasi kepemilikan kost
        $kost = Kost::where('pemilik_id', Auth::id())->findOrFail($request->kost_id);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $filename = 'kamar_' . Str::random(24) . '.' . $request->file('foto')->getClientOriginalExtension();
            $fotoPath = $request->file('foto')->storeAs('kamar', $filename, 'public');
        } elseif ($request->filled('foto_url')) {
            $fotoPath = $request->foto_url;
        }

        Kamar::create([
            'kost_id' => $kost->id,
            'nomor_kamar' => $request->nomor_kamar,
            'tipe' => $request->tipe,
            'harga_bulanan' => $request->harga_bulanan,
            'ukuran' => $request->ukuran ?? '3x4 m',
            'fasilitas' => $request->fasilitas ?? 'Kamar Mandi Dalam, Kasur, Lemari, Meja Belajar',
            'status' => $request->status,
            'foto' => $fotoPath ?? 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=600&q=80',
        ]);

        return redirect()->route('pemilik.kamar.index', ['kost_id' => $kost->id])
            ->with('success', 'Unit kamar baru berhasil ditambahkan!');
    }

    public function kamarEdit($id)
    {
        $pemilikId = Auth::id();
        $kamar = Kamar::whereHas('kost', function ($q) use ($pemilikId) {
            $q->where('pemilik_id', $pemilikId);
        })->findOrFail($id);

        $kosts = Kost::where('pemilik_id', $pemilikId)->get();

        return view('pemilik.kamar.edit', compact('kamar', 'kosts'));
    }

    public function kamarUpdate(Request $request, $id)
    {
        $pemilikId = Auth::id();
        $kamar = Kamar::whereHas('kost', function ($q) use ($pemilikId) {
            $q->where('pemilik_id', $pemilikId);
        })->findOrFail($id);

        $request->validate([
            'kost_id' => ['required', 'exists:kost,id'],
            'nomor_kamar' => ['required', 'string', 'max:50'],
            'tipe' => ['required', 'string', 'max:100'],
            'harga_bulanan' => ['required', 'numeric'],
            'status' => ['required', 'in:tersedia,terisi,pemeliharaan'],
            'foto' => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg,webp'],
        ]);

        $fotoPath = $kamar->getRawOriginal('foto');
        if ($request->hasFile('foto')) {
            // Hapus file lama jika sebelumnya merupakan file yang diunggah di disk public
            if ($fotoPath && !str_starts_with($fotoPath, 'http') && Storage::disk('public')->exists($fotoPath)) {
                Storage::disk('public')->delete($fotoPath);
            }
            $filename = 'kamar_' . Str::random(24) . '.' . $request->file('foto')->getClientOriginalExtension();
            $fotoPath = $request->file('foto')->storeAs('kamar', $filename, 'public');
        } elseif ($request->filled('foto_url')) {
            $fotoPath = $request->foto_url;
        }

        $kamar->update([
            'kost_id' => $request->kost_id,
            'nomor_kamar' => $request->nomor_kamar,
            'tipe' => $request->tipe,
            'harga_bulanan' => $request->harga_bulanan,
            'ukuran' => $request->ukuran,
            'fasilitas' => $request->fasilitas,
            'status' => $request->status,
            'foto' => $fotoPath,
        ]);

        return redirect()->route('pemilik.kamar.index')->with('success', 'Data kamar berhasil diperbarui!');
    }

    public function toggleKamarStatus($id)
    {
        $pemilikId = Auth::id();
        $kamar = Kamar::whereHas('kost', function ($q) use ($pemilikId) {
            $q->where('pemilik_id', $pemilikId);
        })->findOrFail($id);

        $kamar->status = ($kamar->status === 'tersedia') ? 'terisi' : 'tersedia';
        $kamar->save();

        return back()->with('success', "Status kamar {$kamar->nomor_kamar} diubah menjadi: " . strtoupper($kamar->status));
    }

    public function kamarDestroy($id)
    {
        $pemilikId = Auth::id();
        $kamar = Kamar::whereHas('kost', function ($q) use ($pemilikId) {
            $q->where('pemilik_id', $pemilikId);
        })->findOrFail($id);

        $kamar->delete();
        return back()->with('success', 'Kamar berhasil dihapus.');
    }

    /**
     * Kelola Pengajuan Sewa & Verifikasi KTP Penyewa Terkait (/pemilik/sewa)
     */
    public function sewaIndex(Request $request)
    {
        $pemilikId = Auth::id();
        $status = $request->input('status');

        $query = Sewa::with(['kamar.kost', 'penyewa.user', 'pembayaran'])
            ->whereHas('kamar.kost', function ($q) use ($pemilikId) {
                $q->where('pemilik_id', $pemilikId);
            });

        if ($status) {
            $query->where('status', $status);
        }

        $sewas = $query->latest()->paginate(10);

        return view('pemilik.sewa.index', compact('sewas', 'status'));
    }

    public function sewaReview($id)
    {
        $pemilikId = Auth::id();
        $sewa = Sewa::with(['kamar.kost', 'penyewa.user', 'pembayaran'])
            ->whereHas('kamar.kost', function ($q) use ($pemilikId) {
                $q->where('pemilik_id', $pemilikId);
            })
            ->findOrFail($id);

        return view('pemilik.sewa.review', compact('sewa'));
    }

    public function sewaAction(Request $request, $id)
    {
        $pemilikId = Auth::id();
        $sewa = Sewa::with('kamar')->whereHas('kamar.kost', function ($q) use ($pemilikId) {
            $q->where('pemilik_id', $pemilikId);
        })->findOrFail($id);

        $request->validate([
            'status' => ['required', 'in:disetujui,ditolak,aktif,selesai'],
            'catatan_pemilik' => ['nullable', 'string'],
        ]);

        $sewa->status = $request->status;
        $sewa->catatan_pemilik = $request->catatan_pemilik;

        // Jika disetujui / aktif, update status unit kamar menjadi 'terisi'
        if (in_array($request->status, ['disetujui', 'aktif'])) {
            $sewa->kamar->update(['status' => 'terisi']);
        } elseif ($request->status === 'ditolak') {
            $sewa->kamar->update(['status' => 'tersedia']);
        }

        $sewa->save();

        return redirect()->route('pemilik.sewa.index')
            ->with('success', 'Status pengajuan sewa ' . $sewa->kode_sewa . ' berhasil diperbarui!');
    }

    /**
     * Verifikasi Pembayaran Penyewa
     */
    public function verifyPayment(Request $request, $pembayaranId)
    {
        $pemilikId = Auth::id();
        $pembayaran = Pembayaran::whereHas('sewa.kamar.kost', function ($q) use ($pemilikId) {
            $q->where('pemilik_id', $pemilikId);
        })->findOrFail($pembayaranId);

        $request->validate([
            'status' => ['required', 'in:lunas,ditolak'],
            'catatan' => ['nullable', 'string'],
        ]);

        $pembayaran->status = $request->status;
        $pembayaran->catatan = $request->catatan;
        $pembayaran->diverifikasi_oleh = $pemilikId;
        $pembayaran->diverifikasi_pada = now();
        $pembayaran->save();

        if ($request->status === 'lunas') {
            $pembayaran->sewa->update(['status' => 'aktif']);
            $pembayaran->sewa->kamar->update(['status' => 'terisi']);
        }

        return back()->with('success', 'Status pembayaran ' . $pembayaran->kode_transaksi . ' berhasil diperbarui!');
    }

    /**
     * Manajemen Keuangan (/pemilik/keuangan)
     */
    public function keuanganIndex(Request $request)
    {
        $pemilikId = Auth::id();
        $kosts = Kost::where('pemilik_id', $pemilikId)->get();
        $kostIds = $kosts->pluck('id');

        $selectedKostId = $request->input('kost_id');
        $status = $request->input('status');

        // Query pembayaran dari kost milik pemilik
        $query = Pembayaran::with(['sewa.kamar.kost', 'sewa.penyewa'])
            ->whereHas('sewa.kamar.kost', function ($q) use ($pemilikId) {
                $q->where('pemilik_id', $pemilikId);
            });

        if ($selectedKostId) {
            $query->whereHas('sewa.kamar', function ($q) use ($selectedKostId) {
                $q->where('kost_id', $selectedKostId);
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        $pembayarans = $query->latest()->paginate(15);

        // Ringkasan Finansial KPI
        $baseQuery = Pembayaran::whereHas('sewa.kamar.kost', function ($q) use ($pemilikId) {
            $q->where('pemilik_id', $pemilikId);
        });

        $totalPemasukan = (clone $baseQuery)->where('status', 'lunas')->sum('jumlah');
        $pemasukanBulanIni = (clone $baseQuery)
            ->where('status', 'lunas')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('jumlah');

        $pembayaranMenunggu = (clone $baseQuery)
            ->where('status', 'menunggu_konfirmasi')
            ->count();

        // Estimasi potensi bulanan jika seluruh kamar terisi
        $estimasiPotensiBulanan = Kamar::whereIn('kost_id', $kostIds)->sum('harga_bulanan');

        return view('pemilik.keuangan.index', compact(
            'pembayarans', 'kosts', 'selectedKostId', 'status',
            'totalPemasukan', 'pemasukanBulanIni', 'pembayaranMenunggu', 'estimasiPotensiBulanan'
        ));
    }

    /**
     * Laporan & Rekapitulasi Data (/pemilik/laporan)
     */
    public function laporanIndex(Request $request)
    {
        $pemilikId = Auth::id();
        $kosts = Kost::where('pemilik_id', $pemilikId)
            ->withCount([
                'kamar',
                'kamar as kamar_terisi_count' => function ($q) {
                    $q->where('status', 'terisi');
                },
                'kamar as kamar_tersedia_count' => function ($q) {
                    $q->where('status', 'tersedia');
                }
            ])
            ->get();

        $kostIds = $kosts->pluck('id');
        $selectedKostId = $request->input('kost_id');

        // Riwayat sewa untuk laporan
        $sewaQuery = Sewa::with(['kamar.kost', 'penyewa', 'pembayaranTerbaru'])
            ->whereHas('kamar.kost', function ($q) use ($pemilikId) {
                $q->where('pemilik_id', $pemilikId);
            });

        if ($selectedKostId) {
            $sewaQuery->whereHas('kamar', function ($q) use ($selectedKostId) {
                $q->where('kost_id', $selectedKostId);
            });
        }

        $sewaLaporan = $sewaQuery->latest()->get();

        // Ringkasan Finansial per Bulan (6 bulan terakhir)
        $pendapatanBulanan = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $month = $date->month;
            $year = $date->year;
            $label = $date->translatedFormat('M Y');

            $amount = Pembayaran::whereHas('sewa.kamar.kost', function ($q) use ($pemilikId, $selectedKostId) {
                    $q->where('pemilik_id', $pemilikId);
                    if ($selectedKostId) {
                        $q->where('kost_id', $selectedKostId);
                    }
                })
                ->where('status', 'lunas')
                ->whereMonth('created_at', $month)
                ->whereYear('created_at', $year)
                ->sum('jumlah');

            $pendapatanBulanan[] = [
                'label' => $label,
                'amount' => $amount,
            ];
        }

        // Summary KPI
        $totalPemasukanLunas = Pembayaran::whereHas('sewa.kamar.kost', function ($q) use ($pemilikId) {
            $q->where('pemilik_id', $pemilikId);
        })->where('status', 'lunas')->sum('jumlah');

        $totalSewaSelesai = Sewa::whereHas('kamar.kost', function ($q) use ($pemilikId) {
            $q->where('pemilik_id', $pemilikId);
        })->where('status', 'selesai')->count();

        $totalSewaAktif = Sewa::whereHas('kamar.kost', function ($q) use ($pemilikId) {
            $q->where('pemilik_id', $pemilikId);
        })->where('status', 'aktif')->count();

        return view('pemilik.laporan.index', compact(
            'kosts', 'selectedKostId', 'sewaLaporan',
            'pendapatanBulanan', 'totalPemasukanLunas', 'totalSewaAktif', 'totalSewaSelesai'
        ));
    }

    /**
     * Ekspor Laporan Sewa & Keuangan ke CSV (/pemilik/laporan/export-csv)
     */
    public function exportLaporanCsv(Request $request)
    {
        $pemilikId = Auth::id();
        $selectedKostId = $request->input('kost_id');

        $query = Sewa::with(['kamar.kost', 'penyewa', 'pembayaranTerbaru'])
            ->whereHas('kamar.kost', function ($q) use ($pemilikId) {
                $q->where('pemilik_id', $pemilikId);
            });

        if ($selectedKostId) {
            $query->whereHas('kamar', function ($q) use ($selectedKostId) {
                $q->where('kost_id', $selectedKostId);
            });
        }

        $sewas = $query->latest()->get();

        $filename = 'Laporan_KosHub_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($sewas) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'Kode Sewa',
                'Tempat Kost',
                'Nomor Kamar',
                'Tipe Kamar',
                'Nama Penyewa',
                'No HP Penyewa',
                'NIK Masked',
                'Tanggal Mulai',
                'Tanggal Selesai',
                'Durasi (Bulan)',
                'Total Nilai Sewa (Rp)',
                'Status Sewa',
                'Status Pembayaran Terakhir',
            ]);

            foreach ($sewas as $s) {
                fputcsv($file, [
                    $s->kode_sewa,
                    $s->kamar->kost->nama ?? '-',
                    $s->kamar->nomor_kamar ?? '-',
                    $s->kamar->tipe ?? '-',
                    $s->penyewa->nama_lengkap ?? '-',
                    $s->penyewa->no_hp ?? '-',
                    $s->penyewa->masked_nik ?? '-',
                    $s->tanggal_mulai ? $s->tanggal_mulai->format('Y-m-d') : '-',
                    $s->tanggal_selesai ? $s->tanggal_selesai->format('Y-m-d') : '-',
                    $s->durasi_bulan,
                    $s->total_harga,
                    strtoupper($s->status),
                    strtoupper($s->pembayaranTerbaru->status ?? 'BELUM BAYAR'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

