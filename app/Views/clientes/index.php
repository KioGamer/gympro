<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Clientes</h5>
    <a href="/clientes/crear" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Nuevo Cliente</a>
</div>

<!-- Búsqueda -->
<div class="card shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-8">
                <input type="text" name="q" class="form-control" placeholder="Buscar por nombre, apellido o identidad..." value="<?= e($search) ?>">
            </div>
            <div class="col-auto">
                <button class="btn btn-primary"><i class="bi bi-search me-1"></i> Buscar</button>
            </div>
            <?php if ($search): ?>
            <div class="col-auto">
                <a href="/clientes" class="btn btn-outline-secondary">Limpiar</a>
            </div>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr><th>ID</th><th>Nombre</th><th>Identidad</th><th>Teléfono</th><th>Sede Registro</th><th>Estado</th><th>Acciones</th></tr>
            </thead>
            <tbody>
            <?php if (empty($clientes)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No se encontraron clientes.</td></tr>
            <?php else: ?>
                <?php foreach ($clientes as $c): ?>
                <tr>
                    <td><?= $c->id ?></td>
                    <td><a href="/clientes/perfil/<?= $c->id ?>" class="text-decoration-none"><strong><?= e($c->nombre . ' ' . $c->apellido) ?></strong></a></td>
                    <td><?= e($c->identidad ?? '-') ?></td>
                    <td><?= e($c->telefono ?? '-') ?></td>
                    <td><?= e($c->sede_nombre ?? '-') ?></td>
                    <td><?= badgeEstado($c->activo ? 'activo' : 'cancelada') ?></td>
                    <td>
                        <a href="/clientes/perfil/<?= $c->id ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                        <a href="/clientes/editar/<?= $c->id ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
