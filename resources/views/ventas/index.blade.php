<x-app-layout>
    <div class="min-h-screen bg-slate-900 p-8">

        <h2 class="text-3xl font-extrabold text-white mb-8 tracking-wide text-center">
            🛒 Historial de Ventas
        </h2>

        {{-- MENSAJES FLASH --}}
        <div class="flex flex-col space-y-3 mb-6">
            @if(session('success'))
                <div class="flash-message bg-green-500/20 border border-green-500 text-green-300 px-5 py-3 rounded-xl shadow-md">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="flash-message bg-red-500/20 border border-red-500 text-red-300 px-5 py-3 rounded-xl shadow-md">
                    {{ session('error') }}
                </div>
            @endif
        </div>

        {{-- TABLA DE VENTAS --}}
        <div class="bg-slate-800 rounded-2xl shadow-2xl overflow-hidden border border-slate-700">

            <table class="w-full text-sm text-gray-200">
                <thead>
                    <tr class="bg-slate-700 text-gray-100 uppercase text-xs tracking-wider">
                        <th class="p-4 text-center">Imagen</th>
                        <th class="p-4 text-left">Producto</th>
                        <th class="p-4 text-center">Cantidad</th>
                        <th class="p-4 text-center">Ganancia</th>
                        <th class="p-4 text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($ventas as $venta)
                    <tr class="border-b border-slate-700 odd:bg-slate-800 even:bg-slate-750 hover:bg-slate-700 transition duration-200">

                        {{-- IMAGEN DEL PRODUCTO --}}
                        <td class="p-4 text-center">
                            @if($venta->producto->imagen)
                                <img src="{{ asset('storage/'.$venta->producto->imagen) }}"
                                     class="w-12 h-12 object-cover mx-auto rounded-xl shadow-md">
                            @else
                                <span class="text-gray-400 text-xs italic">Sin foto</span>
                            @endif
                        </td>

                        {{-- NOMBRE DEL PRODUCTO --}}
                        <td class="p-4 font-semibold">
                            {{ $venta->producto->nombre }}
                            <span class="block text-xs text-gray-400 uppercase font-normal">
                                {{ $venta->producto->marca }}
                            </span>
                        </td>

                        {{-- CANTIDAD --}}
                        <td class="p-4 text-center font-bold">
                            {{ $venta->cantidad }}
                        </td>

                        {{-- GANANCIA --}}
                        <td class="p-4 text-center font-bold text-emerald-400">
                            S/ {{ number_format($venta->ganancia_total, 2) }}
                        </td>

                        {{-- ACCIONES --}}
                        <td class="p-4 text-center">
                            <form action="{{ route('ventas.destroy', $venta->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('¿Eliminar esta venta?')"
                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-xl text-xs font-bold transition transform hover:scale-105">
                                    🗑 Eliminar
                                </button>
                            </form>
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- SCRIPT AUTO-CIERRE FLASH --}}
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.flash-message');
        alerts.forEach(function(alert) {
            setTimeout(function() {
                alert.style.transition = "opacity 0.5s ease, transform 0.5s ease";
                alert.style.opacity = "0";
                alert.style.transform = "translateY(-10px)";
                setTimeout(() => alert.remove(), 500);
            }, 3000); // desaparece a los 3 segundos
        });
    });
    </script>
</x-app-layout>
