<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bank Arsip - Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex">

    <!-- SIDEBAR -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 w-64 bg-white shadow p-6 transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-30">
        <h2 class="text-2xl font-bold mb-8">Admin</h2>
        <nav class="space-y-4">
            <a href="{{ route('dashboard.admin') }}" class="block text-gray-700 hover:text-blue-500 font-semibold">Dashboard</a>
            <a href="{{ route('admin.surat.create') }}" class="block text-gray-700 hover:text-blue-500 font-semibold">Tambah Surat</a>
            <a href="{{ route('admin.surat.masuk') }}" class="block text-gray-700 hover:text-blue-500 font-semibold">Surat Masuk</a>
            <a href="{{ route('admin.surat.keluar') }}" class="block text-gray-700 hover:text-blue-500 font-semibold">Surat Keluar</a>
            <a href="{{ route('admin.bankarsip') }}" class="block text-blue-500 font-semibold">Bank Arsip</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-left text-red-500 font-semibold mt-4">Logout</button>
            </form>
        </nav>
    </aside>

    <!-- MAIN -->
    <div class="flex-1 md:ml-64 min-h-screen">
        <!-- NAVBAR -->
        <nav class="bg-white shadow flex items-center justify-between px-4 py-4 sticky top-0 z-20">
            <div class="flex items-center">
                <button id="toggle-sidebar" class="md:hidden mr-4 text-gray-700 hover:text-blue-500">&#9776;</button>
                <h1 class="text-2xl font-bold">Bank Arsip</h1>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-red-500 hover:underline">Logout</button>
            </form>
        </nav>

        <!-- CONTENT -->
        <div class="p-6 space-y-6">
            <!-- SEARCH BAR -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <form method="GET" action="{{ route('admin.bankarsip') }}" class="flex gap-2 w-full md:w-auto">
                    <input type="text" name="q" placeholder="Cari arsip (TF-IDF Search)..." value="{{ request('q') }}"
                        class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 w-full md:w-80">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Cari</button>
                </form>
            </div>

            <!-- TABLE -->
            <div class="bg-white rounded shadow overflow-x-auto">
                <table class="min-w-full text-sm text-left">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-4 py-3">Judul</th>
                            <th class="px-4 py-3">Tanggal Surat</th>
                            <th class="px-4 py-3">Jenis</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">File</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($surats as $surat)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium">{{ $surat->judul }}</td>
                                <td class="px-4 py-3">{{ $surat->tanggal_surat }}</td>
                                <td class="px-4 py-3 capitalize">{{ $surat->jenis }}</td>
                                <td class="px-4 py-3">
                                    <span class="
                                        px-2 py-1 rounded text-xs font-semibold
                                        {{ $surat->status == 'baru' ? 'bg-blue-100 text-blue-600' : '' }}
                                        {{ $surat->status == 'diproses' ? 'bg-yellow-100 text-yellow-600' : '' }}
                                        {{ $surat->status == 'dibalas' ? 'bg-green-100 text-green-600' : '' }}
                                        {{ $surat->status == 'diterima' ? 'bg-gray-100 text-gray-600' : '' }}
                                    ">
                                        {{ ucfirst($surat->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    @if($surat->file)
                                        <a href="{{ asset('storage/'.$surat->file) }}" target="_blank" class="text-blue-600 hover:underline">Lihat</a>
                                    @else
                                        <span class="text-gray-400">Tidak ada file</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-gray-500">Belum ada arsip ditemukan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('toggle-sidebar').addEventListener('click', () => {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
        });
    </script>
</body>
</html>
