<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductosVenta extends Model
{
    use HasFactory;

    protected $table = 'productos_venta';

    protected $fillable = [
        'id_venta',
        'id_producto',
        'cantidad',
        'total',
    ];

    public $timestamps = false;

    public function PRODUCTO()
    {
        return $this->belongsTo(Productos::class, 'id_producto');
    }
}
