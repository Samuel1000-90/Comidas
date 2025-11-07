<x-app-layout>
    <div class="max-w-md mx-auto mt-6 bg-white p-6 rounded shadow">
        <h2 class="text-2xl mb-4 font-bold">Editar Comida</h2>

        <form method="POST" action="{{ route('menus.update', $menu) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium">Nombre</label>
                <input type="text" name="nombre" value="{{ $menu->nombre }}" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium">Descripción</label>
                <textarea name="descripcion" class="w-full border p-2 rounded">{{ $menu->descripcion }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium">Precio</label>
                <input type="number" step="0.01" name="precio" value="{{ $menu->precio }}" class="w-full border p-2 rounded" required>
            </div>

            <button class="bg-green-600 text-white px-4 py-2 rounded">Actualizar</button>
        </form>
    </div>
</x-app-layout>
