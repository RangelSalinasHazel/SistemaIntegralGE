<?php

namespace App\Http\Controllers;

use App\Models\Categorias;
use Illuminate\Http\Request;

class CategoriasController extends Controller
{
    public function __construct(){
        $this->middleware('auth');
    }

    public function index()
    {
        $categorias = Categorias::where('estado',1)->get();
        return view('modulos.productos.Categorias',compact('categorias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Categorias::create([  'nombre'=>$request->nombre, 'estado'=>1 ]);
        return redirect('Categorias')->with('CategoriaAgregada', 'OK');
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id_categoria)
    {
        $categoria = Categorias::find($id_categoria);

        $categoria->nombre = $request->nombre;

        $categoria->save();

        return redirect('Categorias')->with('CategoriaEditada', 'OK');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id_categoria)
    {
        Categorias::where('id', $id_categoria)->update(['estado' => 0]);

        return redirect('Categorias');
    }

}
