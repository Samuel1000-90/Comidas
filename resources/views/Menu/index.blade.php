<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Menú') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if(session('success'))
                    <div class="mb-4 px-4 py-2 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
                @endif

                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-700">Lista de productos</h3>
                    <a href="{{ route('menus.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">+ Agregar</a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @forelse($menus as $item)
                        <div class="border rounded p-4">
                            <h4 class="font-semibold">{{ $item->nombre }}</h4>
                            <p class="text-sm text-gray-600">{{ $item->descripcion }}</p>
                            <p class="mt-2 font-medium">${{ number_format($item->precio ?? 0, 0, ',', '.') }}</p>

                            <div class="mt-3 flex gap-2">
                                <a href="{{ route('menus.edit', $item) }}" class="px-3 py-1 border rounded text-sm">Editar</a>
                                <form action="{{ route('menus.destroy', $item) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Eliminar?')" class="px-3 py-1 border rounded text-sm text-red-600">Eliminar</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center text-gray-500">No hay elementos.</div>
                    @endforelse
                </div>

                <div class="mt-6">{{ $menus->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
