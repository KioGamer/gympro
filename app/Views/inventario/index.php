<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Inventario</h5>
    <a href="/inventario/crear" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Nuevo Producto</a>
</div>

<?php if (!empty($alertas)): ?>
<div class="alert alert-warning">
    <i class="bi bi-exclamation-triangle me-2"></i><strong><?= count($alertas) ?> producto(s) con stock bajo</strong>
</div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr><th>Código</th><th>Nombre</th><th>Categoría</th><th>P. Compra</th><th>P. Venta</th><th>Stock</th><th>Acciones</th></tr>
            </thead>
            <tbody>
            <?php foreach ($items as $i): ?>
            <tr class="<?= ($i->stock <= $i->stock_minimo && $i->activo) ? 'table-warning' : '' ?>">
                <td><small><?= e($i->codigo_barras ?? '-') ?></small></td>
                <td><strong><?= e($i->nombre) ?></strong></td>
                <td><?= e($i->categoria ?? '-') ?></td>
                <td><?= formatMoney((float)$i->precio_compra) ?></td>
                <td><?= formatMoney((float)$i->precio_venta) ?></td>
                <td>
                    <span class="badge bg-<?= $i->stock <= $i->stock_minimo ? 'danger' : 'success' ?>"><?= $i->stock ?></span>
                    <small class="text-muted">/ mín: <?= $i->stock_minimo ?></small>
                </td>
                <td>
                    <a href="/inventario/movimiento/<?= $i->id ?>" class="btn btn-sm btn-outline-success" title="Movimiento"><i class="bi bi-arrow-left-right"></i></a>
                    <a href="/inventario/editar/<?= $i->id ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="/inventario/eliminar/<?= $i->id ?>" class="d-inline" onsubmit="return confirm('¿Eliminar?')">
                        <?= csrf_field() ?>
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
