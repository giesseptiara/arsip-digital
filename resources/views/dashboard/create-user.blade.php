<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola User - Superadmin</title>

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
               class="block px-3 py-2 rounded bg-slate-800 font-medium">
                Akun User
            </a>
            <a href="{{ route('dashboard.create-pimpinan') }}"
               class="block px-3 py-2 rounded hover:bg-slate-800">
                Akun Pimpinan
            </a>
        </div>

        <a href="{{ route('arsip.index') }}"
           class="block px-3 py-2 rounded hover:bg-slate-800 font-medium">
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
                Kelola User
            </h1>
        </div>
    </header>

    <main class="p-6 max-w-7xl mx-auto space-y-6">

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <section class="bg-white rounded-xl shadow p-6">
                <h2 class="font-semibold mb-4">
                    Tambah User Baru
                </h2>

                <form method="POST" action="{{ route('dashboard.user-store') }}" class="space-y-3">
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
                        Simpan User
                    </button>
                </form>
            </section>

            <section class="bg-white rounded-xl shadow p-6 lg:col-span-2">
                <h2 class="font-semibold mb-4">
                    Daftar User
                </h2>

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
                                <th class="px-3 py-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                        @forelse($users as $user)
                            <tr class="hover:bg-slate-50">
                                <td class="px-3 py-2">{{ $user->name }}</td>
                                <td class="px-3 py-2">{{ $user->nip }}</td>
                                <td class="px-3 py-2">{{ $user->jabatan }}</td>
                                <td class="px-3 py-2">{{ $user->pangkat }}</td>
                                <td class="px-3 py-2">{{ $user->golongan }}</td>
                                <td class="px-3 py-2">{{ $user->email }}</td>
                                <td class="px-3 py-2 text-center">
                                    <div class="flex justify-center gap-2">
                                        <button
                                            onclick="openEditUserModal(
                                                {{ $user->id }},
                                                `{{ addslashes($user->name) }}`,
                                                `{{ $user->nip }}`,
                                                `{{ $user->jabatan }}`,
                                                `{{ $user->pangkat }}`,
                                                `{{ $user->golongan }}`,
                                                `{{ $user->email }}`
                                            )"
                                            class="bg-amber-400 px-2 py-1 rounded text-white text-xs">
                                            Edit
                                        </button>

                                        <form method="POST"
                                              action="{{ route('dashboard.user-delete', $user->id) }}"
                                              onsubmit="return confirm('Yakin hapus user ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                class="bg-rose-500 px-2 py-1 rounded text-white text-xs">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7"
                                    class="text-center py-6 text-slate-500">
                                    Belum ada user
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

<div id="editUserModal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-40 p-4">

    <div class="bg-white rounded-lg shadow-lg w-full max-w-lg">
        <div class="p-4 border-b">
            <h3 class="font-semibold text-lg">Edit User</h3>
        </div>

        <form id="editUserForm" method="POST" class="p-4 space-y-3">
            @csrf

            <input id="editUserName" name="name"
                   class="w-full border rounded px-3 py-2" placeholder="Nama">

            <input id="editUserNip" name="nip"
                   class="w-full border rounded px-3 py-2" placeholder="NIP">

            <input id="editUserJabatan" name="jabatan"
                   class="w-full border rounded px-3 py-2" placeholder="Jabatan">

            <input id="editUserPangkat" name="pangkat"
                   class="w-full border rounded px-3 py-2" placeholder="Pangkat">

            <input id="editUserGolongan" name="golongan"
                   class="w-full border rounded px-3 py-2" placeholder="Golongan">

            <input id="editUserEmail" name="email" type="email"
                   class="w-full border rounded px-3 py-2" placeholder="Email">

            <input name="password" type="password"
                   class="w-full border rounded px-3 py-2"
                   placeholder="Password (kosongkan jika tidak diubah)">

            <div class="flex justify-end gap-3 pt-3">
                <button type="button"
                        onclick="closeEditUserModal()"
                        class="px-4 py-2 border rounded">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 bg-slate-800 text-white rounded">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>


<script>
    const editUserModal = document.getElementById('editUserModal');
    const editUserForm = document.getElementById('editUserForm');

    function openEditUserModal(id, name, nip, jabatan, pangkat, golongan, email) {
        document.getElementById('editUserName').value = name;
        document.getElementById('editUserNip').value = nip;
        document.getElementById('editUserJabatan').value = jabatan;
        document.getElementById('editUserPangkat').value = pangkat;
        document.getElementById('editUserGolongan').value = golongan;
        document.getElementById('editUserEmail').value = email;

        editUserForm.action = `/dashboard/user/update/${id}`;

        editUserModal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeEditUserModal() {
        editUserModal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    editUserModal.addEventListener('click', function (e) {
        if (e.target === editUserModal) closeEditUserModal();
    });
</script>


</body>
</html>
