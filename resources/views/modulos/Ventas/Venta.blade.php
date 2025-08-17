@extends('welcome')
@section('contenido')


<div class="content-wrapper">

    <section class="content-header">
        <h1>Gestionar la Venta ID: {{ $venta->id }} - Cliente: <b>{{ $venta->CLIENTE->nombre }}</b></h1>

        <h4>Fecha: {{ $venta->fecha }}</h4>
        @if($venta->estado == 'Creada')
            <h3>Estado Actual: <button class="btn btn-warning">Creada</button></h3>
        @else
            <h3>Estado Actual: <button class="btn btn-success">Finalizada</button></h3>
        @endif

        @php
            $tot = floatval($venta->total);
            $total = number_format($tot, 2, '.', ',');
        @endphp

        <h3>Total: {{ $moneda }} {{ $total }}</h3>
        @if($venta->estado != "Finalizada" && $total > 0)
        <form method="post" action="{{ url('Finalizar-Venta') }}">
            @csrf
            <input type="hidden" name="id_venta" value="{{ $venta->id }}">
            <button type="submit" class="btn btn-success">Finalizar Venta</button>
        </form>
        @endif

        @if($venta->estado == 'Finalizada')
            <a href="{{ url('Factura/' . $venta->id) }}" target="_blank">
                <button class="btn btn-primary" type="button">Factura</button>
            </a>
        @endif
    </section>

    <section class="content">

        <div class="box">

            <div class="box-body">

                @if($venta->estado == 'Creada')

                    <h2>Agregar Productos</h2>

                    <form method="post" action="{{ url('Agregar-Producto-Venta') }}">
                        @csrf

                        <div class="col-md-3 selectProducto">

                            <select name="id_producto" class="form-control select2" id="producto" required>

                                <option value="">Elegir...</option>
                                @foreach($productos as $producto)

                                    <option value="{{ $producto->id }}" stock="{{ $producto->stock }}">
                                        {{ $producto->nombre }}
                                    </option>

                                @endforeach
                            </select>
                        </div>


                        <div class="col-md-3 cantidadProducto">
                            <input type="hidden" id="stock">

                            <input type="number" id="cantidad" name="cantidad" class="form-control" min="1" placeholder="Cantidad" required value="1">

                            <p class="alert alert-danger" id="alertaStock" style="display:none">La Cantidad del Producto supera el Stock</p>
                        </div>

                        <input type="hidden" name="id_venta"  value="{{ $venta->id }}" >

                        <button type="submit" class="btn btn-primary">Agregar a la Venta</button>

                        <button class="btn btn-warning pull-right" type="button" data-toggle="modal"
                        data-target="#AgregarPagosTienda">Agregar Pagos </button>


                    </form>
            @endif

            <div class="col-md-4 FiltrarVentas">
                <h3>&nbsp;</h3>

                <button type="button" class="btn btn-warning btnFiltrarVentas" url="{{ url('') }}">Filtrar</button>

                <a href="{{ url('Ventas-PDF') }}" target="_blank">
                    <button type="button" class="btn btn-default">Generar PDF</button>
                </a>
            </div>



            <table class="table table-bordered table-hover table-striped  td-responsive ">

                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Imagen</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <thead>

                    @foreach($productosVenta as $producto)
                    <tr>
                        <td>{{ $producto->PRODUCTO->nombre }}</td>
                        @if($producto->PRODUCTO->imagen == '')
                            <td><img src="{{ url('storage/Productos/producto.png') }}" width="50px"></td>
                        @else
                            <td><img src="{{ url('storage/' . $producto->PRODUCTO->imagen) }}" width="50px"></td>
                        @endif
                        <td>{{ $producto->cantidad }}</td>

                        @php
                            $tot = floatval($producto->PRODUCTO->precio_venta);
                            $precio_venta = number_format($tot, 2, '.', ',');
                        @endphp

                        <td>{{ $moneda }} {{ $precio_venta }}</td>

                        @php
                            $tot = floatval($producto->PRODUCTO->precio_venta * $producto->cantidad);
                            $total = number_format($tot, 2, '.', ',');
                        @endphp

                        <td>{{ $moneda }} {{ $total }}</td>

                        <td>
                            @if ($venta->estado !='Finalizada')
                                <button class="btn btn-danger QuitarProductoVenta"
                                    PVid="{{ $producto->id }}"
                                    Pid="{{ $producto->PRODUCTO->id }}"
                                    Vid="{{ $venta->id }}"
                                    cantidad="{{ $producto->cantidad }}"
                                    url="{{ url('') }}">
                                    <i class="fa fa-times"></i>
                                </button>
                            @endif

                        </td>
                    </tr>
                    @endforeach
                </thead>
            </table>

            <hr>
            <h3>Pagos por Tienda</h3>

            <table class="table table-bordered table-hover table-striped dt-responsive">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                    <tbody>
                        @foreach($pagosTienda as $pago)
                        <tr>
                            <td>{{ $pago->producto->nombre ?? 'Producto no disponible' }}</td>

                            <td>{!! $pago->descripcion !!}</td>
                            @php
                                $tot = floatval($pago->total);
                                $total = number_format($tot, 2, '.', ',');
                            @endphp
                            <td>{{ $moneda }} {{ $total }}</td>
                            <td>
                                @if($venta->estado != 'Finalizada')
                                    <button
                                        class="btn btn-danger QuitarPagoTienda"
                                        total="{{ $pago->total }}"
                                        Pid="{{ $pago->id }}"
                                        Vid="{{ $venta->id }}"
                                        url="{{ url('Quitar-Pago-Tienda') }}">
                                        <i class="fa fa-times"></i>
                                    </button>
                                @endif
                            </td>

                        </tr>
                        @endforeach

                    </tbody>

            </table>

            <hr>

            </div>
        </div>
    </section>
</div>

<div id="AgregarPagosTienda" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" action="{{ url('AgregarPagosTienda') }}">
                @csrf

                <div class="modal-body">
                    <div class="box-body">
                        <div class="form-group">
                            <h2>Producto:</h2>
                            <select class="form-control input-lg select2" name="id_producto" required style="width: 100%;">
                                <option value="">Seleccionar...</option>
                                @foreach($productos as $producto)
                                    <option value="{{ $producto->id }}">{{ $producto->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <h2>Descripción:</h2>
                            <textarea name="descripcion" id="editor" required></textarea>
                        </div>

                        <div class="form-group">
                            <h2>Total:</h2>
                            <input type="text" class="form-control input-lg" name="total_tienda" required>

                            <input type="text" class="form-control input-lg" name="id_venta" value="{{ $venta->id }}">
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>



@endsection
