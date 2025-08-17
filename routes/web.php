<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\ClientesController;
use App\Http\Controllers\MascotasController;
use App\Http\Controllers\CategoriasController;
use App\Http\Controllers\ProductosController;
use App\Http\Controllers\CajasController;
use App\Http\Controllers\ComprasController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\VentasController;




Route::get('/',function(){
    return view('modulos.users.Ingresar');
}  );


//Route::get('CrearUsuario', [UsersController::class, 'create']);
Auth::routes();
Route::get('Inicio', [UsersController::class,'Ajustes'] );
Route::post('Inicio', [UsersController::class,'ActualizarAjustes'] );
Route::get('/Mis-Datos',function(){
    return view('modulos.users.Mis-Datos');
});
Route::put('Mis-Datos', [UsersController::class, 'ActualizarMisDatos']);

//Usuarios

Route::get('Usuarios', [UsersController::class, 'index']);
Route::post('Usuarios', [UsersController::class, 'store']);
Route::get('Editar-Usuario/{id_usuario}', [UsersController::class, 'edit']);
Route::put('Actualizar-Usuario/{id_usuario}', [UsersController::class, 'update']);
Route::get('Eliminar-Usuario/{id_usuario}', [UsersController::class, 'destroy']);

//Rutas Clientes:

Route::get('Clientes', [ClientesController::class, 'index']);
Route::get('Crear-Cliente',[ClientesController::class,'create']);
Route::post('Crear-Cliente',[ClientesController::class,'store']);
Route::get('Editar-Cliente/{id_cliente}',[ClientesController::class,'edit']);
Route::put('Actualizar-Cliente/{id_cliente}',[ClientesController::class,'update']);

//Clientes
Route::get('Mascotas', [MascotasController::class, 'index']);
Route::post('Mascotas', [MascotasController::class, 'store']);
Route::get('Ver-Mascotas/{id_cliente}', [MascotasController::class, 'VerMascotasCliente']);
Route::get('Editar-Mascotas/{id_mascota}', [MascotasController::class, 'edit']);


//Categorias
Route::get('Categorias', [CategoriasController::class, 'index']);
Route::post('Categorias', [CategoriasController::class, 'store']);
Route::put('Editar-Categoria/{id_categoria}', [CategoriasController::class, 'update']);
Route::get('Eliminar-Categoria/{id_categoria}', [CategoriasController::class, 'destroy']);



//Produtcos
Route::get('Productos', [ProductosController::class, 'index']);
Route::post('Productos', [ProductosController::class, 'store']);
Route::get('Editar-Producto/{id_producto}', [ProductosController::class, 'edit']);
Route::put('Actualizar-Producto', [ProductosController::class, 'update']);
Route::get('Eliminar-Producto/{id_producto}', [ProductosController::class, 'destroy']);


//Cajas
Route::get('Cajas', [CajasController::class, 'VerCaja']);
Route::post('AbrirCaja/{donde}', [CajasController::class, 'AbrirCaja']);
Route::post('Cajas', [CajasController::class, 'AbrirCerrarCaja']);

//Compras
Route::get('Compras', [ComprasController::class, 'index']);
Route::post('Compras', [ComprasController::class, 'CrearCompra']);
Route::get('Compra/{id_compra}', [ComprasController::class, 'VerCompra']);
Route::post('Compra/{id_compra}', [ComprasController::class, 'AgregarProductoCompra']);
Route::get('Quitar-Producto/{id_compra}/{id_productoCompra}', [ComprasController::class, 'QuitarProductoCompra']);
Route::put('Cambiar-Estado-Pedido/{id_compra}', [ComprasController::class, 'CambiarEstado']);
Route::get('Cancelar-Compra/{id_compra}', [ComprasController::class, 'CancelarCompra']);

///inventario///

Route::get('Inventario', [InventarioController::class, 'VerInventario']);
Route::get('Editar-Stock/{id_producto}', [InventarioController::class, 'EditarStock']);
Route::put('Actualizar-Stock', [InventarioController::class, 'ActualizarStock']);
Route::get('Control-Stock', [InventarioController::class, 'ControlStock']);
Route::get('Controlar/{id_compra}', [InventarioController::class, 'ControlarProductosStock']);
Route::get('Check-Stock/{id_prod_compra}/{id_producto}/{cantidad}/{id_compra}',[InventarioController::class, 'CheckProductoStock']);

///Ventas
Route::get('Ventas', [VentasController::class, 'index']);
Route::post('Ventas', [VentasController::class, 'CrearVenta']);
Route::get('Eliminar-Venta/{id_venta}', [VentasController::class, 'EliminarVenta']);
Route::get('Venta/{id_venta}', [VentasController::class, 'VerVenta']);
Route::post('Agregar-Producto-Venta', [VentasController::class, 'AgregarProductoVenta']);
Route::get('Quitar-Producto/{id_venta}/{id_producto_venta}/{id_producto}/{cantidad}', [VentasController::class, 'QuitarProductoVenta']);

//pagos tienda
Route::post('AgregarPagosTienda', [VentasController::class, 'AgregarPagosTienda']);
//Route::get('Quitar-Pago-Tienda/{id_venta}/{id_pago}/{total}', [VentasController::class, 'QuitarPagoTienda']);
Route::get('Quitar-Pago-Tienda/{id_venta}/{id_pago}/{total}', [VentasController::class, 'QuitarPagoTienda']);


Route::post('Finalizar-Venta', [VentasController::class, 'FinalizarVenta']);

//factura PDF
Route::get('Factura/{id_venta}', [VentasController::class, 'FacturaPDF']);
Route::get('Ventas-PDF', [VentasController::class, 'VentasPDF']);

Route::get('Ventas-Filtradas/{fechaInicial}/{fechaFinal}', [VentasController::class, 'FiltrarVentas']);
Route::post('Ventas-Filtradas/{fechaInicial}/{fechaFinal}', [VentasController::class, 'FiltrarVentas']);

//informes
Route::get('Informes', [CajasController::class, 'Informes']);


