<?php

declare(strict_types=1);

namespace FinTrack\Core;

use RuntimeException;

final class Router
{
    /** @var array<int, array{method: string, pattern: string, handler: callable}> */
    private array $routes = [];

    public function add(string $method, string $pattern, callable $handler): void
    {
        $this->routes[] = [
            'method'  => strtoupper($method),
            'pattern' => rtrim($pattern, '/') ?: '/',
            'handler' => $handler,
        ];
    }

    public function dispatch(string $method, string $uri): string
    {
        $uri = rtrim($uri, '/') ?: '/';

        foreach ($this->routes as $route) {
            if ($route['method'] !== strtoupper($method)) {
                continue;
            }

            $regex = '#^' . preg_replace_callback(
                '/\{([\w]+)\}/',
                static fn (array $m): string => '(?P<' . $m[1] . '>[^/]+)',
                $route['pattern']
            ) . '$#';

            if (preg_match($regex, $uri, $matches) !== 1) {
                continue;
            }

            unset($matches[0]);

            $response = ($route['handler'])($matches);

            return is_string($response) ? $response : '';
        }

        throw new RuntimeException('No route matched ' . strtoupper($method) . ' ' . $uri);
    }
}
