<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class PagosTienda extends Model
{
    protected $table = 'pagos_tienda';

    // Campos asignables
    protected $fillable = [
        'id_venta',
        'id_producto',
        'descripcion',
        'total',
    ];

    // Desactiva las marcas de tiempo si no son necesarias
    public $timestamps = false;

    // Relación con el modelo Producto
    public function PRODUCTOS()
    {
        return $this->belongsTo(Productos::class, 'id_producto');
    }
}
