@extends('welcome')

@section('contenido')

    <div class="content-wrapper">
        <section class="content-header">
            <h1> <i  class="fa fa-cubes"></i> Productos del Cliente  <b>{{ $cliente->nombre }}</b></h1>
        </section>

        <section class="content">

            <div class="box">

                <div class="box-body">
                    <table class="table table-bordered table-hover table-striped dt-responsive">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Foto</th>
                                <th>Precio MXN </th>
                                <th>Detalles</th>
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
                            @endforeach
                         </tbody>
                    </table>




                </div>
            </div>
        </section>
    </div>





@endsection
