<?php

namespace App\Http\Controllers;

use App\Models\Moto;
use App\Models\Marca;
use App\Models\Modelo;
use Illuminate\Http\Request;

class MotoController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index()
  {
      $motos = Moto::with('modelo.marca')->paginate(10);

      return view('moto.index', compact('motos'));
  }


  public function create()
  {
      $marcas = Marca::all(); 
      return view('moto.create', compact('marcas'));
  }
  
  public function getModelosPorMarca($marcaId)
  {
      $modelos = Modelo::where('id_marca', $marcaId)->get();
      return response()->json($modelos);
  }
  

  /**
   * Store a newly created resource in storage.
   */
  public function store(Request $request)
  {
      $data = $request->validate([
          'marca' => 'required|exists:marca,id_marca', 
          'modelo' => 'required|exists:modelo,id_modelo', 
          'precio' => 'required|numeric',
          'descripcion' => 'required|string',
          'status' => 'required|in:0,1,2,3,4', 
      ]);
  
      $data['user_id'] = auth()->id();
  
      $imageName = NULL;
      if ($request->hasFile('banner_image')) {
          $imageObject = $request->file('banner_image');
          $imageExtension = $imageObject->getClientOriginalExtension();
          $newImageName = time() . "." . $imageExtension;
          $imageObject->move(public_path('images'), $newImageName);
          $imageName = $newImageName;
      }
      $data['banner_image'] = $imageName;
  
      Moto::create([
          'user_id' => $data['user_id'],
          'id_modelo' => $data['modelo'],
          'precio_moto' => $data['precio'],
          'descripcion_moto' => $data['descripcion'],
          'color_moto' => $data['status'],
          'imagen_moto' => $data['banner_image']
      ]);
  
      return to_route('moto.index')->with('success', 'La moto se registró satisfactoriamente');
  }
  

  /**
   * Display the specified resource.
   */

  
  


  /**
   * Show the form for editing the specified resource.
   */
  public function edit($id_moto)
  {
      $moto = Moto::findOrFail($id_moto);
      $marcas = Marca::all();  // Obtener todas las marcas
      $modelos = Modelo::where('id_marca', $moto->modelo->id_marca)->get();  // Obtener modelos de la marca de la moto actual
  
      return view('moto.edit', compact('moto', 'marcas', 'modelos'));
  }
  

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request, Moto $moto)
  {
      // Validación de los datos
      $data = $request->validate([
          'marca' => 'required|exists:marca,id_marca', 
          'modelo' => 'required|exists:modelo,id_modelo',
          'precio_moto' => 'required|numeric|min:0',
          'descripcion_moto' => 'nullable|string|max:255',
          'color_moto' => 'required|in:0,1,2,3,4',
      ]);
  
      if ($request->hasFile('imagen_moto')) {
          $imageObject = $request->file('imagen_moto');
          $imageExtension = $imageObject->getClientOriginalExtension();
          $newImageName = time() . "." . $imageExtension;
          $imageObject->move(public_path("images"), $newImageName);
          $data['imagen_moto'] = $newImageName;  
      } else {

          $data['imagen_moto'] = $moto->imagen_moto;
      }
  
      $data['id_modelo'] = $request->modelo;
  
      $moto->update($data);
  
      return redirect()->route('moto.index')->with('success', 'La moto ha sido actualizada satisfactoriamente');
  }
  

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(Moto $moto)
  {
    $moto->delete();
    return to_route('moto.index')->with('success', 'La cita se ha eliminado correctamente');
  }
}
