/**
 * Módulo de Control de Contenedores DUS
 * 
 * Gestiona la visualización y filtrado de contenedores asociados a DUS legalizados.
 * Implementa el patrón de módulo para encapsular el estado y la lógica.
 * 
 * @module ControlContenedoresModule
 */
const ControlContenedoresModule = (() => {
    'use strict';

    // ==========================================
    // ESTADO DEL MÓDULO
    // ==========================================

    const state = {
        tabla: null,
        datosOriginales: null,
        debounceTimer: null,
        debounceDelay: 500,
        apiURL: "app/ajax/controlcontenedores.ajax.php"
    };

    // ==========================================
    // HELPERS PRIVADOS (Métodos iniciados con _)
    // ==========================================

    /**
     * Realiza llamadas AJAX utilizando la función global `callAjax`.
     * @private
     */
    const _ajax = (params = []) => {
        return callAjax(params, state.apiURL);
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
     * Establece fechas por defecto (últimos 3 meses) si los campos están vacíos.
     * @private
     */
    const _establecerFechasPorDefecto = () => {
        let fechaInicio = $("#fechaInicio").val();
        let fechaFin = $("#fechaFin").val();

        if (!fechaInicio || !fechaFin) {
            const hoy = new Date();
            const haceTresMeses = new Date(hoy);
            haceTresMeses.setMonth(hoy.getMonth() - 3);

            const año = haceTresMeses.getFullYear();
            const mes = String(haceTresMeses.getMonth() + 1).padStart(2, "0");
            const dia = String(haceTresMeses.getDate()).padStart(2, "0");

            fechaInicio = `${año}-${mes}-${dia}`;
            fechaFin = _getFechaActual();

            $("#fechaInicio").val(fechaInicio);
            $("#fechaFin").val(fechaFin);
        }

        return { fechaInicio, fechaFin };
    };

    /**
     * Genera un badge HTML según el estado.
     * @private
     */
    const _getEstadoBadge = (estado) => {
        if (!estado) return '<span class="badge bg-secondary">SIN ESTADO</span>';

        const estadoUpper = estado.toUpperCase();
        switch (estadoUpper) {
            case "LEG":
                return '<span class="badge bg-success">LEG</span>';
            case "AT":
                return '<span class="badge bg-warning">AT</span>';
            case "INSTRUCTIVO_SIN_ENCABEZADO":
                return '<span class="badge bg-danger">Sin Encabezado</span>';
            case "INSTRUCTIVO_NO_EXISTE":
                return '<span class="badge bg-danger">No Existe</span>';
            case "ESTADO_DESCONOCIDO":
                return '<span class="badge bg-secondary">Desconocido</span>';
            default:
                return `<span class="badge bg-dark">${estado}</span>`;
        }
    };

    /**
     * Actualiza los contadores de la interfaz.
     * @private
     */
    const _actualizarContadores = () => {
        if (!state.tabla) return;
        const info = state.tabla.page.info();
        $("#registrosTotales").text(info.recordsTotal);
        $("#registrosFiltrados").text(info.recordsDisplay);
    };

    /**
     * Configura la búsqueda global con debounce.
     * @private
     */
    const _configurarBusquedaGlobal = () => {
        const input = $("#busquedaGlobal");
        input.off("keyup");
        input.on("keyup", function() {
            clearTimeout(state.debounceTimer);
            state.debounceTimer = setTimeout(() => {
                if(state.tabla) {
                    state.tabla.search(this.value).draw();
                    _actualizarContadores();
                }
            }, state.debounceDelay);
        });
    };

    // ==========================================
    // LÓGICA DE NEGOCIO Y UI
    // ==========================================

    /**
     * Carga el resumen estadístico.
     */
    const cargarResumenControl = () => {
        const { fechaInicio, fechaFin } = _establecerFechasPorDefecto();
        const respuesta = _ajax([
            "obtresumencontrol",
            "fecha_inicio", fechaInicio,
            "fecha_fin", fechaFin
        ]);

        if (respuesta?.status == "200" && respuesta.detalle) {
            const r = respuesta.detalle;
            $("#totalRegistros").text(r.total_registros || 0);
            $("#totalContenedores").text(r.total_contenedores || 0);
            $("#totalClientes").text(r.total_clientes || 0);
            $("#totalDUS").text(r.total_dus || 0);
        } else {
            ["#totalRegistros", "#totalContenedores", "#totalClientes", "#totalDUS"].forEach(id => $(id).text("0"));
        }
    };

    /**
     * Carga y renderiza la tabla principal.
     */
    const cargarControlContenedores = () => {
        const { fechaInicio, fechaFin } = _establecerFechasPorDefecto();

        if (state.tabla === null) {
            state.tabla = initDataTable("#tablaControlContenedores");
            _configurarBusquedaGlobal();
            state.tabla.on("draw", _actualizarContadores);
        }

        const respuesta = _ajax([
            "obtcontrolcontenedores",
            "fecha_inicio", fechaInicio,
            "fecha_fin", fechaFin
        ]);
        cargarResumenControl();
        state.tabla.clear();

        if (respuesta?.status == "200" && respuesta.detalle) {
            state.datosOriginales = respuesta.detalle;

            respuesta.detalle.forEach((registro, i) => {
                const btnVer = `<a class="btn btn-outline-secondary btn-xs" href="controlcontenedores-read-${i}">Ver</a>`;

                state.tabla.row.add([
                    registro.id || "-",
                    registro.cliente || "-",
                    registro.ot || "-",
                    registro.referencia || "-",
                    registro.instructivo || "-",
                    registro.agente || "-",
                    registro.booking || "-",
                    registro.despacho || "-",
                    registro.dus || "-",
                    registro.contenedor || "-",
                    _getEstadoBadge(registro.estado),
                    btnVer
                ]);
            });

            state.tabla.draw();
            _actualizarContadores();
        } else {
            console.error("Error al cargar datos:", respuesta);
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
     * Exporta los datos a Excel.
     */
    const exportarControlContenedores = () => {
        if (!state.tabla) return;
        const info = state.tabla.page.info();
        
        if (info.recordsDisplay === 0) {
            Swal.fire({ icon: "warning", title: "Sin datos", text: "No hay datos para exportar" });
            return;
        }

        const msg = info.recordsDisplay < info.recordsTotal
            ? `Hay <strong>${info.recordsDisplay}</strong> registros filtrados de <strong>${info.recordsTotal}</strong> totales`
            : `Hay <strong>${info.recordsTotal}</strong> registros para exportar`;

        Swal.fire({
            icon: "info", title: "Exportar Datos",
            html: `<p>${msg}</p><p class="small text-muted">Usa el botón COLECCION arriba de la tabla</p>`,
            timer: 2500, showConfirmButton: false
        });
    };

    /**
     * Inicializa los escuchadores de eventos.
     */
    const initListeners = () => {
        $("#fechaInicio, #fechaFin").off("change").on("change", () => {
            cargarControlContenedores();
        });
    };

    /**
     * Carga el detalle de un registro específico (usado en controlcontenedores-read.php).
     */
    const cargarControlContenedoresDetalle = () => {
        const indice = $("#indice").val();
        if (indice === undefined) return;

        // Si no hay datos (pestaña nueva), cargarlos primero
        if (!state.datosOriginales) {
            const { fechaInicio, fechaFin } = _establecerFechasPorDefecto();
            const respuesta = _ajax([
                "obtcontrolcontenedores",
                "fecha_inicio", fechaInicio,
                "fecha_fin", fechaFin
            ]);

            if (respuesta?.status == "200" && respuesta.detalle) {
                state.datosOriginales = respuesta.detalle;
            }
        }

        const registro = state.datosOriginales?.[indice];
        if (registro) {
            // Llenar campos de texto
            $("#instructivo").val(registro.instructivo || "");
            $("#ot").val(registro.ot || "");
            $("#estadoInput").val(registro.estado || "");
            $("#nombreCliente").val(registro.cliente || "");
            $("#referencia").val(registro.referencia || "");
            $("#booking").val(registro.booking || "");
            $("#despacho").val(registro.despacho || "");
            $("#agente").val(registro.agente || "");
            $("#dus").val(registro.dus || "");
            $("#contenedor").val(registro.contenedor || "");

            // Llenar info lateral
            $("#infoInstructivo").html(`Instructivo: <strong>${registro.instructivo || "-"}</strong>`);
            $("#infoEstado").html(`Estado: ${_getEstadoBadge(registro.estado)}`);
            $("#infoContenedor").html(`Contenedor: <strong>${registro.contenedor || "-"}</strong>`);
        }
        feather.replace();
    };

    // ==========================================
    // API PÚBLICA
    // ==========================================

    return {
        init: () => {
            initListeners();
            cargarControlContenedores();
        },
        cargarControlContenedores,
        cargarResumenControl,
        limpiarBusquedaGlobal,
        exportarControlContenedores,
        cargarControlContenedoresDetalle
    };

})();

// ==========================================
// INICIALIZACIÓN GLOBAL
// ==========================================

$(document).ready(() => {
    ControlContenedoresModule.init();
});

// Compatibilidad con llamadas legacy
Object.keys(ControlContenedoresModule).forEach(method => {
    window[method] = ControlContenedoresModule[method];
});
