<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    use HasFactory;

    protected $table = 'kamar';

    protected $guarded = [];

    protected $casts = [
        'harga_bulanan' => 'float',
    ];

    public function kost()
    {
        return $this->belongsTo(Kost::class, 'kost_id');
    }

    public function sewa()
    {
        return $this->hasMany(Sewa::class, 'kamar_id');
    }

    /**
     * Accessor untuk foto kamar (Mendukung URL eksternal maupun file upload storage lokal)
     */
    public function getFotoAttribute($value)
    {
        if (empty($value)) {
            return 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=600&q=80';
        }
        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }
        return asset('storage/' . ltrim($value, '/'));
    }

    /**
     * Memeriksa apakah kamar sedang disewa pada rentang tanggal tertentu (Anti Double Booking)
     */
    public function isAvailableBetween($startDate, $endDate): bool
    {
        if ($this->status !== 'tersedia') {
            return false;
        }

        return !$this->sewa()
            ->whereIn('status', ['menunggu_persetujuan', 'disetujui', 'aktif'])
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('tanggal_mulai', [$startDate, $endDate])
                      ->orWhereBetween('tanggal_selesai', [$startDate, $endDate])
                      ->orWhere(function ($q) use ($startDate, $endDate) {
                          $q->where('tanggal_mulai', '<=', $startDate)
                            ->where('tanggal_selesai', '>=', $endDate);
                      });
            })
            ->exists();
    }
}

