<div class="card shadow border-0">
    <div class="card-body p-4">
        <div class="text-center mb-4">
            <i class="bi bi-trophy-fill text-warning" style="font-size: 2.5rem;"></i>
            <h4 class="mt-2">GymPro</h4>
            <p class="text-muted">Ingrese sus credenciales</p>
        </div>

        <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i><?= e($error) ?></div>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
        <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?= e($success) ?></div>
        <?php endif; ?>

        <form action="/login" method="POST">
            <input type="hidden" name="_csrf_token" value="<?= e($csrf) ?>">

            <div class="mb-3">
                <label class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="admin@gympro.com" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-box-arrow-in-right me-2"></i>Iniciar Sesión
            </button>
        </form>
    </div>
</div>
