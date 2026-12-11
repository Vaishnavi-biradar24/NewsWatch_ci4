<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'Home::index');
$routes->get('pages', 'Pages::index');

// News routes
$routes->get('news', 'News::index');
$routes->get('news/create', 'News::create');
$routes->post('news/save', 'News::save');
$routes->get('news/(:segment)', 'News::view/$1');
$routes->get('news/edit/(:num)', 'News::edit/$1');
$routes->post('news/update/(:num)', 'News::update/$1');
$routes->post('news/delete/(:num)', 'News::delete/$1');

// Authentication routes
$routes->get('signup', 'Auth::signup');
$routes->post('auth/register', 'Auth::register');

$routes->get('login', 'Auth::login');
$routes->post('auth/authenticate', 'Auth::authenticate');

$routes->get('logout', 'Auth::logout');