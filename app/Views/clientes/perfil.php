<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm mb-3">
            <div class="card-body text-center">
                <i class="bi bi-person-circle text-primary" style="font-size: 4rem;"></i>
                <h4 class="mt-2"><?= e($cliente->nombre . ' ' . $cliente->apellido) ?></h4>
                <p class="text-muted mb-1"><i class="bi bi-card-text me-1"></i> <?= e($cliente->identidad ?? 'Sin identidad') ?></p>
                <p class="text-muted mb-1"><i class="bi bi-telephone me-1"></i> <?= e($cliente->telefono ?? '-') ?></p>
                <p class="text-muted"><i class="bi bi-envelope me-1"></i> <?= e($cliente->email ?? '-') ?></p>
                <?= badgeEstado($cliente->activo ? 'activo' : 'cancelada') ?>
            </div>
        </div>
        <?php if ($cliente->condicion_medica): ?>
        <div class="card shadow-sm mb-3 border-warning">
            <div class="card-header bg-warning text-dark"><i class="bi bi-heart-pulse me-2"></i>Condición Médica</div>
            <div class="card-body"><p class="mb-0"><?= e($cliente->condicion_medica) ?></p></div>
        </div>
        <?php endif; ?>
    </div>

    <div class="col-md-8">
        <!-- Membresías -->
        <div class="card shadow-sm mb-3">
            <div class="card-header"><i class="bi bi-card-checklist me-2"></i>Membresías</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Plan</th><th>Inicio</th><th>Fin</th><th>Pagado</th><th>Estado</th></tr></thead>
                    <tbody>
                    <?php if (empty($membresias)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-3">Sin membresías</td></tr>
                    <?php else: ?>
                        <?php foreach ($membresias as $m): ?>
                        <tr>
                            <td><?= e($m->membresia_nombre) ?></td>
                            <td><?= formatDate($m->fecha_inicio) ?></td>
                            <td><?= formatDate($m->fecha_fin) ?></td>
                            <td><?= formatMoney((float)$m->precio_pagado) ?></td>
                            <td><?= badgeEstado($m->estado) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Últimas Asistencias -->
        <div class="card shadow-sm">
            <div class="card-header"><i class="bi bi-check2-circle me-2"></i>Últimas Asistencias</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Fecha/Hora</th><th>Sede</th><th>Tipo</th></tr></thead>
                    <tbody>
                    <?php if (empty($asistencias)): ?>
                        <tr><td colspan="3" class="text-center text-muted py-3">Sin registros</td></tr>
                    <?php else: ?>
                        <?php foreach ($asistencias as $a): ?>
                        <tr>
                            <td><?= formatDateTime($a->fecha_hora) ?></td>
                            <td><?= e($a->sede_nombre) ?></td>
                            <td><span class="badge bg-<?= $a->tipo === 'entrada' ? 'success' : 'secondary' ?>"><?= ucfirst($a->tipo) ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
