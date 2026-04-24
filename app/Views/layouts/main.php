<?php
use App\Core\Auth;
use App\Core\Session;
require_once __DIR__ . '/../../Helpers/helpers.php';
$pageTitle = ($title ?? 'Dashboard') . ' | GymPro';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/css/gympro.css" rel="stylesheet">
</head>
<body>
    <!-- Sidebar -->
    <div class="d-flex" id="wrapper">
        <div class="bg-dark text-white sidebar" id="sidebar">
            <div class="sidebar-header p-3 border-bottom border-secondary">
                <h5 class="mb-0"><i class="bi bi-trophy-fill text-warning"></i> GymPro</h5>
                <small class="text-muted">v1.0.0</small>
            </div>
            <nav class="nav flex-column p-2">
                <a class="nav-link text-white <?= activeNav('/dashboard') ?>" href="/dashboard">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>

                <?php if (Auth::isSuperAdmin()): ?>
                <a class="nav-link text-white <?= activeNav('/empresas') ?>" href="/empresas">
                    <i class="bi bi-building me-2"></i> Empresas
                </a>
                <a class="nav-link text-white <?= activeNav('/pagos-sedes') ?>" href="/pagos-sedes">
                    <i class="bi bi-credit-card me-2"></i> Pagos Sedes
                </a>
                <?php endif; ?>

                <?php if (Auth::hasMinLevel(2)): ?>
                <a class="nav-link text-white <?= activeNav('/sedes') ?>" href="/sedes">
                    <i class="bi bi-geo-alt me-2"></i> Sedes
                </a>
                <a class="nav-link text-white <?= activeNav('/membresias') ?>" href="/membresias">
                    <i class="bi bi-card-checklist me-2"></i> Membresías
                </a>
                <a class="nav-link text-white <?= activeNav('/combos') ?>" href="/combos">
                    <i class="bi bi-tags me-2"></i> Combos / Ofertas
                </a>
                <a class="nav-link text-white <?= activeNav('/usuarios') ?>" href="/usuarios">
                    <i class="bi bi-people me-2"></i> Usuarios
                </a>
                <?php endif; ?>

                <a class="nav-link text-white <?= activeNav('/clientes') ?>" href="/clientes">
                    <i class="bi bi-person-badge me-2"></i> Clientes
                </a>
                <a class="nav-link text-white <?= activeNav('/asistencias') ?>" href="/asistencias">
                    <i class="bi bi-check2-circle me-2"></i> Asistencias
                </a>

                <?php if (Auth::hasMinLevel(3)): ?>
                <a class="nav-link text-white <?= activeNav('/inventario') ?>" href="/inventario">
                    <i class="bi bi-box-seam me-2"></i> Inventario
                </a>
                <?php endif; ?>

                <a class="nav-link text-white <?= activeNav('/pos') ?>" href="/pos">
                    <i class="bi bi-cart3 me-2"></i> Punto de Venta
                </a>
                <a class="nav-link text-white <?= activeNav('/cajas') ?>" href="/cajas">
                    <i class="bi bi-cash-stack me-2"></i> Cajas
                </a>

                <?php if (Auth::hasMinLevel(2)): ?>
                <a class="nav-link text-white <?= activeNav('/facturacion') ?>" href="/facturacion">
                    <i class="bi bi-receipt me-2"></i> Facturación CAI
                </a>
                <?php endif; ?>

                <?php if (Auth::hasMinLevel(3)): ?>
                <a class="nav-link text-white <?= activeNav('/reportes') ?>" href="/reportes">
                    <i class="bi bi-graph-up me-2"></i> Reportes
                </a>
                <?php endif; ?>
            </nav>
        </div>

        <!-- Page content -->
        <div id="page-content-wrapper" class="flex-grow-1">
            <!-- Top navbar -->
            <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-3">
                <button class="btn btn-sm btn-outline-dark me-3" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <span class="navbar-text me-auto fw-semibold"><?= e($title ?? 'Dashboard') ?></span>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-1"></i>
                        <?= e(Session::get('nombre', 'Usuario')) ?>
                        <span class="badge bg-primary ms-1"><?= e(ucfirst(Auth::rol() ?? '')) ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text text-muted small">
                            <?= e(Session::get('nombre')) ?>
                        </span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="/logout"><i class="bi bi-box-arrow-right me-2"></i>Cerrar Sesión</a></li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <div class="container-fluid p-4">
                <?php
                $flashError   = Session::getFlash('error');
                $flashSuccess = Session::getFlash('success');
                ?>
                <?php if ($flashError): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle me-2"></i><?= e($flashError) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
                <?php if ($flashSuccess): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle me-2"></i><?= e($flashSuccess) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <?= $content ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/js/gympro.js"></script>
</body>
</html>
