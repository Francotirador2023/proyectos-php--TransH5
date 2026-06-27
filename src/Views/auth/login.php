<div class="login-wrapper">
    <div class="login-card">
        <div class="login-header">
            <div class="logo-circle">H5</div>
            <h1>TRANSFRIO H5</h1>
            <p>Sistema de Gestión y Cotizaciones</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger" role="alert" id="login-error-msg">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="alert-icon"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                <span><?php echo $error; ?></span>
            </div>
        <?php endif; ?>

        <form action="<?php echo $baseDir; ?>/login" method="POST" class="login-form" id="login-form-element">
            <!-- Token de Seguridad CSRF -->
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">

            <div class="form-group">
                <label for="usuario">Usuario del Sistema</label>
                <div class="input-with-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="input-icon"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    <input type="text" name="usuario" id="usuario" placeholder="Ej: admin" required autocomplete="username">
                </div>
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <div class="input-with-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="input-icon"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    <input type="password" name="password" id="password" placeholder="••••••••" required autocomplete="current-password">
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block" id="btn-login-submit">
                Iniciar Sesión
            </button>
        </form>

        <div class="login-footer">
            <p>Acceso restringido a personal de CCAPA Tecnologías & Transfrio H5.</p>
            <p style="font-size: 11px; margin-top: 10px; color: var(--text-muted);">Demo: admin / admin123</p>
        </div>
    </div>
</div>
