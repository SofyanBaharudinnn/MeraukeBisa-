<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// --- Routes untuk Autentikasi ---
$routes->get('/login', 'AuthController::login'); // PERBAIKAN: Gunakan nama lengkap Controller
$routes->post('/login', 'AuthController::authLogin');
$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::saveRegister');
$routes->get('/logout', 'AuthController::logout');

// --- Routes untuk Dashboard (yang dilindungi) ---
//  Gunakan nama lengkap Controller
$routes->get('/dashboard', 'PlaceController::index', ['filter' => 'auth']);
$routes->get('/place/create', 'PlaceController::create', ['filter' => 'auth']);
$routes->post('/place/store', 'PlaceController::store', ['filter' => 'auth']);
$routes->get('/place/delete/(:num)', 'PlaceController::delete/$1', ['filter' => 'auth']);
$routes->get('/place/detail/(:num)', 'PlaceController::detail/$1');