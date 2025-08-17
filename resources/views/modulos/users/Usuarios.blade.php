@extends('welcome')
@section('contenido')

<div class="content-wrapper">

    <section class="content-header">
        <h1> <i class="fa fa-users"></i> Gestor de USUARIO</h1>
    </section>

    <section class="content">
        <div class="box" >
            <div clas="box-header">
                <button class="btn btn-primary btn-lg" data-toggle="modal" data-target="#CrearUsuario" > Crear Usuario </button>
            </div>
            <div class="box-body" >
                <table class="table table-bordered table-hover table-striped dt-responsive " >
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Usuario</th>
                            <th>Email</th>
                            <th>Foto</th>
                            <th>Rol</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ( $users as $user )
                            <tr>
                                <td>{{ $user-> id }}</td>
                                <td>{{ $user-> name }}</td>
                                <td> {{ $user-> email }}</td>
                                <td>
                                    @if($user->foto!=="" )
                                    <img  src="{{ url('storage/'.$user->foto) }}" width="50px">
                                    @else
                                    <img  src="{{ url('storage/defecto.png') }}" width="50px">
                                    @endif
                                </td>
                                <td>{{ $user->rol }}</td>
                                <td>
                                    <a href="{{ url('Editar-Usuario/'.$user->id) }}">
                                         <button class="btn btn-success"> <i class="fa fa-pencil" ></i> </button>
                                    </a>

                                    <button class="btn btn-danger EliminarUsuario" usuario="{{ $user->name }}" Uid="{{ $user->id }}">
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




<div id="CrearUsuario" class="modal fade" >
    <div class="modal-dialog">
        <div  class="modal-content">
            <form method="post">
                @csrf
                <div class="modal-body">
                    <div class="box-body">
                        <div class="form-group">
                            <h2>Nombre y Apellido:</h2>
                            <input type="text" class="form-control input-lg" name="name" value="{{ old('name') }}" required>
                        </div>

                        <div class="form-group">
                            <h2>Rol:</h2>

                            <select class="form-control input-lg" name="rol" required>
                                <option value="Administrador">Administrador</option>
                                <option value="Vendedor">Vendedor</option>
                            </select>

                        </div>

                        <div class="form-grup" >
                            <h2>Email</h2>
                            <input type="text" class="form-control input-lg" name="email" value="{{ old('email') }}" required>

                            @error('email')
                            <div class="alert alert-danger" > El Email  ya Existe. </div>
                            @enderror
                        </div>

                        <div class="form-grup" >
                            <h2>Password</h2>
                            <input type="text" class="form-control input-lg" name="password" value="{{ old('password') }}" required>
                            @error('password')
                            <div class="alert alert-danger" > La contraseña debe tener almenos 8 carateres. </div>
                            @enderror
                        </div>
                    </div>
                </div>


                <div class="modal-footer" >
                    <button class="btn btn-primary" type="submit">Crear</button>
                    <button class="btn btn-danger" type="button" data-dimiss="modal">Cerrar</button>
                </div>
            </form>
        </div>
    </div>
</div>






@php
    $exp = explode('/', $_SERVER["REQUEST_URI"]);
@endphp

@if($exp[3]=='Editar-Usuario')
    <div id="EditarUsuario" class="modal fade" >
        <div class="modal-dialog">
            <div  class="modal-content">
                <form method="post" action="{{ url('Actualizar-Usuario/'.$usuario->id) }}">
                    @csrf
                    @method('put')
                    <div class="modal-body">
                        <div class="box-body">
                            <div class="form-group">
                                <h2>Nombre y Apellido:</h2>
                            <input type="text" class="form-control input-lg" name="name" value="{{ $usuario->name }}" required>

                            </div>
                            <div class="form-group">
                                <h2>Rol:</h2>
                                <select class="form-control input-lg" name="rol" required>
                                    <option value="{{ $usuario->rol }}">{{ $usuario->rol }} </option>
                                    @php
                                        $roles=['Administrador', 'Vendedor'];
                                    @endphp
                                    @foreach ( $roles as  $rol )
                                        @if ($rol !=$usuario->rol)
                                        <option value="{{ $rol }}">{{ $rol }}</option>

                                        @endif

                                    @endforeach

                                </select>
                                <div class="form-group">
                                    <h2>Email:</h2>
                                    <input type="email" class="form-control input-lg" name="email" value="{{ $usuario->email }}" required>

                                    @error('email')
                                        <div class="alert alert-danger">El Email ya Existe.</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <h2>Contraseña:</h2>
                                    <input type="text" class="form-control input-lg" name="password" value="{{ old('password') }}">

                                    @error('password')
                                        <div class="alert alert-danger">La Contraseña debe tener al menos 8 caracteres.</div>
                                    @enderror
                                </div>

                        </div>
                    </div>

                    <div class="modal-footer" >
                        <button class="btn btn-success" type="submit">Guardar</button>
                        <button class="btn btn-danger" type="button" data-dimiss="modal">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
</div>
@endif



@endsection
