<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Empresas Registradas</h5>
    <a href="/empresas/crear" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Nueva Empresa</a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>RTN</th>
                    <th>Email</th>
                    <th>Sedes</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($empresas)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No hay empresas registradas.</td></tr>
            <?php else: ?>
                <?php foreach ($empresas as $emp): ?>
                <tr>
                    <td><?= $emp->id ?></td>
                    <td><strong><?= e($emp->nombre) ?></strong></td>
                    <td><?= e($emp->nit_rtn) ?></td>
                    <td><?= e($emp->email) ?></td>
                    <td><span class="badge bg-info"><?= $emp->sedes_pagadas ?>/<?= $emp->limite_sedes ?></span></td>
                    <td><?= badgeEstado($emp->activa ? 'activo' : 'cancelada') ?></td>
                    <td>
                        <a href="/empresas/editar/<?= $emp->id ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="/empresas/eliminar/<?= $emp->id ?>" class="d-inline" onsubmit="return confirm('¿Eliminar empresa?')">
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
