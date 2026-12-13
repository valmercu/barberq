<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LayananHarga extends Model
{
    protected $fillable = ['nama_layanan', 'harga', 'durasi'];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}