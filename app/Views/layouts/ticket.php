<?php
require_once __DIR__ . '/../../Helpers/helpers.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket | GymPro</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Courier New', monospace; font-size: 12px; width: 80mm; margin: 0 auto; padding: 5mm; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .border-top { border-top: 1px dashed #000; padding-top: 3mm; margin-top: 3mm; }
        .border-bottom { border-bottom: 1px dashed #000; padding-bottom: 3mm; margin-bottom: 3mm; }
        .mb-2 { margin-bottom: 2mm; }
        .fw-bold { font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 1mm 0; }
        @media print { body { width: 80mm; } @page { margin: 0; size: 80mm auto; } }
    </style>
</head>
<body>
    <?= $content ?>
    <script>window.onload = function() { window.print(); }</script>
</body>
</html>
