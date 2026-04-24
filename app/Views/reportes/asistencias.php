<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Reporte de Asistencias</h5>
    <form method="GET" class="d-flex gap-2">
        <input type="date" name="desde" class="form-control form-control-sm" value="<?= e($desde) ?>">
        <input type="date" name="hasta" class="form-control form-control-sm" value="<?= e($hasta) ?>">
        <button class="btn btn-sm btn-primary">Filtrar</button>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm bg-info text-white">
            <div class="card-body text-center">
                <h6>Total Asistencias</h6>
                <h2><?= $total->total ?></h2>
                <small>Del <?= formatDate($desde) ?> al <?= formatDate($hasta) ?></small>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header">Asistencias por Sede</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Sede</th><th>Total</th><th>%</th></tr></thead>
                    <tbody>
                    <?php foreach ($porSede as $s): ?>
                    <tr>
                        <td><?= e($s->sede) ?></td>
                        <td><strong><?= $s->total ?></strong></td>
                        <td>
                            <?php $pct = $total->total > 0 ? round(($s->total / $total->total) * 100) : 0; ?>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar" style="width: <?= $pct ?>%"><?= $pct ?>%</div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header">Asistencias por Día</div>
    <div class="card-body p-0">
        <table class="table table-sm mb-0">
            <thead><tr><th>Fecha</th><th>Total</th><th>Gráfico</th></tr></thead>
            <tbody>
            <?php
            $maxDia = max(array_column($porDia, 'total')) ?: 1;
            foreach ($porDia as $d):
            ?>
            <tr>
                <td><?= formatDate($d->fecha) ?></td>
                <td><strong><?= $d->total ?></strong></td>
                <td>
                    <div class="progress" style="height: 20px;">
                        <div class="progress-bar bg-info" style="width: <?= ($d->total / $maxDia) * 100 ?>%"><?= $d->total ?></div>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
