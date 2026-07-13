/**
 * Módulo de Reporte IVV (Informe de Valor y Variación)
 * 
 * Gestiona la visualización de datos de legalización y financieros.
 * Implementa el patrón de módulo para encapsular el estado y la lógica.
 * 
 * @module ReporteIVVModule
 */
var ReporteIVVModule = (() => {
    'use strict';

    // ==========================================
    // ESTADO DEL MÓDULO
    // ==========================================

    const state = {
        tabla: null,
        apiURL: "app/ajax/reporteivv.ajax.php"
    };

    // ==========================================
    // HELPERS PRIVADOS
    // ==========================================

    /**
     * Realiza llamadas AJAX
     * @private
     */
    const _ajax = (data) => {
        let respuesta = null;
        $.ajax({
            url: state.apiURL,
            method: "POST",
            data: data,
            async: false,
            dataType: "json",
            success: (res) => { respuesta = res; },
            error: (xhr, status, error) => {
                console.error("Error AJAX:", error);
                _notificar('error', 'Error', 'Falló la conexión con el servidor.');
            }
        });
        return respuesta;
    };

    /**
     * Helper para notificaciones
     * @private
     */
    const _notificar = (icon, title, text) => {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: icon, title: title, text: text,
                timer: 2000, showConfirmButton: false
            });
        } else {
            alert(title + ": " + text);
        }
    };

    /**
     * Establece fechas por defecto (últimos 6 meses)
     * @private
     */
    const _establecerFechasPorDefecto = () => {
        let fechaInicio = $("#fechaInicio").val();
        let fechaFin = $("#fechaFin").val();

        if (!fechaInicio || !fechaFin) {
            const hoy = new Date();
            const hace6Meses = new Date(hoy);
            hace6Meses.setMonth(hoy.getMonth() - 6);

            const formatDate = (date) => date.toISOString().split('T')[0];

            fechaInicio = formatDate(hace6Meses);
            fechaFin = formatDate(hoy);

            $("#fechaInicio").val(fechaInicio);
            $("#fechaFin").val(fechaFin);
        }

        return { fechaInicio, fechaFin };
    };

    /**
     * Actualiza los contadores de registros visibles.
     * @private
     */
    const _actualizarContadores = () => {
        if (!state.tabla) return;
        const info = state.tabla.page.info();
        $("#registrosTotales").text(info.recordsTotal);
        $("#registrosFiltrados").text(info.recordsDisplay);
    };


    // ==========================================
    // LÓGICA DE NEGOCIO Y UI
    // ==========================================

    const loadingScreen = {
        fire: () => { $("#loadingScreen").show(); },
        close: () => { $("#loadingScreen").hide(); }
    };

    /**
     * Obtiene parámetros de la URL
     * @private
     */
    const _getParam = (name) => {
        const urlParams = new URLSearchParams(window.location.search);
        let val = urlParams.get(name);
        
        // Soporte para formato reporteivv-89-6 en la ruta
        if (!val && (name === 'ot' || name === 'cliente')) {
            const rutaStr = urlParams.get('ruta') || "";
            if (rutaStr.includes('-')) {
                const parts = rutaStr.split('-');
                if (parts[0] === 'reporteivv') {
                    if (name === 'ot') val = parts[1];
                    if (name === 'cliente' && parts[2]) val = parts[2];
                }
            }
        }
        return val;
    };

    /**
     * Carga los datos del reporte IVV.
     */
    const cargarDatos = () => {
        const otParam = _getParam('ot');
        const clienteParam = _getParam('cliente');
        const { fechaInicio, fechaFin } = _establecerFechasPorDefecto();

        console.log("ReporteIVV: Iniciando carga...", { otParam, fechaInicio, fechaFin });

        // Si hay OT, ocultamos los filtros generales para "mostrar solo lo consultado"
        if (otParam) {
            $(".page-header .row.gx-2").hide();
            $(".page-header-subtitle").html(`<span class="badge bg-yellow text-black"><i data-feather="target" class="me-1"></i> Filtrado por OT: ${otParam}</span>`);
        }

        if (state.tabla === null) {
            state.tabla = initDataTable("#tablaReporteIVV");
            state.tabla.on("draw", _actualizarContadores);
        }

        loadingScreen.fire();
        
        const respuesta = _ajax({
            obtreporteivv: true,
            fecha_inicio: fechaInicio,
            fecha_fin: fechaFin,
            ot: otParam,
            cliente: clienteParam
        });

        console.log("ReporteIVV: Respuesta recibida:", respuesta);

        loadingScreen.close();

        state.tabla.clear();

        if (respuesta?.status == "200" && respuesta.detalle) {
            // Poblar encabezado informativo con el primer registro
            if (respuesta.detalle.length > 0) {
                const first = respuesta.detalle[0];
                $("#nombrenave").text(first.nave || "N/A");
                $("#puertosalida").text(first.puerto_nombre || "N/A");
                $("#cliente").text(first.cliente_nombre || "N/A");
                $("#nromanifiesto").text(first.manifiesto_real || "N/A");
            }

            respuesta.detalle.forEach((reg) => {
                // Formatear Total FOB
                const fobFormat = new Intl.NumberFormat('en-US', { minimumFractionDigits: 2 }).format(reg.total_fob || 0);

                state.tabla.row.add([
                    reg.ot || "-",
                    reg.nave || "-",
                    reg.ref_cliente || "-",
                    reg.dus || "-",
                    truncarTexto(reg.recibidor, 20) || "-",
                    reg.fec_legal || "-",
                    fobFormat,
                    reg.venta || "-",
                    reg.tipo_cambio || "-",
                    (() => {
                        const dias = reg.dias_restantes || 0;
                        const colorClass = dias <= 0 ? 'text-danger fw-bold' : 'fw-bold';
                        return `<div class="text-center ${colorClass}">${dias}</div>`;
                    })()
                ]);
            });
            
            state.tabla.draw();
            _actualizarContadores();
        } else {
            const msg = respuesta?.mensaje || 'No se encontraron registros.';
            _notificar('info', 'Sin Resultados', msg);
        }
        
        feather.replace();
    };



    // ==========================================
    // API PÚBLICA
    // ==========================================

    return {
        init: () => {
            cargarDatos();
            $("#fechaInicio, #fechaFin").on("change", cargarDatos);
        },
        cargarDatos
    };

})();

// Inicialización
$(document).ready(() => {
    ReporteIVVModule.init();
});
