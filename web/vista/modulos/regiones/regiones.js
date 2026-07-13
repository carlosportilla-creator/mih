function cargaRegionesInicio() {
    matriz = new Array(1);
    matriz[0] = "obtpaisesselect";
    $("#pais").empty;
    respuesta = callAjaxSelect(matriz, "app/ajax/paises.ajax.php");
    $("#pais").append(respuesta);
}
function cargaUpdRegiones() {
    matriz = new Array(1);
    matriz[0] = "obtpaisesselect";
    $("#pais").empty;
    respuesta = callAjaxSelect(matriz, "app/ajax/paises.ajax.php");
    $("#pais").append(respuesta);

    indice = $("#indice").val();

    matriz = new Array(1);
    matriz[0] = "obtRegionesdet";
    matriz[1] = "id";
    matriz[2] = indice;

    respuesta = callAjax(matriz, "app/ajax/regiones.ajax.php");

    $("#iso").val(respuesta["detalle"][0].iso);
    $("#nombre").val(respuesta["detalle"][0].nombre);
    $("#codigo").val(respuesta["detalle"][0].codigo);
    $("#pais").val(respuesta["detalle"][0].pais);
    $("#fec1").html("Created At: " + respuesta["detalle"][0].fecha);
    $("#fec2").html("Updated At: " + respuesta["detalle"][0].fechamodificacion);

    if (respuesta["detalle"][0].estado == "1") {
        $("#inlineRadio1").prop("checked", true);
    }
    if (respuesta["detalle"][0].estado == "0") {
        $("#inlineRadio2").prop("checked", true);
    }
}

function cargaRegiones() {
    let tabladsp = initDataTable("#tablaDetalle");
    matriz = new Array(1);
    matriz[0] = "obtregiones";
    respuesta = callAjax(matriz, "app/ajax/regiones.ajax.php");

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepBorrar =
            '<button class="btn btn-datatable btn-icon " type="button" onclick="btnEliRegiones(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-delete"></i></button>';
        detDepLeer =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerRegiones(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-eye"></i></i></button>';
        detDepActualizar =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActRegiones(' +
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
                ' <button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliRegiones(' +
                respuesta[clave].id +
                ')"><i data-feather="trash-2"></i></button>';
        } else {
            detDepBorrar = "";
        }

        if (auxDspLeer == "1") {
            detDepLeer =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerRegiones(' +
                respuesta[clave].id +
                ')"><i data-feather="clipboard"></i> </button>';
        } else {
            detDepLeer = "";
        }

        if (auxDspActualizar == "1") {
            detDepActualizar =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActRegiones(' +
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

function btnActRegiones(id) {
    window.location = "regiones-update-" + id;
}
function btnverRegiones(id) {
    window.location = "regiones-read-" + id;
}
function btnNuevoRegiones() {
    window.location = "regiones-create";
}

function grabarNuevoRegiones() {
    iso = $("#iso").val();
    nombre = $("#nombre").val();
    codigo = $("#codigo").val();
    pais = $("#pais").val();

    auxValidacion = "";
    auxValidacion = auxValidacion + validar_espacio(nombre, "nombre", "nombre");

    if (auxValidacion != "") {
        return;
    }

    matriz = new Array(1);
    matriz[0] = "nuevoRegiones";
    matriz[1] = "iso";
    matriz[2] = iso;
    matriz[3] = "nombre";
    matriz[4] = nombre;
    matriz[5] = "codigo";
    matriz[6] = codigo;
    matriz[7] = "pais";
    matriz[8] = pais;

    respuesta = callAjax(matriz, "app/ajax/regiones.ajax.php");

    console.log(respuesta);
    id = respuesta.detalle[0].id;
    if (respuesta["status"] == "200") {
        console.log("id => " + id);

        window.location = "regiones-update-" + id;
    } else {
        console.log("llegando desde crear, error");
        alert("Codigo ya existe en la BD");
    }
}

function grabarActRegiones() {
    iso = $("#iso").val();
    nombre = $("#nombre").val();
    codigo = $("#codigo").val();
    pais = $("#pais").val();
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
    matriz[0] = "actRegiones";
    matriz[1] = "iso";
    matriz[2] = iso;
    matriz[3] = "nombre";
    matriz[4] = nombre;
    matriz[5] = "codigo";
    matriz[6] = codigo;
    matriz[7] = "estado";
    matriz[8] = estado;
    matriz[9] = "id";
    matriz[10] = id;
    matriz[11] = "pais";
    matriz[12] = pais;

    respuesta = callAjax(matriz, "app/ajax/regiones.ajax.php");

    titulo = "regiones";
    mensaje = "Ha sido Actualizado Con Exito";
    carga = "base";

    mnsActOk(titulo, mensaje, carga);
}

function btnEliRegiones(id) {
    titulo = "Eliminar";
    mensaje = "¿Eliminar ?";
    carga = "eliminarregiones";
    modalEliminar(titulo, mensaje, carga, id);
}

function eliminarregiones(id) {
    matriz = new Array(1);
    matriz[0] = "eliminarregiones";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/regiones.ajax.php");

    window.location = "regiones";
}
