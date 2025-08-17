@extends('welcome')

@section('contenido')

<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-cubes"></i> Gestor de Productos</h1>
    </section>

    <section class="content">

        <div class="box">

            <div class="box-header">
                <button class="btn btn-primary" data-toggle="modal" data-target="#AgregarProducto">
                    Agregar Producto
                </button>
            </div>

            <div class="box-body">
                <table class="table table-bordered table-hover table-striped dt-responsive ">
                    <thead class="" >
                        <tr>
                            <th>Nombre</th>
                            <th>Codigo</th>
                            <th>Imagen</th>
                            <th>Descripción</th>
                            <th>Precio Compra</th>
                            <th>Precio Venta</th>
                            <th>Stock</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($productos as $producto)
                            <tr>
                                <td>{{ $producto->nombre }}</td>
                                <td>{{ $producto->codigo }}</td>

                                @if($producto->imagen == "")
                                <td><img src="{{ url('storage/Productos/producto.png') }}" width="50px"></td>
                                @else
                                <td><img src="{{ url('storage/'.$producto->imagen) }}" width="50px"></td>

                                @endif

                                <td>{!! $producto->descripcion !!}</td>
                                <td>{{ $ajustes->moneda }} {{ number_format($producto->precio_compra, 2, '.', ',') }}</td>
                                <td>{{ $ajustes->moneda }} {{ number_format($producto->precio_venta, 2, '.', ',') }}</td>

                                @if($producto->stock >= 11 && $producto->stock < 20)
                                    <td><button class="btn btn-warning">{{ $producto->stock }}</button></td>
                                @elseif($producto->stock <= 10)
                                    <td><button class="btn btn-danger">{{ $producto->stock }}</button></td>
                                @else
                                    <td><button class="btn btn-success">{{ $producto->stock }}</button></td>
                                @endif


                                <td>
                                    <button class="btn btn-success btnEditarProducto" data-toggle="modal" data-target="#EditarProducto" url="{{ url('') }}" Pid="{{ $producto->id }}">
                                        <i class="fa fa-pencil"></i>
                                    </button>

                                    <button type="button" class="btn btn-danger btnEliminarProducto" Pid="{{ $producto->id }}" producto="{{ $producto->nombre }}">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>


                            </tr>

                        @endforeach
                    </tbody>

                </table>

            </div>

        </div>
    </section>
</div>




<div id="AgregarProducto" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" enctype="multipart/form-data" >
                @csrf
                <div class="modal-body">
                    <div class="box-body">
                        <div class="form-group">
                            <h2>Nombre</h2>
                            <input type="text" class="form-control input-lg" name="nombre" required>
                        </div>


                        <div class="form-group">

                            <h2>Categoría:</h2>
                            <select class="form-control input-lg select2" name="id_categoria" required style="width: 100%;">
                                <option value="">Seleccionar...</option>

                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                                @endforeach

                            </select>
                        </div>

                                <div class="form-group">

                                    <div class="col-md-6">
                                        <h2>Código:</h2>
                                        <input type="text" class="form-control input-lg" name="codigo" required>
                                     </div>

                                     <div class="col-md-6">
                                        <h2>Stock:</h2>
                                        <input type="number" class="form-control input-lg" name="stock" required>
                                    </div>
                                </div>

                                <div  class="form">
                                    <h2>Imagen</h2>
                                    <input type="file"   class="form-control input-lg "  name="imagen"  >

                                </div>

                                <div class="form-group">
                                    <div class="col-md-6">
                                        <h2>Precio Compra:</h2>
                                    <input type="text" class="form-control input-lg" name="precio_compra" required>
                                </div>

                                <div class="form-group" >
                                    <div class="col-md-6">
                                        <h2>Precio Venta:</h2>
                                        <input type="text" class="form-control input-lg" name="precio_venta" required>
                                     </div>

                                </div>
                             </div>
                         </div>

                         <div class="form-group">
                             <h2>Descripción:</h2>
                            <textarea name="descripcion" id="editor"></textarea>
                     </div>
             </div>
              <div class="modal-footer">
                <button class="btn btn-primary" type="submit">Agregar</button>
                <button class="btn btn-danger" type="button" data-dismiss="modal">Cerrar</button>
            </div>
            </form>
        </div>
    </div>
</div>









<div id="EditarProducto" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" enctype="multipart/form-data" action="">
                @csrf
                <div class="modal-body">
                    <div class="box-body">
                        <div class="form-group">
                            <h2>Nombre</h2>
                            <input type="text" class="form-control input-lg" name="nombre"  id="nombreE" required>
                        </div>


                        <div class="form-group">
                            <h2>Categoría:</h2>
                            <select class="form-control input-lg " name="id_categoria" id="id_categoriaE" required style="width: 100%;">
                                <option value="">Seleccionar...</option>

                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                                @endforeach

                            </select>
                        </div>

                                <div class="form-group">

                                    <div class="col-md-6">
                                        <h2>Código:</h2>
                                        <input type="text" class="form-control input-lg" name="codigo" id="codigoE" required>
                                     </div>

                                     <div class="col-md-6">
                                        <h2>Stock:</h2>
                                        <input type="number" class="form-control input-lg" name="stock"  id="stockE" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <h2>Imagen:</h2>
                                    <input type="file" class="form-control input-lg" name="imagen">
                                    <img src="" id="imagenE">
                                </div>

                                <div class="form-group">
                                    <div class="col-md-6">
                                        <h2>Precio Compra:</h2>
                                    <input type="text" class="form-control input-lg" name="precio_compra"  id="precio_compraE" required>
                                </div>

                                <div class="form-group" >
                                    <div class="col-md-6">
                                        <h2>Precio Venta:</h2>
                                        <input type="text" class="form-control input-lg" name="precio_venta" id="precio_ventaE" required>
                                     </div>

                                </div>
                             </div>
                         </div>

                         <div class="form-group">
                             <h2>Descripción:</h2>
                            <textarea name="descripcion" id="editor2"></textarea>
                     </div>
             </div>

             <div class="modal-footer">
                <button class="btn btn-success" type="submit">Editar Ptoducto </button>
                <button class="btn btn-danger" type="button" data-dismiss="modal">Cancelar</button>
            </div>

            </form>
        </div>
    </div>
</div>
</div>

@endsection
