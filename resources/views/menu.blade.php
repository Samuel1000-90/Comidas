<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            🍔 {{ __('Menú de Comidas Rápidas') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">

                    {{-- Hamburguesa Clásica --}}
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <img src="https://cdn.pixabay.com/photo/2016/03/05/19/02/hamburger-1238246_1280.jpg" 
                             alt="Hamburguesa Clásica" 
                             class="w-full h-48 object-cover rounded-md mb-4">
                        <h2 class="text-xl font-semibold">Hamburguesa Clásica</h2>
                        <p class="text-gray-600">Jugosa carne de res, lechuga, tomate y queso cheddar.</p>
                        <p class="text-lg font-bold mt-2">$18.000</p>
                        <form action="{{ route('pedido.agregar', 1) }}" method="POST" class="mt-3">
                            @csrf
                            <button type="submit" 
                                    class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600">
                                Agregar al pedido 🛒
                            </button>
                        </form>
                    </div>

                    {{-- Papas Fritas --}}
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <img src="https://cdn.pixabay.com/photo/2017/01/06/19/15/french-fries-1953116_1280.jpg" 
                             alt="Papas Fritas" 
                             class="w-full h-48 object-cover rounded-md mb-4">
                        <h2 class="text-xl font-semibold">Papas Fritas</h2>
                        <p class="text-gray-600">Crocantes papas doradas con sal y salsa opcional.</p>
                        <p class="text-lg font-bold mt-2">$8.000</p>
                        <form action="{{ route('pedido.agregar', 2) }}" method="POST" class="mt-3">
                            @csrf
                            <button type="submit" 
                                    class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600">
                                Agregar al pedido 🛒
                            </button>
                        </form>
                    </div>

                    {{-- Perro Caliente --}}
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <img src="https://cdn.pixabay.com/photo/2017/02/06/15/44/hot-dog-2040933_1280.jpg" 
                             alt="Perro Caliente" 
                             class="w-full h-48 object-cover rounded-md mb-4">
                        <h2 class="text-xl font-semibold">Perro Caliente</h2>
                        <p class="text-gray-600">Pan suave, salchicha, papas trituradas y salsas al gusto.</p>
                        <p class="text-lg font-bold mt-2">$10.000</p>
                        <form action="{{ route('pedido.agregar', 3) }}" method="POST" class="mt-3">
                            @csrf
                            <button type="submit" 
                                    class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600">
                                Agregar al pedido 🛒
                            </button>
                        </form>
                    </div>

                    {{-- Pizza Personal --}}
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <img src="https://cdn.pixabay.com/photo/2017/12/09/08/18/pizza-3007395_1280.jpg" 
                             alt="Pizza Personal" 
                             class="w-full h-48 object-cover rounded-md mb-4">
                        <h2 class="text-xl font-semibold">Pizza Personal</h2>
                        <p class="text-gray-600">Masa artesanal con queso mozzarella y salsa de tomate.</p>
                        <p class="text-lg font-bold mt-2">$15.000</p>
                        <form action="{{ route('pedido.agregar', 4) }}" method="POST" class="mt-3">
                            @csrf
                            <button type="submit" 
                                    class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600">
                                Agregar al pedido 🛒
                            </button>
                        </form>
                    </div>

                    {{-- Gaseosa --}}
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <img src="https://cdn.pixabay.com/photo/2017/09/26/13/36/cola-2787224_1280.jpg" 
                             alt="Gaseosa" 
                             class="w-full h-48 object-cover rounded-md mb-4">
                        <h2 class="text-xl font-semibold">Gaseosa</h2>
                        <p class="text-gray-600">Refrescante bebida con gas, sabor cola o naranja.</p>
                        <p class="text-lg font-bold mt-2">$4.000</p>
                        <form action="{{ route('pedido.agregar', 5) }}" method="POST" class="mt-3">
                            @csrf
                            <button type="submit" 
                                    class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600">
                                Agregar al pedido 🛒
                            </button>
                        </form>
                    </div>

                    {{-- Malteada --}}
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <img src="https://cdn.pixabay.com/photo/2016/03/05/22/30/milkshake-1239341_1280.jpg" 
                             alt="Malteada" 
                             class="w-full h-48 object-cover rounded-md mb-4">
                        <h2 class="text-xl font-semibold">Malteada</h2>
                        <p class="text-gray-600">Malteada de vainilla, chocolate o fresa con crema.</p>
                        <p class="text-lg font-bold mt-2">$9.000</p>
                        <form action="{{ route('pedido.agregar', 6) }}" method="POST" class="mt-3">
                            @csrf
                            <button type="submit" 
                                    class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600">
                                Agregar al pedido 🛒
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

