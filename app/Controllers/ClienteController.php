<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Session;

class ClienteController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $search = $this->query('q', '');

        if (Auth::isSuperAdmin()) {
            if ($search) {
                $clientes = $db->fetchAll(
                    "SELECT c.*, e.nombre AS empresa_nombre, s.nombre AS sede_nombre
                     FROM clientes c
                     JOIN empresas e ON c.empresa_id = e.id
                     JOIN sedes s ON c.sede_registro_id = s.id
                     WHERE c.nombre LIKE :q OR c.apellido LIKE :q OR c.identidad LIKE :q
                     ORDER BY c.id DESC LIMIT 100",
                    ['q' => "%{$search}%"]
                );
            } else {
                $clientes = $db->fetchAll(
                    "SELECT c.*, e.nombre AS empresa_nombre, s.nombre AS sede_nombre
                     FROM clientes c
                     JOIN empresas e ON c.empresa_id = e.id
                     JOIN sedes s ON c.sede_registro_id = s.id
                     ORDER BY c.id DESC LIMIT 100"
                );
            }
        } else {
            $params = ['eid' => Auth::empresaId()];
            $searchClause = '';

            if ($search) {
                $searchClause = 'AND (c.nombre LIKE :q OR c.apellido LIKE :q OR c.identidad LIKE :q)';
                $params['q'] = "%{$search}%";
            }

            $clientes = $db->fetchAll(
                "SELECT c.*, s.nombre AS sede_nombre
                 FROM clientes c
                 JOIN sedes s ON c.sede_registro_id = s.id
                 WHERE c.empresa_id = :eid {$searchClause}
                 ORDER BY c.id DESC LIMIT 100",
                $params
            );
        }

        $this->view('clientes.index', ['title' => 'Clientes', 'clientes' => $clientes, 'search' => $search]);
    }

    public function crear(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $empresaId = Auth::isSuperAdmin() ? (int)$this->input('empresa_id') : Auth::empresaId();
            $sedeId    = Auth::sedeId() ?: (int)$this->input('sede_registro_id');

            $data = [
                'empresa_id'       => $empresaId,
                'sede_registro_id' => $sedeId,
                'identidad'        => $this->input('identidad'),
                'nombre'           => $this->input('nombre'),
                'apellido'         => $this->input('apellido'),
                'email'            => $this->input('email'),
                'telefono'         => $this->input('telefono'),
                'fecha_nacimiento' => $this->input('fecha_nacimiento') ?: null,
                'genero'           => $this->input('genero') ?: null,
                'direccion'        => $this->input('direccion'),
                'contacto_emergencia'  => $this->input('contacto_emergencia'),
                'telefono_emergencia'  => $this->input('telefono_emergencia'),
                'condicion_medica'     => $this->input('condicion_medica'),
            ];

            if (!$data['nombre'] || !$data['apellido']) {
                Session::flash('error', 'Nombre y apellido son obligatorios.');
                $this->redirect('/clientes/crear');
                return;
            }

            $columns = implode(', ', array_map(fn($c) => "`{$c}`", array_keys($data)));
            $placeholders = implode(', ', array_map(fn($c) => ":{$c}", array_keys($data)));
            $db->execute("INSERT INTO clientes ({$columns}) VALUES ({$placeholders})", $data);

            Session::flash('success', 'Cliente registrado exitosamente.');
            $this->redirect('/clientes');
            return;
        }

        $sedes = Auth::isSuperAdmin()
            ? $db->fetchAll("SELECT s.id, s.nombre, e.nombre AS empresa_nombre FROM sedes s JOIN empresas e ON s.empresa_id = e.id WHERE s.activa = 1 ORDER BY e.nombre, s.nombre")
            : $db->fetchAll("SELECT id, nombre FROM sedes WHERE empresa_id = :eid AND activa = 1 ORDER BY nombre", ['eid' => Auth::empresaId()]);

        $csrf = Session::generateCsrf();
        $this->view('clientes.crear', ['title' => 'Nuevo Cliente', 'csrf' => $csrf, 'sedes' => $sedes]);
    }

    public function editar(int $id): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $cliente = $db->fetch("SELECT * FROM clientes WHERE id = :id", ['id' => $id]);

        if (!$cliente || (!Auth::isSuperAdmin() && $cliente->empresa_id != Auth::empresaId())) {
            Session::flash('error', 'Cliente no encontrado.');
            $this->redirect('/clientes');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $data = [
                'identidad'       => $this->input('identidad'),
                'nombre'          => $this->input('nombre'),
                'apellido'        => $this->input('apellido'),
                'email'           => $this->input('email'),
                'telefono'        => $this->input('telefono'),
                'fecha_nacimiento'=> $this->input('fecha_nacimiento') ?: null,
                'genero'          => $this->input('genero') ?: null,
                'direccion'       => $this->input('direccion'),
                'contacto_emergencia'  => $this->input('contacto_emergencia'),
                'telefono_emergencia'  => $this->input('telefono_emergencia'),
                'condicion_medica'     => $this->input('condicion_medica'),
                'activo'          => (int)$this->input('activo', 1),
            ];

            $sets = implode(', ', array_map(fn($c) => "`{$c}` = :{$c}", array_keys($data)));
            $data['_id'] = $id;
            $db->execute("UPDATE clientes SET {$sets} WHERE id = :_id", $data);

            Session::flash('success', 'Cliente actualizado.');
            $this->redirect('/clientes');
            return;
        }

        $csrf = Session::generateCsrf();
        $this->view('clientes.editar', ['title' => 'Editar Cliente', 'cliente' => $cliente, 'csrf' => $csrf]);
    }

    public function perfil(int $id): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $cliente = $db->fetch("SELECT * FROM clientes WHERE id = :id", ['id' => $id]);

        if (!$cliente || (!Auth::isSuperAdmin() && $cliente->empresa_id != Auth::empresaId())) {
            Session::flash('error', 'Cliente no encontrado.');
            $this->redirect('/clientes');
            return;
        }

        $membresias = $db->fetchAll(
            "SELECT cm.*, m.nombre AS membresia_nombre
             FROM clientes_membresias cm
             JOIN membresias m ON cm.membresia_id = m.id
             WHERE cm.cliente_id = :cid ORDER BY cm.fecha_fin DESC",
            ['cid' => $id]
        );

        $asistencias = $db->fetchAll(
            "SELECT a.*, s.nombre AS sede_nombre
             FROM asistencias a
             JOIN sedes s ON a.sede_id = s.id
             WHERE a.cliente_id = :cid ORDER BY a.fecha_hora DESC LIMIT 30",
            ['cid' => $id]
        );

        $this->view('clientes.perfil', [
            'title'       => $cliente->nombre . ' ' . $cliente->apellido,
            'cliente'     => $cliente,
            'membresias'  => $membresias,
            'asistencias' => $asistencias,
        ]);
    }

    public function eliminar(int $id): void
    {
        Auth::requireLevel(3);
        $this->validateCsrf();

        $db = Database::getInstance();
        $cliente = $db->fetch("SELECT empresa_id FROM clientes WHERE id = :id", ['id' => $id]);

        if ($cliente && (Auth::isSuperAdmin() || $cliente->empresa_id == Auth::empresaId())) {
            $db->execute("DELETE FROM clientes WHERE id = :id", ['id' => $id]);
            Session::flash('success', 'Cliente eliminado.');
        }

        $this->redirect('/clientes');
    }
}
