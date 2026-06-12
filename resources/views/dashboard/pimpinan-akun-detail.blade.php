<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pengajuan Akun</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">

<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow space-y-6">

    <h1 class="text-xl font-bold">
        Detail Pengajuan Akun
    </h1>

    <div>
        <p class="text-sm text-slate-500">Pengaju</p>
        <p class="font-medium">
            {{ $request->requester->name ?? '-' }}
        </p>
    </div>

    <div>
        <p class="text-sm text-slate-500">Role Target</p>
        <p class="font-medium">
            {{ ucfirst($request->target_role) }}
        </p>
    </div>

    <div>
        <p class="text-sm text-slate-500">Jenis Aksi</p>
        <p class="font-medium">
            {{ ucfirst($request->action) }}
        </p>
    </div>

    <div>
        <p class="text-sm text-slate-500">Alasan Pengajuan</p>
        <p class="bg-slate-50 p-3 rounded">
            {{ $request->alasan ?? '-' }}
        </p>
    </div>

    @if($request->targetUser)
        <hr>

        <h2 class="font-semibold">Data Akun Saat Ini</h2>

        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-slate-500">Nama</p>
                <p>{{ $request->targetUser->name }}</p>
            </div>

            <div>
                <p class="text-slate-500">Email</p>
                <p>{{ $request->targetUser->email }}</p>
            </div>

            <div>
                <p class="text-slate-500">NIP</p>
                <p>{{ $request->targetUser->nip }}</p>
            </div>

            <div>
                <p class="text-slate-500">Jabatan</p>
                <p>{{ $request->targetUser->jabatan }}</p>
            </div>
        </div>
    @endif

    @if($request->action === 'edit' && $request->data_perubahan)
        <hr>

        <h2 class="font-semibold">Data Perubahan</h2>

        @php
            $data = json_decode($request->data_perubahan, true);
        @endphp

        <div class="bg-amber-50 p-4 rounded text-sm space-y-2">
            @foreach($data as $key => $value)
                <div>
                    <span class="text-slate-500">{{ ucfirst($key) }}</span>
                    <div class="font-medium">{{ $value }}</div>
                </div>
            @endforeach
        </div>
    @endif

    <div class="flex gap-3 pt-4">

        <form method="POST"
            action="{{ route('pimpinan.akun.approve', $request->id) }}">
            @csrf
            <button class="px-4 py-2 bg-emerald-600 text-white rounded">
                Approve
            </button>
        </form>

        <form method="POST"
            action="{{ route('pimpinan.akun.reject', $request->id) }}">
            @csrf
            <button class="px-4 py-2 bg-rose-600 text-white rounded">
                Reject
            </button>
        </form>

        <a href="{{ route('dashboard.pimpinan') }}"
           class="px-4 py-2 bg-slate-500 text-white rounded">
            Kembali
        </a>

    </div>

</div>

</body>
</html>
