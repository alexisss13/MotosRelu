<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Moto;
use App\Models\Marca;
use App\Models\Venta;
use App\Models\Modelo;

class VentaController extends Controller
{
    public function show($id_moto)
    {
        $moto = Moto::find($id_moto);
        
        if (!$moto) {
            return redirect()->route('home')->with('error', 'Moto no encontrada');
        }

        return view('venta', compact('moto'));
    }

    public function create($id_moto)
    {
        $moto = Moto::findOrFail($id_moto);  // Obtener la moto por su ID
        return view('venta.create', compact('moto'));
    }

    public function store(Request $request)
    {
        // Validar los datos recibidos
        $validated = $request->validate([
            'nombre_cliente' => 'required|string',
            'apellido_cliente' => 'required|string',
            'email_cliente' => 'required|email',
            'telefono_cliente' => 'required|string',
            'dni_cliente' => 'required|numeric',
            'departamento' => 'required|string',
            'provincia' => 'required|string',
            'distrito' => 'required|string',
            'id_moto' => 'required|exists:motos,id_moto',  // Validar que la moto exista
        ]);
    
        // Crear una nueva venta
        $venta = new Venta();
        $venta->nombre_cliente = $validated['nombre_cliente'];
        $venta->apellido_cliente = $validated['apellido_cliente'];
        $venta->email_cliente = $validated['email_cliente'];
        $venta->telefono_cliente = $validated['telefono_cliente'];
        $venta->dni_cliente = $validated['dni_cliente'];
        $venta->departamento = $validated['departamento'];
        $venta->provincia = $validated['provincia'];
        $venta->distrito = $validated['distrito'];
        $venta->id_moto = $validated['id_moto'];
        $venta->save();
    
        // Si es necesario, puedes retornar una respuesta JSON
        return response()->json(['success' => true]);
    }
    

}
