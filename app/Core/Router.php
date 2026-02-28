<?php

namespace App\Core;

class Router {
    protected $routes = [];
    protected $middleware = [];

    public function add($method, $uri, $controller, $middleware = []) {
        $uri = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<\1>[a-zA-Z0-9_-]+)', $uri);
        $this->routes[] = [
            'method' => strtoupper($method),
            'uri' => "#^" . $uri . "$#",
            'controller' => $controller,
            'middleware' => $middleware
        ];
    }

    public function dispatch($requestedUri, $requestedMethod) {
        $requestedUri = parse_url($requestedUri, PHP_URL_PATH);

        foreach ($this->routes as $route) {
            if ($route['method'] === strtoupper($requestedMethod) && preg_match($route['uri'], $requestedUri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                return $this->runMiddleware($route, $params);
            }
        }

        header("HTTP/1.0 404 Not Found");
        include __DIR__ . '/../../views/errors/404.php';
        exit;
    }

    protected function runMiddleware($route, $params) {
        $middlewareChain = $route['middleware'];

        $next = function() use ($route, $params) {
            $parts = explode('@', $route['controller']);
            $controllerClass = "App\\Controllers\\" . $parts[0];
            $method = $parts[1];

            $controller = new $controllerClass();
            return call_user_func_array([$controller, $method], $params);
        };

        foreach (array_reverse($middlewareChain) as $m) {
            $middlewareClass = "App\\Middleware\\" . $m;
            $next = function() use ($middlewareClass, $next) {
                $middleware = new $middlewareClass();
                return $middleware->handle($next);
            };
        }

        return $next();
    }
}
