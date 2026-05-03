<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mcu extends Model
{
    use HasFactory;

    protected $fillable = [
    'pelamar_id',
    'nomor_surat',
    'tanggal_mcu',
    'status_kesehatan',
    'hasil',
    'catatan',
    'file_hasil_mcu',
    'afdeling',
    'kemandoran',
];



    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }
    public function pelamar()
{
    return $this->belongsTo(Pelamar::class);
}
}
