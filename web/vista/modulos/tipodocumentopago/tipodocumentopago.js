// DEPRECATED: Reemplazado por Arquitectura V2
function cargaUpdTipodocumentopago() {
    indice = $("#indice").val();

    matriz = new Array(1);
    matriz[0] = "obtTipodocumentopagodet";
    matriz[1] = "id";
    matriz[2] = indice;

    respuesta = callAjax(matriz, "app/ajax/tipodocumentopago.ajax.php");

    $("#tipo").val(respuesta["detalle"][0].tipo);
    $("#codigo").val(respuesta["detalle"][0].codigo);
    $("#fec1").html("Created At: " + respuesta["detalle"][0].fecha);
    $("#fec2").html("Updated At: " + respuesta["detalle"][0].fechamodificacion);

    if (respuesta["detalle"][0].estado == "1") {
        $("#inlineRadio1").prop("checked", true);
    }
    if (respuesta["detalle"][0].estado == "0") {
        $("#inlineRadio2").prop("checked", true);
    }
}

function // DEPRECATED: Reemplazado por Arquitectura V2
cargaTipodocumentopago() {
    let tabladsp = initDataTable("#tablaDetalle");
    matriz = new Array(1);
    matriz[0] = "obttipodocumentopago";
    respuesta = callAjax(matriz, "app/ajax/tipodocumentopago.ajax.php");

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepBorrar =
            '<button class="btn btn-datatable btn-icon " type="button" onclick="btnEliTipodocumentopago(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-delete"></i></button>';
        detDepLeer =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerTipodocumentopago(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-eye"></i></i></button>';
        detDepActualizar =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActTipodocumentopago(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-grease-pencil"></i></button>';
        if (respuesta[clave].estado == "1") {
            auxstatus = "<span class='badge bg-success'>Activo</span>";
        }
        if (respuesta[clave].estado == "0") {
            auxstatus = "<span class='badge bg-danger'>Inactivo</span>";
        }

        auxDspBorrar = "1";
        auxDspActualizar = "1";
        auxDspLeer = "1";

        if (auxDspBorrar == "1") {
            detDepBorrar =
                ' <button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliTipodocumentopago(' +
                respuesta[clave].id +
                ')"><i data-feather="trash-2"></i></button>';
        } else {
            detDepBorrar = "";
        }

        if (auxDspLeer == "1") {
            detDepLeer =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerTipodocumentopago(' +
                respuesta[clave].id +
                ')"><i data-feather="clipboard"></i> </button>';
        } else {
            detDepLeer = "";
        }

        if (auxDspActualizar == "1") {
            detDepActualizar =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActTipodocumentopago(' +
                respuesta[clave].id +
                ')"><i data-feather="edit"></i> </button>';
            detDepLeer = "";
        } else {
            detDepActualizar = "-";
        }

        tabladsp.row
            .add([
                respuesta[clave].id,
                respuesta[clave].tipo,
                respuesta[clave].codigo,
                auxstatus,
                respuesta[clave].fecha,
                detDepLeer + detDepActualizar + detDepBorrar,
            ])
            .draw(false);
    }
    feather.replace();
}

function btnActTipodocumentopago(id) {
    window.location = "tipodocumentopago-update-" + id;
}
function btnverTipodocumentopago(id) {
    window.location = "tipodocumentopago-read-" + id;
}
function btnNuevoTipodocumentopago() {
    window.location = "tipodocumentopago-create";
}

function grabarNuevoTipodocumentopago() {
    tipo = $("#tipo").val();
    codigo = $("#codigo").val();

    auxValidacion = "";
    auxValidacion = auxValidacion + validar_espacio(tipo, "tipo", "tipo");

    if (auxValidacion != "") {
        return;
    }

    matriz = new Array(1);
    matriz[0] = "nuevoTipodocumentopago";
    matriz[1] = "tipo";
    matriz[2] = tipo;
    matriz[3] = "codigo";
    matriz[4] = codigo;

    respuesta = callAjax(matriz, "app/ajax/tipodocumentopago.ajax.php");

    console.log(respuesta);
    id = respuesta.detalle[0].id;
    if (respuesta["status"] == "200") {
        console.log("id => " + id);

        window.location = "tipodocumentopago-update-" + id;
    } else {
        console.log("llegando desde crear, error");
        alert("Codigo ya existe en la BD");
    }
}

function grabarActTipodocumentopago() {
    tipo = $("#tipo").val();
    codigo = $("#codigo").val();
    id = $("#indice").val();

    val1 = $("#inlineRadio1").prop("checked");
    val2 = $("#inlineRadio2").prop("checked");

    if ($("#inlineRadio1").prop("checked")) {
        estado = "1";
    } else {
        estado = "0";
    }

    auxValidacion = "";
    auxValidacion = auxValidacion + validar_espacio(tipo, "tipo", "tipo");

    if (auxValidacion != "") {
        return;
    }

    matriz = new Array(1);
    matriz[0] = "actTipodocumentopago";
    matriz[1] = "tipo";
    matriz[2] = tipo;
    matriz[3] = "codigo";
    matriz[4] = codigo;
    matriz[5] = "estado";
    matriz[6] = estado;
    matriz[7] = "id";
    matriz[8] = id;

    respuesta = callAjax(matriz, "app/ajax/tipodocumentopago.ajax.php");

    titulo = "tipodocumentopago";
    mensaje = "Ha sido Actualizado Con Exito";
    carga = "base";

    mnsActOk(titulo, mensaje, carga);
}

function btnEliTipodocumentopago(id) {
    titulo = "Eliminar";
    mensaje = "¿Eliminar ?";
    carga = "eliminartipodocumentopago";
    modalEliminar(titulo, mensaje, carga, id);
}

function eliminartipodocumentopago(id) {
    matriz = new Array(1);
    matriz[0] = "eliminartipodocumentopago";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/tipodocumentopago.ajax.php");

    window.location = "tipodocumentopago";
}
