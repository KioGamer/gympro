<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Session;

class PagoSedeController extends Controller
{
    public function index(): void
    {
        Auth::requireLevel(1);

        $db = Database::getInstance();
        $pagos = $db->fetchAll(
            "SELECT ps.*, e.nombre AS empresa_nombre, u.nombre AS aprobador_nombre
             FROM pagos_sedes ps
             JOIN empresas e ON ps.empresa_id = e.id
             LEFT JOIN usuarios u ON ps.aprobado_por = u.id
             ORDER BY ps.created_at DESC"
        );

        $this->view('empresas.pagos', ['title' => 'Pagos de Sedes', 'pagos' => $pagos]);
    }

    public function aprobar(int $id): void
    {
        Auth::requireLevel(1);
        $this->validateCsrf();

        $db = Database::getInstance();
        $pago = $db->fetch("SELECT * FROM pagos_sedes WHERE id = :id AND estado = 'pendiente'", ['id' => $id]);

        if (!$pago) {
            Session::flash('error', 'Pago no encontrado o ya procesado.');
            $this->redirect('/pagos-sedes');
            return;
        }

        $db->beginTransaction();
        try {
            $db->execute(
                "UPDATE pagos_sedes SET estado = 'aprobado', aprobado_por = :uid WHERE id = :id",
                ['uid' => Auth::id(), 'id' => $id]
            );

            // Incrementar sedes pagadas
            $db->execute(
                "UPDATE empresas SET sedes_pagadas = sedes_pagadas + :cant, limite_sedes = GREATEST(limite_sedes, sedes_pagadas + :cant2) WHERE id = :eid",
                ['cant' => $pago->cantidad_sedes, 'cant2' => $pago->cantidad_sedes, 'eid' => $pago->empresa_id]
            );

            $db->commit();
            Session::flash('success', 'Pago aprobado. Sedes habilitadas para la empresa.');
        } catch (\Exception $e) {
            $db->rollBack();
            Session::flash('error', 'Error al aprobar: ' . $e->getMessage());
        }

        $this->redirect('/pagos-sedes');
    }

    public function rechazar(int $id): void
    {
        Auth::requireLevel(1);
        $this->validateCsrf();

        $db = Database::getInstance();
        $db->execute(
            "UPDATE pagos_sedes SET estado = 'rechazado', aprobado_por = :uid WHERE id = :id AND estado = 'pendiente'",
            ['uid' => Auth::id(), 'id' => $id]
        );

        Session::flash('success', 'Pago rechazado.');
        $this->redirect('/pagos-sedes');
    }
}
