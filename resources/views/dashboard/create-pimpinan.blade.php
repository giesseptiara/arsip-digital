<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Pimpinan - Superadmin</title>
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

        <div id="submenu-akun" class="ml-4 space-y-1">
            <a href="{{ route('dashboard.create-admin') }}"
               class="block px-3 py-2 rounded hover:bg-slate-800">
                Akun Admin
            </a>
            <a href="{{ route('dashboard.create-user') }}"
               class="block px-3 py-2 rounded hover:bg-slate-800">
                Akun User
            </a>
            <a href="{{ route('dashboard.create-pimpinan') }}"
               class="block px-3 py-2 rounded bg-slate-800 font-medium">
                Akun Pimpinan
            </a>
        </div>

        <a href="{{ route('arsip.index') }}"
           class="block px-3 py-2 rounded hover:bg-slate-800 font-medium">
            Arsip
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="w-full text-left px-3 py-2 rounded
                           text-rose-400 hover:bg-slate-800">
                Logout
            </button>
        </form>

    </nav>
</aside>

<div class="flex-1 md:ml-64 min-h-screen flex flex-col">

    <header class="bg-white border-b border-slate-200
                    flex items-center justify-between
                    px-6 py-4 sticky top-0 z-20">

        <div class="flex items-center gap-4">
            <button id="toggle-sidebar" class="md:hidden">☰</button>
            <h1 class="text-lg font-semibold">
                Kelola Pimpinan
            </h1>
        </div>
    </header>

    <main class="p-6 max-w-7xl mx-auto space-y-6 w-full">

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <section class="bg-white rounded-xl shadow p-6">
                <h2 class="font-semibold mb-4">Tambah Pimpinan Baru</h2>

                <form method="POST"
                      action="{{ route('dashboard.pimpinan-store') }}"
                      class="space-y-3">
                    @csrf

                    <input name="name" placeholder="Nama"
                           class="w-full border rounded px-3 py-2">

                    <input name="nip" placeholder="NIP"
                           class="w-full border rounded px-3 py-2">

                    <input name="jabatan" placeholder="Jabatan"
                           class="w-full border rounded px-3 py-2">

                    <input name="pangkat" placeholder="Pangkat"
                           class="w-full border rounded px-3 py-2">

                    <input name="golongan" placeholder="Golongan"
                           class="w-full border rounded px-3 py-2">

                    <input type="email" name="email" placeholder="Email"
                           class="w-full border rounded px-3 py-2">

                    <input type="password" name="password" placeholder="Password"
                           class="w-full border rounded px-3 py-2">

                    <input type="password" name="password_confirmation"
                           placeholder="Konfirmasi Password"
                           class="w-full border rounded px-3 py-2">

                    <button
                        class="w-full bg-slate-800 hover:bg-slate-900
                               text-white py-2 rounded font-medium">
                        Simpan Pimpinan
                    </button>
                </form>
            </section>

            <section class="bg-white rounded-xl shadow p-6 lg:col-span-2">
                <h2 class="font-semibold mb-4">Daftar Pimpinan</h2>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm border">
                        <thead class="bg-slate-100">
                        <tr>
                            <th class="px-3 py-2 text-left">Nama</th>
                            <th class="px-3 py-2">NIP</th>
                            <th class="px-3 py-2">Jabatan</th>
                            <th class="px-3 py-2">Pangkat</th>
                            <th class="px-3 py-2">Golongan</th>
                            <th class="px-3 py-2">Email</th>
                            <th class="px-3 py-2 text-center">Status</th>
                            <th class="px-3 py-2">Aksi</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y">
                        @forelse($pimpinans as $pimpinan)
                            <tr class="hover:bg-slate-50">
                                <td class="px-3 py-2">{{ $pimpinan->name }}</td>
                                <td class="px-3 py-2">{{ $pimpinan->nip }}</td>
                                <td class="px-3 py-2">{{ $pimpinan->jabatan }}</td>
                                <td class="px-3 py-2">{{ $pimpinan->pangkat }}</td>
                                <td class="px-3 py-2">{{ $pimpinan->golongan }}</td>
                                <td class="px-3 py-2">{{ $pimpinan->email }}</td>
                                <td class="px-3 py-2 text-center">
                                    @php
                                        $request = $pendingRequests[$pimpinan->id][0] ?? null;
                                    @endphp

                                    @if($request && $request->action === 'update')
                                        <span class="px-2 py-1 text-xs rounded bg-amber-100 text-amber-700 font-medium">
                                            Edit diajukan
                                        </span>

                                    @elseif($request && $request->action === 'delete')
                                        <span class="px-2 py-1 text-xs rounded bg-rose-100 text-rose-700 font-medium">
                                            Hapus diajukan
                                        </span>

                                    @else
                                        <span class="px-2 py-1 text-xs rounded bg-slate-100 text-slate-600 font-medium">
                                            Tidak diajukan
                                        </span>
                                    @endif
                                </td>
                                <td class="px-3 py-2">
                                    <div class="flex justify-center gap-2">
                                        @php
                                            $request = $pendingRequests[$pimpinan->id][0] ?? null;
                                        @endphp

                                        @if($request)
                                            <span class="text-xs text-slate-400 italic">
                                                Menunggu approval
                                            </span>
                                        @else

                                            <button
                                                onclick="openEditPimpinanModal(
                                                    {{ $pimpinan->id }},
                                                    `{{ addslashes($pimpinan->name) }}`,
                                                    `{{ $pimpinan->nip }}`,
                                                    `{{ $pimpinan->jabatan }}`,
                                                    `{{ $pimpinan->pangkat }}`,
                                                    `{{ $pimpinan->golongan }}`,
                                                    `{{ $pimpinan->email }}`
                                                )"
                                                class="bg-amber-400 px-2 py-1 rounded text-white text-xs">
                                                Ajukan Edit
                                            </button>

                                            <button
                                                onclick="openDeletePimpinanModal({{ $pimpinan->id }})"
                                                class="bg-rose-500 px-2 py-1 rounded text-white text-xs">
                                                Ajukan Hapus
                                            </button>

                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7"
                                    class="text-center py-6 text-slate-500">
                                    Belum ada pimpinan
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

        </div>
    </main>
</div>

<div id="editPimpinanModal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-40 p-4">

    <div class="bg-white rounded-lg shadow-lg w-full max-w-lg">
        <div class="p-4 border-b">
            <h3 class="font-semibold text-lg">Edit Pimpinan</h3>
        </div>

        <form id="editPimpinanForm" method="POST" class="p-4 space-y-3">
            @csrf

            <input type="text" name="name" id="editPimpinanName"
                   class="w-full border rounded px-3 py-2" placeholder="Nama">

            <input type="text" name="nip" id="editPimpinanNip"
                   class="w-full border rounded px-3 py-2" placeholder="NIP">

            <input type="text" name="jabatan" id="editPimpinanJabatan"
                   class="w-full border rounded px-3 py-2" placeholder="Jabatan">

            <input type="text" name="pangkat" id="editPimpinanPangkat"
                   class="w-full border rounded px-3 py-2" placeholder="Pangkat">

            <input type="text" name="golongan" id="editPimpinanGolongan"
                   class="w-full border rounded px-3 py-2" placeholder="Golongan">

            <input type="email" name="email" id="editPimpinanEmail"
                   class="w-full border rounded px-3 py-2" placeholder="Email">

            <input type="password" name="password"
                   class="w-full border rounded px-3 py-2"
                   placeholder="Password (kosongkan jika tidak diubah)">
            
            <textarea name="alasan"
                    required
                    class="w-full border rounded px-3 py-2"
                    placeholder="Masukkan alasan pengajuan edit..."></textarea>

            <div class="flex justify-end gap-3 pt-3">
                <button type="button"
                        onclick="closeEditPimpinanModal()"
                        class="px-4 py-2 border rounded">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 bg-slate-800 text-white rounded">
                    Ajukan Edit
                </button>
            </div>
        </form>
    </div>
</div>

<div id="deletePimpinanModal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-40 p-4">

    <div class="bg-white rounded-lg shadow-lg w-full max-w-md">
        <div class="p-4 border-b">
            <h3 class="font-semibold text-lg text-rose-600">
                Ajukan Hapus Pimpinan
            </h3>
        </div>

        <form id="deletePimpinanForm" method="POST" class="p-4 space-y-3">
            @csrf

            <textarea name="alasan"
                class="w-full border rounded px-3 py-2"
                placeholder="Alasan penghapusan..."
                required></textarea>

            <div class="flex justify-end gap-3 pt-3">
                <button type="button"
                        onclick="closeDeletePimpinanModal()"
                        class="px-4 py-2 border rounded">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 bg-rose-600 text-white rounded">
                    Ajukan Hapus
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const editPimpinanModal = document.getElementById('editPimpinanModal');
    const editPimpinanForm = document.getElementById('editPimpinanForm');

    function openEditPimpinanModal(id, name, nip, jabatan, pangkat, golongan, email) {
        document.getElementById('editPimpinanName').value = name;
        document.getElementById('editPimpinanNip').value = nip;
        document.getElementById('editPimpinanJabatan').value = jabatan;
        document.getElementById('editPimpinanPangkat').value = pangkat;
        document.getElementById('editPimpinanGolongan').value = golongan;
        document.getElementById('editPimpinanEmail').value = email;

        editPimpinanForm.action = `/dashboard/pimpinan/update/${id}`;
        editPimpinanModal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeEditPimpinanModal() {
        editPimpinanModal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    editPimpinanModal.addEventListener('click', function (e) {
        if (e.target === editPimpinanModal) closeEditPimpinanModal();
    });

    const deletePimpinanModal = document.getElementById('deletePimpinanModal');
const deletePimpinanForm = document.getElementById('deletePimpinanForm');

function openDeletePimpinanModal(id) {
    deletePimpinanForm.action = `/dashboard/pimpinan/request-delete/${id}`;
    deletePimpinanModal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

function closeDeletePimpinanModal() {
    deletePimpinanModal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

deletePimpinanModal.addEventListener('click', function (e) {
    if (e.target === deletePimpinanModal) closeDeletePimpinanModal();
});

</script>

</body>
</html>
