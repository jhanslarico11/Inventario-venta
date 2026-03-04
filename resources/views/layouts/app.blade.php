<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Título de la pestaña -->
    <title>Tridente Store - Inventario</title>

    <!-- Favicon PNG desde public/images -->
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v=2">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-950 text-white m-0 p-0">
    <div class="min-h-screen flex flex-col">
        @include('layouts.navigation')

        @isset($header)
            <header class="bg-gray-900 border-b border-gray-800 shadow-sm">
                <div class="flex items-center h-12 pl-1">
                    <!-- Tridente pegado al borde izquierdo -->
                    <span class="text-2xl drop-shadow-[0_0_6px_rgba(255,215,0,0.8)]">🔱</span>
                    <span class="text-gray-100 font-bold ml-2 tracking-tight uppercase text-sm">
                        {{ $header }}
                    </span>
                </div>
            </header>
        @endisset

        <main class="flex-1 bg-gray-900 p-2">
            {{ $slot }}
        </main>
    </div>
</body>
</html>
