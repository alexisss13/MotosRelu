<?php
namespace App\Http\Controllers;

use App\Models\Compra;  // Ahora el modelo es Compra
use Illuminate\Http\Request;
use App\Models\Moto;
use App\Models\Marca;
use App\Models\Venta;
use App\Models\Modelo;

class CompraController extends Controller
{
    
    // Mostrar la lista de compras
    public function index()
    {
        $ventas = Compra::paginate(10);  // Usamos 'ventas' en lugar de 'venta'
        return view('compras.index', compact('ventas'));  // Pasamos 'ventas' a la vista
    }

    // Almacenar una nueva compra
    public function store(Request $request)
    {
        // Validación de datos (puedes agregar más reglas si es necesario)
        $validated = $request->validate([
            'nombre_cliente' => 'required|string|max:255',
            'apellido_cliente' => 'required|string|max:255',
            'email_cliente' => 'required|email|max:255',
            'telefono_cliente' => 'required|string|max:20',
            'dni_cliente' => 'required|string|max:20',
            'departamento' => 'required|string|max:255',
            'provincia' => 'required|string|max:255',
            'distrito' => 'required|string|max:255',
            'id_moto' => 'required|exists:motos,id_moto', // Validar si la moto existe
        ]);

        // Crear la compra
        Compra::create([
            'nombre_cliente' => $validated['nombre_cliente'],
            'apellido_cliente' => $validated['apellido_cliente'],
            'email_cliente' => $validated['email_cliente'],
            'telefono_cliente' => $validated['telefono_cliente'],
            'dni_cliente' => $validated['dni_cliente'],
            'departamento' => $validated['departamento'],
            'provincia' => $validated['provincia'],
            'distrito' => $validated['distrito'],
            'id_moto' => $validated['id_moto'],
        ]);

        return response()->json(['success' => true]);
    }
}
