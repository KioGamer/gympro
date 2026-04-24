<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow-sm">
            <div class="card-header"><i class="bi bi-person-gear me-2"></i>Editar Cliente</div>
            <div class="card-body">
                <form action="/clientes/editar/<?= $cliente->id ?>" method="POST">
                    <input type="hidden" name="_csrf_token" value="<?= e($csrf) ?>">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Identidad</label>
                            <input type="text" name="identidad" class="form-control" value="<?= e($cliente->identidad) ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Nombre *</label>
                            <input type="text" name="nombre" class="form-control" value="<?= e($cliente->nombre) ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Apellido *</label>
                            <input type="text" name="apellido" class="form-control" value="<?= e($cliente->apellido) ?>" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= e($cliente->email) ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="telefono" class="form-control" value="<?= e($cliente->telefono) ?>">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Fecha Nac.</label>
                            <input type="date" name="fecha_nacimiento" class="form-control" value="<?= e($cliente->fecha_nacimiento) ?>">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Género</label>
                            <select name="genero" class="form-select">
                                <option value="">-</option>
                                <option value="M" <?= $cliente->genero === 'M' ? 'selected' : '' ?>>M</option>
                                <option value="F" <?= $cliente->genero === 'F' ? 'selected' : '' ?>>F</option>
                                <option value="Otro" <?= $cliente->genero === 'Otro' ? 'selected' : '' ?>>Otro</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Dirección</label>
                        <textarea name="direccion" class="form-control" rows="2"><?= e($cliente->direccion) ?></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Contacto Emergencia</label>
                            <input type="text" name="contacto_emergencia" class="form-control" value="<?= e($cliente->contacto_emergencia) ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tel. Emergencia</label>
                            <input type="text" name="telefono_emergencia" class="form-control" value="<?= e($cliente->telefono_emergencia) ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Estado</label>
                            <select name="activo" class="form-select">
                                <option value="1" <?= $cliente->activo ? 'selected' : '' ?>>Activo</option>
                                <option value="0" <?= !$cliente->activo ? 'selected' : '' ?>>Inactivo</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Condición Médica</label>
                        <textarea name="condicion_medica" class="form-control" rows="2"><?= e($cliente->condicion_medica) ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Actualizar</button>
                        <a href="/clientes" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
