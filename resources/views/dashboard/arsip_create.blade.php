<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Arsip</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 text-slate-800">

<nav class="bg-white border-b border-slate-200 px-6 py-4 flex justify-between items-center sticky top-0 z-20">
    <h1 class="text-lg font-semibold tracking-wide">
        Tambah Arsip
    </h1>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="text-rose-500 text-sm hover:underline">
            Logout
        </button>
    </form>
</nav>

<main class="max-w-4xl mx-auto p-6">

    <div class="bg-white p-6 rounded-xl shadow">

        <h2 class="text-xl font-bold mb-6">
            Form Tambah Arsip / Surat
        </h2>

        <form action="{{ route('admin.arsip.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-5">

            @csrf

            {{-- JUDUL --}}
            <div>
                <label class="block font-medium mb-1">
                    Judul Surat
                </label>
                <input type="text"
                       name="judul"
                       required
                       class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-slate-400">
            </div>

            {{-- TANGGAL SURAT --}}
            <div>
                <label class="block font-medium mb-1">
                    Tanggal Surat
                </label>
                <input type="date"
                       name="tanggal_surat"
                       required
                       class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-slate-400">
                <p class="text-sm text-slate-500 mt-1">
                    Tanggal resmi yang tertera pada surat
                </p>
            </div>

            {{-- KATEGORI --}}
            <div>
                <label class="block font-medium mb-1">
                    Kategori
                </label>
                <select name="kategori"
                        required
                        class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-slate-400">
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Undangan">Undangan</option>
                    <option value="Pengumuman">Pengumuman</option>
                    <option value="Permohonan">Permohonan</option>
                    <option value="Laporan">Laporan</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            {{-- TIPE --}}
            <div>
                <label class="block font-medium mb-1">
                    Tipe Surat
                </label>
                <select name="tipe"
                        required
                        class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-slate-400">
                    <option value="arsip">Arsip</option>
                    <option value="masuk">Surat Masuk</option>
                    <option value="keluar">Surat Keluar</option>
                </select>
            </div>

            {{-- ISI --}}
            <div>
                <label class="block font-medium mb-1">
                    Isi Surat
                </label>
                <textarea name="isi"
                          rows="5"
                          required
                          class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-slate-400"></textarea>
            </div>

            {{-- FILE --}}
            <div>
                <label class="block font-medium mb-1">
                    Upload File (Scan)
                </label>
                <input type="file"
                       name="file"
                       accept=".pdf,.jpg,.jpeg,.png"
                       class="w-full border rounded px-3 py-2">
                <p class="text-sm text-slate-500 mt-1">
                    PDF / JPG / PNG (Max 2MB)
                </p>
            </div>

            {{-- AKSI --}}
            <div class="flex justify-end gap-3 pt-4">

                <a href="{{ route('dashboard.admin') }}"
                   class="px-4 py-2 bg-slate-300 rounded hover:bg-slate-400">
                    Batal
                </a>

                <button type="submit"
                        class="px-5 py-2 bg-emerald-600 text-white rounded hover:bg-emerald-700">
                    💾 Simpan Arsip
                </button>

            </div>

        </form>

    </div>

</main>

</body>
</html>
