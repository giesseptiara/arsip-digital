<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Surat - Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex min-h-screen">

    <aside id="sidebar" class="fixed inset-y-0 left-0 w-64 bg-white shadow p-6 transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-30">
        <h2 class="text-2xl font-bold mb-8">Admin</h2>
        <nav class="space-y-4">
            <a href="{{ route('dashboard.admin') }}" class="block text-gray-700 hover:text-blue-500 font-semibold">Dashboard</a>
            <a href="{{ route('admin.surat.create') }}" class="block text-blue-500 font-semibold">Tambah Surat</a>
            <a href="{{ route('admin.surat.masuk') }}" class="block text-gray-700 hover:text-blue-500 font-semibold">Surat Masuk</a>
            <a href="{{ route('admin.surat.keluar') }}" class="block text-gray-700 hover:text-blue-500 font-semibold">Surat Keluar</a>
            <a href="{{ route('admin.bankarsip') }}" class="block text-gray-700 hover:text-blue-500 font-semibold">Bank Arsip</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-left text-red-500 font-semibold mt-4">Logout</button>
            </form>
        </nav>
    </aside>

    <div class="flex-1 md:ml-64 flex flex-col min-h-screen">

        <nav class="bg-white shadow flex items-center justify-between px-4 py-4 sticky top-0 z-20">
            <div class="flex items-center">
                <button id="toggle-sidebar" class="md:hidden mr-4 text-gray-700 hover:text-blue-500">&#9776;</button>
                <h1 class="text-2xl font-bold">Tambah Surat</h1>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-red-500 font-semibold">Logout</button>
            </form>
        </nav>

        <div class="p-6 space-y-8">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 p-3 rounded mb-4 text-sm">
                    <ul class="list-disc ml-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="bg-white p-6 rounded shadow">
                <h2 class="text-lg font-bold mb-4">Form Tambah Surat</h2>

                <form method="POST" action="{{ route('admin.surat.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @csrf

                    <div class="col-span-1 md:col-span-2">
                        <label class="block text-sm font-medium mb-1">Judul Surat</label>
                        <input type="text" name="judul" value="{{ old('judul') }}" required
                               class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Tipe Surat</label>
                        <select name="jenis" required
                                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <option value="">Pilih Tipe</option>
                            <option value="masuk" {{ old('jenis') == 'masuk' ? 'selected' : '' }}>Masuk</option>
                            <option value="keluar" {{ old('jenis') == 'keluar' ? 'selected' : '' }}>Keluar</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Tanggal Surat</label>
                        <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat') }}" required
                               class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Kategori</label>
                        <input type="text" name="kategori" value="{{ old('kategori') }}" required
                               class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Pengirim</label>
                        <input type="text" name="pengirim" value="{{ old('pengirim') }}"
                               class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Penerima</label>
                        <input type="text" name="penerima" value="{{ old('penerima') }}"
                               class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <label class="block text-sm font-medium mb-1">Isi Surat (opsional jika upload file)</label>
                        <textarea name="isi" rows="4"
                                  class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">{{ old('isi') }}</textarea>
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <label class="block text-sm font-medium mb-1">File Surat / Scan / Kamera</label>
                        <input type="file" name="file" accept="image/*,.pdf" capture="environment"
                               class="w-full border border-gray-300 rounded px-3 py-2">
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <button type="submit"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded">
                            Simpan Surat
                        </button>
                    </div>
                </form>
            </section>

            <section class="bg-white p-6 rounded shadow">
                <h2 class="text-lg font-bold mb-4">Riwayat Surat</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left">Judul</th>
                                <th class="px-4 py-2 text-left">Tipe</th>
                                <th class="px-4 py-2 text-left">Tanggal</th>
                                <th class="px-4 py-2 text-left">Kategori</th>
                                <th class="px-4 py-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y">
                            @forelse($surats ?? [] as $s)
                                <tr>
                                    <td class="px-4 py-2">{{ $s->judul }}</td>
                                    <td class="px-4 py-2">{{ ucfirst($s->tipe) }}</td>
                                    <td class="px-4 py-2">{{ $s->tanggal_surat }}</td>
                                    <td class="px-4 py-2">{{ $s->kategori }}</td>
                                    <td class="px-4 py-2 text-center">
                                        @if($s->file)
                                            <a href="{{ asset('storage/'.$s->file) }}" target="_blank" class="text-blue-600 hover:underline">Lihat File</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-gray-500">Belum ada surat</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    <script>
        document.getElementById('toggle-sidebar').addEventListener('click', () => {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
        });
    </script>

</body>
</html>
