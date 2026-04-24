<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Database;

class ReporteController extends Controller
{
    public function index(): void
    {
        Auth::requireLevel(3);
        $this->view('reportes.index', ['title' => 'Reportes']);
    }

    public function ventas(): void
    {
        Auth::requireLevel(3);

        $db = Database::getInstance();
        $desde = $this->query('desde', date('Y-m-01'));
        $hasta = $this->query('hasta', date('Y-m-d'));

        $params = ['desde' => $desde, 'hasta' => $hasta];
        $filter = '';

        if (Auth::isDueno()) {
            $filter = 'AND v.empresa_id = :eid';
            $params['eid'] = Auth::empresaId();
        } elseif (Auth::isGerente()) {
            $filter = 'AND v.sede_id = :sid';
            $params['sid'] = Auth::sedeId();
        }

        $ventas = $db->fetchAll(
            "SELECT v.*, s.nombre AS sede_nombre, u.nombre AS vendedor
             FROM ventas v
             JOIN sedes s ON v.sede_id = s.id
             JOIN usuarios u ON v.usuario_id = u.id
             WHERE v.estado = 'completada'
               AND DATE(v.created_at) BETWEEN :desde AND :hasta
               {$filter}
             ORDER BY v.created_at DESC",
            $params
        );

        // Resumen
        $resumen = $db->fetch(
            "SELECT COUNT(*) AS total_ventas,
                    COALESCE(SUM(total), 0) AS ingresos,
                    COALESCE(SUM(descuento), 0) AS descuentos,
                    COALESCE(SUM(impuesto), 0) AS impuestos
             FROM ventas v
             WHERE v.estado = 'completada'
               AND DATE(v.created_at) BETWEEN :desde AND :hasta
               {$filter}",
            $params
        );

        // Ventas por método de pago
        $porMetodo = $db->fetchAll(
            "SELECT metodo_pago, COUNT(*) AS cantidad, SUM(total) AS monto
             FROM ventas v
             WHERE v.estado = 'completada'
               AND DATE(v.created_at) BETWEEN :desde AND :hasta
               {$filter}
             GROUP BY metodo_pago",
            $params
        );

        $this->view('reportes.ventas', [
            'title'     => 'Reporte de Ventas',
            'ventas'    => $ventas,
            'resumen'   => $resumen,
            'porMetodo' => $porMetodo,
            'desde'     => $desde,
            'hasta'     => $hasta,
        ]);
    }

    public function membresias(): void
    {
        Auth::requireLevel(3);

        $db = Database::getInstance();
        $params = [];
        $filter = '';

        if (Auth::isDueno()) {
            $filter = 'AND cm.empresa_id = :eid';
            $params['eid'] = Auth::empresaId();
        } elseif (Auth::isGerente()) {
            $filter = 'AND cm.sede_id = :sid';
            $params['sid'] = Auth::sedeId();
        }

        $activas = $db->fetch(
            "SELECT COUNT(*) AS total FROM clientes_membresias cm WHERE cm.estado = 'activa' {$filter}",
            $params
        );

        $porVencer = $db->fetchAll(
            "SELECT cm.*, c.nombre, c.apellido, m.nombre AS membresia_nombre, s.nombre AS sede_nombre
             FROM clientes_membresias cm
             JOIN clientes c ON cm.cliente_id = c.id
             JOIN membresias m ON cm.membresia_id = m.id
             JOIN sedes s ON cm.sede_id = s.id
             WHERE cm.estado = 'activa'
               AND cm.fecha_fin BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
               {$filter}
             ORDER BY cm.fecha_fin ASC",
            $params
        );

        $porTipo = $db->fetchAll(
            "SELECT m.nombre, COUNT(*) AS cantidad, SUM(cm.precio_pagado) AS ingresos
             FROM clientes_membresias cm
             JOIN membresias m ON cm.membresia_id = m.id
             WHERE cm.estado = 'activa' {$filter}
             GROUP BY m.id, m.nombre
             ORDER BY cantidad DESC",
            $params
        );

        $this->view('reportes.membresias', [
            'title'     => 'Reporte de Membresías',
            'activas'   => $activas,
            'porVencer' => $porVencer,
            'porTipo'   => $porTipo,
        ]);
    }

    public function asistencias(): void
    {
        Auth::requireLevel(3);

        $db = Database::getInstance();
        $desde = $this->query('desde', date('Y-m-01'));
        $hasta = $this->query('hasta', date('Y-m-d'));

        $params = ['desde' => $desde, 'hasta' => $hasta];
        $filter = '';

        if (Auth::isDueno()) {
            $filter = 'AND a.empresa_id = :eid';
            $params['eid'] = Auth::empresaId();
        } elseif (Auth::isGerente()) {
            $filter = 'AND a.sede_id = :sid';
            $params['sid'] = Auth::sedeId();
        }

        $porDia = $db->fetchAll(
            "SELECT DATE(a.fecha_hora) AS fecha, COUNT(*) AS total
             FROM asistencias a
             WHERE DATE(a.fecha_hora) BETWEEN :desde AND :hasta {$filter}
             GROUP BY DATE(a.fecha_hora)
             ORDER BY fecha",
            $params
        );

        $porSede = $db->fetchAll(
            "SELECT s.nombre AS sede, COUNT(*) AS total
             FROM asistencias a
             JOIN sedes s ON a.sede_id = s.id
             WHERE DATE(a.fecha_hora) BETWEEN :desde AND :hasta {$filter}
             GROUP BY a.sede_id, s.nombre
             ORDER BY total DESC",
            $params
        );

        $totalAsistencias = $db->fetch(
            "SELECT COUNT(*) AS total FROM asistencias a WHERE DATE(a.fecha_hora) BETWEEN :desde AND :hasta {$filter}",
            $params
        );

        $this->view('reportes.asistencias', [
            'title'   => 'Reporte de Asistencias',
            'porDia'  => $porDia,
            'porSede' => $porSede,
            'total'   => $totalAsistencias,
            'desde'   => $desde,
            'hasta'   => $hasta,
        ]);
    }

    public function inventario(): void
    {
        Auth::requireLevel(3);

        $db = Database::getInstance();
        $params = [];
        $filter = '';

        if (Auth::isDueno()) {
            $filter = 'WHERE i.empresa_id = :eid';
            $params['eid'] = Auth::empresaId();
        } elseif (Auth::isGerente()) {
            $filter = 'WHERE i.sede_id = :sid';
            $params['sid'] = Auth::sedeId();
        }

        $items = $db->fetchAll(
            "SELECT i.*, s.nombre AS sede_nombre
             FROM inventario i
             JOIN sedes s ON i.sede_id = s.id
             {$filter}
             ORDER BY i.stock ASC",
            $params
        );

        $valorTotal = $db->fetch(
            "SELECT COALESCE(SUM(stock * precio_venta), 0) AS valor_venta,
                    COALESCE(SUM(stock * precio_compra), 0) AS valor_compra
             FROM inventario i {$filter}",
            $params
        );

        $stockBajo = array_filter($items, fn($i) => $i->stock <= $i->stock_minimo && $i->activo);

        $this->view('reportes.inventario', [
            'title'      => 'Reporte de Inventario',
            'items'      => $items,
            'valorTotal' => $valorTotal,
            'stockBajo'  => $stockBajo,
        ]);
    }
}
