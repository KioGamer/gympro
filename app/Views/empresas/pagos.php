<h5 class="mb-3">Pagos de Sedes</h5>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Empresa</th>
                    <th>Sedes</th>
                    <th>Monto</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($pagos as $pago): ?>
            <tr>
                <td><?= $pago->id ?></td>
                <td><?= e($pago->empresa_nombre) ?></td>
                <td><?= $pago->cantidad_sedes ?></td>
                <td><?= formatMoney((float)$pago->monto) ?></td>
                <td><?= badgeEstado($pago->estado) ?></td>
                <td><?= formatDate($pago->created_at) ?></td>
                <td>
                    <?php if ($pago->estado === 'pendiente'): ?>
                    <form method="POST" action="/pagos-sedes/aprobar/<?= $pago->id ?>" class="d-inline">
                        <?= csrf_field() ?>
                        <button class="btn btn-sm btn-success" onclick="return confirm('¿Aprobar pago?')"><i class="bi bi-check-lg"></i></button>
                    </form>
                    <form method="POST" action="/pagos-sedes/rechazar/<?= $pago->id ?>" class="d-inline">
                        <?= csrf_field() ?>
                        <button class="btn btn-sm btn-danger" onclick="return confirm('¿Rechazar pago?')"><i class="bi bi-x-lg"></i></button>
                    </form>
                    <?php else: ?>
                    <span class="text-muted small"><?= e($pago->aprobador_nombre ?? '-') ?></span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
