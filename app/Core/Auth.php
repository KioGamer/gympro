<?php

namespace App\Core;

/**
 * Autenticación y autorización.
 * Protección contra fuerza bruta: bloqueo tras 3 intentos por 15 min.
 */
class Auth
{
    /**
     * Intenta autenticar al usuario.
     * @return object|false  Objeto usuario o false si falla.
     */
    public static function attempt(string $email, string $password): object|false
    {
        $db = Database::getInstance();
        $appConfig = require __DIR__ . '/../../config/app.php';
        $maxAttempts = $appConfig['security']['max_login_attempts'];
        $lockoutMin  = $appConfig['security']['lockout_minutes'];

        $user = $db->fetch(
            "SELECT u.*, r.nombre AS rol_nombre, r.nivel AS rol_nivel
             FROM usuarios u
             JOIN roles r ON u.rol_id = r.id
             WHERE u.email = :email",
            ['email' => $email]
        );

        if (!$user) {
            return false;
        }

        // Verificar bloqueo
        if ($user->lock_until && strtotime($user->lock_until) > time()) {
            return false;
        }

        // Verificar contraseña
        if (!password_verify($password, $user->password_hash)) {
            $attempts = $user->login_attempts + 1;

            if ($attempts >= $maxAttempts) {
                $db->execute(
                    "UPDATE usuarios SET login_attempts = :attempts, lock_until = DATE_ADD(NOW(), INTERVAL :minutes MINUTE) WHERE id = :id",
                    ['attempts' => $attempts, 'minutes' => $lockoutMin, 'id' => $user->id]
                );
            } else {
                $db->execute(
                    "UPDATE usuarios SET login_attempts = :attempts WHERE id = :id",
                    ['attempts' => $attempts, 'id' => $user->id]
                );
            }

            return false;
        }

        if (!$user->activo) {
            return false;
        }

        // Login exitoso — resetear intentos
        $db->execute(
            "UPDATE usuarios SET login_attempts = 0, lock_until = NULL, last_login = NOW() WHERE id = :id",
            ['id' => $user->id]
        );

        // Guardar en sesión
        Session::regenerate();
        Session::set('user_id',    $user->id);
        Session::set('empresa_id', $user->empresa_id);
        Session::set('sede_id',    $user->sede_id);
        Session::set('rol',        $user->rol_nombre);
        Session::set('rol_nivel',  $user->rol_nivel);
        Session::set('nombre',     $user->nombre . ' ' . $user->apellido);

        // Auditoría
        AuditLog::log('login', 'usuarios', $user->id);

        return $user;
    }

    public static function logout(): void
    {
        $userId = Session::get('user_id');
        if ($userId) {
            AuditLog::log('logout', 'usuarios', $userId);
        }
        Session::destroy();
    }

    public static function check(): bool
    {
        return Session::has('user_id');
    }

    public static function user(): ?object
    {
        if (!self::check()) {
            return null;
        }

        $db = Database::getInstance();
        return $db->fetch(
            "SELECT u.*, r.nombre AS rol_nombre, r.nivel AS rol_nivel
             FROM usuarios u
             JOIN roles r ON u.rol_id = r.id
             WHERE u.id = :id",
            ['id' => Session::get('user_id')]
        );
    }

    public static function id(): ?int
    {
        return Session::get('user_id');
    }

    public static function empresaId(): ?int
    {
        return Session::get('empresa_id');
    }

    public static function sedeId(): ?int
    {
        return Session::get('sede_id');
    }

    public static function rol(): ?string
    {
        return Session::get('rol');
    }

    public static function rolNivel(): ?int
    {
        return Session::get('rol_nivel');
    }

    /**
     * Verifica si el usuario tiene el nivel mínimo requerido.
     * 1=SuperAdmin, 2=Dueño, 3=Gerente, 4=Ventas
     */
    public static function hasMinLevel(int $level): bool
    {
        $userLevel = self::rolNivel();
        return $userLevel !== null && $userLevel <= $level;
    }

    public static function isSuperAdmin(): bool
    {
        return self::rol() === 'superadmin';
    }

    public static function isDueno(): bool
    {
        return self::rol() === 'dueno';
    }

    public static function isGerente(): bool
    {
        return self::rol() === 'gerente';
    }

    /**
     * Redirige si no está autenticado.
     */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            Session::flash('error', 'Debe iniciar sesión para acceder.');
            header('Location: /login');
            exit;
        }
    }

    /**
     * Redirige si no tiene el nivel mínimo.
     */
    public static function requireLevel(int $level): void
    {
        self::requireLogin();
        if (!self::hasMinLevel($level)) {
            http_response_code(403);
            require __DIR__ . '/../Views/errors/403.php';
            exit;
        }
    }
}
