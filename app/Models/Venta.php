<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    use HasFactory;

    protected $table = 'venta';
    public $timestamps = false;
    protected $primaryKey = 'id_venta';


    protected $fillable = [
        'nombre_cliente',
        'apellido_cliente',
        'email_cliente',
        'telefono_cliente',
        'dni_cliente',
        'departamento',
        'provincia',
        'distrito',
        'id_moto',
    ];

    public function moto()
    {
        return $this->belongsTo(Modelo::class, 'id_moto');
    }
}
