<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
// The Auto Routing (Legacy) is very dangerous. It is easy to create vulnerable apps
// where controller filters or CSRF protection are bypassed.
// If you don't want to define all routes, please use the Auto Routing (Improved).
// Set `$autoRoutesImproved` to true in `app/Config/Feature.php` and set the following to true.
// $routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.

// 1. HALAMAN PUBLIC (Bisa diakses siapa saja)
$routes->get('/login', 'Auth::index');
$routes->post('/login/proses', 'Auth::loginProses');
$routes->get('/logout', 'Auth::logout');

// 2. HALAMAN PRIVATE (Harus Login dulu)
// Semua rute di dalam group ini dijaga oleh filter 'authguard'
$routes->group('', ['filter' => 'authguard'], function ($routes) {
    
    // Dashboard (Halaman Utama)
    $routes->get('/', 'Home::index');
    
    // Rute Kategori
    $routes->get('/kategori', 'Kategori::index');
    $routes->post('/kategori/store', 'Kategori::store');
    $routes->post('/kategori/update', 'Kategori::update');
    $routes->get('/kategori/delete/(:num)', 'Kategori::delete/$1');

    // Rute Satuan
    $routes->get('/satuan', 'Satuan::index');
    $routes->post('/satuan/store', 'Satuan::store');
    $routes->post('/satuan/update', 'Satuan::update');
    $routes->get('/satuan/delete/(:num)', 'Satuan::delete/$1');

    // Rute Data Barang & QR
    $routes->get('/barang', 'Barang::index');
    $routes->post('/barang/store', 'Barang::store');
    $routes->post('/barang/update', 'Barang::update');
    $routes->get('/barang/delete/(:num)', 'Barang::delete/$1');
    $routes->get('/barang/label/(:num)', 'Barang::cetakLabel/$1');

    // Rute Transaksi
    $routes->get('/transaksi/masuk', 'Transaksi::masuk');
    $routes->get('/transaksi/keluar', 'Transaksi::keluar');
    $routes->post('/transaksi/simpan', 'Transaksi::simpan');
    
    // API AJAX Scanner
    $routes->post('/transaksi/getBarangByKode', 'Transaksi::getBarangByKode');

    // Rute Laporan
    $routes->get('/laporan', 'Laporan::index');
    $routes->post('/laporan/cetak', 'Laporan::cetak');
    $routes->post('/laporan/tampil_data', 'Laporan::tampil_data');

    // ... Rute Kasir POS ...
    $routes->get('/kasir', 'Kasir::index');
    $routes->post('/kasir/cari_barang', 'Kasir::cari_barang');
    $routes->post('/kasir/proses_bayar', 'Kasir::proses_bayar');
    $routes->get('/kasir/cetak_struk/(:segment)', 'Kasir::cetak_struk/$1');

    // Rute Pengaturan Toko
    $routes->get('/setting', 'Setting::index');
    $routes->post('/setting/update', 'Setting::update');

    $routes->get('/keuangan', 'LaporanKeuangan::index');
});

/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}