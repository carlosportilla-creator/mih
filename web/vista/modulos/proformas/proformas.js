/*=============================================
CARGAR TABLA DE PROFORMAS
=============================================*/
function cargaProformas() {
    $.ajax({
        url: "app/ajax/proformas.ajax.php",
        method: "POST",
        data: { obtProformas: true },
        dataType: "json",
        success: function (respuesta) {
            let datos = [];

            if (respuesta.status === 200 && respuesta.detalle.length > 0) {
                respuesta.detalle.forEach(function (item) {
                    let badgeEstado = "";
                    switch (item.estado) {
                        case 'Borrador': badgeEstado = '<span class="badge bg-secondary">Borrador</span>'; break;
                        case 'Emitida': badgeEstado = '<span class="badge bg-info">Emitida</span>'; break;
                        case 'Aceptada': badgeEstado = '<span class="badge bg-success">Aceptada</span>'; break;
                        case 'Rechazada': badgeEstado = '<span class="badge bg-danger">Rechazada</span>'; break;
                        case 'Utilizada': badgeEstado = '<span class="badge bg-primary">Utilizada</span>'; break;
                    }

                    let btnAcciones = `<div class="d-flex gap-2">`;

                    if (item.estado === 'Borrador') {
                        btnAcciones += `<a class="btn btn-sm btn-primary btn-xs" href="proformas-update-${item.id}"><i class="fas fa-edit me-1"></i>Editar</a>`;
                    } else if (item.estado === 'Emitida') {
                        btnAcciones += `<a class="btn btn-sm btn-primary btn-xs" href="proformas-update-${item.id}"><i class="fas fa-edit me-1"></i>Editar</a>`;
                    } else if (item.estado === 'Aceptada') {
                        btnAcciones += `<a class="btn btn-sm btn-success btn-xs" href="importacion-create-${item.id}"><i class="fas fa-file-import me-1"></i>Importar</a>`;
                    }

                    btnAcciones += `</div>`;

                    datos.push([
                        `<strong>${item.codigo}</strong>`,
                        item.cliente,
                        item.consignante,
                        `<div style="float: right;">${item.valor_total}</div>`,
                        item.fecha_emision,
                        badgeEstado,
                        btnAcciones
                    ]);
                });
            } else if (respuesta.status !== 404) {
                console.error("Error al cargar proformas:", respuesta);
            }

            let tabla = initDataTable("#tablaProformas");
            tabla.clear();
            tabla.rows.add(datos).draw();

            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        },
        error: function (error) {
            console.error("Fallo la petición AJAX", error);
            let tabla = initDataTable("#tablaProformas");
            tabla.clear().draw();
        }
    });
}

/*=============================================
GUARDAR PROFORMA
=============================================*/
function guardarProforma() {
    console.log("Iniciando guardarProforma...");
    let cliente = $("#profCliente").val();
    let consignante = $("#profConsignante").val();
    let moneda = $("#profMoneda").val();
    let valor = $("#profValorTotal").val();
    let emision = $("#profFechaEmision").val();

    console.log("Datos obtenidos:", { cliente, consignante, moneda, valor, emision });

    if (!cliente || cliente === "0" || !consignante || !moneda || moneda === "0" || !valor || !emision) {
        console.warn("Faltan campos obligatorios");
        Swal.fire("Atención", "Por favor, completa todos los campos obligatorios (Importador, Consignante, Moneda, Valor y Fecha).", "warning");
        return;
    }

    let datos = new FormData();
    datos.append("nuevaProforma", true);
    datos.append("cliente_id", cliente);
    datos.append("consignante", consignante);
    datos.append("moneda_id", moneda);
    datos.append("valor_total", valor);
    datos.append("fecha_emision", emision);
    datos.append("observaciones", $("#profObservaciones").val());

    let $btnSubmit = $("#formProforma button[type='submit']");
    $btnSubmit.prop("disabled", true).html('<i class="fas fa-spinner fa-spin"></i> Guardando...');

    $.ajax({
        url: "app/ajax/proformas.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            if (respuesta.status === 200) {
                Swal.fire({
                    icon: "success",
                    title: "Proforma guardada",
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.href = "proformas";
                });
            } else {
                $btnSubmit.prop("disabled", false).html('Guardar Borrador');
                Swal.fire("Error", respuesta.detalle, "error");
            }
        },
        error: function (xhr, status, error) {
            $btnSubmit.prop("disabled", false).html('Guardar Borrador');
            console.error("Fallo la petición AJAX al guardar", xhr.responseText, error);
            Swal.fire("Error", "Fallo la comunicación con el servidor. Revisa la consola.", "error");
        }
    });
}

/*=============================================
CAMBIAR ESTADO
=============================================*/
function cambiarEstadoProforma(id, estado) {
    Swal.fire({
        title: '¿Confirmar cambio de estado?',
        text: `La proforma pasará a estado: ${estado}`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, confirmar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "app/ajax/proformas.ajax.php",
                method: "POST",
                data: { cambiarEstadoProforma: true, id: id, estado: estado },
                dataType: "json",
                success: function (respuesta) {
                    if (respuesta.status === 200) {
                        Swal.fire("Éxito", "Estado actualizado", "success");
                        cargaProformas();
                    } else {
                        Swal.fire("Error", respuesta.detalle, "error");
                    }
                }
            });
        }
    });
}

document.addEventListener("DOMContentLoaded", function () {
    if (document.getElementById("tablaProformas")) {
        cargaProformas();
    }

    let formProforma = document.getElementById("formProforma");
    if (formProforma) {
        formProforma.addEventListener("submit", function (e) {
            e.preventDefault();
            console.log("Boton Guardar presionado. Formulario interceptado.");
            guardarProforma();
        });
    }

    let formProformaUpdate = document.getElementById("formProformaUpdate");
    if (formProformaUpdate) {
        formProformaUpdate.addEventListener("submit", function (e) {
            e.preventDefault();
            actualizarProformaSubmit();
        });
        // Cargar los datos de la proforma
        let idEdit = document.getElementById("idProformaEdit").value;
        if (idEdit) {
            cargarProformaEdit(idEdit);
        }
    }
});

/*=============================================
CARGAR PROFORMA PARA EDITAR
=============================================*/
function cargarProformaEdit(id) {
    $.ajax({
        url: "app/ajax/proformas.ajax.php",
        method: "POST",
        data: { mostrarProforma: id },
        dataType: "json",
        success: function (respuesta) {
            if (respuesta.status === 200 && respuesta.detalle) {
                let item = respuesta.detalle;
                $("#profCliente").val(item.cliente_id).trigger('change');
                $("#profConsignante").val(item.consignante);
                $("#profMoneda").val(item.moneda_id);
                $("#profValorTotal").val(item.valor_total);
                $("#profFechaEmision").val(item.fecha_emision);
                $("#profObservaciones").val(item.observaciones);

                // Controlar visibilidad de botones según estado actual
                $("#btnEmitir, #btnAceptar, #btnRechazar, #btnCrearImportacion").addClass("d-none");

                if (item.estado === "Borrador") {
                    $("#btnEmitir").removeClass("d-none");
                } else if (item.estado === "Emitida") {
                    $("#btnAceptar").removeClass("d-none");
                    $("#btnRechazar").removeClass("d-none");
                } else if (item.estado === "Aceptada" || item.estado === "Rechazada") {
                    // Bloquear botón de actualizar si ya fue aceptada o rechazada
                    $("#btnActualizar").attr("disabled", true);

                    if (item.estado === "Aceptada") {
                        // Habilitar la creación de importación
                        $("#btnCrearImportacion").removeClass("d-none").attr("href", "importacion-create-" + item.id);
                    }
                }
            } else {
                Swal.fire("Error", "No se pudo cargar la proforma solicitada", "error");
            }
        },
        error: function (xhr, status, error) {
            console.error("Error al cargar proforma:", xhr.responseText, error);
        }
    });
}

/*=============================================
ACTUALIZAR PROFORMA
=============================================*/
function actualizarProformaSubmit() {
    let id = $("#idProformaEdit").val();
    let cliente = $("#profCliente").val();
    let consignante = $("#profConsignante").val();
    let moneda = $("#profMoneda").val();
    let valor = $("#profValorTotal").val();
    let emision = $("#profFechaEmision").val();

    if (!cliente || cliente === "0" || !consignante || !moneda || moneda === "0" || !valor || !emision) {
        Swal.fire("Atención", "Por favor, completa todos los campos obligatorios.", "warning");
        return;
    }

    let datos = new FormData();
    datos.append("actualizarProforma", true);
    datos.append("id", id);
    datos.append("cliente_id", cliente);
    datos.append("consignante", consignante);
    datos.append("moneda_id", moneda);
    datos.append("valor_total", valor);
    datos.append("fecha_emision", emision);
    datos.append("observaciones", $("#profObservaciones").val());

    let $btnSubmit = $("#formProformaUpdate button[type='submit']");
    let prevText = $btnSubmit.html();
    $btnSubmit.prop("disabled", true).html('<i class="fas fa-spinner fa-spin"></i> Guardando...');

    $.ajax({
        url: "app/ajax/proformas.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            if (respuesta.status === 200) {
                Swal.fire({
                    icon: "success",
                    title: "¡Éxito!",
                    text: respuesta.detalle,
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.href = "proformas";
                });
            } else {
                $btnSubmit.prop("disabled", false).html(prevText);
                Swal.fire("Error", respuesta.detalle, "error");
            }
        },
        error: function (xhr, status, error) {
            $btnSubmit.prop("disabled", false).html(prevText);
            console.error("Error al actualizar proforma:", xhr.responseText, error);
            Swal.fire("Error", "Fallo la comunicación con el servidor.", "error");
        }
    });
}

/*=============================================
CAMBIAR ESTADO DESDE UPDATE
=============================================*/
function cambiarEstadoDesdeUpdate(estado_nuevo) {
    let id = $("#idProformaEdit").val();
    if (!id) return;

    Swal.fire({
        title: '¿Confirmar cambio de estado?',
        text: `La proforma pasará a estado: ${estado_nuevo}`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, confirmar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "app/ajax/proformas.ajax.php",
                method: "POST",
                data: { cambiarEstadoProforma: true, id: id, estado: estado_nuevo },
                dataType: "json",
                success: function (respuesta) {
                    if (respuesta.status === 200) {
                        Swal.fire({
                            icon: "success",
                            title: "Éxito",
                            text: `Estado actualizado a ${estado_nuevo}`,
                            showConfirmButton: true,
                            confirmButtonText: "Ok"
                        }).then(function () {
                            window.location.reload();
                        });
                    } else {
                        Swal.fire("Error", respuesta.detalle, "error");
                    }
                }
            });
        }
    });
}
