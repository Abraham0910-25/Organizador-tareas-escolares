<?php
namespace Config;
use CodeIgniter\Routing\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('tareas', 'TaskController::index');
$routes->get('/', 'TaskController::welcome');
$routes->get('tareas/crear', 'TaskController::crear');
$routes->get('tareas/edit/(:num)', 'TaskController::edit/$1');
$routes->post('tareas/delete/(:num)', 'TaskController::delete/$1');
$routes->post('tareas/guardar', 'TaskController::guardar');
$routes->get('tareas/(:num)', 'TaskController::show/$1');
$routes->get('tareas/ver/(:num)', 'TaskController::show/$1');
$routes->delete('tareas/(:num)', 'TaskController::delete/$1');
$routes->put('tareas/(:num)', 'TaskController::update/$1');
$routes->post('tareas/update/(:num)', 'TaskController::update/$1');
$routes->get('users/register', 'UserController::register');
$routes->post('users/store', 'UserController::store');
$routes->get('users/login', 'UserController::login');
$routes->post('users/authenticate', 'UserController::authenticate');
$routes->get('tareas/buscar', 'TaskController::search');
$routes->get('dashboard', 'UserController::dashboard');
$routes->get('users/profile', 'UserController::profile');
$routes->get('users/logout', 'UserController::logout');
$routes->get('users', 'UserController::list');
$routes->get('users/view/(:num)', 'UserController::view/$1');
$routes->post('users/promote/(:num)', 'UserController::promote/$1');
