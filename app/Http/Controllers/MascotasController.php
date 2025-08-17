<?php

namespace App\Http\Controllers;

use App\Models\Mascotas;
use App\Models\Clientes;
use Illuminate\Http\Request;

class MascotasController extends Controller
{
    public function __construct(){
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clientes= Clientes::all();
        $mascotas = Mascotas::all();
        return view('modulos.mascotas.Mascotas', compact('clientes', 'mascotas') );


    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos = request();
        $dueño = Clientes::find($datos["id_cliente"]);

        if (request("foto")) {
            $rutaImg = $datos["foto"]->store('Clientes/' . $dueño->nombre . '-' . $dueño->documento . '/' . $datos["nombre"], 'public');
        }

        if ($datos["detalles"] == null) {
            $detalles = 'Sin Detalles';

        }else{

            $detalles = $datos["detalles"];
        }

        Mascotas::create([
            'nombre' => $datos["nombre"],
            'id_cliente' => $datos["id_cliente"],
            'precio' => $datos["precio"],
            'foto' => $rutaImg,
            'detalles' => $detalles,
        ]);

        return redirect('Mascotas')->with('MascotaAgregada', 'OK');
    }

    public function VerMascotasCliente($id_cliente)
    {
        $cliente = Clientes::find($id_cliente);
        $mascotas = Mascotas::where('id_cliente', $id_cliente)->get();

        return view('modulos.mascotas.Ver-Mascotas-Cliente', compact('cliente', 'mascotas'));
    }




    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id_mascota)
{
    $clientes = Clientes::all();
    $mascotas = Mascotas::all();
    $mascota = Mascotas::find($id_mascota);

    return view('modulos.mascotas.Mascotas', compact('clientes', 'mascotas', 'mascota'));
}


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mascotas $mascotas)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mascotas $mascotas)
    {
        //
    }
}
