<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Gestión de Cajas</h5>
    <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalAbrirCaja">
        <i class="bi bi-box-arrow-in-down me-1"></i> Abrir Caja
    </button>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr><th>ID</th><th>Usuario</th><th>Apertura</th><th>M. Apertura</th><th>M. Cierre</th><th>Diferencia</th><th>Estado</th><th>Acciones</th></tr>
            </thead>
            <tbody>
            <?php foreach ($cajas as $c): ?>
            <tr>
                <td><?= $c->id ?></td>
                <td><?= e($c->usuario_nombre) ?></td>
                <td><small><?= formatDateTime($c->apertura_at) ?></small></td>
                <td><?= formatMoney((float)$c->monto_apertura) ?></td>
                <td><?= $c->monto_cierre !== null ? formatMoney((float)$c->monto_cierre) : '-' ?></td>
                <td>
                    <?php if ($c->diferencia !== null): ?>
                    <span class="text-<?= $c->diferencia >= 0 ? 'success' : 'danger' ?>"><?= formatMoney((float)$c->diferencia) ?></span>
                    <?php else: ?>-<?php endif; ?>
                </td>
                <td><?= badgeEstado($c->estado) ?></td>
                <td>
                    <?php if ($c->estado === 'abierta'): ?>
                    <button class="btn btn-sm btn-warning cerrar-caja-btn" data-id="<?= $c->id ?>" data-bs-toggle="modal" data-bs-target="#modalCerrarCaja">
                        <i class="bi bi-box-arrow-up"></i> Cerrar
                    </button>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Abrir Caja -->
<div class="modal fade" id="modalAbrirCaja">
    <div class="modal-dialog">
        <form method="POST" action="/cajas/abrir" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header"><h5 class="modal-title">Abrir Caja</h5></div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Monto de Apertura</label>
                    <div class="input-group"><span class="input-group-text">L.</span>
                    <input type="number" name="monto_apertura" class="form-control" step="0.01" value="0" required></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-success">Abrir Caja</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Cerrar Caja -->
<div class="modal fade" id="modalCerrarCaja">
    <div class="modal-dialog">
        <form method="POST" id="formCerrarCaja" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header"><h5 class="modal-title">Cerrar Caja</h5></div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Monto de Cierre (conteo físico)</label>
                    <div class="input-group"><span class="input-group-text">L.</span>
                    <input type="number" name="monto_cierre" class="form-control" step="0.01" required></div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Notas</label>
                    <textarea name="notas" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-warning">Cerrar Caja</button>
            </div>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.cerrar-caja-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.getElementById('formCerrarCaja').action = '/cajas/cerrar/' + this.dataset.id;
    });
});
</script>
