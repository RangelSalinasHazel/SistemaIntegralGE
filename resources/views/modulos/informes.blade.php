@extends('welcome')
@section('contenido')
<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-bar-chart"></i> Informes</h1>
    </section>
    <section class="content">
        <div class="box">

            <div class="row">

                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-green">
                            <i class="fa fa-mail-forward"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Ingresos</span>
                            <span class="info-box-number">{{ $ajustes->moneda }} {{ $ingresos }} </span>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-red">
                            <i class="fa fa-mail-reply"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Egresos</span>
                            <span class="info-box-number">{{ $ajustes->moneda }} {{ $egresos }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-purple">
                            <i class="fa fa-shopping-cart"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Ventas</span>
                            <span class="info-box-number"> {{ $ventas }}</span>
                        </div>
                    </div>
                </div>


                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-yellow">
                            <i class="fa fa-cart-plus"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Pedidos</span>
                            <span class="info-box-number">$ 500</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-navy">
                            <i class="fa fa-users"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Usuarios</span>
                            <span class="info-box-number">{{$users}}</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-orange">
                            <i class="fa fa-cubes"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Productos</span>
                            <span class="info-box-number">{{ $productos }}</span>
                        </div>
                    </div>
                </div>


                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-aqua">
                            <i class="fa fa-user-plus"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Clientes</span>
                            <span class="info-box-number">{{ $clientes }}</span>
                        </div>
                    </div>
                </div>

            </div>

            <br>
            <hr>
            <input type="hidden" id="mesUno" value="{{ $mesUno }}">
            <input type="hidden" id="mesDos" value="{{ $mesDos }}">
            <input type="hidden" id="mesTres" value="{{ $mesTres }}">
            <input type="hidden" id="mesCuatro" value="{{ $mesCuatro }}">
            <input type="hidden" id="mesCinco" value="{{ $mesCinco }}">
            <input type="hidden" id="mesSeis" value="{{ $mesSeis }}">
            <input type="hidden" id="mesSiete" value="{{ $mesSiete }}">

            <input type="hidden" id="mesActual" value="{{ $mesActual2 }}">

            <input type="hidden" id="mesUnoEg" value="{{ $mesUnoEg }}">
            <input type="hidden" id="mesDosEg" value="{{ $mesDosEg }}">
            <input type="hidden" id="mesTresEg" value="{{ $mesTresEg }}">
            <input type="hidden" id="mesCuatroEg" value="{{ $mesCuatroEg }}">
            <input type="hidden" id="mesCincoEg" value="{{ $mesCincoEg }}">
            <input type="hidden" id="mesSeisEg" value="{{ $mesSeisEg }}">
            <input type="hidden" id="mesSieteEg" value="{{ $mesSieteEg }}">


                <div class="box box-success">
                    <div class="box-body">
                        <div class="chart">
                            <canvas id="barChart" style="height:230px"></canvas>
                        </div>
                    </div>
                    <!-- /.box-body -->
                </div>

        </div>
    </section>

</div>

@endsection
