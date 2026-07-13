function cargaCreatePaginas() {
    matriz = new Array(1);
    matriz[0] = "obtMenusselect";
    $("#menu").empty();
    respuesta = callAjaxSelect(matriz, "app/ajax/menu.ajax.php");
    $("#menu").append(respuesta);
}

function cargaUpdPaginas() {
    matriz = new Array(1);
    matriz[0] = "obtMenusselect";
    $("#menu").empty();
    respuesta = callAjaxSelect(matriz, "app/ajax/menu.ajax.php");
    $("#menu").append(respuesta);

    indice = $("#indice").val();

    console.log("llega al update " + indice);

    matriz = new Array(1);
    matriz[0] = "obtPaginasdet";
    matriz[1] = "id";
    matriz[2] = indice;

    respuesta = callAjax(matriz, "app/ajax/paginas.ajax.php");

    $("#nombre").val(respuesta["detalle"][0].nombre);
    $("#url").val(respuesta["detalle"][0].urlpagina);
    $("#menu").val(respuesta["detalle"][0].menu);
    $("#fec1").html("Created At: " + respuesta["detalle"][0].fecha);
    $("#fec2").html("Updated At: " + respuesta["detalle"][0].fechamodificacion);

    if (respuesta["detalle"][0].estado == "1") {
        $("#inlineRadio1").prop("checked", true);
    }
    if (respuesta["detalle"][0].estado == "0") {
        $("#inlineRadio2").prop("checked", true);
    }
}

function cargaPaginas() {
    let tabladsp = initDataTable("#tablaDetalle");
    matriz = new Array(1);
    matriz[0] = "obtpaginas";
    respuesta = callAjax(matriz, "app/ajax/paginas.ajax.php");

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepBorrar =
            '<button class="btn btn-datatable btn-icon " type="button" onclick="btnEliPaginas(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-delete"></i></button>';
        detDepLeer =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerPaginas(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-eye"></i></i></button>';
        detDepActualizar =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActPaginas(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-grease-pencil"></i></button>';
        if (respuesta[clave].estado == "1") {
            auxstatus =
                "<span class='badge bg-success'><strong>Ingresado</strong></span>";
        }
        if (respuesta[clave].estado == "0") {
            auxstatus =
                "<span class='badge bg-danger'><strong>Inactivo</strong></span>";
        }

        auxDspBorrar = "1";
        auxDspActualizar = "1";
        auxDspLeer = "1";

        if (auxDspBorrar == "1") {
            detDepBorrar =
                ' <button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliPaginas(' +
                respuesta[clave].id +
                ')"><i data-feather="trash-2"></i></button>';
        } else {
            detDepBorrar = "";
        }

        if (auxDspLeer == "1") {
            detDepLeer =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerPaginas(' +
                respuesta[clave].id +
                ')"><i data-feather="clipboard"></i> </button>';
        } else {
            detDepLeer = "";
        }

        if (auxDspActualizar == "1") {
            detDepActualizar =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActPaginas(' +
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
                respuesta[clave].nombremenu,
                respuesta[clave].fecha,
                detDepLeer + detDepActualizar + detDepBorrar,
            ])
            .draw(false);
    }
    feather.replace();
}

function btnActPaginas(id) {
    window.location = "paginas-update-" + id;
}
function btnVerPaginas(id) {
    window.location = "paginas-read-" + id;
}
function btnNuevoPaginas() {
    window.location = "paginas-create";
}

function grabarNuevoPaginas() {
    nombre = $("#nombre").val();
    url = $("#url").val();
    menu = $("#menu").val();

    auxValidacion = "";
    auxValidacion = auxValidacion + validar_espacio(nombre, "nombre", "nombre");

    if (auxValidacion != "") {
        return;
    }

    // Obtener el estado del radio button seleccionado
    if ($("#inlineRadio1").prop("checked")) {
        estado = "1";
    } else {
        estado = "0";
    }

    matriz = new Array(1);
    matriz[0] = "nuevopaginas";
    matriz[1] = "nombre";
    matriz[2] = nombre;
    matriz[3] = "url";
    matriz[4] = url;
    matriz[5] = "menu";
    matriz[6] = menu;
    matriz[7] = "estado";
    matriz[8] = estado;

    respuesta = callAjax(matriz, "app/ajax/paginas.ajax.php");

    console.log(respuesta);
    id = respuesta.detalle[0].id;
    if (respuesta["status"] == "200") {
        console.log("id => " + id);

        window.location = "paginas-update-" + id;
    } else {
        console.log("llegando desde crear, error");
        alert("Codigo ya existe en la BD");
    }
}

function grabarActPaginas() {
    nombre = $("#nombre").val();
    url = $("#url").val();
    menu = $("#menu").val();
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
    matriz[0] = "actpaginas";
    matriz[1] = "nombre";
    matriz[2] = nombre;
    matriz[3] = "url";
    matriz[4] = url;
    matriz[5] = "menu";
    matriz[6] = menu;
    matriz[7] = "estado";
    matriz[8] = estado;
    matriz[9] = "id";
    matriz[10] = id;

    respuesta = callAjax(matriz, "app/ajax/paginas.ajax.php");

    titulo = "paginas";
    mensaje = "Ha sido Actualizado Con Exito";
    carga = "base";

    mnsActOk(titulo, mensaje, carga);
}

function btnEliPaginas(id) {
    titulo = "Eliminar";
    mensaje = "¿Eliminar ?";
    carga = "eliminarpaginas";
    modalEliminar(titulo, mensaje, carga, id);
}

function eliminarpaginas(id) {
    matriz = new Array(1);
    matriz[0] = "eliminarpaginas";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/paginas.ajax.php");

    window.location = "paginas";
}
