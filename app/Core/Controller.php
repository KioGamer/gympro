<?php

namespace App\Core;

/**
 * Controlador base — heredado por todos los controladores.
 */
abstract class Controller
{
    /**
     * Renderiza una vista con layout.
     */
    protected function view(string $viewPath, array $data = [], string $layout = 'main'): void
    {
        extract($data);
        $viewFile = __DIR__ . '/../Views/' . str_replace('.', '/', $viewPath) . '.php';

        if (!file_exists($viewFile)) {
            http_response_code(500);
            die("Vista no encontrada: {$viewPath}");
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        $layoutFile = __DIR__ . '/../Views/layouts/' . $layout . '.php';
        if (file_exists($layoutFile)) {
            require $layoutFile;
        } else {
            echo $content;
        }
    }

    /**
     * Renderiza una vista parcial sin layout.
     */
    protected function partial(string $viewPath, array $data = []): void
    {
        extract($data);
        $viewFile = __DIR__ . '/../Views/' . str_replace('.', '/', $viewPath) . '.php';
        if (file_exists($viewFile)) {
            require $viewFile;
        }
    }

    /**
     * Respuesta JSON.
     */
    protected function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Redirección.
     */
    protected function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }

    /**
     * Obtiene datos POST con saneamiento básico.
     */
    protected function input(string $key, mixed $default = null): mixed
    {
        return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
    }

    /**
     * Obtiene parámetro GET.
     */
    protected function query(string $key, mixed $default = null): mixed
    {
        return isset($_GET[$key]) ? trim($_GET[$key]) : $default;
    }

    /**
     * Valida token CSRF en POST.
     */
    protected function validateCsrf(): void
    {
        $token = $this->input('_csrf_token', '');
        if (!Session::validateCsrf($token)) {
            http_response_code(403);
            die('Token CSRF inválido. Recargue la página e intente de nuevo.');
        }
    }

    /**
     * Filtra resultados por empresa_id y sede_id del usuario autenticado.
     * Devuelve las condiciones WHERE y parámetros para multi-tenancy.
     */
    protected function tenantScope(): array
    {
        $conditions = [];
        $params     = [];

        if (!Auth::isSuperAdmin()) {
            $conditions[] = 'empresa_id = :empresa_id';
            $params['empresa_id'] = Auth::empresaId();

            if (Auth::isGerente() || Auth::rol() === 'ventas') {
                $conditions[] = 'sede_id = :sede_id';
                $params['sede_id'] = Auth::sedeId();
            }
        }

        return [
            'where'  => $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '',
            'params' => $params,
        ];
    }
}
