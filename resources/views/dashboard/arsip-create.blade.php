<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Arsip</title>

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
           class="block px-3 py-2 rounded hover:bg-slate-800 font-medium">
            Dashboard
        </a>

        <button id="menu-akun"
            class="w-full text-left px-3 py-2 rounded hover:bg-slate-800 font-medium">
            Akun <span class="ml-2 text-xs opacity-70">▼</span>
        </button>

        <div id="submenu-akun" class="ml-4 space-y-1 hidden">
            <a href="{{ route('dashboard.create-admin') }}" class="block px-3 py-2 rounded hover:bg-slate-800">
                Akun Admin
            </a>
            <a href="{{ route('dashboard.create-user') }}" class="block px-3 py-2 rounded hover:bg-slate-800">
                Akun User
            </a>
            <a href="{{ route('dashboard.create-pimpinan') }}" class="block px-3 py-2 rounded hover:bg-slate-800">
                Akun Pimpinan
            </a>
        </div>

        <a href="{{ route('arsip.index') }}"
           class="block px-3 py-2 rounded bg-slate-800 font-medium">
            Arsip
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="w-full text-left px-3 py-2 rounded text-rose-400 hover:bg-slate-800">
                Logout
            </button>
        </form>

    </nav>
</aside>

<div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">

    <h2 class="text-xl font-bold mb-4">Tambah Arsip / Surat</h2>

    <form action="{{ route('arsip.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
            <label class="block font-medium">Judul Surat</label>
            <input type="text" name="judul"
                   class="w-full border rounded px-3 py-2"
                   required>
        </div>

        <div class="mb-4">
            <label class="block font-medium">Kategori</label>
            <select name="kategori" class="w-full border rounded px-3 py-2" required>
                <option value="">-- Pilih Kategori --</option>
                <option value="Undangan">Undangan</option>
                <option value="Pengumuman">Pengumuman</option>
                <option value="Permohonan">Permohonan</option>
                <option value="Laporan">Laporan</option>
                <option value="Lainnya">Lainnya</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block font-medium">Tipe Surat</label>
            <select name="tipe" class="w-full border rounded px-3 py-2" required>
                <option value="arsip">Arsip</option>
                <option value="masuk">Surat Masuk</option>
                <option value="keluar">Surat Keluar</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block font-medium">Isi Surat</label>
            <textarea name="isi"
                      class="w-full border rounded px-3 py-2"
                      rows="5"
                      required></textarea>
        </div>

        <div class="mb-4">
            <label class="block font-medium">Upload File (Scan)</label>
            <input type="file" name="file"
                   accept=".pdf,.jpg,.jpeg,.png"
                   class="w-full border rounded px-3 py-2">
            <small class="text-gray-500">PDF / JPG / PNG (Max 2MB)</small>
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('arsip.index') }}"
               class="px-4 py-2 bg-gray-300 rounded">
                Batal
            </a>

            <button type="submit"
                    class="px-4 py-2 bg-emerald-600 text-white rounded hover:bg-emerald-700">
                Simpan
            </button>
        </div>
    </form>

</div>

<script>
    document.getElementById('menu-akun').onclick =
        () => document.getElementById('submenu-akun').classList.toggle('hidden');

    document.getElementById('toggle-sidebar').onclick =
        () => document.getElementById('sidebar').classList.toggle('-translate-x-full');
</script>

</body>
</html>
