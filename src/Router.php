<?php

class Router {
    private $routes = [];

    public function addRoute($method, $path, $handler) {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $path,
            'handler' => $handler
        ];
    }

    public function dispatch($method, $uri) {
        $uri = parse_url($uri, PHP_URL_PATH);
        $uri = rtrim($uri, '/');
        
        foreach ($this->routes as $route) {
            if ($route['method'] === strtoupper($method) && $this->matchPath($route['path'], $uri, $params)) {
                return call_user_func($route['handler'], $params);
            }
        }
        
        $this->sendJsonResponse(['error' => 'Not Found'], 404);
    }

    private function matchPath($routePath, $uri, &$params) {
        $routePath = rtrim($routePath, '/');
        
        if ($routePath === $uri) {
            return true;
        }

        $routePattern = preg_replace('/\{([^}]+)\}/', '([^/]+)', $routePath);
        $routePattern = '#^' . $routePattern . '$#';
        
        if (preg_match($routePattern, $uri, $matches)) {
            array_shift($matches);
            
            $paramNames = [];
            preg_match_all('/\{([^}]+)\}/', $routePath, $paramNames);
            $paramNames = $paramNames[1];
            
            $params = array_combine($paramNames, $matches);
            return true;
        }
        
        return false;
    }

    public static function sendJsonResponse($data, $statusCode = 200) {
        header('Content-Type: application/json');
        http_response_code($statusCode);
        echo json_encode($data, JSON_PRETTY_PRINT);
        exit;
    }

    public static function getRequestData() {
        $input = file_get_contents('php://input');
        return json_decode($input, true) ?? [];
    }
}
