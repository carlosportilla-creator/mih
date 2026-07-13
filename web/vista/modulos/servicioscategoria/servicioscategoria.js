function cargaServicioscategoria() {
    let tabladsp = initDataTable("#tablaDetalle");
    matriz = new Array(1);
    matriz[0] = "obtservicioscategoria";
    respuesta = callAjax(matriz, "app/ajax/servicioscategoria.ajax.php");

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepBorrar =
            '<button class="btn btn-datatable btn-icon " type="button" onclick="btnEliServicioscategoria(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-delete"></i></button>';
        detDepLeer =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerServicioscategoria(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-eye"></i></i></button>';
        detDepActualizar =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActServicioscategoria(' +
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
                ' <button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliServicioscategoria(' +
                respuesta[clave].id +
                ')"><i data-feather="trash-2"></i></button>';
        } else {
            detDepBorrar = "";
        }

        if (auxDspLeer == "1") {
            detDepLeer =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerServicioscategoria(' +
                respuesta[clave].id +
                ')"><i data-feather="clipboard"></i> </button>';
        } else {
            detDepLeer = "";
        }

        if (auxDspActualizar == "1") {
            detDepActualizar =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActServicioscategoria(' +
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
                respuesta[clave].fecha,
                detDepLeer + detDepActualizar + detDepBorrar,
            ])
            .draw(false);
    }
    feather.replace();
}

function cargaUpdServicioscategoria() {
    indice = $("#indice").val();

    matriz = new Array(1);
    matriz[0] = "obtServicioscategoriadet";
    matriz[1] = "id";
    matriz[2] = indice;

    respuesta = callAjax(matriz, "app/ajax/servicioscategoria.ajax.php");

    $("#nombre").val(respuesta["detalle"][0].nombre);
    $("#fec1").html("Created At: " + respuesta["detalle"][0].fecha);
    $("#fec2").html("Updated At: " + respuesta["detalle"][0].fechamodificacion);

    if (respuesta["detalle"][0].estado == "1") {
        $("#inlineRadio1").prop("checked", true);
    }
    if (respuesta["detalle"][0].estado == "0") {
        $("#inlineRadio2").prop("checked", true);
    }
}

function btnActServicioscategoria(id) {
    window.location = "servicioscategoria-update-" + id;
}
function btnverServicioscategoria(id) {
    window.location = "servicioscategoria-read-" + id;
}
function btnNuevoServicioscategoria() {
    window.location = "servicioscategoria-create";
}

function grabarNuevoServicioscategoria() {
    nombre = $("#nombre").val();

    auxValidacion = "";
    auxValidacion = auxValidacion + validar_espacio(nombre, "nombre", "nombre");

    if (auxValidacion != "") {
        return;
    }

    matriz = new Array(1);
    matriz[0] = "nuevoservicioscategoria";
    matriz[1] = "nombre";
    matriz[2] = nombre;

    respuesta = callAjax(matriz, "app/ajax/servicioscategoria.ajax.php");

    console.log(respuesta);
    id = respuesta.detalle[0].id;
    if (respuesta["status"] == "200") {
        console.log("id => " + id);

        window.location = "servicioscategoria-update-" + id;
    } else {
        console.log("llegando desde crear, error");
        alert("Codigo ya existe en la BD");
    }
}

function grabarActServicioscategoria() {
    nombre = $("#nombre").val();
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
    matriz[0] = "actServicioscategoria";
    matriz[1] = "nombre";
    matriz[2] = nombre;
    matriz[3] = "estado";
    matriz[4] = estado;
    matriz[5] = "id";
    matriz[6] = id;

    respuesta = callAjax(matriz, "app/ajax/servicioscategoria.ajax.php");

    titulo = "servicioscategoria";
    mensaje = "Ha sido Actualizado Con Exito";
    carga = "base";

    mnsActOk(titulo, mensaje, carga);
}

function btnEliServicioscategoria(id) {
    titulo = "Eliminar";
    mensaje = "¿Eliminar ?";
    carga = "eliminarservicioscategoria";
    modalEliminar(titulo, mensaje, carga, id);
}

function eliminarservicioscategoria(id) {
    matriz = new Array(1);
    matriz[0] = "eliminarservicioscategoria";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/servicioscategoria.ajax.php");

    window.location = "servicioscategoria";
}
