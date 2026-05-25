<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Matcher\UrlMatcher;
use Symfony\Component\Routing\RequestContext;
use App\Routes;
use Exception;

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$request = Request::createFromGlobals();
$routes = Routes::getRoutes();

$context = new RequestContext();
$context->fromRequest($request);
$matcher = new UrlMatcher($routes, $context);

try {
    $params = $matcher->match($request->getPathInfo());
    
    $controllerClass = $params['_controller'];
    $method = $params['_action'] ?? 'index';
    
    unset($params['_controller'], $params['_action'], $params['_route']);
    
    $controller = new $controllerClass();
    $response = $controller->$method(...array_values($params));

} catch (Exception $e) {
    $response = new Response('404 Not Found', 404);
}

if (!$response instanceof Response) {
    $response = new Response($response);
}
$response->send();