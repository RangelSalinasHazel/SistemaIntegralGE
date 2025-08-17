<?php

namespace App\Http\Controllers;

use App\Models\Cajas;
use App\Models\Ajustes;
use App\Models\User;
use App\Models\Productos;
use App\Models\Clientes;
use App\Models\Ventas;
use App\Models\Compras;

use Illuminate\Http\Request;

class CajasController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function VerCaja()
    {
        $ajustes = Ajustes::find(1);
        $cajas = Cajas::all();

        // Validar la zona horaria antes de usarla
        $zonaHoraria = $ajustes->zona_horaria ?? 'UTC';
        if (!in_array($zonaHoraria, timezone_identifiers_list())) {
            $zonaHoraria = 'UTC'; // Valor predeterminado si la zona horaria es inválida
        }
        date_default_timezone_set($zonaHoraria);

        $fechaHoy = date('d/m/Y');
        $caja = Cajas::where('fecha', $fechaHoy)->first();

        return view('modulos.cajas.Caja', compact('ajustes', 'cajas', 'caja'));
    }


    public function AbrirCaja(Request $request, $donde)
    {
        Cajas::where('estado', 'Abierta')->update(['estado' => 'Cerrada']);

        $ajustes = Ajustes::find(1);

        date_default_timezone_set($ajustes["zona_horaria"]);
        $fechaHoy = date('d/m/Y');

        Cajas::create([
            'fecha' => $fechaHoy,
            'saldo_inicial' => $request->saldo_inicial,
            'ingresos' => 0,
            'egresos' => 0,
            'estado' => 'Abierta'
        ]);

        return redirect('/' . $donde);
    }


    public function AbrirCerrarCaja(Request $request)
    {
        Cajas::find($request->id_caja)->update(['estado' => $request->estado]);

        return redirect('/' . $request->donde);
    }

    public function Informes()
    {
        $users = count(User::all());
        $productos = count(Productos::all());
        $clientes = count(Clientes::all());
        $ventas = count(Ventas::all());
        $compras = count(Compras::all());

        $ingresos = number_format(Ventas::sum('total'), 2, '.', ',');
        $egresos = number_format(Compras::sum('total'), 2, '.', ',');

        $ajustes = Ajustes::find(1);

            date_default_timezone_set($ajustes["zona_horaria"]);

            $añoActual = date('Y');
            $mesActual = date('m');
            $mesActual2= date('n');


            $fecha = new \DateTime("{$añoActual}-{$mesActual}-01");

            $fecha->modify('-1 month');
            $mesD = $fecha->format('m');

            $fecha->modify('-1 month');
            $mesT = $fecha->format('m');

            $fecha->modify('-1 month');
            $mesC = $fecha->format('m');

            $fecha->modify('-1 month');
            $mesCi = $fecha->format('m');

            $fecha->modify('-1 month');
            $mesS = $fecha->format('m');

            $fecha->modify('-1 month');
            $mesSi = $fecha->format('m');

            $mesUno = Ventas::where('fecha', 'LIKE', $añoActual . '/' . $mesActual . '/%')
            ->sum('total');

            $mesDos = Ventas::where('fecha', 'LIKE', $añoActual . '/' . $mesD . '/%')
                ->sum('total');

            $mesTres = Ventas::where('fecha', 'LIKE', $añoActual . '/' . $mesT . '/%')
                ->sum('total');

            $mesCuatro = Ventas::where('fecha', 'LIKE', $añoActual . '/' . $mesC . '/%')
                ->sum('total');

            $mesCinco = Ventas::where('fecha', 'LIKE', $añoActual . '/' . $mesCi . '/%')
                ->sum('total');

            $mesSeis = Ventas::where('fecha', 'LIKE', $añoActual . '/' . $mesS . '/%')
                ->sum('total');

            $mesSiete = Ventas::where('fecha', 'LIKE', $añoActual . '/' . $mesSi . '/%')
                ->sum('total');

            $mesUnoEg = Compras::where('fecha_env', 'LIKE', $añoActual . '-' . $mesActual . '-%')
                ->sum('total');
            $mesDosEg = Compras::where('fecha_env', 'LIKE', $añoActual . '-' . $mesD . '-%')
                ->sum('total');
            $mesTresEg = Compras::where('fecha_env', 'LIKE', $añoActual . '-' . $mesT . '-%')
                ->sum('total');
            $mesCuatroEg = Compras::where('fecha_env', 'LIKE', $añoActual . '-' . $mesC . '-%')
                ->sum('total');
            $mesCincoEg = Compras::where('fecha_env', 'LIKE', $añoActual . '-' . $mesCi . '-%')
                ->sum('total');
            $mesSeisEg = Compras::where('fecha_env', 'LIKE', $añoActual . '-' . $mesS . '-%')
                ->sum('total');
            $mesSieteEg = Compras::where('fecha_env', 'LIKE', $añoActual . '-' . $mesSi . '-%')
                ->sum('total');


            return view('modulos.Informes', compact(
                'users',
                'productos',
                'clientes',
                'ventas',
                'compras',
                'ingresos',
                'egresos',
                'ajustes',
                'mesUno',
                'mesDos',
                'mesTres',
                'mesCuatro',
                'mesCinco',
                'mesSeis',
                'mesSiete',
                'mesActual2',
                'mesUnoEg',
                'mesDosEg',
                'mesTresEg',
                'mesCuatroEg',
                'mesCincoEg',
                'mesSeisEg',
                'mesSieteEg',

            ));




    }









}
