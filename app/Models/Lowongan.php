<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lowongan extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi (fillable)
     */
    protected $fillable = [
        'judul',
        'departemen',
        'deskripsi',
        'tanggal_dibuka',
        'tanggal_ditutup',
        'status',
    ];

    /**
     * Relasi: Satu lowongan memiliki banyak pelamar
     */
    public function pelamar()
    {
        return $this->hasMany(Pelamar::class);
    }
}
