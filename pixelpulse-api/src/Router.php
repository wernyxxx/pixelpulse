<?php
declare(strict_types=1);

namespace App;

final class Router
{
    /** @var array<int, array{0:string,1:string,2:callable}> */
    private array $routes = [];

    /** Exemplu de tipar: /api/stiri/{id} */
    public function add(string $method, string $pattern, callable $handler): void
    {
        $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $pattern) . '$#';
        $this->routes[] = [$method, $regex, $handler];
    }

    public function dispatch(string $method, string $path): void
    {
        $path        = '/' . trim($path, '/');
        $pathMatched = false;

        foreach ($this->routes as [$routeMethod, $regex, $handler]) {
            if (preg_match($regex, $path, $matches) !== 1) {
                continue;
            }
            $pathMatched = true;
            if ($routeMethod === $method) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                $handler($params);
                return;
            }
        }

        if ($pathMatched) {
            Response::error('Metoda HTTP nu este permisă pentru această rută', 405);
        }
        Response::error('Ruta nu există', 404);
    }
}
