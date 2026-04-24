<?php
/**
 * GymPro — Definición de rutas web.
 * @var \App\Core\Router $router
 */

// Instalador
$router->any('/installer',       'InstallerController@index');
$router->post('/installer/save', 'InstallerController@save');

// Autenticación
$router->any('/login',  'AuthController@login');
$router->get('/logout', 'AuthController@logout');

// Dashboard
$router->get('/',          'DashboardController@index');
$router->get('/dashboard', 'DashboardController@index');

// Empresas (SuperAdmin)
$router->get('/empresas',            'EmpresaController@index');
$router->any('/empresas/crear',      'EmpresaController@crear');
$router->any('/empresas/editar/{id}','EmpresaController@editar');
$router->post('/empresas/eliminar/{id}', 'EmpresaController@eliminar');

// Sedes
$router->get('/sedes',            'SedeController@index');
$router->any('/sedes/crear',      'SedeController@crear');
$router->any('/sedes/editar/{id}','SedeController@editar');
$router->post('/sedes/eliminar/{id}', 'SedeController@eliminar');

// Usuarios
$router->get('/usuarios',            'UsuarioController@index');
$router->any('/usuarios/crear',      'UsuarioController@crear');
$router->any('/usuarios/editar/{id}','UsuarioController@editar');
$router->post('/usuarios/eliminar/{id}', 'UsuarioController@eliminar');

// Clientes
$router->get('/clientes',                'ClienteController@index');
$router->any('/clientes/crear',          'ClienteController@crear');
$router->any('/clientes/editar/{id}',    'ClienteController@editar');
$router->get('/clientes/perfil/{id}',    'ClienteController@perfil');
$router->post('/clientes/eliminar/{id}', 'ClienteController@eliminar');

// Membresías
$router->get('/membresias',            'MembresiaController@index');
$router->any('/membresias/crear',      'MembresiaController@crear');
$router->any('/membresias/editar/{id}','MembresiaController@editar');
$router->post('/membresias/eliminar/{id}', 'MembresiaController@eliminar');

// Combos y Ofertas
$router->get('/combos',            'ComboController@index');
$router->any('/combos/crear',      'ComboController@crear');
$router->any('/combos/editar/{id}','ComboController@editar');
$router->post('/combos/eliminar/{id}', 'ComboController@eliminar');

// Inventario
$router->get('/inventario',            'InventarioController@index');
$router->any('/inventario/crear',      'InventarioController@crear');
$router->any('/inventario/editar/{id}','InventarioController@editar');
$router->post('/inventario/eliminar/{id}', 'InventarioController@eliminar');
$router->any('/inventario/movimiento/{id}', 'InventarioController@movimiento');

// POS (Punto de Venta)
$router->get('/pos',            'PosController@index');
$router->post('/pos/procesar',  'PosController@procesar');
$router->get('/pos/ticket/{id}','PosController@ticket');

// Facturación CAI
$router->get('/facturacion',            'FacturacionController@index');
$router->any('/facturacion/crear',      'FacturacionController@crear');
$router->any('/facturacion/editar/{id}','FacturacionController@editar');

// Asistencias (Check-in)
$router->get('/asistencias',          'AsistenciaController@index');
$router->post('/asistencias/checkin', 'AsistenciaController@checkin');

// Reportes
$router->get('/reportes',            'ReporteController@index');
$router->get('/reportes/ventas',     'ReporteController@ventas');
$router->get('/reportes/membresias', 'ReporteController@membresias');
$router->get('/reportes/asistencias','ReporteController@asistencias');
$router->get('/reportes/inventario', 'ReporteController@inventario');

// Pagos de Sedes (SuperAdmin)
$router->get('/pagos-sedes',               'PagoSedeController@index');
$router->post('/pagos-sedes/aprobar/{id}', 'PagoSedeController@aprobar');
$router->post('/pagos-sedes/rechazar/{id}','PagoSedeController@rechazar');

// Cajas
$router->get('/cajas',           'CajaController@index');
$router->post('/cajas/abrir',    'CajaController@abrir');
$router->post('/cajas/cerrar/{id}', 'CajaController@cerrar');

// API JSON endpoints (búsquedas AJAX)
$router->get('/api/clientes/buscar',    'ApiController@buscarClientes');
$router->get('/api/inventario/buscar',  'ApiController@buscarInventario');
$router->get('/api/combos/verificar',   'ApiController@verificarCombo');
