/**
 * Módulo de Control de Solicitudes de Pago
 * 
 * Gestiona la visualización y filtrado de solicitudes de pago.
 * Implementa el patrón de módulo para encapsular el estado y la lógica.
 * 
 * @module ControlSolicitudesPagoImpoModule
 */
var ControlSolicitudesPagoImpoModule = (() => {
    'use strict';

    // ==========================================
    // ESTADO DEL MÓDULO
    // ==========================================

    const state = {
        tabla: null,
        apiURL: "app/ajax/controlsolicitudespagoimpo.ajax.php"
    };

    // ==========================================
    // HELPERS PRIVADOS (Métodos iniciados con _)
    // ==========================================

    /**
     * Realiza llamadas AJAX asíncronas utilizando `jQuery.ajax`.
     * @private
     */
    const _ajaxAsync = async (data) => {
        return new Promise((resolve) => {
            $.ajax({
                url: state.apiURL,
                method: "POST",
                data: data,
                dataType: "json",
                success: resolve,
                error: (xhr, status, error) => {
                    console.error("Error AJAX:", error);
                    console.log("Detalle XHR:", xhr);
                    resolve(xhr.responseJSON || null);
                }
            });
        });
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

        const hoyStr = _getFechaActual();
        if ($("#fechaFin").val() > hoyStr) {
            $("#fechaFin").val(hoyStr);
            fechaFin = hoyStr;
        }

        // Restricción para evitar fechas futuras en el selector
        $("#fechaInicio, #fechaFin").attr("max", hoyStr);

        return { fechaInicio, fechaFin };
    };

    /**
     * Mapea el código de estado a un texto descriptivo.
     * @private
     */
    const _getEstadoTexto = (estadoCode) => {
        const estados = {
            "0": "ELIMINADO",
            "1": "BORRADOR",
            "3": "ANULADO",
            "2": "ENVIADO",
            "4": "PAGADO"
        };
        return estados[String(estadoCode)] || "DESCONOCIDO";
    };

    /**
     * Genera un badge HTML según el estado.
     * @private
     */
    const _getEstadoBadge = (estadoCode) => {
        const texto = _getEstadoTexto(estadoCode);
        const code = String(estadoCode);

        switch (code) {
            case "0": return `<span class="badge bg-dark">${texto}</span>`;
            case "1": return `<span class="badge bg-secondary">${texto}</span>`;
            case "2": return `<span class="badge bg-primary">${texto}</span>`;
            case "3": return `<span class="badge bg-danger">${texto}</span>`;
            case "4": return `<span class="badge bg-success">${texto}</span>`;
            default: return `<span class="badge bg-dark">${texto}</span>`;
        }
    };

    /**
     * Helper para formatear RUT (Sin puntos, con guion)
     * @private
     */
    const _formatRut = (rut) => {
        if (!rut) return '';
        rut = String(rut).replace(/[.\s]/g, '');
        if (rut.indexOf('-') === -1 && rut.length > 1) {
            return rut.slice(0, -1) + '-' + rut.slice(-1);
        }
        return rut;
    };

    /**
     * Helper para formatear Fechas (D-M-Y)
     * @private
     */
    const _formatDateStr = (dateStr) => {
        if (!dateStr || dateStr.includes('0000-00-00') || dateStr === '-') return dateStr || '-';
        const soloFecha = dateStr.split(' ')[0];
        const partes = soloFecha.split('-');
        if (partes.length !== 3) return dateStr;
        return `${partes[2]}-${partes[1]}-${partes[0]}`;
    };

    /**
     * Configura la búsqueda global sincronizada con el input UI.
     * @private
     */
    const _configurarBusquedaGlobal = () => {
        const $input = $("#busquedaGlobal");
        if ($input.length) {
            $input.off("input").on("input", function () {
                state.tabla.search(this.value).draw();
                _actualizarContadores();
            });
        }
    };

    /**
     * Actualiza los contadores de registros en la interfaz.
     * @private
     */
    const _actualizarContadores = () => {
        if (!state.tabla) return;
        const info = state.tabla.page.info();
        $("#registrosFiltrados").text(info.recordsDisplay);
        $("#registrosTotales").text(info.recordsTotal);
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
     * Carga y renderiza la tabla de solicitudes.
     */
    const cargarSolicitudes = async () => {
        const { fechaInicio, fechaFin } = _establecerFechasPorDefecto();

        if (!fechaInicio || !fechaFin) {
            _notificar('warning', 'Fechas requeridas', 'Por favor seleccione fecha de inicio y fin.');
            return;
        }

        if (state.tabla === null) {
            const domConfig =
                "<'row gx-2 mb-3'<'col-sm-12 col-md-4 pb-3 d-flex justify-content-start align-items-center'f><'col-sm-12 col-md-8 d-flex justify-content-sm-between justify-content-md-end align-items-center'lB>>" +
                "<'row gx-2'<'col-12 mb-3'tr>>" +
                "<'row gx-2'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>";
            const buttonsConfig = getExportButtons();
            state.tabla = configureDataTable("#tablaControlSolicitudesPagoImpo", domConfig, buttonsConfig, { responsive: true, scrollX: false, autoWidth: false });
            // Ordenar por fecha (columna 9) descendente
            state.tabla.order([9, "desc"]);
            _configurarBusquedaGlobal();
            state.tabla.on("draw", _actualizarContadores);
        }


        loadingScreen.fire();

        const respuesta = await _ajaxAsync({
            obtsolicitudes: true,
            fecha_inicio: fechaInicio,
            fecha_fin: fechaFin
        });

        loadingScreen.close();

        console.log("Respuesta cruda del servidor:", respuesta);

        state.tabla.clear();

        if (respuesta && respuesta.status == "200" && respuesta.detalle) {
            console.log("Renderizando " + respuesta.detalle.length + " registros.");
            respuesta.detalle.forEach(registro => {
                if (!registro || typeof registro !== 'object') return;

                let btnVer = '';
                if (registro.origen === 'impo') {
                    btnVer = `<a class="btn btn-outline-secondary btn-xs" href="solicitudespagoimpo-update-${registro.id}">Ver</a>`;
                } else {
                    btnVer = `<a class="btn btn-outline-secondary btn-xs" href="solicitudespago-update-${registro.id}">Ver</a>`;
                }

                const idVisual = `${registro.prefijo}-${registro.id || ''}`;
                const montoAmo = registro.monto ? Math.floor(Number(registro.monto)).toString() : "0";

                const nomServicio = registro.nombreservicio || "-";
                const badgeServicioClass = nomServicio.toUpperCase() === "ERROR MIH" ? "bg-danger" : "bg-light text-dark";
                const servicioBadge = `<span class="badge ${badgeServicioClass}">${nomServicio}</span>`;

                state.tabla.row.add([
                    idVisual,
                    registro.booking || "-",
                    truncarTexto(registro.cliente || "-", 20),
                    registro.rut_exportador || "-",
                    truncarTexto(registro.motonave || "-", 20),
                    servicioBadge,
                    Math.floor(Number(registro.cantidad || 0)).toString(),
                    `<div class="text-end" style="text-align: right;">${montoAmo}</div>`,
                    _getEstadoBadge(registro.estado),
                    _formatDateStr(registro.fechacreacion || "-"),
                    btnVer
                ]);
            });

            state.tabla.draw();
            _actualizarContadores();
        } else {
            const msg = respuesta?.mensaje || 'No se encontraron registros.';
            _notificar('info', 'Sin Resultados', msg);
            _actualizarContadores();
        }

        feather.replace();
    };

    /**
     * Limpia la búsqueda global.
     */
    const limpiarBusquedaGlobal = () => {
        $("#busquedaGlobal").val("").trigger("input");
    };

    /**
     * Inicializa los escuchadores de eventos.
     */
    const initListeners = () => {
        $("#fechaInicio, #fechaFin").off("change").on("change", function () {
            cargarSolicitudes();
        });
    };

    /**
     * Exporta los datos actuales a Excel.
     */
    const exportarExcel = () => {
        const fechaInicio = $("#fechaInicio").val();
        const fechaFin = $("#fechaFin").val();

        if (!fechaInicio || !fechaFin) {
            _notificar('warning', 'Fechas requeridas', 'Seleccione un rango de fechas para exportar.');
            return;
        }

        loadingScreen.fire();

        $.ajax({
            url: "app/ajax/controlsolicitudespagoimpo.ajax.php",
            method: "POST",
            data: {
                exportarExcelJson: true,
                fecha_inicio: fechaInicio,
                fecha_fin: fechaFin
            },
            success: function (response) {
                loadingScreen.close();

                // Si la respuesta es string (por el trait), intentamos parsear
                let jsonResponse = response;
                if (typeof response === 'string') {
                    try {
                        jsonResponse = JSON.parse(response);
                    } catch (e) {
                        console.error("Error parsing JSON response", e);
                    }
                }

                if (jsonResponse && jsonResponse.status === 200 && jsonResponse.detalle) {
                    const data = jsonResponse.detalle;

                    // Definir encabezados según repo_sol.md
                    const headers = [
                        "ID", "ESTADO", "PRIORIDAD", "FECHA / HORA", "TIPO VIAJE",
                        "CLIENTE", "RUT CLIENTE", "PROVEEDOR", "RUT", "SERVICIO",
                        "CANTIDAD", "MONTO", "CTA. CORRIENTE", "EMAIL", "NUM. IE / IMPO",
                        "BOOKING / BL", "TRANSPORTE", "FECHA PAGO FINANZAS", "USUARIO", "NUM NC",
                        "NOTA"
                    ];

                    // Helpers para formato de texto
                    const toUpper = (val) => String(val || '').toUpperCase();
                    const toLower = (val) => String(val || '').toLowerCase();

                    // Mapear datos a filas
                    const rows = data.filter(item => item && typeof item === 'object').map(item => [
                        `${item.prefijo || ''}${item.id || ''}`,
                        toUpper(item.nombre_estado || item.estado || ''),
                        'N/A',
                        _formatDateStr(item.fechacreacion || ''),
                        toUpper(item.tipoembarque_mapeado || item.tipoembarque || ''),
                        toUpper(item.cliente || ''),
                        _formatRut(item.rut_exportador),
                        toUpper(item.nombre_proveedor || ''),
                        _formatRut(item.rut_proveedor_limpio || item.rut),
                        toUpper(item.nombretiposervicio || item.nombreservicio || ''),
                        Math.floor(Number(item.cantidad || 0)).toString(),
                        Math.floor(Number(item.monto_redondeado || item.monto || 0)).toString(),
                        toUpper(item.numerocuenta || item.cuenta || ''),
                        toLower(item.correo || ''),
                        item.num_ie_impo || '', // NUM. IE / IMPO
                        toUpper(item.booking_final || item.booking || ''),
                        toUpper(item.motonave || ''),
                        _formatDateStr(item.fechapagado || ''),
                        toUpper(item.nombre_usuario || item.usuario || ''),
                        (item.notadecobro && Number(item.notadecobro) > 0) ? String(item.notadecobro) : '', // NUM NC
                        toUpper(item.obs || '')
                    ]);

                    // Crear libro de Excel usando SheetJS (XLSX)
                    const wb = XLSX.utils.book_new();
                    const ws = XLSX.utils.aoa_to_sheet([headers, ...rows]);

                    // Ajustar anchos de columna (20 caracteres aprox)
                    const wscols = headers.map(() => ({ wch: 20 }));
                    ws['!cols'] = wscols;

                    XLSX.utils.book_append_sheet(wb, ws, "Solicitudes de Pago");

                    // Generar nombre de archivo
                    const dateStr = new Date().toISOString().slice(0, 19).replace(/[:T]/g, '_');
                    const filename = `Reporte_Solicitudes_Pago_${dateStr}.xlsx`;

                    // Descargar archivo
                    XLSX.writeFile(wb, filename);

                    _notificar('success', 'Exportación exitosa', 'El archivo Excel se ha generado correctamente.');
                } else {
                    _notificar('error', 'Sin datos', 'No se encontraron registros para el rango seleccionado.');
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                loadingScreen.close();
                console.error("Error AJAX:", textStatus, errorThrown);
                _notificar('error', 'Error técnico', 'No se pudo obtener la data del servidor: ' + textStatus);
            }
        });
    };

    // ==========================================
    // API PÚBLICA
    // ==========================================

    return {
        init: () => {
            initListeners();
            cargarSolicitudes();
        },
        cargarSolicitudes,
        exportarExcel,
        limpiarBusquedaGlobal
    };

})();

// ==========================================
// INICIALIZACIÓN GLOBAL
// ==========================================

$(document).ready(() => {
    ControlSolicitudesPagoImpoModule.init();
});

// Compatibilidad con llamadas legacy
window.carga = ControlSolicitudesPagoImpoModule.cargarSolicitudes;
Object.keys(ControlSolicitudesPagoImpoModule).forEach(method => {
    window[method] = ControlSolicitudesPagoImpoModule[method];
});