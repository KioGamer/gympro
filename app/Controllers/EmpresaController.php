<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Models\Empresa;

class EmpresaController extends Controller
{
    public function index(): void
    {
        Auth::requireLevel(1); // Solo SuperAdmin

        $model = new Empresa();
        $empresas = $model->all();

        $this->view('empresas.index', [
            'title'    => 'Empresas',
            'empresas' => $empresas,
        ]);
    }

    public function crear(): void
    {
        Auth::requireLevel(1);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $data = [
                'nombre'       => $this->input('nombre'),
                'nit_rtn'      => $this->input('nit_rtn'),
                'direccion'    => $this->input('direccion'),
                'telefono'     => $this->input('telefono'),
                'email'        => $this->input('email'),
                'limite_sedes' => (int)$this->input('limite_sedes', 1),
            ];

            if (!$data['nombre']) {
                Session::flash('error', 'El nombre es obligatorio.');
                $this->redirect('/empresas/crear');
                return;
            }

            $model = new Empresa();
            $model->create($data);

            Session::flash('success', 'Empresa creada exitosamente.');
            $this->redirect('/empresas');
            return;
        }

        $csrf = Session::generateCsrf();
        $this->view('empresas.crear', ['title' => 'Nueva Empresa', 'csrf' => $csrf]);
    }

    public function editar(int $id): void
    {
        Auth::requireLevel(1);

        $model = new Empresa();
        $empresa = $model->find($id);

        if (!$empresa) {
            Session::flash('error', 'Empresa no encontrada.');
            $this->redirect('/empresas');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $data = [
                'nombre'       => $this->input('nombre'),
                'nit_rtn'      => $this->input('nit_rtn'),
                'direccion'    => $this->input('direccion'),
                'telefono'     => $this->input('telefono'),
                'email'        => $this->input('email'),
                'limite_sedes' => (int)$this->input('limite_sedes', 1),
                'activa'       => (int)$this->input('activa', 1),
            ];

            $model->update($id, $data);
            Session::flash('success', 'Empresa actualizada.');
            $this->redirect('/empresas');
            return;
        }

        $csrf = Session::generateCsrf();
        $this->view('empresas.editar', ['title' => 'Editar Empresa', 'empresa' => $empresa, 'csrf' => $csrf]);
    }

    public function eliminar(int $id): void
    {
        Auth::requireLevel(1);
        $this->validateCsrf();

        $model = new Empresa();
        $model->delete($id);

        Session::flash('success', 'Empresa eliminada.');
        $this->redirect('/empresas');
    }
}
