<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Configuración Facturación CAI</h5>
    <a href="/facturacion/crear" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Nueva Config. CAI</a>
</div>
<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr><th>ID</th><th>Sede</th><th>CAI</th><th>Rango</th><th>Actual</th><th>Fecha Límite</th><th>Estado</th><th>Acciones</th></tr>
            </thead>
            <tbody>
            <?php foreach ($configs as $c): ?>
            <tr class="<?= strtotime($c->fecha_limite) < time() ? 'table-danger' : '' ?>">
                <td><?= $c->id ?></td>
                <td><?= e($c->sede_nombre) ?></td>
                <td><small class="font-monospace"><?= e($c->cai) ?></small></td>
                <td><small><?= e($c->rango_inicio) ?> — <?= e($c->rango_fin) ?></small></td>
                <td><strong><?= e($c->numero_actual) ?></strong></td>
                <td><?= formatDate($c->fecha_limite) ?></td>
                <td><?= badgeEstado($c->activo ? 'activo' : 'cancelada') ?></td>
                <td><a href="/facturacion/editar/<?= $c->id ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
