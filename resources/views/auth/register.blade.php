<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-r from-pink-900 via-purple-900 to-indigo-900">
        <div class="bg-gray-900/80 p-10 rounded-2xl shadow-2xl w-full max-w-md backdrop-blur-md">

            <h1 class="text-3xl font-extrabold text-center text-white mb-8 tracking-wider">
                🔱 Tridente Store
            </h1>

            {{-- Mensajes de error --}}
            @if($errors->any())
                <div class="mb-4 p-3 rounded-lg bg-red-500/20 text-red-300">
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-4">
                    <label for="name" class="block text-gray-300 text-sm font-semibold mb-1">Nombre</label>
                    <input id="name" type="text" name="name" required autofocus
                           class="w-full px-4 py-2 rounded-lg bg-gray-800 text-white placeholder-gray-400 border border-gray-700 focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition">
                </div>

                <div class="mb-4">
                    <label for="email" class="block text-gray-300 text-sm font-semibold mb-1">Correo</label>
                    <input id="email" type="email" name="email" required
                           class="w-full px-4 py-2 rounded-lg bg-gray-800 text-white placeholder-gray-400 border border-gray-700 focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition">
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-gray-300 text-sm font-semibold mb-1">Contraseña</label>
                    <input id="password" type="password" name="password" required
                           class="w-full px-4 py-2 rounded-lg bg-gray-800 text-white placeholder-gray-400 border border-gray-700 focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition">
                </div>

                <div class="mb-6">
                    <label for="password_confirmation" class="block text-gray-300 text-sm font-semibold mb-1">Confirmar Contraseña</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                           class="w-full px-4 py-2 rounded-lg bg-gray-800 text-white placeholder-gray-400 border border-gray-700 focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition">
                </div>

                <button type="submit"
                        class="w-full bg-gradient-to-r from-pink-600 to-purple-600 hover:from-pink-700 hover:to-purple-700 text-white font-bold py-2 rounded-lg shadow-lg transition transform hover:scale-105">
                    Registrarse
                </button>

                <p class="mt-4 text-sm text-gray-400 text-center">
                    ¿Ya tienes cuenta?
                    <a href="{{ route('login') }}" class="text-pink-400 hover:text-pink-200 font-semibold">Inicia sesión</a>
                </p>
            </form>
        </div>
    </div>
</x-guest-layout>
