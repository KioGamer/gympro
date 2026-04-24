<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Session;

class PosController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $eid = Auth::empresaId();
        $sid = Auth::sedeId();

        // Verificar caja abierta
        $caja = null;
        if ($sid) {
            $caja = $db->fetch(
                "SELECT * FROM cajas WHERE sede_id = :sid AND estado = 'abierta' AND usuario_id = :uid",
                ['sid' => $sid, 'uid' => Auth::id()]
            );
        }

        $membresias = $db->fetchAll(
            "SELECT * FROM membresias WHERE empresa_id = :eid AND activa = 1 ORDER BY nombre",
            ['eid' => $eid]
        );

        $productos = $sid ? $db->fetchAll(
            "SELECT * FROM inventario WHERE sede_id = :sid AND activo = 1 AND stock > 0 ORDER BY nombre",
            ['sid' => $sid]
        ) : [];

        $combos = $db->fetchAll(
            "SELECT * FROM combos_ofertas WHERE empresa_id = :eid AND activo = 1
             AND (fecha_inicio IS NULL OR fecha_inicio <= CURDATE())
             AND (fecha_fin IS NULL OR fecha_fin >= CURDATE())
             ORDER BY nombre",
            ['eid' => $eid]
        );

        $this->view('pos.index', [
            'title'      => 'Punto de Venta',
            'caja'       => $caja,
            'membresias' => $membresias,
            'productos'  => $productos,
            'combos'     => $combos,
        ]);
    }

    public function procesar(): void
    {
        Auth::requireLogin();
        $this->validateCsrf();

        $db = Database::getInstance();
        $eid = Auth::empresaId();
        $sid = Auth::sedeId();

        $clienteId   = (int)$this->input('cliente_id') ?: null;
        $items       = json_decode($this->input('items', '[]'), true);
        $metodoPago  = $this->input('metodo_pago', 'efectivo');
        $comboId     = $this->input('combo_oferta_id') ?: null;

        if (empty($items)) {
            $this->json(['error' => 'No hay items en la venta.'], 400);
            return;
        }

        $db->beginTransaction();
        try {
            $subtotal  = 0;
            $descuento = 0;
            $appConfig = require __DIR__ . '/../../config/app.php';
            $taxRate   = $appConfig['tax_rate'];

            // Calcular subtotal
            foreach ($items as &$item) {
                $itemSubtotal = $item['precio'] * $item['cantidad'];
                $item['subtotal'] = $itemSubtotal;
                $subtotal += $itemSubtotal;
            }
            unset($item);

            // Aplicar combo/descuento
            if ($comboId) {
                $combo = $db->fetch(
                    "SELECT * FROM combos_ofertas WHERE id = :id AND empresa_id = :eid AND activo = 1",
                    ['id' => $comboId, 'eid' => $eid]
                );

                if ($combo) {
                    switch ($combo->tipo) {
                        case 'porcentaje':
                            $descuento = $subtotal * ($combo->valor_descuento / 100);
                            break;
                        case 'monto_fijo':
                            $descuento = $combo->valor_descuento;
                            break;
                        case '2x1':
                            // Se descuenta el item de menor precio
                            $precios = array_column($items, 'precio');
                            sort($precios);
                            $descuento = $precios[0] ?? 0;
                            break;
                    }
                }
            }

            $impuesto = ($subtotal - $descuento) * ($taxRate / 100);
            $total    = $subtotal - $descuento + $impuesto;

            // Obtener número de factura (CAI o recibo)
            $numFactura = null;
            $tipoDoc    = 'recibo';

            $cai = $db->fetch(
                "SELECT * FROM config_facturacion_cai WHERE sede_id = :sid AND activo = 1 AND fecha_limite >= CURDATE()",
                ['sid' => $sid]
            );

            if ($cai) {
                $numFactura = $cai->numero_actual;
                $tipoDoc    = 'factura';

                // Incrementar número
                $nextNum = $this->incrementarNumeroFactura($cai->numero_actual);
                $db->execute(
                    "UPDATE config_facturacion_cai SET numero_actual = :next WHERE id = :id",
                    ['next' => $nextNum, 'id' => $cai->id]
                );
            }

            // Insertar venta
            $db->execute(
                "INSERT INTO ventas (empresa_id, sede_id, cliente_id, usuario_id, numero_factura, tipo_documento, subtotal, descuento, impuesto, total, combo_oferta_id, metodo_pago)
                 VALUES (:eid, :sid, :cid, :uid, :nf, :td, :sub, :desc, :imp, :total, :combo, :mp)",
                [
                    'eid'   => $eid,
                    'sid'   => $sid,
                    'cid'   => $clienteId,
                    'uid'   => Auth::id(),
                    'nf'    => $numFactura,
                    'td'    => $tipoDoc,
                    'sub'   => $subtotal,
                    'desc'  => $descuento,
                    'imp'   => $impuesto,
                    'total' => $total,
                    'combo' => $comboId,
                    'mp'    => $metodoPago,
                ]
            );

            $ventaId = (int)$db->lastInsertId();

            // Insertar detalles
            foreach ($items as $item) {
                $db->execute(
                    "INSERT INTO detalle_ventas (venta_id, empresa_id, sede_id, tipo_item, item_id, descripcion, cantidad, precio_unitario, descuento, subtotal)
                     VALUES (:vid, :eid, :sid, :tipo, :iid, :desc, :cant, :pu, 0, :sub)",
                    [
                        'vid'  => $ventaId,
                        'eid'  => $eid,
                        'sid'  => $sid,
                        'tipo' => $item['tipo'],
                        'iid'  => $item['item_id'],
                        'desc' => $item['descripcion'],
                        'cant' => $item['cantidad'],
                        'pu'   => $item['precio'],
                        'sub'  => $item['subtotal'],
                    ]
                );

                // Si es producto, descontar stock
                if ($item['tipo'] === 'producto') {
                    $db->execute(
                        "UPDATE inventario SET stock = stock - :cant WHERE id = :id AND sede_id = :sid",
                        ['cant' => $item['cantidad'], 'id' => $item['item_id'], 'sid' => $sid]
                    );
                }

                // Si es membresía, crear suscripción
                if ($item['tipo'] === 'membresia' && $clienteId) {
                    $membresia = $db->fetch("SELECT duracion_dias FROM membresias WHERE id = :id", ['id' => $item['item_id']]);
                    if ($membresia) {
                        $db->execute(
                            "INSERT INTO clientes_membresias (empresa_id, sede_id, cliente_id, membresia_id, fecha_inicio, fecha_fin, precio_pagado, venta_id)
                             VALUES (:eid, :sid, :cid, :mid, CURDATE(), DATE_ADD(CURDATE(), INTERVAL :dias DAY), :precio, :vid)",
                            [
                                'eid'    => $eid,
                                'sid'    => $sid,
                                'cid'    => $clienteId,
                                'mid'    => $item['item_id'],
                                'dias'   => $membresia->duracion_dias,
                                'precio' => $item['precio'],
                                'vid'    => $ventaId,
                            ]
                        );
                    }
                }
            }

            $db->commit();

            $this->json([
                'success'  => true,
                'venta_id' => $ventaId,
                'total'    => number_format($total, 2),
                'factura'  => $numFactura,
            ]);
        } catch (\Exception $e) {
            $db->rollBack();
            $this->json(['error' => 'Error al procesar la venta: ' . $e->getMessage()], 500);
        }
    }

    public function ticket(int $id): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $venta = $db->fetch(
            "SELECT v.*, u.nombre AS vendedor_nombre, u.apellido AS vendedor_apellido,
                    c.nombre AS cliente_nombre, c.apellido AS cliente_apellido, c.identidad AS cliente_identidad,
                    s.nombre AS sede_nombre, s.direccion AS sede_direccion, s.telefono AS sede_telefono,
                    e.nombre AS empresa_nombre, e.nit_rtn AS empresa_rtn
             FROM ventas v
             JOIN usuarios u ON v.usuario_id = u.id
             LEFT JOIN clientes c ON v.cliente_id = c.id
             JOIN sedes s ON v.sede_id = s.id
             JOIN empresas e ON v.empresa_id = e.id
             WHERE v.id = :id",
            ['id' => $id]
        );

        if (!$venta || (!Auth::isSuperAdmin() && $venta->empresa_id != Auth::empresaId())) {
            Session::flash('error', 'Venta no encontrada.');
            $this->redirect('/pos');
            return;
        }

        $detalles = $db->fetchAll(
            "SELECT * FROM detalle_ventas WHERE venta_id = :vid",
            ['vid' => $id]
        );

        // CAI info
        $cai = $db->fetch(
            "SELECT cai FROM config_facturacion_cai WHERE sede_id = :sid AND activo = 1",
            ['sid' => $venta->sede_id]
        );

        $this->view('pos.ticket', [
            'title'    => 'Ticket #' . $id,
            'venta'    => $venta,
            'detalles' => $detalles,
            'cai'      => $cai,
        ], 'ticket');
    }

    private function incrementarNumeroFactura(string $numero): string
    {
        $parts = explode('-', $numero);
        $lastPart = end($parts);
        $length = strlen($lastPart);
        $nextNum = str_pad((int)$lastPart + 1, $length, '0', STR_PAD_LEFT);
        $parts[count($parts) - 1] = $nextNum;
        return implode('-', $parts);
    }
}
