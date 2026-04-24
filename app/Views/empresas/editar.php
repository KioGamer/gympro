<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header"><i class="bi bi-building me-2"></i>Editar Empresa</div>
            <div class="card-body">
                <form action="/empresas/editar/<?= $empresa->id ?>" method="POST">
                    <input type="hidden" name="_csrf_token" value="<?= e($csrf) ?>">

                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Nombre *</label>
                            <input type="text" name="nombre" class="form-control" value="<?= e($empresa->nombre) ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">RTN</label>
                            <input type="text" name="nit_rtn" class="form-control" value="<?= e($empresa->nit_rtn) ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Dirección</label>
                        <textarea name="direccion" class="form-control" rows="2"><?= e($empresa->direccion) ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="telefono" class="form-control" value="<?= e($empresa->telefono) ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= e($empresa->email) ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Límite Sedes</label>
                            <input type="number" name="limite_sedes" class="form-control" value="<?= $empresa->limite_sedes ?>" min="1">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Estado</label>
                            <select name="activa" class="form-select">
                                <option value="1" <?= $empresa->activa ? 'selected' : '' ?>>Activa</option>
                                <option value="0" <?= !$empresa->activa ? 'selected' : '' ?>>Inactiva</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Actualizar</button>
                        <a href="/empresas" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
