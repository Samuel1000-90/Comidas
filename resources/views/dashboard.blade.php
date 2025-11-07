<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Bienvenido al sistema de Comidas Rápidas 🍔') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg text-center p-6">

                <h3 class="text-2xl font-bold mb-4 text-gray-800">
                    ¡Hola {{ Auth::user()->name }}!
                </h3>

                <p class="text-gray-600 mb-6">
                    Selecciona una opción para continuar
                </p>

                <a href="{{ route('menus.index') }}"
                   class="bg-green-600 text-white px-6 py-3 rounded-md hover:bg-green-700 transition">
                    🍟 Ver Menú de Comidas
                </a>

                {{-- Si el usuario es admin, mostrar botón de gestión --}}
                @if(Auth::user()->email === 'admin@comidas.com')
                    <div class="mt-4">
                        <a href="{{ route('menus.create') }}"
                           class="bg-blue-500 text-white px-6 py-3 rounded-md hover:bg-blue-600 transition">
                            ➕ Agregar Comida (Administrador)
                        </a>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>

