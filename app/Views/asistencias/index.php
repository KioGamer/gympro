<div class="row">
    <div class="col-md-5">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-success text-white"><i class="bi bi-check2-circle me-2"></i>Registrar Check-in</div>
            <div class="card-body">
                <form action="/asistencias/checkin" method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Buscar por Identidad</label>
                        <input type="text" name="identidad" class="form-control" placeholder="0000-0000-00000">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">O buscar por nombre</label>
                        <div class="input-group">
                            <input type="text" id="checkin-search" class="form-control" placeholder="Nombre del cliente...">
                        </div>
                        <div id="checkin-results" class="list-group mt-1" style="position: absolute; z-index: 100;"></div>
                        <input type="hidden" name="cliente_id" id="checkin-cliente-id">
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-check-circle me-2"></i>Registrar Entrada
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-clock-history me-2"></i>Asistencias del día</span>
                    <form method="GET" class="d-flex gap-2">
                        <input type="date" name="fecha" class="form-control form-control-sm" value="<?= e($fecha) ?>">
                        <button class="btn btn-sm btn-primary">Filtrar</button>
                    </form>
                </div>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm table-hover mb-0">
                    <thead><tr><th>Hora</th><th>Cliente</th><th>Sede</th><th>Tipo</th></tr></thead>
                    <tbody>
                    <?php if (empty($asistencias)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-4">Sin registros para esta fecha.</td></tr>
                    <?php else: ?>
                        <?php foreach ($asistencias as $a): ?>
                        <tr>
                            <td><?= date('H:i', strtotime($a->fecha_hora)) ?></td>
                            <td><?= e($a->cliente_nombre . ' ' . $a->cliente_apellido) ?></td>
                            <td><?= e($a->sede_nombre ?? '-') ?></td>
                            <td><span class="badge bg-<?= $a->tipo === 'entrada' ? 'success' : 'secondary' ?>"><?= ucfirst($a->tipo) ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer text-muted small">
                Total: <?= count($asistencias) ?> registros
            </div>
        </div>
    </div>
</div>
