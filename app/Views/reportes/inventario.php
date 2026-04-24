<h5 class="mb-3">Reporte de Inventario</h5>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm bg-primary text-white">
            <div class="card-body text-center">
                <h6>Valor Total (Precio Venta)</h6>
                <h2><?= formatMoney((float)$valorTotal->valor_venta) ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm bg-secondary text-white">
            <div class="card-body text-center">
                <h6>Valor Total (Precio Compra)</h6>
                <h2><?= formatMoney((float)$valorTotal->valor_compra) ?></h2>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($stockBajo)): ?>
<div class="card shadow-sm mb-4 border-danger">
    <div class="card-header bg-danger text-white"><i class="bi bi-exclamation-triangle me-2"></i>Productos con Stock Bajo (<?= count($stockBajo) ?>)</div>
    <div class="card-body p-0">
        <table class="table table-sm mb-0">
            <thead><tr><th>Producto</th><th>Sede</th><th>Stock</th><th>Mínimo</th><th>P. Venta</th></tr></thead>
            <tbody>
            <?php foreach ($stockBajo as $sb): ?>
            <tr class="table-danger">
                <td><strong><?= e($sb->nombre) ?></strong></td>
                <td><?= e($sb->sede_nombre) ?></td>
                <td><span class="badge bg-danger"><?= $sb->stock ?></span></td>
                <td><?= $sb->stock_minimo ?></td>
                <td><?= formatMoney((float)$sb->precio_venta) ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-header">Inventario Completo</div>
    <div class="card-body p-0">
        <table class="table table-hover table-sm mb-0">
            <thead class="table-dark"><tr><th>Producto</th><th>Sede</th><th>Categoría</th><th>Stock</th><th>P. Compra</th><th>P. Venta</th><th>Valor</th></tr></thead>
            <tbody>
            <?php foreach ($items as $i): ?>
            <tr class="<?= ($i->stock <= $i->stock_minimo && $i->activo) ? 'table-warning' : '' ?>">
                <td><?= e($i->nombre) ?></td>
                <td><?= e($i->sede_nombre) ?></td>
                <td><?= e($i->categoria ?? '-') ?></td>
                <td><?= $i->stock ?></td>
                <td><?= formatMoney((float)$i->precio_compra) ?></td>
                <td><?= formatMoney((float)$i->precio_venta) ?></td>
                <td><?= formatMoney($i->stock * (float)$i->precio_venta) ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
