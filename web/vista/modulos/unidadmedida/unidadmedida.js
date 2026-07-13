function cargaUnidadmedidaUpd() {
    indice = $("#indice").val();

    matriz = new Array(1);
    matriz[0] = "obtUnidadmedidadet";
    matriz[1] = "id";
    matriz[2] = indice;

    respuesta = callAjax(matriz, "app/ajax/unidadmedida.ajax.php");

    $("#nombre").val(respuesta["detalle"][0].nombre);
    $("#codigo").val(respuesta["detalle"][0].codigo);
    $("#descripcion").val(respuesta["detalle"][0].descripcion);
    $("#fec1").html("Created At: " + respuesta["detalle"][0].fecha);
    $("#fec2").html("Updated At: " + respuesta["detalle"][0].fechamodificacion);

    if (respuesta["detalle"][0].estado == "1") {
        $("#inlineRadio1").prop("checked", true);
    }
    if (respuesta["detalle"][0].estado == "0") {
        $("#inlineRadio2").prop("checked", true);
    }
}

function cargaUnidadmedida() {
    let tabladsp = initDataTable("#tablaDetalle");
    matriz = new Array(1);
    matriz[0] = "obtunidadmedida";
    respuesta = callAjax(matriz, "app/ajax/unidadmedida.ajax.php");

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepBorrar =
            '<button class="btn btn-datatable btn-icon " type="button" onclick="btnEliUnidadmedida(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-delete"></i></button>';
        detDepLeer =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerUnidadmedida(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-eye"></i></i></button>';
        detDepActualizar =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActUnidadmedida(' +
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
                ' <button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliUnidadmedida(' +
                respuesta[clave].id +
                ')"><i data-feather="trash-2"></i></button>';
        } else {
            detDepBorrar = "";
        }

        if (auxDspLeer == "1") {
            detDepLeer =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerBanco(' +
                respuesta[clave].id +
                ')"><i data-feather="clipboard"></i> </button>';
        } else {
            detDepLeer = "";
        }

        if (auxDspActualizar == "1") {
            detDepActualizar =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActUnidadmedida(' +
                respuesta[clave].id +
                ')"><i data-feather="edit"></i> </button>';
            detDepLeer = "";
        } else {
            detDepActualizar = "-";
        }

        tabladsp.row
            .add([
                respuesta[clave].id,
                respuesta[clave].nombre,
                auxstatus,
                respuesta[clave].fechamodificacion,
                detDepLeer + detDepActualizar + detDepBorrar,
            ])
            .draw(false);
    }
    feather.replace();
}

function btnActUnidadmedida(id) {
    window.location = "unidadmedida-update-" + id;
}
function btnVerUnidadmedida(id) {
    window.location = "unidadmedida-read-" + id;
}
function btnNuevoUnidadmedida() {
    window.location = "unidadmedida-create";
}

function grabarNuevoUnidadmedida() {
    codigo = $("#codigo").val();
    nombre = $("#nombre").val();
    descripcion = $("#descripcion").val();

    auxValidacion = "";
    auxValidacion = auxValidacion + validar_espacio(nombre, "nombre", "nombre");
    auxValidacion = auxValidacion + validar_espacio(codigo, "codigo", "codigo");
    auxValidacion =
        auxValidacion +
        validar_espacio(descripcion, "descripcion", "descripcion");

    if (auxValidacion != "") {
        return;
    }

    matriz = new Array(1);
    matriz[0] = "nuevoUnidadmedida";
    matriz[1] = "nombre";
    matriz[2] = nombre;
    matriz[3] = "codigo";
    matriz[4] = codigo;
    matriz[5] = "descripcion";
    matriz[6] = descripcion;

    respuesta = callAjax(matriz, "app/ajax/unidadmedida.ajax.php");

    console.log(respuesta);
    id = respuesta.detalle[0].id;
    if (respuesta["status"] == "200") {
        console.log("id => " + id);

        window.location = "unidadmedida-update-" + id;
    } else {
        console.log("llegando desde crear banco, error");
    }
}

function grabarActUnidadmedida() {
    nombre = $("#nombre").val();
    codigo = $("#codigo").val();
    descripcion = $("#descripcion").val();
    id = $("#indice").val();

    val1 = $("#inlineRadio1").prop("checked");
    val2 = $("#inlineRadio2").prop("checked");

    if ($("#inlineRadio1").prop("checked")) {
        estado = "1";
    } else {
        estado = "0";
    }

    auxValidacion = "";
    auxValidacion = auxValidacion + validar_espacio(nombre, "nombre", "nombre");

    if (auxValidacion != "") {
        return;
    }

    matriz = new Array(1);
    matriz[0] = "actUnidadmedida";
    matriz[1] = "nombre";
    matriz[2] = nombre;
    matriz[3] = "codigo";
    matriz[4] = codigo;
    matriz[5] = "descripcion";
    matriz[6] = descripcion;
    matriz[7] = "estado";
    matriz[8] = estado;
    matriz[9] = "id";
    matriz[10] = id;

    respuesta = callAjax(matriz, "app/ajax/unidadmedida.ajax.php");

    titulo = "UNIDADMEDIDA";
    mensaje = "Ha sido Actualizado Con Exito";
    carga = "base";

    mnsActOk(titulo, mensaje, carga);
}

function btnEliUnidadmedida(id) {
    titulo = "Eliminar";
    mensaje = "¿Eliminar ?";
    carga = "eliminarunidadmedida";
    modalEliminar(titulo, mensaje, carga, id);
}

function eliminarunidadmedida(id) {
    matriz = new Array(1);
    matriz[0] = "eliminarunidadmedida";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/unidadmedida.ajax.php");

    window.location = "unidadmedida";
}
