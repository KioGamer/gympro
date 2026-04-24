<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Session;

class FacturacionController extends Controller
{
    public function index(): void
    {
        Auth::requireLevel(2);

        $db = Database::getInstance();

        if (Auth::isSuperAdmin()) {
            $configs = $db->fetchAll(
                "SELECT cf.*, s.nombre AS sede_nombre, e.nombre AS empresa_nombre
                 FROM config_facturacion_cai cf
                 JOIN sedes s ON cf.sede_id = s.id
                 JOIN empresas e ON cf.empresa_id = e.id
                 ORDER BY cf.id DESC"
            );
        } else {
            $params = ['eid' => Auth::empresaId()];
            $sedeFilter = '';
            if (Auth::sedeId()) {
                $sedeFilter = 'AND cf.sede_id = :sid';
                $params['sid'] = Auth::sedeId();
            }

            $configs = $db->fetchAll(
                "SELECT cf.*, s.nombre AS sede_nombre
                 FROM config_facturacion_cai cf
                 JOIN sedes s ON cf.sede_id = s.id
                 WHERE cf.empresa_id = :eid {$sedeFilter}
                 ORDER BY cf.id DESC",
                $params
            );
        }

        $this->view('facturacion.index', ['title' => 'Facturación CAI', 'configs' => $configs]);
    }

    public function crear(): void
    {
        Auth::requireLevel(2);

        $db = Database::getInstance();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $empresaId = Auth::isSuperAdmin() ? (int)$this->input('empresa_id') : Auth::empresaId();
            $sedeId    = Auth::sedeId() ?: (int)$this->input('sede_id');

            $data = [
                'empresa_id'     => $empresaId,
                'sede_id'        => $sedeId,
                'cai'            => $this->input('cai'),
                'rango_inicio'   => $this->input('rango_inicio'),
                'rango_fin'      => $this->input('rango_fin'),
                'numero_actual'  => $this->input('rango_inicio'),
                'fecha_limite'   => $this->input('fecha_limite'),
                'punto_emision'  => $this->input('punto_emision', '001'),
                'tipo_documento' => $this->input('tipo_documento', 'factura'),
            ];

            if (!$data['cai'] || !$data['rango_inicio'] || !$data['rango_fin'] || !$data['fecha_limite']) {
                Session::flash('error', 'Todos los campos CAI son obligatorios.');
                $this->redirect('/facturacion/crear');
                return;
            }

            $columns = implode(', ', array_map(fn($c) => "`{$c}`", array_keys($data)));
            $placeholders = implode(', ', array_map(fn($c) => ":{$c}", array_keys($data)));
            $db->execute("INSERT INTO config_facturacion_cai ({$columns}) VALUES ({$placeholders})", $data);

            Session::flash('success', 'Configuración CAI creada exitosamente.');
            $this->redirect('/facturacion');
            return;
        }

        $sedes = $this->getSedesForForm($db);
        $csrf = Session::generateCsrf();
        $this->view('facturacion.crear', ['title' => 'Nueva Configuración CAI', 'csrf' => $csrf, 'sedes' => $sedes]);
    }

    public function editar(int $id): void
    {
        Auth::requireLevel(2);

        $db = Database::getInstance();
        $config = $db->fetch("SELECT * FROM config_facturacion_cai WHERE id = :id", ['id' => $id]);

        if (!$config || (!Auth::isSuperAdmin() && $config->empresa_id != Auth::empresaId())) {
            Session::flash('error', 'Configuración no encontrada.');
            $this->redirect('/facturacion');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $data = [
                'cai'            => $this->input('cai'),
                'rango_inicio'   => $this->input('rango_inicio'),
                'rango_fin'      => $this->input('rango_fin'),
                'numero_actual'  => $this->input('numero_actual'),
                'fecha_limite'   => $this->input('fecha_limite'),
                'punto_emision'  => $this->input('punto_emision', '001'),
                'tipo_documento' => $this->input('tipo_documento', 'factura'),
                'activo'         => (int)$this->input('activo', 1),
            ];

            $sets = implode(', ', array_map(fn($c) => "`{$c}` = :{$c}", array_keys($data)));
            $data['_id'] = $id;
            $db->execute("UPDATE config_facturacion_cai SET {$sets} WHERE id = :_id", $data);

            Session::flash('success', 'Configuración CAI actualizada.');
            $this->redirect('/facturacion');
            return;
        }

        $csrf = Session::generateCsrf();
        $this->view('facturacion.editar', ['title' => 'Editar CAI', 'config' => $config, 'csrf' => $csrf]);
    }

    private function getSedesForForm(Database $db): array
    {
        if (Auth::isSuperAdmin()) {
            return $db->fetchAll("SELECT s.id, s.nombre, e.nombre AS empresa_nombre FROM sedes s JOIN empresas e ON s.empresa_id = e.id WHERE s.activa = 1 ORDER BY e.nombre, s.nombre");
        }
        if (Auth::isDueno()) {
            return $db->fetchAll("SELECT id, nombre FROM sedes WHERE empresa_id = :eid AND activa = 1 ORDER BY nombre", ['eid' => Auth::empresaId()]);
        }
        return [];
    }
}
