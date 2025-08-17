@extends('welcome')

@section('ingresar')

<div class="login-box">
    <div class="login-logo">
      <a href="#"><b>Admin</b></a>
    </div>
    <!-- /.login-logo -->
    <div class="login-box-body">
      <p class="login-box-msg">Ingresar al sistema</p>

      <form action="{{ route('login') }}" method="post">
        @csrf
        <div class="form-group has-feedback">
          <input type="email" class="form-control"   name="email" required placeholder="Email">
          <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
            @error('email')
            <br>
            <div class="alert alert-danger " >Error en Email  o password</div>

            @enderror

        </div>

        <div class="form-group has-feedback">
          <input type="password" class="form-control" name="password"  placeholder="Password" required >
          <span class="glyphicon glyphicon-lock form-control-feedback"></span>
        </div>
        <div class="row">


          <div class="col-xs-12">
            <button type="submit" class="btn btn-primary btn-block btn-flat">Ingresar</button>
          </div>
          <!-- /.col -->
        </div>
      </form>



    </div>
    <!-- /.login-box-body -->
  </div>


@endsection
