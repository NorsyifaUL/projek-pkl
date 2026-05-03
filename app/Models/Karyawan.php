<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $table = 'karyawans'; 

    protected $fillable = [
        'nama',
        'nik',
        'jabatan',
        'departemen',
        'tanggal_masuk',
        'status'
    ];
}
