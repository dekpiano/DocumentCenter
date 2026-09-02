<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public user routes
$routes->get('/', 'User\UserDocument::index');
$routes->get('category/(:segment)', 'User\UserDocument::category/$1');
$routes->get('workgroup/(:num)', 'User\UserDocument::byWorkgroup/$1');
$routes->get('download/(:num)', 'User\UserDocument::download/$1');

// Auth routes
$routes->match(['get', 'post'], 'auth/login', 'User\UserAuth::login');
$routes->get('auth/logout', 'User\UserAuth::logout');
$routes->get('auth/google', 'User\UserAuth::googleAuth'); // Redirect to Google for authentication
$routes->match(['get', 'post'], 'auth/google/callback', 'User\UserAuth::googleCallback'); // Handle callback from Google

// Admin routes
$routes->get('admin', 'Admin\AdminDocument::files', ['filter' => 'auth_filter']);
$routes->group('admin', ['filter' => 'auth_filter'], function($routes) {
    $routes->get('/', 'Admin\AdminDocument::files');
    // Document Management
    $routes->get('documents', 'Admin\AdminDocument::files');
    $routes->get('document/download/(:num)', 'Admin\AdminDocument::download/$1');
    $routes->get('document/edit/(:num)', 'Admin\AdminDocument::edit/$1');
    $routes->post('document/update/(:num)', 'Admin\AdminDocument::update/$1');
    $routes->post('document/delete/(:num)', 'Admin\AdminDocument::delete/$1');
    $routes->match(['get','post'], 'upload', 'Admin\AdminDocument::upload');
    $routes->get('document/categories-by-workgroup/(:num)', 'Admin\AdminDocument::categoriesByWorkgroup/$1');

    // Category Management
    $routes->get('categories', 'Admin\AdminCategory::index');
    $routes->get('categories/create', 'Admin\AdminCategory::create');
    $routes->post('categories/store', 'Admin\AdminCategory::store');
    $routes->get('categories/edit/(:num)', 'Admin\AdminCategory::edit/$1');
    $routes->post('categories/update/(:num)', 'Admin\AdminCategory::update/$1');
    $routes->post('categories/delete/(:num)', 'Admin\AdminCategory::delete/$1');

    // Users Management
    $routes->get('users', 'Admin\AdminUsers::index');
    $routes->get('users/search', 'Admin\AdminUsers::searchPersonnel');
    $routes->get('users/edit/(:num)', 'Admin\AdminUsers::edit/$1'); // New route for fetching data for edit
    $routes->post('users/save', 'Admin\AdminUsers::save'); // Change 'add' to 'save'
    $routes->post('users/delete/(:num)', 'Admin\AdminUsers::delete/$1');
});
$routes->get('admin/document/seed', 'Admin\AdminDocument::seedCategories');
