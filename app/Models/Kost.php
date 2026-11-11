<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Kost extends Model
{
    use HasFactory;

    protected $table = 'kost';

    protected $guarded = [];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'foto' => 'array',
    ];

    public function pemilik()
    {
        return $this->belongsTo(User::class, 'pemilik_id');
    }

    public function kamar()
    {
        return $this->hasMany(Kamar::class, 'kost_id');
    }

    public function kamarTersedia()
    {
        return $this->hasMany(Kamar::class, 'kost_id')->where('status', 'tersedia');
    }

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'kost_favorit', 'kost_id', 'user_id')->withTimestamps();
    }

    /**
     * Hitung jarak dua titik koordinat dalam Kilometer menggunakan PHP
     */
    public static function calculateDistance($lat1, $lon1, $lat2, $lon2): float
    {
        $earthRadius = 6371; // km
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    public function getHargaTermurahAttribute()
    {
        return $this->kamar()->min('harga_bulanan') ?? 0;
    }
}
