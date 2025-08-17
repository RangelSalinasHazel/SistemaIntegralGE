<?php

namespace App\Http\Controllers;
use App\Models\Productos;
use App\Models\Compras;
use App\Models\ProductosCompra;
use Illuminate\Http\Request;

class InventarioController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function VerInventario()
    {
        $productos = Productos::all();
        $compras = Compras::where('estado', 'Recibido')->get();
        $NumeroCompras = count($compras);

        return view('modulos.productos.Inventario', compact('productos', 'NumeroCompras'));
    }




    public function EditarStock($id_producto)
    {
        $producto = Productos::find($id_producto);

        return response()->json(['stock' => $producto->stock]);
    }




    public function ActualizarStock(Request $request)
    {
        $datos = request();

        $Producto = Productos::find($datos["id_producto"]);

        $Producto->stock = $datos["stock"];

        $Producto->save();

        return redirect('Inventario')->with('StockEditado', 'OK');
    }





    public function ControlStock()
    {
        $compras = Compras::where('estado', 'Recibido')->get();

        return view('modulos.productos.Controlar-Stock', compact('compras'));
    }




    public function ControlarProductosStock($id_compra)
    {
        $compra = Compras::find($id_compra);
        $productos = ProductosCompra::where('id_compra', $id_compra)->get();

        return view('modulos.productos.Controlar-Stock-Productos', compact('compra', 'productos'));
    }




    public function CheckProductoStock($id_prod_compra, $id_producto, $cantidad, $id_compra)
    {
        ProductosCompra::find($id_prod_compra)->update(['estado' => 'Recibido-check']);

        $producto = Productos::find($id_producto);

        $nuevoStock = $producto["stock"] + $cantidad;

        Productos::find($id_producto)->update(['stock' => $nuevoStock]);

        $prodSinConfirmar = ProductosCompra::all()->where('id_compra', $id_compra)->where('estado', 'Recibido')->first();

        if ($prodSinConfirmar == null) {
            Compras::find($id_compra)->update(['estado' => 'Recibido-check']);
        }

        return redirect('Controlar/' . $id_compra)->with('StockCheck', 'OK');
    }










}
