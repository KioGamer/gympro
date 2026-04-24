<div class="row">
    <!-- Panel izquierdo: Items -->
    <div class="col-md-7">
        <?php if (!$caja): ?>
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle me-2"></i>Debe abrir una caja antes de vender.
            <a href="/cajas" class="alert-link">Abrir Caja</a>
        </div>
        <?php endif; ?>

        <!-- Membresías -->
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-primary text-white"><i class="bi bi-card-checklist me-2"></i>Membresías</div>
            <div class="card-body">
                <div class="row g-2">
                    <?php foreach ($membresias as $m): ?>
                    <div class="col-md-4">
                        <button type="button" class="btn btn-outline-primary w-100 pos-add-item"
                                data-tipo="membresia" data-id="<?= $m->id ?>"
                                data-nombre="<?= e($m->nombre) ?>" data-precio="<?= $m->precio ?>">
                            <strong><?= e($m->nombre) ?></strong><br>
                            <small><?= formatMoney((float)$m->precio) ?> / <?= $m->duracion_dias ?>d</small>
                        </button>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Productos -->
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-success text-white"><i class="bi bi-box-seam me-2"></i>Productos</div>
            <div class="card-body">
                <div class="row g-2">
                    <?php foreach ($productos as $p): ?>
                    <div class="col-md-3">
                        <button type="button" class="btn btn-outline-success w-100 pos-add-item"
                                data-tipo="producto" data-id="<?= $p->id ?>"
                                data-nombre="<?= e($p->nombre) ?>" data-precio="<?= $p->precio_venta ?>" data-stock="<?= $p->stock ?>">
                            <strong><?= e($p->nombre) ?></strong><br>
                            <small><?= formatMoney((float)$p->precio_venta) ?> (<?= $p->stock ?>)</small>
                        </button>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Panel derecho: Carrito -->
    <div class="col-md-5">
        <div class="card shadow-sm sticky-top" style="top: 80px;">
            <div class="card-header bg-dark text-white">
                <i class="bi bi-cart3 me-2"></i>Venta Actual
            </div>
            <div class="card-body p-0">
                <!-- Búsqueda de cliente -->
                <div class="p-3 border-bottom">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                        <input type="text" id="pos-cliente-search" class="form-control" placeholder="Buscar cliente...">
                    </div>
                    <div id="pos-cliente-info" class="mt-1 small text-muted"></div>
                    <input type="hidden" id="pos-cliente-id" value="">
                </div>

                <!-- Items del carrito -->
                <div id="pos-cart-items" class="list-group list-group-flush" style="max-height: 300px; overflow-y: auto;">
                    <div class="list-group-item text-center text-muted py-4" id="pos-empty-msg">
                        <i class="bi bi-cart-x" style="font-size: 2rem;"></i><br>Carrito vacío
                    </div>
                </div>

                <!-- Combo/Descuento -->
                <div class="p-3 border-top">
                    <select id="pos-combo" class="form-select form-select-sm">
                        <option value="">Sin combo/descuento</option>
                        <?php foreach ($combos as $c): ?>
                        <option value="<?= $c->id ?>" data-tipo="<?= e($c->tipo) ?>" data-valor="<?= $c->valor_descuento ?>" data-min="<?= $c->min_personas ?>">
                            <?= e($c->nombre) ?> (<?= $c->tipo === 'porcentaje' ? $c->valor_descuento.'%' : formatMoney((float)$c->valor_descuento) ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Totales -->
                <div class="p-3 bg-light border-top">
                    <div class="d-flex justify-content-between"><span>Subtotal:</span><span id="pos-subtotal">L. 0.00</span></div>
                    <div class="d-flex justify-content-between text-danger"><span>Descuento:</span><span id="pos-descuento">- L. 0.00</span></div>
                    <div class="d-flex justify-content-between"><span>ISV (15%):</span><span id="pos-impuesto">L. 0.00</span></div>
                    <hr class="my-1">
                    <div class="d-flex justify-content-between fw-bold fs-5"><span>TOTAL:</span><span id="pos-total">L. 0.00</span></div>
                </div>

                <!-- Método de pago y procesar -->
                <div class="p-3 border-top">
                    <div class="row g-2 mb-2">
                        <div class="col">
                            <select id="pos-metodo-pago" class="form-select form-select-sm">
                                <option value="efectivo">Efectivo</option>
                                <option value="tarjeta">Tarjeta</option>
                                <option value="transferencia">Transferencia</option>
                                <option value="mixto">Mixto</option>
                            </select>
                        </div>
                    </div>
                    <button id="pos-procesar" class="btn btn-success w-100" <?= !$caja ? 'disabled' : '' ?>>
                        <i class="bi bi-check-circle me-2"></i>Procesar Venta
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
