<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// AUTH
$routes->get('login', 'Auth::index');    
$routes->post('login', 'Auth::login');   
$routes->get('logout', 'Auth::logout');

// HALAMAN BIASA
$routes->get('tentang', 'Home::tentang');

// ADMIN DASHBOARD
$routes->get('admin', 'Admin::dashboard');
$routes->get('admin/dashboard', 'Admin::dashboard');

// ADMIN – ORGANISASI CRUD
$routes->get('admin/organisasi', 'Admin::organisasi');
$routes->get('admin/organisasi/tambah', 'Admin::tambahOrganisasi');
$routes->post('admin/organisasi/simpan', 'Admin::simpanOrganisasi');
$routes->get('admin/organisasi/edit/(:num)', 'Admin::editOrganisasi/$1');
$routes->post('admin/organisasi/update/(:num)', 'Admin::updateOrganisasi/$1');
$routes->get('admin/organisasi/hapus/(:num)', 'Admin::hapusOrganisasi/$1');
