<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Session;

class UsuarioController extends Controller
{
    public function index(): void
    {
        Auth::requireLevel(2);

        $db = Database::getInstance();

        if (Auth::isSuperAdmin()) {
            $usuarios = $db->fetchAll(
                "SELECT u.*, r.nombre AS rol_nombre, e.nombre AS empresa_nombre, s.nombre AS sede_nombre
                 FROM usuarios u
                 JOIN roles r ON u.rol_id = r.id
                 LEFT JOIN empresas e ON u.empresa_id = e.id
                 LEFT JOIN sedes s ON u.sede_id = s.id
                 ORDER BY u.id DESC"
            );
        } else {
            $usuarios = $db->fetchAll(
                "SELECT u.*, r.nombre AS rol_nombre, s.nombre AS sede_nombre
                 FROM usuarios u
                 JOIN roles r ON u.rol_id = r.id
                 LEFT JOIN sedes s ON u.sede_id = s.id
                 WHERE u.empresa_id = :eid
                 ORDER BY u.id DESC",
                ['eid' => Auth::empresaId()]
            );
        }

        $this->view('usuarios.index', ['title' => 'Usuarios', 'usuarios' => $usuarios]);
    }

    public function crear(): void
    {
        Auth::requireLevel(2);

        $db = Database::getInstance();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $email    = $this->input('email');
            $password = $this->input('password');

            // Verificar email único
            $exists = $db->fetch("SELECT id FROM usuarios WHERE email = :email", ['email' => $email]);
            if ($exists) {
                Session::flash('error', 'El email ya está registrado.');
                $this->redirect('/usuarios/crear');
                return;
            }

            $empresaId = Auth::isSuperAdmin() ? (int)$this->input('empresa_id') : Auth::empresaId();
            $rolId     = (int)$this->input('rol_id');

            // Verificar que el rol asignado sea de nivel inferior
            $rolTarget = $db->fetch("SELECT nivel FROM roles WHERE id = :id", ['id' => $rolId]);
            if ($rolTarget && $rolTarget->nivel <= Auth::rolNivel()) {
                Session::flash('error', 'No puede asignar un rol de igual o mayor jerarquía.');
                $this->redirect('/usuarios/crear');
                return;
            }

            $data = [
                'empresa_id'    => $empresaId ?: null,
                'sede_id'       => $this->input('sede_id') ?: null,
                'rol_id'        => $rolId,
                'nombre'        => $this->input('nombre'),
                'apellido'      => $this->input('apellido'),
                'email'         => $email,
                'password_hash' => password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]),
                'telefono'      => $this->input('telefono'),
            ];

            $db->execute(
                "INSERT INTO usuarios (empresa_id, sede_id, rol_id, nombre, apellido, email, password_hash, telefono)
                 VALUES (:empresa_id, :sede_id, :rol_id, :nombre, :apellido, :email, :password_hash, :telefono)",
                $data
            );

            Session::flash('success', 'Usuario creado exitosamente.');
            $this->redirect('/usuarios');
            return;
        }

        // Datos para el formulario
        $roles = $db->fetchAll("SELECT * FROM roles WHERE nivel > :nivel ORDER BY nivel", ['nivel' => Auth::rolNivel()]);

        $empresas = [];
        $sedes    = [];

        if (Auth::isSuperAdmin()) {
            $empresas = $db->fetchAll("SELECT id, nombre FROM empresas WHERE activa = 1 ORDER BY nombre");
            $sedes    = $db->fetchAll("SELECT id, nombre, empresa_id FROM sedes WHERE activa = 1 ORDER BY nombre");
        } else {
            $sedes = $db->fetchAll(
                "SELECT id, nombre FROM sedes WHERE empresa_id = :eid AND activa = 1 ORDER BY nombre",
                ['eid' => Auth::empresaId()]
            );
        }

        $csrf = Session::generateCsrf();
        $this->view('usuarios.crear', compact('roles', 'empresas', 'sedes', 'csrf') + ['title' => 'Nuevo Usuario']);
    }

    public function editar(int $id): void
    {
        Auth::requireLevel(2);

        $db = Database::getInstance();
        $usuario = $db->fetch(
            "SELECT u.*, r.nivel AS rol_nivel FROM usuarios u JOIN roles r ON u.rol_id = r.id WHERE u.id = :id",
            ['id' => $id]
        );

        if (!$usuario || (!Auth::isSuperAdmin() && $usuario->empresa_id != Auth::empresaId())) {
            Session::flash('error', 'Usuario no encontrado.');
            $this->redirect('/usuarios');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $data = [
                'nombre'   => $this->input('nombre'),
                'apellido' => $this->input('apellido'),
                'telefono' => $this->input('telefono'),
                'activo'   => (int)$this->input('activo', 1),
            ];

            if ($this->input('sede_id')) {
                $data['sede_id'] = (int)$this->input('sede_id');
            }

            $password = $this->input('password');
            if ($password && strlen($password) >= 8) {
                $data['password_hash'] = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
            }

            $sets = implode(', ', array_map(fn($c) => "`{$c}` = :{$c}", array_keys($data)));
            $data['_id'] = $id;
            $db->execute("UPDATE usuarios SET {$sets} WHERE id = :_id", $data);

            Session::flash('success', 'Usuario actualizado.');
            $this->redirect('/usuarios');
            return;
        }

        $roles = $db->fetchAll("SELECT * FROM roles WHERE nivel > :nivel ORDER BY nivel", ['nivel' => Auth::rolNivel()]);
        $sedes = Auth::isSuperAdmin()
            ? $db->fetchAll("SELECT id, nombre FROM sedes WHERE activa = 1 ORDER BY nombre")
            : $db->fetchAll("SELECT id, nombre FROM sedes WHERE empresa_id = :eid AND activa = 1 ORDER BY nombre", ['eid' => Auth::empresaId()]);

        $csrf = Session::generateCsrf();
        $this->view('usuarios.editar', compact('usuario', 'roles', 'sedes', 'csrf') + ['title' => 'Editar Usuario']);
    }

    public function eliminar(int $id): void
    {
        Auth::requireLevel(2);
        $this->validateCsrf();

        $db = Database::getInstance();
        $usuario = $db->fetch("SELECT empresa_id FROM usuarios WHERE id = :id", ['id' => $id]);

        if ($usuario && (Auth::isSuperAdmin() || $usuario->empresa_id == Auth::empresaId())) {
            if ($id != Auth::id()) {
                $db->execute("DELETE FROM usuarios WHERE id = :id", ['id' => $id]);
                Session::flash('success', 'Usuario eliminado.');
            } else {
                Session::flash('error', 'No puede eliminarse a sí mismo.');
            }
        }

        $this->redirect('/usuarios');
    }
}
