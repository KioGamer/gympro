<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header"><i class="bi bi-receipt me-2"></i>Editar Configuración CAI</div>
            <div class="card-body">
                <form action="/facturacion/editar/<?= $config->id ?>" method="POST">
                    <input type="hidden" name="_csrf_token" value="<?= e($csrf) ?>">
                    <div class="mb-3">
                        <label class="form-label">Tipo Documento</label>
                        <select name="tipo_documento" class="form-select">
                            <option value="factura" <?= $config->tipo_documento === 'factura' ? 'selected' : '' ?>>Factura</option>
                            <option value="recibo" <?= $config->tipo_documento === 'recibo' ? 'selected' : '' ?>>Recibo</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">CAI *</label>
                        <input type="text" name="cai" class="form-control font-monospace" value="<?= e($config->cai) ?>" required>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Rango Inicio</label>
                            <input type="text" name="rango_inicio" class="form-control font-monospace" value="<?= e($config->rango_inicio) ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Rango Fin</label>
                            <input type="text" name="rango_fin" class="form-control font-monospace" value="<?= e($config->rango_fin) ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Número Actual</label>
                            <input type="text" name="numero_actual" class="form-control font-monospace" value="<?= e($config->numero_actual) ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Fecha Límite</label>
                            <input type="date" name="fecha_limite" class="form-control" value="<?= e($config->fecha_limite) ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Punto Emisión</label>
                            <input type="text" name="punto_emision" class="form-control" value="<?= e($config->punto_emision) ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Estado</label>
                            <select name="activo" class="form-select">
                                <option value="1" <?= $config->activo ? 'selected' : '' ?>>Activo</option>
                                <option value="0" <?= !$config->activo ? 'selected' : '' ?>>Inactivo</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Actualizar</button>
                        <a href="/facturacion" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
