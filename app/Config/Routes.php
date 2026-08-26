<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Auth::index');
$routes->post('/login/process', 'Auth::process');
$routes->get('/logout', 'Auth::logout');
$routes->get('/dashboard', 'Dashboard::index');
$routes->get('/ticket/create', 'Ticket::create');
$routes->post('/ticket/store', 'Ticket::store');
$routes->get('/ticket/detail/(:num)', 'Ticket::detail/$1');
$routes->post('/ticket/update-status', 'Ticket::updateStatus');
$routes->get('/tickets', 'Ticket::index');
$routes->group('api/v1', static function ($routes) {
$routes->get('tickets', 'ApiTicket::index');             
$routes->get('tickets/(:num)', 'ApiTicket::show/$1');   
$routes->post('tickets', 'ApiTicket::create');           
$routes->patch('tickets/(:num)', 'ApiTicket::updateStatus/$1'); 
});