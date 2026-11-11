<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KtpAccessLog extends Model
{
    use HasFactory;

    protected $table = 'ktp_access_logs';

    public $timestamps = false;

    protected $guarded = [];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function penyewa()
    {
        return $this->belongsTo(Penyewa::class, 'penyewa_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'accessed_by');
    }
}

