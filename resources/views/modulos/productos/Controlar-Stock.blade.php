@extends('welcome')
@section('contenido')
<div class="content-wrapper">
    <section class="content-header">
        <h1 > <i class="fa fa-cart-plus" >  Control stock Pedidos </i> Inicio</h1>
    </section>
    <section class="content">
        <div class="box">
            <div class="box-body">
                <table class="table table-bordered table-hover table-striped dt-responsive">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Salida / Llegada</th>
                            <th>Nota</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($compras as $compra)
                            <tr>
                                <td>{{ $compra->id }}</td>
                                <td>{{ $compra->fecha_env }} / {{ $compra->fecha_ent }}</td>
                                <td>{!! $compra->nota !!}</td>
                                <td>

                                    <a href="{{ url('Controlar/'.$compra->id) }}">
                                        <button class="btn btn-primary" >Controlar</button>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>


                </table>

            </div>
        </div>
    </section>
</div>
@endsection
