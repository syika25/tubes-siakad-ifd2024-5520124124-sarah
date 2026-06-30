<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen">

    <!-- OVERLAY (Mobile) -->
    <div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden lg:hidden" onclick="toggleSidebar()"></div>

    <!-- SIDEBAR (Fixed di semua ukuran) -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-blue-900 text-white flex flex-col shadow-xl transform -translate-x-full lg:translate-x-0 transition-transform duration-300">
        <div class="p-6 text-center border-b border-blue-800">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-lg bg-blue-600 mb-2 shadow-md">
                <i class="fas fa-graduation-cap text-xl text-white"></i>
            </div>
            <h1 class="text-lg font-bold tracking-wider">SIAKAD</h1>
            <p class="text-[10px] text-blue-200 uppercase tracking-widest mt-1">Sistem Informasi Akademik</p>
        </div>

        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
            <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-lg text-blue-100 hover:bg-blue-800 hover:text-white transition-all {{ request()->routeIs('dashboard') ? 'bg-white text-blue-900 font-bold shadow-md' : '' }}">
                <i class="fas fa-tachometer-alt w-6 text-center"></i> <span class="ml-2">Dashboard</span>
            </a>

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('dosen.index') }}" class="flex items-center px-4 py-3 rounded-lg text-blue-100 hover:bg-blue-800 hover:text-white transition-all {{ request()->routeIs('dosen.*') ? 'bg-white text-blue-900 font-bold shadow-md' : '' }}">
                    <i class="fas fa-chalkboard-teacher w-6 text-center"></i> <span class="ml-2">Dosen</span>
                </a>
                <a href="{{ route('mahasiswa.index') }}" class="flex items-center px-4 py-3 rounded-lg text-blue-100 hover:bg-blue-800 hover:text-white transition-all {{ request()->routeIs('mahasiswa.*') ? 'bg-white text-blue-900 font-bold shadow-md' : '' }}">
                    <i class="fas fa-user-graduate w-6 text-center"></i> <span class="ml-2">Mahasiswa</span>
                </a>
                <a href="{{ route('mata-kuliah.index') }}" class="flex items-center px-4 py-3 rounded-lg text-blue-100 hover:bg-blue-800 hover:text-white transition-all {{ request()->routeIs('mata-kuliah.*') ? 'bg-white text-blue-900 font-bold shadow-md' : '' }}">
                    <i class="fas fa-book w-6 text-center"></i> <span class="ml-2">MataKuliah</span>
                </a>
                <a href="{{ route('jadwal.index') }}" class="flex items-center px-4 py-3 rounded-lg text-blue-100 hover:bg-blue-800 hover:text-white transition-all {{ request()->routeIs('jadwal.*') ? 'bg-white text-blue-900 font-bold shadow-md' : '' }}">
                    <i class="fas fa-calendar-alt w-6 text-center"></i> <span class="ml-2">Jadwal</span>
                </a>
                <a href="{{ route('admin.krs') }}" class="flex items-center px-4 py-3 rounded-lg text-blue-100 hover:bg-blue-800 hover:text-white transition-all {{ request()->routeIs('admin.krs') ? 'bg-white text-blue-900 font-bold shadow-md' : '' }}">
                    <i class="fas fa-file-alt w-6 text-center"></i> <span class="ml-2">KRS Mahasiswa</span>
                </a>
            @else
                <a href="{{ route('mahasiswa.jadwal') }}" class="flex items-center px-4 py-3 rounded-lg text-blue-100 hover:bg-blue-800 hover:text-white transition-all {{ request()->routeIs('mahasiswa.jadwal') ? 'bg-white text-blue-900 font-bold shadow-md' : '' }}">
                    <i class="fas fa-calendar-alt w-6 text-center"></i> <span class="ml-2">Jadwal Kuliah</span>
                </a>

                <a href="{{ route('krs.index') }}" class="flex items-center px-4 py-3 rounded-lg text-blue-100 hover:bg-blue-800 hover:text-white transition-all {{ request()->routeIs('krs.*') ? 'bg-white text-blue-900 font-bold shadow-md' : '' }}">
                    <i class="fas fa-file-alt w-6 text-center"></i> <span class="ml-2">KRS</span>
                </a>
            @endif
        </nav>

        <!-- LOGOUT -->
        <div class="p-4 border-t border-blue-800">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center px-4 py-2.5 bg-blue-800/50 hover:bg-blue-800 text-blue-100 hover:text-white rounded-lg transition duration-200 border border-blue-700/50">
                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT (Selalu ada margin kiri di desktop) -->
    <div class="lg:pl-64 min-h-screen flex flex-col">
        <!-- TOPBAR -->
        <header class="bg-white shadow-sm border-b border-gray-200 p-4 flex justify-between items-center sticky top-0 z-20">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="lg:hidden text-blue-900 hover:bg-blue-50 p-2 rounded-lg transition">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                <h2 class="text-lg md:text-xl font-bold text-gray-800">@yield('title')</h2>
            </div>
            <div class="flex items-center space-x-4">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-gray-800">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-blue-600 font-semibold uppercase bg-blue-50 px-2 py-0.5 rounded-full inline-block mt-1">{{ auth()->user()->role }}</p>
                </div>
                <div class="h-10 w-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold shadow-md">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </header>

        <!-- CONTENT -->
        <main class="flex-1 p-4 md:p-6">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-50 border-l-4 border-green-500 text-green-800 rounded shadow-sm flex items-start">
                    <i class="fas fa-check-circle mt-1 mr-3 text-green-500"></i>
                    <div class="text-sm">{{ session('success') }}</div>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded shadow-sm flex items-start">
                    <i class="fas fa-exclamation-circle mt-1 mr-3 text-red-500"></i>
                    <div class="text-sm">{{ session('error') }}</div>
                </div>
            @endif
            @if($errors->any())
                <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded shadow-sm">
                    <p class="font-bold mb-1 text-sm"><i class="fas fa-exclamation-triangle"></i> Ada kesalahan input!</p>
                    <ul class="list-disc pl-5 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>

</body>
</html>