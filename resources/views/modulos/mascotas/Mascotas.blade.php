@extends('welcome')

@section('contenido')

    <div class="content-wrapper">

        <section class="content-header">
            <h1> <i  class="fa fa-cubes"></i> Gestor de productos</h1>
        </section>

        <section class="content">
            <div class="box">
                <div class="box-header" >
                    <button class="btn btn-primary btn-lg" data-toggle="modal" data-target="#AgregarMascota">Agregar Producto</button>

                </div>
                <div class="box-body">
                    <table class="table table-bordered table-hover table-striped dt-responsive">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Foto</th>
                                <th>Precio</th>
                                <th>Detalles</th>
                                <th>Dueño</th>
                                <th></th>
                            </tr>
                        </thead>
                         <tbody>

                            @foreach ($mascotas as $mascota )
                                <td>{{ $mascota->nombre }}</td>
                                @if($mascota->foto == "")
                                    <td><img src="{{ url('storage/defecto.png') }}" width="50px"></td>
                                @else
                                    <td><img src="{{ url('storage/' . $mascota->foto) }}" width="50px"></td>
                                @endif
                                <td>{{ $mascota->precio }}</td>
                                <td>{{ $mascota->detalles }}</td>
                                <td>{{ $mascota->DUEÑO->nombre }} - {{ $mascota->DUEÑO->documento }} </td>
                                <td>
                                    <a href="{{ url('Editar-mascota/'.$mascota->id) }}">
                                        <button class="btn btn-success"><i class="fa fa-pencil"></i></button>
                                    </a>

                                    <button class="btn btn-danger"><i class="fa fa-trash"></i></button>
                                    <button class="btn btn-primary"><i class="fa fa-plus-square"></i> Carnet de Vacunas</button>

                                </td>

                            @endforeach
                         </tbody>
                    </table>




                </div>
            </div>
        </section>
    </div>



    <div id="AgregarMascota" class="modal fade" >
        <div class="modal-dialog">
            <div  class="modal-content">
                <form method="post" enctype="multipart/form-data" >
                    @csrf
                    <div class="modal-body">
                        <div class="box-body">

                            <div class="form-group">
                                <h2>Dueño:</h2>
                                <select class="form-control input-lg select2" name="id_cliente" required style="width: 100%;">
                                    <option value="">Seleccionar...</option>

                                    @foreach($clientes as $cliente)
                                        <option value="{{ $cliente->id }}">{{ $cliente->nombre }} - {{ $cliente->documento }}</option>
                                    @endforeach

                                </select>
                            </div>


                            </div>

                            <div class="form-grup" >
                                <h2>Nombre</h2></h2>
                                <input type="text" class="form-control input-lg" name="nombre" required>

                            </div>
                            <div class="form-grup" >
                                <h2>Imagen </h2>
                                <input type="file" class="form-control input-lg" name="foto" required>

                            </div>


                            <div class="form-group">
                                <h2>Precio:</h2>
                                <input type="text" class="form-control input-lg" name="precio" required>


                            </div>
                            <div class="form-group">
                                <h2>Detalles:</h2>

                                <textarea required name="detalles" id="editor">


                                </textarea>


                            </div>


                        </div>
                    </div>


                    <div class="modal-footer" >
                        <button class="btn btn-primary" type="submit">Agregar</button>
                        <button class="btn btn-danger" type="button" data-dimiss="modal">Cerrar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    @php
    $exp = explode('/', $_SERVER["REQUEST_URI"]);
    @endphp

    @if($exp[3])

        <div id="EditarMascota" class="modal fade" >
            <div class="modal-dialog">
                <div  class="modal-content">
                    <form method="post" enctype="multipart/form-data" >
                        @csrf
                        <div class="modal-body">
                            <div class="box-body">

                                <div class="form-group">
                                    <h2>Dueño:</h2>
                                    <select class="form-control input-lg select2" name="id_cliente" required style="width: 100%;">
                                        <option value="">Seleccionar...</option>

                                        @foreach($clientes as $cliente)
                                            <option value="{{ $cliente->id }}">{{ $cliente->nombre }} - {{ $cliente->documento }}</option>
                                        @endforeach

                                    </select>
                                </div>


                                </div>

                                <div class="form-grup" >
                                    <h2>Nombre</h2></h2>
                                    <input type="text" class="form-control input-lg" name="nombre"value="{{ $mascota->nombre }}" required>

                                </div>
                                <div class="form-grup" >
                                    <h2>Imagen </h2>
                                    <input type="file" class="form-control input-lg" name="foto" required>
                                    <img src="{{ url('storage/'.$mascota->foto) }}" width="250px" alt="">

                                </div>


                                <div class="form-group">
                                    <h2>Precio:</h2>
                                    <input type="text" class="form-control input-lg" Value="{{ $mascota->precio }}" name="precio" required>


                                </div>
                                <div class="form-group">
                                    <h2>Detalles:</h2>

                                    <textarea required name="detalles" id="editor">


                                    </textarea>


                                </div>


                            </div>
                        </div>


                        <div class="modal-footer" >
                            <button class="btn btn-primary" type="submit">Agregar</button>
                            <button class="btn btn-danger" type="button" data-dimiss="modal">Cerrar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


    @endif


@endsection
