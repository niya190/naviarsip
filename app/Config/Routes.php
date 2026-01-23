<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ============================================
// 1. AUTH ROUTES (Login/Register/Logout)
// ============================================
$routes->group('auth', ['namespace' => 'App\Controllers'], static function ($routes) {
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::doLogin'); // Sesuaikan dengan method di Auth.php
    $routes->get('register', 'Auth::register');
    $routes->post('register', 'Auth::doRegister');
    $routes->get('logout', 'Auth::logout');
});

// Redirect root ke dashboard (Akan dicek filter auth)
$routes->get('/', 'Home::index', ['filter' => 'auth']);


// ============================================
// 2. PROTECTED ROUTES (Harus Login)
// ============================================
$routes->group('', ['filter' => 'auth', 'namespace' => 'App\Controllers'], static function ($routes) {

    // --- DASHBOARD ---
    $routes->get('dashboard', 'Home::index');

    // --- DATA MASTER (BAGIAN KAMU - FIX) ---
    // Menggunakan MasterController yang baru kita buat
    $routes->group('master', static function ($routes) {
        $routes->get('', 'MasterController::index');
        $routes->post('store/(:segment)', 'MasterController::store/$1');
        $routes->get('delete/(:segment)/(:num)', 'MasterController::delete/$1/$2');
    });

    // --- NOTA DINAS (JANGAN DIHAPUS) ---
    $routes->group('nota-dinas', static function ($routes) {
        $routes->get('', 'NotaDinasController::index');
        $routes->get('create', 'NotaDinasController::create');
        $routes->post('store', 'NotaDinasController::store');
        $routes->get('(:num)', 'NotaDinasController::show/$1');
        $routes->get('(:num)/edit', 'NotaDinasController::edit/$1');
        $routes->post('(:num)/update', 'NotaDinasController::update/$1');
        $routes->get('(:num)/delete', 'NotaDinasController::delete/$1');
    });

    // --- PERLENGKAPAN NAVIGASI (JANGAN DIHAPUS) ---
    $routes->group('perlengkapan-navigasi', static function ($routes) {
        $routes->get('', 'PerlengkapanNaviController::index');
        $routes->get('create', 'PerlengkapanNaviController::create');
        $routes->post('store', 'PerlengkapanNaviController::store');
        $routes->get('(:num)', 'PerlengkapanNaviController::show/$1');
        $routes->get('(:num)/edit', 'PerlengkapanNaviController::edit/$1');
        $routes->post('(:num)/update', 'PerlengkapanNaviController::update/$1');
        $routes->get('(:num)/delete', 'PerlengkapanNaviController::delete/$1');
    });

    // --- ARSIP DOKUMENTASI (JANGAN DIHAPUS) ---
    $routes->group('arsip', static function ($routes) {
        $routes->get('', 'ArsipController::index');
        $routes->get('create', 'ArsipController::create');
        $routes->post('store', 'ArsipController::store');
        $routes->get('(:num)', 'ArsipController::show/$1');
        $routes->get('(:num)/edit', 'ArsipController::edit/$1');
        $routes->post('(:num)/update', 'ArsipController::update/$1');
        $routes->get('(:num)/delete', 'ArsipController::delete/$1');
        $routes->get('(:num)/download', 'ArsipController::download/$1');
    });

});