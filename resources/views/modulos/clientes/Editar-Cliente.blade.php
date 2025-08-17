@extends('welcome')
@section('contenido')

<div class="content-wrapper">
    <section class="content-header">
        <h1 class="fa fa-user-plus" > <i  ></i> Editar Cliente: <b>{{ $cliente->nombre   }} -{{ $cliente->documento }}  </b> </h1>
    </section>

    <section class="content">
        <div class="box">
            <div class="box-header">
                <a href="{{ url('Crear-Cliente') }}">
                    <button class="btn btn-primary" >Agregar Nuevo cliente</button>
                </a>
            </div>

            <div class="box-body">
                <form action="{{ url('Actualizar-Cliente/'.$cliente->id) }}" method="post">

                    @csrf
                    @method('put')

                    <div class="form-group">
                        <h2>Nombre y Apllidos</h2>
                        <input class="form-control"   type="text" name="nombre"  value="{{ $cliente->nombre }}" required>
                    </div>

                    <div class="form-group">
                        <h2>Documento</h2>
                        <input class="form-control"   type="text" name="documento" value="{{ $cliente->documento }}" required>
                        @error('documento')
                            <div class="alert alert-danger">El Documento ya esta regisrado </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <h2>Email</h2>
                        <input class="form-control"   type="text" name="email" value="{{$cliente->email }}" required>
                        @error('email')
                            <div class="alert alert-danger">El Email ya esta regisrado </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <h2>Telefono</h2>
                        <input class="form-control"   type="text" name="telefono" value="{{ $cliente->telefono }}" required>
                    </div>

                    <div class="form-group">
                        <h2>Direccion</h2>
                        <input class="form-control"   type="text" name="direccion" value="{{ $cliente->direccion }}" required>
                    </div>

                    <button type="submit" class="btn btn-success" >Editar</button>

                </form>
            </div>
        </div>
    </section>
</div>

@endsection
