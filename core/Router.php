<?php
declare(strict_types=1);

class Router
{
    private array $routes = [];
    private string $basePath = '';

    public function setBasePath(string $basePath): void
    {
        $this->basePath = rtrim(str_replace('\\', '/', $basePath), '/');
    }

    public function get(string $path, callable $callback): void
    {
        $this->routes['GET'][$this->normalizePath($path)] = $callback;
    }

    public function post(string $path, callable $callback): void
    {
        $this->routes['POST'][$this->normalizePath($path)] = $callback;
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';

        $uri = $this->normalizePath($uri);

        if ($this->basePath !== '' && strpos($uri, $this->basePath) === 0) {
            $uri = substr($uri, strlen($this->basePath));
            $uri = $this->normalizePath($uri);
        }

        $routes = $this->routes[$method] ?? [];

        foreach ($routes as $route => $callback) {
            $pattern = $this->routeToRegex($route);

            if (preg_match($pattern, $uri, $matches)) {
                $params = [];
                foreach ($matches as $k => $v) {
                    if (is_string($k)) $params[$k] = $v;
                }
                call_user_func_array($callback, $params);
                return;
            }
        }

        http_response_code(404);
        echo "404 - Page non trouvée";
    }

    private function normalizePath(string $path): string
    {
        $path = str_replace('\\', '/', $path);
        $path = rtrim($path, '/');
        if ($path === '') return '/';
        if ($path[0] !== '/') $path = '/' . $path;
        return $path;
    }

    private function routeToRegex(string $route): string
    {
        $route = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $route);
        return '#^' . $route . '$#';
    }
}