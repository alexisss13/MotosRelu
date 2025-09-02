<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Modelo extends Model
{

    protected $table = 'modelo';
    public $timestamps = false;
    protected $primaryKey = 'id_modelo';

    public function marca()
    {
        return $this->belongsTo(Marca::class, 'id_marca');
    }

    public function motos()
    {
        return $this->hasMany(Moto::class, 'id_modelo');
    }

    protected $fillable = [
        'nombre_modelo',
        'id_marca',
    ];
}