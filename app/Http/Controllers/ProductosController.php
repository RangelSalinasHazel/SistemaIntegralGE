<?php

namespace App\Http\Controllers;

use App\Models\Productos;
use App\Models\Categorias;
use App\Models\Ajustes;
use Illuminate\Http\Request;

class ProductosController extends Controller
{

    public function __construct(){
        $this->middleware('auth');
    }

    public function index()
    {
        $ajustes = Ajustes::find(1);
        $categorias = Categorias::where('estado', 1)->get();
        $productos = Productos::where('estado', 'Disponible')->get();

        return view('modulos.productos.Productos', compact('categorias','productos', 'ajustes'));
    }


    public function store(Request $request)
    {
        $datos = request();

        if (request('imagen')) {
            $rutaImg = $datos["imagen"]->store('Productos', 'public');
        } else {
            $rutaImg = "";
        }

        if ($datos["descripcion"] == null) {
            $descripcion = "Sin Descripción";
        } else {
            $descripcion = $datos["descripcion"];
        }

        Productos::create([
            "nombre" => $datos["nombre"],
            "id_categoria" => $datos["id_categoria"],
            "codigo" => $datos["codigo"],
            "stock" => $datos["stock"],
            "precio_compra" => $datos["precio_compra"],
            "precio_venta" => $datos["precio_venta"],
            "imagen" => $rutaImg,
            "descripcion" => $descripcion,
            "estado" => "Disponible",
        ]);

        return redirect('Productos')->with('ProductoAgregado', 'OK');
    }



    public function edit($id_producto)
    {
        $producto = Productos::find($id_producto);

        return response()->json($producto);
    }



    public function update(Request $request)
    {
        $datos = request(); // Obtiene todos los datos del request

        $producto = Productos::find($datos["id"]);

        $producto->nombre = $datos["nombre"];
        $producto->id_categoria = $datos["id_categoria"];
        $producto->codigo = $datos["codigo"];
        $producto->stock = $datos["stock"];
        $producto->precio_compra = $datos["precio_compra"];
        $producto->precio_venta = $datos["precio_venta"];

        if($datos["descripcion"] == null){
            $descripcion = 'Sin Descripción';
        }else{
            $descripcion = $datos["descripcion"];
        }
        $producto->descripcion = $descripcion;

        if(request('imagen')){
            Storage::delete('public/'.$producto->imagen);

            $rutaImg = $datos["imagen"]->store('Productos', 'public');

            $producto->imagen = $rutaImg;
        }

        $producto->save();

        return redirect('Productos')->with('ProductoActualizado', 'OK');


    }


    public function destroy($id_producto)
{
    $producto = Productos::find($id_producto);
   // Storage::delete('public/' . $producto->imagen);
    Productos::destroy($id_producto);
    return redirect('Productos');
}



}
