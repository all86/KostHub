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
        // 1. Sesuaikan tabel users
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                // Role: 'admin', 'pemilik_web', 'pemilik_kost', 'penyewa'
                $table->string('role')->default('penyewa')->after('email');
            }
            if (!Schema::hasColumn('users', 'no_hp')) {
                $table->string('no_hp')->nullable()->after('password');
            }
            if (!Schema::hasColumn('users', 'status_aktif')) {
                $table->boolean('status_aktif')->default(true)->after('no_hp');
            }
            if (!Schema::hasColumn('users', 'avatar')) {
                $table->string('avatar')->nullable()->after('status_aktif');
            }
        });

        // 2. Tabel Baru: kost
        if (!Schema::hasTable('kost')) {
            Schema::create('kost', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pemilik_id')->constrained('users')->onDelete('cascade');
                $table->string('nama');
                $table->string('slug')->unique();
                $table->text('alamat');
                $table->text('deskripsi')->nullable();
                $table->decimal('latitude', 10, 7)->index();
                $table->decimal('longitude', 10, 7)->index();
                $table->enum('jenis', ['putra', 'putri', 'campur'])->default('campur');
                $table->text('fasilitas')->nullable(); // JSON / string fasilitas
                $table->text('foto')->nullable(); // JSON array foto kost
                $table->string('foto_utama')->nullable();
                $table->enum('status_verifikasi', ['pending', 'disetujui', 'ditolak'])->default('pending');
                $table->text('catatan_verifikasi')->nullable();
                $table->timestamps();
            });
        }

        // 3. Tabel kamar: tambahkan kost_id jika belum ada
        if (!Schema::hasTable('kamar')) {
            Schema::create('kamar', function (Blueprint $table) {
                $table->id();
                $table->foreignId('kost_id')->constrained('kost')->onDelete('cascade');
                $table->string('nomor_kamar');
                $table->string('tipe')->default('Standard');
                $table->decimal('harga_bulanan', 12, 2);
                $table->string('ukuran')->default('3x4 m');
                $table->text('fasilitas')->nullable();
                $table->string('foto')->nullable();
                $table->enum('status', ['tersedia', 'terisi', 'pemeliharaan'])->default('tersedia');
                $table->timestamps();
            });
        } else {
            Schema::table('kamar', function (Blueprint $table) {
                if (!Schema::hasColumn('kamar', 'kost_id')) {
                    $table->foreignId('kost_id')->after('id')->nullable()->constrained('kost')->onDelete('cascade');
                }
            });
        }

        // 4. Tabel penyewa (Profil & Identitas KTP Aman)
        if (!Schema::hasTable('penyewa')) {
            Schema::create('penyewa', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->string('nama_lengkap');
                $table->string('no_hp');
                $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
                $table->string('pekerjaan')->nullable();
                $table->string('kontak_darurat')->nullable();
                
                // Kolom KTP & NIK Terenkripsi
                $table->text('nik')->nullable(); // Enkripsi via cast 'encrypted'
                $table->string('nik_hash', 64)->nullable()->unique(); // SHA-256 hash untuk cek duplikasi tanpa dekripsi
                $table->string('foto_ktp')->nullable(); // Path di storage/app/private/ktp
                $table->enum('status_verifikasi_ktp', ['belum_diunggah', 'menunggu', 'terverifikasi', 'ditolak'])->default('belum_diunggah');
                $table->text('catatan_verifikasi')->nullable();
                $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('diverifikasi_pada')->nullable();
                $table->boolean('persetujuan_pdp')->default(false);

                $table->timestamps();
            });
        }

        // 5. Tabel sewa (Aturan Anti Double-Booking)
        if (!Schema::hasTable('sewa')) {
            Schema::create('sewa', function (Blueprint $table) {
                $table->id();
                $table->string('kode_sewa', 20)->unique();
                $table->foreignId('kamar_id')->constrained('kamar')->onDelete('cascade');
                $table->foreignId('penyewa_id')->constrained('penyewa')->onDelete('cascade');
                $table->date('tanggal_mulai');
                $table->date('tanggal_selesai');
                $table->integer('durasi_bulan')->default(1);
                $table->decimal('total_harga', 12, 2);
                $table->enum('status', ['menunggu_persetujuan', 'disetujui', 'ditolak', 'aktif', 'selesai', 'batal'])->default('menunggu_persetujuan');
                $table->text('catatan_pemilik')->nullable();
                $table->timestamps();
            });
        }

        // 6. Tabel pembayaran
        if (!Schema::hasTable('pembayaran')) {
            Schema::create('pembayaran', function (Blueprint $table) {
                $table->id();
                $table->foreignId('sewa_id')->constrained('sewa')->onDelete('cascade');
                $table->string('kode_transaksi', 30)->unique();
                $table->decimal('jumlah', 12, 2);
                $table->string('metode_pembayaran')->default('Transfer Bank');
                $table->string('bukti_transfer')->nullable();
                $table->enum('status', ['menunggu_konfirmasi', 'lunas', 'ditolak'])->default('menunggu_konfirmasi');
                $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('diverifikasi_pada')->nullable();
                $table->text('catatan')->nullable();
                $table->timestamps();
            });
        }

        // 7. Tabel Log Akses KTP (Audit Trail Kepatuhan UU PDP)
        if (!Schema::hasTable('ktp_access_logs')) {
            Schema::create('ktp_access_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('penyewa_id')->constrained('penyewa')->onDelete('cascade');
                $table->foreignId('accessed_by')->constrained('users')->onDelete('cascade');
                $table->string('alasan_akses');
                $table->string('ip_address', 45)->nullable();
                $table->string('user_agent')->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }

        // 8. Tabel Favorit Kost Pengguna
        if (!Schema::hasTable('kost_favorit')) {
            Schema::create('kost_favorit', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('kost_id')->constrained('kost')->onDelete('cascade');
                $table->timestamps();
                $table->unique(['user_id', 'kost_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kost_favorit');
        Schema::dropIfExists('ktp_access_logs');
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('sewa');
        Schema::dropIfExists('penyewa');
        Schema::dropIfExists('kamar');
        Schema::dropIfExists('kost');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'no_hp', 'status_aktif', 'avatar']);
        });
    }
};
