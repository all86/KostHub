<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kost;
use App\Models\Room;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    // Dashboard Admin Utama
    public function dashboard()
    {
        $total_kosts = Kost::count();
        $total_rooms = Room::count();
        $available_rooms = Room::where('status', 'tersedia')->count();
        $occupied_rooms = Room::where('status', 'terisi')->count();
        
        $total_bookings = Booking::count();
        $pending_bookings = Booking::where('status', 'menunggu_verifikasi')->count();
        $approved_bookings = Booking::where('status', 'disetujui')->count();
        $pending_payments = Booking::where('payment_status', 'menunggu_konfirmasi')->count();

        $recent_bookings = Booking::with(['kost', 'room'])->latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'total_kosts', 'total_rooms', 'available_rooms', 'occupied_rooms',
            'total_bookings', 'pending_bookings', 'approved_bookings', 'pending_payments',
            'recent_bookings'
        ));
    }

    // Kelola Data Tempat Kos
    public function kosts()
    {
        $kosts = Kost::withCount(['rooms', 'availableRooms'])->latest()->get();
        return view('admin.kosts.index', compact('kosts'));
    }

    public function createKost()
    {
        return view('admin.kosts.create');
    }

    public function storeKost(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'gender_type' => 'required',
            'city' => 'required|string',
            'address' => 'required|string',
            'starting_price' => 'required|numeric',
        ]);

        $slug = Str::slug($request->name) . '-' . rand(100, 999);

        Kost::create([
            'name' => $request->name,
            'slug' => $slug,
            'gender_type' => $request->gender_type,
            'city' => $request->city,
            'address' => $request->address,
            'description' => $request->description ?? 'Tempat kos modern dengan fasilitas prima dan lingkungan kondusif.',
            'rules' => $request->rules ?? "1. Menjaga ketertiban dan kebersihan.\n2. Tamu wajib lapor penjaga.",
            'facilities' => $request->facilities ?? 'Wi-Fi, Parkir Motor, Dapur Bersama, CCTV',
            'thumbnail' => $request->thumbnail ?? 'https://images.unsplash.com/photo-1555854877-bab0e564b8d5?auto=format&fit=crop&w=800&q=80',
            'starting_price' => $request->starting_price,
            'manager_name' => $request->manager_name ?? 'Pengelola The Maliques',
            'manager_phone' => $request->manager_phone ?? '081234567890',
        ]);

        return redirect()->route('admin.kosts')->with('success', 'Data tempat kos baru berhasil ditambahkan!');
    }

    public function editKost($id)
    {
        $kost = Kost::findOrFail($id);
        return view('admin.kosts.edit', compact('kost'));
    }

    public function updateKost(Request $request, $id)
    {
        $kost = Kost::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'gender_type' => 'required',
            'city' => 'required|string',
            'address' => 'required|string',
            'starting_price' => 'required|numeric',
        ]);

        $kost->update([
            'name' => $request->name,
            'gender_type' => $request->gender_type,
            'city' => $request->city,
            'address' => $request->address,
            'description' => $request->description,
            'rules' => $request->rules,
            'facilities' => $request->facilities,
            'thumbnail' => $request->thumbnail,
            'starting_price' => $request->starting_price,
            'manager_name' => $request->manager_name,
            'manager_phone' => $request->manager_phone,
        ]);

        return redirect()->route('admin.kosts')->with('success', 'Data tempat kos berhasil diperbarui!');
    }

    public function destroyKost($id)
    {
        $kost = Kost::findOrFail($id);
        $kost->delete();
        return redirect()->route('admin.kosts')->with('success', 'Tempat kos beserta semua kamarnya berhasil dihapus!');
    }

    // Kelola Data Kamar
    public function rooms(Request $request)
    {
        $kost_id = $request->input('kost_id');
        $query = Room::with('kost');

        if ($kost_id) {
            $query->where('kost_id', $kost_id);
        }

        $rooms = $query->latest()->get();
        $kosts = Kost::all();

        return view('admin.rooms.index', compact('rooms', 'kosts', 'kost_id'));
    }

    public function createRoom(Request $request)
    {
        $kosts = Kost::all();
        $selected_kost_id = $request->input('kost_id');
        return view('admin.rooms.create', compact('kosts', 'selected_kost_id'));
    }

    public function storeRoom(Request $request)
    {
        $request->validate([
            'kost_id' => 'required|exists:kosts,id',
            'room_number' => 'required|string|max:50',
            'type_name' => 'required|string|max:100',
            'price_per_month' => 'required|numeric',
            'status' => 'required|in:tersedia,terisi,perbaikan',
            'image' => 'nullable|file|image|mimes:jpeg,png,jpg,webp',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $filename = 'kamar_' . Str::random(24) . '.' . $request->file('image')->getClientOriginalExtension();
            $imagePath = $request->file('image')->storeAs('kamar', $filename, 'public');
        } elseif ($request->filled('image_url')) {
            $imagePath = $request->image_url;
        }

        Room::create([
            'kost_id' => $request->kost_id,
            'room_number' => $request->room_number,
            'type_name' => $request->type_name,
            'size' => $request->size ?? '3x4 m',
            'price_per_month' => $request->price_per_month,
            'status' => $request->status,
            'facilities' => $request->facilities ?? 'Kamar Mandi Dalam, Kasur, Meja Belajar, Lemari',
            'image' => $imagePath ?? 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=600&q=80',
        ]);

        return redirect()->route('admin.rooms', ['kost_id' => $request->kost_id])->with('success', 'Kamar baru berhasil ditambahkan!');
    }

    public function editRoom($id)
    {
        $room = Room::findOrFail($id);
        $kosts = Kost::all();
        return view('admin.rooms.edit', compact('room', 'kosts'));
    }

    public function updateRoom(Request $request, $id)
    {
        $room = Room::findOrFail($id);

        $request->validate([
            'kost_id' => 'required|exists:kosts,id',
            'room_number' => 'required|string|max:50',
            'type_name' => 'required|string|max:100',
            'price_per_month' => 'required|numeric',
            'status' => 'required|in:tersedia,terisi,perbaikan',
            'image' => 'nullable|file|image|mimes:jpeg,png,jpg,webp',
        ]);

        $imagePath = $room->getRawOriginal('image');
        if ($request->hasFile('image')) {
            if ($imagePath && !str_starts_with($imagePath, 'http') && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            $filename = 'kamar_' . Str::random(24) . '.' . $request->file('image')->getClientOriginalExtension();
            $imagePath = $request->file('image')->storeAs('kamar', $filename, 'public');
        } elseif ($request->filled('image_url')) {
            $imagePath = $request->image_url;
        }

        $room->update([
            'kost_id' => $request->kost_id,
            'room_number' => $request->room_number,
            'type_name' => $request->type_name,
            'size' => $request->size,
            'price_per_month' => $request->price_per_month,
            'status' => $request->status,
            'facilities' => $request->facilities,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.rooms')->with('success', 'Data kamar berhasil diperbarui!');
    }

    public function toggleRoomStatus($id)
    {
        $room = Room::findOrFail($id);
        $room->status = ($room->status === 'tersedia') ? 'terisi' : 'tersedia';
        $room->save();

        return back()->with('success', 'Status ketersediaan kamar ' . $room->room_number . ' berhasil diubah menjadi: ' . strtoupper($room->status));
    }

    public function destroyRoom($id)
    {
        $room = Room::findOrFail($id);
        $room->delete();
        return back()->with('success', 'Data kamar berhasil dihapus!');
    }

    // Kelola Pengajuan Sewa & Pembayaran
    public function bookings(Request $request)
    {
        $status = $request->input('status');
        $payment_status = $request->input('payment_status');

        $query = Booking::with(['kost', 'room'])->latest();

        if ($status) {
            $query->where('status', $status);
        }
        if ($payment_status) {
            $query->where('payment_status', $payment_status);
        }

        $bookings = $query->paginate(15)->withQueryString();

        return view('admin.bookings.index', compact('bookings', 'status', 'payment_status'));
    }

    // Update Status Pengajuan Sewa & Pembayaran oleh Admin
    public function updateBookingStatus(Request $request, $id)
    {
        $booking = Booking::with('room')->findOrFail($id);

        $request->validate([
            'status' => 'required|in:menunggu_verifikasi,disetujui,ditolak,selesai',
            'payment_status' => 'required|in:belum_bayar,menunggu_konfirmasi,lunas,batal',
        ]);

        $booking->status = $request->status;
        $booking->payment_status = $request->payment_status;
        $booking->admin_note = $request->admin_note;

        // Jika disetujui & lunas, otomatis ubah status kamar menjadi 'terisi'
        if ($request->status === 'disetujui' && $request->payment_status === 'lunas') {
            $booking->room->update(['status' => 'terisi']);
        } elseif ($request->status === 'ditolak') {
            $booking->room->update(['status' => 'tersedia']);
        }

        $booking->save();

        return back()->with('success', 'Status pengajuan sewa ' . $booking->booking_code . ' berhasil diperbarui!');
    }
}

