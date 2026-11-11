<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add role & phone to users table
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('user'); // 'admin' or 'user'
            }
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable();
            }
            if (!Schema::hasColumn('users', 'institution')) {
                $table->string('institution')->nullable();
            }
        });

        // Tabel Tempat Kos (Multi-Kost)
        Schema::create('kosts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('gender_type'); // Putra, Putri, Campur
            $table->string('city');
            $table->text('address');
            $table->text('description')->nullable();
            $table->text('rules')->nullable();
            $table->text('facilities')->nullable(); // JSON / comma-separated string
            $table->string('thumbnail')->nullable();
            $table->text('images')->nullable(); // JSON array
            $table->decimal('starting_price', 12, 2)->default(0);
            $table->string('manager_name')->nullable();
            $table->string('manager_phone')->nullable();
            $table->timestamps();
        });

        // Tabel Kamar (Milik Tempat Kos tertentu)
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kost_id')->constrained('kosts')->onDelete('cascade');
            $table->string('room_number'); // e.g. "Kamar 101", "Deluxe A-02"
            $table->string('type_name'); // e.g. "Standard", "Deluxe", "VIP"
            $table->string('size')->default('3x3 m');
            $table->decimal('price_per_month', 12, 2);
            $table->string('status')->default('tersedia'); // 'tersedia', 'terisi', 'perbaikan'
            $table->text('facilities')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });

        // Tabel Pengajuan Sewa (Booking)
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('kost_id')->constrained('kosts')->onDelete('cascade');
            $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
            
            // Biodata penyewa
            $table->string('tenant_name');
            $table->string('tenant_phone');
            $table->string('tenant_email')->nullable();
            $table->string('tenant_id_number')->nullable(); // NIK / NIM
            $table->string('id_card_file')->nullable(); // KTP / KTM simulation
            
            // Detail durasi & tanggal sewa
            $table->date('check_in_date');
            $table->integer('duration_months')->default(1);
            $table->decimal('price_per_month', 12, 2);
            $table->decimal('deposit_amount', 12, 2)->default(200000);
            $table->decimal('total_amount', 12, 2);

            // Status Pengajuan & Pembayaran
            // Status: 'menunggu_verifikasi', 'disetujui', 'ditolak', 'selesai'
            $table->string('status')->default('menunggu_verifikasi');
            // Payment status: 'belum_bayar', 'menunggu_konfirmasi', 'lunas', 'batal'
            $table->string('payment_status')->default('belum_bayar');
            $table->string('payment_method')->nullable(); // 'Transfer BCA', 'Mandiri', 'QRIS'
            $table->string('payment_proof_file')->nullable(); // Simulasi bukti bayar
            $table->timestamp('paid_at')->nullable();
            $table->text('admin_note')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('rooms');
        Schema::dropIfExists('kosts');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'institution']);
        });
    }
};
