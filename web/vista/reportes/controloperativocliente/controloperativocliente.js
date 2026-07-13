/**
 * Módulo Control Operativo de Carga (Versión Cliente)
 */
var ControlOperativoClienteModule = (() => {
    'use strict';

    const state = {
        tabla: null,
        apiURL: "app/ajax/controloperativocliente.ajax.php"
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
        const ot = _getParam('ot');
        const cliente = _getParam('cliente');

        if (ot) {
            $(".page-header-subtitle").html(`<span class="badge bg-yellow text-black"><i data-feather="target" class="me-1"></i> OT: ${ot}</span>`);
            $("#header_ot").text(ot);
        }

        if ($("#loadingScreen").length > 0) $("#loadingScreen").show();

        $.ajax({
            url: state.apiURL,
            method: "POST",
            data: {
                obtcontroloperativocliente: true,
                ot: ot,
                cliente: cliente
            },
            dataType: "json",
            success: (res) => {
                console.log("Control Operativo API Response:", res);
                if ($("#loadingScreen").length > 0) $("#loadingScreen").hide();
                
                const data = (res && Array.isArray(res.detalle)) ? res.detalle : [];
                console.log("Processing table data, rows count:", data.length);

                // Destruir tabla actual para recrearla con datos frescos y evitar bugs de renderizado
                if ($.fn.DataTable.isDataTable("#tablaControlOperativo")) {
                    $("#tablaControlOperativo").DataTable().destroy();
                }
                
                const $tbody = $("#tablaControlOperativo tbody");
                $tbody.empty();

                let declarados = 0;
                let despachados = 0;
                let zona_primaria = 0;
                let entregados = 0;

                if (data.length > 0) {
                    const first = data[0];
                    $("#header_nave").text(first.nave || "N/A");
                    $("#header_puerto").text(first.puerto_embarque || "N/A");
                    $("#header_cliente").text(first.cliente_nombre || "---");

                    declarados = data.length;

                    data.forEach(reg => {
                        if (reg.fecha_despacho && reg.fecha_despacho !== "N/A" && reg.fecha_despacho !== "-") despachados++;
                        if (reg.fecha_ingreso_zona_primaria && reg.fecha_ingreso_zona_primaria !== "N/A" && reg.fecha_ingreso_zona_primaria !== "-") zona_primaria++;
                        if (reg.fecha_disponible && reg.fecha_disponible !== "N/A" && reg.fecha_disponible !== "-") entregados++;

                        const rowHtml = `
                            <tr>
                                <td>${reg.dus || "-"}</td>
                                <td>${reg.consignatario || "-"}</td>
                                <td>${reg.puerto_destino || "-"}</td>
                                <td>${reg.especie || "-"}</td>
                                <td>${reg.booking || "-"}</td>
                                <td>${reg.espacio || "-"}</td>
                                <td>${reg.referencia || "-"}</td>
                                <td><span class="fw-bold">${reg.sigla || "-"}</span></td>
                                <td>${reg.fecha_despacho || "-"}</td>
                                <td><span class="badge bg-light text-muted">${reg.fecha_ingreso_zona_primaria || "N/A"}</span></td>
                                <td><span class="badge bg-light text-muted">${reg.fecha_disponible || "N/A"}</span></td>
                                <td><span class="badge bg-light text-muted">${reg.matriz || "N/A"}</span></td>
                                <td><span class="badge bg-light text-muted">${reg.late_arrival || "N/A"}</span></td>
                            </tr>
                        `;
                        $tbody.append(rowHtml);
                    });
                }

                // Inicializar DataTables sobre el HTML ya poblado
                state.tabla = initDataTable("#tablaControlOperativo");

                // Actualizar cards del semáforo
                $("#card_declarados").text(declarados);
                $("#card_despachados").text(despachados);
                $("#card_zona_primaria").text(zona_primaria);
                $("#card_entregados").text(entregados);
                $("#card_saldo").text(declarados - despachados);

                feather.replace();
            },
            error: (xhr) => {
                if ($("#loadingScreen").length > 0) $("#loadingScreen").hide();
                console.error("Error al cargar Control Operativo:", xhr.responseText);
            }
        });
    };

    return {
        init: () => {
            cargarDatos();
        },
        cargarDatos
    };

})();

$(document).ready(() => {
    ControlOperativoClienteModule.init();
});
