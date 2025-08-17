@extends('welcome')

@section('contenido')
<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-fax"></i> caja</h1>
    </section>
    <section class="content">
        <div class="box">
            <div class="box">
                <div class="box-body">
                    @if($caja == null)
                    <button class="btn btn-success" data-toggle="modal" data-target="#AbrirCaja">
                        Abrir Caja
                    </button>

                    @else
                        @if($caja->estado == 'Abierta')
                        <form method="post">
                            @csrf

                            <input type="hidden" name="id_caja" value="{{ $caja->id }}">
                            <input type="hidden" name="estado" value="Cerrada">
                            <input type="hidden" name="donde" value="Cajas">

                            <button type="submit" class="btn btn-danger pull-right">Cerrar Caja</button>
                        </form>
                    @else
                    <form method="post">
                        @csrf

                        <input type="hidden" name="id_caja" value="{{ $caja->id }}">
                        <input type="hidden" name="estado" value="Abierta">
                        <input type="hidden" name="donde" value="Cajas">

                        <button type="submit" class="btn btn-success pull-right">Abrir Caja de Nuevo</button>
                    </form>

                    @endif





                    <table class="table table-bordered">
                        <tbody>

                            <tr>
                                @php
                                    $total = floatval($caja->saldo_inicial);
                                    $saldo_inicial = number_format($total, 2, '.', ',');
                                @endphp

                                <td class="bg-yellow">
                                    <h4>SALDO INICIAL</h4>
                                </td>
                                <td class="bg-yellow" style="font-size: 20px">
                                    {{ $ajustes->moneda }} {{ $saldo_inicial }}
                                </td>
                            </tr>

                            <tr>
                                @php
                                    $total = floatval($caja->ingresos);
                                    $ingresos = number_format($total, 2, '.', ',');
                                @endphp

                                <td class="bg-green">
                                    <h4>INGRESOS</h4>
                                </td>
                                <td class="bg-green" style="font-size: 20px">
                                    {{ $ajustes->moneda }} {{ $ingresos }}
                                </td>
                            </tr>



                            <tr>
                                    @php
                                        $total = floatval($caja->egresos);
                                        $egresos = number_format($total, 2, '.', ',');
                                    @endphp

                                    <td class="bg-red">
                                        <h4>EGRESOS</h4>
                                    </td>
                                    <td class="bg-red" style="font-size: 20px">
                                        {{ $ajustes->moneda }} {{ $egresos }}
                                    </td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                @php
                                    $cajaTotal = $caja->saldo_inicial + $caja->ingresos - $caja->egresos;

                                    $total = floatval($cajaTotal);
                                    $total = number_format($total, 2, '.', ',');
                                @endphp

                                <td class="bg-primary">
                                    <h4>TOTAL</h4>
                                </td>
                                <td class="bg-primary" style="font-size: 20px">
                                    {{ $ajustes->moneda }} {{ $total }}
                                </td>
                            </tr>


                        </tbody>
                    </table>

                    @endif

                    <hr>

                    <h3>Cajas</h3>

                    <table class="table table-bordered table-hover table-striped dt-responsive">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Monto Inicial</th>
                                <th>Ingresos</th>
                                <th>Egresos</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cajas as $caja)
                            <tr>
                                <td>{{ $caja->fecha }}</td>

                                @php
                                    // Cálculo del saldo inicial
                                    $total = floatval($caja->saldo_inicial);
                                    $saldo_inicial = number_format($total, 2, '.', ',');
                                @endphp
                                <td>{{ $ajustes->moneda }} {{ $saldo_inicial }}</td>

                                @php
                                    // Cálculo de ingresos
                                    $total = floatval($caja->ingresos);
                                    $ingresos = number_format($total, 2, '.', ',');
                                @endphp
                                <td>{{ $ajustes->moneda }} {{ $ingresos }}</td>

                                @php
                                    // Cálculo de egresos
                                    $total = floatval($caja->egresos);
                                    $egresos = number_format($total, 2, '.', ',');
                                @endphp
                                <td>{{ $ajustes->moneda }} {{ $egresos }}</td>

                                @php
                                    // Cálculo del total
                                    $cajaTotal = $caja->saldo_inicial + $caja->ingresos - $caja->egresos;
                                    $total = floatval($cajaTotal);
                                    $total = number_format($total, 2, '.', ',');
                                @endphp
                                <td>{{ $ajustes->moneda }} {{ $total }}</td>
                            </tr>
                            @endforeach

                        </tbody>

                    </table>
                </div>
            </div>

        </div>
    </section>
</div>



<div id="AbrirCaja" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" action="{{ url('AbrirCaja/Cajas') }}">
                @csrf
                <div class="modal-body">
                    <div class="box-body">
                        <div class="form-group">
                            <h2>Saldo Inicial:</h2>
                            <input type="text" class="form-control input-lg" name="saldo_inicial" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-success" type="submit">Abrir Caja</button>
                    <button class="btn btn-danger" type="button" data-dismiss="modal">Cerrar</button>
                </div>
            </form>
        </div>
    </div>
</div>



@endsection
