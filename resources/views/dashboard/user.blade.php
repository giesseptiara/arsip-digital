<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard User</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 text-slate-800">

<nav class="bg-white border-b border-slate-200 px-6 py-4 flex justify-between items-center">
    <h1 class="text-lg font-semibold tracking-wide">
        Dashboard User
    </h1>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="text-rose-500 text-sm hover:underline">
            Logout
        </button>
    </form>
</nav>

@if(session('success'))
    <div class="max-w-7xl mx-auto px-6 mt-4">
        <div class="bg-emerald-100 border border-emerald-300 text-emerald-800 px-4 py-3 rounded">
            ✅ {{ session('success') }}
        </div>
    </div>
@endif

<div class="max-w-7xl mx-auto p-6 space-y-6">

    <div>
        <h2 class="text-xl font-semibold">
            Selamat Datang, {{ $user->name }}
        </h2>
        <p class="text-sm text-slate-500">
            Kirim dan pantau surat Anda di sini
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-lg shadow-sm border-l-4 border-violet-500">
            <p class="text-sm text-slate-500">Total Surat</p>
            <p class="text-2xl font-semibold text-slate-800">
                {{ $jumlahSurat }}
            </p>
        </div>

        <div class="bg-white p-4 rounded-lg shadow-sm border-l-4 border-sky-500">
            <p class="text-sm text-slate-500">Dikirim</p>
            <p class="text-2xl font-semibold text-slate-800">
                {{ $jumlahDikirim }}
            </p>
        </div>

        <div class="bg-white p-4 rounded-lg shadow-sm border-l-4 border-emerald-500">
            <p class="text-sm text-slate-500">Diterima</p>
            <p class="text-2xl font-semibold text-slate-800">
                {{ $jumlahDiterima }}
            </p>
        </div>

        <div class="bg-white p-4 rounded-lg shadow-sm border-l-4 border-amber-500">
            <p class="text-sm text-slate-500">Dibalas</p>
            <p class="text-2xl font-semibold text-slate-800">
                {{ $jumlahDibalas }}
            </p>
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-sm">
        <h3 class="text-sm font-semibold mb-4 tracking-wide">
            Kirim Surat
        </h3>

        <form action="{{ route('user.surat.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            @csrf

            <input type="hidden" name="jenis" value="Surat User">
            <input type="hidden" name="tanggal_surat" value="{{ date('Y-m-d') }}">

            <div>
                <label class="block font-medium">Judul</label>
                <input type="text" name="judul"
                       class="w-full border rounded px-3 py-2"
                       required>
            </div>

            <div>
                <label class="block font-medium">Kategori</label>
                <select name="jenis"
                        class="w-full border rounded px-3 py-2"
                        required>
                    <option value="">-- Pilih --</option>
                    <option value="Undangan">Undangan</option>
                    <option value="Pengumuman">Pengumuman</option>
                    <option value="Permohonan">Permohonan</option>
                    <option value="Laporan">Laporan</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block font-medium">Isi Surat</label>
                <textarea name="isi"
                          rows="4"
                          class="w-full border rounded px-3 py-2"
                          required></textarea>
            </div>

            <div>
                <label class="block font-medium">Kirim ke Admin</label>
                <select name="admin_id"
                        class="w-full border rounded px-3 py-2"
                        required>
                    <option value="">-- Pilih Admin --</option>
                    @foreach($admins as $admin)
                        <option value="{{ $admin->id }}">
                            {{ $admin->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-medium">File</label>
                <input type="file"
                       name="file"
                       accept=".pdf,.jpg,.jpeg,.png"
                       class="w-full border rounded px-3 py-2"
                       required>
            </div>

            <div class="md:col-span-2 text-right">
                <button class="px-6 py-2 bg-slate-800 text-white rounded hover:bg-slate-900">
                    Kirim Surat
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-sm">
        <h3 class="text-sm font-semibold mb-4 tracking-wide">
            Riwayat Surat
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full text-sm border">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="p-3 border w-12">No</th>
                        <th class="p-3 border">Judul</th>
                        <th class="p-3 border">Kategori</th>
                        <th class="p-3 border">Status</th>
                        <th class="p-3 border text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($surats as $surat)
                            <tr>
                                <td class="p-3 border text-center">
                                    {{ $surats->firstItem() + $loop->index }}
                                </td>

                                <td class="p-3 border">
                                    {{ $surat->judul }}
                                @if($surat->status === 'closed')
                                    <span class="ml-2 text-xs bg-amber-200 text-amber-800 px-2 py-1 rounded">
                                        🔔 Ada Balasan
                                    </span>
                                @endif
                            </td>

                            <td class="p-3 border">
                                {{ $surat->kategori }}
                            </td>

                            <td class="p-3 border text-center">
                                <span class="px-2 py-1 rounded text-xs
                                    @if($surat->status === 'terkirim') bg-sky-100 text-sky-700
                                    @elseif($surat->status === 'accepted') bg-emerald-100 text-emerald-700
                                    @elseif($surat->status === 'closed') bg-amber-100 text-amber-700
                                    @else bg-slate-200 text-slate-700
                                    @endif">
                                    {{ strtoupper($surat->status) }}
                                </span>
                            </td>

                            <td class="p-3 border text-center space-x-2">
                                <a href="{{ route('arsip.show', $surat->id) }}"
                                   class="text-sky-600 hover:underline">
                                    Detail
                                </a>

                                @if($surat->file)
                                    |
                                    <a href="{{ asset('storage/'.$surat->file) }}"
                                       target="_blank"
                                       class="text-slate-600 hover:underline">
                                        File
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-slate-500 p-4">
                                Belum ada surat
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-4">
    {{ $surats->links() }}
</div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-sm">
    <h3 class="text-sm font-semibold mb-4 tracking-wide">
        Perbarui Password
    </h3>

    @if(session('success_password'))
        <div class="mb-3 text-emerald-600 text-sm">
            {{ session('success_password') }}
        </div>
    @endif

    @if(session('error_password'))
        <div class="mb-3 text-rose-600 text-sm">
            {{ session('error_password') }}
        </div>
    @endif

    <form method="POST" action="{{ route('user.updatePassword') }}"
          class="grid grid-cols-1 md:grid-cols-3 gap-4 max-w-3xl text-sm">
        @csrf

        <div>
            <label class="block font-medium">Password Lama</label>
            <input type="password"
                   name="password_lama"
                   class="w-full border rounded px-3 py-2"
                   required>
        </div>

        <div>
            <label class="block font-medium">Password Baru</label>
            <input type="password"
                   name="password_baru"
                   class="w-full border rounded px-3 py-2"
                   required>
        </div>

        <div>
            <label class="block font-medium">Konfirmasi Password Baru</label>
            <input type="password"
                   name="password_baru_confirmation"
                   class="w-full border rounded px-3 py-2"
                   required>
        </div>

        <div class="md:col-span-3 text-right">
            <button class="px-6 py-2 bg-slate-800 text-white rounded hover:bg-slate-900">
                Perbarui Password
            </button>
        </div>
    </form>
</div>

</div>

</body>
</html>
