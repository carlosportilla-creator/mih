function cargaUpdModalidadventa() {
    indice = $("#indice").val();

    matriz = new Array(1);
    matriz[0] = "obtModalidadventadet";
    matriz[1] = "id";
    matriz[2] = indice;

    respuesta = callAjax(matriz, "app/ajax/modalidadventa.ajax.php");

    $("#nombre").val(respuesta["detalle"][0].nombre);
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

function cargaModalidadventa() {
    let tabladsp = initDataTable("#tablaDetalle");
    matriz = new Array(1);
    matriz[0] = "obtmodalidadventa";
    respuesta = callAjax(matriz, "app/ajax/modalidadventa.ajax.php");

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepBorrar =
            '<button class="btn btn-datatable btn-icon " type="button" onclick="btnEliModalidadventa(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-delete"></i></button>';
        detDepLeer =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerModalidadventa(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-eye"></i></i></button>';
        detDepActualizar =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActModalidadventa(' +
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
                ' <button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliModalidadventa(' +
                respuesta[clave].id +
                ')"><i data-feather="trash-2"></i></button>';
        } else {
            detDepBorrar = "";
        }

        if (auxDspLeer == "1") {
            detDepLeer =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerModalidadventa(' +
                respuesta[clave].id +
                ')"><i data-feather="clipboard"></i> </button>';
        } else {
            detDepLeer = "";
        }

        if (auxDspActualizar == "1") {
            detDepActualizar =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActModalidadventa(' +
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
                respuesta[clave].codigo,
                auxstatus,
                respuesta[clave].fecha,
                detDepLeer + detDepActualizar + detDepBorrar,
            ])
            .draw(false);
    }
    feather.replace();
}

function btnActModalidadventa(id) {
    window.location = "modalidadventa-update-" + id;
}
function btnverModalidadventa(id) {
    window.location = "modalidadventa-read-" + id;
}
function btnNuevoModalidadventa() {
    window.location = "modalidadventa-create";
}

function grabarNuevoModalidadventa() {
    nombre = $("#nombre").val();
    codigo = $("#codigo").val();

    auxValidacion = "";
    auxValidacion = auxValidacion + validar_espacio(nombre, "nombre", "nombre");

    if (auxValidacion != "") {
        return;
    }

    matriz = new Array(1);
    matriz[0] = "nuevoModalidadventa";
    matriz[1] = "nombre";
    matriz[2] = nombre;
    matriz[3] = "codigo";
    matriz[4] = codigo;

    respuesta = callAjax(matriz, "app/ajax/modalidadventa.ajax.php");

    console.log(respuesta);
    id = respuesta.detalle[0].id;
    if (respuesta["status"] == "200") {
        console.log("id => " + id);

        window.location = "modalidadventa-update-" + id;
    } else {
        console.log("llegando desde crear, error");
        alert("Codigo ya existe en la BD");
    }
}

function grabarActModalidadventa() {
    nombre = $("#nombre").val();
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
    auxValidacion = auxValidacion + validar_espacio(nombre, "nombre", "nombre");

    if (auxValidacion != "") {
        return;
    }

    matriz = new Array(1);
    matriz[0] = "actModalidadventa";
    matriz[1] = "nombre";
    matriz[2] = nombre;
   // DEPRECATED: Reemplazado por Arquitectura V2 (ver modalidadventa.refactored.js)
const BASE_URL_API = ""; // Mock;
    matriz[7] = "id";
    matriz[8] = id;

    respuesta = callAjax(matriz, "app/ajax/modalidadventa.ajax.php");

    titulo = "modalidadventa";
    mensaje = "Ha sido Actualizado Con Exito";
    carga = "base";

    mnsActOk(titulo, mensaje, carga);
}

function btnEliModalidadventa(id) {
    titulo = "Eliminar";
    mensaje = "¿Eliminar ?";
    carga = "eliminarmodalidadventa";
    modalEliminar(titulo, mensaje, carga, id);
}

function eliminarmodalidadventa(id) {
    matriz = new Array(1);
    matriz[0] = "eliminarmodalidadventa";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/modalidadventa.ajax.php");

    window.location = "modalidadventa";
}
