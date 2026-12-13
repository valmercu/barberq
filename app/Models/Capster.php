<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Capster extends Model
{
    protected $fillable = ['nama', 'no_hp', 'status', 'foto'];

    public function jadwalCapsters()
    {
        return $this->hasMany(JadwalCapster::class);
    }
}