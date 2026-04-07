<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Default route - redirect to dashboard
$routes->get('/', 'DashboardController::index');

// Authentication routes (no filter)
$routes->get('login', 'AuthController::loginForm');
$routes->post('login', 'AuthController::login');
$routes->get('logout', 'AuthController::logout');

// Protected routes group
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    // Dashboard
    $routes->get('dashboard', 'DashboardController::index');

    // Mahasiswa CRUD
    $routes->get('mahasiswa', 'MahasiswaController::index');
    $routes->get('mahasiswa/create', 'MahasiswaController::create');
    $routes->post('mahasiswa/store', 'MahasiswaController::store');
    $routes->get('mahasiswa/edit/(:num)', 'MahasiswaController::edit/$1');
    $routes->post('mahasiswa/update/(:num)', 'MahasiswaController::update/$1');
    $routes->delete('mahasiswa/delete/(:num)', 'MahasiswaController::delete/$1');

    // Kriteria CRUD
    $routes->get('kriteria', 'KriteriaController::index');
    $routes->get('kriteria/create', 'KriteriaController::create');
    $routes->post('kriteria/store', 'KriteriaController::store');
    $routes->get('kriteria/edit/(:num)', 'KriteriaController::edit/$1');
    $routes->post('kriteria/update/(:num)', 'KriteriaController::update/$1');
    $routes->delete('kriteria/delete/(:num)', 'KriteriaController::delete/$1');

    // Penilaian
    $routes->get('penilaian', 'PenilaianController::index');
    $routes->get('penilaian/edit/(:num)', 'PenilaianController::edit/$1');
    $routes->post('penilaian/update/(:num)', 'PenilaianController::update/$1');

    // Hasil SAW
    $routes->get('hasil', 'HasilController::index');
    $routes->post('hasil/calculate', 'HasilController::calculate');
    $routes->get('hasil/detail/(:num)', 'HasilController::detail/$1');
    $routes->get('hasil/export-pdf', 'HasilController::exportPdf');
    $routes->get('hasil/export-excel', 'HasilController::exportExcel');
    $routes->post('hasil/settings', 'HasilController::updateSettings');
});

// Public API endpoints (no CSRF)
$routes->group('api', static function ($routes) {
    $routes->get('mahasiswa', 'ApiController::mahasiswa');
    $routes->get('hasil', 'ApiController::hasil');
});
