function cargaCertificacion() {
    document.getElementById("loadingScreen").style.display = "block";

    let tabladsp = initDataTable("#tablaDetalle");
    matriz = new Array(1);
    matriz[0] = "obtcertificacion";
    respuesta = callAjax(matriz, "app/ajax/certificacion.ajax.php");

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepBorrar =
            '<button class="btn btn-datatable btn-icon " type="button" onclick="btnEliCertificacion(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-delete"></i></button>';
        detDepLeer =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerCertificacion(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-eye"></i></i></button>';
        detDepActualizar =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActCertificacion(' +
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
                ' <button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliCertificacion(' +
                respuesta[clave].id +
                ')"><i data-feather="trash-2"></i></button>';
        } else {
            detDepBorrar = "";
        }

        if (auxDspLeer == "1") {
            detDepLeer =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerCertificacion(' +
                respuesta[clave].id +
                ')"><i data-feather="clipboard"></i> </button>';
        } else {
            detDepLeer = "";
        }

        if (auxDspActualizar == "1") {
            detDepActualizar =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActCertificacion(' +
                respuesta[clave].id +
                ')"><i data-feather="edit"></i> </button>';
            detDepLeer = "";
        } else {
            detDepActualizar = "-";
        }

        tabladsp.row
            .add([
                respuesta[clave].ot,
                respuesta[clave].nombrepuerto,
                respuesta[clave].nombrenave,
                respuesta[clave].fechamodificacion,
                detDepLeer + detDepActualizar,
            ])
            .draw(false);
    }
    feather.replace();

    document.getElementById("loadingScreen").style.display = "none";
}

function btnActCertificacion(id) {
    window.location = "certificacion-detalle-" + id;
}

function cargaCertificacionDetalle() {
    document.getElementById("loadingScreen").style.display = "block";

    indice = $("#indice").val();

    let tabladsp = initDataTable("#tablaDetalle");
    matriz = new Array(1);

    matriz[0] = "obtcertificaciondetalle";
    matriz[1] = "ot";
    matriz[2] = indice;
    respuesta = callAjax(matriz, "app/ajax/certificacion.ajax.php");

    console.log(respuesta);

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepActualizar =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActCertificacionDetalle(' +
            respuesta[clave].vb +
            ')"><i data-feather="edit"></i></button>';

        tabladsp.row
            .add([
                respuesta[clave].ot,
                respuesta[clave].cliente || "N/A",
                respuesta[clave].aduanadespacho +
                    "-" +
                    respuesta[clave].aduanadv,
                respuesta[clave].serie,
                respuesta[clave].glosa,
                respuesta[clave].fechavb,
                detDepActualizar,
            ])
            .draw(false);
    }
    feather.replace();
    document.getElementById("loadingScreen").style.display = "none";
}

function btnActCertificacionDetalle(id) {
    window.location = "certificacion-update-" + id;
}

function cargaUpdCertificacion() {
    document.getElementById("loadingScreen").style.display = "block";

    indice = $("#indice").val();

    matriz = new Array(1);
    matriz[0] = "obtCertificaciondet";
    matriz[1] = "id";
    matriz[2] = indice;

    respuesta = callAjax(matriz, "app/ajax/certificacion.ajax.php");

    aux = respuesta["detalle"][0].glosa;
    //   $("#tipo option[value='"+aux+"']").attr("selected", true);
    $("#tipo").val(respuesta["detalle"][0].codigo);
    $("#fecha").val(respuesta["detalle"][0].fechavb);
    $("#serie").val(respuesta["detalle"][0].serie);

    $("#emision").val(respuesta["detalle"][0].emision);

    $("#linkurl").attr(
        "href",
        "certificacion-detalle-" + respuesta["detalle"][0].ot
    );
    $("#dus").val(
        respuesta["detalle"][0].aduanadespacho +
            "-" +
            respuesta["detalle"][0].aduanadv
    );

    $("#exportador").val(respuesta["detalle"][0].exportador);
    $("#embarque").val(respuesta["detalle"][0].embarque);
    $("#destino").val(respuesta["detalle"][0].destino);
    $("#notas").val(respuesta["detalle"][0].notas);
    auxitem = respuesta["detalle"][0].item;

    // despliegue select segun tipo de certificado
    resp = acttipo();

    $("#item").val(auxitem);

    document.getElementById("loadingScreen").style.display = "none";
}
function acttipo() {
    sw = 0;
    tipo = $("#tipo").val();
    // SAG
    if (tipo == "1") {
        $("#item").show();
        matriz = new Array(1);
        matriz[0] = "obtserviciositemdetselect";
        matriz[1] = "id";
        matriz[2] = "7";
        respuesta = callAjaxSelectID(matriz, "app/ajax/serviciositem.ajax.php");
        $("#item").html(respuesta);
        sw = 1;
    }
    // Certtifica de Origen
    if (tipo == "30") {
        $("#item").show();
        matriz = new Array(1);
        matriz[0] = "obtserviciositemdetselect";
        matriz[1] = "id";
        matriz[2] = "6";
        respuesta = callAjaxSelectID(matriz, "app/ajax/serviciositem.ajax.php");
        $("#item").html(respuesta);
        sw = 1;
    }

    if (sw == 0) {
        $("#item").hide();
    }

    return "ok";
}
function grabarActCertificacion() {
    document.getElementById("loadingScreen").style.display = "block";
    tipo = $("#tipo").find(":selected").text();
    tipocodigo = $("#tipo").val();
    fecha = $("#fecha").val();
    serie = $("#serie").val();
    emision = $("#emision").val();
    item = $("#item").val();
    notas = $("#notas").val();
    id = $("#indice").val();

    auxValidacion = "";
    auxValidacion = auxValidacion + validar_espacio(serie, "serie", "serie");
    auxValidacion = auxValidacion + validar_espacio(fecha, "fecha", "fecha");
    auxValidacion =
        auxValidacion + validar_select(tipocodigo, "tipocodigo", "tipocodigo");
    auxValidacion =
        auxValidacion + validar_select(emision, "emision", "emision");
    auxValidacion = auxValidacion + validar_select(item, "item", "item");

    if (auxValidacion != "") {
        document.getElementById("loadingScreen").style.display = "none";
        return;
    }

    matriz = new Array(1);
    matriz[0] = "actCertificacion";
    matriz[1] = "tipo";
    matriz[2] = tipo;
    matriz[3] = "fecha";
    matriz[4] = fecha;
    matriz[5] = "serie";
    matriz[6] = serie;
    matriz[7] = "id";
    matriz[8] = id;
    matriz[9] = "tipocodigo";
    matriz[10] = tipocodigo;
    matriz[11] = "emision";
    matriz[12] = emision;
    matriz[13] = "item";
    matriz[14] = item;
    matriz[15] = "notas";
    matriz[16] = notas;

    respuesta = callAjax(matriz, "app/ajax/certificacion.ajax.php");
    document.getElementById("loadingScreen").style.display = "none";
    titulo = "certificacion";
    mensaje = "Ha sido Actualizado Con Exito";
    carga = "base";

    mnsActOk(titulo, mensaje, carga);
}

function btnNuevoCertificacion(id) {
    window.location = "certificacion-create-" + id;
}

function cargaCertificadosInicio() {
    document.getElementById("loadingScreen").style.display = "block";

    $("#dus").empty();
    id = $("#indice").val();

    matriz = new Array(1);
    matriz[0] = "obtcertificaciondusselect";
    matriz[1] = "ot";
    matriz[2] = id;
    respuesta = callAjaxSelectID(matriz, "app/ajax/certificacion.ajax.php");

    $("#dus").html(respuesta);

    document.getElementById("loadingScreen").style.display = "none";
}

function actDus() {
    id = $("#dus").val();

    matriz = new Array(1);
    matriz[0] = "obtcertificaciondetnueva";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/certificacion.ajax.php");

    $("#exportador").val(respuesta["detalle"][0].exportador);
    $("#embarque").val(respuesta["detalle"][0].embarque);
    $("#destino").val(respuesta["detalle"][0].destino);
}

function grabarnuevocertificados() {
    document.getElementById("loadingScreen").style.display = "block";

    tipo = $("#tipo").find(":selected").text();
    tipocodigo = $("#tipo").val();
    dus = $("#dus").val();
    fecha = $("#fecha").val();
    serie = $("#serie").val();
    emision = $("#emision").val();
    item = $("#item").val();
    notas = $("#notas").val();

    auxValidacion = "";
    auxValidacion = auxValidacion + validar_espacio(fecha, "fecha", "fecha");
    auxValidacion = auxValidacion + validar_espacio(serie, "serie", "serie");

    auxValidacion =
        auxValidacion + validar_select(tipocodigo, "tipocodigo", "tipocodigo");
    auxValidacion = auxValidacion + validar_select(dus, "dus", "dus");

    auxValidacion =
        auxValidacion + validar_select(emision, "emision", "emision");
    auxValidacion = auxValidacion + validar_select(item, "item", "item");

    if (auxValidacion != "") {
        document.getElementById("loadingScreen").style.display = "none";
        return;
    }

    matriz = new Array(1);
    matriz[0] = "nuevoCertificacion";
    matriz[1] = "tipo";
    matriz[2] = tipo;
    matriz[3] = "dus";
    matriz[4] = dus;
    matriz[5] = "fecha";
    matriz[6] = fecha;
    matriz[7] = "serie";
    matriz[8] = serie;
    matriz[9] = "tipocodigo";
    matriz[10] = tipocodigo;
    matriz[11] = "emision";
    matriz[12] = emision;
    matriz[13] = "item";
    matriz[14] = item;
    matriz[15] = "notas";
    matriz[16] = notas;

    respuesta = callAjax(matriz, "app/ajax/certificacion.ajax.php");

    id = respuesta.detalle[0].id;
    if (respuesta["status"] == "200") {
        console.log("id => " + id);
        window.location = "certificacion-update-" + id;
    } else {
        document.getElementById("loadingScreen").style.display = "none";
        console.log("llegando desde crear, error");
        alert("Codigo ya existe en la BD");
    }
}
