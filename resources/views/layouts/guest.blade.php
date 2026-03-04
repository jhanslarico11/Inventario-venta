<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Tridente Store') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-white antialiased">

    {{-- Fondo futurista --}}
    <div class="min-h-screen flex items-center justify-center
                bg-gradient-to-r from-indigo-900 via-purple-900 to-pink-900
                relative overflow-hidden">

        {{-- Opcional: efecto de partículas o líneas futuristas --}}
        <div class="absolute inset-0 opacity-20">
            <img src="{{ asset('images/futuristic-bg.png') }}" alt="" class="w-full h-full object-cover">
        </div>

        {{-- Contenedor del formulario --}}
        <div class="relative z-10 bg-gray-900/80 p-10 rounded-2xl shadow-2xl w-full max-w-md backdrop-blur-md">

            {{-- Logo Tridente Store --}}
            <div class="flex justify-center mb-6">
                <img src="{{ asset('images/tridente.png') }}" alt="Logo Tridente Store"
                     class="w-20 h-20 object-contain animate-bounce" />
            </div>

            {{-- Nombre de la tienda --}}
            <h1 class="text-3xl text-center font-extrabold tracking-widest mb-6 text-gradient">
                Tridente Store
            </h1>

            {{-- Slot para el formulario (login o register) --}}
            {{ $slot }}

        </div>
    </div>

    {{-- Estilo degradado para el texto --}}
    <style>
        .text-gradient {
            background: linear-gradient(90deg, #ff6ec4, #7873f5, #42e695);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>

</body>
</html>
