<div class="row">
    <div class="col-md-5">
        <div class="card shadow-sm mb-3">
            <div class="card-header"><i class="bi bi-arrow-left-right me-2"></i>Registrar Movimiento</div>
            <div class="card-body">
                <p><strong><?= e($item->nombre) ?></strong> — Stock actual: <span class="badge bg-<?= $item->stock <= $item->stock_minimo ? 'danger' : 'success' ?> fs-6"><?= $item->stock ?></span></p>
                <form action="/inventario/movimiento/<?= $item->id ?>" method="POST">
                    <input type="hidden" name="_csrf_token" value="<?= e($csrf) ?>">
                    <div class="mb-3">
                        <label class="form-label">Tipo</label>
                        <select name="tipo" class="form-select" required>
                            <option value="entrada">Entrada</option>
                            <option value="salida">Salida</option>
                            <option value="ajuste">Ajuste</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cantidad *</label>
                        <input type="number" name="cantidad" class="form-control" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Motivo</label>
                        <input type="text" name="motivo" class="form-control" placeholder="Compra, devolución, ajuste...">
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-save me-1"></i> Registrar</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header"><i class="bi bi-clock-history me-2"></i>Historial de Movimientos</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Fecha</th><th>Tipo</th><th>Cant.</th><th>Stock</th><th>Motivo</th><th>Usuario</th></tr></thead>
                    <tbody>
                    <?php foreach ($movimientos as $m): ?>
                    <tr>
                        <td><small><?= formatDateTime($m->created_at) ?></small></td>
                        <td><span class="badge bg-<?= $m->tipo === 'entrada' ? 'success' : ($m->tipo === 'salida' ? 'danger' : 'info') ?>"><?= ucfirst($m->tipo) ?></span></td>
                        <td><?= $m->cantidad ?></td>
                        <td><?= $m->stock_anterior ?> → <?= $m->stock_nuevo ?></td>
                        <td><small><?= e($m->motivo ?? '-') ?></small></td>
                        <td><small><?= e($m->usuario_nombre ?? '-') ?></small></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
