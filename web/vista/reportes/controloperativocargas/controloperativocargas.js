/**
 * Módulo de Control Operativo de Cargas
 * 
 * Gestiona la visualización y filtrado de cargas operativas basadas en datos DUS.
 * Implementa el patrón de módulo para encapsular el estado y la lógica.
 * 
 * @module ControlOperativoCargasModule
 */
const ControlOperativoCargasModule = (() => {
    'use strict';

    // ==========================================
    // ESTADO DEL MÓDULO
    // ==========================================

    const state = {
        tabla: null,
        datosOriginales: null,
        debounceTimer: null,
        debounceDelay: 500,
        apiURL: "app/ajax/controloperativocargas.ajax.php"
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

        return { fechaInicio, fechaFin };
    };

    /**
     * Trunca texto si excede la longitud máxima.
     * @private
     */
    const _truncarTexto = (texto, longitud) => {
        if (!texto) return "";
        return texto.length > longitud ? texto.substring(0, longitud) + "..." : texto;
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
            "obtresumen",
            "fecha_inicio", fechaInicio,
            "fecha_fin", fechaFin
        ]);

        if (respuesta?.status == "200" && respuesta.detalle) {
            const r = respuesta.detalle;
            $("#totalDUS").text(r.total_dus || 0);
            $("#totalBookings").text(r.total_bookings || 0);
            $("#totalClientes").text(r.total_clientes || 0);
            $("#totalConsignatarios").text(r.total_consignatarios || 0);
            $("#totalContenedores").text(r.total_contenedores || 0);
            $("#totalEspecies").text(r.total_especies || 0);
        } else {
            ["#totalDUS", "#totalBookings", "#totalClientes", "#totalConsignatarios", "#totalContenedores", "#totalEspecies"]
                .forEach(id => $(id).text("0"));
        }
    };

    /**
     * Carga y renderiza la tabla principal.
     */
    const cargarControlOperativoCargas = () => {
        const { fechaInicio, fechaFin } = _establecerFechasPorDefecto();

        if (state.tabla === null) {
            state.tabla = initDataTable("#tablaControlOperativoCargas");
            _configurarBusquedaGlobal();
            state.tabla.on("draw", _actualizarContadores);
        }

        const respuesta = _ajax([
            "obtcontroloperativocargas",
            "fecha_inicio", fechaInicio,
            "fecha_fin", fechaFin
        ]);
        cargarResumenControl();
        state.tabla.clear();

        if (respuesta?.status == "200" && respuesta.detalle) {
            state.datosOriginales = respuesta.detalle;

            respuesta.detalle.forEach((registro, i) => {
                const btnVer = `<a class="btn btn-outline-secondary btn-xs" href="controloperativocargas-read-${i}">Ver</a>`;

                state.tabla.row.add([
                    i + 1,
                    registro.cliente || "-",
                    registro.agente || "-",
                    registro.booking || "-",
                    registro.referencia || "-",
                    registro.dus || "-",
                    _truncarTexto(registro.consignatario, 15) || "-",
                    registro.contenedor || "-",
                    _truncarTexto(registro.especie, 10) || "-",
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
    const exportarControlOperativoCargas = () => {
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
            cargarControlOperativoCargas();
        });
    };

    // ==========================================
    // API PÚBLICA
    // ==========================================

    return {
        init: () => {
            initListeners();
            cargarControlOperativoCargas();
        },
        cargarControlOperativoCargas,
        cargarResumenControl,
        limpiarBusquedaGlobal,
        exportarControlOperativoCargas
    };

})();

// ==========================================
// INICIALIZACIÓN GLOBAL
// ==========================================

$(document).ready(() => {
    ControlOperativoCargasModule.init();
});

// Compatibilidad con llamadas legacy
Object.keys(ControlOperativoCargasModule).forEach(method => {
    window[method] = ControlOperativoCargasModule[method];
});
