<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $guarded = [];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status_aktif' => 'boolean',
        ];
    }

    // Role Helper Methods
    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'pemilik_web']);
    }

    public function isPemilikWeb(): bool
    {
        return $this->role === 'pemilik_web';
    }

    public function isPemilikKost(): bool
    {
        return $this->role === 'pemilik_kost';
    }

    public function isPenyewa(): bool
    {
        return $this->role === 'penyewa';
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($this->avatar)) {
            return asset('storage/' . $this->avatar);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=2563eb&color=fff&bold=true';
    }

    // Relationships
    public function penyewa()
    {
        return $this->hasOne(Penyewa::class);
    }

    public function kosts()
    {
        return $this->hasMany(Kost::class, 'pemilik_id');
    }

    public function favorites()
    {
        return $this->belongsToMany(Kost::class, 'kost_favorit', 'user_id', 'kost_id')->withTimestamps();
    }
}
