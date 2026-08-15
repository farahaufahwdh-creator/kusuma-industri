<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'Home::index');
$routes->get('/', 'Industri::index');
$routes->group('admin', function ($routes) {
    $routes->get('/', 'Admin\AdminPengaturan::index');
    $routes->post('heading/update-slug/(:segment)', 'Admin\AdminHeading::updateBySlug/$1');

    $routes->get('hero', 'Admin\AdminHero::index');
    $routes->post('hero/store', 'Admin\AdminHero::store');
    $routes->post('hero/update/(:num)', 'Admin\AdminHero::update/$1');
    $routes->post('hero/delete/(:num)', 'Admin\AdminHero::delete/$1');

    $routes->get('keunggulan', 'Admin\AdminKeunggulan::index');
    $routes->post('keunggulan/store', 'Admin\AdminKeunggulan::store');
    $routes->post('keunggulan/update/(:num)', 'Admin\AdminKeunggulan::update/$1');
    $routes->post('keunggulan/delete/(:num)', 'Admin\AdminKeunggulan::delete/$1');
    $routes->post('keunggulan/gambar', 'Admin\AdminKeunggulan::gambar');

    $routes->get('sejarah', 'Admin\AdminSejarah::index');
    $routes->post('sejarah/store', 'Admin\AdminSejarah::store');
    $routes->post('sejarah/update/(:num)', 'Admin\AdminSejarah::update/$1');
    $routes->post('sejarah/delete/(:num)', 'Admin\AdminSejarah::delete/$1');
    $routes->post('sejarah/gambar', 'Admin\AdminSejarah::gambar');

    $routes->get('produk', 'Admin\AdminProduk::index');
    $routes->post('produk/store', 'Admin\AdminProduk::store');
    $routes->post('produk/update/(:num)', 'Admin\AdminProduk::update/$1');
    $routes->post('produk/delete/(:num)', 'Admin\AdminProduk::delete/$1');

    $routes->get('cabang', 'Admin\AdminCabang::index');
    $routes->post('cabang/store', 'Admin\AdminCabang::store');
    $routes->post('cabang/update/(:num)', 'Admin\AdminCabang::update/$1');
    $routes->post('cabang/delete/(:num)', 'Admin\AdminCabang::delete/$1');

    $routes->get('marketplace', 'Admin\AdminMarketplace::index');
    $routes->post('marketplace/store', 'Admin\AdminMarketplace::store');
    $routes->post('marketplace/update/(:num)', 'Admin\AdminMarketplace::update/$1');
    $routes->post('marketplace/delete/(:num)', 'Admin\AdminMarketplace::delete/$1');
    $routes->post('marketplace/update-store', 'Admin\AdminMarketplace::updateStore');

    $routes->get('galeri', 'Admin\AdminGaleri::index');
    $routes->post('galeri/store', 'Admin\AdminGaleri::store');
    $routes->post('galeri/update/(:num)', 'Admin\AdminGaleri::update/$1');
    $routes->post('galeri/delete/(:num)', 'Admin\AdminGaleri::delete/$1');

    $routes->get('awards', 'Admin\AdminAwards::index');
    $routes->post('awards/store', 'Admin\AdminAwards::store');
    $routes->post('awards/update/(:num)', 'Admin\AdminAwards::update/$1');
    $routes->post('awards/delete/(:num)', 'Admin\AdminAwards::delete/$1');

    $routes->get('pengaturan', 'Admin\AdminPengaturan::index');
    $routes->post('pengaturan/update', 'Admin\AdminPengaturan::update');
});
