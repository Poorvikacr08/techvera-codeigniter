<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('about', 'Home::about');

$routes->get('news', 'News::index');

$routes->get('signup', 'Auth::signup');
$routes->post('signup', 'Auth::saveSignup');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::checkLogin');
$routes->get('logout', 'Auth::logout');
$routes->get('forgot', 'Auth::forgot');
$routes->post('forgot', 'Auth::resetPassword');

$routes->get('posts', 'Posts::index');
$routes->get('posts/add', 'Posts::add');
$routes->post('posts/add', 'Posts::save');
$routes->get('posts/edit/(:num)', 'Posts::edit/$1');
$routes->post('posts/edit/(:num)', 'Posts::update/$1');
$routes->get('posts/delete/(:num)', 'Posts::delete/$1');
$routes->post('posts/delete/(:num)', 'Posts::remove/$1');