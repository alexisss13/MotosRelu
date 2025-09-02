<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Moto;
use App\Models\Marca;
use App\Models\Modelo;

class CatalogoController extends Controller
{
    
    public function index()
    {
        $motos = Moto::with('modelo.marca')->paginate(10);
  
        return view('catalogo', compact('motos'));
    }
}
