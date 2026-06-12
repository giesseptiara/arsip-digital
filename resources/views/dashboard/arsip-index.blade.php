<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Arsip - Superadmin</title>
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
                class="w-full text-left px-3 py-2 rounded
                       text-rose-400 hover:bg-slate-800">
                Logout
            </button>
        </form>

    </nav>
</aside>

<div class="flex-1 md:ml-64 min-h-screen">

    <header class="bg-white border-b border-slate-200 sticky top-0 z-20">
        <div class="flex items-center gap-4 px-6 py-4">
            <button id="toggle-sidebar" class="md:hidden">☰</button>
            <h1 class="text-xl font-semibold">
                Data Arsip
            </h1>
        </div>
    </header>

    <main class="p-6 max-w-7xl mx-auto space-y-6">

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    <section class="bg-white rounded-xl shadow p-6 space-y-4">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <form method="GET" action="{{ route('arsip.index') }}"
                  class="flex flex-1 gap-2">

                <input type="text"
                       name="q"
                       value="{{ $query ?? '' }}"
                       placeholder="Cari surat / arsip (TF-IDF)"
                       class="w-full border rounded px-4 py-2 focus:ring-2 focus:ring-slate-400">

                <button
                    class="bg-slate-800 hover:bg-slate-900 text-white px-5 py-2 rounded">
                    Cari
                </button>
            </form>

            @if(auth()->user()->role !== 'user')
                <a href="{{ route('arsip.create') }}"
                    class="bg-emerald-600 text-white px-4 py-2 rounded hover:bg-emerald-700">
                    + Tambah Arsip
                    </a>

            @endif

        </div>

    </section>

    <section class="bg-white rounded-xl shadow p-6">

        <h2 class="font-semibold mb-4">
            Daftar Surat & Arsip
        </h2>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm border">
                <thead class="bg-slate-100">
                    <tr>
                        <th class="px-3 py-2 text-left">No</th>
                        <th class="px-3 py-2 text-left">Judul</th>
                        <th class="px-3 py-2">Pengirim</th>
                        <th class="px-3 py-2">Kategori</th>
                        <th class="px-3 py-2">Status</th>
                        <th class="px-3 py-2">Tipe</th>
                        <th class="px-3 py-2 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                @forelse($surats as $index => $surat)
                    <tr class="hover:bg-slate-50">

                        <td class="px-3 py-2">{{ $index + 1 }}</td>

                        <td class="px-3 py-2 font-medium">
                            {{ $surat->judul }}
                        </td>

                        <td class="px-3 py-2">
                            {{ $surat->pengirim->name ?? '-' }}
                        </td>

                        <td class="px-3 py-2">
                            {{ $surat->kategori }}
                        </td>

                        <td class="px-3 py-2">

    @php
        $lastPengajuan = $surat->pengajuan->last();
        $status = $lastPengajuan->status ?? $surat->status;
    @endphp

    <span class="px-2 py-1 rounded text-xs font-medium
        @if($status === 'pending') bg-yellow-100 text-yellow-700
        @elseif($status === 'approved') bg-emerald-100 text-emerald-700
        @elseif($status === 'rejected') bg-rose-100 text-rose-700
        @elseif($status === 'accepted') bg-blue-100 text-blue-700
        @elseif($status === 'read') bg-emerald-100 text-emerald-700
        @else bg-slate-200 text-slate-700
        @endif">

        {{ ucfirst($status) }}

        </span>

    </td>

                        <td class="px-3 py-2">
                            @if($surat->tipe === 'masuk')
                                <span class="text-xs bg-sky-100 text-sky-700 px-2 py-1 rounded">
                                    Surat Masuk
                                </span>
                            @else
                                <span class="text-xs bg-slate-200 text-slate-700 px-2 py-1 rounded">
                                    Arsip
                                </span>
                            @endif
                        </td>

                        <td class="px-3 py-2 text-center">
                            <div class="flex justify-center gap-2">

                                @if ($surat->status === 'terkirim')

                                    <div class="relative group">
                                        <form action="{{ route('arsip.accept', $surat->id) }}"
                                            method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                onclick="return confirm('Terima surat ini?')"
                                                class="p-2 rounded hover:bg-emerald-100 text-emerald-600">
                                                ✅
                                            </button>
                                        </form>

                                        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1
                                                    hidden group-hover:block
                                                    bg-slate-800 text-white text-xs
                                                    px-2 py-1 rounded whitespace-nowrap">
                                            Accept
                                        </span>
                                    </div>
                                @else

                                    <div class="relative group">
                                        <a href="{{ route('arsip.show', $surat->id) }}"
                                        class="p-2 rounded hover:bg-sky-100 text-sky-600">
                                            🔍
                                        </a>

                                        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1
                                                    hidden group-hover:block
                                                    bg-slate-800 text-white text-xs
                                                    px-2 py-1 rounded whitespace-nowrap">
                                            Detail
                                        </span>
                                    </div>

                                    @php
                                        $pengajuanPending = $surat->pengajuan
                                            ->where('status', 'pending')
                                            ->first();
                                    @endphp

                                    @if (!$pengajuanPending)
                                        <div class="relative group">
                                            <button type="button"
                                                    onclick="openModal({{ $surat->id }})"
                                                    class="p-2 rounded hover:bg-red-100 text-red-600">
                                                🗑️
                                            </button>

                                            <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1
                                                        hidden group-hover:block
                                                        bg-slate-800 text-white text-xs
                                                        px-2 py-1 rounded whitespace-nowrap">
                                                Ajukan Hapus
                                            </span>
                                        </div>
                                    @else
                                        <div class="relative group">
                                            <span class="p-2 text-yellow-600">⏳</span>
                                            @php
                                                $lastPengajuan = $surat->pengajuan->last();
                                            @endphp

                                            <span class="px-2 py-1 rounded text-xs font-medium
                                                @if($lastPengajuan && $lastPengajuan->status === 'pending') bg-yellow-100 text-yellow-700
                                                @elseif($lastPengajuan && $lastPengajuan->status === 'approved') bg-emerald-100 text-emerald-700
                                                @elseif($lastPengajuan && $lastPengajuan->status === 'rejected') bg-rose-100 text-rose-700
                                                @else bg-slate-200 text-slate-700
                                                @endif">

                                               {{ ucfirst(optional($surat->pengajuan->first())->status ?? $surat->status) }}


                                            </span>
                                        </div>
                                    @endif

                                @endif

                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7"
                            class="text-center py-6 text-slate-500">
                            Tidak ada surat / arsip
                        </td>
                    </tr>
                @endforelse

                </tbody>
            </table>
            <div class="mt-4">
    {{ $surats->links() }}
</div>

<div id="modal-hapus" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">

    <div class="bg-white rounded-xl w-full max-w-md p-6">
        <h3 class="font-semibold mb-4">
            Ajukan Penghapusan Surat
        </h3>

        <form id="form-hapus" method="POST">
            @csrf

            <label class="block text-sm font-medium mb-1">
                Alasan Penghapusan
            </label>

            <textarea name="alasan"
                      rows="4"
                      required
                      class="w-full border rounded px-3 py-2"></textarea>

            <div class="flex justify-end gap-2 mt-4">
                <button type="button"
                        onclick="closeModal()"
                        class="px-3 py-2 text-sm bg-slate-200 rounded">
                    Batal
                </button>

                <button type="submit"
                        class="px-4 py-2 text-sm bg-red-600 text-white rounded">
                    Ajukan
                </button>
            </div>
        </form>
    </div>
</div>

        </div>

    </section>

</main>

</div>

<script>
    document.getElementById('menu-akun').onclick =
        () => document.getElementById('submenu-akun').classList.toggle('hidden');

    document.getElementById('toggle-sidebar').onclick =
        () => document.getElementById('sidebar').classList.toggle('-translate-x-full');
</script>
<script>
function openModal(id) {
    const modal = document.getElementById('modal-hapus');
    const form  = document.getElementById('form-hapus');

    form.action = `/arsip/${id}/ajukan-hapus`;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeModal() {
    document.getElementById('modal-hapus').classList.add('hidden');
}
</script>


</body>
</html>
