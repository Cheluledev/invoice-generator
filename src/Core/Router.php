<?php

declare(strict_types=1);

namespace App\core;

class Router
{
    private array $routes = [];

    public function get(string $path, callable $handler):void
    {
        $this->addRoute('GET', $path, $handler);
    }

    public function post(string $path, callable $handler):void {
        $this->addRoute('POST', $path, $handler);
    }

    private function addRoute(string $method, string $path, callable $handler)
    { 
        $this->routes[]= [
            'method' => $method,
            'path' => $path,
            'handler' => $handler
        ];
    }

    public function dispatch(string $method, string $requestUri):void 
    {

        $path = (string) parse_url($requestUri, PHP_URL_PATH);
        $path = rtrim($path, '/');
        if ($path ===''){
            $path = '/';
        }

        foreach($this->routes as $route){
            if($route['method'] !== $method) {
                continue;
            }

            $pattern = $this->toRegex($route['path']);
            if(preg_match($pattern, $path, $matches)===1){
                array_shift($matches);
                call_user_func_array($route['handler'], $matches);
                return;
            }
        }
        http_response_code(404);
        echo '404 - Page not found';
    }

    private function toRegex(string $path) : string
    {
        $escaped=preg_replace('#\{[a-zA-Z_]+\}#', '([^/]+)', $path);

        return '#^' . $escaped . '$#';
    }
}