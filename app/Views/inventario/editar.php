<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header"><i class="bi bi-box-seam me-2"></i>Editar Producto</div>
            <div class="card-body">
                <form action="/inventario/editar/<?= $item->id ?>" method="POST">
                    <input type="hidden" name="_csrf_token" value="<?= e($csrf) ?>">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Código de Barras</label>
                            <input type="text" name="codigo_barras" class="form-control" value="<?= e($item->codigo_barras) ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Nombre *</label>
                            <input type="text" name="nombre" class="form-control" value="<?= e($item->nombre) ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Categoría</label>
                            <input type="text" name="categoria" class="form-control" value="<?= e($item->categoria) ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="2"><?= e($item->descripcion) ?></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">P. Compra</label>
                            <div class="input-group"><span class="input-group-text">L.</span>
                            <input type="number" name="precio_compra" class="form-control" value="<?= $item->precio_compra ?>" step="0.01"></div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">P. Venta</label>
                            <div class="input-group"><span class="input-group-text">L.</span>
                            <input type="number" name="precio_venta" class="form-control" value="<?= $item->precio_venta ?>" step="0.01"></div>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Stock Mín.</label>
                            <input type="number" name="stock_minimo" class="form-control" value="<?= $item->stock_minimo ?>">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Unidad</label>
                            <input type="text" name="unidad" class="form-control" value="<?= e($item->unidad) ?>">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Estado</label>
                            <select name="activo" class="form-select">
                                <option value="1" <?= $item->activo ? 'selected' : '' ?>>Activo</option>
                                <option value="0" <?= !$item->activo ? 'selected' : '' ?>>Inactivo</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Actualizar</button>
                        <a href="/inventario" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
