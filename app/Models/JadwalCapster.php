<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalCapster extends Model
{
    protected $fillable = [
        'capster_id',
        'tanggal',
        'is_aktif',
        'keterangan',
        'is_deleted'
    ];

    public function capster()
    {
        return $this->belongsTo(Capster::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}