@extends('welcome')

@section('contenido')
<div class="content-wrapper">
    <section class="content-header">
        <h1>Gestionar Stock Compra ID: {{ $compra->id }}</h1>
        <h4>Fecha de Salida: {{ $compra->fecha_env }}</h4>
        <h4>Fecha de Llegada: {{ $compra->fecha_ent }}</h4>
    </section>

    <section class="content">
        <div class="box">
            <div class="box-body">
                <table class="table table-bordered table-hover table-striped dt-responsive">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Imagen</th>
                            <th>Cantidad</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($productos as $producto)
                            <tr>
                                <td>{{ $producto->PRODUCTO->nombre }} - {{ $producto->PRODUCTO->codigo }}</td>

                                @if($producto->PRODUCTO->imagen == '')
                                    <td><img src="{{ url('storage/Productos/producto.png') }}" width="50px"></td>
                                @else
                                    <td><img src="{{ url('storage/' . $producto->PRODUCTO->imagen) }}" width="50px"></td>
                                @endif
                                <td>{{ $producto->cantidad }}</td>
                                <td>
                                    @if($producto->estado == 'Recibido')
                                        <button class="btn btn-success ConfirmarStock"
                                                Pid="{{ $producto->id_producto }}"
                                                PCid="{{ $producto->id }}"
                                                Pcantidad="{{ $producto->cantidad }}"
                                                Cid="{{ $compra->id }}"
                                                url="{{ url('') }}">
                                            <i class="fa fa-check"></i>
                                        </button>
                                    @else
                                        <button class="btn btn-success">Check</button>
                                    @endif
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
