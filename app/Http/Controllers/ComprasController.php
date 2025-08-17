<?php

namespace App\Http\Controllers;

use App\Models\Compras;
use App\Models\Ajustes;
use App\Models\Cajas;
use App\Models\Productos;
use App\Models\ProductosCompra;
use Illuminate\Http\Request;

class ComprasController extends Controller
{

    public function __construct(){
        $this->middleware('auth');
    }


    public function index()
    {
        $ajustes = Ajustes::find(1);
        $moneda = $ajustes["moneda"];

        date_default_timezone_set($ajustes["zona_horaria"]);
        $fechaHoy = date('d/m/Y');

        $caja = Cajas::where('fecha', $fechaHoy)->first();

        $compras = Compras::all();

        return view('modulos.compras.Compras', compact('moneda', 'caja', 'compras'));
    }


    public function CrearCompra(Request $request)
    {
        $datos = request();

        if ($datos["nota"] == null) {
            $nota = 'Sin Nota';
        } else {
            $nota = $datos["nota"];
        }

        Compras::create([
            'fecha_env' => $datos["fecha_env"],
            'fecha_ent' => $datos["fecha_ent"],
            'nota' => $nota,
            'estado' => 'Solicitado',
            'total' => 0
        ]);

        return redirect('Compras')->with('CompraCreada', 'OK');
    }



    public function VerCompra($id_compra)
    {
        $compra = Compras::find($id_compra);

        $ajustes = Ajustes::find(1);
        $moneda = $ajustes["moneda"];

        $productos = Productos::all();
        $productosCompra = ProductosCompra::where('id_compra', $id_compra)->get();

        $totalCompra=$productosCompra->sum(function($producto){
            return $producto->PRODUCTO->precio_compra*$producto->cantidad;
        });
        return view('modulos.compras.Compra', compact('compra', 'moneda', 'productos', 'productosCompra','totalCompra'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function AgregarProductoCompra(Request $request, $id_compra)
{
    ProductosCompra::create([
        'id_compra' => $id_compra,
        'id_producto' => $request->id_producto,
        'cantidad' => $request->cantidad,
        'estado' => 'No Entregado',
    ]);

    return redirect('Compra/' . $id_compra);
}



public function QuitarProductoCompra($id_compra, $id_productoCompra)
{
    ProductosCompra::where('id_compra', $id_compra)
                   ->where('id', $id_productoCompra)
                   ->delete();

    return redirect('Compra/'.$id_compra);
}




public function CambiarEstado(Request $request, $id_compra)
{
    $compra = Compras::find($id_compra);

    if ($compra["estado"] == 'Solicitado') {
        Compras::find($id_compra)->update([
            'estado' => 'En Camino',
            'total' => $request->totalCompra
        ]);

        $ajustes = Ajustes::find(1);
        date_default_timezone_set($ajustes["zona_horaria"]);
        $fechaHoy = date("d/m/Y");

        $caja = Cajas::where('fecha', $fechaHoy)->first();
        $egresosNuevos = $caja["egresos"] + $request->totalCompra;

        Cajas::find($caja["id"])->update([
            'egresos' => $egresosNuevos
        ]);
    } else {
        Compras::find($id_compra)->update([
            'estado' => 'Recibido'
        ]);
    }

    return redirect('Compra/' . $id_compra);
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Compras $compras)
    {
        //
    }
}
