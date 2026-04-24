<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Sedes</h5>
    <a href="/sedes/crear" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Nueva Sede</a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr><th>ID</th><th>Nombre</th><th>Dirección</th><th>Teléfono</th><th>Estado</th><th>Acciones</th></tr>
            </thead>
            <tbody>
            <?php if (empty($sedes)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No hay sedes registradas.</td></tr>
            <?php else: ?>
                <?php foreach ($sedes as $sede): ?>
                <tr>
                    <td><?= $sede->id ?></td>
                    <td><strong><?= e($sede->nombre) ?></strong></td>
                    <td><?= e($sede->direccion) ?></td>
                    <td><?= e($sede->telefono) ?></td>
                    <td><?= badgeEstado($sede->activa ? 'activo' : 'cancelada') ?></td>
                    <td>
                        <a href="/sedes/editar/<?= $sede->id ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="/sedes/eliminar/<?= $sede->id ?>" class="d-inline" onsubmit="return confirm('¿Eliminar sede?')">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
