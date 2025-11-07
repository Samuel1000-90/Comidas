<x-app-layout>
    <div class="max-w-md mx-auto mt-6 bg-white p-6 rounded shadow">
        <h2 class="text-2xl mb-4 font-bold">Agregar Comida</h2>

        <form method="POST" action="{{ route('menus.store') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium">Nombre</label>
                <input type="text" name="nombre" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium">Descripción</label>
                <textarea name="descripcion" class="w-full border p-2 rounded"></textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium">Precio</label>
                <input type="number" step="0.01" name="precio" class="w-full border p-2 rounded" required>
            </div>

            <button class="bg-blue-600 text-white px-4 py-2 rounded">Guardar</button>
        </form>
    </div>
</x-app-layout>
