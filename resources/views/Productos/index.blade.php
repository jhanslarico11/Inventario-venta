<x-app-layout>
<div class="min-h-screen bg-slate-900 p-8">

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-8">
        <h2 class="text-3xl font-extrabold text-white tracking-wide">
            📦 Inventario de Productos
        </h2>

        <a href="{{ route('productos.create') }}"
           class="bg-gradient-to-r from-indigo-600 to-purple-600
                  hover:from-indigo-700 hover:to-purple-700
                  text-white px-6 py-2 rounded-xl shadow-xl
                  transition transform hover:scale-105">
           + Nuevo Producto
        </a>
    </div>

    {{-- MENSAJES --}}
    <div class="fixed top-5 right-5 z-50">
        @if(session('success'))
            <div class="flash-message bg-gradient-to-r from-green-400 to-blue-500 text-white px-5 py-3 rounded-xl shadow-lg flex items-center space-x-2">
                <span>✅ {{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="ml-auto text-white font-bold">✖</button>
            </div>
        @endif
        @if(session('error'))
            <div class="flash-message bg-gradient-to-r from-red-400 to-pink-500 text-white px-5 py-3 rounded-xl shadow-lg flex items-center space-x-2">
                <span>⚠ {{ session('error') }}</span>
                <button onclick="this.parentElement.remove()" class="ml-auto text-white font-bold">✖</button>
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.flash-message');
            alerts.forEach(function(alert) {
                setTimeout(() => {
                    alert.style.transition = "opacity 0.5s ease, transform 0.5s ease";
                    alert.style.opacity = "0";
                    alert.style.transform = "translateY(-20px)";
                    setTimeout(() => alert.remove(), 500);
                }, 3000); // Desaparece después de 3 segundos
            });
        });
    </script>

    {{-- TABLA CONTENEDOR --}}
    <div class="bg-slate-800 rounded-2xl shadow-2xl overflow-hidden border border-slate-700">

        <table class="w-full text-sm text-gray-200">

            {{-- HEADER TABLA --}}
            <thead>
                <tr class="bg-slate-700 text-gray-100 uppercase text-xs tracking-wider">
                    <th class="p-4 text-center">Imagen</th>
                    <th class="p-4 text-left">Producto</th>
                    <th class="p-4 text-center">Género</th>
                    <th class="p-4 text-center">Stock</th>
                    <th class="p-4 text-center">P. Sugerido</th>
                    <th class="p-4 text-center">Acciones</th>
                </tr>
            </thead>

            <tbody>
                @foreach($productos as $producto)
                <tr class="border-b border-slate-700
                           odd:bg-slate-800 even:bg-slate-750
                           hover:bg-slate-700 transition duration-200">

                    {{-- IMAGEN --}}
                    <td class="p-4 text-center">
                        @if($producto->imagen)
                            <img src="{{ asset('storage/'.$producto->imagen) }}"
                                 class="w-16 h-16 object-cover mx-auto rounded-xl shadow-md">
                        @else
                            <span class="text-gray-400 text-xs italic">Sin foto</span>
                        @endif
                    </td>

                    {{-- PRODUCTO --}}
                    <td class="p-4 font-semibold">
                        {{ $producto->nombre }}
                        <span class="block text-xs text-gray-400 uppercase font-normal">
                            {{ $producto->marca }}
                        </span>
                    </td>

                    {{-- GENERO --}}
                    <td class="p-4 text-center uppercase text-xs text-gray-300">
                        {{ $producto->genero }}
                    </td>

                    {{-- STOCK --}}
                    <td class="p-4 text-center">
                        <span class="px-3 py-1 rounded-full text-xs font-bold
                            {{ $producto->stock <= 3
                                ? 'bg-red-500/30 text-red-300'
                                : 'bg-emerald-500/30 text-emerald-300' }}">
                            {{ $producto->stock }}
                        </span>
                    </td>

                    {{-- PRECIO --}}
                    <td class="p-4 text-center font-bold text-indigo-400 text-base">
                        S/ {{ number_format($producto->precio_venta, 2) }}
                    </td>

                    {{-- ACCIONES --}}
                    <td class="p-4">
                        <div class="flex flex-col space-y-3 items-center">

                            {{-- EDITAR --}}
                            <a href="{{ route('productos.edit', $producto) }}"
                               class="bg-indigo-500/20 text-indigo-300 px-3 py-1 rounded-lg text-xs font-bold hover:bg-indigo-500/40 transition">
                                📝 Editar
                            </a>

                            {{-- VENDER --}}
                            <form action="{{ route('productos.vender', $producto->id) }}"
                                  method="POST"
                                  class="bg-slate-700 p-3 rounded-xl border border-slate-600 w-full max-w-[190px]">
                                @csrf

                                <div class="flex flex-col space-y-2">

                                    <div class="flex space-x-2">
                                        <input type="number"
                                               name="cantidad"
                                               min="1"
                                               max="{{ $producto->stock }}"
                                               placeholder="Cant"
                                               class="bg-slate-800 border border-slate-600 px-2 py-1 rounded text-xs w-full text-white"
                                               required>

                                        <input type="number"
                                               step="0.01"
                                               name="precio_venta"
                                               value="{{ $producto->precio_venta }}"
                                               class="bg-slate-800 border border-slate-600 px-2 py-1 rounded text-xs w-full text-emerald-300 font-bold"
                                               required>
                                    </div>

                                    <button type="submit"
                                            class="bg-emerald-600 hover:bg-emerald-700
                                                   text-white text-xs uppercase font-bold py-1 rounded-lg transition">
                                        💰 Vender
                                    </button>

                                </div>
                            </form>

                            {{-- ELIMINAR --}}
                            <form action="{{ route('productos.destroy', $producto) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('¿Eliminar producto?')"
                                        class="text-red-400 hover:text-red-500 text-xs font-semibold transition">
                                    🗑 Eliminar
                                </button>
                            </form>

                        </div>
                    </td>

                </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>
</x-app-layout>
