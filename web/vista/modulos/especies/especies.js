function cargaDetEspecies() {
    console.log("carga detalle especies");

    matriz = new Array(1);
    matriz[0] = "obtunidadmedidaselect";
    $("#unidadmedida").empty;
    respuesta = callAjaxSelect(matriz, "app/ajax/unidadmedida.ajax.php");
    $("#unidadmedida").append(respuesta);

    $("#tipo").empty();
    matriz = new Array(1);
    matriz[0] = "obttipoespecieselect";
    respuesta = callAjaxSelect(matriz, "app/ajax/tipoespecie.ajax.php");
    $("#tipo").append(respuesta);
}

function cargaUpdEspecies() {
    indice = $("#indice").val();

    matriz = new Array(1);
    matriz[0] = "obtEspeciesdet";
    matriz[1] = "id";
    matriz[2] = indice;

    respuesta = callAjax(matriz, "app/ajax/especies.ajax.php");

    $("#tratamientovino").val(respuesta["detalle"][0].tratamientovino);
    $("#tipo").val(respuesta["detalle"][0].tipo);
    $("#carozo").val(respuesta["detalle"][0].carozo);
    $("#unidadmedida").val(respuesta["detalle"][0].unidadmedida);
    $("#nombrecientifico").val(respuesta["detalle"][0].nombrecientifico);
    $("#descripcioningles").val(respuesta["detalle"][0].descripcioningles);
    $("#descripcion").val(respuesta["detalle"][0].descripcion);
    $("#codigoarancel").val(respuesta["detalle"][0].codigoarancel);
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

function cargaEspecies() {
    let tabladsp = initDataTable("#tablaDetalle");
    matriz = new Array(1);
    matriz[0] = "obtespecies";
    respuesta = callAjax(matriz, "app/ajax/especies.ajax.php");

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepBorrar =
            '<button class="btn btn-datatable btn-icon " type="button" onclick="btnEliEspecies(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-delete"></i></button>';
        detDepLeer =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerEspecies(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-eye"></i></i></button>';
        detDepActualizar =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActEspecies(' +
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
                ' <button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliEspecies(' +
                respuesta[clave].id +
                ')"><i data-feather="trash-2"></i></button>';
        } else {
            detDepBorrar = "";
        }

        if (auxDspLeer == "1") {
            detDepLeer =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerEspecies(' +
                respuesta[clave].id +
                ')"><i data-feather="clipboard"></i> </button>';
        } else {
            detDepLeer = "";
        }

        if (auxDspActualizar == "1") {
            detDepActualizar =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActEspecies(' +
                respuesta[clave].id +
                ')"><i data-feather="edit"></i> </button>';
            detDepLeer = "";
        } else {
            detDepActualizar = "-";
        }

        tabladsp.row
            .add([
                respuesta[clave].id,
                respuesta[clave].descripcion,
                respuesta[clave].codigoarancel,
                respuesta[clave].nombreum,
                respuesta[clave].nombretipo,
                auxstatus,
                respuesta[clave].fecha,
                detDepLeer + detDepActualizar + detDepBorrar,
            ])
            .draw(false);
    }
    feather.replace();
}

function btnActEspecies(id) {
    window.location = "especies-update-" + id;
}
function btnverEspecies(id) {
    window.location = "especies-read-" + id;
}
function btnNuevoEspecies() {
    window.location = "especies-create";
}

function grabarNuevoEspecies() {
    tratamientovino = "0";
    tipo = $("#tipo").val();
    carozo = "0";
    unidadmedida = $("#unidadmedida").val();
    nombrecientifico = $("#nombrecientifico").val();
    descripcioningles = $("#descripcioningles").val();
    descripcion = $("#descripcion").val();
    codigoarancel = $("#codigoarancel").val();
    nombre = "0";
    codigo = "0";

    auxValidacion = "";
    //  auxValidacion = auxValidacion + validar_espacio(tratamientovino, "tratamientovino", "tratamientovino");
    // auxValidacion = auxValidacion + validar_espacio(tipo, "ttipo", "tipo");
    //auxValidacion = auxValidacion + validar_espacio(carozo, "carozo", "carozo");

    if (auxValidacion != "") {
        return;
    }

    matriz = new Array(1);
    matriz[0] = "nuevoEspecies";
    matriz[1] = "tratamientovino";
    matriz[2] = tratamientovino;
    matriz[3] = "tipo";
    matriz[4] = tipo;
    matriz[5] = "carozo";
    matriz[6] = carozo;
    matriz[7] = "unidadmedida";
    matriz[8] = unidadmedida;
    matriz[9] = "nombrecientifico";
    matriz[10] = nombrecientifico;
    matriz[11] = "descripcioningles";
    matriz[12] = descripcioningles;
    matriz[13] = "descripcion";
    matriz[14] = descripcion;
    matriz[15] = "codigoarancel";
    matriz[16] = codigoarancel;
    matriz[17] = "nombre";
    matriz[18] = nombre;
    matriz[19] = "codigo";
    matriz[20] = codigo;

    respuesta = callAjax(matriz, "app/ajax/especies.ajax.php");

    console.log(respuesta);
    id = respuesta.detalle[0].id;
    if (respuesta["status"] == "200") {
        console.log("id => " + id);

        window.location = "especies-update-" + id;
    } else {
        console.log("llegando desde crear, error");
        alert("Codigo ya existe en la BD");
    }
}

function grabarActEspecies() {
    nombrecientifico = $("#nombrecientifico").val();
    descripcioningles = $("#descripcioningles").val();
    descripcion = $("#descripcion").val();
    codigoarancel = $("#codigoarancel").val();
    tipo = $("#tipo").val();
    unidadmedida = $("#unidadmedida").val();

    id = $("#indice").val();

    //campos a eliminar
    tratamientovino = "0";
    carozo = "0";
    nombre = "0";
    codigo = "0";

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
    matriz[0] = "actEspecies";
    matriz[1] = "tratamientovino";
    matriz[2] = tratamientovino;
    matriz[3] = "tipo";
    matriz[4] = tipo;
    matriz[5] = "carozo";
    matriz[6] = carozo;
    matriz[7] = "unidadmedida";
    matriz[8] = unidadmedida;
    matriz[9] = "nombrecientifico";
    matriz[10] = nombrecientifico;
    matriz[11] = "descripcioningles";
    matriz[12] = descripcioningles;
    matriz[13] = "descripcion";
    matriz[14] = descripcion;
    matriz[15] = "codigoarancel";
    matriz[16] = codigoarancel;
    matriz[17] = "nombre";
    matriz[18] = nombre;
    matriz[19] = "codigo";
    matriz[20] = codigo;
    matriz[21] = "estado";
    matriz[22] = estado;
    matriz[23] = "id";
    matriz[24] = id;

    respuesta = callAjax(matriz, "app/ajax/especies.ajax.php");

    titulo = "especies";
    mensaje = "Ha sido Actualizado Con Exito";
    carga = "base";

    mnsActOk(titulo, mensaje, carga);
}

function btnEliEspecies(id) {
    titulo = "Eliminar";
    mensaje = "¿Eliminar ?";
    carga = "eliminarespecies";
    modalEliminar(titulo, mensaje, carga, id);
}

function eliminarespecies(id) {
    matriz = new Array(1);
    matriz[0] = "eliminarespecies";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/especies.ajax.php");

    window.location = "especies";
}
