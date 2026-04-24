<div class="card shadow border-0">
    <div class="card-body p-4">
        <div class="text-center mb-4">
            <i class="bi bi-trophy-fill text-warning" style="font-size: 3rem;"></i>
            <h3 class="mt-2 text-white">GymPro</h3>
            <p class="text-light">Configuración Inicial del Sistema</p>
        </div>

        <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i><?= e($error) ?></div>
        <?php endif; ?>

        <div class="bg-white rounded p-4">
            <h5 class="mb-3"><i class="bi bi-shield-lock me-2"></i>Crear SuperAdmin</h5>
            <p class="text-muted small mb-3">Este usuario tendrá control total de la plataforma.</p>

            <form action="/installer/save" method="POST">
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Apellido</label>
                        <input type="text" name="apellido" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="password" class="form-control" minlength="8" required>
                    <small class="text-muted">Mínimo 8 caracteres</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirmar Contraseña</label>
                    <input type="password" name="password_confirm" class="form-control" minlength="8" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-rocket me-2"></i>Instalar GymPro
                </button>
            </form>
        </div>
    </div>
</div>
