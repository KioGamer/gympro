<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Session;

class CajaController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();

        if (Auth::isSuperAdmin()) {
            $cajas = $db->fetchAll(
                "SELECT c.*, u.nombre AS usuario_nombre, s.nombre AS sede_nombre
                 FROM cajas c
                 JOIN usuarios u ON c.usuario_id = u.id
                 JOIN sedes s ON c.sede_id = s.id
                 ORDER BY c.apertura_at DESC LIMIT 50"
            );
        } elseif (Auth::isDueno()) {
            $cajas = $db->fetchAll(
                "SELECT c.*, u.nombre AS usuario_nombre, s.nombre AS sede_nombre
                 FROM cajas c
                 JOIN usuarios u ON c.usuario_id = u.id
                 JOIN sedes s ON c.sede_id = s.id
                 WHERE c.empresa_id = :eid
                 ORDER BY c.apertura_at DESC LIMIT 50",
                ['eid' => Auth::empresaId()]
            );
        } else {
            $cajas = $db->fetchAll(
                "SELECT c.*, u.nombre AS usuario_nombre
                 FROM cajas c
                 JOIN usuarios u ON c.usuario_id = u.id
                 WHERE c.sede_id = :sid
                 ORDER BY c.apertura_at DESC LIMIT 50",
                ['sid' => Auth::sedeId()]
            );
        }

        $this->view('pos.cajas', ['title' => 'Cajas', 'cajas' => $cajas]);
    }

    public function abrir(): void
    {
        Auth::requireLogin();
        $this->validateCsrf();

        $db = Database::getInstance();
        $sid = Auth::sedeId();

        // Verificar si ya tiene una caja abierta
        $cajaAbierta = $db->fetch(
            "SELECT id FROM cajas WHERE usuario_id = :uid AND estado = 'abierta'",
            ['uid' => Auth::id()]
        );

        if ($cajaAbierta) {
            Session::flash('error', 'Ya tiene una caja abierta.');
            $this->redirect('/cajas');
            return;
        }

        $monto = (float)$this->input('monto_apertura', 0);

        $db->execute(
            "INSERT INTO cajas (empresa_id, sede_id, usuario_id, monto_apertura) VALUES (:eid, :sid, :uid, :monto)",
            [
                'eid'   => Auth::empresaId(),
                'sid'   => $sid,
                'uid'   => Auth::id(),
                'monto' => $monto,
            ]
        );

        Session::flash('success', 'Caja abierta exitosamente.');
        $this->redirect('/pos');
    }

    public function cerrar(int $id): void
    {
        Auth::requireLogin();
        $this->validateCsrf();

        $db = Database::getInstance();
        $caja = $db->fetch(
            "SELECT * FROM cajas WHERE id = :id AND estado = 'abierta'",
            ['id' => $id]
        );

        if (!$caja || ($caja->usuario_id != Auth::id() && !Auth::hasMinLevel(3))) {
            Session::flash('error', 'No puede cerrar esta caja.');
            $this->redirect('/cajas');
            return;
        }

        // Calcular monto esperado
        $ventasDia = $db->fetch(
            "SELECT COALESCE(SUM(total), 0) AS total
             FROM ventas
             WHERE sede_id = :sid AND usuario_id = :uid AND estado = 'completada'
               AND created_at >= :apertura",
            ['sid' => $caja->sede_id, 'uid' => $caja->usuario_id, 'apertura' => $caja->apertura_at]
        );

        $montoEsperado = $caja->monto_apertura + $ventasDia->total;
        $montoCierre   = (float)$this->input('monto_cierre', 0);

        $db->execute(
            "UPDATE cajas SET estado = 'cerrada', monto_cierre = :mc, monto_esperado = :me, diferencia = :dif, cierre_at = NOW(), notas = :notas WHERE id = :id",
            [
                'mc'    => $montoCierre,
                'me'    => $montoEsperado,
                'dif'   => $montoCierre - $montoEsperado,
                'notas' => $this->input('notas'),
                'id'    => $id,
            ]
        );

        Session::flash('success', 'Caja cerrada. Diferencia: L. ' . number_format($montoCierre - $montoEsperado, 2));
        $this->redirect('/cajas');
    }
}
