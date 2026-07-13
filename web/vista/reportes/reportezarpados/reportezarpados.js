/**
 * Módulo de Reporte de Contenedores Zarpados
 * 
 * Gestiona la visualización de contenedores que han zarpado en un rango de fechas.
 * Implementa el patrón de módulo para encapsular el estado y la lógica.
 * 
 * @module ReporteZarpadosModule
 */
var ReporteZarpadosModule = (() => {
    'use strict';

    // ==========================================
    // ESTADO DEL MÓDULO
    // ==========================================

    const state = {
        tabla: null,
        debounceTimer: null,
        debounceDelay: 500,
        apiURL: "app/ajax/reportezarpados.ajax.php"
    };

    // ==========================================
    // HELPERS PRIVADOS (Métodos iniciados con _)
    // ==========================================

    /**
     * Realiza llamadas AJAX utilizando `jQuery.ajax`.
     * @private
     */
    const _ajax = (data) => {
        let respuesta = null;
        console.log("Enviando a AJAX (ReporteZarpados):", data);
        $.ajax({
            url: state.apiURL,
            method: "POST",
            data: data,
            async: false,
            dataType: "json",
            success: (res) => { respuesta = res; },
            error: (xhr, status, error) => {
                console.error("Error AJAX:", error);
                console.log("Detalle XHR:", xhr);
                if (xhr.responseJSON) {
                    respuesta = xhr.responseJSON; 
                } else {
                    _notificar('error', 'Error', 'Falló la conexión con el servidor: ' + error);
                }
            }
        });
        return respuesta;
    };

    /**
     * Helper para notificaciones usando SweetAlert o alert nativo.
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
     * Obtiene la fecha actual en formato YYYY-MM-DD.
     * @private
     */
    const _getFechaActual = () => {
        const hoy = new Date();
        const año = hoy.getFullYear();
        const mes = String(hoy.getMonth() + 1).padStart(2, "0");
        const dia = String(hoy.getDate()).padStart(2, "0");
        return `${año}-${mes}-${dia}`;
    };

    /**
     * Establece fechas por defecto (últimos 12 meses) si los campos están vacíos.
     * @private
     */
    const _establecerFechasPorDefecto = () => {
        let fechaInicio = $("#fechaInicio").val();
        let fechaFin = $("#fechaFin").val();

        if (!fechaInicio || !fechaFin) {
            const hoy = new Date();
            const haceUnAnio = new Date(hoy);
            haceUnAnio.setFullYear(hoy.getFullYear() - 1);

            const año = haceUnAnio.getFullYear();
            const mes = String(haceUnAnio.getMonth() + 1).padStart(2, "0");
            const dia = String(haceUnAnio.getDate()).padStart(2, "0");

            fechaInicio = `${año}-${mes}-${dia}`;
            fechaFin = _getFechaActual();

            $("#fechaInicio").val(fechaInicio);
            $("#fechaFin").val(fechaFin);
        }

        const hoyStr = _getFechaActual();
        if ($("#fechaFin").val() > hoyStr) {
            $("#fechaFin").val(hoyStr);
            fechaFin = hoyStr;
        }

        $("#fechaInicio, #fechaFin").attr("max", hoyStr);

        return { fechaInicio, fechaFin };
    };

    /**
     * Actualiza las tarjetas de estadísticas (KPIs).
     * @private
     */
    const _actualizarKPIs = (data) => {
        $("#kpiTotalZarpes").text(data.total_zarpes || 0);
        $("#kpiPorcentajeLeg").text((data.porcentaje_cumplimiento || 0) + "%");
        $("#kpiPromedioDias").text(data.promedio_dias || 0);
        $("#kpiTopExportador").text(data.top_exportador || "-");
    };

    /**
     * Configura la búsqueda global con debounce.
     * @private
     */
    const _configurarBusquedaGlobal = () => {
        const input = $("#busquedaGlobal");
        input.off("keyup");
        input.on("keyup", function() {
            const valor = this.value;
            clearTimeout(state.debounceTimer);
            state.debounceTimer = setTimeout(() => {
                if(state.tabla) {
                    state.tabla.search(valor).draw();
                    _actualizarContadores();
                }
            }, state.debounceDelay);
        });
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

    // Helper para Loading Screen (Definido localmente para compatibilidad)
    const loadingScreen = {
        fire: () => { $("#loadingScreen").show(); },
        close: () => { $("#loadingScreen").hide(); }
    };

    /**
     * Carga los datos del reporte de zarpados.
     */
    const cargarDatos = () => {
        const { fechaInicio, fechaFin } = _establecerFechasPorDefecto();

        if (!fechaInicio || !fechaFin) {
            _notificar('warning', 'Fechas requeridas', 'Por favor seleccione fecha de inicio y fin.');
            return;
        }

        if (state.tabla === null) {
            state.tabla = initDataTable("#tablaReporteZarpados");
            // Ordenar por Fecha Zarpe (columna 4) descendente
            state.tabla.order([4, "desc"]);
            _configurarBusquedaGlobal();
            state.tabla.on("draw", _actualizarContadores);
        }

        loadingScreen.fire();
        
        const respuesta = _ajax({
            obtreportezarpados: true,
            fecha_inicio: fechaInicio,
            fecha_fin: fechaFin
        });

        loadingScreen.close();

        state.tabla.clear();

        if (respuesta?.status == "200" && respuesta.detalle) {
            respuesta.detalle.forEach((registro) => {
                const estadoHtml = registro.estado_legalizacion === 'LEGALIZADO (LEG)'
                    ? '<span class="badge bg-success">LEG</span>'
                    : '<span class="badge bg-warning">AT</span>';

                state.tabla.row.add([
                    registro.exportador || "-",
                    registro.dus_referencia || "-",
                    registro.despacho || "-",
                    registro.contenedor || "-",
                    registro.fecha_zarpe || "-",
                    estadoHtml,
                    registro.fecha_legalizacion || "-"
                ]);
            });
            
            state.tabla.draw();
            _actualizarContadores();
            
            if (respuesta.resumen) {
                _actualizarKPIs(respuesta.resumen);
            }
        } else {
            const msg = respuesta?.mensaje || 'No se encontraron registros.';
            _notificar('info', 'Sin Resultados', msg);
            _actualizarKPIs({ total_zarpes: 0, porcentaje_cumplimiento: 0, promedio_dias: 0, top_exportador: '-' });
        }
        
        feather.replace();
    };

    /**
     * Limpia la búsqueda global.
     */
    const limpiarBusquedaGlobal = () => {
        $("#busquedaGlobal").val("");
        if (state.tabla) {
            state.tabla.search("").draw();
            _actualizarContadores();
        }
    };

    /**
     * Dispara la exportación nativa de DataTable.
     */
    const exportar = () => {
        if (!state.tabla) return;
        $(".buttons-excel").trigger("click");
    };

    /**
     * Inicializa los escuchadores de eventos.
     */
    const initListeners = () => {
        $("#fechaInicio, #fechaFin").on("change", () => {
            cargarDatos();
        });
    };

    // ==========================================
    // API PÚBLICA
    // ==========================================

    return {
        init: () => {
            initListeners();
            cargarDatos();
        },
        cargarDatos,
        limpiarBusquedaGlobal,
        exportar
    };

})();

// ==========================================
// INICIALIZACIÓN GLOBAL
// ==========================================

$(document).ready(() => {
    ReporteZarpadosModule.init();
});

// Compatibilidad con llamadas legacy
window.cargarReporteZarpados = ReporteZarpadosModule.cargarDatos;
window.exportarReporte = ReporteZarpadosModule.exportar;
window.limpiarBusquedaGlobal = ReporteZarpadosModule.limpiarBusquedaGlobal;
Object.keys(ReporteZarpadosModule).forEach(method => {
    window[method] = ReporteZarpadosModule[method];
});
