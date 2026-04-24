<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Session;
use App\Models\Sede;

class SedeController extends Controller
{
    public function index(): void
    {
        Auth::requireLevel(2); // Dueño o superior

        $model = new Sede();

        if (Auth::isSuperAdmin()) {
            $sedes = $model->all();
        } else {
            $sedes = $model->findByTenant(Auth::empresaId());
        }

        $this->view('sedes.index', [
            'title' => 'Sedes',
            'sedes' => $sedes,
        ]);
    }

    public function crear(): void
    {
        Auth::requireLevel(2);

        $empresaId = Auth::isSuperAdmin() ? (int)$this->input('empresa_id', 0) : Auth::empresaId();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $empresaId = Auth::isSuperAdmin() ? (int)$this->input('empresa_id') : Auth::empresaId();

            // Validar límite de sedes
            $db = Database::getInstance();
            $empresa = $db->fetch("SELECT limite_sedes, sedes_pagadas FROM empresas WHERE id = :id", ['id' => $empresaId]);

            if (!$empresa) {
                Session::flash('error', 'Empresa no encontrada.');
                $this->redirect('/sedes/crear');
                return;
            }

            $sedesActuales = $db->fetch("SELECT COUNT(*) AS total FROM sedes WHERE empresa_id = :eid", ['eid' => $empresaId])->total;

            if ($sedesActuales >= $empresa->limite_sedes) {
                // Verificar si hay pagos aprobados suficientes
                if ($sedesActuales >= $empresa->sedes_pagadas) {
                    Session::flash('error', 'Ha alcanzado el límite de sedes. Debe registrar un pago validado por el SuperAdmin para agregar más sedes.');
                    $this->redirect('/sedes');
                    return;
                }
            }

            $data = [
                'empresa_id' => $empresaId,
                'nombre'     => $this->input('nombre'),
                'direccion'  => $this->input('direccion'),
                'telefono'   => $this->input('telefono'),
                'email'      => $this->input('email'),
            ];

            if (!$data['nombre']) {
                Session::flash('error', 'El nombre es obligatorio.');
                $this->redirect('/sedes/crear');
                return;
            }

            $model = new Sede();
            $model->create($data);

            Session::flash('success', 'Sede creada exitosamente.');
            $this->redirect('/sedes');
            return;
        }

        $empresas = [];
        if (Auth::isSuperAdmin()) {
            $db = Database::getInstance();
            $empresas = $db->fetchAll("SELECT id, nombre FROM empresas WHERE activa = 1 ORDER BY nombre");
        }

        $csrf = Session::generateCsrf();
        $this->view('sedes.crear', ['title' => 'Nueva Sede', 'csrf' => $csrf, 'empresas' => $empresas]);
    }

    public function editar(int $id): void
    {
        Auth::requireLevel(2);

        $model = new Sede();
        $sede = $model->find($id);

        if (!$sede || (!Auth::isSuperAdmin() && $sede->empresa_id != Auth::empresaId())) {
            Session::flash('error', 'Sede no encontrada.');
            $this->redirect('/sedes');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $data = [
                'nombre'    => $this->input('nombre'),
                'direccion' => $this->input('direccion'),
                'telefono'  => $this->input('telefono'),
                'email'     => $this->input('email'),
                'activa'    => (int)$this->input('activa', 1),
            ];

            $model->update($id, $data);
            Session::flash('success', 'Sede actualizada.');
            $this->redirect('/sedes');
            return;
        }

        $csrf = Session::generateCsrf();
        $this->view('sedes.editar', ['title' => 'Editar Sede', 'sede' => $sede, 'csrf' => $csrf]);
    }

    public function eliminar(int $id): void
    {
        Auth::requireLevel(2);
        $this->validateCsrf();

        $model = new Sede();
        $sede = $model->find($id);

        if ($sede && (Auth::isSuperAdmin() || $sede->empresa_id == Auth::empresaId())) {
            $model->delete($id);
            Session::flash('success', 'Sede eliminada.');
        }

        $this->redirect('/sedes');
    }
}
