<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Session;

class ComboController extends Controller
{
    public function index(): void
    {
        Auth::requireLevel(2);

        $db = Database::getInstance();

        if (Auth::isSuperAdmin()) {
            $combos = $db->fetchAll(
                "SELECT co.*, e.nombre AS empresa_nombre, m.nombre AS membresia_nombre
                 FROM combos_ofertas co
                 JOIN empresas e ON co.empresa_id = e.id
                 LEFT JOIN membresias m ON co.membresia_id = m.id
                 ORDER BY co.id DESC"
            );
        } else {
            $combos = $db->fetchAll(
                "SELECT co.*, m.nombre AS membresia_nombre
                 FROM combos_ofertas co
                 LEFT JOIN membresias m ON co.membresia_id = m.id
                 WHERE co.empresa_id = :eid ORDER BY co.id DESC",
                ['eid' => Auth::empresaId()]
            );
        }

        $this->view('combos.index', ['title' => 'Combos y Ofertas', 'combos' => $combos]);
    }

    public function crear(): void
    {
        Auth::requireLevel(2);

        $db = Database::getInstance();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $empresaId = Auth::isSuperAdmin() ? (int)$this->input('empresa_id') : Auth::empresaId();

            $data = [
                'empresa_id'      => $empresaId,
                'nombre'          => $this->input('nombre'),
                'descripcion'     => $this->input('descripcion'),
                'tipo'            => $this->input('tipo', 'porcentaje'),
                'valor_descuento' => (float)$this->input('valor_descuento', 0),
                'min_personas'    => (int)$this->input('min_personas', 1),
                'membresia_id'    => $this->input('membresia_id') ?: null,
                'fecha_inicio'    => $this->input('fecha_inicio') ?: null,
                'fecha_fin'       => $this->input('fecha_fin') ?: null,
            ];

            if (!$data['nombre']) {
                Session::flash('error', 'El nombre es obligatorio.');
                $this->redirect('/combos/crear');
                return;
            }

            $columns = implode(', ', array_map(fn($c) => "`{$c}`", array_keys($data)));
            $placeholders = implode(', ', array_map(fn($c) => ":{$c}", array_keys($data)));
            $db->execute("INSERT INTO combos_ofertas ({$columns}) VALUES ({$placeholders})", $data);

            Session::flash('success', 'Combo/Oferta creado exitosamente.');
            $this->redirect('/combos');
            return;
        }

        $membresias = Auth::isSuperAdmin()
            ? $db->fetchAll("SELECT m.id, m.nombre, e.nombre AS empresa_nombre FROM membresias m JOIN empresas e ON m.empresa_id = e.id WHERE m.activa = 1 ORDER BY e.nombre, m.nombre")
            : $db->fetchAll("SELECT id, nombre FROM membresias WHERE empresa_id = :eid AND activa = 1", ['eid' => Auth::empresaId()]);

        $empresas = [];
        if (Auth::isSuperAdmin()) {
            $empresas = $db->fetchAll("SELECT id, nombre FROM empresas WHERE activa = 1 ORDER BY nombre");
        }

        $csrf = Session::generateCsrf();
        $this->view('combos.crear', ['title' => 'Nuevo Combo/Oferta', 'csrf' => $csrf, 'membresias' => $membresias, 'empresas' => $empresas]);
    }

    public function editar(int $id): void
    {
        Auth::requireLevel(2);

        $db = Database::getInstance();
        $combo = $db->fetch("SELECT * FROM combos_ofertas WHERE id = :id", ['id' => $id]);

        if (!$combo || (!Auth::isSuperAdmin() && $combo->empresa_id != Auth::empresaId())) {
            Session::flash('error', 'Combo no encontrado.');
            $this->redirect('/combos');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $data = [
                'nombre'          => $this->input('nombre'),
                'descripcion'     => $this->input('descripcion'),
                'tipo'            => $this->input('tipo'),
                'valor_descuento' => (float)$this->input('valor_descuento', 0),
                'min_personas'    => (int)$this->input('min_personas', 1),
                'membresia_id'    => $this->input('membresia_id') ?: null,
                'fecha_inicio'    => $this->input('fecha_inicio') ?: null,
                'fecha_fin'       => $this->input('fecha_fin') ?: null,
                'activo'          => (int)$this->input('activo', 1),
            ];

            $sets = implode(', ', array_map(fn($c) => "`{$c}` = :{$c}", array_keys($data)));
            $data['_id'] = $id;
            $db->execute("UPDATE combos_ofertas SET {$sets} WHERE id = :_id", $data);

            Session::flash('success', 'Combo/Oferta actualizado.');
            $this->redirect('/combos');
            return;
        }

        $membresias = Auth::isSuperAdmin()
            ? $db->fetchAll("SELECT id, nombre FROM membresias WHERE activa = 1 ORDER BY nombre")
            : $db->fetchAll("SELECT id, nombre FROM membresias WHERE empresa_id = :eid AND activa = 1", ['eid' => Auth::empresaId()]);

        $csrf = Session::generateCsrf();
        $this->view('combos.editar', ['title' => 'Editar Combo/Oferta', 'combo' => $combo, 'membresias' => $membresias, 'csrf' => $csrf]);
    }

    public function eliminar(int $id): void
    {
        Auth::requireLevel(2);
        $this->validateCsrf();

        $db = Database::getInstance();
        $combo = $db->fetch("SELECT empresa_id FROM combos_ofertas WHERE id = :id", ['id' => $id]);

        if ($combo && (Auth::isSuperAdmin() || $combo->empresa_id == Auth::empresaId())) {
            $db->execute("DELETE FROM combos_ofertas WHERE id = :id", ['id' => $id]);
            Session::flash('success', 'Combo eliminado.');
        }

        $this->redirect('/combos');
    }
}
