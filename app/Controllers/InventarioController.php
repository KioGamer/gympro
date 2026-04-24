<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Session;

class InventarioController extends Controller
{
    public function index(): void
    {
        Auth::requireLevel(3);

        $db = Database::getInstance();

        if (Auth::isSuperAdmin()) {
            $items = $db->fetchAll(
                "SELECT i.*, s.nombre AS sede_nombre, e.nombre AS empresa_nombre
                 FROM inventario i
                 JOIN sedes s ON i.sede_id = s.id
                 JOIN empresas e ON i.empresa_id = e.id
                 ORDER BY i.id DESC"
            );
        } elseif (Auth::isDueno()) {
            $items = $db->fetchAll(
                "SELECT i.*, s.nombre AS sede_nombre
                 FROM inventario i
                 JOIN sedes s ON i.sede_id = s.id
                 WHERE i.empresa_id = :eid ORDER BY i.id DESC",
                ['eid' => Auth::empresaId()]
            );
        } else {
            $items = $db->fetchAll(
                "SELECT * FROM inventario WHERE sede_id = :sid ORDER BY id DESC",
                ['sid' => Auth::sedeId()]
            );
        }

        // Items con stock bajo
        $alertas = array_filter($items, fn($i) => $i->stock <= $i->stock_minimo && $i->activo);

        $this->view('inventario.index', ['title' => 'Inventario', 'items' => $items, 'alertas' => $alertas]);
    }

    public function crear(): void
    {
        Auth::requireLevel(3);

        $db = Database::getInstance();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $empresaId = Auth::isSuperAdmin() ? (int)$this->input('empresa_id') : Auth::empresaId();
            $sedeId    = Auth::sedeId() ?: (int)$this->input('sede_id');

            $data = [
                'empresa_id'    => $empresaId,
                'sede_id'       => $sedeId,
                'codigo_barras' => $this->input('codigo_barras'),
                'nombre'        => $this->input('nombre'),
                'descripcion'   => $this->input('descripcion'),
                'categoria'     => $this->input('categoria'),
                'precio_compra' => (float)$this->input('precio_compra', 0),
                'precio_venta'  => (float)$this->input('precio_venta', 0),
                'stock'         => (int)$this->input('stock', 0),
                'stock_minimo'  => (int)$this->input('stock_minimo', 5),
                'unidad'        => $this->input('unidad', 'unidad'),
            ];

            if (!$data['nombre']) {
                Session::flash('error', 'El nombre es obligatorio.');
                $this->redirect('/inventario/crear');
                return;
            }

            $columns = implode(', ', array_map(fn($c) => "`{$c}`", array_keys($data)));
            $placeholders = implode(', ', array_map(fn($c) => ":{$c}", array_keys($data)));
            $db->execute("INSERT INTO inventario ({$columns}) VALUES ({$placeholders})", $data);

            Session::flash('success', 'Producto agregado al inventario.');
            $this->redirect('/inventario');
            return;
        }

        $sedes = $this->getSedesForForm($db);
        $csrf = Session::generateCsrf();
        $this->view('inventario.crear', ['title' => 'Nuevo Producto', 'csrf' => $csrf, 'sedes' => $sedes]);
    }

    public function editar(int $id): void
    {
        Auth::requireLevel(3);

        $db = Database::getInstance();
        $item = $db->fetch("SELECT * FROM inventario WHERE id = :id", ['id' => $id]);

        if (!$item || (!Auth::isSuperAdmin() && $item->empresa_id != Auth::empresaId())) {
            Session::flash('error', 'Producto no encontrado.');
            $this->redirect('/inventario');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $data = [
                'codigo_barras' => $this->input('codigo_barras'),
                'nombre'        => $this->input('nombre'),
                'descripcion'   => $this->input('descripcion'),
                'categoria'     => $this->input('categoria'),
                'precio_compra' => (float)$this->input('precio_compra', 0),
                'precio_venta'  => (float)$this->input('precio_venta', 0),
                'stock_minimo'  => (int)$this->input('stock_minimo', 5),
                'unidad'        => $this->input('unidad', 'unidad'),
                'activo'        => (int)$this->input('activo', 1),
            ];

            $sets = implode(', ', array_map(fn($c) => "`{$c}` = :{$c}", array_keys($data)));
            $data['_id'] = $id;
            $db->execute("UPDATE inventario SET {$sets} WHERE id = :_id", $data);

            Session::flash('success', 'Producto actualizado.');
            $this->redirect('/inventario');
            return;
        }

        $csrf = Session::generateCsrf();
        $this->view('inventario.editar', ['title' => 'Editar Producto', 'item' => $item, 'csrf' => $csrf]);
    }

    public function movimiento(int $id): void
    {
        Auth::requireLevel(3);

        $db = Database::getInstance();
        $item = $db->fetch("SELECT * FROM inventario WHERE id = :id", ['id' => $id]);

        if (!$item || (!Auth::isSuperAdmin() && $item->empresa_id != Auth::empresaId())) {
            Session::flash('error', 'Producto no encontrado.');
            $this->redirect('/inventario');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $tipo     = $this->input('tipo', 'entrada');
            $cantidad = abs((int)$this->input('cantidad', 0));
            $motivo   = $this->input('motivo');

            if ($cantidad <= 0) {
                Session::flash('error', 'La cantidad debe ser mayor a 0.');
                $this->redirect("/inventario/movimiento/{$id}");
                return;
            }

            $stockAnterior = $item->stock;
            $stockNuevo = $tipo === 'entrada' ? $stockAnterior + $cantidad : $stockAnterior - $cantidad;

            if ($tipo === 'salida' && $stockNuevo < 0) {
                Session::flash('error', 'No hay suficiente stock.');
                $this->redirect("/inventario/movimiento/{$id}");
                return;
            }

            $db->beginTransaction();
            try {
                $db->execute(
                    "UPDATE inventario SET stock = :stock WHERE id = :id",
                    ['stock' => $stockNuevo, 'id' => $id]
                );

                $db->execute(
                    "INSERT INTO inventario_movimientos (empresa_id, sede_id, inventario_id, tipo, cantidad, stock_anterior, stock_nuevo, motivo, usuario_id)
                     VALUES (:eid, :sid, :iid, :tipo, :cant, :sa, :sn, :motivo, :uid)",
                    [
                        'eid'    => $item->empresa_id,
                        'sid'    => $item->sede_id,
                        'iid'    => $id,
                        'tipo'   => $tipo,
                        'cant'   => $cantidad,
                        'sa'     => $stockAnterior,
                        'sn'     => $stockNuevo,
                        'motivo' => $motivo,
                        'uid'    => Auth::id(),
                    ]
                );

                $db->commit();
                Session::flash('success', "Movimiento registrado. Stock: {$stockAnterior} → {$stockNuevo}");
            } catch (\Exception $e) {
                $db->rollBack();
                Session::flash('error', 'Error al registrar movimiento: ' . $e->getMessage());
            }

            $this->redirect('/inventario');
            return;
        }

        $movimientos = $db->fetchAll(
            "SELECT im.*, u.nombre AS usuario_nombre
             FROM inventario_movimientos im
             LEFT JOIN usuarios u ON im.usuario_id = u.id
             WHERE im.inventario_id = :id ORDER BY im.created_at DESC LIMIT 50",
            ['id' => $id]
        );

        $csrf = Session::generateCsrf();
        $this->view('inventario.movimiento', [
            'title'        => 'Movimiento de Inventario',
            'item'         => $item,
            'movimientos'  => $movimientos,
            'csrf'         => $csrf,
        ]);
    }

    public function eliminar(int $id): void
    {
        Auth::requireLevel(3);
        $this->validateCsrf();

        $db = Database::getInstance();
        $item = $db->fetch("SELECT empresa_id FROM inventario WHERE id = :id", ['id' => $id]);

        if ($item && (Auth::isSuperAdmin() || $item->empresa_id == Auth::empresaId())) {
            $db->execute("DELETE FROM inventario WHERE id = :id", ['id' => $id]);
            Session::flash('success', 'Producto eliminado.');
        }

        $this->redirect('/inventario');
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
