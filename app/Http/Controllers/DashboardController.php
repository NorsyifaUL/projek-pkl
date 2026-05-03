<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Karyawan;
use App\Models\Lowongan;
use App\Models\Pelamar;
use App\Models\Mcu;
use App\Models\Spk;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard.index', [
            'total_karyawan' => Karyawan::count(),
            'total_lowongan' => Lowongan::count(),
            'total_pelamar' => Pelamar::count(),
            'total_mcu' => Mcu::count(),
            'total_spk' => Spk::count(),
        ]);
    }
}
