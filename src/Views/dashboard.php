<div class="dashboard-container">
    <!-- Fila de Bienvenida -->
    <div class="welcome-banner">
        <div class="welcome-text">
            <h2>¡Bienvenido de nuevo, <?php echo htmlspecialchars($user['nombre']); ?>!</h2>
            <p>Aquí tienes el estado general de las cotizaciones y fabricación de furgones refrigerados hoy.</p>
        </div>
        <div class="welcome-actions">
            <a href="quotes/create" class="btn btn-primary" id="btn-quick-create">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:8px;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                Nueva Cotización
            </a>
        </div>
    </div>

    <!-- Fila de KPI Cards -->
    <div class="stats-grid">
        <div class="card stat-card border-left-blue">
            <div class="stat-content">
                <span class="stat-title">Total Cotizaciones</span>
                <span class="stat-value"><?php echo $stats['total_quotes']; ?></span>
                <span class="stat-subtitle">Emitidas en total</span>
            </div>
            <div class="stat-icon-wrapper text-blue">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="stat-icon"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            </div>
        </div>

        <div class="card stat-card border-left-green">
            <div class="stat-content">
                <span class="stat-title">Facturación Aprobada</span>
                <span class="stat-value">S/ <?php echo number_format($stats['total_revenue'], 2); ?></span>
                <span class="stat-subtitle">De cotizaciones cerradas</span>
            </div>
            <div class="stat-icon-wrapper text-green">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="stat-icon"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
            </div>
        </div>

        <div class="card stat-card border-left-amber">
            <div class="stat-content">
                <span class="stat-title">Cotizaciones Pendientes</span>
                <span class="stat-value"><?php echo $stats['pending_quotes']; ?></span>
                <span class="stat-subtitle">En espera de respuesta</span>
            </div>
            <div class="stat-icon-wrapper text-amber">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="stat-icon"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            </div>
        </div>

        <div class="card stat-card border-left-emerald">
            <div class="stat-content">
                <span class="stat-title">Cotizaciones Aprobadas</span>
                <span class="stat-value"><?php echo $stats['approved_quotes']; ?></span>
                <span class="stat-subtitle">Listas para fabricación</span>
            </div>
            <div class="stat-icon-wrapper text-emerald">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="stat-icon"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            </div>
        </div>
    </div>

    <!-- Panel de Acciones y Resumen -->
    <div class="dashboard-grid">
        <div class="card grid-main-card">
            <div class="card-header">
                <h3>Resumen de Operación</h3>
            </div>
            <div class="card-body">
                <p>Este sistema está diseñado bajo la arquitectura <b>Modelo-Vista-Controlador (MVC)</b> en PHP, implementando buenas prácticas de seguridad informática y optimización de base de datos relacionales en MySQL.</p>
                <div class="features-list">
                    <div class="feature-item">
                        <div class="feature-icon">🛡️</div>
                        <div class="feature-text">
                            <h4>Seguridad Integral</h4>
                            <p>Protección nativa contra XSS mediante filtrado de salida, consultas parametrizadas para inyección SQL, tokens de control CSRF y contraseñas seguras hasheadas con bcrypt.</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">⚡</div>
                        <div class="feature-text">
                            <h4>API RESTful Integrada</h4>
                            <p>Consultas asíncronas dinámicas para cotizaciones automatizadas, calculando el metraje de aislamiento de furgones y costos en tiempo real en base a dimensiones 3D.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card grid-side-card">
            <div class="card-header">
                <h3>Acceso Rápido</h3>
            </div>
            <div class="card-body quick-links-body">
                <a href="quotes" class="quick-link-btn" id="btn-quick-quotes">
                    <span>Ver Historial de Cotizaciones</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
                <a href="quotes/create" class="quick-link-btn" id="btn-quick-create-2">
                    <span>Cotizar Furgón Refrigerado</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            </div>
        </div>
    </div>
</div>
