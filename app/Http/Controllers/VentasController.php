<?php

namespace App\Http\Controllers;

use App\Models\Ventas;
use App\Models\Ajustes;
use App\Models\Cajas;
use App\Models\Clientes;
use App\Models\Productos;
use App\Models\ProductosVenta;
use App\Models\PagosTienda;
use Elibyy\TCPDF\Facades\TCPDF;


use Illuminate\Http\Request;


class VentasController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }



    public function index()
    {
        $ajustes = Ajustes::find(1);

        date_default_timezone_set($ajustes["zona_horaria"]);
        $fechaHoy = date('d/m/Y');

        $caja = Cajas::where('fecha', $fechaHoy)->first();

        $clientes = Clientes::all();
        $ventas = Ventas::all();

        $moneda = $ajustes["moneda"];

        return view('modulos.ventas.Ventas', compact('caja', 'clientes', 'ventas', 'moneda'));
    }

    public function CrearVenta(Request $request)
    {
        $ajustes = Ajustes::find(1);

        date_default_timezone_set($ajustes["zona_horaria"]);
        $fechaHoy = date('y/m/d    H:i');

        Ventas::create([
            'id_cliente' => $request->id_cliente,
            'fecha' => $fechaHoy,
            'total' => 0,
            'estado' => 'Creada'
        ]);

        $ultimaVenta = Ventas::orderBy('id', 'desc')->first();
        $Vid = $ultimaVenta["id"];

        return redirect('Venta/' . $Vid);
    }


    public function EliminarVenta($id_venta)
    {
        Ventas::find($id_venta)->delete();

        return redirect('Ventas');
    }


    public function VerVenta($id_venta)
    {
        $venta = Ventas::find($id_venta);

        $ajustes = Ajustes::find(1);
        $moneda = $ajustes["moneda"];

        $productos = Productos::all();

        $productosVenta = ProductosVenta::where('id_venta', $id_venta)->get();

        $pagosTienda = PagosTienda::where('id_venta', $id_venta)->get();

        return view('modulos.ventas.Venta', compact('venta', 'moneda', 'productos', 'productosVenta', 'pagosTienda'));
    }






     public function AgregarProductoVenta(Request $request)
     {
         $datos = request();

         $producto = Productos::find($datos["id_producto"]);
         $nuevoStock = $producto["stock"] - $datos["cantidad"];
         Productos::find($datos["id_producto"])->update(['stock' => $nuevoStock]);

         $total = $producto["precio_venta"] * $datos["cantidad"];
         $venta = Ventas::find($datos["id_venta"]);
         $nuevoTotal = $venta["total"] + $total;
         Ventas::find($datos["id_venta"])->update(['total' => $nuevoTotal]);

         ProductosVenta::create([
             'id_venta' => $datos["id_venta"],
             'id_producto' => $datos["id_producto"],
             'cantidad' => $datos["cantidad"],
             'total' => $total,
         ]);


         return redirect('Venta/' . $datos["id_venta"]);
     }



     public function QuitarProductoVenta($id_venta, $id_producto_venta, $id_producto, $cantidad)
     {
         ProductosVenta::find($id_producto_venta)->delete();

         $producto = Productos::find($id_producto);
         $nuevoStock = $producto["stock"] + $cantidad;
         Productos::find($id_producto)->update(['stock' => $nuevoStock]);

         $total = $producto["precio_venta"] * $cantidad;
         $venta = Ventas::find($id_venta);
         $nuevoTotal = $venta["total"] - $total;
         Ventas::find($id_venta)->update(['total' => $nuevoTotal]);

         return redirect('Venta/' . $id_venta);
     }






     public function QuitarPagoTienda($id_venta, $id_pago, $total)
    {
        // Eliminar el pago de la tienda
        PagosTienda::find($id_pago)->delete();

        // Buscar la venta asociada
        $venta = Ventas::find($id_venta);

        // Calcular el nuevo total
        $nuevoTotal = $venta["total"] - $total;

        // Actualizar el total en la tabla de ventas
        Ventas::find($id_venta)->update(['total' => $nuevoTotal]);

        // Redirigir de vuelta a la vista de la venta
        return redirect('Venta/' . $id_venta);
    }


     public function AgregarPagosTienda(Request $request)
     {
         $datos = request();

         $venta = Ventas::find($datos["id_venta"]);

         $nuevoTotal = $venta["total"] + $datos["total_tienda"];

         Ventas::find($datos["id_venta"])->update(['total' => $nuevoTotal]);

         PagosTienda::create([
             'id_venta' => $datos["id_venta"],
             'id_producto' => $datos["id_producto"],
             'descripcion' => $datos["descripcion"],
             'total' => $datos["total_tienda"],
         ]);

         return redirect('Venta/' . $datos["id_venta"]);
     }



     public function FinalizarVenta(Request $request)
    {
        Ventas::find($request->id_venta)->update(['estado' => 'Finalizada']);

        $ajustes = Ajustes::find(1);
        date_default_timezone_set($ajustes["zona_horaria"]);

        $fechaHoy = date("d/m/Y");

        $caja = Cajas::where('fecha', $fechaHoy)->first();

        $venta = Ventas::find($request->id_venta);

        $ingresosNuevos = $caja["ingresos"] + $venta["total"];

        Cajas::find($caja["id"])->update(['ingresos' => $ingresosNuevos]);

        return redirect('Venta/' . $request->id_venta);
    }


    public function FacturaPDF($id_venta)
    {
        $pdf = new \Elibyy\TCPDF\TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);

        $pdf->SetCreator('Tienda');
        $pdf->SetTitle('Factura: ' . $id_venta);
        $pdf->SetMargins(10, 10, 10, false);
        $pdf->SetAutoPageBreak(true, 20);
        $pdf->AddPage();

        $ajustes = Ajustes::find(1);
        $venta = Ventas::find($id_venta);

        $logo = storage_path('app/public/logo.png');
        $pdf->Image($logo, 150, 10, 40, '', 'T', false, 300, '', false, false, 0, false, false, false);

        $html = '<h1>Tienda</h1>
        <p>Dirección: ' . $ajustes["direccion"] . '<br>
        Teléfono: ' . $ajustes["telefono"] . '</p><br>';

        $cliente = Clientes::find($venta["id_cliente"]);

        $html .= '<h3>Cliente</h3>
        <p>' . $cliente["nombre"] . ' | ' . $cliente["documento"] . '<br>
        Dirección: ' . $cliente["direccion"] . '<br>
        Teléfono: ' . $cliente["telefono"] . '<br>
        Email: ' . $cliente["email"] . '<br>
        </p>

        <p><strong>Factura #: </strong> Tienda-' . $id_venta . '<br>
        <strong>Fecha: </strong>' . $venta["fecha"] . '<br>
        </p>
        ';

        //Productos  info
        $html .= '<h3>Productos</h3>
        <table border="1" cellpadding="5">
            <thead>
                <tr>
                    <th width="25%">Producto</th>
                    <th width="15%">Cantidad</th>
                    <th width="25%">Precio Unitario</th>
                    <th width="20%">Total</th>
                </tr>
            </thead>
            <tbody>';

        $productos = ProductosVenta::where('id_venta', $id_venta)->get();
        $totalAmount = 0;

        foreach ($productos as $producto) {
            $precioUnitario = $producto["total"] / $producto["cantidad"];
            $total = $producto["total"];
            $totalAmount += $total;

            $html .= '<tr>
                        <td width="25%">' . $producto->PRODUCTO->nombre . '</td>
                        <td width="15%">' . $producto->cantidad . '</td>
                        <td width="25%">' . $ajustes["moneda"] . number_format($precioUnitario, 2, '.', ',') . '</td>
                        <td width="20%">' . $ajustes["moneda"] . number_format($producto["total"], 2, '.', ',') . '</td>
                    </tr>';
        }

        $html .= '
            </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" align="right"><strong>Total</strong></td>
                        <td><strong>' . $ajustes["moneda"] . number_format($producto["total"], 2, '.', ',') . '</strong></td>
                    </tr>
                </tfoot>
        </table>';



        $html .= '<h3>Tienda</h3>
        <table border="1" cellpadding="5">
            <thead>
                <tr>
                    <th width="30%">Producto</th>
                    <th width="30%">Descripcion </th>
                    <th width="25%">Total</th>
                </tr>
            </thead>
            <tbody>';

            $tienda = PagosTienda::where('id_venta', $id_venta)->get();

            $totalAmount2 = 0;

            foreach ($tienda as $pagos) {
                $total = $pagos["total"];
                $totalAmount2 += $total;

                $html .= '<tr>
                            <td width="30%">' . $pagos->id_producto . '</td>
                            <td width="30%">' . $pagos->descripcion . '</td>
                            <td width="25%">' . $ajustes["moneda"] . number_format($pagos["total"], 2, '.', ',') . '</td>
                          </tr>';
            }



            $html .= '</tbody>
            <tfoot>
                <tr>
                    <td colspan="4" align="right"><strong>Total</strong></td>
                    <td><strong>' . $ajustes["moneda"] . number_format($totalAmount, 2, '.', ',') . '</strong></td>
                </tr>
            </tfoot>
            </table>';
            $totalPagar = $totalAmount + $totalAmount2;

            $html .= '<p style="text-align:right"><strong>Total: ' . $ajustes["moneda"] .
                number_format($totalPagar, 2, '.', ',') . '</strong></p>';





        $pdf->writeHTML($html, true, false, true, false, '');
        $pdf->Output('Factura-Tienda' . $id_venta . '.pdf', 'I');
    }


    public function VentasPDF()
    {
        $pdf = new \Elibyy\TCPDF\TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);

        $pdf->SetCreator('Tienda');
        $pdf->SetTitle('Ventas');
        $pdf->SetMargins(10, 10, 10, false);
        $pdf->SetAutoPageBreak(true, 20);
        $pdf->AddPage();

        $ajustes = Ajustes::find(1);
        $ventas = Ventas::orderBy('id', 'desc')->get();

        //ventas listado
        $html = '<h3>Ventas</h3>
        <table border="1" cellpadding="5">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Total</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>';

            foreach($ventas as $venta){
                $html .= '<tr>
                                <td>' . $venta->fecha . '</td>
                                <td>' . $venta->CLIENTE->nombre . '</td>
                                <td>' . $ajustes["moneda"] . number_format($venta->total, 2, '.', ',') . '</td>
                                <td>' . $venta->estado . '</td>
                            </tr>';

            }

        $html.= '</tbody>
            </table>';

        $pdf->writeHTML($html, true, false, true, false, '');
        $pdf->Output('Ventas pdf', 'I');
    }


    public function FiltrarVentas($fechaInicial, $fechaFinal)
    {
        $fi = $fechaInicial . ' 00:00';
        $ff = $fechaFinal . ' 23:59';

        $fechaInicio = Carbon::createFromFormat('Y-m-d H:i', $fi)->format('Y/m/d H:i:s');
        $fechaFin = Carbon::createFromFormat('Y-m-d H:i', $ff)->format('Y/m/d H:i:s');

        $ajustes = Ajustes::find(1);

        date_default_timezone_set($ajustes["zona_horaria"]);
        $fechaHoy = date('d/m/Y');

        $caja = Cajas::where('fecha', $fechaHoy)->first();

        $clientes = Clientes::all();
        $ventas = Ventas::whereBetween('fecha', [$fechaInicio, $fechaFin])->get();

        $moneda = $ajustes["moneda"];

        return view('modulos.ventas.Ventas', compact('caja', 'clientes', 'ventas', 'moneda'));
    }








}
