<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Session;

class MembresiaController extends Controller
{
    public function index(): void
    {
        Auth::requireLevel(2);

        $db = Database::getInstance();

        if (Auth::isSuperAdmin()) {
            $membresias = $db->fetchAll(
                "SELECT m.*, e.nombre AS empresa_nombre FROM membresias m JOIN empresas e ON m.empresa_id = e.id ORDER BY m.id DESC"
            );
        } else {
            $membresias = $db->fetchAll(
                "SELECT * FROM membresias WHERE empresa_id = :eid ORDER BY id DESC",
                ['eid' => Auth::empresaId()]
            );
        }

        $this->view('membresias.index', ['title' => 'Membresías', 'membresias' => $membresias]);
    }

    public function crear(): void
    {
        Auth::requireLevel(2);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $empresaId = Auth::isSuperAdmin() ? (int)$this->input('empresa_id') : Auth::empresaId();

            $data = [
                'empresa_id'    => $empresaId,
                'nombre'        => $this->input('nombre'),
                'descripcion'   => $this->input('descripcion'),
                'duracion_dias' => (int)$this->input('duracion_dias', 30),
                'precio'        => (float)$this->input('precio', 0),
                'moneda'        => $this->input('moneda', 'HNL'),
            ];

            if (!$data['nombre'] || !$data['precio']) {
                Session::flash('error', 'Nombre y precio son obligatorios.');
                $this->redirect('/membresias/crear');
                return;
            }

            $db = Database::getInstance();
            $columns = implode(', ', array_map(fn($c) => "`{$c}`", array_keys($data)));
            $placeholders = implode(', ', array_map(fn($c) => ":{$c}", array_keys($data)));
            $db->execute("INSERT INTO membresias ({$columns}) VALUES ({$placeholders})", $data);

            Session::flash('success', 'Membresía creada exitosamente.');
            $this->redirect('/membresias');
            return;
        }

        $empresas = [];
        if (Auth::isSuperAdmin()) {
            $db = Database::getInstance();
            $empresas = $db->fetchAll("SELECT id, nombre FROM empresas WHERE activa = 1 ORDER BY nombre");
        }

        $csrf = Session::generateCsrf();
        $this->view('membresias.crear', ['title' => 'Nueva Membresía', 'csrf' => $csrf, 'empresas' => $empresas]);
    }

    public function editar(int $id): void
    {
        Auth::requireLevel(2);

        $db = Database::getInstance();
        $membresia = $db->fetch("SELECT * FROM membresias WHERE id = :id", ['id' => $id]);

        if (!$membresia || (!Auth::isSuperAdmin() && $membresia->empresa_id != Auth::empresaId())) {
            Session::flash('error', 'Membresía no encontrada.');
            $this->redirect('/membresias');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $data = [
                'nombre'        => $this->input('nombre'),
                'descripcion'   => $this->input('descripcion'),
                'duracion_dias' => (int)$this->input('duracion_dias', 30),
                'precio'        => (float)$this->input('precio', 0),
                'activa'        => (int)$this->input('activa', 1),
            ];

            $sets = implode(', ', array_map(fn($c) => "`{$c}` = :{$c}", array_keys($data)));
            $data['_id'] = $id;
            $db->execute("UPDATE membresias SET {$sets} WHERE id = :_id", $data);

            Session::flash('success', 'Membresía actualizada.');
            $this->redirect('/membresias');
            return;
        }

        $csrf = Session::generateCsrf();
        $this->view('membresias.editar', ['title' => 'Editar Membresía', 'membresia' => $membresia, 'csrf' => $csrf]);
    }

    public function eliminar(int $id): void
    {
        Auth::requireLevel(2);
        $this->validateCsrf();

        $db = Database::getInstance();
        $membresia = $db->fetch("SELECT empresa_id FROM membresias WHERE id = :id", ['id' => $id]);

        if ($membresia && (Auth::isSuperAdmin() || $membresia->empresa_id == Auth::empresaId())) {
            $db->execute("DELETE FROM membresias WHERE id = :id", ['id' => $id]);
            Session::flash('success', 'Membresía eliminada.');
        }

        $this->redirect('/membresias');
    }
}
