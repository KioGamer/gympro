<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Reporte de Ventas</h5>
    <form method="GET" class="d-flex gap-2">
        <input type="date" name="desde" class="form-control form-control-sm" value="<?= e($desde) ?>">
        <input type="date" name="hasta" class="form-control form-control-sm" value="<?= e($hasta) ?>">
        <button class="btn btn-sm btn-primary">Filtrar</button>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm bg-primary text-white">
            <div class="card-body text-center">
                <h6>Total Ventas</h6>
                <h3><?= $resumen->total_ventas ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm bg-success text-white">
            <div class="card-body text-center">
                <h6>Ingresos</h6>
                <h3><?= formatMoney((float)$resumen->ingresos) ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm bg-warning text-dark">
            <div class="card-body text-center">
                <h6>Descuentos</h6>
                <h3><?= formatMoney((float)$resumen->descuentos) ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm bg-info text-white">
            <div class="card-body text-center">
                <h6>Impuestos</h6>
                <h3><?= formatMoney((float)$resumen->impuestos) ?></h3>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header">Ventas por Método de Pago</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Método</th><th>Cantidad</th><th>Monto</th></tr></thead>
                    <tbody>
                    <?php foreach ($porMetodo as $pm): ?>
                    <tr>
                        <td><?= ucfirst(e($pm->metodo_pago)) ?></td>
                        <td><?= $pm->cantidad ?></td>
                        <td><?= formatMoney((float)$pm->monto) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header">Detalle de Ventas</div>
    <div class="card-body p-0">
        <table class="table table-hover table-sm mb-0">
            <thead class="table-dark">
                <tr><th>ID</th><th>Fecha</th><th>Sede</th><th>Vendedor</th><th>Subtotal</th><th>Desc.</th><th>Total</th><th>Pago</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($ventas as $v): ?>
            <tr>
                <td><?= $v->id ?></td>
                <td><small><?= formatDateTime($v->created_at) ?></small></td>
                <td><?= e($v->sede_nombre) ?></td>
                <td><?= e($v->vendedor) ?></td>
                <td><?= formatMoney((float)$v->subtotal) ?></td>
                <td><?= $v->descuento > 0 ? formatMoney((float)$v->descuento) : '-' ?></td>
                <td><strong><?= formatMoney((float)$v->total) ?></strong></td>
                <td><span class="badge bg-secondary"><?= ucfirst(e($v->metodo_pago)) ?></span></td>
                <td><a href="/pos/ticket/<?= $v->id ?>" target="_blank" class="btn btn-sm btn-outline-info"><i class="bi bi-printer"></i></a></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
