<?php
namespace App;

use Symfony\Component\Routing\RouteCollection;
use Symfony\Component\Routing\Route;
use App\Controllers\HomeController;

class Routes
{
    public static function getRoutes(): RouteCollection
    {
        $routes = new RouteCollection();
        
        $routes->add('home', new Route('/', [
            '_controller' => HomeController::class,
            '_action' => 'index'
        ]));
        
        return $routes;
    }
}