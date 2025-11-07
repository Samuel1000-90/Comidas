<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function agregar($id, Request $request)
    {
        // Aquí procesas la lógica de agregar al pedido
        // Ejemplo:
        // Pedido::create([...]);

        return redirect()->back()->with('success', 'Producto agregado correctamente');
    }
}
