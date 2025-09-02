<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Moto;
use App\Models\Marca;
use App\Models\Modelo;

class PreventaController extends Controller
{
    public function show($id_moto)
    {
        $moto = Moto::find($id_moto);
        
        if (!$moto) {
            return redirect()->route('home')->with('error', 'Moto no encontrada');
        }

        return view('preventa', compact('moto'));
    }
}
