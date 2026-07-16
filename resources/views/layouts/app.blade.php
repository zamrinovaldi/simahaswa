<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Simahaswa') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-gray-700 bg-gray-50 text-sm">
        <div class="flex h-screen overflow-hidden">
            <!-- Sidebar -->
            <aside class="w-64 bg-blue-600 text-white flex flex-col transition-all duration-300">
                <!-- Logo -->
                <div class="flex items-center px-6 py-4 h-16 bg-blue-600">
                    <i class="fa-solid fa-graduation-cap text-2xl mr-3"></i>
                    <span class="text-xl font-bold tracking-wide">SIMAHASWA</span>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 overflow-y-auto py-4">
                    <a href="{{ route('dashboard') }}" class="flex items-center px-6 py-3 {{ request()->routeIs('dashboard') ? 'bg-blue-700 font-semibold' : 'hover:bg-blue-700 text-blue-100 hover:text-white' }}">
                        <i class="fa-solid fa-gauge-high w-6"></i>
                        Dashboard
                    </a>

                    <div class="px-6 py-3 mt-4 text-xs font-semibold text-blue-300 uppercase tracking-wider">
                        DATA MASTER
                    </div>

                    <a href="{{ route('prodi.index') }}" class="flex items-center px-6 py-3 {{ request()->routeIs('prodi.*') ? 'bg-blue-700 font-semibold' : 'hover:bg-blue-700 text-blue-100 hover:text-white' }}">
                        <i class="fa-solid fa-building-columns w-6"></i>
                        Program Studi
                    </a>

                    <a href="{{ route('mahasiswa.index') }}" class="flex items-center px-6 py-3 {{ request()->routeIs('mahasiswa.*') ? 'bg-blue-700 font-semibold' : 'hover:bg-blue-700 text-blue-100 hover:text-white' }}">
                        <i class="fa-solid fa-users w-6"></i>
                        Mahasiswa
                    </a>

                    <div class="px-6 py-3 mt-4 text-xs font-semibold text-blue-300 uppercase tracking-wider">
                        AKADEMIK
                    </div>

                    <a href="{{ route('nilai.index') }}" class="flex items-center px-6 py-3 {{ request()->routeIs('nilai.*') ? 'bg-blue-700 font-semibold' : 'hover:bg-blue-700 text-blue-100 hover:text-white' }}">
                        <i class="fa-solid fa-chart-simple w-6"></i>
                        Nilai Mahasiswa
                    </a>
                </nav>
            </aside>

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col relative overflow-hidden">
                <!-- Topbar -->
                <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6 z-10">
                    <div>
                        <!-- Optional: Sidebar Toggle -->
                    </div>
                    
                    <div class="flex items-center gap-4">
                        <div class="text-gray-500 font-medium text-sm">
                            {{ Auth::user()->name }}
                        </div>
                        <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 overflow-hidden cursor-pointer">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="ml-2 border-l border-gray-200 pl-4">
                            @csrf
                            <button type="submit" class="text-gray-500 hover:text-red-500 transition-colors" title="Logout">
                                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                            </button>
                        </form>
                    </div>
                </header>

                <!-- Page Content -->
                <main class="flex-1 overflow-y-auto bg-gray-50 p-6">
                    <!-- Page Heading -->
                    @if (isset($header))
                        <div class="mb-6">
                            <h2 class="text-2xl font-normal text-gray-600">
                                {{ $header }}
                            </h2>
                        </div>
                    @endif

                    {{ $slot }}
                </main>

                <!-- Footer -->
                <footer class="py-4 text-center text-xs text-gray-400 border-t border-gray-200">
                    &copy; 2026 <span class="font-semibold text-gray-500">Simahaswa</span> — Sistem Informasi Manajemen Mahasiswa
                </footer>
            </div>
        </div>
    </body>
</html>
