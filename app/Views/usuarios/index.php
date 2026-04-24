<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Usuarios del Sistema</h5>
    <a href="/usuarios/crear" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Nuevo Usuario</a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr><th>ID</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Sede</th><th>Estado</th><th>Acciones</th></tr>
            </thead>
            <tbody>
            <?php foreach ($usuarios as $u): ?>
            <tr>
                <td><?= $u->id ?></td>
                <td><?= e($u->nombre . ' ' . $u->apellido) ?></td>
                <td><?= e($u->email) ?></td>
                <td><span class="badge bg-primary"><?= e(ucfirst($u->rol_nombre)) ?></span></td>
                <td><?= e($u->sede_nombre ?? '-') ?></td>
                <td><?= badgeEstado($u->activo ? 'activo' : 'cancelada') ?></td>
                <td>
                    <a href="/usuarios/editar/<?= $u->id ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="/usuarios/eliminar/<?= $u->id ?>" class="d-inline" onsubmit="return confirm('¿Eliminar usuario?')">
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
