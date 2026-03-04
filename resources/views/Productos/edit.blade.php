<x-app-layout>
    <div class="min-h-screen bg-gray-900 flex items-center justify-center p-6">

        <div class="w-full max-w-4xl bg-gray-950 border border-gray-800 rounded-2xl shadow-2xl p-8">

            <h2 class="text-2xl font-bold text-yellow-400 mb-8 text-center tracking-widest">
                ✏ Editar Producto
            </h2>

            <form action="{{ route('productos.update', $producto) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <label class="block text-gray-300 mb-2">Nombre</label>
                        <input type="text" name="nombre" value="{{ $producto->nombre }}" required
                            class="w-full bg-gray-900 border border-gray-700 p-3 rounded-lg text-white focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400">
                    </div>

                    <div>
                        <label class="block text-gray-300 mb-2">Marca</label>
                        <input type="text" name="marca" value="{{ $producto->marca }}"
                            class="w-full bg-gray-900 border border-gray-700 p-3 rounded-lg text-white focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400">
                    </div>

                    <div>
                        <label class="block text-gray-300 mb-2">Género</label>
                        <select name="genero"
                            class="w-full bg-gray-900 border border-gray-700 p-3 rounded-lg text-white focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400">
                            <option value="hombre" {{ $producto->genero == 'hombre' ? 'selected' : '' }}>Hombre</option>
                            <option value="mujer" {{ $producto->genero == 'mujer' ? 'selected' : '' }}>Mujer</option>
                            <option value="unisex" {{ $producto->genero == 'unisex' ? 'selected' : '' }}>Unisex</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-300 mb-2">Talla</label>
                        <input type="text" name="talla" value="{{ $producto->talla }}" required
                            class="w-full bg-gray-900 border border-gray-700 p-3 rounded-lg text-white focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400">
                    </div>

                    <div>
                        <label class="block text-gray-300 mb-2">Color</label>
                        <input type="text" name="color" value="{{ $producto->color }}" required
                            class="w-full bg-gray-900 border border-gray-700 p-3 rounded-lg text-white focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400">
                    </div>

                    <div>
                        <label class="block text-gray-300 mb-2">Stock</label>
                        <input type="number" name="stock" value="{{ $producto->stock }}" required
                            class="w-full bg-gray-900 border border-gray-700 p-3 rounded-lg text-white focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400">
                    </div>

                    <div>
                        <label class="block text-gray-300 mb-2">Precio Compra</label>
                        <input type="number" step="0.01" name="precio_compra" value="{{ $producto->precio_compra }}" required
                            class="w-full bg-gray-900 border border-gray-700 p-3 rounded-lg text-white focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400">
                    </div>

                    <div>
                        <label class="block text-gray-300 mb-2">Precio Venta</label>
                        <input type="number" step="0.01" name="precio_venta" value="{{ $producto->precio_venta }}" required
                            class="w-full bg-gray-900 border border-gray-700 p-3 rounded-lg text-white focus:outline-none focus:border-yellow-400 focus:ring-1 focus:ring-yellow-400">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-gray-300 mb-2">Imagen Nueva (opcional)</label>
                        <input type="file" name="imagen"
                            class="w-full bg-gray-900 border border-gray-700 p-3 rounded-lg text-white
                                   file:bg-yellow-500 file:border-0 file:px-4 file:py-2 file:rounded
                                   file:text-black hover:file:bg-yellow-600">
                    </div>

                    @if($producto->imagen)
                        <div class="md:col-span-2 text-center">
                            <p class="text-gray-400 mb-2">Imagen actual:</p>
                            <img src="{{ asset('storage/'.$producto->imagen) }}"
                                 class="w-40 mx-auto rounded-lg shadow-lg border border-gray-700">
                        </div>
                    @endif

                </div>

                <div class="text-center mt-8">
                    <button type="submit"
                        class="bg-yellow-500 hover:bg-yellow-600 transition duration-300 px-10 py-3 rounded-xl text-black font-bold shadow-lg hover:shadow-yellow-500/50">
                        💾 Actualizar Producto
                    </button>
                </div>

            </form>

        </div>
    </div>
</x-app-layout>
