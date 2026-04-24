<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Planes de Membresía</h5>
    <a href="/membresias/crear" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Nueva Membresía</a>
</div>
<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr><th>ID</th><th>Nombre</th><th>Duración</th><th>Precio</th><th>Estado</th><th>Acciones</th></tr>
            </thead>
            <tbody>
            <?php foreach ($membresias as $m): ?>
            <tr>
                <td><?= $m->id ?></td>
                <td><strong><?= e($m->nombre) ?></strong><br><small class="text-muted"><?= e($m->descripcion) ?></small></td>
                <td><?= $m->duracion_dias ?> días</td>
                <td><?= formatMoney((float)$m->precio) ?></td>
                <td><?= badgeEstado($m->activa ? 'activa' : 'cancelada') ?></td>
                <td>
                    <a href="/membresias/editar/<?= $m->id ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="/membresias/eliminar/<?= $m->id ?>" class="d-inline" onsubmit="return confirm('¿Eliminar?')">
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
