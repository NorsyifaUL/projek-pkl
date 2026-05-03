@extends('admin.dashboard')

@section('content')

<h1 class="text-2xl font-bold mb-6 text-gray-700">Dashboard</h1>

<!-- GRID CARD -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

    <!-- Card Karyawan -->
    <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition">
        <div class="flex items-center gap-4">
            <div class="bg-blue-600 text-white w-12 h-12 flex items-center justify-center rounded-lg text-xl">👥</div>
            <div>
                <p class="text-gray-600 text-sm">Total Karyawan</p>
                <p class="text-2xl font-bold text-gray-700">{{ $total_karyawan }}</p>
            </div>
        </div>
    </div>

    <!-- Card Lowongan -->
    <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition">
        <div class="flex items-center gap-4">
            <div class="bg-green-600 text-white w-12 h-12 flex items-center justify-center rounded-lg text-xl">📄</div>
            <div>
                <p class="text-gray-600 text-sm">Total Lowongan</p>
                <p class="text-2xl font-bold text-gray-700">{{ $total_lowongan }}</p>
            </div>
        </div>
    </div>

    <!-- Card Pelamar -->
    <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition">
        <div class="flex items-center gap-4">
            <div class="bg-yellow-500 text-white w-12 h-12 flex items-center justify-center rounded-lg text-xl">🧑‍💼</div>
            <div>
                <p class="text-gray-600 text-sm">Total Pelamar</p>
                <p class="text-2xl font-bold text-gray-700">{{ $total_pelamar }}</p>
            </div>
        </div>
    </div>

    <!-- Card MCU -->
    <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition">
        <div class="flex items-center gap-4">
            <div class="bg-purple-600 text-white w-12 h-12 flex items-center justify-center rounded-lg text-xl">🩺</div>
            <div>
                <p class="text-gray-600 text-sm">Total MCU</p>
                <p class="text-2xl font-bold text-gray-700">{{ $total_mcu }}</p>
            </div>
        </div>
    </div>

    <!-- Card SPK -->
    <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition">
        <div class="flex items-center gap-4">
            <div class="bg-red-600 text-white w-12 h-12 flex items-center justify-center rounded-lg text-xl">📑</div>
            <div>
                <p class="text-gray-600 text-sm">Total SPK</p>
                <p class="text-2xl font-bold text-gray-700">{{ $total_spk }}</p>
            </div>
        </div>
    </div>

</div>

@endsection
