<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Database;

class DashboardController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $data = ['title' => 'Dashboard'];

        if (Auth::isSuperAdmin()) {
            $data['total_empresas'] = $db->fetch("SELECT COUNT(*) AS total FROM empresas")->total;
            $data['total_sedes']    = $db->fetch("SELECT COUNT(*) AS total FROM sedes")->total;
            $data['total_usuarios'] = $db->fetch("SELECT COUNT(*) AS total FROM usuarios")->total;
            $data['total_clientes'] = $db->fetch("SELECT COUNT(*) AS total FROM clientes")->total;
            $data['pagos_pendientes'] = $db->fetch("SELECT COUNT(*) AS total FROM pagos_sedes WHERE estado = 'pendiente'")->total;
        } elseif (Auth::isDueno()) {
            $eid = Auth::empresaId();
            $data['total_sedes']    = $db->fetch("SELECT COUNT(*) AS total FROM sedes WHERE empresa_id = :eid", ['eid' => $eid])->total;
            $data['total_clientes'] = $db->fetch("SELECT COUNT(*) AS total FROM clientes WHERE empresa_id = :eid", ['eid' => $eid])->total;
            $data['total_activos']  = $db->fetch("SELECT COUNT(*) AS total FROM clientes_membresias WHERE empresa_id = :eid AND estado = 'activa'", ['eid' => $eid])->total;
            $data['ventas_mes']     = $db->fetch(
                "SELECT COALESCE(SUM(total), 0) AS total FROM ventas WHERE empresa_id = :eid AND estado = 'completada' AND MONTH(created_at) = MONTH(NOW()) AND YEAR(created_at) = YEAR(NOW())",
                ['eid' => $eid]
            )->total;
        } elseif (Auth::isGerente() || Auth::rol() === 'ventas') {
            $eid = Auth::empresaId();
            $sid = Auth::sedeId();
            $data['total_clientes'] = $db->fetch("SELECT COUNT(*) AS total FROM clientes WHERE empresa_id = :eid", ['eid' => $eid])->total;
            $data['asistencias_hoy'] = $db->fetch(
                "SELECT COUNT(*) AS total FROM asistencias WHERE sede_id = :sid AND DATE(fecha_hora) = CURDATE()",
                ['sid' => $sid]
            )->total;
            $data['ventas_hoy'] = $db->fetch(
                "SELECT COALESCE(SUM(total), 0) AS total FROM ventas WHERE sede_id = :sid AND estado = 'completada' AND DATE(created_at) = CURDATE()",
                ['sid' => $sid]
            )->total;
            $data['membresias_por_vencer'] = $db->fetch(
                "SELECT COUNT(*) AS total FROM clientes_membresias WHERE sede_id = :sid AND estado = 'activa' AND fecha_fin BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)",
                ['sid' => $sid]
            )->total;

            // Alerta de stock bajo
            $data['stock_bajo'] = $db->fetchAll(
                "SELECT nombre, stock, stock_minimo FROM inventario WHERE sede_id = :sid AND stock <= stock_minimo AND activo = 1",
                ['sid' => $sid]
            );
        }

        $this->view('dashboard.index', $data);
    }
}
