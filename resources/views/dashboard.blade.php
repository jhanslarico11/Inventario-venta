<x-app-layout>
    <div class="min-h-screen bg-gray-900 text-white p-8">

        {{-- HEADER CON LOGO Y NOMBRE --}}
        <div class="flex justify-between items-center mb-12">
            <div class="flex items-center space-x-4">
                <img src="{{ asset('images/tridente.png') }}" alt="Logo Tridente Store"
                     class="w-14 h-14 object-contain animate-bounce" />
                <h1 class="text-4xl font-extrabold tracking-widest text-gradient">
                    Tridente Store
                </h1>
            </div>

            <div class="flex space-x-4">
                <a href="{{ route('productos.index') }}"
                   class="bg-gradient-to-r from-indigo-600 to-purple-600
                          hover:from-indigo-700 hover:to-purple-700
                          text-white px-6 py-3 rounded-xl shadow-xl
                          transition transform hover:scale-105 font-bold">
                    📦 Productos
                </a>

                <a href="{{ route('ventas.index') }}"
                   class="bg-gradient-to-r from-green-600 to-emerald-500
                          hover:from-green-700 hover:to-emerald-600
                          text-white px-6 py-3 rounded-xl shadow-xl
                          transition transform hover:scale-105 font-bold">
                    🛒 Ventas
                </a>
            </div>
        </div>

        {{-- TARJETAS DE ESTADÍSTICAS --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
            <div class="bg-gradient-to-br from-blue-600 to-blue-900 p-6 rounded-xl shadow-lg hover:scale-105 transition transform">
                <h2 class="text-lg">📦 Productos</h2>
                <p class="text-3xl font-bold mt-2">{{ $totalProductos }}</p>
            </div>

            <div class="bg-gradient-to-br from-green-600 to-green-900 p-6 rounded-xl shadow-lg hover:scale-105 transition transform">
                <h2 class="text-lg">🛒 Ventas</h2>
                <p class="text-3xl font-bold mt-2">{{ $totalVentas }}</p>
            </div>

            <div class="bg-gradient-to-br from-purple-600 to-purple-900 p-6 rounded-xl shadow-lg hover:scale-105 transition transform">
                <h2 class="text-lg">💰 Ganancia Total</h2>
                <p class="text-3xl font-bold mt-2">S/ {{ number_format($totalGanado,2) }}</p>
            </div>

            <div class="bg-gradient-to-br from-red-600 to-red-900 p-6 rounded-xl shadow-lg hover:scale-105 transition transform">
                <h2 class="text-lg">⚠ Stock Bajo</h2>
                <p class="text-3xl font-bold mt-2">{{ $stockBajo }}</p>
            </div>
        </div>

        {{-- SECCIÓN VISUAL PRINCIPAL --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
            <div class="relative overflow-hidden rounded-2xl shadow-2xl hover:scale-105 transition transform">
                <img src="{{ asset('images/ropa_mockup.png') }}" alt="Ropa Tridente Store"
                     class="w-full h-80 object-cover brightness-90 hover:brightness-110 transition duration-300">
                <div class="absolute inset-0 bg-black/40 flex flex-col justify-center items-center text-center p-6">
                    <h2 class="text-3xl font-bold text-white mb-2">Nuevos Productos</h2>
                    <p class="text-white/80 text-sm">Explora nuestra nueva colección de ropa exclusiva.</p>
                </div>
            </div>

            <div class="relative overflow-hidden rounded-2xl shadow-2xl hover:scale-105 transition transform bg-gradient-to-tr from-pink-500 to-orange-400">
                <div class="flex flex-col justify-center items-center h-80 p-6 text-center">
                    <h2 class="text-3xl font-bold text-white mb-2">Tridente Store News</h2>
                    <p class="text-white/90 text-sm">Mantente al día con nuestras ofertas y promociones especiales.</p>
                    <button class="mt-6 px-6 py-2 bg-white/20 text-white font-bold rounded-lg hover:bg-white/30 transition">
                        Ver Noticias
                    </button>
                </div>
            </div>
        </div>

        {{-- NUEVA SECCIÓN INFERIOR --}}
        <div class="relative rounded-3xl overflow-hidden shadow-2xl mb-12">
            <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 animate-gradient-x opacity-80"></div>
            <div class="relative p-12 flex flex-col md:flex-row items-center justify-between space-y-6 md:space-y-0">
                <div>
                    <h2 class="text-4xl font-extrabold text-white mb-2">Bienvenido a Tridente Store</h2>
                    <p class="text-white/80 max-w-md">Descubre las últimas tendencias en ropa y accesorios. Calidad premium y estilo futurista solo para ti.</p>
                </div>
                <div class="flex space-x-4">
                    <img src="{{ asset('images/ropa_mockup.png') }}" class="w-32 h-32 object-cover rounded-xl shadow-lg" alt="Producto destacado">
                    <img src="{{ asset('images/tridente.png') }}" class="w-32 h-32 object-contain animate-bounce" alt="Logo Tridente">
                </div>
            </div>
        </div>

    </div>

    {{-- ESTILOS --}}
    <style>
        .text-gradient {
            background: linear-gradient(90deg, #ff6ec4, #7873f5, #42e695);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        @keyframes gradient-x {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .animate-gradient-x {
            background-size: 200% 200%;
            animation: gradient-x 8s ease infinite;
        }
    </style>

</x-app-layout>
