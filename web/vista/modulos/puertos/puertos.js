// DEPRECATED: Reemplazado por Arquitectura V2
function cargaDetPuertos() {
    matriz = new Array(1);
    matriz[0] = "obtpaisesselect";
    $("#pais").empty;
    respuesta = callAjaxSelect(matriz, "app/ajax/paises.ajax.php");
    $("#pais").append(respuesta);
}

function cargaUpdPuertos() {
    indice = $("#indice").val();

    matriz = new Array(1);
    matriz[0] = "obtpaisesselect";

    respuesta = callAjaxSelect(matriz, "app/ajax/paises.ajax.php");

    $("#pais").html(respuesta);

    matriz = new Array(1);
    matriz[0] = "obtPuertosdet";
    matriz[1] = "id";
    matriz[2] = indice;

    respuesta = callAjax(matriz, "app/ajax/puertos.ajax.php");

    $("#pais").val(respuesta["detalle"][0].pais);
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

function cargaPuertos() {
    let tabladsp = initDataTable("#tablaPuertos");
    matriz = new Array(1);
    matriz[0] = "obtpuertos";
    respuesta = callAjax(matriz, "app/ajax/puertos.ajax.php");

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepBorrar =
            '<button class="btn btn-datatable btn-icon " type="button" onclick="btnEliPuertos(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-delete"></i></button>';
        detDepLeer =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerPuertos(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-eye"></i></i></button>';
        detDepActualizar =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActPuertos(' +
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
                ' <button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliPuertos(' +
                respuesta[clave].id +
                ')"><i data-feather="trash-2"></i></button>';
        } else {
            detDepBorrar = "";
        }

        if (auxDspLeer == "1") {
            detDepLeer =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerPuertos(' +
                respuesta[clave].id +
                ')"><i data-feather="clipboard"></i> </button>';
        } else {
            detDepLeer = "";
        }

        if (auxDspActualizar == "1") {
            detDepActualizar =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActPuertos(' +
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
                respuesta[clave].pais, // nombre del pais
                auxstatus,
                respuesta[clave].fecha,
                detDepLeer + detDepActualizar + detDepBorrar,
            ])
            .draw(false);
    }
    feather.replace();
}

function btnActPuertos(id) {
    window.location = "puertos-update-" + id;
}
function btnverPuertos(id) {
    window.location = "puertos-read-" + id;
}
function btnNuevoPuertos() {
    window.location = "puertos-create";
}

function grabarNuevoPuertos() {
    pais = $("#pais").val();
    nombre = $("#nombre").val();
    codigo = $("#codigo").val();

    auxValidacion = "";
    auxValidacion = auxValidacion + validar_espacio(nombre, "nombre", "nombre");

    if (auxValidacion != "") {
        return;
    }

    matriz = new Array(1);
    matriz[0] = "nuevoPuertos";
    matriz[1] = "pais";
    matriz[2] = pais;
    matriz[3] = "nombre";
    matriz[4] = nombre;
    matriz[5] = "codigo";
    matriz[6] = codigo;

    respuesta = callAjax(matriz, "app/ajax/puertos.ajax.php");

    console.log(respuesta);
    id = respuesta.detalle[0].id;
    if (respuesta["status"] == "200") {
        console.log("id => " + id);

        window.location = "puertos-update-" + id;
    } else {
        console.log("llegando desde crear, error");
        alert("Codigo ya existe en la BD");
    }
}

function grabarActPuertos() {
    pais = $("#pais").val();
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
    auxValidacion = auxValidacion + validar_espacio(codigo, "codigo", "codigo");
    auxValidacion = auxValidacion + validar_select(pais, "pais", "pais");

    if (auxValidacion != "") {
        return;
    }

    matriz = new Array(1);
    matriz[0] = "actPuertos";
    matriz[1] = "pais";
    matriz[2] = pais;
    matriz[3] = "nombre";
    matriz[4] = nombre;
    matriz[5] = "codigo";
    matriz[6] = codigo;
    matriz[7] = "estado";
    matriz[8] = estado;
    matriz[9] = "id";
    matriz[10] = id;

    respuesta = callAjax(matriz, "app/ajax/puertos.ajax.php");

    titulo = "puertos";
    mensaje = "Ha sido Actualizado Con Exito";
    carga = "base";

    mnsActOk(titulo, mensaje, carga);
}

function btnEliPuertos(id) {
    titulo = "Eliminar";
    mensaje = "¿Eliminar ?";
    carga = "eliminarpuertos";
    modalEliminar(titulo, mensaje, carga, id);
}

function eliminarpuertos(id) {
    matriz = new Array(1);
    matriz[0] = "eliminarpuertos";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/puertos.ajax.php");

    window.location = "puertos";
}
