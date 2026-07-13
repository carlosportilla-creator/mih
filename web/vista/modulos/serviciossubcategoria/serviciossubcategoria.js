function cargaServicioscategoria() {
    respuesta = callAjaxSelect(
        "obtservicioscategoriaselect",
        "app/ajax/servicioscategoria.ajax.php"
    );
    $("#categoria").prepend(respuesta);
}

function cargaUpdServiciossubcategoria() {
    respuesta = callAjaxSelect(
        "obtservicioscategoriaselect",
        "app/ajax/servicioscategoria.ajax.php"
    );
    $("#categoria").prepend(respuesta);

    indice = $("#indice").val();

    matriz = new Array(1);
    matriz[0] = "obtServiciossubcategoriadet";
    matriz[1] = "id";
    matriz[2] = indice;

    respuesta = callAjax(matriz, "app/ajax/serviciossubcategoria.ajax.php");

    $("#nombre").val(respuesta["detalle"][0].nombre);
    $("#categoria").val(respuesta["detalle"][0].categoria);
    $("#fec1").html("Created At: " + respuesta["detalle"][0].fecha);
    $("#fec2").html("Updated At: " + respuesta["detalle"][0].fechamodificacion);

    if (respuesta["detalle"][0].estado == "1") {
        $("#inlineRadio1").prop("checked", true);
    }
    if (respuesta["detalle"][0].estado == "0") {
        $("#inlineRadio2").prop("checked", true);
    }
}

function cargaServiciossubcategoria() {
    let tabladsp = initDataTable("#tablaDetalle");
    matriz = new Array(1);
    matriz[0] = "obtserviciossubcategoria";
    respuesta = callAjax(matriz, "app/ajax/serviciossubcategoria.ajax.php");

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepBorrar =
            '<button class="btn btn-datatable btn-icon " type="button" onclick="btnEliServiciossubcategoria(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-delete"></i></button>';
        detDepLeer =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerServiciossubcategoria(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-eye"></i></i></button>';
        detDepActualizar =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActServiciossubcategoria(' +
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
                ' <button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliServiciossubcategoria(' +
                respuesta[clave].id +
                ')"><i data-feather="trash-2"></i></button>';
        } else {
            detDepBorrar = "";
        }

        if (auxDspLeer == "1") {
            detDepLeer =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerServiciossubcategoria(' +
                respuesta[clave].id +
                ')"><i data-feather="clipboard"></i> </button>';
        } else {
            detDepLeer = "";
        }

        if (auxDspActualizar == "1") {
            detDepActualizar =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActServiciossubcategoria(' +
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
                respuesta[clave].nombrecategoria,
                auxstatus,
                respuesta[clave].fecha,
                detDepLeer + detDepActualizar + detDepBorrar,
            ])
            .draw(false);
    }
    feather.replace();
}

function btnActServiciossubcategoria(id) {
    window.location = "serviciossubcategoria-update-" + id;
}
function btnverServiciossubcategoria(id) {
    window.location = "serviciossubcategoria-read-" + id;
}
function btnNuevoServiciossubcategoria() {
    window.location = "serviciossubcategoria-create";
}

function grabarNuevoServiciossubcategoria() {
    nombre = $("#nombre").val();
    categoria = $("#categoria").val();

    auxValidacion = "";
    auxValidacion = auxValidacion + validar_espacio(nombre, "nombre", "nombre");
    auxValidacion =
        auxValidacion + validar_select(categoria, "categoria", "categoria");

    if (auxValidacion != "") {
        return;
    }

    matriz = new Array(1);
    matriz[0] = "nuevoServiciossubcategoria";
    matriz[1] = "nombre";
    matriz[2] = nombre;
    matriz[3] = "categoria";
    matriz[4] = categoria;

    respuesta = callAjax(matriz, "app/ajax/serviciossubcategoria.ajax.php");

    console.log(respuesta);
    id = respuesta.detalle[0].id;
    if (respuesta["status"] == "200") {
        console.log("id => " + id);

        window.location = "serviciossubcategoria-update-" + id;
    } else {
        console.log("llegando desde crear, error");
        alert("Codigo ya existe en la BD");
    }
}

function grabarActServiciossubcategoria() {
    nombre = $("#nombre").val();
    categoria = $("#categoria").val();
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
    auxValidacion =
        auxValidacion + validar_espacio(categoria, "categoria", "categoria");

    if (auxValidacion != "") {
        return;
    }

    matriz = new Array(1);
    matriz[0] = "actServiciossubcategoria";
    matriz[1] = "nombre";
    matriz[2] = nombre;
    matriz[3] = "categoria";
    matriz[4] = categoria;
    matriz[5] = "estado";
    matriz[6] = estado;
    matriz[7] = "id";
    matriz[8] = id;

    respuesta = callAjax(matriz, "app/ajax/serviciossubcategoria.ajax.php");

    titulo = "serviciossubcategoria";
    mensaje = "Ha sido Actualizado Con Exito";
    carga = "base";

    mnsActOk(titulo, mensaje, carga);
}

function btnEliServiciossubcategoria(id) {
    titulo = "Eliminar";
    mensaje = "¿Eliminar ?";
    carga = "eliminarserviciossubcategoria";
    modalEliminar(titulo, mensaje, carga, id);
}

function eliminarserviciossubcategoria(id) {
    matriz = new Array(1);
    matriz[0] = "eliminarserviciossubcategoria";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/serviciossubcategoria.ajax.php");

    window.location = "serviciossubcategoria";
}
