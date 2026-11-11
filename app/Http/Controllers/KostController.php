<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kost;
use App\Models\Room;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class KostController extends Controller
{
    // 1. Beranda (Home)
    public function home(Request $request)
    {
        $search = $request->input('search');
        $gender = $request->input('gender');
        $max_price = $request->input('max_price');

        $query = Kost::with(['rooms', 'availableRooms']);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($gender && $gender !== 'Semua') {
            $query->where('gender_type', $gender);
        }

        if ($max_price) {
            $query->where('starting_price', '<=', $max_price);
        }

        $featured_kosts = $query->latest()->get();
        $total_kosts = Kost::count();
        $total_rooms = Room::count();
        $available_rooms_count = Room::where('status', 'tersedia')->count();

        return view('kost.home', compact('featured_kosts', 'total_kosts', 'total_rooms', 'available_rooms_count', 'search', 'gender', 'max_price'));
    }

    // 2. Daftar Semua Tempat Kos
    public function index(Request $request)
    {
        $search = $request->input('search');
        $gender = $request->input('gender');
        $city = $request->input('city');
        $sort = $request->input('sort', 'latest');

        $query = Kost::with(['rooms', 'availableRooms']);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($gender && $gender !== 'Semua') {
            $query->where('gender_type', $gender);
        }

        if ($city && $city !== 'Semua') {
            $query->where('city', 'like', "%{$city}%");
        }

        if ($sort === 'price_asc') {
            $query->orderBy('starting_price', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('starting_price', 'desc');
        } else {
            $query->latest();
        }

        $kosts = $query->paginate(9)->withQueryString();
        $cities = Kost::select('city')->distinct()->pluck('city');

        return view('kost.index', compact('kosts', 'cities', 'search', 'gender', 'city', 'sort'));
    }

    // 3. Detail Tempat Kos (Menampilkan profil kos dan daftar kamar di kos tersebut)
    public function show($slug)
    {
        $kost = Kost::where('slug', $slug)
            ->with(['rooms' => function($q) {
                $q->orderBy('price_per_month', 'asc');
            }])
            ->firstOrFail();

        $available_rooms = $kost->rooms->where('status', 'tersedia');
        $occupied_rooms = $kost->rooms->where('status', 'terisi');

        return view('kost.show', compact('kost', 'available_rooms', 'occupied_rooms'));
    }

    // 4. Formulir Pengajuan Sewa (Pilih kamar yang tersedia)
    public function createBooking(Request $request)
    {
        $selected_kost_id = $request->input('kost_id');
        $selected_room_id = $request->input('room_id');

        $kosts = Kost::with(['availableRooms'])->get();
        $selected_kost = $selected_kost_id ? Kost::find($selected_kost_id) : $kosts->first();
        
        $selected_room = null;
        if ($selected_room_id) {
            $selected_room = Room::where('status', 'tersedia')->find($selected_room_id);
        }

        return view('booking.create', compact('kosts', 'selected_kost', 'selected_room'));
    }

    // 5. Simpan Pengajuan Sewa & Arahkan ke Ringkasan
    public function storeBooking(Request $request)
    {
        $request->validate([
            'kost_id' => 'required|exists:kosts,id',
            'room_id' => 'required|exists:rooms,id',
            'tenant_name' => 'required|string|max:255',
            'tenant_phone' => 'required|string|max:20',
            'tenant_email' => 'required|email|max:255',
            'check_in_date' => 'required|date|after_or_equal:today',
            'duration_months' => 'required|integer|min:1|max:12',
        ]);

        $room = Room::findOrFail($request->room_id);

        if ($room->status !== 'tersedia') {
            return back()->with('error', 'Maaf, kamar ini baru saja terisi atau tidak tersedia. Silakan pilih kamar lainnya.');
        }

        $deposit = 200000;
        $total = ($room->price_per_month * $request->duration_months) + $deposit;
        $booking_code = 'TMK-' . strtoupper(Str::random(6));

        $booking = Booking::create([
            'booking_code' => $booking_code,
            'user_id' => Auth::id(),
            'kost_id' => $request->kost_id,
            'room_id' => $room->id,
            'tenant_name' => $request->tenant_name,
            'tenant_phone' => $request->tenant_phone,
            'tenant_email' => $request->tenant_email,
            'tenant_id_number' => $request->tenant_id_number ?? '3304' . rand(10000000, 99999999),
            'check_in_date' => $request->check_in_date,
            'duration_months' => $request->duration_months,
            'price_per_month' => $room->price_per_month,
            'deposit_amount' => $deposit,
            'total_amount' => $total,
            'status' => 'menunggu_verifikasi',
            'payment_status' => 'belum_bayar',
        ]);

        return redirect()->route('booking.summary', $booking->booking_code)
            ->with('success', 'Pengajuan sewa Anda berhasil dicatat! Silakan tinjau ringkasan di bawah ini.');
    }

    // 6. Ringkasan Pengajuan Sewa
    public function summary($booking_code)
    {
        $booking = Booking::with(['kost', 'room', 'user'])
            ->where('booking_code', $booking_code)
            ->firstOrFail();

        return view('booking.summary', compact('booking'));
    }

    // 7. Halaman Status Pengajuan & Simulasi Upload Bukti Bayar
    public function status(Request $request, $booking_code = null)
    {
        if (!$booking_code && $request->filled('code')) {
            return redirect()->route('booking.status', $request->code);
        }

        $booking = null;
        if ($booking_code) {
            $booking = Booking::with(['kost', 'room'])->where('booking_code', $booking_code)->first();
        }

        return view('booking.status', compact('booking', 'booking_code'));
    }

    // Simulasi Unggah Bukti Bayar
    public function uploadPaymentProof(Request $request, $booking_code)
    {
        $booking = Booking::where('booking_code', $booking_code)->firstOrFail();

        $request->validate([
            'payment_method' => 'required|string',
        ]);

        // Simulasi URL bukti pembayaran realistis
        $mockProof = 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=800&q=80';

        $booking->update([
            'payment_status' => 'menunggu_konfirmasi',
            'payment_method' => $request->payment_method,
            'payment_proof_file' => $mockProof,
            'paid_at' => now(),
        ]);

        return back()->with('success', 'Bukti pembayaran simulasi berhasil diunggah! Status pembayaran kini Menunggu Konfirmasi Admin.');
    }
}

