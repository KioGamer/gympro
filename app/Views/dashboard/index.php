<?php use App\Core\Auth; ?>

<?php if (Auth::isSuperAdmin()): ?>
<!-- Dashboard SuperAdmin -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-white-50">Empresas</h6>
                        <h2 class="mb-0"><?= $total_empresas ?? 0 ?></h2>
                    </div>
                    <i class="bi bi-building" style="font-size: 2.5rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-white-50">Sedes</h6>
                        <h2 class="mb-0"><?= $total_sedes ?? 0 ?></h2>
                    </div>
                    <i class="bi bi-geo-alt" style="font-size: 2.5rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-white-50">Usuarios</h6>
                        <h2 class="mb-0"><?= $total_usuarios ?? 0 ?></h2>
                    </div>
                    <i class="bi bi-people" style="font-size: 2.5rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-warning text-dark">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-dark-50">Pagos Pendientes</h6>
                        <h2 class="mb-0"><?= $pagos_pendientes ?? 0 ?></h2>
                    </div>
                    <i class="bi bi-credit-card" style="font-size: 2.5rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<?php elseif (Auth::isDueno()): ?>
<!-- Dashboard Dueño -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted"><i class="bi bi-geo-alt me-1"></i> Sedes</h6>
                <h2 class="text-primary"><?= $total_sedes ?? 0 ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted"><i class="bi bi-person-badge me-1"></i> Clientes</h6>
                <h2 class="text-success"><?= $total_clientes ?? 0 ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted"><i class="bi bi-card-checklist me-1"></i> Activos</h6>
                <h2 class="text-info"><?= $total_activos ?? 0 ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted"><i class="bi bi-cash me-1"></i> Ventas del Mes</h6>
                <h2 class="text-warning"><?= formatMoney((float)($ventas_mes ?? 0)) ?></h2>
            </div>
        </div>
    </div>
</div>

<?php else: ?>
<!-- Dashboard Gerente / Ventas -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted"><i class="bi bi-check2-circle me-1"></i> Asistencias Hoy</h6>
                <h2 class="text-primary"><?= $asistencias_hoy ?? 0 ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted"><i class="bi bi-cash me-1"></i> Ventas Hoy</h6>
                <h2 class="text-success"><?= formatMoney((float)($ventas_hoy ?? 0)) ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted"><i class="bi bi-person-badge me-1"></i> Total Clientes</h6>
                <h2 class="text-info"><?= $total_clientes ?? 0 ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted"><i class="bi bi-exclamation-triangle me-1"></i> Por Vencer (7d)</h6>
                <h2 class="text-danger"><?= $membresias_por_vencer ?? 0 ?></h2>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($stock_bajo)): ?>
<div class="card border-warning shadow-sm">
    <div class="card-header bg-warning text-dark">
        <i class="bi bi-exclamation-triangle me-2"></i>Alertas de Stock Bajo
    </div>
    <div class="card-body p-0">
        <table class="table table-sm mb-0">
            <thead><tr><th>Producto</th><th>Stock</th><th>Mínimo</th></tr></thead>
            <tbody>
            <?php foreach ($stock_bajo as $item): ?>
            <tr class="table-warning">
                <td><?= e($item->nombre) ?></td>
                <td><strong><?= $item->stock ?></strong></td>
                <td><?= $item->stock_minimo ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
<?php endif; ?>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header"><i class="bi bi-lightning me-2"></i>Acciones Rápidas</div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-auto">
                        <a href="/pos" class="btn btn-primary"><i class="bi bi-cart3 me-1"></i> Punto de Venta</a>
                    </div>
                    <div class="col-auto">
                        <a href="/asistencias" class="btn btn-success"><i class="bi bi-check2-circle me-1"></i> Check-in</a>
                    </div>
                    <div class="col-auto">
                        <a href="/clientes/crear" class="btn btn-info text-white"><i class="bi bi-person-plus me-1"></i> Nuevo Cliente</a>
                    </div>
                    <?php if (Auth::hasMinLevel(3)): ?>
                    <div class="col-auto">
                        <a href="/reportes" class="btn btn-warning"><i class="bi bi-graph-up me-1"></i> Reportes</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
