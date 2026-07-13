/**
 * Módulo de Control de Certificados Fitosanitarios
 * 
 * Gestiona la visualización, filtrado y lógica de negocio para certificados.
 * Implementa el patrón de módulo para encapsular el estado y la lógica.
 * 
 * @module ControlCertificadoModule
 */
const ControlCertificadoModule = (() => {
    'use strict';

    // ==========================================
    // ESTADO DEL MÓDULO
    // ==========================================

    const state = {
        tabla: null,
        datosOriginales: null,
        debounceTimer: null,
        debounceDelay: 500,
        apiURL: "app/ajax/controlcertificado.ajax.php"
    };

    // ==========================================
    // HELPERS PRIVADOS (Métodos iniciados con _)
    // ==========================================

    /**
     * Realiza llamadas AJAX utilizando la función global `callAjax`.
     * @private
     */
    const _ajax = (accion, params = {}) => {
        const matriz = [accion];
        Object.entries(params).forEach(([key, value]) => {
            matriz.push(key);
            matriz.push(value);
        });
        return callAjax(matriz, state.apiURL);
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
     * Trunca un texto si excede la longitud máxima.
     * @private
     */
    const _truncarTexto = (texto, longitud) => {
        if (!texto) return "";
        return texto.length > longitud ? texto.substring(0, longitud) + "..." : texto;
    };

    /**
     * Configura el listener para búsqueda global con debounce.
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

    /**
     * Actualiza los contadores de registros en la interfaz.
     * @private
     */
    const _actualizarContadores = () => {
        if (!state.tabla) return;
        const info = state.tabla.page.info();
        $("#registrosTotales").text(info.recordsTotal);
        $("#registrosFiltrados").text(info.recordsDisplay);

        const filtrosActivos = state.tabla.search() !== "" ? 1 : 0;
        const badge = $("#filtrosActivos");
        badge.text(`${filtrosActivos} filtro activo(s)`);
        badge.removeClass("bg-primary bg-success bg-warning");
        if (filtrosActivos === 0) badge.addClass("bg-primary");
        else badge.addClass("bg-success");
    };

    // ==========================================
    // LÓGICA DE NEGOCIO Y UI
    // ==========================================

    /**
     * Genera un badge HTML según la glosa.
     */
    const getGlosaBadge = (glosa) => {
        if (!glosa) return '<span class="badge bg-secondary">SIN GLOSA</span>';

        const glosaUpper = glosa.toUpperCase();
        if (glosaUpper.includes("SAG")) return `<span class="badge bg-success">${glosa}</span>`;
        if (glosaUpper.includes("C. ORIGEN")) return `<span class="badge bg-blue">${glosa}</span>`;
        if (glosaUpper.includes("SERNAPESCA")) return `<span class="badge bg-primary">${glosa}</span>`;
        
        return `<span class="badge bg-warning">${glosa}</span>`;
    };

    /**
     * Carga el resumen estadístico (Cards superiores).
     * Soporta recibir los datos directamente para evitar un viaje extra de red.
     */
    const cargarResumenControl = (resumen = null) => {
        let r = resumen;
        
        if (!r) {
            const { fechaInicio, fechaFin } = _establecerFechasPorDefecto();
            const respuesta = _ajax("obtresumencontrol", { 
                fecha_inicio: fechaInicio, 
                fecha_fin: fechaFin 
            });
            if (respuesta?.status == "200" && respuesta.detalle) {
                r = respuesta.detalle;
            }
        }

        if (r) {
            $("#totalRegistros").text(r.total_registros || 0);
            $("#totalGlosas").text(r.total_glosas || 0);
            $("#totalClientes").text(r.total_clientes || 0);
            $("#totalPuertosEmbarque").text(r.total_puertos_embarque || 0);

            if (r.por_glosa?.length > 0) {
                let html = '<div class="row">';
                r.por_glosa.forEach(item => {
                    const porcentaje = ((item.cantidad / r.total_registros) * 100).toFixed(1);
                    html += `
                        <div class="col-md-3 mb-3">
                            <div class="card border-start-lg border-start-primary">
                                <div class="card-body">
                                    <div class="small text-muted">${item.glosa || "Sin Glosa"}</div>
                                    <div class="h3">${item.cantidad}</div>
                                    <div class="progress progress-sm mt-2">
                                        <div class="progress-bar bg-primary" role="progressbar"
                                             style="width: ${porcentaje}%" aria-valuenow="${porcentaje}"
                                             aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <div class="small text-muted mt-1">${porcentaje}% del total</div>
                                </div>
                            </div>
                        </div>`;
                });
                html += "</div>";
                $("#resumenPorGlosa").html(html);
            } else {
                $("#resumenPorGlosa").html('<p class="text-muted">No hay datos para mostrar</p>');
            }
        } else {
            ["#totalRegistros", "#totalGlosas", "#totalClientes", "#totalPuertosEmbarque"].forEach(sel => $(sel).text("0"));
            $("#resumenPorGlosa").html('<p class="text-muted">No hay datos para mostrar</p>');
        }
    };

    /**
     * Carga y renderiza la tabla principal de forma masiva y optimizada.
     */
    const cargarControlCertificado = () => {
        const { fechaInicio, fechaFin } = _establecerFechasPorDefecto();

        if (state.tabla === null) {
            state.tabla = initDataTable("#tablaControlCertificado");
            _configurarBusquedaGlobal();
            state.tabla.on("draw", _actualizarContadores);
        }

        const respuesta = _ajax("obtcontrolcertificado", {
            fecha_inicio: fechaInicio,
            fecha_fin: fechaFin
        });

        // Usar los datos del resumen incluidos en la misma respuesta para evitar un segundo AJAX
        cargarResumenControl(respuesta?.resumen || null);
        state.tabla.clear();

        if (respuesta?.status == "200" && respuesta.detalle) {
            state.datosOriginales = respuesta.detalle;

            // Inyectar en lote masivo para optimizar el rendimiento del DOM
            const rows = respuesta.detalle.map((registro) => {
                const btnVer = `<a class="btn btn-outline-secondary btn-xs" href="certificacion-update-${registro.id}">Ver</a>`;
                return [
                    registro.id || "-",
                    registro.cliente || "-",
                    registro.dus || "-",
                    registro.nombrenave || "-",
                    registro.puerto_embarque || "-",
                    _truncarTexto(registro.puerto_llegada, 20) || "-",
                    _truncarTexto(registro.nombreconsignatario, 20) || "-",
                    getGlosaBadge(registro.glosa),
                    registro.serie || "-",
                    btnVer
                ];
            });

            state.tabla.rows.add(rows).draw();
            _actualizarContadores();
        } else {
            console.error("Error al cargar datos:", respuesta);
        }
        feather.replace();
    };

    /**
     * Filtra la tabla por una glosa específica.
     */
    const filtrarPorGlosa = (glosa) => {
        if (!state.tabla) return;
        state.tabla.search(glosa).draw();
        $("#busquedaGlobal").val(glosa);
        _actualizarContadores();

        $(".btn-group button").removeClass("active");
        if (window.event && window.event.target) {
            window.event.target.closest("button").classList.add("active");
        }
    };

    /**
     * Limpia todos los filtros y resetea la vista.
     */
    const limpiarTodosFiltros = () => {
        if (!state.tabla) return;
        $("#busquedaGlobal").val("");
        state.tabla.search("").draw();
        _actualizarContadores();
        $(".btn-group button").removeClass("active");

        Swal.fire({
            icon: "success", title: "Filtros limpiados",
            text: "Se han eliminado todos los filtros activos",
            timer: 1500, showConfirmButton: false
        });
    };

    /**
     * Muestra alerta para exportación.
     */
    const exportarControlCertificado = () => {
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
            cargarControlCertificado();
        });
    };

    /**
     * Carga el detalle de un certificado fitosanitario específico (usado en controlcertificado-read.php).
     */
    const cargarControlCertificadoDetalle = () => {
        const idCertificado = $("#indice").val();
        if (idCertificado === undefined) return;

        // Si no hay datos (pestaña nueva), cargarlos primero
        if (!state.datosOriginales) {
            const { fechaInicio, fechaFin } = _establecerFechasPorDefecto();
            const respuesta = _ajax("obtcontrolcertificado", {
                fecha_inicio: fechaInicio,
                fecha_fin: fechaFin
            });

            if (respuesta?.status == "200" && respuesta.detalle) {
                state.datosOriginales = respuesta.detalle;
            }
        }

        const registro = state.datosOriginales?.find(r => r.id == idCertificado);
        if (registro) {
            // Llenar campos de texto
            $("#idCertificado").val(registro.id || "");
            $("#nombreCliente").val(registro.cliente || "");
            $("#dus").val(registro.dus || "");
            $("#nombreNave").val(registro.nombrenave || "");
            $("#puertoEmbarque").val(registro.puerto_embarque || "");
            $("#puertoLlegada").val(registro.puerto_llegada || "");
            $("#nombreConsignatario").val(registro.nombreconsignatario || "");
            $("#glosa").val(registro.glosa || "");
            $("#serie").val(registro.serie || "");

            // Llenar info lateral
            $("#infoId").html(`ID: <strong>${registro.id || "-"}</strong>`);
            $("#infoGlosa").html(`Glosa: ${getGlosaBadge(registro.glosa)}`);
            $("#infoSerie").html(`Serie: <strong>${registro.serie || "-"}</strong>`);
            
            // Si tiene link de Ver Certificación Completa
            if (registro.instructivo) {
                $("#btnVerCertificacion").attr("href", `certificacion-update-${registro.instructivo}`).show();
            }
        }
        feather.replace();
    };

    // ==========================================
    // API PÚBLICA
    // ==========================================

    return {
        init: () => {
            initListeners();
            cargarControlCertificado();
        },
        cargarControlCertificado,
        cargarResumenControl,
        filtrarPorGlosa,
        limpiarTodosFiltros,
        exportarControlCertificado,
        getGlosaBadge,
        cargarControlCertificadoDetalle,
        limpiarBusquedaGlobal: () => {
            $("#busquedaGlobal").val("").trigger("keyup");
        }
    };

})();

// ==========================================
// INICIALIZACIÓN GLOBAL
// ==========================================

$(document).ready(() => {
    ControlCertificadoModule.init();
});

// Compatibilidad con llamadas legacy
Object.keys(ControlCertificadoModule).forEach(method => {
    window[method] = ControlCertificadoModule[method];
});
