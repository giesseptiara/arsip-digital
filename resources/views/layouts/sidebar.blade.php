<div class="md:hidden flex justify-between items-center p-4 bg-gray-100 shadow">
    <button id="mobile-menu-button" class="text-gray-700 text-2xl focus:outline-none">
        &#9776; <!-- Hamburger icon -->
    </button>
    <h2 class="text-xl font-bold">{{ $role ?? 'Dashboard' }}</h2>
</div>

<aside id="sidebar"
       class="fixed inset-y-0 left-0 w-64 bg-white shadow transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out z-50">
    <div class="p-6 flex flex-col h-full">
        <h2 class="text-2xl font-bold mb-8">{{ $role ?? 'Dashboard' }}</h2>
        <nav class="flex-1 space-y-4 overflow-y-auto">
            <a href="{{ route('dashboard.' . strtolower($role ?? 'superadmin')) }}"
               class="block text-gray-700 hover:text-blue-500 font-semibold">Dashboard</a>

            <button id="menu-akun" class="w-full text-left text-gray-700 font-semibold hover:text-blue-500 flex justify-between items-center">
                Akun <span>&#x25BC;</span>
            </button>
            <div id="submenu-akun" class="ml-4 mt-2 space-y-2 hidden">
                <a href="{{ route('dashboard.create-admin') }}" class="block text-gray-600 hover:text-blue-500">Tambah Admin</a>
                <a href="{{ route('dashboard.create-user') }}" class="block text-gray-600 hover:text-blue-500">Tambah User</a>
            </div>

            <a href="{{ route('arsip.index') }}" class="block text-gray-700 hover:text-blue-500 font-semibold">Lihat Data Arsip</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-left text-red-500 font-semibold">Logout</button>
            </form>
        </nav>
    </div>
</aside>

<div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 hidden z-40 md:hidden"></div>

<div id="main-content" class="ml-0 md:ml-64 p-6 transition-all duration-300">
    @yield('content')
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const mobileBtn = document.getElementById('mobile-menu-button');
    const menuBtn = document.getElementById('menu-akun');
    const submenu = document.getElementById('submenu-akun');

    mobileBtn.addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    });

    overlay.addEventListener('click', () => {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
    });

    menuBtn.addEventListener('click', () => {
        submenu.classList.toggle('hidden');
    });
</script>
