/**
 * =========================================================
 * ARCHIVO JS: IMPORTACIONES
 * =========================================================
 */

/*=============================================
CARGAR PROFORMAS DISPONIBLES EN SELECT
=============================================*/
function cargarProformasDisponibles() {
    $.ajax({
        url: "app/ajax/proformas.ajax.php",
        method: "POST",
        data: { obtProformasDisponibles: true },
        dataType: "json",
        success: function (respuesta) {
            let select = $("#impoProforma");
            select.empty();
            select.append('<option value="">Seleccione Proforma Aceptada...</option>');

            if (respuesta.status === 200 && respuesta.detalle.length > 0) {
                respuesta.detalle.forEach(function (item) {
                    select.append(`<option value="${item.id}" data-cliente="${item.cliente_id}" data-moneda="${item.moneda_id}" data-valor="${item.valor_total}" data-consignante="${item.consignante}">${item.codigo} - ${item.cliente}</option>`);
                });

                // Lógica para auto-seleccionar si venimos desde Proformas Update
                let preId = $("#idProformaPre").val();
                if (preId) {
                    select.val(preId).trigger("change");
                    cargarDatosDeProforma(preId);
                }
            } else {
                select.append('<option value="" disabled>No hay proformas disponibles</option>');
            }
        }
    });
}

/*=============================================
CARGAR DATOS AL SELECCIONAR PROFORMA
=============================================*/
function cargarDatosDeProforma(proformaId) {
    if (!proformaId) {
        $("#impoRut").val("").trigger("change");
        $("#impoValorTotal").val("");
        return;
    }

    let selectedOption = $("#impoProforma option:selected");
    let clienteId = selectedOption.data("cliente");
    let monedaId = selectedOption.data("moneda");
    let valorTotal = selectedOption.data("valor");
    let consignante = selectedOption.data("consignante");

    $("#impoRut").val(clienteId).trigger("change");
    $("#impoMoneda").val(monedaId).trigger("change");
    $("#impoValorTotal").val(valorTotal);
    $("#impoConsignante").val(consignante).prop("readonly", true);
}

function cargaImportaciones() {
    $.ajax({
        url: "app/ajax/importacion.ajax.php",
        method: "POST",
        data: { obtImportaciones: "ok" },
        dataType: "json",
        success: function (respuesta) {
            let datos = [];

            if (respuesta.status === 200 && respuesta.detalle) {
                respuesta.detalle.forEach(function (item) {
                    let badgePago = 'bg-secondary';
                    if (item.estado_pago === 'Pagado') badgePago = 'bg-success';
                    else if (item.estado_pago === 'Pendiente') badgePago = 'bg-warning text-dark';

                    let badgeOperativo = 'bg-primary';
                    if (item.estado_operativo === 'Completado') badgeOperativo = 'bg-success';
                    else if (item.estado_operativo === 'Cancelado') badgeOperativo = 'bg-danger';

                    datos.push([
                        `<span>${item.codigo_formateado || item.codigo_expediente}</span>`,
                        item.importador ? item.importador : item.rut_importador,
                        item.eta_fecha,
                        `S${item.semana_planificacion}`,
                        `<span class="badge ${badgeOperativo}">${item.estado_operativo}</span>`,
                        item.numero_documento_transporte || '-',
                        item.numero_di || '-',
                        `<span class="badge ${badgePago}">${item.estado_pago || '-'}</span>`,
                        `<button class="btn btn-outline-secondary btn-xs me-2" onclick="verImportacion(${item.id})" data-bs-toggle="tooltip" title="Ver Detalle">VER</button>` +
                        `<button class="btn btn-outline-primary btn-xs me-2" onclick="editarImportacion(${item.id})" data-bs-toggle="tooltip" title="Editar">EDITAR</button>`
                    ]);
                });
            } else if (respuesta.status !== 404) {
                console.error("Error al cargar importaciones:", respuesta);
            }

            let tabla = initDataTable("#tablaImportaciones");
            tabla.clear();
            tabla.rows.add(datos).draw();

            feather.replace();
        },
        error: function (error) {
            console.error("Fallo la petición AJAX", error);
            let tabla = initDataTable("#tablaImportaciones");
            tabla.clear().draw();
        }
    });
}

function verImportacion(id) {
    window.location.href = "importacion-read-" + id;
}

function editarImportacion(id) {
    window.location.href = "importacion-update-" + id;
}

function cargarDatosImportacion(id, isReadonly = false) {
    $.ajax({
        url: "app/ajax/importacion.ajax.php",
        method: "POST",
        data: { mostrarImportacion: id },
        dataType: "json",
        success: function (respuesta) {
            if (respuesta.status === 200 && respuesta.detalle) {
                let data = respuesta.detalle;

                // Cabecera
                $("#impoRut").val(data.rut_importador).trigger('change');
                $("#impoEta").val(data.eta_fecha);
                $("#impoSemana").val(data.semana_planificacion);
                $("#impoProforma").val(data.proforma_id);
                $("#impoTemaRegulatorio").val(data.tema_regulatorio_id).trigger('change');

                // Aduana
                $("#impoDI").val(data.numero_di);
                $("#impoAgenteAduana").val(data.agente_aduana_id).trigger('change');
                $("#impoFechaDin").val(data.fecha_aceptacion_din);

                // Comercial
                $("#impoInvoice").val(data.numero_invoice);
                $("#impoValorFob").val(data.valor_fob);
                $("#impoValorTotal").val(data.valor_total);
                $("#impoMoneda").val(data.moneda_id).trigger('change');
                $("#impoConsignante").val(data.consignante);
                $("#impoIntercom").val(data.intercom_id).trigger('change');

                // Logistica
                $("#impoTipoDoc").val(data.tipo_documento_transporte).trigger('change');
                $("#impoNumDocTrans").val(data.numero_documento_transporte);
                $("#impoNave").val(data.nave_id);
                $("#impoTipoCarga").val(data.tipo_carga_id).trigger('change');

                // Financiero
                $("#impoValorCif").val(data.valor_cif);
                $("#impoTribIva").val(data.tributos_iva);
                $("#impoTribDerechos").val(data.tributos_derechos);
                $("#impoEstadoPago").val(data.estado_pago).trigger('change');
                $("#impoFechaPago").val(data.fecha_pago);

                // Regulatorio (CDA múltiple)
                let tbodyCdas = document.getElementById("tbodyCdas");
                if (tbodyCdas) {
                    tbodyCdas.innerHTML = "";
                    if (data.cdas && data.cdas.length > 0) {
                        data.cdas.forEach(cda => {
                            agregarCdaRow(cda, isReadonly);
                        });
                    }
                }

                // Seguro
                if ($("#impoTienePoliza").length > 0) {
                    $("#impoTienePoliza").val(data.tiene_poliza !== undefined && data.tiene_poliza !== null ? data.tiene_poliza : 1);
                    $("#impoValorPoliza").val(data.tiene_poliza == 1 ? data.valor_poliza : "");
                    if (data.tiene_poliza == 0 && data.valor_poliza) {
                        $("#impoPorcentajeTeorico").val(data.valor_poliza);
                    }
                    togglePolizaInput();
                }
                $("#impoNumPoliza").val(data.numero_poliza);
                $("#impoDetallePoliza").val(data.detalle_poliza);

                cargaProvisionFondos();
            } else {
                Swal.fire("Error", "No se pudo cargar el expediente", "error");
            }
        },
        error: function (error) {
            console.error(error);
        }
    });
}

function actualizarImportacion() {
    let btnGuardar = $("#btnGuardar");
    btnGuardar.prop("disabled", true).html('<i class="fas fa-spinner fa-spin"></i> Actualizando...');

    // Captura de datos
    let payload = {
        actualizarImportacion: "ok",
        id: $("#impoId").val(),
        // Cabecera
        rut_importador: $("#impoRut").val(),
        eta_fecha: $("#impoEta").val(),
        semana_planificacion: $("#impoSemana").val(),
        proforma_id: $("#impoProforma").val(),
        tema_regulatorio_id: $("#impoTemaRegulatorio").val(),

        // Aduana
        numero_di: $("#impoDI").val(),
        agente_aduana_id: $("#impoAgenteAduana").val(),
        fecha_aceptacion_din: $("#impoFechaDin").val(),

        // Comercial
        numero_invoice: $("#impoInvoice").val(),
        valor_fob: $("#impoValorFob").val(),
        valor_total: $("#impoValorTotal").val(),
        moneda_id: $("#impoMoneda").val(),
        consignante: $("#impoConsignante").val(),
        intercom_id: $("#impoIntercom").val(),

        // Logistica
        tipo_documento_transporte: $("#impoTipoDoc").val(),
        numero_documento_transporte: $("#impoNumDocTrans").val(),
        nave_id: $("#impoNave").val(),
        tipo_carga_id: $("#impoTipoCarga").val(),

        // Financiero
        valor_cif: $("#impoValorCif").val(),
        tributos_iva: $("#impoTribIva").val(),
        tributos_derechos: $("#impoTribDerechos").val(),
        estado_pago: $("#impoEstadoPago").val(),
        fecha_pago: $("#impoFechaPago").val(),

        // Regulatorio
        cdas: typeof getCdasFromTable === "function" ? getCdasFromTable() : "[]",

        // Seguro
        tiene_poliza: $("#impoTienePoliza").val() || 1,
        valor_poliza: $("#impoTienePoliza").val() == "1" ? $("#impoValorPoliza").val() : $("#impoPorcentajeTeorico").val(),
        numero_poliza: $("#impoNumPoliza").val(),
        detalle_poliza: $("#impoDetallePoliza").val()
    };

    $.ajax({
        url: "app/ajax/importacion.ajax.php",
        method: "POST",
        data: payload,
        dataType: "json",
        success: function (respuesta) {
            btnGuardar.prop("disabled", false).html('<i data-feather="save" class="me-1"></i> Guardar Cambios');
            feather.replace();

            if (respuesta.status === 200) {
                Swal.fire({
                    icon: 'success',
                    title: '¡Expediente Actualizado!',
                    text: 'Los cambios han sido guardados',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.href = "importacion";
                });
            } else {
                Swal.fire("Error", respuesta.detalle, "error");
            }
        },
        error: function (error) {
            btnGuardar.prop("disabled", false).html('<i data-feather="save" class="me-1"></i> Guardar Cambios');
            feather.replace();
            console.error(error);
            Swal.fire("Error", "Ha ocurrido un error en la comunicación con el servidor", "error");
        }
    });
}

function guardarImportacion() {
    let btnGuardar = $("#btnGuardar");
    btnGuardar.prop("disabled", true).html('<i class="fas fa-spinner fa-spin"></i> Guardando...');

    // Captura de datos
    let payload = {
        nuevaImportacion: "ok",
        // Cabecera
        rut_importador: $("#impoRut").val(),
        eta_fecha: $("#impoEta").val(),
        semana_planificacion: $("#impoSemana").val(),
        proforma_id: $("#impoProforma").val(),
        tema_regulatorio_id: $("#impoTemaRegulatorio").val(),
        estado_operativo: "En tránsito",

        // Aduana
        numero_di: $("#impoDI").val(),
        agente_aduana_id: $("#impoAgenteAduana").val(),
        fecha_aceptacion_din: $("#impoFechaDin").val(),

        // Comercial
        numero_invoice: $("#impoInvoice").val(),
        valor_fob: $("#impoValorFob").val(),
        valor_total: $("#impoValorTotal").val(),
        moneda_id: $("#impoMoneda").val(),
        consignante: $("#impoConsignante").val(),
        intercom_id: $("#impoIntercom").val(),

        // Logistica
        tipo_documento_transporte: $("#impoTipoDoc").val(),
        numero_documento_transporte: $("#impoNumDocTrans").val(),
        nave_id: $("#impoNave").val(),
        tipo_carga_id: $("#impoTipoCarga").val(),

        // Regulatorio
        cdas: typeof getCdasFromTable === "function" ? getCdasFromTable() : "[]",

        // Seguro
        tiene_poliza: $("#impoTienePoliza").val() || 1,
        valor_poliza: $("#impoTienePoliza").val() == "1" ? $("#impoValorPoliza").val() : $("#impoPorcentajeTeorico").val(),
        numero_poliza: $("#impoNumPoliza").val(),
        detalle_poliza: $("#impoDetallePoliza").val()
    };

    $.ajax({
        url: "app/ajax/importacion.ajax.php",
        method: "POST",
        data: payload,
        dataType: "json",
        success: function (respuesta) {
            btnGuardar.prop("disabled", false).html('<i data-feather="save" class="me-1"></i> Guardar Expediente');
            feather.replace();

            if (respuesta.status === 200) {
                Swal.fire({
                    icon: 'success',
                    title: '¡Expediente Creado!',
                    text: 'Se ha generado correctamente de forma atómica.',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.href = "importacion";
                });
            } else {
                Swal.fire('Error', 'No se pudo guardar: ' + respuesta.detalle, 'error');
            }
        },
        error: function (error) {
            btnGuardar.prop("disabled", false).html('<i data-feather="save" class="me-1"></i> Guardar Expediente');
            feather.replace();
            Swal.fire('Error', 'Fallo de conexión', 'error');
            console.error(error);
        }
    });
}

/**
 * Función para gestionar la navegación entre diferentes paneles en la interfaz.
 *
 * @param {string|null} opc - El número del panel para mostrar como un string.
 */
function toggleNavPanelImportacion(opc) {
    // Los ID de los elementos que representan los paneles.
    // HOLA
    var navs = [
        "#nav1",
        "#nav2",
        "#nav3",
        "#nav4",
        "#nav5",
        "#nav6"
    ];

    // Los ID de los elementos que representan los enlaces de navegación.
    var ps = [
        "#p1",
        "#p2",
        "#p3",
        "#p4",
        "#p5",
        "#p6"
    ];

    // Obtén la opción seleccionada desde el almacenamiento local (si existe).
    var storedOpc = localStorage.getItem("selectedOpc");

    // Si no se pasa una opción o no existe ninguna en localStorage, usa "1" por defecto.
    opc = opc || storedOpc || "1";

    // Si opc no es un valor numérico válido o está fuera de los límites, se asigna "1" por defecto.
    if (isNaN(opc) || parseInt(opc) < 1 || parseInt(opc) > navs.length) { opc = "1"; }

    // Itera sobre todos los paneles y enlaces de navegación.
    for (var i = 0; i < navs.length; i++) {
        // Si la opción seleccionada corresponde a este índice, muestra el panel y marca el enlace como activo.
        if ((i + 1).toString() === opc) {
            $(navs[i]).show();
            $(ps[i]).addClass("active");
        } else {
            // Si la opción seleccionada no corresponde a este índice, oculta el panel y marca el enlace como inactivo.
            $(navs[i]).hide();
            $(ps[i]).removeClass("active");
        }
    }

    // Guarda la opción seleccionada en el almacenamiento local para mantener la selección entre recargas de página.
    localStorage.setItem("selectedOpc", opc);
}

// Llama a la función al cargar la página con la opción almacenada o por defecto.
document.addEventListener('DOMContentLoaded', function () {
    toggleNavPanelImportacion(null);

    // Cargar proformas si estamos en la vista de creación
    if (document.getElementById("impoProforma")) {
        cargarProformasDisponibles();
    }
});
/**
 * importacion_pagos.js
 * Maneja la lógica de la pestaña "Solicitudes de Pago" dentro del expediente de Importación.
 */

document.addEventListener("DOMContentLoaded", function () {
    // Escuchar cuando el usuario hace click en la Pestaña 6 (Pagos) para cargar la tabla
    let tabPagos = document.getElementById("p6");
    if (tabPagos) {
        tabPagos.addEventListener("click", function () {
            cargarTablaPagosImpo();
                        if (typeof cargaProvisionFondos === "function") {
                            cargaProvisionFondos();
                        }
        });
    }

    // Si la página se carga y la pestaña activa (recordada en localStorage) es la de Pagos, cargar tabla automáticamente
    var storedOpc = localStorage.getItem("selectedOpc");
    if (storedOpc === "6") {
        cargarTablaPagosImpo();
                        if (typeof cargaProvisionFondos === "function") {
                            cargaProvisionFondos();
                        }
    }

    // Cargar opciones de Servicios al abrir el modal (si no están cargados)
    let selectServicio = document.getElementById("pagoImpoServicio");
    if (selectServicio && selectServicio.options.length <= 1) {
        let opciones = callAjaxSelect("obtserviciosselect", "app/ajax/solicitudesdepago.ajax.php");
        if (opciones) {
            selectServicio.innerHTML = '<option value="">Seleccione Servicio</option>' + opciones;
        }
    }

    let selectTipoServicio = document.getElementById("pagoImpoTiposervicio");
    if (selectTipoServicio && selectTipoServicio.options.length <= 1) {
        let opcionesTipo = callAjaxSelect("obttiposerviciosselect", "app/ajax/solicitudesdepago.ajax.php");
        if (opcionesTipo) {
            selectTipoServicio.innerHTML = opcionesTipo; // Legacy API devuelve <option value="0">Seleccione</option>
        }
    }

    // Inicializar el formulario de nueva solicitud
    let formNuevaSolicitud = document.getElementById("formNuevaSolicitudPagoImpo");
    if (formNuevaSolicitud) {
        formNuevaSolicitud.addEventListener("submit", function (e) {
            e.preventDefault();
            guardarSolicitudPagoImpo();
        });
    }



    // Escuchar el cambio de proveedor para traer sus bancos
    let selectProveedor = document.getElementById("pagoImpoProveedor");
    if (selectProveedor) {
        selectProveedor.addEventListener("change", function () {
            let proveedorId = this.value;
            resetBancos();
            if (proveedorId) {
                cargarBancosProveedor(proveedorId);
            }
        });
    }

    // Escuchar cambio de banco para traer tipos de cuenta
    let selectBanco = document.getElementById("pagoImpoBanco");
    if (selectBanco) {
        selectBanco.addEventListener("change", function () {
            let bancoId = this.value;
            let proveedorId = document.getElementById("pagoImpoProveedor").value;
            resetTiposCuenta();
            if (bancoId && proveedorId) {
                cargarTiposCuenta(proveedorId, bancoId);
            }
        });
    }

    // Escuchar cambio de tipo de cuenta para traer la cuenta
    let selectTipoCuenta = document.getElementById("pagoImpoTipoCuenta");
    if (selectTipoCuenta) {
        selectTipoCuenta.addEventListener("change", function () {
            let tipoCuentaId = this.value;
            let bancoId = document.getElementById("pagoImpoBanco").value;
            let proveedorId = document.getElementById("pagoImpoProveedor").value;
            resetCuentas();
            if (tipoCuentaId && bancoId && proveedorId) {
                cargarCuentas(proveedorId, bancoId, tipoCuentaId);
            }
        });
    }
});

function cargarTablaPagosImpo() {
    let impoId = document.getElementById("impoId") ? document.getElementById("impoId").value : 0;
    if (impoId == 0) return;

    let $tabla = $("#tablaPagosImpo");
    if ($.fn.DataTable.isDataTable("#tablaPagosImpo")) {
        $tabla.DataTable().destroy();
    }

    let tbody = document.querySelector("#tablaPagosImpo tbody");
    tbody.innerHTML = "<tr><td colspan='8' class='text-center'>Cargando pagos...</td></tr>";

    let payload = new FormData();
    payload.append("getExpedientePagos", "ok");
    payload.append("impoId", impoId);

    fetch("app/ajax/imposolicitudpago.ajax.php", {
        method: "POST",
        body: payload
    })
        .then(response => response.json())
        .then(data => {
            if (data.status === 200) {
                let dataRows = [];
                
                if (data.detalle.length > 0) {
                    data.detalle.forEach(item => {
                        let badgeEstado = '<span class="badge bg-secondary">Borrador</span>';
                        if (item.estado == 2) badgeEstado = '<span class="badge bg-warning">Pendiente</span>';
                        if (item.estado == 3) badgeEstado = '<span class="badge bg-danger">Anulado</span>';
                        if (item.estado == 4) badgeEstado = '<span class="badge bg-success">Pagado</span>';

                        let acciones = `
                            ${item.estado == 1 ? `<button class="btn btn-sm btn-primary py-0 px-1 me-1" onclick="enviarAvisoPagoImpo(${item.id}, false)" title="Enviar Correo"><i data-feather="mail" style="width: 14px; height: 14px;"></i></button>` : ''}
                            ${item.estado == 1 && window.USER_ROLE == "1" ? `<button class="btn btn-sm btn-dark py-0 px-1 me-1" onclick="enviarAvisoPagoImpo(${item.id}, true)" title="Test Email"><i data-feather="terminal" style="width: 14px; height: 14px;"></i></button>` : ''}
                            ${(item.estado == 1 || item.estado == 2) ? `<button class="btn btn-sm btn-success py-0 px-1 me-1" onclick="cambiarEstadoPagoImpo(${item.id}, 4)" title="Marcar Pagado"><i data-feather="check-circle" style="width: 14px; height: 14px;"></i></button>` : ''}
                            ${(item.estado == 1 || item.estado == 2) ? `<button class="btn btn-sm btn-danger py-0 px-1" onclick="anularPagoImpo(${item.id})" title="Anular"><i data-feather="x-circle" style="width: 14px; height: 14px;"></i></button>` : ''}
                        `;

                        dataRows.push([
                            item.id_formateado,
                            item.nombre_proveedor || 'N/A',
                            item.nombre_servicio || 'N/A',
                            Number(item.monto).toLocaleString('es-CL'),
                            item.nombre_moneda || '',
                            badgeEstado,
                            item.fecha_creacion ? item.fecha_creacion.substring(0, 10) : '',
                            acciones
                        ]);
                    });
                }

                // Inicializar DataTable utilizando initTableHTML
                initTableHTML("#tablaPagosImpo", [], dataRows);
                feather.replace();
            } else {
                let errMsg = typeof data.detalle === "string" ? data.detalle : JSON.stringify(data.detalle);
                tbody.innerHTML = `<tr><td colspan='8' class='text-center text-danger'>Error cargando pagos: ${errMsg}</td></tr>`;
            }
        })
        .catch(error => {
            console.error("Error:", error);
            tbody.innerHTML = "<tr><td colspan='8' class='text-center text-danger'>Error de conexión.</td></tr>";
        });
}

function guardarSolicitudPagoImpo() {
    let impoId = document.getElementById("impoId").value;
    let proveedorId = document.getElementById("pagoImpoProveedor").value;
    let bancoId = document.getElementById("pagoImpoBanco").value;
    let tipocuentaId = document.getElementById("pagoImpoTipoCuenta").value;
    let cuentaId = document.getElementById("pagoImpoCuenta").value;
    let servicioId = document.getElementById("pagoImpoServicio").value;
    let tipoServicioId = document.getElementById("pagoImpoTiposervicio").value;
    let cantidad = document.getElementById("pagoImpoCantidad").value;
    let monedaId = 40; // Solicitud de pago SIEMPRE es en Peso Chileno (ID 40)
    let monto = document.getElementById("pagoImpoMonto").value;
    let obs = document.getElementById("pagoImpoObservaciones").value;

    let form = new FormData();
    form.append("createPago", "ok");
    form.append("impo_expediente_id", impoId);
    form.append("proveedor_id", proveedorId);
    form.append("banco_id", bancoId);
    form.append("tipocuenta_id", tipocuentaId);
    form.append("cuenta_id", cuentaId);
    form.append("servicio_id", servicioId);
    form.append("tipo_servicio_id", tipoServicioId);
    form.append("cantidad", cantidad);
    form.append("moneda_id", monedaId);
    form.append("monto", monto);
    form.append("observaciones", obs);

    form.append("createPago", "ok");

    let btn = document.getElementById("btnGuardarPagoImpo");
    let originalText = btn.innerHTML;
    btn.innerHTML = "Guardando...";
    btn.disabled = true;

    fetch("app/ajax/imposolicitudpago.ajax.php", {
        method: "POST",
        body: form
    })
        .then(response => response.json())
        .then(data => {
            btn.innerHTML = originalText;
            btn.disabled = false;
            if (data.status === 200) {
                Swal.fire("Pago guardado", "La solicitud fue creada en estado Borrador. Puedes enviarla manualmente.", "success");
                // Cerrar modal
                let modalEl = document.getElementById("modalNuevaSolicitudPago");
                let modalInstance = bootstrap.Modal.getInstance(modalEl);
                if (modalInstance) modalInstance.hide();

                // Limpiar form
                document.getElementById("formNuevaSolicitudPagoImpo").reset();

                // Recargar tablas
                cargarTablaPagosImpo();
                        if (typeof cargaProvisionFondos === "function") {
                            cargaProvisionFondos();
                        }
                if (typeof cargaProvisionFondos === "function") {
                    cargaProvisionFondos();
                }
            } else {
                let errorMsg = data.detalle ? data.detalle : JSON.stringify(data);
                Swal.fire("Error", "No se pudo crear la solicitud. " + errorMsg, "error");
            }
        })
        .catch(error => {
            btn.innerHTML = originalText;
            btn.disabled = false;
            console.error("Error:", error);
            Swal.fire("Error", "Fallo de conexión", "error");
        });
}

function cambiarEstadoPagoImpo(id, estado) {
    let swalConfig = {
        title: '¿Confirmar Pago?',
        text: "La solicitud pasará a estado Pagado y se enviará un correo de notificación.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#198754',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, confirmar'
    };

    if (estado == 4) {
        swalConfig.text = "";
        swalConfig.html = `
            <p>La solicitud pasará a estado <b>Pagado</b> y se notificará por correo.</p>
            <p class="text-start text-muted mb-1"><small>Adjunta uno o más documentos (Comprobante, Factura, etc). Mínimo 1 archivo PDF requerido.</small></p>
            <input type="file" id="docsPagoImpo" class="form-control" multiple accept=".pdf" />
        `;
        swalConfig.preConfirm = () => {
            const fileInput = document.getElementById('docsPagoImpo');
            if (fileInput.files.length === 0) {
                Swal.showValidationMessage('Debe adjuntar al menos un documento PDF');
                return false;
            }
            return fileInput.files;
        };
    }

    Swal.fire(swalConfig).then((result) => {
        if (result.isConfirmed) {
            let form = new FormData();
            form.append("cambiarEstado", "ok");
            form.append("id", id);
            form.append("estado", estado);

            if (estado == 4 && result.value) {
                let files = result.value;
                for (let i = 0; i < files.length; i++) {
                    form.append("documento_" + i, files[i]);
                }
            }

            fetch("app/ajax/imposolicitudpago.ajax.php", {
                method: "POST",
                body: form
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status == 200) {
                        cargarTablaPagosImpo();
                        if (typeof cargaProvisionFondos === "function") {
                            cargaProvisionFondos();
                        }
                        Swal.fire('¡Pagado!', 'Se ha actualizado el estado y notificado por correo.', 'success');
                    } else {
                        Swal.fire('Error', 'No se pudo actualizar', 'error');
                    }
                });
        }
    });
}

function anularPagoImpo(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "Se anulará esta solicitud de pago y se enviará un correo de anulación",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, anular',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            let form = new FormData();
            form.append("deletePago", "ok");
            form.append("deleteId", id);

            fetch("app/ajax/imposolicitudpago.ajax.php", {
                method: "POST",
                body: form
            })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 200) {
                        Swal.fire("Anulado", "La solicitud ha sido anulada exitosamente", "success");
                        cargarTablaPagosImpo();
                        if (typeof cargaProvisionFondos === "function") {
                            cargaProvisionFondos();
                        }
                    } else {
                        Swal.fire("Error", "No se pudo anular", "error");
                    }
                });
        }
    });
}

function enviarAvisoPagoImpo(id, isTest) {
    let avisoOp = isTest ? "9_test" : "9";
    let estadoActual = 1; // De Borrador
    let nextEstado = isTest ? 1 : 2; // Si no es test, pasa a 2 (Pendiente)

    let txt = isTest ? "Se enviará un correo de prueba (Test) a ti mismo." : "Se notificará al proveedor y pasará a Pendiente.";

    Swal.fire({
        title: isTest ? '¿Enviar Test?' : '¿Enviar Correo Oficial?',
        text: txt,
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'Sí, enviar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            let form = new FormData();
            form.append("avisoSolicitudes", "ok");
            form.append("indice", id);
            form.append("aviso", avisoOp);
            form.append("estado", nextEstado);

            fetch("app/ajax/imposolicitudpago.ajax.php", {
                method: "POST",
                body: form
            })
                .then(res => res.text())
                .then(data => {
                    let respuestaTrim = data.trim();
                    if (respuestaTrim === "SI" || respuestaTrim === '"SI"' || respuestaTrim.includes("SI")) {
                        Swal.fire("Enviado", isTest ? "[TEST] Correo de prueba enviado." : "Correo enviado correctamente.", "success");
                        if (!isTest) {
                            cambiarEstadoPagoImpoSilencioso(id, 2);
                        }
                    } else {
                        Swal.fire("Atención", "Error al enviar: " + data, "warning");
                    }
                })
                .catch(error => {
                    console.error(error);
                    Swal.fire("Error", "Falló la comunicación con el servidor.", "error");
                });
        }
    });
}

function cambiarEstadoPagoImpoSilencioso(id, estado) {
    let form = new FormData();
    form.append("cambiarEstado", "ok");
    form.append("id", id);
    form.append("estado", estado);

    fetch("app/ajax/imposolicitudpago.ajax.php", {
        method: "POST",
        body: form
    }).then(() => { cargarTablaPagosImpo();
                        if (typeof cargaProvisionFondos === "function") {
                            cargaProvisionFondos();
                        } });
}

/* =======================================
   Helpers AJAX para cascada Bancaria
   (Se reutilizan endpoints existentes del Controlador Solicitudesdepago)
   ======================================= */

function cargarBancosProveedor(proveedorId) {
    let payload = new FormData();
    payload.append("getBancos", "ok");
    payload.append("proveedorId", proveedorId);

    fetch("app/ajax/imposolicitudpago.ajax.php", {
        method: "POST",
        body: payload
    })
        .then(response => response.json())
        .then(data => {
            let select = document.getElementById("pagoImpoBanco");
            select.innerHTML = '<option value="">Seleccione Banco</option>';
            if (data.status === 200 && data.detalle) {
                data.detalle.forEach(item => {
                    select.innerHTML += `<option value="${item.id}">${item.nombrebanco}</option>`;
                });
                select.disabled = false;

                if (data.detalle.length === 1) {
                    select.value = data.detalle[0].id;
                    select.dispatchEvent(new Event("change"));
                }
            }
        });
}

function cargarTiposCuenta(proveedorId, bancoId) {
    let payload = new FormData();
    payload.append("getTiposCuenta", "ok");
    payload.append("proveedorId", proveedorId);
    payload.append("bancoId", bancoId);

    fetch("app/ajax/imposolicitudpago.ajax.php", {
        method: "POST",
        body: payload
    })
        .then(response => response.json())
        .then(data => {
            let select = document.getElementById("pagoImpoTipoCuenta");
            select.innerHTML = '<option value="">Seleccione Tipo</option>';
            if (data.status === 200 && data.detalle) {
                data.detalle.forEach(item => {
                    select.innerHTML += `<option value="${item.id}">${item.nombre}</option>`;
                });
                select.disabled = false;

                if (data.detalle.length === 1) {
                    select.value = data.detalle[0].id;
                    select.dispatchEvent(new Event("change"));
                }
            }
        });
}

function cargarCuentas(proveedorId, bancoId, tipoCuentaId) {
    let payload = new FormData();
    payload.append("getCuentas", "ok");
    payload.append("proveedorId", proveedorId);
    payload.append("bancoId", bancoId);
    payload.append("tipocuentaId", tipoCuentaId);

    fetch("app/ajax/imposolicitudpago.ajax.php", {
        method: "POST",
        body: payload
    })
        .then(response => response.json())
        .then(data => {
            let select = document.getElementById("pagoImpoCuenta");
            select.innerHTML = '<option value="">Seleccione Cuenta</option>';
            if (data.status === 200 && data.detalle) {
                data.detalle.forEach(item => {
                    select.innerHTML += `<option value="${item.id}">${item.numero}</option>`;
                });
                select.disabled = false;

                if (data.detalle.length === 1) {
                    select.value = data.detalle[0].id;
                    select.dispatchEvent(new Event("change"));
                }
            }
        });
}

function resetBancos() {
    let s = document.getElementById("pagoImpoBanco");
    s.innerHTML = '<option value="">Seleccione Banco</option>';
    s.disabled = true;
    resetTiposCuenta();
}
function resetTiposCuenta() {
    let s = document.getElementById("pagoImpoTipoCuenta");
    s.innerHTML = '<option value="">Seleccione Tipo</option>';
    s.disabled = true;
    resetCuentas();
}
function resetCuentas() {
    let s = document.getElementById("pagoImpoCuenta");
    s.innerHTML = '<option value="">Seleccione Cuenta</option>';
    s.disabled = true;
}

/* =======================================
   Helpers DOM: CDAs Dinámicos y Seguro
   ======================================= */

window.impoCdaIndex = window.impoCdaIndex || 0;

function agregarCdaRow(data = null, isReadonly = false) {
    window.impoCdaIndex++;

    let tipoVal = data ? data.tipo_cda : "Salud";
    let numVal = data ? data.numero_cda : "";
    let estVal = data ? data.estado_cda : "Pendiente";
    let obsVal = data ? data.observaciones : "";

    let readAttr = isReadonly ? "disabled" : "";
    let textReadAttr = isReadonly ? "readonly" : "";

    let btnEliminar = isReadonly
        ? ""
        : `<td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger" onclick="$('#filaCda_${window.impoCdaIndex}').remove()"><i data-feather="trash-2"></i></button></td>`;

    let selectTipo = `
        <select class="form-select form-select-sm select-tipo-cda" ${readAttr}>
            <option value="Salud" ${tipoVal === 'Salud' ? 'selected' : ''}>Salud</option>
            <option value="SAG" ${tipoVal === 'SAG' ? 'selected' : ''}>SAG</option>
            <option value="Sernapesca" ${tipoVal === 'Sernapesca' ? 'selected' : ''}>Sernapesca</option>
            <option value="Otros" ${tipoVal === 'Otros' ? 'selected' : ''}>Otros</option>
        </select>
    `;

    let selectEstado = `
        <select class="form-select form-select-sm select-estado-cda" ${readAttr}>
            <option value="Pendiente" ${estVal === 'Pendiente' ? 'selected' : ''}>Pendiente</option>
            <option value="Aprobado" ${estVal === 'Aprobado' ? 'selected' : ''}>Aprobado</option>
            <option value="Rechazado" ${estVal === 'Rechazado' ? 'selected' : ''}>Rechazado</option>
        </select>
    `;

    let row = `
        <tr id="filaCda_${window.impoCdaIndex}">
            <td>${selectTipo}</td>
            <td><input type="text" class="form-control form-control-sm input-numero-cda" value="${numVal}" ${textReadAttr}></td>
            <td>${selectEstado}</td>
            <td><input type="text" class="form-control form-control-sm input-obs-cda" value="${obsVal}" ${textReadAttr}></td>
            ${btnEliminar}
        </tr>
    `;

    $("#tablaCdas tbody").append(row);
    if (typeof feather !== 'undefined') feather.replace();
}

function getCdasFromTable() {
    let cdas = [];
    $("#tablaCdas tbody tr").each(function () {
        let tipo = $(this).find(".select-tipo-cda").val();
        let numero = $(this).find(".input-numero-cda").val();
        let estado = $(this).find(".select-estado-cda").val();
        let obs = $(this).find(".input-obs-cda").val();

        if (numero.trim() !== "") {
            cdas.push({
                tipo_cda: tipo,
                numero_cda: numero,
                estado_cda: estado,
                observaciones: obs
            });
        }
    });
    return JSON.stringify(cdas);
}

function togglePolizaInput() {
    let tiene = $("#impoTienePoliza").val();

    if (tiene == "1") {
        $("#bloqueValorPoliza").show();
        $("#bloquePorcentajeTeorico").hide();
        $("#impoValorPoliza").prop("readonly", false);
    } else {
        $("#bloqueValorPoliza").show();
        $("#bloquePorcentajeTeorico").show();
        $("#impoValorPoliza").prop("readonly", true);
        calcularSeguroTeorico();
    }
}

function calcularSeguroTeorico() {
    let tienePoliza = $("#impoTienePoliza").val();
    if (tienePoliza == "0") {
        let fob = parseFloat($("#impoValorFob").val()) || 0;
        let porcentaje = parseFloat($("#impoPorcentajeTeorico").val()) || 0;
        let seguro = fob * (porcentaje / 100);
        $("#impoValorPoliza").val(seguro.toFixed(2));
    }
}

// ==========================================
// Módulo de Provisión de Fondos (Tesorería)
// ==========================================

function actualizarSaldoImpo(resumen) {
    if (!resumen) return;
    $(".totalFondosIngresados").text("$" + Number(resumen.ingresos).toLocaleString("es-CL", { minimumFractionDigits: 2 }));
    $(".totalFondosPagados").text("$" + Number(resumen.egresos).toLocaleString("es-CL", { minimumFractionDigits: 2 }));
    $(".saldoFondosRestante").text("$" + Number(resumen.saldo).toLocaleString("es-CL", { minimumFractionDigits: 2 }));
}

function cargaProvisionFondos() {
    let idExpediente = $("#impoId").val();
    if (!idExpediente || idExpediente == 0) return;

    if ($.fn.DataTable.isDataTable("#table_provision_fondos")) {
        $("#table_provision_fondos").DataTable().destroy();
    }

    let tbody = document.querySelector("#table_provision_fondos tbody");
    if (!tbody) {
        console.error("No tbody found for #table_provision_fondos");
        return;
    }
    tbody.innerHTML = "";

    let matriz = ["listar", "impo_expediente_id", idExpediente];
    let respuesta = callAjax(matriz, "app/ajax/impo_provision_fondos.ajax.php");

    if (respuesta && respuesta["status"] == "200") {
        let detalle = respuesta["detalle"];
        let resumen = respuesta["resumen"];
        let dataRows = [];

        for (let i = 0; i < detalle.length; i++) {
            let item = detalle[i];

            let btnEliminar = `<button class="btn btn-danger btn-xs" type="button" onclick="eliminarProvisionFondo(${item.id})">ELIMINAR</button>`;

            let linkComprobante = "-";
            if (item.comprobante) {
                if (item.comprobante.includes("archives/")) {
                    linkComprobante = `<a href="${window.API_BASE}/${item.comprobante}" target="_blank" class="btn btn-datatable btn-icon btn-transparent-dark" title="Ver Comprobante"><i data-feather="paperclip"></i></a>`;
                } else {
                    linkComprobante = item.comprobante;
                }
            }

            dataRows.push([
                item.id,
                item.fecha,
                "$" + parseFloat(item.monto).toLocaleString("es-CL", { minimumFractionDigits: 2 }),
                linkComprobante,
                item.observaciones || "-",
                btnEliminar
            ]);
        }

        if (typeof resumen !== "undefined") {
            actualizarSaldoImpo(resumen);
        }

        initTableHTML("#table_provision_fondos", [], dataRows);
    } else {
        initTableHTML("#table_provision_fondos", [], []);
    }

    if (typeof feather !== "undefined") feather.replace();
}

function guardarProvisionFondo() {
    let idExpediente = $("#impoId").val();
    let monto = $("#fondoMonto").val();
    let observaciones = $("#fondoObservaciones").val();

    let comprobanteFile = $("#fondoComprobante")[0].files.length > 0 ? $("#fondoComprobante")[0].files[0] : "";

    if (!monto) {
        mnsValidacionCampos("FONDOS", "El campo Monto es obligatorio.", "base");
        return;
    }

    let matriz = [
        "guardar",
        "impo_expediente_id", idExpediente,
        "monto", monto,
        "comprobante", comprobanteFile,
        "observaciones", observaciones,
        "usuario_creacion", $("#Idusuario").val() || 1
    ];

    let respuesta = callAjax(matriz, "app/ajax/impo_provision_fondos.ajax.php");

    if (respuesta && respuesta["status"] == "200") {
        $("#modalProvisionFondos").modal("hide");
        $("#formProvisionFondos")[0].reset();
        mnsActOk("FONDOS", "El fondo ha sido registrado exitosamente.", "base");
        cargaProvisionFondos();

        // Refrescar paneles relacionados
        if (typeof cargarTablaPagosImpo === "function") {
            cargarTablaPagosImpo();
                        if (typeof cargaProvisionFondos === "function") {
                            cargaProvisionFondos();
                        }
        }
    } else {
        console.error("Error del servidor:", respuesta);
        mnsValidacionCampos("FONDOS", "Error al registrar el fondo.", "base");
    }
}

function eliminarProvisionFondo(id) {
    Swal.fire({
        title: '¿Está seguro de eliminar este fondo?',
        text: "Esta acción no se puede deshacer y puede afectar las solicitudes de pago si el fondo ya fue utilizado.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            let matriz = ["eliminar", "id", id];
            let respuesta = callAjax(matriz, "app/ajax/impo_provision_fondos.ajax.php");

            if (respuesta && respuesta["status"] == "200") {
                mnsActOk("FONDOS", "El fondo ha sido eliminado.", "base");
                cargaProvisionFondos();

                if (typeof cargarTablaPagosImpo === "function") {
                    cargarTablaPagosImpo();
                        if (typeof cargaProvisionFondos === "function") {
                            cargaProvisionFondos();
                        }
                }
            } else {
                mnsValidacionCampos("FONDOS", "Error al eliminar el fondo.", "base");
            }
        }
    });
}
