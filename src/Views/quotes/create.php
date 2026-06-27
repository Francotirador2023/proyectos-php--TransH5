<div class="quote-create-container">
    <div class="page-title-row">
        <div>
            <h2>Nueva Cotización de Furgón</h2>
            <p>Calcula y registra presupuestos personalizados para furgones refrigerados.</p>
        </div>
        <a href="../quotes" class="btn btn-secondary">
            ← Volver al Historial
        </a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger" style="margin-bottom:20px;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="alert-icon"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            <span><?php echo $error; ?></span>
        </div>
    <?php endif; ?>

    <div class="quote-form-grid">
        <!-- Formulario Principal -->
        <div class="card form-card">
            <form action="<?php echo $baseDir; ?>/quotes/create" method="POST" id="quote-creation-form">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">

                <h3 class="form-section-title">1. Información del Cliente</h3>
                <div class="form-row">
                    <div class="form-group col-6">
                        <label for="cliente_nombre">Nombre o Razón Social</label>
                        <input type="text" name="cliente_nombre" id="cliente_nombre" placeholder="Ej: Distribuidora SAC" required>
                    </div>
                    <div class="form-group col-6">
                        <label for="cliente_telefono">Teléfono / Celular</label>
                        <input type="tel" name="cliente_telefono" id="cliente_telefono" placeholder="Ej: 999888777" required>
                    </div>
                </div>

                <h3 class="form-section-title" style="margin-top: 25px;">2. Especificaciones de la Caja Térmica (Furgón)</h3>
                <div class="form-row">
                    <div class="form-group col-4">
                        <label for="furgon_largo">Largo (Metros)</label>
                        <input type="number" step="0.01" name="furgon_largo" id="furgon_largo" placeholder="Ej: 4.50" min="0.1" required>
                    </div>
                    <div class="form-group col-4">
                        <label for="furgon_ancho">Ancho (Metros)</label>
                        <input type="number" step="0.01" name="furgon_ancho" id="furgon_ancho" placeholder="Ej: 2.20" min="0.1" required>
                    </div>
                    <div class="form-group col-4">
                        <label for="furgon_alto">Alto (Metros)</label>
                        <input type="number" step="0.01" name="furgon_alto" id="furgon_alto" placeholder="Ej: 2.00" min="0.1" required>
                    </div>
                </div>

                <h3 class="form-section-title" style="margin-top: 25px;">3. Aislamiento y Refrigeración</h3>
                <div class="form-group">
                    <label for="temperatura_requerida">Temperatura Objetivo de Transporte</label>
                    <select name="temperatura_requerida" id="temperatura_requerida" required>
                        <option value="">Seleccione rango térmico...</option>
                        <option value="Congelados (-18°C a -25°C)">❄️ Congelados (-18°C a -25°C)</option>
                        <option value="Frescos (0°C a 5°C)">🍃 Frescos (0°C a 5°C)</option>
                        <option value="Climatizado (10°C a 15°C)">☀️ Climatizado (10°C a 15°C)</option>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group col-6">
                        <label for="material_aislamiento_id">Tipo de Aislamiento</label>
                        <select name="material_aislamiento_id" id="material_aislamiento_id" required>
                            <option value="">Seleccione panel...</option>
                            <?php foreach ($aislamientos as $aislamiento): ?>
                                <option value="<?php echo $aislamiento['id']; ?>" data-price="<?php echo $aislamiento['precio_base']; ?>">
                                    <?php echo htmlspecialchars($aislamiento['nombre']); ?> (S/ <?php echo number_format($aislamiento['precio_base'], 2); ?>/m²)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group col-6">
                        <label for="unidad_frio_id">Unidad de Refrigeración (Motor)</label>
                        <select name="unidad_frio_id" id="unidad_frio_id" required>
                            <option value="">Seleccione unidad...</option>
                            <?php foreach ($unidadesFrio as $unidad): ?>
                                <option value="<?php echo $unidad['id']; ?>" data-price="<?php echo $unidad['precio_base']; ?>">
                                    <?php echo htmlspecialchars($unidad['nombre']); ?> (S/ <?php echo number_format($unidad['precio_base'], 2); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block" style="margin-top: 30px;" id="btn-save-quote">
                    Guardar y Registrar Cotización
                </button>
            </form>
        </div>

        <!-- Panel de Desglose en Tiempo Real (Consumo de la API REST) -->
        <div class="card calculation-sidebar-card">
            <div class="sidebar-header">
                <h3>Cálculo en Tiempo Real</h3>
                <span class="pulse-dot"></span>
            </div>
            
            <div id="calc-placeholder" class="calc-placeholder-view">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="calc-icon"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="16"></line><line x1="8" y1="12" x2="16" y2="12"></line></svg>
                <p>Ingresa las dimensiones y selecciona componentes para ver el desglose financiero del furgón.</p>
            </div>

            <div id="calc-results" class="calc-results-view" style="display:none;">
                <div class="result-summary">
                    <span class="total-label">Total Estimado</span>
                    <span class="total-price" id="calc-total">S/ 0.00</span>
                </div>

                <div class="breakdown-list">
                    <div class="breakdown-item">
                        <div class="item-title">
                            <span>Área de Caja Térmica</span>
                            <small class="text-muted">Fórmula: 2 × (L×W + L×H + W×H)</small>
                        </div>
                        <span class="item-value" id="calc-superficie">0.00 m²</span>
                    </div>

                    <div class="breakdown-item">
                        <div class="item-title">
                            <span>Paneles de Aislamiento</span>
                            <small class="text-muted" id="calc-aislamiento-desc">Panel Seleccionado</small>
                        </div>
                        <span class="item-value" id="calc-aislamiento-cost">S/ 0.00</span>
                    </div>

                    <div class="breakdown-item">
                        <div class="item-title">
                            <span>Unidad de Frío (Motor)</span>
                            <small class="text-muted" id="calc-frio-desc">Motor Seleccionado</small>
                        </div>
                        <span class="item-value" id="calc-frio-cost">S/ 0.00</span>
                    </div>

                    <div class="breakdown-item">
                        <div class="item-title">
                            <span>Ensamblaje, Estructura y MO</span>
                            <small class="text-muted">Costo fijo local</small>
                        </div>
                        <span class="item-value">S/ 1,500.00</span>
                    </div>
                </div>

                <div class="sidebar-footer-note">
                    <p>⚠️ Este es un cálculo referencial en tiempo real procesado por el endpoint <code>/api/cotizar</code>.</p>
                </div>
            </div>
        </div>
    </div>
</div>
