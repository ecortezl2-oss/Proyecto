<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'AuthController::index'); // La URL raíz lleva al Login

// Rutas de Autenticación
$routes->get('login', 'AuthController::index');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('logout', 'AuthController::logout');

// Rutas de Registro
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::attemptRegister');

// Ruta de Dashboard (Protegida)
$routes->get('dashboard', 'DashboardController::index', ['filter' => 'auth']);

// Rutas para la Gestión de Usuarios (CRUD de Alumnos)
$routes->group('users', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'UserController::index'); // Lista de Usuarios
    $routes->get('new', 'UserController::create'); // Formulario de Nuevo Usuario
    $routes->post('save', 'UserController::save'); // Guardar nuevo usuario
});

// Rutas para la Gestión de Tareas (CRUD)
$routes->group('tasks', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'TaskController::index'); 
    $routes->get('new', 'TaskController::create'); 
    $routes->post('save', 'TaskController::save'); 
    $routes->post('updateStatus/(:num)', 'TaskController::updateStatus/$1'); // Para cambiar el estado
});


// Rutas para la Gestión de Tareas (CRUD)
$routes->group('tasks', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'TaskController::index'); 
    $routes->get('new', 'TaskController::create'); 
    $routes->post('save', 'TaskController::save'); 
    $routes->post('updateStatus/(:num)', 'TaskController::updateStatus/$1'); // Para cambiar el estado
});
