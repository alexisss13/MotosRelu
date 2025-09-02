<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    use HasFactory;
    protected $table = 'venta';  // Cambia "compras" por "ventas"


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

    // Relación con la moto
    public function moto()
    {
        return $this->belongsTo(Moto::class, 'id_moto');
    }
}
