<?php

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, array $handler, ?callable $middleware = null): void
    {
        $this->routes[] = ['GET', $path, $handler, $middleware];
    }

    public function post(string $path, array $handler, ?callable $middleware = null): void
    {
        $this->routes[] = ['POST', $path, $handler, $middleware];
    }

    public function dispatch(string $method, string $uri): void
    {
        foreach ($this->routes as [$routeMethod, $path, $handler, $middleware]) {
            if ($routeMethod !== $method) continue;

            $pattern = preg_replace('/\{(\w+)\}/', '(?P<$1>[^/]+)', $path);
            if (!preg_match("#^{$pattern}$#", $uri, $matches)) continue;

            if ($middleware !== null) {
                $middleware();
            }

            $params = array_values(array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY));
            [$class, $action] = $handler;
            (new $class())->$action(...$params);
            return;
        }

        http_response_code(404);
        echo '<h1 style="font-family:sans-serif">404 — Page introuvable</h1>';
    }
}
