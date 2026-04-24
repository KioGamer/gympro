<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header"><i class="bi bi-tags me-2"></i>Editar Combo / Oferta</div>
            <div class="card-body">
                <form action="/combos/editar/<?= $combo->id ?>" method="POST">
                    <input type="hidden" name="_csrf_token" value="<?= e($csrf) ?>">
                    <div class="mb-3">
                        <label class="form-label">Nombre *</label>
                        <input type="text" name="nombre" class="form-control" value="<?= e($combo->nombre) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="2"><?= e($combo->descripcion) ?></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Tipo</label>
                            <select name="tipo" class="form-select">
                                <?php foreach (['porcentaje','monto_fijo','2x1','combo'] as $t): ?>
                                <option value="<?= $t ?>" <?= $combo->tipo === $t ? 'selected' : '' ?>><?= ucfirst($t) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Valor</label>
                            <input type="number" name="valor_descuento" class="form-control" value="<?= $combo->valor_descuento ?>" step="0.01">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Mín. Personas</label>
                            <input type="number" name="min_personas" class="form-control" value="<?= $combo->min_personas ?>" min="1">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Estado</label>
                            <select name="activo" class="form-select">
                                <option value="1" <?= $combo->activo ? 'selected' : '' ?>>Activo</option>
                                <option value="0" <?= !$combo->activo ? 'selected' : '' ?>>Inactivo</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Membresía</label>
                            <select name="membresia_id" class="form-select">
                                <option value="">Todas</option>
                                <?php foreach ($membresias as $m): ?>
                                <option value="<?= $m->id ?>" <?= $combo->membresia_id == $m->id ? 'selected' : '' ?>><?= e($m->nombre) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Fecha Inicio</label>
                            <input type="date" name="fecha_inicio" class="form-control" value="<?= e($combo->fecha_inicio) ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Fecha Fin</label>
                            <input type="date" name="fecha_fin" class="form-control" value="<?= e($combo->fecha_fin) ?>">
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Actualizar</button>
                        <a href="/combos" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
