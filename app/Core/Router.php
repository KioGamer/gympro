<?php

namespace App\Core;

/**
 * Front Controller Router — URLs amigables.
 * Mapea /controlador/accion/parametros a clases Controller.
 */
class Router
{
    private array $routes = [];
    private string $basePath;

    public function __construct(string $basePath = '')
    {
        $this->basePath = rtrim($basePath, '/');
    }

    public function get(string $pattern, string $handler): self
    {
        return $this->addRoute('GET', $pattern, $handler);
    }

    public function post(string $pattern, string $handler): self
    {
        return $this->addRoute('POST', $pattern, $handler);
    }

    public function any(string $pattern, string $handler): self
    {
        $this->addRoute('GET', $pattern, $handler);
        return $this->addRoute('POST', $pattern, $handler);
    }

    private function addRoute(string $method, string $pattern, string $handler): self
    {
        $this->routes[] = [
            'method'  => $method,
            'pattern' => $this->basePath . $pattern,
            'handler' => $handler,
        ];
        return $this;
    }

    /**
     * Resuelve la URI actual contra las rutas registradas.
     */
    public function dispatch(string $uri, string $method): void
    {
        $uri    = '/' . trim(parse_url($uri, PHP_URL_PATH), '/');
        $method = strtoupper($method);

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            $regex = $this->patternToRegex($route['pattern']);

            if (preg_match($regex, $uri, $matches)) {
                array_shift($matches);
                $this->callHandler($route['handler'], $matches);
                return;
            }
        }

        http_response_code(404);
        require __DIR__ . '/../Views/errors/404.php';
    }

    /**
     * Convierte patrón de ruta a regex.
     * {id} => (\d+),  {slug} => ([a-zA-Z0-9_-]+),  {any} => (.+)
     */
    private function patternToRegex(string $pattern): string
    {
        $regex = preg_replace('/\{id\}/', '(\d+)', $pattern);
        $regex = preg_replace('/\{slug\}/', '([a-zA-Z0-9_-]+)', $regex);
        $regex = preg_replace('/\{any\}/', '(.+)', $regex);
        return '#^' . $regex . '$#';
    }

    /**
     * Llama al controlador@método con los parámetros capturados.
     */
    private function callHandler(string $handler, array $params): void
    {
        [$controllerName, $method] = explode('@', $handler);
        $controllerClass = "App\\Controllers\\{$controllerName}";

        if (!class_exists($controllerClass)) {
            http_response_code(500);
            die("Controller {$controllerClass} no encontrado.");
        }

        $controller = new $controllerClass();

        if (!method_exists($controller, $method)) {
            http_response_code(500);
            die("Método {$method} no existe en {$controllerClass}.");
        }

        call_user_func_array([$controller, $method], $params);
    }
}
