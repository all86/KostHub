<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class Penyewa extends Model
{
    use HasFactory;

    protected $table = 'penyewa';

    protected $guarded = [];

    protected $casts = [
        'persetujuan_pdp' => 'boolean',
        'diverifikasi_pada' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function sewa()
    {
        return $this->hasMany(Sewa::class, 'penyewa_id');
    }

    public function accessLogs()
    {
        return $this->hasMany(KtpAccessLog::class, 'penyewa_id');
    }

    /**
     * Mutator NIK: Otomatis enkripsi string NIK dan simpan hash SHA-256 untuk cek duplikasi
     */
    public function setNikAttribute($value)
    {
        if (!empty($value)) {
            $this->attributes['nik'] = Crypt::encryptString((string) $value);
            $this->attributes['nik_hash'] = hash('sha256', (string) $value);
        } else {
            $this->attributes['nik'] = null;
            $this->attributes['nik_hash'] = null;
        }
    }

    /**
     * Accessor NIK: Dekripsi dengan aman, jika gagal atau belum terenkripsi fallback ke raw value
     */
    public function getNikAttribute($value)
    {
        if (empty($value)) {
            return null;
        }

        try {
            return Crypt::decryptString($value);
        } catch (\Throwable $e) {
            return $value;
        }
    }

    /**
     * Accessor NIK Tersamarkan (Masked NIK)
     * Contoh: 3174123456780001 -> 3174••••••••0001
     */
    public function getMaskedNikAttribute(): string
    {
        $rawNik = (string) $this->nik;
        if (strlen($rawNik) < 8) {
            return '••••••••';
        }

        $prefix = substr($rawNik, 0, 4);
        $suffix = substr($rawNik, -4);
        return $prefix . '••••••••' . $suffix;
    }

    /**
     * Cek apakah penyewa berhak mengajukan sewa (KTP sudah terverifikasi)
     */
    public function canBook(): bool
    {
        return $this->status_verifikasi_ktp === 'terverifikasi';
    }
}


