<?php use App\Core\Auth; ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header"><i class="bi bi-box-seam me-2"></i>Nuevo Producto</div>
            <div class="card-body">
                <form action="/inventario/crear" method="POST">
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

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Código de Barras</label>
                            <input type="text" name="codigo_barras" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Nombre *</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Categoría</label>
                            <input type="text" name="categoria" class="form-control" placeholder="Suplementos, Ropa...">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Precio Compra</label>
                            <div class="input-group"><span class="input-group-text">L.</span>
                            <input type="number" name="precio_compra" class="form-control" step="0.01" value="0"></div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Precio Venta *</label>
                            <div class="input-group"><span class="input-group-text">L.</span>
                            <input type="number" name="precio_venta" class="form-control" step="0.01" value="0" required></div>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Stock</label>
                            <input type="number" name="stock" class="form-control" value="0" min="0">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Stock Mín.</label>
                            <input type="number" name="stock_minimo" class="form-control" value="5" min="0">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Unidad</label>
                            <input type="text" name="unidad" class="form-control" value="unidad">
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Guardar</button>
                        <a href="/inventario" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
