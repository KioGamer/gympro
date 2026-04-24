<?php use App\Core\Auth; ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header"><i class="bi bi-receipt me-2"></i>Nueva Configuración CAI</div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>Configure los rangos de facturación proporcionados por la SAR (Honduras).
                    Si no tiene CAI, puede usar modo "Recibo Simple".
                </div>
                <form action="/facturacion/crear" method="POST">
                    <input type="hidden" name="_csrf_token" value="<?= e($csrf) ?>">

                    <?php if (!Auth::sedeId() && !empty($sedes)): ?>
                    <div class="mb-3">
                        <label class="form-label">Sede *</label>
                        <select name="sede_id" class="form-select" required>
                            <option value="">Seleccionar...</option>
                            <?php foreach ($sedes as $s): ?>
                            <option value="<?= $s->id ?>"><?= e($s->nombre) ?><?= isset($s->empresa_nombre) ? ' - ' . e($s->empresa_nombre) : '' ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Tipo de Documento</label>
                        <select name="tipo_documento" class="form-select">
                            <option value="factura">Factura (con CAI)</option>
                            <option value="recibo">Recibo Simple</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">CAI (Clave de Autorización) *</label>
                        <input type="text" name="cai" class="form-control font-monospace" placeholder="XXXXXX-XXXXXX-XXXXXX-XXXXXX-XXXXXX-XX" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Rango Inicio *</label>
                            <input type="text" name="rango_inicio" class="form-control font-monospace" placeholder="000-001-01-00000001" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Rango Fin *</label>
                            <input type="text" name="rango_fin" class="form-control font-monospace" placeholder="000-001-01-00001000" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha Límite de Emisión *</label>
                            <input type="date" name="fecha_limite" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Punto de Emisión</label>
                            <input type="text" name="punto_emision" class="form-control" value="001">
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Guardar</button>
                        <a href="/facturacion" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
