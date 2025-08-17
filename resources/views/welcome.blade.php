<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Sistema Integral</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="{{ url('bower_components/bootstrap/dist/css/bootstrap.min.css') }}">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ url('bower_components/font-awesome/css/font-awesome.min.css') }}">
  <!-- Ionicons -->
  <link rel="stylesheet" href="{{ url('bower_components/Ionicons/css/ionicons.min.css') }}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{url ('dist/css/AdminLTE.min.css') }}">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="{{url ('dist/css/skins/_all-skins.min.css') }}">
  <!-- Morris chart -->
  <link rel="stylesheet" href="{{url ('bower_components/morris.js/morris.css') }}">
  <!-- jvectormap -->
  <link rel="stylesheet" href="{{ url('bower_components/jvectormap/jquery-jvectormap.css') }}">
  <!-- Date Picker -->
  <link rel="stylesheet" href="{{ url('bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') }}">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="{{url ('bower_components/bootstrap-daterangepicker/daterangepicker.css') }}">

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->
        <!-- DataTables -->
    <link rel="stylesheet" href="{{ url('bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ url('bower_components/datatables.net-bs/css/responsive.bootstrap.min.css') }}">



    <!-- Select 2 -->
    <link rel="stylesheet" href="{{ url('bower_components/select2/dist/css/select2.min.css') }}">



    <!-- Google Font -->



  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>
<body class="hold-transition skin-green sidebar-mini login-page">
    @if (Auth::user())
        <div class="wrapper">
            @include('modulos.cabecera')
            @include('modulos.menu')
            @yield('contenido')
        </div>
    @else
            @yield('ingresar')
    @endif

<!-- ./wrapper -->

<!-- jQuery 3 -->
<script src="{{ url('bower_components/jquery/dist/jquery.min.js') }}"></script>
<!-- jQuery UI 1.11.4 -->
<script src="{{ url('bower_components/jquery-ui/jquery-ui.min.js') }}"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button);
</script>
<!-- Bootstrap 3.3.7 -->
<script src="{{ url('bower_components/bootstrap/dist/js/bootstrap.min.js') }}"></script>
<!-- Morris.js charts -->
<script src="{{ url('bower_components/raphael/raphael.min.js') }}"></script>
<script src="{{ url('bower_components/morris.js/morris.min.js') }}"></script>
<!-- Sparkline -->
<script src="{{ url('bower_components/jquery-sparkline/dist/jquery.sparkline.min.js') }}"></script>
<!-- jQuery Knob Chart -->
<script src="{{ url('bower_components/jquery-knob/dist/jquery.knob.min.js') }}"></script>
<!-- daterangepicker -->
<script src="{{ url('bower_components/moment/min/moment.min.js') }}"></script>
<script src="{{ url('bower_components/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
<!-- datepicker -->
<script src="{{ url('bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>
<!-- Slimscroll -->
<script src="{{ url('bower_components/jquery-slimscroll/jquery.slimscroll.min.js') }}"></script>
<!-- FastClick -->
<script src="{{ url('bower_components/fastclick/lib/fastclick.js') }}"></script>

<!-- AdminLTE App -->
<script src="{{ url('dist/js/adminlte.min.js') }}"></script>

<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="{{ url('dist/js/pages/dashboard.js') }}"></script>


<!-- AdminLTE for demo purposes -->
<script src="{{ url('dist/js/demo.js') }}"></script>
<script src="text/javascript"> $(".sidebar-menu").tree(); </script>
<script type="text/javascript" src="{{ url('bower_components/input-mask/jquery.inputmask.js')}}"></script>



<!-- DataTables -->
<!-- DataTables -->
<script type="text/javascript" src="{{ url('bower_components/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script type="text/javascript" src="{{ url('bower_components/datatables.net-bs/js/dataTables.responsive.min.js') }}"></script>
<script type="text/javascript" src="{{ url('bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') }}"></script>



<!-- Select 2 -->
<script type="text/javascript" src="{{ url('bower_components/select2/dist/js/select2.min.js') }}"></script>

<!-- CKeditor -->
<script type="text/javascript" src="{{ url('bower_components/ckeditor/ckeditor.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript" src="{{ url('bower_components/Chart.js/Chart.js') }}"></script>
<script type="text/javascript">

    $(".sidebar-menu").tree();
    $("[data-mask]").inputmask();

    $(".table").DataTable({

        <?php
            $exp = explode("/", $_SERVER['REQUEST_URI']);

            if($exp[3] == 'Citas-Hoy') {
                echo 'order: [[0, "desc"]],';
            } else if($exp[3] == 'Cajas') {
                echo 'order: [[0, "desc"]],';
            } else if($exp[3] == 'Compras') {
                echo 'order: [[0, "desc"]],';
            }

        ?>


        "language": {

            "sSearch": "Buscar:",
            "sEmptyTable": "No hay datos en la Tabla",
            "sZeroRecords": "No se encontraron resultados",
            "sInfo": "Mostrando registros del _START_ al _END_ de un total _TOTAL_",
            "SInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0",
            "sInfoFiltered": "(filtrando de un total de _MAX_ registros)",
            "oPaginate": {

                "sFirst": "Primero",
                "sLast": "Último",
                "sNext": "Siguiente",
                "sPrevious": "Anterior"

            },

            "sLoadingRecords": "Cargando...",
            "sLengthMenu": "Mostrar _MENU_ registros"
        }

    });

    $(".select2").select2();


    CKEDITOR.replace('editor');


</script>

<script type="text/javascript">

  @if(session('UsuarioCreado') == 'OK')
    Swal.fire(
        'El Usuario ha Sido Creado',
        '',
        'success'
    )
    @elseif(session('UsuarioActualizado') == 'OK')
    Swal.fire(
        'El Usuario ha Sido Actualizado',
        '',
        'success'
    )
    @elseif(session('ClienteAgregado') == 'OK')
    Swal.fire(
        'El Cliente ha Sido Agregado',
        '',
        'success'
    )
    @elseif(session('ClienteActualizado') == 'OK')
    Swal.fire(
        'El Cliente ha Sido Actualizado',
        '',
        'success'
    )
    @elseif(session('CategoriaAgregada') == 'OK')
    Swal.fire(
        'La Categoría ha Sido Agregada',
        '',
        'success'
    )
    @elseif(session('CategoriaEditada') == 'OK')
    Swal.fire(
        'La Categoría ha Sido Actualizada',
        '',
        'success'

    )
    @elseif(session('ProductoAgregado') == 'OK')
    Swal.fire(
        'El producto ha Sido Agregadoa',
        '',
        'success'
    )
    @elseif(session('ProductoActualizado') == 'OK')
    Swal.fire(
        'El producto ha SidoActualizado',
        '',
        'success'
    )
    @elseif(session('ProductoAgregado') == 'OK')
    Swal.fire(
        'El producto ha Sido Agregadoa',
        '',
        'success'
    )
    @elseif(session('CompraCreada') == 'OK')
    Swal.fire(
        'La Compra Ha Sido Creada',
        '',
        'success'
    )
    @elseif(session('StockEditado') == 'OK')
    Swal.fire(
        'El Stock ha Sido Editado',
        '',
        'success'
    )@elseif(session('StockCheck') == 'OK')
    Swal.fire(
        'El Stock ha Sido Agregado Al Producto',
        '',
        'success'
    )
    @endif
</script>

@php
    $exp = explode('/', $_SERVER["REQUEST_URI"]);
@endphp



@if ($exp[3]=='Informes')

    <script type="text/javascript">

        var mesAtual = $("#mesActual").val();

        var mesUnoIng = $("#mesUno").val();
        var mesDosIng = $("#mesDos").val();
        var mesTresIng = $("#mesTres").val();
        var mesCuatroIng = $("#mesCuatro").val();
        var mesCincoIng = $("#mesCinco").val();
        var mesSeisIng = $("#mesSeis").val();
        var mesSieteIng = $("#mesSiete").val();

        var mesUnoEgr = $("#mesUnoEg").val();
        var mesDosEgr = $("#mesDosEg").val();
        var mesTresEgr = $("#mesTresEg").val();
        var mesCuatroEgr = $("#mesCuatroEg").val();
        var mesCincoEgr = $("#mesCincoEg").val();
        var mesSeisEgr = $("#mesSeisEg").val();
        var mesSieteEgr = $("#mesSieteEg").val();

        var mes=mesAtual -1;
        var meses = "Enero,Febrero,Marzo,Abril,May,Junio,Julio,Agosto,Septiembre,Octubre,Noviembre,Diciembre";
        var listaMeses = meses.split(',');

        var cantidadMesesAtras = 6;

        var mesesAtras = [];

        for (var i = cantidadMesesAtras; i >= 0; i--) {
            var indice = (mes - i + listaMeses.length) % listaMeses.length;
            mesesAtras.push(listaMeses[indice]);
        }

        var areaChartData = {
        labels  :mesesAtras,
        datasets: [
            {
                label: 'Ingresos',
                fillColor: 'rgba(210,214,222,1)',
                strokeColor: 'rgba(210,214,222,1)',
                pointColor: 'rgba(210,214,222,1)',
                pointStrokeColor: '#c1c7d1',
                pointHighlightFill: '#fff',
                pointHighlightStroke: 'rgba(220,220,220,1)',
                data: [mesSieteIng, mesSeisIng, mesCincoIng, mesCuatroIng, mesTresIng, mesDosIng, mesUnoIng]


            },
            {
                label: 'Egresos',
                fillColor: 'rgba(60,141,188,0.9)',
                strokeColor: 'rgba(60,141,188,0.8)',
                pointColor: '#3b8bba',
                pointStrokeColor: 'rgba(60,141,188,1)',
                pointHighlightFill: '#fff',
                pointHighlightStroke: 'rgba(60,141,188,1)',
                data: [mesSieteEgr, mesSeisEg, mesCincoEgr, mesCuatroEgr, mesTresEgr, mesDosEgr, mesUnoEgr]

            }
        ]
        }

        var areaChartOptions = {
        //Boolean - If we should show the scale at all
        showScale               : true,
        //Boolean - Whether grid lines are shown across the chart
        scaleShowGridLines      : false,
        //String - Colour of the grid lines
        scaleGridLineColor      : 'rgba(0,0,0,.05)',
        //Number - Width of the grid lines
        scaleGridLineWidth      : 1,
        //Boolean - Whether to show horizontal lines (except X axis)
        scaleShowHorizontalLines: true,
        //Boolean - Whether to show vertical lines (except Y axis)
        scaleShowVerticalLines  : true,
        //Boolean - Whether the line is curved between points
        bezierCurve             : true,
        //Number - Tension of the bezier curve between points
        bezierCurveTension      : 0.3,
        //Boolean - Whether to show a dot for each point
        pointDot                : false,
        //Number - Radius of each point dot in pixels
        pointDotRadius          : 4,
        //Number - Pixel width of point dot stroke
        pointDotStrokeWidth     : 1,
        //Number - amount extra to add to the radius to cater for hit detection outside the drawn point
        pointHitDetectionRadius : 20,
        //Boolean - Whether to show a stroke for datasets
        datasetStroke           : true,
        //Number - Pixel width of dataset stroke
        datasetStrokeWidth      : 2,
        //Boolean - Whether to fill the dataset with a color
        datasetFill             : true,
        //String - A legend template
        legendTemplate          : '<ul class="<%=name.toLowerCase()%>-legend"><% for (var i=0; i<datasets.length; i++){%><li><span style="background-color:<%=datasets[i].lineColor%>"></span><%if(datasets[i].label){%><%=datasets[i].label%><%}%></li><%}%></ul>',
        //Boolean - whether to maintain the starting aspect ratio or not when responsive, if set to false, will take up entire container
        maintainAspectRatio     : true,
        //Boolean - whether to make the chart responsive to window resizing
        responsive              : true
        }


            //-------------
            //- BAR CHART -
            //-------------
            var barChartCanvas = $('#barChart').get(0).getContext('2d');
            var barChart = new Chart(barChartCanvas);
            var barChartData = areaChartData;

            barChartData.datasets[0].fillColor = '#00a65a';
            barChartData.datasets[0].strokeColor = '#00a65a';
            barChartData.datasets[0].pointColor = '#00a65a';

            barChartData.datasets[1].fillColor = '#e91507';
            barChartData.datasets[1].strokeColor = '#e91507';
            barChartData.datasets[1].pointColor = '#e91507';

            var barChartOptions                  = {
            //Boolean - Whether the scale should start at zero, or an order of magnitude down from the lowest value
            scaleBeginAtZero        : true,
            //Boolean - Whether grid lines are shown across the chart
            scaleShowGridLines      : true,
            //String - Colour of the grid lines
            scaleGridLineColor      : 'rgba(0,0,0,.05)',
            //Number - Width of the grid lines
            scaleGridLineWidth      : 1,
            //Boolean - Whether to show horizontal lines (except X axis)
            scaleShowHorizontalLines: true,
            //Boolean - Whether to show vertical lines (except Y axis)
            scaleShowVerticalLines  : true,
            //Boolean - If there is a stroke on each bar
            barShowStroke           : true,
            //Number - Pixel width of the bar stroke
            barStrokeWidth          : 2,
            //Number - Spacing between each of the X value sets
            barValueSpacing         : 5,
            //Number - Spacing between data sets within X values
            barDatasetSpacing       : 1,
            //String - A legend template
            legendTemplate          : '<ul class="<%=name.toLowerCase()%>-legend"><% for (var i=0; i<datasets.length; i++){%><li><span style="background-color:<%=datasets[i].fillColor%>"></span><%if(datasets[i].label){%><%=datasets[i].label%><%}%></li><%}%></ul>',
            //Boolean - whether to make the chart responsive
            responsive              : true,
            maintainAspectRatio     : true
            }

            barChartOptions.datasetFill = false
            barChart.Bar(barChartData, barChartOptions)



    </script>
@endif





@if($exp[3] == 'Editar-Usuario')
    <script type="text/javascript">
        $('#EditarUsuario').modal('toggle');
    </script>
@elseif($exp[3] == 'Editar-Mascota')
    <script type="text/javascript">
        $('#EditarMascota').modal('toggle');
    </script>
@endif




<script type="text/javascript">
    $(".table").on('click', '.EliminarUsuario', function() {
        var Uid = $(this).attr('Uid');
        var usuario = $(this).attr('usuario');

        Swal.fire({
            title: '¿Seguro que desea Eliminar el Usuario: ' + usuario + '?',
            icon: 'warning',
            showCancelButton: true,
            cancelButtonText: 'Cancelar',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Eliminar',
            confirmButtonColor: '#3085d6'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location = 'Eliminar-Usuario/' + Uid;
            }
        });
    });

    $(".table").on('click', '.btnEditarProducto', function() {
        var Pid = $(this).attr('Pid');
        var url = $(this).attr('url');

        $.ajax({
            url: url + '/Editar-Producto/' + Pid,
            type: 'GET',
            success: function(producto) {
                $("#nombreE").val(producto.nombre);
                $("#id_categoriaE").val(producto.id_categoria);
                $("#codigoE").val(producto.codigo);
                $("#stockE").val(producto.stock);
                $("#precio_compraE").val(producto.precio_compra);
                $("#precio_ventaE").val(producto.precio_venta);

                CKEDITOR.instances.editor2.setData(producto.descripcion);

                if (producto.imagen == "") {
                    $("#imagenE").attr('src', url + '/storage/Productos/producto.png');
                } else {
                    $("#imagenE").attr('src', url + '/storage/' + producto.imagen);
                }
            }
        });
    });

    $(".table").on('click', '.QuitarProductoCompra', function() {
        var Pid = $(this).attr('Pid');
        var Cid = $(this).attr('Cid');
        var ruta = $(this).attr('ruta');

        Swal.fire({
            title: '¿Seguro que desea Quitar el Producto de la Compra?',
            icon: 'warning',
            showCancelButton: true,
            cancelButtonText: 'Cancelar',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Eliminar',
            confirmButtonColor: '#3085d6',
        }).then((result) => {
            if (result.isConfirmed) {
                window.location = ruta + '/Quitar-Producto/' + Cid + '/' + Pid;
            }
        });
    });


    $(".table").on('click', '.btnEliminarProducto', function() {
    var Pid = $(this).attr('Pid');
    var producto = $(this).attr('producto');

    Swal.fire({
        title: '¿Seguro qué desea Eliminar el Producto: ' + producto + '?',
        icon: 'warning',
        showCancelButton: true,
        cancelButtonText: 'Cancelar',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Eliminar',
        confirmButtonColor: '#3085d6'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location = 'Eliminar-Producto/' + Pid;
        }
    });
});




    $(".table").on('click', '.CancelarCompra', function() {
        var Cid = $(this).attr('Cid');

        Swal.fire({
            title: '¿Seguro que desea Cancelar la Compra ID: ' + Cid + ' ?',
            icon: 'warning',
            showCancelButton: true,
            cancelButtonText: 'Cancelar',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Eliminar',
            confirmButtonColor: '#3085d6',
        }).then((result) => {
            if (result.isConfirmed) {
                window.location = 'Cancelar-Compra/' + Cid;
            }
        });
    });

    $('.table').on('click', '.btnEditarStock', function() {
        var url = $(this).attr('url');
        var Pid = $(this).attr('Pid');

        $.ajax({
            url: url + '/Editar-Stock/' + Pid,
            method: 'GET',
            success: function(respuesta) {
                $("#EditarStock").modal('toggle');
                $("#StockEditar").val(respuesta.stock);
                $("#idProducto").val(Pid);
            }
        });
    });

    $('.table').on('click', '.ConfirmarStock', function() {
        var url = $(this).attr('url');
        var Pid = $(this).attr('Pid');
        var PCid = $(this).attr('PCid');
        var Pcantidad = $(this).attr('Pcantidad');
        var Cid = $(this).attr('Cid');

        $.ajax({
            url: url + '/Check-Stock/' + PCid + '/' + Pid + '/' + Pcantidad + '/' + Cid,
            method: 'GET',
            success: function(respuesta) {
                window.location = url + '/Controlar/' + Cid;
            }
        });
    });

    $('.table').on('click', '.btnEliminarVenta', function() {
        var Vid = $(this).attr('Vid');

        Swal.fire({
            title: '¿Seguro que desea Eliminar La Venta?',
            icon: 'warning',
            showCancelButton: true,
            cancelButtonText: 'Cancelar',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Eliminar',
            confirmButtonColor: '#3085d6',
        }).then((result) => {
            if (result.isConfirmed) {
                window.location = 'Eliminar-Venta/' + Vid;
            }
        });
    });

    $(".selectProducto").on('change', '#producto', function() {
        var stock = $(this).find('option:selected').attr('stock');
        $("#stock").val(stock);
        $("#cantidad").val(1);
        $("#alertaStock").hide();
    });

    $(".cantidadProducto").on('keyup', '#cantidad', function() {
        var stock = parseFloat($("#stock").val());
        var cantidad = parseFloat($("#cantidad").val());

        if (cantidad > stock) {
            $("#cantidad").val(stock);
            $("#alertaStock").show();
        } else {
            $("#alertaStock").hide();
        }
    });

    $(".table").on('click', '.QuitarProductoVenta', function() {

        var Pid = $(this).attr('Pid');
        var PVid = $(this).attr('PVid');
        var Vid = $(this).attr('Vid');
        var cantidad = $(this).attr('cantidad');
        var url = $(this).attr('url');

        Swal.fire({
            title: '¿Seguro qué desea Quitar este producto de la Venta?',
            icon: 'warning',
            showCancelButton: true,
            cancelButtonText: 'Cancelar',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Eliminar',
            confirmButtonColor: '#3085d6'
        }).then((result) => {
            if(result.isConfirmed){
                window.location = url + '/Quitar-Producto/' + Vid + '/' + PVid + '/' + Pid + '/' + cantidad;
            }
        });

        });



        $(".table").on('click', '.QuitarPagoTienda', function() {
            var Pid = $(this).attr('Pid'); // ID del pago
            var Vid = $(this).attr('Vid'); // ID de la venta
            var total = $(this).attr('total'); // Total del pago
            var url = $(this).attr('url'); // URL base para la acción

            Swal.fire({
                title: '¿Seguro que desea quitar este pago de la tienda?',
                icon: 'warning',
                showCancelButton: true,
                cancelButtonText: 'Cancelar',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Eliminar',
                confirmButtonColor: '#3085d6',
            }).then((result) => {
                if (result.isConfirmed) {
                    // Construcción correcta de la URL
                    window.location = `${url}/${Vid}/${Pid}/${total}`;
                }
            });
        });



        $(".FiltrarVentas").on('click', '.btnFiltrarVentas', function() {

            var fechaI = $('#fechaI').val();

            if($('#fechaI').val() == ''){
            var fechaI = '0001/01/01';
            }else{
                var fechaI = $('#fechaI').val();
            }

            if($('#fechaF').val() == ''){
                var fechaF = '9999/12/31';
            }else{
                var fechaF = $('#fechaF').val();
            }

            var url = $(this).attr('url');

            var FechaInicial = fechaI.replace(/\//g, "-");
            var FechaFinal = fechaF.replace(/\//g, "-");

            window.location = url + "/Ventas-Filtradas/" + FechaInicial + "/" + FechaFinal;

        });


</script>




</body>
</html>
