<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Arsip</title>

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
           class="block px-3 py-2 rounded bg-slate-800 font-medium">
            Arsip
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
                class="w-full text-left px-3 py-2 rounded text-rose-400 hover:bg-slate-800">
                Logout
            </button>
        </form>

    </nav>
</aside>

<main class="flex-1 md:ml-64 p-6">

    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">

        <h2 class="text-xl font-bold mb-6">
            Detail Arsip / Surat
        </h2>

        <table class="w-full border border-slate-200 text-sm">
            <tr class="border-b">
                <th class="bg-slate-100 px-4 py-2 text-left w-48">Judul</th>
                <td class="px-4 py-2">{{ $surat->judul }}</td>
            </tr>

            <tr class="border-b">
                <th class="bg-slate-100 px-4 py-2 text-left">Kategori</th>
                <td class="px-4 py-2">{{ $surat->kategori }}</td>
            </tr>

            {{-- TANGGAL SURAT --}}
<tr class="border-b">
    <th class="bg-slate-100 px-4 py-2 text-left">Tanggal Surat</th>
    <td class="px-4 py-2">
        {{ $surat->tanggal_surat
            ? \Carbon\Carbon::parse($surat->tanggal_surat)->format('d M Y')
            : '-' }}
    </td>
</tr>

{{-- TANGGAL DIARSIPKAN --}}
<tr class="border-b">
    <th class="bg-slate-100 px-4 py-2 text-left">Tanggal Diarsipkan</th>
    <td class="px-4 py-2">
        {{ $surat->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB
    </td>
</tr>


            <tr class="border-b">
                <th class="bg-slate-100 px-4 py-2 text-left">Pengirim</th>
                <td class="px-4 py-2">
                    {{ $surat->pengirim?->name ?? '-' }}
                </td>
            </tr>

            <tr class="border-b">
                <th class="bg-slate-100 px-4 py-2 text-left">Status</th>
                <td class="px-4 py-2">
                    <span class="px-2 py-1 rounded text-xs
                        {{ $surat->status === 'closed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                        {{ ucfirst($surat->status) }}
                    </span>
                </td>
            </tr>

            <tr class="border-b">
                <th class="bg-slate-100 px-4 py-2 text-left">Tipe</th>
                <td class="px-4 py-2">{{ ucfirst($surat->tipe) }}</td>
            </tr>

            <tr>
                <th class="bg-slate-100 px-4 py-2 text-left align-top">Isi</th>
                <td class="px-4 py-2 whitespace-pre-line">
                    {{ $surat->isi }}
                </td>
            </tr>

            <tr>
                <th class="bg-slate-100 px-4 py-2 text-left align-top">
                    File Lampiran
                </th>
                <td class="px-4 py-2">

                    @if ($surat->file)

                        @php
                            $ext = strtolower(pathinfo($surat->file, PATHINFO_EXTENSION));
                            $fileUrl = asset('storage/' . $surat->file);
                        @endphp

                        @if (in_array($ext, ['jpg', 'jpeg', 'png']))
                            <img src="{{ $fileUrl }}"
                                alt="Preview Gambar"
                                class="max-w-xl border rounded shadow mb-3">

                        @elseif ($ext === 'pdf')
                            <iframe src="{{ $fileUrl }}"
                                    class="w-full h-[600px] border rounded mb-3">
                            </iframe>

                        @else
                            <p class="text-slate-500 italic">
                                File tidak bisa dipreview
                            </p>
                        @endif

                        <a href="{{ $fileUrl }}"
                        download
                        class="inline-block mt-2 px-4 py-2
                                bg-emerald-600 text-white rounded
                                hover:bg-emerald-700">
                            ⬇ Download File
                        </a>

                    @else
                        <span class="text-slate-500 italic">
                            Tidak ada file lampiran
                        </span>
                    @endif

                </td>
            </tr>

        </table>

 <hr class="my-6">

<h3 class="text-lg font-semibold mb-4">
    Riwayat Balasan
</h3>

@if ($surat->balasan->isEmpty())
    <p class="text-slate-500 italic">
        Belum ada balasan
    </p>
@else
    <div class="space-y-4">
        @foreach ($surat->balasan as $balas)
            <div class="border rounded p-4 bg-slate-50">

                <div class="flex justify-between text-sm text-slate-600 mb-2">
                    <span>
                        {{ $balas->pengirim?->name ?? 'User' }}
                    </span>
                    <span>
                        {{ $balas->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB
                    </span>
                </div>

                <p class="whitespace-pre-line text-slate-800 mb-3">
                    {{ $balas->isi }}
                </p>

                @if ($balas->file)
                    @php
                        $ext = strtolower(pathinfo($balas->file, PATHINFO_EXTENSION));
                    @endphp

                    @if ($ext === 'pdf')
                        <div class="border rounded overflow-hidden mb-2">
                            <iframe
                                src="{{ asset('storage/' . $balas->file) }}"
                                class="w-full h-64"
                                loading="lazy">
                            </iframe>
                        </div>

                    @elseif (in_array($ext, ['jpg', 'jpeg', 'png']))
                        <img
                            src="{{ asset('storage/' . $balas->file) }}"
                            alt="Lampiran Balasan"
                            class="max-h-64 rounded border mb-2">
                    @endif

                    <a href="{{ asset('storage/' . $balas->file) }}"
                       target="_blank"
                       class="inline-block text-emerald-600 hover:underline text-sm">
                        📎 Buka / Download Lampiran
                    </a>
                @endif

            </div>
        @endforeach
    </div>
@endif


@if ($surat->status !== 'closed')

    <hr class="my-6">

    <h3 class="text-lg font-semibold mb-4">
        Balas Surat
    </h3>

    @if (session('success'))
        <div class="mb-4 p-3 bg-emerald-100 text-emerald-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('arsip.balas', $surat->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-4">

        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">
                Judul
            </label>
            <input type="text"
                   value="{{ $surat->judul }}"
                   class="w-full border rounded px-3 py-2"
                   disabled>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">
                Isi Balasan
            </label>
            <textarea name="isi"
                      rows="4"
                      required
                      class="w-full border rounded px-3 py-2"></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">
                File (opsional)
            </label>
            <input type="file"
                   name="file"
                   class="w-full">
        </div>

        <div class="flex justify-end">
            <button type="submit"
                    class="px-4 py-2 bg-emerald-600 text-white rounded hover:bg-emerald-700">
                Kirim Balasan
            </button>
        </div>
    </form>

@endif

        <div class="flex justify-end gap-2 mt-6">
            <a href="{{ route('arsip.index') }}"
               class="px-4 py-2 bg-slate-300 rounded hover:bg-slate-400">
                ← Kembali
            </a>
        </div>

    </div>

</main>

<script>
    document.getElementById('menu-akun').onclick =
        () => document.getElementById('submenu-akun').classList.toggle('hidden');
</script>

</body>
</html>
