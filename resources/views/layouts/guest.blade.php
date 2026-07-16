<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Simahaswa - Login</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gray-50 flex items-center justify-center min-h-screen">
        <div class="w-full sm:max-w-md mt-6 px-8 py-8 bg-white border-[3px] border-blue-600 rounded-lg shadow-sm">
            <div class="flex flex-col items-center mb-6">
                <i class="fa-solid fa-graduation-cap text-5xl text-blue-600 mb-2"></i>
                <h1 class="text-3xl font-bold text-gray-800">Simahaswa</h1>
                <p class="text-gray-500 text-sm mt-1">Sistem Informasi Manajemen Mahasiswa</p>
            </div>

            {{ $slot }}

            <div class="mt-8 text-center text-sm text-gray-500">
                Demo: admin@simahaswa.com / password123
            </div>
        </div>
    </body>
</html>
