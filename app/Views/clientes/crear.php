<?php use App\Core\Auth; ?>
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow-sm">
            <div class="card-header"><i class="bi bi-person-plus me-2"></i>Nuevo Cliente</div>
            <div class="card-body">
                <form action="/clientes/crear" method="POST">
                    <input type="hidden" name="_csrf_token" value="<?= e($csrf) ?>">

                    <?php if (!Auth::sedeId() && !empty($sedes)): ?>
                    <div class="mb-3">
                        <label class="form-label">Sede de Registro *</label>
                        <select name="sede_registro_id" class="form-select" required>
                            <option value="">Seleccionar...</option>
                            <?php foreach ($sedes as $s): ?>
                            <option value="<?= $s->id ?>"><?= e($s->nombre) ?><?= isset($s->empresa_nombre) ? ' - ' . e($s->empresa_nombre) : '' ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Identidad (DNI)</label>
                            <input type="text" name="identidad" class="form-control" placeholder="0000-0000-00000">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Nombre *</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Apellido *</label>
                            <input type="text" name="apellido" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="telefono" class="form-control">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Fecha Nac.</label>
                            <input type="date" name="fecha_nacimiento" class="form-control">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Género</label>
                            <select name="genero" class="form-select">
                                <option value="">-</option>
                                <option value="M">Masculino</option>
                                <option value="F">Femenino</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Dirección</label>
                        <textarea name="direccion" class="form-control" rows="2"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Contacto de Emergencia</label>
                            <input type="text" name="contacto_emergencia" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Teléfono Emergencia</label>
                            <input type="text" name="telefono_emergencia" class="form-control">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Condición Médica</label>
                        <textarea name="condicion_medica" class="form-control" rows="2" placeholder="Lesiones, alergias, medicamentos..."></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Registrar Cliente</button>
                        <a href="/clientes" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
