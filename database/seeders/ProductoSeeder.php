<?php

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    public function run()
    {
        $productos = [
            [
                'nombre' => 'Hamburguesa clásica',
                'descripcion' => 'Con queso, papas y salsa especial',
                'precio' => 15000,
                'imagen' => 'https://via.placeholder.com/300',
            ],
            [
                'nombre' => 'Perro caliente',
                'descripcion' => 'Con tocineta, papas y salsas al gusto',
                'precio' => 12000,
                'imagen' => 'https://via.placeholder.com/300',
            ],
            [
                'nombre' => 'Papas con pollo',
                'descripcion' => 'Porción grande con salsa tártara',
                'precio' => 10000,
                'imagen' => 'https://via.placeholder.com/300',
            ],
            [
                'nombre' => 'Hamburguesa doble',
                'descripcion' => 'Doble carne, doble queso y papas',
                'precio' => 18000,
                'imagen' => 'https://via.placeholder.com/300',
            ],
            [
                'nombre' => 'Combo familiar',
                'descripcion' => '2 hamburguesas + papas + bebida',
                'precio' => 35000,
                'imagen' => 'https://via.placeholder.com/300',
            ],
        ];

        foreach ($productos as $p) {
            Producto::create($p);
        }
    }
}

