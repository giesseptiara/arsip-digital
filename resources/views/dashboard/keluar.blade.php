<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Surat Keluar - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex">

    <aside id="sidebar" class="fixed inset-y-0 left-0 w-64 bg-white shadow p-6 transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-30">
        <h2 class="text-2xl font-bold mb-8">Admin</h2>
        <nav class="space-y-4">
            <a href="{{ route('dashboard.admin') }}" class="block text-gray-700 hover:text-blue-500 font-semibold">Dashboard</a>
            <a href="{{ route('admin.surat.create') }}" class="block text-gray-700 hover:text-blue-500 font-semibold">Tambah Data</a>
            <a href="{{ route('admin.surat.masuk') }}" class="block text-gray-700 hover:text-blue-500 font-semibold">Surat Masuk</a>
            <a href="{{ route('admin.surat.keluar') }}" class="block text-blue-600 font-semibold">Surat Keluar</a>
            <a href="{{ route('admin.bankarsip') }}" class="block text-gray-700 hover:text-blue-500 font-semibold">Bank Arsip</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-left text-red-500 font-semibold mt-4">Logout</button>
            </form>
        </nav>
    </aside>

    <div class="flex-1 md:ml-64 min-h-screen">
        <nav class="bg-white shadow flex items-center justify-between px-4 py-4">
            <div class="flex items-center">
                <button id="toggle-sidebar" class="md:hidden mr-4 text-gray-700 hover:text-blue-500">&#9776;</button>
                <h1 class="text-2xl font-bold">Surat Keluar</h1>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-red-500">Logout</button>
            </form>
        </nav>

        <div class="p-6 space-y-6">
            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-lg font-bold mb-4">Daftar Surat Keluar</h3>
                
                @if($surats->isEmpty())
                    <p class="text-gray-500">Belum ada surat keluar.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse">
                            <thead class="bg-gray-100 text-gray-700">
                                <tr>
                                    <th class="px-4 py-3 text-left">Judul</th>
                                    <th class="px-4 py-3 text-left">Tanggal Surat</th>
                                    <th class="px-4 py-3 text-left">Jenis</th>
                                    <th class="px-4 py-3 text-left">Status</th>
                                    <th class="px-4 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($surats as $surat)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3">{{ $surat->judul }}</td>
                                        <td class="px-4 py-3">{{ $surat->tanggal_surat }}</td>
                                        <td class="px-4 py-3 capitalize">{{ $surat->jenis }}</td>
                                        <td class="px-4 py-3">
                                            <span class="
                                                px-2 py-1 rounded text-xs font-semibold
                                                {{ $surat->status == 'baru' ? 'bg-blue-100 text-blue-600' : '' }}
                                                {{ $surat->status == 'diproses' ? 'bg-yellow-100 text-yellow-600' : '' }}
                                                {{ $surat->status == 'dibalas' ? 'bg-green-100 text-green-600' : '' }}
                                            ">
                                                {{ ucfirst($surat->status) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <a href="{{ asset('storage/'.$surat->file) }}" target="_blank" class="text-blue-500 hover:underline">Lihat</a>
                                            <form action="{{ route('admin.surat.destroy', $surat->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 ml-3 hover:underline" onclick="return confirm('Yakin hapus surat ini?')">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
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
