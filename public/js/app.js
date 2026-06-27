/**
 * ========================================================
 * CLIENTE JAVASCRIPT - TRANSFRIO H5
 * Interacciones dinámicas y cálculos en tiempo real vía API
 * ========================================================
 */

document.addEventListener('DOMContentLoaded', () => {
    // Referencias a elementos del DOM del Formulario de Cotización
    const form = document.getElementById('quote-creation-form');
    if (!form) return; // Solo ejecutar si estamos en la vista de creación

    const inputLargo = document.getElementById('furgon_largo');
    const inputAncho = document.getElementById('furgon_ancho');
    const inputAlto = document.getElementById('furgon_alto');
    const selectAislamiento = document.getElementById('material_aislamiento_id');
    const selectFrio = document.getElementById('unidad_frio_id');

    // Referencias a elementos del Panel de Desglose
    const calcPlaceholder = document.getElementById('calc-placeholder');
    const calcResults = document.getElementById('calc-results');
    const calcTotal = document.getElementById('calc-total');
    const calcSuperficie = document.getElementById('calc-superficie');
    const calcAislamientoDesc = document.getElementById('calc-aislamiento-desc');
    const calcAislamientoCost = document.getElementById('calc-aislamiento-cost');
    const calcFrioDesc = document.getElementById('calc-frio-desc');
    const calcFrioCost = document.getElementById('calc-frio-cost');

    // Obtener la carpeta base de ejecución de forma dinámica
    const scriptPath = window.location.pathname;
    const baseDir = scriptPath.substring(0, scriptPath.lastIndexOf('/quotes/create'));

    // Agrega listeners a cada input para disparar el cálculo automático
    const inputs = [inputLargo, inputAncho, inputAlto, selectAislamiento, selectFrio];
    inputs.forEach(input => {
        if (input) {
            input.addEventListener('input', calcularPresupuesto);
            input.addEventListener('change', calcularPresupuesto);
        }
    });

    /**
     * Consume la API RESTful de cotización de forma asíncrona (Fetch API)
     */
    async function calcularPresupuesto() {
        const largo = parseFloat(inputLargo.value) || 0;
        const ancho = parseFloat(inputAncho.value) || 0;
        const alto = parseFloat(inputAlto.value) || 0;
        const aislamientoId = parseInt(selectAislamiento.value) || 0;
        const unidadFrioId = parseInt(selectFrio.value) || 0;

        // Validar que tengamos datos suficientes antes de llamar a la API
        if (largo <= 0 || ancho <= 0 || alto <= 0 || aislamientoId <= 0 || unidadFrioId <= 0) {
            calcPlaceholder.style.display = 'block';
            calcResults.style.display = 'none';
            return;
        }

        try {
            // endpoint: /api/cotizar (relativo a la carpeta de ejecución)
            const endpoint = `${baseDir}/api/cotizar`;

            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    largo: largo,
                    ancho: ancho,
                    alto: alto,
                    aislamiento_id: aislamientoId,
                    unidad_frio_id: unidadFrioId
                })
            });

            if (!response.ok) {
                throw new Error('Error al procesar el presupuesto por la API.');
            }

            const result = await response.json();

            if (result.status === 'success') {
                const data = result.data;

                // Obtener textos de los selects seleccionados
                const textoAislamiento = selectAislamiento.options[selectAislamiento.selectedIndex].text.split(' (')[0];
                const textoFrio = selectFrio.options[selectFrio.selectedIndex].text.split(' (')[0];

                // Renderizar los valores calculados dinámicamente en el DOM
                calcTotal.textContent = `S/ ${formatearMoneda(data.total_estimado)}`;
                calcSuperficie.textContent = `${data.dimensiones.superficie_total_m2} m²`;
                
                calcAislamientoDesc.textContent = textoAislamiento;
                calcAislamientoCost.textContent = `S/ ${formatearMoneda(data.desglose.costo_aislamiento_paneles)}`;
                
                calcFrioDesc.textContent = textoFrio;
                calcFrioCost.textContent = `S/ ${formatearMoneda(data.desglose.costo_unidad_refrigeracion)}`;

                // Alternar vistas del panel
                calcPlaceholder.style.display = 'none';
                calcResults.style.display = 'block';
            }
        } catch (error) {
            console.error('Error REST API:', error);
        }
    }

    /**
     * Formatea un número float a formato monetario (2 decimales)
     */
    function formatearMoneda(numero) {
        return parseFloat(numero).toLocaleString('es-PE', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }
});
