<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Spk extends Model
{
    use HasFactory;

    protected $table = 'spks';

    /**
     * Field yang boleh diisi secara massal (Mass Assignment)
     * DISESUAIKAN: Menghapus kolom yang tidak ada di database (alamat, umur, jabatan, estate)
     */
    protected $fillable = [
        // Relasi dan Dokumen Utama
        'pelamar_id',
        'nomor_spk',
        'tanggal_spk',

        // Data Pribadi Dasar (Sesuai kolom 5-12 di database Anda)
        'nik_ktp',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'pendidikan',
        'agama',
        'status_perkawinan',
        'ibu_kandung',

        // Data Tambahan (Hanya email yang ada di kolom 18 database Anda)
        'email',

        // Data Penempatan Kerja (Kolom 13-15)
        'afdeling',
        'tanggal_masuk_kerja',
        'rekening_bni',
    ];

    /**
     * Casting tipe data
     */
    protected $casts = [
        'tanggal_spk'         => 'date',
        'tanggal_lahir'       => 'date',
        'tanggal_masuk_kerja' => 'date',
    ];

    /**
     * Relasi: Satu SPK dimiliki oleh satu Pelamar
     */
    public function pelamar()
    {
        return $this->belongsTo(Pelamar::class, 'pelamar_id');
    }
}