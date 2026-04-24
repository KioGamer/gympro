<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header"><i class="bi bi-person-gear me-2"></i>Editar Usuario</div>
            <div class="card-body">
                <form action="/usuarios/editar/<?= $usuario->id ?>" method="POST">
                    <input type="hidden" name="_csrf_token" value="<?= e($csrf) ?>">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" name="nombre" class="form-control" value="<?= e($usuario->nombre) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Apellido</label>
                            <input type="text" name="apellido" class="form-control" value="<?= e($usuario->apellido) ?>" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nueva Contraseña</label>
                            <input type="password" name="password" class="form-control" minlength="8" placeholder="Dejar vacío para no cambiar">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Sede</label>
                            <select name="sede_id" class="form-select">
                                <option value="">Sin sede</option>
                                <?php foreach ($sedes as $s): ?>
                                <option value="<?= $s->id ?>" <?= $usuario->sede_id == $s->id ? 'selected' : '' ?>><?= e($s->nombre) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Estado</label>
                            <select name="activo" class="form-select">
                                <option value="1" <?= $usuario->activo ? 'selected' : '' ?>>Activo</option>
                                <option value="0" <?= !$usuario->activo ? 'selected' : '' ?>>Inactivo</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="telefono" class="form-control" value="<?= e($usuario->telefono) ?>">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Actualizar</button>
                        <a href="/usuarios" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
