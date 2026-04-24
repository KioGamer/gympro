<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;

class InstallerController extends Controller
{
    public function index(): void
    {
        if ($this->superAdminExists()) {
            $this->redirect('/login');
            return;
        }

        $error = Session::getFlash('error');
        $success = Session::getFlash('success');

        $this->view('installer.index', compact('error', 'success'), 'installer');
    }

    public function save(): void
    {
        if ($this->superAdminExists()) {
            $this->redirect('/login');
            return;
        }

        $nombre   = $this->input('nombre');
        $apellido = $this->input('apellido');
        $email    = $this->input('email');
        $password = $this->input('password');
        $confirm  = $this->input('password_confirm');

        // Validación
        if (!$nombre || !$apellido || !$email || !$password) {
            Session::flash('error', 'Todos los campos son obligatorios.');
            $this->redirect('/installer');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::flash('error', 'Email no válido.');
            $this->redirect('/installer');
            return;
        }

        if (strlen($password) < 8) {
            Session::flash('error', 'La contraseña debe tener al menos 8 caracteres.');
            $this->redirect('/installer');
            return;
        }

        if ($password !== $confirm) {
            Session::flash('error', 'Las contraseñas no coinciden.');
            $this->redirect('/installer');
            return;
        }

        try {
            $db = Database::getInstance();

            // Ejecutar schema si las tablas no existen
            $tables = $db->fetchAll("SHOW TABLES");
            if (empty($tables)) {
                $schemaFile = __DIR__ . '/../../database/schema.sql';
                if (file_exists($schemaFile)) {
                    $db->getConnection()->exec(file_get_contents($schemaFile));
                }
            }

            // Obtener rol SuperAdmin
            $rol = $db->fetch("SELECT id FROM roles WHERE nombre = 'superadmin'");
            if (!$rol) {
                Session::flash('error', 'Error: rol superadmin no encontrado. Verifique el schema.');
                $this->redirect('/installer');
                return;
            }

            // Crear SuperAdmin
            $db->execute(
                "INSERT INTO usuarios (nombre, apellido, email, password_hash, rol_id, activo)
                 VALUES (:nombre, :apellido, :email, :password_hash, :rol_id, 1)",
                [
                    'nombre'        => $nombre,
                    'apellido'      => $apellido,
                    'email'         => $email,
                    'password_hash' => password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]),
                    'rol_id'        => $rol->id,
                ]
            );

            Session::flash('success', 'SuperAdmin creado exitosamente. Ya puede iniciar sesión.');
            $this->redirect('/login');
        } catch (\PDOException $e) {
            Session::flash('error', 'Error de base de datos: ' . $e->getMessage());
            $this->redirect('/installer');
        }
    }

    private function superAdminExists(): bool
    {
        try {
            $db = Database::getInstance();
            $result = $db->fetch(
                "SELECT COUNT(*) AS total FROM usuarios u JOIN roles r ON u.rol_id = r.id WHERE r.nombre = 'superadmin'"
            );
            return $result && $result->total > 0;
        } catch (\PDOException) {
            return false;
        }
    }
}
