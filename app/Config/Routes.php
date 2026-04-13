<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/admin', 'Admin::index');
$routes->get('/admin/tambah', 'Admin::tambah');
$routes->post('/admin/simpan', 'Admin::simpan');
$routes->get('/admin/hapus/(:num)', 'Admin::hapus/$1');
$routes->get('/login', 'Auth::login');
$routes->post('/auth', 'Auth::auth');
$routes->get('/logout', 'Auth::logout');

// Kunci semua rute admin dengan filter 'auth'
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Admin::index');
    $routes->get('tambah', 'Admin::tambah');
    $routes->post('simpan', 'Admin::simpan');
    $routes->get('hapus/(:num)', 'Admin::hapus/$1');
});
