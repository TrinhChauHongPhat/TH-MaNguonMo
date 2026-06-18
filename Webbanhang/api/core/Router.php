<?php
namespace App\Api\Core;

class Router {
    private array $routes = [];

    public function add(string $method, string $path, callable|array $handler, array $middlewares = []): void {
        $pattern = "#^" . preg_replace('/\:([a-zA-Z0-9_]+)/', '(?P<$1>[a-zA-Z0-9_-]+)', $path) . "$#";
        $this->routes[] = compact('method', 'pattern', 'handler', 'middlewares');
    }

    public function dispatch(string $method, string $uri): void {
        // Lấy đường dẫn và loại bỏ prefix /Webbanhang nếu có để match với /api/...
        $uri = parse_url($uri, PHP_URL_PATH);
        $uri = str_replace('/Webbanhang', '', $uri);
        
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
        
        if ($method === 'OPTIONS') { http_response_code(200); exit; }

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && preg_match($route['pattern'], $uri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                
                foreach ($route['middlewares'] as $middleware) {
                    $mwResult = call_user_func($middleware);
                    if ($mwResult !== true) {
                        http_response_code($mwResult['status'] ?? 401);
                        echo json_encode(['error' => $mwResult['message']]); exit;
                    }
                }
                
                is_array($route['handler']) 
                    ? call_user_func_array([new $route['handler'][0](), $route['handler'][1]], [$params])
                    : call_user_func($route['handler'], $params);
                return;
            }
        }
        
        http_response_code(404);
        echo json_encode(['error' => 'Endpoint Not Found', 'uri' => $uri]); exit;
    }
}
