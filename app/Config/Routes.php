<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

/*
|--------------------------------------------------------------------------
| MASYARAKAT
|--------------------------------------------------------------------------
*/

$routes->get('/', 'masyarakat\Home::index');

$routes->get('/ambil-antrian', 'masyarakat\AmbilAntrian::index');
$routes->post('/ambil-antrian/simpan', 'masyarakat\AmbilAntrian::simpan');

$routes->get('/status-antrian/(:any)', 'masyarakat\StatusAntrian::index/$1');


// ================= ADMIN =================

$routes->get('/admin', 'admin\Auth::index');
$routes->post('/admin/login', 'admin\Auth::login');
$routes->get('/admin/logout', 'admin\Auth::logout');

$routes->get('/admin/dashboard', 'admin\Dashboard::index');

$routes->get('/admin/layanan', 'admin\Layanan::index');
$routes->post('/admin/layanan/tambah', 'admin\Layanan::tambah');
$routes->get('/admin/layanan/hapus/(:num)', 'admin\Layanan::hapus/$1');

$routes->get('/admin/antrian', 'admin\Antrian::index');
$routes->get('/admin/antrian/panggil/(:num)', 'admin\Antrian::panggil/$1');
$routes->get('/admin/antrian/selesai/(:num)', 'admin\Antrian::selesai/$1');
$routes->get('admin/antrian/hapus/(:num)', 'admin\Antrian::hapus/$1');

$routes->get('api/layanan', 'Api\Layanan::index');

$routes->get('api/antrian', 'Api\Antrian::index');
$routes->post('api/antrian', 'Api\Antrian::create');

$routes->get('soap', 'SoapService::index');