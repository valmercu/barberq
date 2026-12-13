<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'kode_booking',
        'jadwal_capster_id',
        'pelanggan_id',
        'layanan_harga_id',
        'slot_jam',
        'waktu_pesan',
        'status',
        'keterangan_batal',
    ];

    public function jadwalCapster()
    {
        return $this->belongsTo(JadwalCapster::class);
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function layananHarga()
    {
        return $this->belongsTo(LayananHarga::class);
    }

    public function scopeRiwayat($query)
    {
        return $query->with(['pelanggan', 'layananHarga', 'jadwalCapster.capster'])
            ->whereIn('status', ['Selesai', 'Dibatalkan', 'Lewat Jadwal'])
            ->orderByDesc('updated_at');
    }


}