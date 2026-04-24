<?php use App\Core\Auth; ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header"><i class="bi bi-tags me-2"></i>Nuevo Combo / Oferta</div>
            <div class="card-body">
                <form action="/combos/crear" method="POST">
                    <input type="hidden" name="_csrf_token" value="<?= e($csrf) ?>">
                    <?php if (Auth::isSuperAdmin() && !empty($empresas)): ?>
                    <div class="mb-3">
                        <label class="form-label">Empresa *</label>
                        <select name="empresa_id" class="form-select" required>
                            <option value="">Seleccionar...</option>
                            <?php foreach ($empresas as $emp): ?>
                            <option value="<?= $emp->id ?>"><?= e($emp->nombre) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">Nombre *</label>
                        <input type="text" name="nombre" class="form-control" placeholder="Ej: Plan Pareja" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tipo *</label>
                            <select name="tipo" class="form-select" required>
                                <option value="porcentaje">Porcentaje</option>
                                <option value="monto_fijo">Monto Fijo</option>
                                <option value="2x1">2x1</option>
                                <option value="combo">Combo</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Valor Descuento</label>
                            <input type="number" name="valor_descuento" class="form-control" step="0.01" value="0">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Mín. Personas</label>
                            <input type="number" name="min_personas" class="form-control" value="1" min="1">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Membresía (opcional)</label>
                            <select name="membresia_id" class="form-select">
                                <option value="">Todas</option>
                                <?php foreach ($membresias as $m): ?>
                                <option value="<?= $m->id ?>"><?= e($m->nombre) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Fecha Inicio</label>
                            <input type="date" name="fecha_inicio" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Fecha Fin</label>
                            <input type="date" name="fecha_fin" class="form-control">
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Guardar</button>
                        <a href="/combos" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
