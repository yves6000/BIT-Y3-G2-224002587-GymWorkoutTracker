<?php
declare(strict_types=1);

/**
 * Lightweight Front-Controller Router
 */
final class Router
{
    /** @var array<string, array<string, callable|array>> */
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    public function get(string $path, callable|array $handler): void
    {
        $this->routes['GET'][$this->normalize($path)] = $handler;
    }

    public function post(string $path, callable|array $handler): void
    {
        $this->routes['POST'][$this->normalize($path)] = $handler;
    }

    public function dispatch(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $path = $this->normalize(current_route_path());

        if (!isset($this->routes[$method][$path])) {
            http_response_code(404);
            View::render('errors/404', [
                'pageTitle' => 'Page Not Found',
            ], 'app');
            return;
        }

        $handler = $this->routes[$method][$path];

        if (is_array($handler) && count($handler) === 2) {
            [$controllerClass, $action] = $handler;
            $controller = new $controllerClass();
            $controller->$action();
            return;
        }

        call_user_func($handler);
    }

    private function normalize(string $path): string
    {
        $clean = '/' . trim($path, '/');
        return $clean === '//' ? '/' : $clean;
    }
}
