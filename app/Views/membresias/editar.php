<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header"><i class="bi bi-card-checklist me-2"></i>Editar Membresía</div>
            <div class="card-body">
                <form action="/membresias/editar/<?= $membresia->id ?>" method="POST">
                    <input type="hidden" name="_csrf_token" value="<?= e($csrf) ?>">
                    <div class="mb-3">
                        <label class="form-label">Nombre *</label>
                        <input type="text" name="nombre" class="form-control" value="<?= e($membresia->nombre) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="2"><?= e($membresia->descripcion) ?></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Duración (días)</label>
                            <input type="number" name="duracion_dias" class="form-control" value="<?= $membresia->duracion_dias ?>" min="1">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Precio</label>
                            <div class="input-group">
                                <span class="input-group-text">L.</span>
                                <input type="number" name="precio" class="form-control" value="<?= $membresia->precio ?>" step="0.01">
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Estado</label>
                            <select name="activa" class="form-select">
                                <option value="1" <?= $membresia->activa ? 'selected' : '' ?>>Activa</option>
                                <option value="0" <?= !$membresia->activa ? 'selected' : '' ?>>Inactiva</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Actualizar</button>
                        <a href="/membresias" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
