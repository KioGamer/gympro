<h5 class="mb-3">Reporte de Membresías</h5>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm bg-success text-white">
            <div class="card-body text-center">
                <h6>Membresías Activas</h6>
                <h2><?= $activas->total ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header">Distribución por Tipo</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Plan</th><th>Activas</th><th>Ingresos</th></tr></thead>
                    <tbody>
                    <?php foreach ($porTipo as $t): ?>
                    <tr>
                        <td><?= e($t->nombre) ?></td>
                        <td><span class="badge bg-primary"><?= $t->cantidad ?></span></td>
                        <td><?= formatMoney((float)$t->ingresos) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-warning text-dark"><i class="bi bi-exclamation-triangle me-2"></i>Membresías por Vencer (próximos 7 días)</div>
    <div class="card-body p-0">
        <table class="table table-hover table-sm mb-0">
            <thead><tr><th>Cliente</th><th>Plan</th><th>Sede</th><th>Vence</th><th>Pagado</th></tr></thead>
            <tbody>
            <?php if (empty($porVencer)): ?>
                <tr><td colspan="5" class="text-center text-muted py-3">No hay membresías por vencer.</td></tr>
            <?php else: ?>
                <?php foreach ($porVencer as $pv): ?>
                <tr>
                    <td><?= e($pv->nombre . ' ' . $pv->apellido) ?></td>
                    <td><?= e($pv->membresia_nombre) ?></td>
                    <td><?= e($pv->sede_nombre) ?></td>
                    <td class="text-danger fw-bold"><?= formatDate($pv->fecha_fin) ?></td>
                    <td><?= formatMoney((float)$pv->precio_pagado) ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
