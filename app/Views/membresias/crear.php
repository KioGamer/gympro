<?php use App\Core\Auth; ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header"><i class="bi bi-card-checklist me-2"></i>Nueva Membresía</div>
            <div class="card-body">
                <form action="/membresias/crear" method="POST">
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
                        <label class="form-label">Nombre del Plan *</label>
                        <input type="text" name="nombre" class="form-control" placeholder="Ej: Mensual, Trimestral..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Duración (días) *</label>
                            <input type="number" name="duracion_dias" class="form-control" value="30" min="1" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Precio *</label>
                            <div class="input-group">
                                <span class="input-group-text">L.</span>
                                <input type="number" name="precio" class="form-control" step="0.01" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Moneda</label>
                            <select name="moneda" class="form-select">
                                <option value="HNL" selected>Lempira (HNL)</option>
                                <option value="USD">Dólar (USD)</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Guardar</button>
                        <a href="/membresias" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
