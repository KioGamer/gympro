<?php
/**
 * Funciones helper globales para las vistas.
 */

function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function csrf_field(): string
{
    $token = \App\Core\Session::generateCsrf();
    return '<input type="hidden" name="_csrf_token" value="' . e($token) . '">';
}

function old(string $key, string $default = ''): string
{
    return e($_POST[$key] ?? $default);
}

function formatMoney(float $amount, string $currency = 'L.'): string
{
    return $currency . ' ' . number_format($amount, 2);
}

function formatDate(string $date, string $format = 'd/m/Y'): string
{
    return date($format, strtotime($date));
}

function formatDateTime(string $datetime): string
{
    return date('d/m/Y H:i', strtotime($datetime));
}

function activeNav(string $path): string
{
    $current = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    return str_starts_with($current, $path) ? 'active' : '';
}

function badgeEstado(string $estado): string
{
    $map = [
        'activa'     => 'success',
        'activo'     => 'success',
        'completada' => 'success',
        'aprobado'   => 'success',
        'abierta'    => 'info',
        'pendiente'  => 'warning',
        'vencida'    => 'danger',
        'cancelada'  => 'secondary',
        'congelada'  => 'info',
        'anulada'    => 'danger',
        'rechazado'  => 'danger',
        'cerrada'    => 'secondary',
    ];
    $color = $map[$estado] ?? 'secondary';
    return '<span class="badge bg-' . $color . '">' . ucfirst(e($estado)) . '</span>';
}
