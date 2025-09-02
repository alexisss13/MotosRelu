<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Catalogo extends Model
{
    protected $table = 'motos';
    public $timestamps = false;
    protected $primaryKey = 'id_moto';

    protected $fillable = [
      'user_id', 
      'id_modelo', 
      'precio_moto', 
      'descripcion_moto', 
      'color_moto', 
      'imagen_moto'
  ];

    // Relación con el modelo Modelo
    public function modelo()
    {
        return $this->belongsTo(Modelo::class, 'id_modelo'); // Relación con la tabla modelo
    }

    public function marca()
    {
        return $this->hasOneThrough(Marca::class, Modelo::class, 'id_marca', 'id_marca', 'id_modelo', 'id_marca');
    }
}
