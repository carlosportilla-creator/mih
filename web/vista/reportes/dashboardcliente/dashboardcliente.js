/**
 * Módulo Dashboard Cliente
 * Gestiona el seguimiento de operaciones para exportadores en el portal de clientes.
 */
var DashboardCliente = (() => {
    'use strict';

    const state = {
        tabla: null,
        apiURL: "app/ajax/dashboardcliente.ajax.php",
        debounceTimer: null
    };

    /**
     * Inicializa fechas por defecto (últimos 3 meses)
     * @private
     */
    const _initFechas = () => {
        const hoy = new Date();
        const hace3Meses = new Date();
        hace3Meses.setMonth(hoy.getMonth() - 3);

        const formatDate = (date) => date.toISOString().split('T')[0];

        $("#fechaInicio").val(formatDate(hace3Meses));
        $("#fechaFin").val(formatDate(hoy));
    };

    /**
     * Carga de datos vía AJAX
     */
    const cargarDatos = () => {
        const inicio = $("#fechaInicio").val();
        const fin = $("#fechaFin").val();

        if (state.tabla === null) {
            state.tabla = initDataTable("#tablaDashboardCliente");
        }

        // Manejo de loading screen estandar del proyecto
        if ($("#loadingScreen").length > 0) $("#loadingScreen").show();

        $.ajax({
            url: state.apiURL,
            method: "POST",
            data: {
                obtdashboardcliente: true,
                fecha_inicio: inicio,
                fecha_fin: fin
            },
            dataType: "json",
            success: (res) => {
                if ($("#loadingScreen").length > 0) $("#loadingScreen").hide();
                console.log("Dashboard response:", res);
                state.tabla.clear();

                if (res.status == 200 && res.detalle && res.detalle.length > 0) {
                    // Configurar botones de reportes globales con el cliente y fechas
                    const clienteId = res.detalle[0].cliente_id;
                    const urlInicio = $("#fechaInicio").val();
                    const urlFin = $("#fechaFin").val();
                    
                    if(clienteId) {
                        const baseParams = `cliente=${clienteId}&inicio=${urlInicio}&fin=${urlFin}`;
                        $("#globalLinkRAE").attr("href", `index.php?ruta=ratificacionembarque&${baseParams}`);
                        $("#globalLinkIVV").attr("href", `index.php?ruta=reporteivv&${baseParams}`);
                        $("#globalLinkGastos").attr("href", `index.php?ruta=controlgastos&${baseParams}`);
                        $("#globalLinkDoc").attr("href", `index.php?ruta=controldocumental&${baseParams}`);
                        $("#globalLinkDUS").attr("href", `index.php?ruta=reportedus&${baseParams}`);
                        $("#dropdownReportes").removeAttr("disabled");
                    }

                    res.detalle.forEach(reg => {
                        state.tabla.row.add([
                            `<span>${reg.ot}</span>`,
                            reg.cliente_nombre || "Desconocido",
                            reg.motonave || "N/A",
                            reg.puerto_embarque || "N/A",
                            `<span>${reg.etd || "-"}</span>`,
                            `<div class="text-center">
                                <button class="btn btn-datatable btn-icon btn-transparent-dark" onclick="DashboardCliente.mostrarMando('${reg.ot}', '${reg.cliente_id}')">
                                    <i data-feather="more-vertical"></i>
                                </button>
                            </div>`
                        ]);
                    });
                }
                state.tabla.draw();
                feather.replace();
            },
            error: (xhr, status, error) => {
                if ($("#loadingScreen").length > 0) $("#loadingScreen").hide();
                console.error("Error al cargar dashboard del cliente.");
                console.error("Status:", status);
                console.error("Error:", error);
                console.error("XHResponse:", xhr.responseText);
            }
        });
    };

    /**
     * Abre el modal de mando operativo y configura los links específicos de la OT
     * @param {string} ot 
     * @param {string} idCliente 
     */
    const mostrarMando = (ot, idCliente = "") => {
        $("#modalOTLabel").text(ot);
        
        // Configuración de links dinámicos (solo los que son específicos de la OT)
        $("#linkControlOperativo").attr("href", `index.php?ruta=controloperativocliente&ot=${ot}&cliente=${idCliente}`);

        // Restaurados por solicitud de acceso rápido, pero manteniendo la estructura global (sin OT y con fechas)
        const urlInicio = $("#fechaInicio").val();
        const urlFin = $("#fechaFin").val();
        const baseParams = `cliente=${idCliente}&inicio=${urlInicio}&fin=${urlFin}`;
        
        // Guardamos las URLs en atributos data-href para usarlas con el validador
        $("#linkControlDocumental").attr("data-href", `index.php?ruta=controldocumental&${baseParams}&ot=${ot}`).attr("data-api", `${window.API_BASE}/controldocumental?cliente=${idCliente}&ot=${ot}`);
        $("#linkDUS").attr("data-href", `index.php?ruta=reportedus&${baseParams}&ot=${ot}`).attr("data-api", `${window.API_BASE}/reportedus?cliente=${idCliente}&ot=${ot}`);
        $("#linkControlGastos").attr("data-href", `index.php?ruta=controlgastos&${baseParams}&ot=${ot}`).attr("data-api", `${window.API_BASE}/controlgastos?cliente=${idCliente}&ot=${ot}`);
        $("#linkIVV").attr("data-href", `index.php?ruta=reporteivv&${baseParams}&ot=${ot}`).attr("data-api", `${window.API_BASE}/reporteivv?cliente=${idCliente}&ot=${ot}`);
        $("#linkRAE").attr("data-href", `index.php?ruta=ratificacionembarque&${baseParams}&ot=${ot}`).attr("data-api", `${window.API_BASE}/ratificacionembarque?cliente=${idCliente}&ot=${ot}`);

        $("#modalOperaciones").modal("show");
    };

    /**
     * Valida si un endpoint tiene datos antes de redirigir al usuario.
     */
    const validarYRedirigir = async (urlVista, urlApi) => {
        Swal.fire({
            title: 'Verificando registros...',
            text: 'Comprobando disponibilidad de información...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        try {
            const res = await fetch(urlApi, {
                headers: { 'Authorization': `Bearer ${window.API_TOKEN}` }
            });
            const respuesta = await res.json();

            if (respuesta.status === 200 && respuesta.detalle && respuesta.detalle.length > 0) {
                window.location.href = urlVista;
            } else {
                Swal.fire({
                    icon: 'info',
                    title: 'Sin Registros',
                    text: 'Esta OT no tiene información disponible para este reporte todavía.',
                    confirmButtonColor: '#0061f2'
                });
            }
        } catch (error) {
            console.error("Error validando datos:", error);
            window.location.href = urlVista; // En caso de error de red, igual redirigimos para no bloquear
        }
    };

    /**
     * Exportar a Excel
     */
    const exportar = () => {
        if (!state.tabla) return;
        $(".buttons-excel").trigger("click");
    };

    return {
        init: () => {
            _initFechas();
            cargarDatos();
            feather.replace();

            // Interceptar clics en los enlaces del modal para validación previa
            $("#modalOperaciones").on("click", ".card.lift", function(e) {
                const urlVista = $(this).attr("data-href");
                const urlApi = $(this).attr("data-api");
                
                if (urlVista && urlApi) {
                    e.preventDefault();
                    validarYRedirigir(urlVista, urlApi);
                }
            });
        },
        cargarDatos,
        mostrarMando,
        exportar
    };
})();

$(document).ready(() => {
    DashboardCliente.init();
});
