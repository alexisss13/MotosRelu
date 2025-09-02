<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Marca;


class MarcaController extends Controller
{
    public function index()
    {
        $marca = Marca::paginate(10);

        return view('marca.index', compact('marca'));
    }

    public function create()
    {
        return view('marca.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_marca' => 'required|string|max:20',
        ]);

        Marca::create([
            'nombre_marca' => $request->nombre_marca,
        ]);

        return redirect()->route('marca.index')->with('success', 'Marca agregada correctamente');
    }

    public function edit(Marca $marca)
    {
        return view('marca.edit', compact('marca'));
    }

    public function update(Request $request, Marca $marca)
    {
        $request->validate([
            'nombre_marca' => 'required|string|max:20',
        ]);

        $marca->update([
            'nombre_marca' => $request->nombre_marca,
        ]);

        return redirect()->route('marca.index')->with('success', 'Marca actualizada correctamente');
    }

    public function destroy(Marca $marca)
    {
        $marca->delete();

        return redirect()->route('marca.index')->with('success', 'Marca eliminada correctamente');
    }
}