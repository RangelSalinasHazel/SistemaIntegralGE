@extends('welcome')

@section('contenido')

<div class="content-wrapper">

    <section class="content-header">

        <h1><i class="fa fa-check-square-o "> Inventario </i></h1>

    </section>

    <section class="content">

        <div class="box">
            <div class="box-header">
                <h3>Compras Recibidas sin Verificar Stock: {{ $NumeroCompras }}</h3>
                <a href="">
                    <button class="btn btn-primary">Controlar Stock Compras</button>
                </a>
            </div>

            <div class="box-body">


                <table class="table table-bordered table-hover table-striped dt-responsive">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Imagen</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($productos as $producto)
                        <tr>
                            <td>{{ $producto->nombre }} - {{ $producto->codigo }}</td>
                            @if($producto->imagen == '')
                                <td><img src="{{ url('storage/Productos/producto.png') }}" width="50px"></td>
                            @else
                                <td><img src="{{ url('storage/'.$producto->imagen) }}" width="50px"></td>
                            @endif

                            @if($producto->stock >= 11 && $producto->stock < 20)
                                <td><button class="btn btn-warning">{{ $producto->stock }}</button>

                            @elseif($producto->stock <= 10)
                                <td><button class="btn btn-danger">{{ $producto->stock }}</button>
                            @else
                                <td><button class="btn btn-success">{{ $producto->stock }}</button>
                            @endif

                            <button class="btn btn-primary btnEditarStock"
                                    Pid="{{ $producto->id }}"
                                    url="{{ url('') }}">Editar Stock</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>

        </div>

    </section>

</div>


<div class="modal fade" id="EditarStock">

    <div class="modal-dialog">

        <div class="modal-content">

            <form method="post" action="{{ url('Actualizar-Stock') }}">            >

                @csrf
                @method('put')

                <div class="modal-body">

                    <div class="box-body" >

                        <div class="form-group">
                            <h2>Stock:</h2>
                            <input type="number" class="form-control input-lg" id="StockEditar" name="stock" required>
                            <input type="hidden" class="form-control input-lg" id="idProducto" name="id_producto" required>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Guardar</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
                </div>


            </form>
        </div>
    </div>
</div>







@endsection
