<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'NotesController::notes_view');
$routes->get('check-models', 'NotesController::checkModels');
$routes->group('api', function($routes) {
    $routes->get('notes', 'NotesController::index');       
    $routes->post('notes', 'NotesController::create');     
    $routes->get('notes/(:num)', 'NotesController::show/$1'); 
    $routes->put('notes/(:num)', 'NotesController::update/$1'); 
    $routes->delete('notes/(:num)', 'NotesController::delete/$1'); 
    $routes->post('notes/(:num)/summary', 'NotesController::generateSummary/$1'); 
    $routes->get('search', 'NotesController::semanticSearch'); 
});