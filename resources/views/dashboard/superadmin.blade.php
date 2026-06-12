<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Superadmin</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 text-slate-800 flex">

    <aside id="sidebar"
        class="fixed inset-y-0 left-0 w-64 bg-slate-900 text-slate-100
               shadow-lg p-6 transform -translate-x-full md:translate-x-0
               transition-transform duration-300 z-30">

        <h2 class="text-lg font-semibold tracking-wide mb-8">
            SUPERADMIN
        </h2>

        <nav class="space-y-2 text-sm">

            <a href="{{ route('dashboard.superadmin') }}"
               class="block px-3 py-2 rounded hover:bg-slate-800 transition font-medium">
                Dashboard
            </a>

            <button id="menu-akun"
                class="w-full text-left px-3 py-2 rounded
                       hover:bg-slate-800 transition font-medium">
                Akun
                <span class="ml-2 text-xs opacity-70">▼</span>
            </button>

            <div id="submenu-akun" class="ml-4 space-y-1 hidden">
                <a href="{{ route('dashboard.create-admin') }}"
                   class="block px-3 py-2 rounded hover:bg-slate-800">
                    Akun Admin
                </a>
                <a href="{{ route('dashboard.create-user') }}"
                   class="block px-3 py-2 rounded hover:bg-slate-800">
                    Akun User
                </a>
                <a href="{{ route('dashboard.create-pimpinan') }}"
               class="block px-3 py-2 rounded hover:bg-slate-800">
                Akun Pimpinan
            </a>
            </div>

            <a href="{{ route('arsip.index') }}"
               class="block px-3 py-2 rounded hover:bg-slate-800 transition font-medium">
                Arsip
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    class="w-full text-left px-3 py-2 rounded
                           text-rose-400 hover:bg-slate-800 transition">
                    Logout
                </button>
            </form>

        </nav>
    </aside>

    <div class="flex-1 md:ml-64 min-h-screen">


        <nav class="bg-white border-b border-slate-200
                    flex items-center justify-between
                    px-6 py-4 sticky top-0 z-20">

            <div class="flex items-center gap-4">
                <button id="toggle-sidebar"
                    class="md:hidden text-slate-700 hover:text-slate-900">
                    ☰
                </button>
                <h1 class="text-lg font-semibold tracking-wide">
                    Dashboard Superadmin
                </h1>
            </div>
        </nav>

        <div class="p-6 space-y-6">

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                <div class="bg-white p-4 rounded-lg shadow-sm border-l-4 border-sky-500">
                    <p class="text-sm text-slate-500">Hari Ini</p>
                    <p class="text-2xl font-semibold">{{ $totalHariIni }}</p>
                </div>

                <div class="bg-white p-4 rounded-lg shadow-sm border-l-4 border-emerald-500">
                    <p class="text-sm text-slate-500">Minggu Ini</p>
                    <p class="text-2xl font-semibold">{{ $totalMingguIni }}</p>
                </div>

                <div class="bg-white p-4 rounded-lg shadow-sm border-l-4 border-amber-500">
                    <p class="text-sm text-slate-500">Bulan Ini</p>
                    <p class="text-2xl font-semibold">{{ $totalBulanIni }}</p>
                </div>

                <div class="bg-white p-4 rounded-lg shadow-sm border-l-4 border-rose-500">
                    <p class="text-sm text-slate-500">User Paling Aktif</p>
                    <p class="text-lg font-semibold">{{ $userPalingAktifName }}</p>
                </div>

            </div>

            <div class="bg-white p-6 rounded-lg shadow-sm">
                <h3 class="text-sm font-semibold mb-4">
                    Aktivitas Arsip Harian
                </h3>
                <canvas id="chartAktivitas" class="h-64 w-full"></canvas>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-sm">
                <h3 class="text-sm font-semibold mb-4">
                    Ringkasan Arsip
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div class="p-3 bg-slate-50 rounded">
                        Total Arsip
                        <span class="block text-lg font-semibold">
                            {{ $totalArsip }}
                        </span>
                    </div>
                    <div class="p-3 bg-slate-50 rounded">
                        Arsip Aktif
                        <span class="block text-lg font-semibold text-emerald-600">
                            {{ $arsipAktif }}
                        </span>
                    </div>
                    <div class="p-3 bg-slate-50 rounded">
                        Arsip Nonaktif
                        <span class="block text-lg font-semibold text-rose-600">
                            {{ $arsipNonaktif }}
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ctx = document.getElementById('chartAktivitas').getContext('2d');
        const chartData = @json($chartData);

        new Chart(ctx, {
        type: 'bar',
        data: {
            labels: Object.keys(chartData),
            datasets: [{
                data: Object.values(chartData),
                backgroundColor: 'rgba(51, 65, 85, 0.8)'
            }]
        },
        options: {
            responsive: true,
            plugins: { 
                legend: { display: false } 
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        stepSize: 1,
                        callback: function(value) {
                            return Number.isInteger(value) ? value : null;
                        }
                    }
                }
            }
        }
    });

        const menuBtn = document.getElementById('menu-akun');
        const submenu = document.getElementById('submenu-akun');
        menuBtn.onclick = () => submenu.classList.toggle('hidden');

        const toggleBtn = document.getElementById('toggle-sidebar');
        const sidebar = document.getElementById('sidebar');
        toggleBtn.onclick = () => sidebar.classList.toggle('-translate-x-full');
    </script>

</body>
</html>
