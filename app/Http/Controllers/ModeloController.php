<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Modelo;
use App\Models\Marca;

class ModeloController extends Controller
{
    public function index()
    {
        $modelo = Modelo::paginate(10);

        return view('modelo.index', compact('modelo'));
    }

    public function create()
    {
        $marcas = Marca::all();
        return view('modelo.create', compact('marcas'));

        return view('modelo.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_modelo' => 'required|string|max:255',
            'id_marca' => 'required|exists:marca,id_marca',
        ]);
    
        Modelo::create([
            'nombre_modelo' => $request->nombre_modelo,
            'id_marca' => $request->id_marca,
        ]);
    
        return redirect()->route('modelo.index')->with('success', 'Modelo agregado correctamente');
    
    }

    public function edit($id_modelo)
    {
        $modelo = Modelo::findOrFail($id_modelo);
        $marcas = Marca::all();
        return view('modelo.edit', compact('modelo', 'marcas'));
    }
    
    public function update(Request $request, $id_modelo)
    {
        $request->validate([
            'nombre_modelo' => 'required|string|max:255',
            'id_marca' => 'required|exists:marca,id_marca',
        ]);
    
        $modelo = Modelo::findOrFail($id_modelo);
        $modelo->update([
            'nombre_modelo' => $request->input('nombre_modelo'),
            'id_marca' => $request->input('id_marca'),
        ]);
    
        return redirect()->route('modelo.index')->with('success', 'Modelo actualizado correctamente.');
    }

    public function destroy(Modelo $modelo)
    {
        $modelo->delete();

        return redirect()->route('modelo.index')->with('success', 'Modelo eliminada correctamente');
    }
}
