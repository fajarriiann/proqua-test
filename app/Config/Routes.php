<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::login');

$routes->get('login', 'Auth::login');
$routes->post('auth/processLogin', 'Auth::processLogin');
$routes->get('logout', 'Auth::logout');

$routes->group('mahasiswa', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Mahasiswa::index');
    $routes->get('create', 'Mahasiswa::create');
    $routes->post('store', 'Mahasiswa::store');
    $routes->get('edit/(:num)', 'Mahasiswa::edit/$1');
    $routes->put('update/(:num)', 'Mahasiswa::update/$1');
    $routes->delete('delete/(:num)', 'Mahasiswa::delete/$1');
});

$routes->post('mahasiswa/getkabupaten', 'Mahasiswa::getKabupaten', ['filter' => 'auth']);
$routes->post('mahasiswa/getkecamatan', 'Mahasiswa::getKecamatan', ['filter' => 'auth']);
