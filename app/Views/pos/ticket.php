<div class="text-center border-bottom mb-2">
    <strong><?= e($venta->empresa_nombre) ?></strong><br>
    <small><?= e($venta->sede_nombre) ?></small><br>
    <?php if ($venta->sede_direccion): ?><small><?= e($venta->sede_direccion) ?></small><br><?php endif; ?>
    <?php if ($venta->sede_telefono): ?><small>Tel: <?= e($venta->sede_telefono) ?></small><br><?php endif; ?>
    <?php if ($venta->empresa_rtn): ?><small>RTN: <?= e($venta->empresa_rtn) ?></small><br><?php endif; ?>
</div>

<div class="border-bottom mb-2">
    <strong><?= $venta->tipo_documento === 'factura' ? 'FACTURA' : 'RECIBO' ?></strong><br>
    <?php if ($venta->numero_factura): ?>
    <small>No: <?= e($venta->numero_factura) ?></small><br>
    <?php endif; ?>
    <?php if ($cai): ?>
    <small>CAI: <?= e($cai->cai) ?></small><br>
    <?php endif; ?>
    <small>Fecha: <?= formatDateTime($venta->created_at) ?></small><br>
    <small>Cajero: <?= e($venta->vendedor_nombre . ' ' . $venta->vendedor_apellido) ?></small>
</div>

<?php if ($venta->cliente_nombre): ?>
<div class="mb-2">
    <small>Cliente: <?= e($venta->cliente_nombre . ' ' . $venta->cliente_apellido) ?></small><br>
    <?php if ($venta->cliente_identidad): ?><small>ID: <?= e($venta->cliente_identidad) ?></small><?php endif; ?>
</div>
<?php endif; ?>

<table>
    <tr><td><strong>Cant.</strong></td><td><strong>Descripción</strong></td><td class="text-right"><strong>Total</strong></td></tr>
    <?php foreach ($detalles as $d): ?>
    <tr>
        <td><?= $d->cantidad ?></td>
        <td><?= e($d->descripcion) ?></td>
        <td class="text-right"><?= number_format($d->subtotal, 2) ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<div class="border-top mt-2">
    <table>
        <tr><td>Subtotal:</td><td class="text-right"><?= number_format($venta->subtotal, 2) ?></td></tr>
        <?php if ($venta->descuento > 0): ?>
        <tr><td>Descuento:</td><td class="text-right">-<?= number_format($venta->descuento, 2) ?></td></tr>
        <?php endif; ?>
        <tr><td>ISV:</td><td class="text-right"><?= number_format($venta->impuesto, 2) ?></td></tr>
        <tr><td><strong>TOTAL:</strong></td><td class="text-right"><strong>L. <?= number_format($venta->total, 2) ?></strong></td></tr>
    </table>
</div>

<div class="text-center border-top mt-2">
    <small>Método de pago: <?= ucfirst(e($venta->metodo_pago)) ?></small><br>
    <small>¡Gracias por su preferencia!</small><br>
    <small>GymPro SaaS</small>
</div>
