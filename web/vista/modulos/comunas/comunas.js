function cargaComunasDet() {
    matriz = new Array(1);
    matriz[0] = "obtregionesselect";

    respuesta = callAjaxSelect(matriz, "app/ajax/regiones.ajax.php");
    console.log(respuesta);
    $("#region").html(respuesta);
}
 
function cargaUpdComunas() {
    indice = $("#indice").val();

    matriz1 = new Array(1);
    matriz1[0] = "obtregionesselect";

    respuesta1 = callAjaxSelect(matriz1, "app/ajax/regiones.ajax.php");
    console.log(respuesta);
    $("#region").html(respuesta1);

    matriz = new Array(1);
    matriz[0] = "obtComunasdet";
    matriz[1] = "id";
    matriz[2] = indice;

    respuesta = callAjax(matriz, "app/ajax/comunas.ajax.php");

    $("#region").val(respuesta["detalle"][0].region);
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

function cargaComunas() {
    let tabladsp = initDataTable("#tablaDetalle");
    matriz = new Array(1);
    matriz[0] = "obtcomunas";
    respuesta = callAjax(matriz, "app/ajax/comunas.ajax.php");

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepBorrar =
            '<button class="btn btn-datatable btn-icon " type="button" onclick="btnEliComunas(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-delete"></i></button>';
        detDepLeer =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerComunas(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-eye"></i></i></button>';
        detDepActualizar =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActComunas(' +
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
                ' <button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliComunas(' +
                respuesta[clave].id +
                ')"><i data-feather="trash-2"></i></button>';
        } else {
            detDepBorrar = "";
        }

        if (auxDspLeer == "1") {
            detDepLeer =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerComunas(' +
                respuesta[clave].id +
                ')"><i data-feather="clipboard"></i> </button>';
        } else {
            detDepLeer = "";
        }

        if (auxDspActualizar == "1") {
            detDepActualizar =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActComunas(' +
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
                respuesta[clave].region,
                auxstatus,
                respuesta[clave].fecha,
                detDepLeer + detDepActualizar + detDepBorrar,
            ])
            .draw(false);
    }
    feather.replace();
}

function btnActComunas(id) {
    window.location = "comunas-update-" + id;
}
function btnverComunas(id) {
    window.location = "comunas-read-" + id;
}
function btnNuevoComunas() {
    window.location = "comunas-create";
}

function grabarNuevoComunas() {
    region = $("#region").val();
    nombre = $("#nombre").val();
    codigo = $("#codigo").val();

    auxValidacion = "";
    auxValidacion = auxValidacion + validar_espacio(nombre, "nombre", "nombre");

    if (auxValidacion != "") {
        return;
    }

    matriz = new Array(1);
    matriz[0] = "nuevoComunas";
    matriz[1] = "region";
    matriz[2] = region;
    matriz[3] = "nombre";
    matriz[4] = nombre;
    matriz[5] = "codigo";
    matriz[6] = codigo;

    respuesta = callAjax(matriz, "app/ajax/comunas.ajax.php");

    console.log(respuesta);
    id = respuesta.detalle[0].id;
    if (respuesta["status"] == "200") {
        console.log("id => " + id);

        window.location = "comunas-update-" + id;
    } else {
        console.log("llegando desde crear, error");
        alert("Codigo ya existe en la BD");
    }
}

function grabarActComunas() {
    region = $("#region").val();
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
    matriz[0] = "actComunas";
    matriz[1] = "region";
    matriz[2] = region;
    matriz[3] = "nombre";
    matriz[4] = nombre;
    matriz[5] = "codigo";
    matriz[6] = codigo;
    matriz[7] = "estado";
    matriz[8] = estado;
    matriz[9] = "id";
    matriz[10] = id;

    respuesta = callAjax(matriz, "app/ajax/comunas.ajax.php");

    titulo = "comunas";
    mensaje = "Ha sido Actualizado Con Exito";
    carga = "base";

    mnsActOk(titulo, mensaje, carga);
}

function btnEliComunas(id) {
    titulo = "Eliminar";
    mensaje = "¿Eliminar ?";
    carga = "eliminarcomunas";
    modalEliminar(titulo, mensaje, carga, id);
}

function eliminarcomunas(id) {
    matriz = new Array(1);
    matriz[0] = "eliminarcomunas";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/comunas.ajax.php");

    window.location = "comunas";
}
