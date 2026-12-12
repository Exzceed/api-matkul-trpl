<?php

namespace Config;

use CodeIgniter\Config\Services;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes = Services::routes();

// Tangani preflight CORS browser agar kelompok lain bebas akses
$routes->options('api/(:any)', static function () {
    return response()
        ->setHeader('Access-Control-Allow-Origin', '*')
        ->setHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
        ->setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With')
        ->setStatusCode(200);
});

// Grup Endpoint API Mata Kuliah (Dilindungi Bearer Token)
$routes->group('api', ['filter' => 'apiauth'], function ($routes) {
    $routes->get('matkul', '\App\Controllers\Api\MataKuliah::index');
    $routes->get('matkul/semester/(:num)', '\App\Controllers\Api\MataKuliah::semester/$1');
    $routes->get('matkul/detail/(:segment)', '\App\Controllers\Api\MataKuliah::detail/$1');
    $routes->post('matkul', '\App\Controllers\Api\MataKuliah::create');
    $routes->put('matkul/(:segment)', '\App\Controllers\Api\MataKuliah::update/$1');
    $routes->delete('matkul/(:segment)', '\App\Controllers\Api\MataKuliah::delete/$1');
});

// Halaman Web Portal TRPL & Proxy Anti-CORS
$routes->get('/', '\App\Controllers\MatkulClient::index');
$routes->get('matkul-web', '\App\Controllers\MatkulClient::index');
$routes->post('matkul-web/simpan', '\App\Controllers\MatkulClient::simpan');
$routes->get('matkul-web/proxy', '\App\Controllers\MatkulClient::proxyApi');