<?php use App\Core\Auth; ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header"><i class="bi bi-person-plus me-2"></i>Nuevo Usuario</div>
            <div class="card-body">
                <form action="/usuarios/crear" method="POST">
                    <input type="hidden" name="_csrf_token" value="<?= e($csrf) ?>">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nombre *</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Apellido *</label>
                            <input type="text" name="apellido" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Contraseña *</label>
                            <input type="password" name="password" class="form-control" minlength="8" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Rol *</label>
                            <select name="rol_id" class="form-select" required>
                                <option value="">Seleccionar...</option>
                                <?php foreach ($roles as $rol): ?>
                                <option value="<?= $rol->id ?>"><?= e(ucfirst($rol->nombre)) ?> — <?= e($rol->descripcion) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php if (Auth::isSuperAdmin() && !empty($empresas)): ?>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Empresa</label>
                            <select name="empresa_id" class="form-select">
                                <option value="">Sin empresa</option>
                                <?php foreach ($empresas as $emp): ?>
                                <option value="<?= $emp->id ?>"><?= e($emp->nombre) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php endif; ?>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Sede</label>
                            <select name="sede_id" class="form-select">
                                <option value="">Sin sede</option>
                                <?php foreach ($sedes as $sede): ?>
                                <option value="<?= $sede->id ?>"><?= e($sede->nombre) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="telefono" class="form-control">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Guardar</button>
                        <a href="/usuarios" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
