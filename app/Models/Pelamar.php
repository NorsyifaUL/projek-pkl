<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelamar extends Model
{
    use HasFactory;

    protected $fillable = [
        'lowongan_id',
        'nama',
        'email',
        'umur',
        'jabatan',
        'estate',
        'no_hp',
        'alamat',
        'status',
        'berkas',
    ];

    // ✅ RELASI KE LOWONGAN
    public function lowongan()
    {
        return $this->belongsTo(Lowongan::class, 'lowongan_id');
    }

    // ✅ RELASI MCU (tetap)
    public function mcu()
    {
        return $this->hasOne(Mcu::class, 'pelamar_id');
    }
    public function spk()
    {
        return $this->hasOne(Spk::class, 'pelamar_id');
    }
}
