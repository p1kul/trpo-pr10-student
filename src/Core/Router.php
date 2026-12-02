<?php
namespace App\Core;

final class Router
{
    private array $routes = [];

    public function __construct(private $notFound)
    {
    }

    public function add(string $method, string $path, callable $action): void
    {
        $this->routes[] = [strtoupper($method), $path, $action];
    }

    public function dispatch(string $method, string $path): void
    {
        $allowed = [];
        foreach ($this->routes as [$routeMethod, $routePath, $action]) {
            $parts = explode('/', trim($routePath, '/'));
            $patternParts = [];
            foreach ($parts as $part) {
                $patternParts[] = preg_match('/^\{[a-zA-Z_]+\}$/', $part) ? '([^/]+)' : preg_quote($part, '#');
            }
            $pattern = $routePath === '/' ? '#^/$#' : '#^/' . implode('/', $patternParts) . '$#';
            if (!preg_match($pattern, $path, $matches)) {
                continue;
            }
            if ($routeMethod !== strtoupper($method)) {
                $allowed[] = $routeMethod;
                continue;
            }
            array_shift($matches);
            $action(...$matches);
            return;
        }
        if ($allowed !== []) {
            http_response_code(405);
            header('Allow: ' . implode(', ', array_unique($allowed)));
            View::render('404', ['title' => 'Метод не поддерживается', 'message' => 'Неподдерживаемый метод запроса.'], 405);
            return;
        }
        ($this->notFound)();
    }
}
