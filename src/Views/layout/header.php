<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistema de Cotización y Gestión de Fabricación de Furgones Refrigerados - Transfrio H5">
    <title><?php echo isset($title) ? htmlspecialchars($title) : 'Transfrio H5 - Gestión de Furgones Refrigerados'; ?></title>
    
    <!-- Google Fonts: Outfit & Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Dynamic Base Path for styles -->
    <link rel="stylesheet" href="<?php echo $baseDir; ?>/css/style.css">
</head>
<body>
    <div class="app-container">
        <?php if (isset($_SESSION['user'])): ?>
            <!-- Menú de Navegación Lateral (Sidebar) para Usuarios Autenticados -->
            <aside class="sidebar" id="app-sidebar">
                <div class="sidebar-brand">
                    <div class="brand-logo">H5</div>
                    <div class="brand-text">
                        <h2>TRANSFRIO</h2>
                        <span>Capa de Gestión</span>
                    </div>
                </div>
                <nav class="sidebar-nav">
                    <ul>
                        <li>
                            <a href="<?php echo $baseDir; ?>/dashboard" class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], 'dashboard') !== false) ? 'active' : ''; ?>" id="nav-dashboard">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="nav-icon"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                                Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo $baseDir; ?>/quotes" class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], 'quotes') !== false && strpos($_SERVER['REQUEST_URI'], 'create') === false) ? 'active' : ''; ?>" id="nav-quotes">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="nav-icon"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                                Cotizaciones
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo $baseDir; ?>/quotes/create" class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], 'quotes/create') !== false) ? 'active' : ''; ?>" id="nav-create-quote">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="nav-icon"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                                Nueva Cotización
                            </a>
                        </li>
                    </ul>
                </nav>
                <div class="sidebar-footer">
                    <div class="user-info">
                        <p class="user-name"><?php echo htmlspecialchars($_SESSION['user']['nombre']); ?></p>
                        <p class="user-role"><?php echo ucfirst(htmlspecialchars($_SESSION['user']['rol'])); ?></p>
                    </div>
                    <a href="<?php echo $baseDir; ?>/logout" class="btn-logout" id="btn-sidebar-logout">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="nav-icon"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                        Cerrar Sesión
                    </a>
                </div>
            </aside>
        <?php endif; ?>

        <!-- Contenedor del Contenido Principal -->
        <main class="main-content <?php echo !isset($_SESSION['user']) ? 'full-width' : ''; ?>">
            <?php if (isset($_SESSION['user'])): ?>
                <!-- Cabecera de Página de Administración -->
                <header class="topbar">
                    <div class="topbar-welcome">
                        <h1>Transfrio H5 <span class="tag">V1.0</span></h1>
                    </div>
                    <div class="topbar-actions">
                        <span class="date-badge"><?php echo date('d M, Y'); ?></span>
                    </div>
                </header>
            <?php endif; ?>
            <div class="page-content">
