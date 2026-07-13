/**
 * Módulo para la gestión del Libro Circunstanciado.
 * 
 * Encapsula la lógica de carga, filtrado y exportación para el Libro Circunstanciado.
 * 
 * @module LibroCircunstanciadoModule
 */
var LibroCircunstanciadoModule = (() => {
    "use strict";

    // ==========================================
    // ESTADO DEL MÓDULO
    // ==========================================

    const state = {
        tabla: null,
        apiURL: "app/ajax/librocircunstanciado.ajax.php",
        countPendientes: 0,
        listHtml: ""
    };

    // ==========================================
    // HELPERS PRIVADOS (Métodos iniciados con _)
    // ==========================================

    /**
     * Inicializa o recupera la instancia de DataTable.
     * @private
     */
    const _initTable = () => {
        if (!state.tabla) {
            state.tabla = initDataTable("#tablaLibroCircunstanciado");
        }
        return state.tabla;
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
     * Establece fechas por defecto (1 de enero del año actual hasta hoy) si los campos están vacíos.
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
     * Genera el HTML del badge de estado.
     * @private
     */
    const _getEstadoBadge = (estado) => {
        const mapasEstados = {
            "DISPONIBLE": "<span class='badge bg-yellow'>Disponible</span>",
            "AT": "<span class='badge bg-blue'>En Trámite</span>",
            "LEG": "<span class='badge bg-success'>Legalizado</span>",
            "ANULADO": "<span class='badge bg-danger'>Anulado</span>",
            "INSTRUCTIVO_SIN_ENCABEZADO": "<span class='badge bg-danger'>Sin Encabezado</span>",
            "INSTRUCTIVO_NO_EXISTE": "<span class='badge bg-danger'>No Existe</span>",
            "SIN_DUS": "<span class='badge bg-secondary'>Sin DUS</span>"
        };
        return mapasEstados[estado] || `<span class='badge bg-dark'>${estado}</span>`;
    };

    /**
     * Muestra la alerta SweetAlert con los DUS pendientes.
     * @private
     */
    const _mostrarSweetAlert = () => {
        if (state.countPendientes > 0) {
            Swal.fire({
                title: 'DUS Pendientes de Legalización',
                html: `
                    <div class="text-start mb-3 text-dark" style="font-size: 14px;">
                        Existen <strong class="text-danger">${state.countPendientes} DUS</strong> con plazo de legalización vencido o por vencer en los próximos 10 días.
                    </div>
                    <div style="max-height: 250px; overflow-y: auto; padding-right: 5px;">
                        ${state.listHtml}
                    </div>
                `,
                icon: 'warning',
                confirmButtonText: 'Entendido',
                customClass: {
                    confirmButton: 'btn btn-primary'
                }
            });
        }
    };

    /**
     * Formatea una fecha para mostrar en la tabla.
     * @private
     */
    const _formatearFecha = (fecha) => {
        return fecha ? new Date(fecha).toLocaleDateString() : "<span class='text-muted'>-</span>";
    };
    /**
     * Carga el resumen de contadores.
     * @private
     */
    const _cargarResumen = (fechaInicio, fechaFin, estado) => {
        const matriz = ["obtresumenlibro", "fecha_inicio", fechaInicio, "fecha_fin", fechaFin];
        if (estado) matriz.push("estado", estado);

        const respuesta = callAjax(matriz, state.apiURL);

        if (respuesta?.status == "200" && respuesta.detalle) {
            const { total_registros, total_at, total_at_zarpados, total_leg, total_clientes } = respuesta.detalle;
            $("#totalRegistros").text(total_registros || 0);
            $("#totalAT").text(total_at || 0);
            $("#totalATZarpados").text(total_at_zarpados || 0);
            $("#totalLEG").text(total_leg || 0);
            $("#totalClientes").text(total_clientes || 0);
        } else {
            ["#totalRegistros", "#totalAT", "#totalLEG", "#totalClientes"].forEach(s => $(s).text("0"));
        }
    };

    // ==========================================
    // LÓGICA DE NEGOCIO Y UI
    // ==========================================

    /**
     * Carga los datos del libro circunstanciado en la tabla.
     */
    const cargarLibro = () => {
        const tabla = _initTable();
        const { fechaInicio, fechaFin } = _establecerFechasPorDefecto();
        const estado = $("#filtroEstado").val();

        const matriz = [
            "obtlibrocircunstanciado",
            "fecha_inicio", fechaInicio,
            "fecha_fin", fechaFin
        ];
        if (estado) matriz.push("estado", estado);

        const respuesta = callAjax(matriz, state.apiURL);
        _cargarResumen(fechaInicio, fechaFin, estado);
        tabla.clear();

        if (respuesta?.status == "200" && respuesta.detalle) {
            const filas = respuesta.detalle.map((registro) => {
                let btnAcciones = `
                    <a class="btn btn-outline-secondary btn-xs mb-1" href="legalizacion-update-${registro.id}">
                        VER
                    </a>`;

                if (registro.Estado === "AT" && registro.prorroga_activa != 1) {
                    btnAcciones += `
                    <button class="btn btn-outline-warning btn-xs" onclick="LibroCircunstanciadoModule.prorrogar(${registro.id}, '${registro.DUS || "Desconocido"}')">
                        PRORROGAR
                    </button>`;
                }

                return [
                    registro.id,
                    registro.NombreCliente || "-",
                    registro.CodDespachador || "-",
                    registro.NumeroAceptacion || "-",
                    registro.DUS || "-",
                    _getEstadoBadge(registro.Estado), // Nueva columna Estado DUS
                    registro.Referencia || "-",
                    registro.CodTipoOperacion || "-",
                    _formatearFecha(registro.FechaZarpe),
                    _formatearFecha(registro.FechaAceptacion),
                    _formatearFecha(registro.FechaLegalizacion),
                    (() => {
                        if (registro.Estado === "ANULADO") {
                            return `<span style='display:none'>999</span>` + _getEstadoBadge("ANULADO");
                        }
                        if (!registro.FechaAceptacion || registro.FechaAceptacion === "" || registro.Estado === "DISPONIBLE") {
                            return `<span style='display:none'>999</span>` + _getEstadoBadge("DISPONIBLE");
                        }
                        if (registro.Estado === "LEG" || registro.FechaLegalizacion) {
                            return `<span style='display:none'>999</span>` + _getEstadoBadge("LEG");
                        }
                        const dias = parseInt(registro.DiasPorVencer);
                        if (isNaN(dias)) return `<span style='display:none'>999</span>` + _getEstadoBadge("AT"); 
                        
                        const textSuffix = registro.prorroga_activa == 1 ? " (PRORROGADA)" : "";
                        
                        if (dias <= 0) {
                             return `<span style='display:none'>999</span><span class='badge bg-danger'>VENCIDO (${Math.abs(dias)}d)${textSuffix}</span>`;
                        }
                        const colorClass = dias <= 5 ? "bg-danger" : (dias <= 10 ? "bg-warning text-dark" : "bg-success");
                        const sortValue = String(dias).padStart(3, '0');
                        return `<span style='display:none'>${sortValue}</span><span class='badge ${colorClass} text-white'>Quedan ${dias} días${textSuffix}</span>`;
                    })(),
                    btnAcciones
                ];
            });

            tabla.rows.add(filas).draw(false);
            tabla.order([8, 'asc']).draw();

            // Lógica de Alerta SweetAlert y Email Automático (Aviso 10)
            let countPendientes = 0;
            let listHtml = "";

            respuesta.detalle.forEach((registro) => {
                if (registro.Estado === "AT") {
                    const dias = parseInt(registro.DiasPorVencer);
                    if (!isNaN(dias) && dias <= 10) {
                        countPendientes++;
                        let text = "";
                        if (dias < 0) {
                            text = `<span class="badge bg-danger">Vencido hace ${Math.abs(dias)}d</span>`;
                        } else if (dias === 0) {
                            text = `<span class="badge bg-danger">Vence hoy</span>`;
                        } else {
                            const badgeColor = dias <= 5 ? 'bg-danger' : 'bg-warning text-dark';
                            text = `<span class="badge ${badgeColor}">Vence en ${dias}d</span>`;
                        }
                        
                        listHtml += `
                        <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom text-dark" style="font-size: 13px;">
                            <div>
                                <strong>DUS:</strong> ${registro.DUS || 'Sin Número'}<br>
                                <small class="text-muted">Cliente: ${registro.NombreCliente || 'S/I'}</small>
                            </div>
                            <div class="text-end">
                                ${text}<br>
                                <a href="legalizacion-update-${registro.id}" class="btn btn-xs btn-primary mt-1 text-white py-0 px-2" style="font-size: 11px;">VER DUS</a>
                            </div>
                        </div>`;
                    }
                }
            });

            state.countPendientes = countPendientes;
            state.listHtml = listHtml;

            if (countPendientes > 0) {
                $("#btnAlertasPendientes").removeClass("d-none");
                $("#btnReenvioEmail").removeClass("d-none");

                const token = localStorage.getItem("token");
                const userHash = token ? btoa(token).substring(0, 15) : "global";
                const storageKey = `aviso10_alerta_fecha_${userHash}`;
                const hoyStr = _getFechaActual();

                if (localStorage.getItem(storageKey) !== hoyStr) {
                    localStorage.setItem(storageKey, hoyStr);
                    _mostrarSweetAlert();
                }
            } else {
                $("#btnAlertasPendientes").addClass("d-none");
                $("#btnReenvioEmail").addClass("d-none");
            }
        } else {
            console.error("Error al cargar datos:", respuesta);
        }
        feather.replace();
    };

    /**
     * Limpia los filtros y recarga la tabla.
     */
    const limpiarFiltros = () => {
        const hoy = new Date();
        const año = hoy.getFullYear();
        $("#fechaInicio").val(`${año}-01-01`);
        $("#fechaFin").val(_getFechaActual());
        $("#filtroEstado").val("");
        cargarLibro();
    };

    /**
     * Exporta los datos a PDF/Excel.
     */
    const exportar = () => {
        const { fechaInicio, fechaFin } = _establecerFechasPorDefecto();
        const matriz = ["exportarlibrocircunstanciado", "fecha_inicio", fechaInicio, "fecha_fin", fechaFin];

        const form = document.createElement("form");
        form.method = "POST";
        form.action = state.apiURL;
        form.target = "_blank";

        for (let i = 0; i < matriz.length; i += 2) {
            const input = document.createElement("input");
            input.type = "hidden";
            input.name = matriz[i];
            input.value = matriz[i + 1];
            form.appendChild(input);
        }

        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
    };

    /**
     * Activa la prórroga de un DUS llamando al backend
     */
    const prorrogar = (id, dusText = "el DUS") => {
        Swal.fire({
            title: '¿Confirmar Prórroga?',
            text: `Esta acción sumará 25 días adicionales al plazo de legalización para el DUS ${dusText}. ¿Deseas continuar?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, prorrogar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: state.apiURL,
                    type: "POST",
                    data: { prorrogar: true, id: id },
                    success: function (response) {
                        let res = typeof response === "string" ? JSON.parse(response) : response;
                        if (res.status == 200) {
                            Swal.fire('¡Prorrogado!', 'El plazo ha sido extendido correctamente.', 'success');
                            cargarLibro();
                        } else {
                            Swal.fire('Error', res.detalle || 'No se pudo procesar la solicitud.', 'error');
                        }
                    },
                    error: function () {
                        // Fallback por si la ruta no tiene el prefijo de API:
                        $.ajax({
                            url: "https://mihsystem.cl/api/v1/libro-circunstanciado/prorroga/" + id,
                            type: "POST",
                            headers: { "Authorization": "Bearer " + localStorage.getItem("token") },
                            success: function(resp2) {
                                let r2 = typeof resp2 === "string" ? JSON.parse(resp2) : resp2;
                                if(r2.status == 200){
                                    Swal.fire('¡Prorrogado!', 'El plazo ha sido extendido correctamente.', 'success');
                                    cargarLibro();
                                }else{
                                    Swal.fire('Error', r2.detalle || 'Hubo un error al procesar.', 'error');
                                }
                            }
                        });
                    }
                });
            }
        });
    };

    /**
     * Inicializa los escuchadores de eventos.
     */
    const initListeners = () => {
        $("#fechaInicio, #fechaFin, #filtroEstado").off("change").on("change", () => {
            cargarLibro();
        });
    };

    // ==========================================
    // API PÚBLICA
    // ==========================================

    return {
        init: () => {
            initListeners();
            cargarLibro();
        },
        cargarLibro,
        limpiarFiltros,
        exportar,
        prorrogar,
        filtrarPorEstado: (estado) => {
            $("#filtroEstado").val(estado);
            cargarLibro();
        },
        mostrarAlertasManualmente: () => {
            if (state.countPendientes > 0) {
                _mostrarSweetAlert();
            } else {
                Swal.fire({
                    title: 'Sin Pendientes',
                    text: 'No existen DUS con plazo de legalización vencido o por vencer en los próximos 10 días.',
                    icon: 'success',
                    confirmButtonText: 'Genial',
                    customClass: {
                        confirmButton: 'btn btn-success'
                    }
                });
            }
        },
        reenviarEmailManualmente: () => {
            Swal.fire({
                title: '¿Re-enviar Email?',
                text: 'Esta acción enviará la notificación de legalizaciones pendientes (Aviso 10) a los administradores configurados inmediatamente, ignorando el límite diario. ¿Deseas continuar?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, enviar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Enviando...',
                        text: 'Por favor espera un momento.',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    $.ajax({
                        url: "app/ajax/avisos.ajax.php",
                        type: "POST",
                        data: { enviarAviso: true, aviso: "10", manifiesto: "", force_send: true },
                        success: function (response) {
                            Swal.close();
                            if (response.trim() === "SI" || response.trim() === "ok" || response.trim().indexOf("SI") !== -1) {
                                Swal.fire('¡Enviado!', 'El correo de alerta ha sido enviado exitosamente.', 'success');
                            } else {
                                Swal.fire('Información', response || 'El proceso se completó.', 'info');
                            }
                        },
                        error: function () {
                            Swal.fire('Error', 'Hubo un error al intentar enviar el correo.', 'error');
                        }
                    });
                }
            });
        }
    };

})();

// ==========================================
// INICIALIZACIÓN GLOBAL
// ==========================================

$(document).ready(() => {
    LibroCircunstanciadoModule.init();
});

// Compatibilidad con llamadas legacy
window.cargarLibroCircunstanciado = LibroCircunstanciadoModule.cargarLibro;
window.filtrarLibroCircunstanciado = LibroCircunstanciadoModule.cargarLibro;
window.limpiarFiltros = LibroCircunstanciadoModule.limpiarFiltros;
window.exportarLibroCircunstanciado = LibroCircunstanciadoModule.exportar;
Object.keys(LibroCircunstanciadoModule).forEach(method => {
    window[method] = LibroCircunstanciadoModule[method];
});
