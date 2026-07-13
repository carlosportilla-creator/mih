/**
 * Módulo Reporte RAE (Ratificación de Embarque)
 */
var ReporteRAEModule = (() => {
    'use strict';

    const state = {
        tabla: null,
        apiURL: "app/ajax/reporterae.ajax.php"
    };

    /**
     * Obtiene parámetros de la URL
     * @private
     */
    const _getParam = (name) => {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(name);
    };

    /**
     * Carga de datos vía AJAX
     */
    const cargarDatos = () => {
        const ot = _getParam('ot') || $("#reporte_ot").val();
        const cliente = _getParam('cliente') || $("#reporte_cliente").val();

        if ($("#loadingScreen").length > 0) $("#loadingScreen").show();

        $.ajax({
            url: state.apiURL,
            method: "POST",
            data: {
                obtreporterae: true,
                ot: ot,
                cliente: cliente
            },
            dataType: "json",
            success: (res) => {
                if ($("#loadingScreen").length > 0) $("#loadingScreen").hide();
                
                const data = (res && Array.isArray(res.detalle)) ? res.detalle : [];
                
                // Destruir tabla actual para recrearla
                if ($.fn.DataTable.isDataTable("#tablaReporteRAE")) {
                    $("#tablaReporteRAE").DataTable().destroy();
                }
                
                const $tbody = $("#tablaReporteRAE tbody");
                $tbody.empty();

                if (data.length > 0) {
                    const first = data[0];
                    $("#header_cliente").text(first.cliente_nombre || "---");

                    data.forEach(reg => {
                        const rowHtml = `
                        <tr>
                            <td style="width: 20px;">${reg.viaje || "N/A"}</td>
                            <td>${reg.nave || "N/A"}</td>
                            <td style="width: 20px;">${reg.referencia || "S/R"}</td>
                            <td style="width: 50px;">${reg.puerto_embarque || "N/A"}</td>
                            <td style="width: 20px;">${reg.fecha_zarpe || "N/A"}</td>
                        <td class="text-center" style="width: 10px; min-width: 80px;">
                                <button class="btn btn-outline-secondary btn-xs" 
                                    ${reg.id_control ? `onclick="window.location.href='controlembarque-detalle-${reg.id_control}'"` : 'disabled'}
                                    title="${reg.id_control ? 'Ver detalle Calibre' : 'Sin Control de Embarque'}">
                                    VER
                                </button>
                                <button class="btn btn-primary btn-xs ms-1" 
                                    ${(reg.referencia && parseInt(reg.total_contenedores) > 0) ? `onclick="ReporteRAEModule.descargarTXT('${reg.referencia}', '${reg.puerto_embarque || ''}')"` : 'disabled'}
                                    title="${parseInt(reg.total_contenedores) > 0 ? 'Descargar TXT RAE' : 'Sin carga recepcionada'}">
                                    TXT
                                </button>
                            </td>
                        </tr>
                        `;
                        $tbody.append(rowHtml);
                    });
                }

                // Inicializar DataTables
                state.tabla = initDataTable("#tablaReporteRAE", {
                    order: [[1, 'asc']], // Ordenar por referencia por defecto
                    pageLength: 25
                });

                feather.replace();
            },
            error: (xhr) => {
                if ($("#loadingScreen").length > 0) $("#loadingScreen").hide();
                console.error("Error al cargar RAE:", xhr.responseText);
            }
        });
    };

    /**
     * Configura los eventos de la vista
     * @private
     */
    const _setupEvents = () => {


        // Botón de exportación
        $('[data-export="excel"]').on("click", () => {
            if (state.tabla) {
                // El plugin de Buttons de DataTables suele manejar esto si está configurado
                // Si no, podríamos activar el click del botón nativo de DT
                state.tabla.button('.buttons-excel').trigger();
            }
        });
    };

    const descargarTXT = (referencia, puerto) => {
        const ot = _getParam('ot') || $("#reporte_ot").val();
        const cliente = _getParam('cliente') || $("#reporte_cliente").val();
        
        const url = state.apiURL + '?generar_rae_txt=true&ot=' + ot + '&cliente=' + cliente + '&referencia=' + referencia + '&puerto=' + encodeURIComponent(puerto);
        window.open(url, '_blank');
    };

    return {
        init: () => {
            cargarDatos();
            _setupEvents();
        },
        cargarDatos,
        descargarTXT
    };

})();

$(document).ready(() => {
    ReporteRAEModule.init();
});
