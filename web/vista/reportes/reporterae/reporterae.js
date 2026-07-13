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
                            <td class="text-center" style="width: 20px;">
                                <button class="btn btn-datatable btn-icon btn-transparent-dark" 
                                    onclick="window.location.href='control-embarque-detalle-${reg.id_control}'" 
                                    title="Ver detalle Calibre">
                                    <i data-feather="file-text"></i>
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
        // Filtro personalizado por referencia
        $("#filtroReferencia").on("keyup", function() {
            if (state.tabla) {
                state.tabla.column(1).search(this.value).draw();
            }
        });

        // Botón de exportación
        $('[data-export="excel"]').on("click", () => {
            if (state.tabla) {
                // El plugin de Buttons de DataTables suele manejar esto si está configurado
                // Si no, podríamos activar el click del botón nativo de DT
                state.tabla.button('.buttons-excel').trigger();
            }
        });
    };

    return {
        init: () => {
            cargarDatos();
            _setupEvents();
        },
        cargarDatos
    };

})();

$(document).ready(() => {
    ReporteRAEModule.init();
});
