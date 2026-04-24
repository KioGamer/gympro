<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Database;

class ApiController extends Controller
{
    public function buscarClientes(): void
    {
        Auth::requireLogin();

        $q   = $this->query('q', '');
        $eid = Auth::empresaId();

        if (strlen($q) < 2) {
            $this->json([]);
            return;
        }

        $db = Database::getInstance();
        $clientes = $db->fetchAll(
            "SELECT id, nombre, apellido, identidad, telefono
             FROM clientes
             WHERE empresa_id = :eid AND activo = 1
               AND (nombre LIKE :q OR apellido LIKE :q OR identidad LIKE :q)
             ORDER BY nombre LIMIT 20",
            ['eid' => $eid, 'q' => "%{$q}%"]
        );

        $this->json($clientes);
    }

    public function buscarInventario(): void
    {
        Auth::requireLogin();

        $q   = $this->query('q', '');
        $sid = Auth::sedeId();

        if (strlen($q) < 2) {
            $this->json([]);
            return;
        }

        $db = Database::getInstance();
        $items = $db->fetchAll(
            "SELECT id, nombre, precio_venta, stock, codigo_barras
             FROM inventario
             WHERE sede_id = :sid AND activo = 1 AND stock > 0
               AND (nombre LIKE :q OR codigo_barras LIKE :q)
             ORDER BY nombre LIMIT 20",
            ['sid' => $sid, 'q' => "%{$q}%"]
        );

        $this->json($items);
    }

    public function verificarCombo(): void
    {
        Auth::requireLogin();

        $comboId = (int)$this->query('id', 0);
        $eid     = Auth::empresaId();

        $db = Database::getInstance();
        $combo = $db->fetch(
            "SELECT * FROM combos_ofertas
             WHERE id = :id AND empresa_id = :eid AND activo = 1
               AND (fecha_inicio IS NULL OR fecha_inicio <= CURDATE())
               AND (fecha_fin IS NULL OR fecha_fin >= CURDATE())",
            ['id' => $comboId, 'eid' => $eid]
        );

        $this->json($combo ?: ['error' => 'Combo no disponible']);
    }
}
