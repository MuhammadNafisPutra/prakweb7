<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');

$routes->get('auth/login',    'Auth::login');
$routes->post('auth/login',   'Auth::loginProses');
$routes->get('auth/logout',   'Auth::logout');

$routes->group('buku', ['filter' => 'auth'], function ($routes) {
    $routes->get('/',            'Buku::index');
    $routes->get('tambah',       'Buku::tambah');
    $routes->post('simpan',      'Buku::simpan');
    $routes->get('edit/(:num)',  'Buku::edit/$1');
    $routes->post('update/(:num)', 'Buku::update/$1');
    $routes->get('hapus/(:num)', 'Buku::hapus/$1');
});
