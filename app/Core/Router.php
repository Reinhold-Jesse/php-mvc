<?php

namespace App\Core;

use Symfony\Component\Routing\Matcher\UrlMatcher;
use Symfony\Component\Routing\RequestContext;
use Symfony\Component\Routing\RouteCollection;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Exception\ResourceNotFoundException;
use Symfony\Component\Routing\Exception\MethodNotAllowedException;

class Router
{
    private $matcher;
    private $request;
    private $context;

    public function __construct(RouteCollection $routes)
    {
        $this->request = Request::createFromGlobals();
        $this->context = new RequestContext();
        $this->context->fromRequest($this->request);
        $this->matcher = new UrlMatcher($routes, $this->context);
    }

    public function dispatch()
    {
        try {
            $parameters = $this->matcher->match($this->request->getPathInfo());
            
            $controller = $parameters['_controller'];
            unset($parameters['_controller'], $parameters['_route']);

            $this->callController($controller, $parameters);
        } catch (ResourceNotFoundException $e) {
            $this->handleNotFound();
        } catch (MethodNotAllowedException $e) {
            $this->handleMethodNotAllowed();
        }
    }

    private function callController($controller, $parameters = [])
    {
        list($controllerName, $method) = explode('::', $controller);
        
        // Vollständiger Namespace-Pfad
        $fullControllerName = 'App\\Controllers\\' . $controllerName;
        
        if (class_exists($fullControllerName)) {
            $controllerInstance = new $fullControllerName();
            if (method_exists($controllerInstance, $method)) {
                $response = $controllerInstance->$method($parameters);
                
                // Wenn Controller eine Response zurückgibt, diese senden
                if ($response instanceof Response) {
                    $response->send();
                } elseif ($response !== null) {
                    echo $response;
                }
            } else {
                $this->handleNotFound();
            }
        } else {
            $this->handleNotFound();
        }
    }

    private function handleNotFound()
    {
        $response = new Response('404 - Seite nicht gefunden', Response::HTTP_NOT_FOUND);
        $response->send();
    }

    private function handleMethodNotAllowed()
    {
        $response = new Response('405 - Methode nicht erlaubt', Response::HTTP_METHOD_NOT_ALLOWED);
        $response->send();
    }

    public function getRequest(): Request
    {
        return $this->request;
    }
}
