<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Riwayat extends Model
{
    protected $fillable = [
        'jadwal_capster_id',
        'booking_id',
        'jenis_aktivitas',
        'keterangan',
        'waktu_tercatat'
    ];

    public function jadwalCapster()
    {
        return $this->belongsTo(JadwalCapster::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}