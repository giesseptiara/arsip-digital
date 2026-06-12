<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Arsip</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-slate-100 text-slate-800">

<nav class="bg-white border-b border-slate-200 px-6 py-4 flex justify-between items-center sticky top-0 z-20">
    <h1 class="text-lg font-semibold tracking-wide">
        Dashboard Admin
    </h1>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="text-rose-500 text-sm hover:underline">
            Logout
        </button>
    </form>
</nav>

<main class="max-w-7xl mx-auto p-6 space-y-6">

    @if(session('success'))
        <div class="bg-emerald-100 border border-emerald-300 text-emerald-800 px-4 py-3 rounded">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-lg shadow-sm border-l-4 border-violet-500">
            <p class="text-sm text-slate-500">Total Surat</p>
            <p class="text-2xl font-semibold">{{ $totalSurat }}</p>
        </div>

        <div class="bg-white p-4 rounded-lg shadow-sm border-l-4 border-sky-500">
            <p class="text-sm text-slate-500">Surat Masuk</p>
            <p class="text-2xl font-semibold">{{ $suratMasuk }}</p>
        </div>

        <div class="bg-white p-4 rounded-lg shadow-sm border-l-4 border-emerald-500">
            <p class="text-sm text-slate-500">Surat Dibalas</p>
            <p class="text-2xl font-semibold">{{ $suratDibalas }}</p>
        </div>
    </div>

    <section class="bg-white rounded-xl shadow p-6 space-y-4">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <form method="GET"
      action="{{ route('dashboard.admin') }}"
      class="flex flex-1 gap-2">

    <input type="text"
           name="q"
           value="{{ request('q') }}"
           placeholder="Cari surat..."
           class="w-full border rounded px-4 py-2 focus:ring-2 focus:ring-slate-400">

    <input type="date"
           name="tanggal"
           value="{{ request('tanggal') }}"
           class="border rounded px-4 py-2 focus:ring-2 focus:ring-slate-400">

    <button class="bg-slate-800 text-white px-5 py-2 rounded">
        Cari
    </button>
</form>


        <a href="{{ route('admin.arsip.create') }}"
           class="inline-flex items-center gap-2
                  bg-emerald-600 text-white
                  px-4 py-2 rounded
                  hover:bg-emerald-700 transition">
            ➕ Tambah Arsip
        </a>

    </div>

</section>

    <section class="bg-white rounded-xl shadow p-6">
        <h2 class="font-semibold mb-4">Daftar Surat</h2>

        <table class="min-w-full text-sm border">
            <thead class="bg-slate-100">
                <tr>
                    <th class="px-3 py-2">No</th>
                    <th class="px-3 py-2 text-left">Judul</th>
                    <th class="px-3 py-2">Pengirim</th>
                    <th class="px-3 py-2">Kategori</th>
                    <th class="px-3 py-2">Status</th>
                    <th class="px-3 py-2">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y">
            @forelse($surats as $i => $surat)
                <tr class="hover:bg-slate-50">
                    <td class="px-3 py-2 text-center">{{ $surats->firstItem() + $i }}</td>
                    <td class="px-3 py-2 font-medium">{{ $surat->judul }}</td>
                    <td class="px-3 py-2 text-center">{{ $surat->pengirim->name ?? '-' }}</td>
                    <td class="px-3 py-2 text-center">{{ $surat->kategori }}</td>
                    <td class="px-3 py-2 text-center">
                        <span class="px-2 py-1 text-xs rounded
                            @if($surat->status === 'terkirim') bg-yellow-100 text-yellow-700
                            @elseif($surat->status === 'accepted') bg-blue-100 text-blue-700
                            @elseif($surat->status === 'read') bg-emerald-100 text-emerald-700
                            @else bg-slate-200 text-slate-700 @endif">
                            {{ ucfirst($surat->status) }}
                        </span>
                    </td>

                    <td class="px-3 py-2 text-center">
                        <div class="flex justify-center gap-2">

                            @if($surat->status === 'terkirim')
                                <div class="relative group">
                                    <form action="{{ route('arsip.accept', $surat->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button class="p-2 text-emerald-600 hover:bg-emerald-100 rounded">✅</button>
                                    </form>
                                    <span class="tooltip">Accept</span>
                                </div>
                            @else
                                <div class="relative group">
                                    <a href="{{ route('admin.surat.show', $surat->id) }}"
                                        class="p-2 text-sky-600 hover:bg-sky-100 rounded">
                                            🔍
                                        </a>
                                    <span class="tooltip">Detail</span>
                                </div>

                                @php
    $lastPengajuan = $surat->pengajuan->sortByDesc('created_at')->first();
@endphp

@if(!$lastPengajuan || $lastPengajuan->status === 'rejected')
    <div class="relative group">
        <button onclick="openModal({{ $surat->id }})"
                class="p-2 text-red-600 hover:bg-red-100 rounded">
            🗑️
        </button>
        <span class="tooltip">Ajukan Hapus</span>
    </div>

@elseif($lastPengajuan->status === 'pending')
    <div class="relative group">
        <span class="p-2 text-yellow-600">⏳</span>
        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1
                    hidden group-hover:block
                    bg-slate-800 text-white text-xs
                    px-2 py-1 rounded whitespace-nowrap">
            Pengajuan Pending
        </span>
    </div>

@elseif($lastPengajuan->status === 'accepted')
    <div class="relative group">
        <span class="p-2 text-green-600">✔</span>
        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1
                    hidden group-hover:block
                    bg-slate-800 text-white text-xs
                    px-2 py-1 rounded whitespace-nowrap">
            Pengajuan Disetujui
        </span>
    </div>
@endif

                            @endif

                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="py-6 text-center text-slate-500">
                        Tidak ada data
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
        <div class="mt-4">
    {{ $surats->links() }}
</div>
    </section>

    <section class="bg-white rounded-xl shadow p-6">
        <h2 class="font-semibold mb-4">Statistik Status Surat</h2>
        <canvas id="statusChart" height="120"></canvas>
    </section>


    <section class="bg-white rounded-xl shadow p-6">
    <h2 class="font-semibold mb-4">Perbarui Password</h2>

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

    <form method="POST"
          action="{{ route('admin.updatePassword') }}"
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
</section>

</main>

<div id="modal-hapus" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl w-full max-w-md p-6">
        <h3 class="font-semibold mb-4">Ajukan Penghapusan Surat</h3>

        <form id="form-hapus" method="POST">
            @csrf
            <textarea name="alasan" rows="4" required class="w-full border rounded px-3 py-2"></textarea>

            <div class="flex justify-end gap-2 mt-4">
                <button type="button" onclick="closeModal()" class="px-3 py-2 bg-slate-200 rounded">Batal</button>
                <button class="px-4 py-2 bg-red-600 text-white rounded">Ajukan</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) {
    document.getElementById('modal-hapus').classList.remove('hidden');
    document.getElementById('modal-hapus').classList.add('flex');
    document.getElementById('form-hapus').action = `/arsip/${id}/ajukan-hapus`;
}
function closeModal() {
    document.getElementById('modal-hapus').classList.add('hidden');
}
</script>

<script>
new Chart(document.getElementById('statusChart'), {
    type: 'bar',
    data: {
        labels: @json($chartStatus->keys()->values()),
        datasets: [{
            data: @json($chartStatus->values()),
            backgroundColor: ['#fde68a','#bfdbfe','#bbf7d0','#e5e7eb']
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: { y: { ticks: { precision: 0 } } }
    }
});
</script>

<style>
.tooltip{
    position:absolute;
    bottom:100%;
    left:50%;
    transform:translateX(-50%);
    background:#1e293b;
    color:white;
    font-size:0.75rem;
    padding:4px 8px;
    border-radius:6px;
    white-space:nowrap;
    display:none;
}
.group:hover .tooltip{ display:block; }
</style>

</body>
</html>
