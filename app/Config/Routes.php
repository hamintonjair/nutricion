<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'LoginController::index');
$routes->get('/login', 'LoginController::index');
$routes->get('/login/authenticate', static fn() => redirect()->to(base_url(!empty(session()->get('logged_in')) ? (session()->get('rol') === 'admin' ? '/admin' : '/dashboard') : '/login')));
$routes->post('/login/authenticate', 'LoginController::authenticate');
$routes->post('/login/recuperar', 'LoginController::recuperarPassword');
$routes->get('/logout', 'LoginController::logout');

// registro
$routes->get('/registro', 'RegistroController::registro');
$routes->get('/registro/guardarRegistro', static fn() => redirect()->to(base_url('/registro')));
$routes->post('/registro/guardarRegistro', 'RegistroController::guardarRegistro');
$routes->post('/authenticate', 'RegistroController::authenticate');

// perfil
$routes->get('/perfil', 'PerfilController::perfil');
$routes->post('/perfil/actualizar', 'PerfilController::actualizarPerfil');

// seguimiento de proceso
$routes->get('/seguimiento', 'SeguimientoController::seguimiento');
$routes->post('seguimiento/guardar', 'SeguimientoController::guardar');
$routes->get('progreso', 'SeguimientoController::progreso');
$routes->post('/eliminar-progreso', 'SeguimientoController::eliminarProgreso');

// planificar comidas + exportar PDF + agregar receta en 1 clic
$routes->get('/planificar-comidas', 'PlanificarController::planificar');
$routes->post('/planificador/guardar_planificacion', 'PlanificarController::guardarPlanificacion');
$routes->post('/planificador/agregar-receta', 'PlanificarController::agregarReceta');
$routes->get('/planificador/exportar-pdf', 'PlanificarController::exportarPdf');
$routes->get('/planificador/eliminar/(:num)/(:any)/(:any)', 'PlanificarController::eliminar/$1/$2/$3');
$routes->post('/planificador/marcar_realizado/(:num)', 'PlanificarController::update/$1');

// recetas (catálogo propio 100% sin dependencia de Edamam)
$routes->get('/recetas-basadas-a-la-planificacion', 'RecetasController::sugerencias');
$routes->post('/recetas-buscar_recetas', 'RecetasController::buscar_recetas');
$routes->get('/recetas-recomendaciones', 'RecomendacionesController::view');
$routes->get('/recetas-recomendaciones-nutricionales', 'RecomendacionesController::recomendaciones');
$routes->get('/recetas-recomendaciones-objetivos', 'RecomendacionesObjetivosController::recomendacionesObjetivos');
$routes->get('/recetas-recomendaciones-por-objetivos', 'RecomendacionesObjetivosController::darRecomendaciones');
$routes->get('/sugerencias-ia', 'RecomendacionesController::iaView');
$routes->post('/sugerencias-ia/regenerar', 'RecomendacionesController::regenerarIa');

// informacion nutricional y calculadora (catálogo local de alimentos)
$routes->get('/informacion-nutricional', 'InformacionNutricionalController::informacion_alimentos');
$routes->post('/informacion-nutricional-buscarAlimento', 'InformacionNutricionalController::buscarAlimento');
$routes->get('/calculadora-nutricional', 'InformacionNutricionalController::calculadora_nutricional');
$routes->post('/calculadora-nutricional-informacionReceta', 'InformacionNutricionalController::calcularInformacionReceta');

// dashboard usuario
$routes->get('/dashboard', 'DashboardController::dashboard');
$routes->get('/dashboard/cerrarSesion', 'DashboardController::cerrarSesion');

// panel administrativo (rol = admin)
$routes->get('/admin', 'AdminController::index');
$routes->get('/admin/usuarios', 'AdminController::usuarios');
$routes->post('/admin/usuarios/toggle/(:num)', 'AdminController::toggleUsuario/$1');
$routes->post('/admin/usuarios/rol/(:num)', 'AdminController::cambiarRol/$1');
$routes->post('/admin/usuarios/reset-password/(:num)', 'AdminController::resetPassword/$1');
$routes->get('/admin/configuracion', 'AdminController::configuracion');
$routes->post('/admin/configuracion/guardar', 'AdminController::guardarConfiguracion');
$routes->post('/admin/configuracion/probar-correo', 'AdminController::probarCorreo');
$routes->get('/admin/recetas', 'AdminController::recetas');
$routes->post('/admin/recetas/guardar', 'AdminController::guardarReceta');
$routes->post('/admin/recetas/eliminar/(:num)', 'AdminController::eliminarReceta/$1');
$routes->get('/admin/alimentos', 'AdminController::alimentos');
$routes->post('/admin/alimentos/guardar', 'AdminController::guardarAlimento');
$routes->post('/admin/alimentos/eliminar/(:num)', 'AdminController::eliminarAlimento/$1');
