<?php

namespace App\Router;

class Router
{
    private array $routes = [];

    public function get(string $path, array $handler): self
    {
        $this->routes['GET'][$path] = $handler;
        return $this;
    }

    public function post(string $path, array $handler): self
    {
        $this->routes['POST'][$path] = $handler;
        return $this;
    }

    public function resolve(string $method, string $uri): void
    {
        $uri = '/' . trim(parse_url($uri, PHP_URL_PATH), '/');
        $method = strtoupper($method);

        // Exact match first
        if (isset($this->routes[$method][$uri])) {
            $this->call($this->routes[$method][$uri]);
            return;
        }

        // Pattern match (e.g. /films/{id})
        foreach ($this->routes[$method] ?? [] as $route => $handler) {
            $pattern = preg_replace('#\{[a-zA-Z_]+\}#', '([^/]+)', $route);
            if (preg_match('#^' . $pattern . '$#', $uri, $matches)) {
                array_shift($matches);
                $this->call($handler, $matches);
                return;
            }
        }

        // Default: 404
        http_response_code(404);
        echo '<div class="container" style="padding:60px 0;text-align:center;">
                <h1 style="font-size:3rem;margin-bottom:12px;">404</h1>
                <p style="color:var(--text-secondary);">Page not found.</p>
                <a href="/" class="btn btn-primary" style="margin-top:20px;">← Home</a>
              </div>';
    }

    private function call(array $handler, array $params = []): void
    {
        [$controllerClass, $method] = $handler;
        $controller = new $controllerClass();
        call_user_func_array([$controller, $method], $params);
    }
}
