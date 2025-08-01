<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Inventori - CV. Jayla Tech.ID</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CSS & Alpine.js -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>

<body class="bg-gray-100 text-gray-800" x-data="{ sidebarOpen: false }">

    <!-- Mobile backdrop -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-black bg-opacity-50 z-40 md:hidden">
    </div>

    <div class="flex h-screen">

        <!-- Sidebar -->
        <aside
            class="bg-blue-700 text-white flex-col fixed inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0 transition duration-300 ease-in-out z-50 w-64"
            :class="{ 'translate-x-0': sidebarOpen }">

            <div class="p-4 text-lg font-bold border-b border-blue-600">
                INVENTORI<br>CV. JAYLA TECH.ID
            </div>

            <nav class="flex-1 p-4 space-y-2" x-data="{ openMaster: false, openLaporan: false }">
                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}"
                    class="{{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : '' }} block py-2.5 px-4 hover:bg-blue-500 rounded">
                    <i class="fas fa-home mr-2"></i> Dashboard
                </a>

                <!-- Role: Pegawai -->
                @can('isPegawai')
                    <button @click="openMaster = !openMaster"
                        class="flex items-center w-full py-2 px-4 rounded hover:bg-blue-800 focus:outline-none">
                        <i class="fas fa-database mr-2 w-5"></i>
                        <span class="flex-1 text-left">Data Master</span>
                        <i class="fas" :class="openMaster ? 'fa-chevron-down' : 'fa-chevron-right'"></i>
                    </button>
                    <div x-show="openMaster" class="ml-6 transition-all space-y-1">
                        <a href="{{ route('jenis-barang.index') }}"
                            class="flex items-center py-2 px-4 rounded hover:bg-blue-800">
                            <i class="fas fa-tags mr-2 w-4"></i> Jenis Barang
                        </a>
                        <a href="{{ route('data-barang.index') }}"
                            class="flex items-center py-2 px-4 rounded hover:bg-blue-800">
                            <i class="fas fa-box mr-2 w-4"></i> Data Barang
                        </a>
                    </div>

                    <a href="{{ route('barang-masuk.index') }}"
                        class="flex items-center py-2 px-4 rounded hover:bg-blue-800">
                        <i class="fas fa-arrow-down mr-2 w-5"></i> Barang Masuk
                    </a>

                    <a href="{{ route('barang-keluar.index') }}"
                        class="flex items-center py-2 px-4 rounded hover:bg-blue-800">
                        <i class="fas fa-arrow-up mr-2 w-5"></i> Barang Keluar
                    </a>
                @endcan
                
                @can('isManager')
                    <a href="{{ route('users.index') }}" class="flex items-center py-2 px-4 rounded hover:bg-blue-800">
                        <i class="fas fa-user mr-2 w-5"></i> User
                    </a>
                @endcan

                <!-- Role: Pegawai & Manager -->
                @canany(['isPegawai', 'isManager'])
                    <button @click="openLaporan = !openLaporan"
                        class="flex items-center w-full py-2 px-4 rounded hover:bg-blue-800 focus:outline-none">
                        <i class="fas fa-file-alt mr-2 w-5"></i>
                        <span class="flex-1 text-left">Laporan</span>
                        <i class="fas" :class="openLaporan ? 'fa-chevron-down' : 'fa-chevron-right'"></i>
                    </button>
                    <div x-show="openLaporan" class="ml-6 transition-all space-y-1">
                        <a href="{{ route('laporan.stok-barang') }}"
                            class="flex items-center py-2 px-4 rounded hover:bg-blue-800">
                            <i class="fas fa-boxes-stacked mr-2 w-4"></i> Stok Barang
                        </a>
                        <a href="{{ route('laporan.barang-masuk') }}"
                            class="flex items-center py-2 px-4 rounded hover:bg-blue-800">
                            <i class="fas fa-arrow-down mr-2 w-4"></i> Barang Masuk
                        </a>
                        <a href="{{ route('laporan.barang-keluar') }}"
                            class="flex items-center py-2 px-4 rounded hover:bg-blue-800">
                            <i class="fas fa-arrow-up mr-2 w-4"></i> Barang Keluar
                        </a>
                    </div>
                @endcanany

                <!-- Logout -->
                <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Yakin ingin logout?')">
                    @csrf
                    <button type="submit"
                        class="flex items-center py-2 px-4 rounded hover:bg-red-600 text-white w-full">
                        <i class="fas fa-sign-out-alt mr-2 w-5"></i> Logout
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">

            <!-- Top Navbar -->
            <header class="bg-white px-6 py-4 shadow flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = true" class="md:hidden text-blue-700">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <h1 class="text-2xl font-semibold">@yield('title', 'Dashboard')</h1>
                </div>

                <!-- User Info -->
                <div class="flex items-center gap-3">
                    <span class="text-sm text-gray-700 hidden md:block">
                        {{ auth()->user()->name ?? 'Guest' }} ({{ auth()->user()->role ?? '-' }})
                    </span>
                    <div
                        class="w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold uppercase">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-auto p-6">
                @yield('content')
            </main>
        </div>
    </div>

    @yield('scripts')
</body>

</html>