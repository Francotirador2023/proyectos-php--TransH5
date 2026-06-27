<div class="quotes-list-container">
    <div class="page-title-row">
        <div>
            <h2>Historial de Cotizaciones</h2>
            <p>Listado de presupuestos emitidos para fabricación de furgones refrigerados.</p>
        </div>
        <a href="quotes/create" class="btn btn-primary" id="btn-create-quote-index">
            Nueva Cotización
        </a>
    </div>

    <div class="card table-card">
        <div class="table-responsive">
            <table class="data-table" id="quotes-data-table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Teléfono</th>
                        <th>Medidas (L x An x Al)</th>
                        <th>Aislamiento</th>
                        <th>Unidad de Frío</th>
                        <th>Precio Estimado</th>
                        <th>Vendedor</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($quotes)): ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted">No se han registrado cotizaciones todavía.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($quotes as $quote): ?>
                            <tr>
                                <td><?php echo date('d/m/Y H:i', strtotime($quote['created_at'])); ?></td>
                                <td><strong><?php echo htmlspecialchars($quote['cliente_nombre']); ?></strong></td>
                                <td><?php echo htmlspecialchars($quote['cliente_telefono']); ?></td>
                                <td><?php echo htmlspecialchars($quote['furgon_largo']); ?>m × <?php echo htmlspecialchars($quote['furgon_ancho']); ?>m × <?php echo htmlspecialchars($quote['furgon_alto']); ?>m</td>
                                <td><span class="component-badge"><?php echo htmlspecialchars($quote['aislamiento_nombre']); ?></span></td>
                                <td><span class="component-badge"><?php echo htmlspecialchars($quote['unidad_frio_nombre']); ?></span></td>
                                <td class="text-bold text-blue">S/ <?php echo number_format($quote['precio_estimado'], 2); ?></td>
                                <td><?php echo htmlspecialchars($quote['vendedor_nombre']); ?></td>
                                <td>
                                    <span class="status-pill status-<?php echo strtolower($quote['estado']); ?>">
                                        <?php echo htmlspecialchars($quote['estado']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($quote['estado'] === 'Pendiente'): ?>
                                        <div class="action-buttons-wrapper">
                                            <!-- Botón Aprobar -->
                                            <form action="<?php echo $baseDir; ?>/quotes/update-status" method="POST" style="display:inline;" onsubmit="return confirm('¿Aprobar esta cotización para fabricación?');">
                                                <input type="hidden" name="id" value="<?php echo $quote['id']; ?>">
                                                <input type="hidden" name="status" value="Aprobado">
                                                <button type="submit" class="btn-icon btn-icon-success" title="Aprobar Cotización">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                                </button>
                                            </form>
                                            <!-- Botón Rechazar -->
                                            <form action="<?php echo $baseDir; ?>/quotes/update-status" method="POST" style="display:inline;" onsubmit="return confirm('¿Rechazar esta cotización?');">
                                                <input type="hidden" name="id" value="<?php echo $quote['id']; ?>">
                                                <input type="hidden" name="status" value="Rechazado">
                                                <button type="submit" class="btn-icon btn-icon-danger" title="Rechazar Cotización">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                </button>
                                            </form>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted" style="font-size:12px;">Cerrada</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
