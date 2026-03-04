<x-app-layout>
    <div class="min-h-screen bg-gray-900 flex items-center justify-center p-6">

        <div class="w-full max-w-4xl bg-gray-950 border border-gray-800 rounded-2xl shadow-2xl p-8">

            <h2 class="text-2xl font-bold text-cyan-400 mb-8 text-center tracking-widest">
                🚀 Nuevo Producto
            </h2>

            <form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <label class="block text-gray-300 mb-2">Nombre</label>
                        <input type="text" name="nombre" required
                            class="w-full bg-gray-900 border border-gray-700 p-3 rounded-lg text-white focus:outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400">
                    </div>

                    <div>
                        <label class="block text-gray-300 mb-2">Marca</label>
                        <input type="text" name="marca"
                            class="w-full bg-gray-900 border border-gray-700 p-3 rounded-lg text-white focus:outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400">
                    </div>

                    <div>
                        <label class="block text-gray-300 mb-2">Género</label>
                        <select name="genero" required
                            class="w-full bg-gray-900 border border-gray-700 p-3 rounded-lg text-white focus:outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400">
                            <option value="">Seleccione género</option>
                            <option value="hombre">Hombre</option>
                            <option value="mujer">Mujer</option>
                            <option value="unisex">Unisex</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-300 mb-2">Talla</label>
                        <input type="text" name="talla" required
                            class="w-full bg-gray-900 border border-gray-700 p-3 rounded-lg text-white focus:outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400">
                    </div>

                    <div>
                        <label class="block text-gray-300 mb-2">Color</label>
                        <input type="text" name="color" required
                            class="w-full bg-gray-900 border border-gray-700 p-3 rounded-lg text-white focus:outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400">
                    </div>

                    <div>
                        <label class="block text-gray-300 mb-2">Stock</label>
                        <input type="number" name="stock" required
                            class="w-full bg-gray-900 border border-gray-700 p-3 rounded-lg text-white focus:outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400">
                    </div>

                    <div>
                        <label class="block text-gray-300 mb-2">Precio Compra</label>
                        <input type="number" step="0.01" name="precio_compra" required
                            class="w-full bg-gray-900 border border-gray-700 p-3 rounded-lg text-white focus:outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400">
                    </div>

                    <div>
                        <label class="block text-gray-300 mb-2">Precio Venta</label>
                        <input type="number" step="0.01" name="precio_venta" required
                            class="w-full bg-gray-900 border border-gray-700 p-3 rounded-lg text-white focus:outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-gray-300 mb-2">Imagen</label>
                        <input type="file" name="imagen"
                            class="w-full bg-gray-900 border border-gray-700 p-3 rounded-lg text-white
                                   file:bg-cyan-600 file:border-0 file:px-4 file:py-2 file:rounded
                                   file:text-white hover:file:bg-cyan-700">
                    </div>

                </div>

                <div class="text-center mt-8">
                    <button type="submit"
                        class="bg-cyan-600 hover:bg-cyan-700 transition duration-300 px-10 py-3 rounded-xl text-white font-bold shadow-lg hover:shadow-cyan-500/50">
                        💾 Guardar Producto
                    </button>
                </div>

            </form>

        </div>
    </div>
</x-app-layout>
