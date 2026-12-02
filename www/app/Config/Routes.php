<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Rutas de inicio y redirección
$routes->get('/', 'leptospirosis\ResumenController::index', ['filter' => 'sessionCheck']);
$routes->get('/principal', 'leptospirosis\ResumenController::index', ['filter' => 'sessionCheck']);
$routes->get('/inicio', 'leptospirosis\ResumenController::index', ['filter' => 'sessionCheck']);

// Autenticación
$routes->match(['get', 'post'], '/login', 'Login::index');
$routes->post('/login/autenticar', 'Login::autenticar');
$routes->get('/Login/inside', 'Login::inside');
$routes->get('/login/logout', 'Login::logout');
$routes->get('/devlogin', 'Login::devlogin');

// --- MÓDULO DE NOTIFICACIONES (NOTIWEB / CASOS INDIVIDUALES) ---
$routes->group('noti', ['filter' => 'sessionCheck'], function ($routes) {
    $routes->match(['get', 'post'], 'casosNotificados', 'Noti::casosNotificados');
    $routes->post('infoCaso', 'Noti::infoCaso');
    $routes->match(['get', 'post'], 'cargarMaestros', 'Noti::cargarMaestros');
    $routes->post('cargarRedes', 'Noti::cargarRedes');
    $routes->post('cargarMicroredes', 'Noti::cargarMicroredes');
    $routes->post('cargarEstablecimientos', 'Noti::cargarEstablecimientos');
});

// --- MÓDULO DEDICADO DE LEPTOSPIROSIS ---
$routes->group('leptospirosis', ['namespace' => 'App\Controllers\leptospirosis', 'filter' => 'sessionCheck'], function ($routes) {
    // Resumen y Bandeja de Fichas
    $routes->get('resumen', 'ResumenController::index');
    $routes->post('filtrar', 'ResumenController::filtrar');
    $routes->get('descargas', 'ResumenController::descargas');
    $routes->get('resumen/descargar', 'ResumenController::descargar');
    $routes->get('descargar', 'ResumenController::descargar');
    $routes->post('encolar-exportacion', 'ResumenController::encolarExportacion');
    $routes->get('estado-trabajo/(:segment)', 'ResumenController::estadoTrabajo/$1');
    $routes->get('descargar-exportacion/(:segment)', 'ResumenController::descargarExportacion/$1');

    // Registro, Edición y Auditoría de Ficha
    $routes->get('registro', 'FichaController::index');
    $routes->post('guardar', 'FichaController::guardar');
    $routes->get('editar/(:num)', 'ResumenController::editar/$1');
    $routes->post('guardarEdicion/(:num)', 'ResumenController::guardarEdicion/$1');
    $routes->post('resumen/eliminar/(:num)', 'ResumenController::eliminar/$1');
    $routes->get('resumen/pdf/(:num)', 'ResumenController::pdf/$1');
    $routes->get('mapper', 'ResumenController::mapper');

    // Catálogos y Ubigeo (AJAX en cascada)
    $routes->get('ubigeo/paises', 'MaestrosUbigeoController::paises');
    $routes->get('ubigeo/departamentos', 'MaestrosUbigeoController::departamentos');
    $routes->get('ubigeo/provincias/(:segment)', 'MaestrosUbigeoController::provincias/$1');
    $routes->get('ubigeo/distritos/(:segment)/(:segment)', 'MaestrosUbigeoController::distritos/$1/$2');
    $routes->get('ubigeo/localidades/(:segment)/(:segment)/(:segment)', 'MaestrosUbigeoController::localidades/$1/$2/$3');
    $routes->get('ubigeo/establecimientos', 'MaestrosUbigeoController::establecimientos');
});
