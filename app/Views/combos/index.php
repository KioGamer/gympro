<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Combos y Ofertas</h5>
    <a href="/combos/crear" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Nuevo Combo</a>
</div>
<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr><th>ID</th><th>Nombre</th><th>Tipo</th><th>Descuento</th><th>Mín. Personas</th><th>Vigencia</th><th>Estado</th><th>Acciones</th></tr>
            </thead>
            <tbody>
            <?php foreach ($combos as $c): ?>
            <tr>
                <td><?= $c->id ?></td>
                <td><strong><?= e($c->nombre) ?></strong></td>
                <td><span class="badge bg-info"><?= e($c->tipo) ?></span></td>
                <td><?= $c->tipo === 'porcentaje' ? $c->valor_descuento . '%' : formatMoney((float)$c->valor_descuento) ?></td>
                <td><?= $c->min_personas ?></td>
                <td><?= $c->fecha_inicio ? formatDate($c->fecha_inicio) . ' - ' . formatDate($c->fecha_fin) : 'Indefinida' ?></td>
                <td><?= badgeEstado($c->activo ? 'activo' : 'cancelada') ?></td>
                <td>
                    <a href="/combos/editar/<?= $c->id ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="/combos/eliminar/<?= $c->id ?>" class="d-inline" onsubmit="return confirm('¿Eliminar?')">
                        <?= csrf_field() ?>
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
