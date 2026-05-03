<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | sytem Recruitment </title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100">

<!-- TOPBAR -->
<header class="bg-blue-700 text-white h-14 flex items-center justify-between px-6 shadow">
    <h1 class="font-semibold">PT. Putra Bangun Bersama</h1>

    <div class="flex items-center gap-4">
        <span class="text-sm">admin</span>
        <form method="POST" action="/logout">
            @csrf
            <button class="bg-red-500 px-3 py-1 rounded text-sm hover:bg-red-600">
                Logout
            </button>
        </form>
    </div>
</header>

<div class="flex min-h-[calc(100vh-56px)]">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-white border-r px-4 py-6">
        <h2 class="text-x1 font-bold text-blue-700 mb-6">
            System Recruitment
        </h2>

        <nav class="space-y-1 text-sm">

            <a href="/admin/dashboard"
               class="flex items-center gap-2 px-3 py-2 rounded
               {{ request()->is('admin/dashboard') ? 'bg-blue-600 text-white' : 'hover:bg-blue-100' }}">
                🏠 Dashboard
            </a>

            <a href="/admin/karyawan"
               class="flex items-center gap-2 px-3 py-2 rounded
               {{ request()->is('admin/karyawan*') ? 'bg-blue-600 text-white' : 'hover:bg-blue-100' }}">
                👥 Data Karyawan
            </a>

            <!-- DROPDOWN -->
            @php
                $rekrut = request()->is('admin/lowongan*')
                        || request()->is('admin/pelamar*')
                        || request()->is('admin/mcu*')
                        || request()->is('admin/spk*');
            @endphp

            <div>
                <button onclick="toggleMenu()"
                    class="w-full flex justify-between items-center px-3 py-2 rounded
                    {{ $rekrut ? 'bg-blue-600 text-white' : 'hover:bg-blue-100' }}">
                    👤 Rekrut Karyawan
                    <span id="arrow">{{ $rekrut ? '▲' : '▼' }}</span>
                </button>

                <div id="submenu" class="ml-6 mt-1 space-y-1 {{ $rekrut ? '' : 'hidden' }}">
                    <a href="/admin/lowongan" class="block hover:text-blue-600">Lowongan</a>
                    <a href="/admin/pelamar" class="block hover:text-blue-600">Pelamar</a>
                    <a href="/admin/mcu" class="block hover:text-blue-600">MCU</a>
                    <a href="/admin/spk" class="block hover:text-blue-600">SPK</a>
                </div>
            </div>

            <a href="/admin/monitoring"
               class="flex items-center gap-2 px-3 py-2 rounded
               {{ request()->is('admin/monitoring*') ? 'bg-blue-600 text-white' : 'hover:bg-blue-100' }}">
                📊 Monitoring
            </a>

        </nav>
    </aside>

    <!-- CONTENT -->
    <main class="flex-1 p-6">
        <div class="bg-white rounded shadow p-6">
            @yield('content')
        </div>
    </main>

</div>

<script>
function toggleMenu() {
    document.getElementById('submenu').classList.toggle('hidden');
}
</script>

</body>
</html>
