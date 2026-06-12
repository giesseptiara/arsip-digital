<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Pimpinan</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-slate-100 text-slate-800">

<div class="max-w-7xl mx-auto p-6 space-y-8">

    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold">
            Dashboard Pimpinan
        </h1>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="text-sm text-rose-600 hover:underline">
                Logout
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-5 rounded shadow">
            <p class="text-sm text-slate-500">Total Surat</p>
            <p class="text-2xl font-bold">{{ $totalSurat }}</p>
        </div>

        <div class="bg-white p-5 rounded shadow">
            <p class="text-sm text-slate-500">Surat Masuk</p>
            <p class="text-2xl font-bold">{{ $suratMasuk }}</p>
        </div>

        <div class="bg-white p-5 rounded shadow">
            <p class="text-sm text-slate-500">Surat Dibalas</p>
            <p class="text-2xl font-bold">{{ $suratDibalas }}</p>
        </div>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h3 class="font-semibold mb-3">
            Pencarian Surat (TF-IDF)
        </h3>

        <form method="GET" action="{{ route('dashboard.pimpinan') }}" class="flex gap-2">

    <input type="text"
           name="q"
           value="{{ request('q') }}"
           placeholder="Cari judul / isi surat..."
           class="flex-1 border rounded px-4 py-2">

    <input type="date"
           name="tanggal"
           value="{{ request('tanggal') }}"
           class="border rounded px-4 py-2">

    <button class="px-4 py-2 bg-slate-800 text-white rounded">
        Cari
    </button>
</form>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h3 class="font-semibold mb-4">Daftar Seluruh Surat</h3>

        <table class="w-full text-sm border border-slate-200">
            <thead class="bg-slate-100">
                <tr>
                    <th class="p-3 text-left w-12">No</th>
                    <th class="p-3 text-left">Judul</th>
                    <th>Pengirim</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($listSurat as $surat)
                    <tr class="border-t">
                        <td class="p-3">
                            {{ $listSurat->firstItem() + $loop->index }}
                        </td>
                        <td class="p-3">{{ $surat->judul }}</td>
                        <td>{{ $surat->pengirim?->name ?? '-' }}</td>
                        <td>{{ ucfirst($surat->status) }}</td>
                        <td class="text-center">
                            <a href="{{ route('pimpinan.surat.show', $surat->id) }}"
                            class="text-indigo-600 hover:underline text-xs">
                                Detail
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">
    {{ $listSurat->links() }}
</div>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h3 class="font-semibold mb-4">
            Grafik Surat per Admin
        </h3>

        <canvas id="chartAdmin" height="120"></canvas>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h3 class="font-semibold mb-4">
            Pengajuan Penghapusan Surat
        </h3>

        @if ($pengajuanHapus->isEmpty())
            <p class="text-slate-500 italic">
                Tidak ada pengajuan penghapusan
            </p>
        @else
            <table class="w-full text-sm border border-slate-200">
                <thead class="bg-slate-100">
                    <tr>
                        <th class="p-3 text-left">Judul Surat</th>
                        <th class="text-left">Pengirim</th>
                        <th class="text-left">Alasan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pengajuanHapus as $ajuan)
                        <tr class="border-t">
                            <td class="p-3 font-medium">
                                {{ $ajuan->surat->judul }}
                            </td>
                            <td>
                                {{ $ajuan->surat->pengirim?->name ?? '-' }}
                            </td>
                            <td class="text-slate-600">
                                {{ $ajuan->alasan }}
                            </td>
                            <td class="text-center">
                                <div class="flex justify-center gap-2">

                                    <a href="{{ route('pimpinan.surat.show', $ajuan->surat->id) }}"
                                    class="px-3 py-1 bg-sky-600 text-white rounded text-xs">
                                        Detail
                                    </a>

                                    <form method="POST"
                                        action="{{ route('pimpinan.pengajuan.setujui', $ajuan->id) }}">
                                        @csrf
                                        <button class="px-3 py-1 bg-emerald-600 text-white rounded text-xs">
                                            Setujui
                                        </button>
                                    </form>

                                    <form method="POST"
                                        action="{{ route('pimpinan.pengajuan.tolak', $ajuan->id) }}">
                                        @csrf
                                        <button class="px-3 py-1 bg-rose-600 text-white rounded text-xs">
                                            Tolak
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4">
    {{ $pengajuanHapus->links() }}
</div>
        @endif
    </div>


    <div class="bg-white p-6 rounded shadow">
    <h3 class="font-semibold mb-4">
        Pengajuan Akun (Admin & Pimpinan)
    </h3>

    @if ($approvalAkun->isEmpty())
        <p class="text-slate-500 italic">
            Tidak ada pengajuan akun
        </p>
    @else
        <table class="w-full text-sm border border-slate-200">
            <thead class="bg-slate-100">
                <tr>
                    <th class="p-3 text-left">Pengaju</th>
                    <th class="text-left">Role</th>
                    <th class="text-left">Aksi</th>
                    <th class="text-center">Detail</th>
                    <th class="text-center">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($approvalAkun as $req)
                    <tr class="border-t">
                        <td class="p-3">
                            {{ $req->requester->name ?? '-' }}
                        </td>

                        <td>{{ ucfirst($req->target_role) }}</td>

                        @php
                            $label = match($req->action) {
                                'delete' => 'Hapus',
                                'update' => 'Edit',
                                'edit'   => 'Edit',
                                'hapus'  => 'Hapus',
                                default  => ucfirst($req->action)
                            };

                            $color = match($req->action) {
                                'delete', 'hapus' => 'bg-rose-100 text-rose-600',
                                'update', 'edit'  => 'bg-amber-100 text-amber-600',
                                default           => 'bg-sky-100 text-sky-600'
                            };
                        @endphp

                        <td>
                            <span class="px-2 py-1 text-xs rounded {{ $color }}">
                                {{ $label }}
                            </span>
                        </td>

                        <td class="text-center">
                            <a href="{{ route('pimpinan.akun.detail', $req->id) }}"
                            class="px-3 py-1 bg-sky-600 text-white rounded text-xs">
                                Detail
                            </a>
                        </td>

                        <td class="text-center">
                            <div class="flex justify-center gap-2">

                                <form method="POST"
                                    action="{{ route('pimpinan.akun.approve', $req->id) }}">
                                    @csrf
                                    <button class="px-3 py-1 bg-emerald-600 text-white rounded text-xs">
                                        Approve
                                    </button>
                                </form>

                                <form method="POST"
                                    action="{{ route('pimpinan.akun.reject', $req->id) }}">
                                    @csrf
                                    <button class="px-3 py-1 bg-rose-600 text-white rounded text-xs">
                                        Reject
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                    @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $approvalAkun->links() }}
        </div>
    @endif
</div>

<div class="bg-white p-6 rounded shadow">
    <h3 class="font-semibold mb-4">
        Perbarui Password
    </h3>

    @if (session('success_password'))
        <div class="mb-3 text-emerald-600 text-sm">
            {{ session('success_password') }}
        </div>
    @endif

    @if (session('error_password'))
        <div class="mb-3 text-rose-600 text-sm">
            {{ session('error_password') }}
        </div>
    @endif

    <form method="POST" action="{{ route('pimpinan.updatePassword') }}" class="space-y-4 max-w-md">
        @csrf

        <div>
            <label class="block text-sm mb-1">Password Lama</label>
            <input type="password"
                   name="password_lama"
                   class="w-full border rounded px-3 py-2"
                   required>
        </div>

        <div>
            <label class="block text-sm mb-1">Password Baru</label>
            <input type="password"
                   name="password_baru"
                   class="w-full border rounded px-3 py-2"
                   required>
        </div>

        <div>
            <label class="block text-sm mb-1">Konfirmasi Password Baru</label>
            <input type="password"
                   name="password_baru_confirmation"
                   class="w-full border rounded px-3 py-2"
                   required>
        </div>

        <button class="px-4 py-2 bg-slate-800 text-white rounded">
            Perbarui Password
        </button>
    </form>
</div>

</div>

<script>
    const ctx = document.getElementById('chartAdmin');

    new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($suratPerAdmin->pluck('name')) !!},
        datasets: [{
            label: 'Total Surat',
            data: {!! json_encode($suratPerAdmin->pluck('total_surat')) !!}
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
                    precision: 0  
                }
            }
        }
    }
});
</script>

</body>
</html>
