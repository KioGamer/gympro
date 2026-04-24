<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Session;

class AsistenciaController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $fecha = $this->query('fecha', date('Y-m-d'));

        if (Auth::isSuperAdmin()) {
            $asistencias = $db->fetchAll(
                "SELECT a.*, c.nombre AS cliente_nombre, c.apellido AS cliente_apellido,
                        s.nombre AS sede_nombre, e.nombre AS empresa_nombre
                 FROM asistencias a
                 JOIN clientes c ON a.cliente_id = c.id
                 JOIN sedes s ON a.sede_id = s.id
                 JOIN empresas e ON a.empresa_id = e.id
                 WHERE DATE(a.fecha_hora) = :fecha
                 ORDER BY a.fecha_hora DESC",
                ['fecha' => $fecha]
            );
        } elseif (Auth::isDueno()) {
            $asistencias = $db->fetchAll(
                "SELECT a.*, c.nombre AS cliente_nombre, c.apellido AS cliente_apellido,
                        s.nombre AS sede_nombre
                 FROM asistencias a
                 JOIN clientes c ON a.cliente_id = c.id
                 JOIN sedes s ON a.sede_id = s.id
                 WHERE a.empresa_id = :eid AND DATE(a.fecha_hora) = :fecha
                 ORDER BY a.fecha_hora DESC",
                ['eid' => Auth::empresaId(), 'fecha' => $fecha]
            );
        } else {
            $asistencias = $db->fetchAll(
                "SELECT a.*, c.nombre AS cliente_nombre, c.apellido AS cliente_apellido
                 FROM asistencias a
                 JOIN clientes c ON a.cliente_id = c.id
                 WHERE a.sede_id = :sid AND DATE(a.fecha_hora) = :fecha
                 ORDER BY a.fecha_hora DESC",
                ['sid' => Auth::sedeId(), 'fecha' => $fecha]
            );
        }

        $this->view('asistencias.index', [
            'title'       => 'Asistencias',
            'asistencias' => $asistencias,
            'fecha'       => $fecha,
        ]);
    }

    /**
     * Check-in: permite itinerancia — el cliente puede registrarse en cualquier sede de su empresa.
     */
    public function checkin(): void
    {
        Auth::requireLogin();
        $this->validateCsrf();

        $db = Database::getInstance();
        $eid = Auth::empresaId();
        $sid = Auth::sedeId();

        $clienteIdentidad = $this->input('identidad');
        $clienteId        = (int)$this->input('cliente_id');

        // Buscar cliente por identidad o ID
        $cliente = null;
        if ($clienteId) {
            $cliente = $db->fetch(
                "SELECT * FROM clientes WHERE id = :id AND empresa_id = :eid AND activo = 1",
                ['id' => $clienteId, 'eid' => $eid]
            );
        } elseif ($clienteIdentidad) {
            $cliente = $db->fetch(
                "SELECT * FROM clientes WHERE identidad = :identidad AND empresa_id = :eid AND activo = 1",
                ['identidad' => $clienteIdentidad, 'eid' => $eid]
            );
        }

        if (!$cliente) {
            Session::flash('error', 'Cliente no encontrado en esta empresa.');
            $this->redirect('/asistencias');
            return;
        }

        // Verificar membresía activa
        $membresia = $db->fetch(
            "SELECT * FROM clientes_membresias
             WHERE cliente_id = :cid AND empresa_id = :eid AND estado = 'activa' AND fecha_fin >= CURDATE()
             ORDER BY fecha_fin DESC LIMIT 1",
            ['cid' => $cliente->id, 'eid' => $eid]
        );

        if (!$membresia) {
            Session::flash('error', "El cliente {$cliente->nombre} {$cliente->apellido} no tiene membresía activa.");
            $this->redirect('/asistencias');
            return;
        }

        // Registrar asistencia
        $db->execute(
            "INSERT INTO asistencias (empresa_id, sede_id, cliente_id, tipo, metodo, usuario_id)
             VALUES (:eid, :sid, :cid, 'entrada', 'manual', :uid)",
            [
                'eid' => $eid,
                'sid' => $sid,
                'cid' => $cliente->id,
                'uid' => Auth::id(),
            ]
        );

        Session::flash('success', "Check-in registrado: {$cliente->nombre} {$cliente->apellido}");
        $this->redirect('/asistencias');
    }
}
