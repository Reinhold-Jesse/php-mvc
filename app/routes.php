<?php

use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;

$routes = new RouteCollection();

// Home Route
$routes->add('home', new Route('/', [
    '_controller' => 'HomeController::index',
], [], [], '', [], ['GET']));

// About Route
$routes->add('about', new Route('/about', [
    '_controller' => 'HomeController::about',
], [], [], '', [], ['GET']));

// Beispiel Route mit Parameter
$routes->add('user_show', new Route('/user/{id}', [
    '_controller' => 'UserController::show',
    'id' => null,
], [
    'id' => '\d+',
], [], '', [], ['GET']));

return $routes;

