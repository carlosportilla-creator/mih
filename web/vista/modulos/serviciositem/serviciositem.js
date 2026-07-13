function cargaServiciositemcreate() {
    respuesta = callAjaxSelect("obtservicioscategoriaselect", "app/ajax/servicioscategoria.ajax.php" );
    $("#categoria").prepend(respuesta);

    respuesta = callAjaxSelect("puertoschile", "app/ajax/puertos.ajax.php" );
    $("#puerto").prepend(respuesta);

    respuesta = callAjaxSelect("obtmonedasselect", "app/ajax/monedas.ajax.php" );
    $("#moneda").prepend(respuesta);

    

 
}

function actsubcategoria() {
    $("#subcategoria").empty();
    id = $("#categoria").val();

    matriz = new Array(1);
    matriz[0] = "obtsubcatsel";
    matriz[1] = "id";
    matriz[2] = id;
    respuesta = callAjaxSelectID(
        matriz,
        "app/ajax/serviciossubcategoria.ajax.php"
    );
    $("#subcategoria").prepend(respuesta);

    // respuesta = callAjaxSelect("obtservicioscategoriaselect","app/ajax/servicioscategoria.ajax.php" );
    //  $("#subcategoria").prepend(respuesta);
}

function cargaUpdServiciositem() {

    respuesta1 = callAjaxSelect("puertoschile", "app/ajax/puertos.ajax.php" );
    $("#puerto").prepend(respuesta1);

    respuesta2 = callAjaxSelect("obtmonedasselect", "app/ajax/monedas.ajax.php" );
    $("#moneda").prepend(respuesta2);

    respuesta = callAjaxSelect("obtservicioscategoriaselect","app/ajax/servicioscategoria.ajax.php" );
    $("#categoria").prepend(respuesta);

    indice = $("#indice").val();

    matriz = new Array(1);
    matriz[0] = "obtServiciositemdet";
    matriz[1] = "id";
    matriz[2] = indice;

    respuesta = callAjax(matriz, "app/ajax/serviciositem.ajax.php");
    $("#categoria").val(respuesta["detalle"][0].categoria);
    matriz = new Array(1);
    matriz[0] = "obtsubcatsel";
    matriz[1] = "id";
    matriz[2] = respuesta["detalle"][0].categoria;
    respuesta2 = callAjaxSelectID(
        matriz,
        "app/ajax/serviciossubcategoria.ajax.php"
    );
    $("#subcategoria").prepend(respuesta2);

    $("#nombre").val(respuesta["detalle"][0].item);
    $("#precio").val(respuesta["detalle"][0].precio);

    $("#subcategoria").val(respuesta["detalle"][0].subcategoria);

    $("#subcategoria").val(respuesta["detalle"][0].subcategoria);

     $("#puerto").val(respuesta["detalle"][0].puerto);
     $("#moneda").val(respuesta["detalle"][0].moneda);


    $("#fec1").html("Created At: " + respuesta["detalle"][0].fecha);
    $("#fec2").html("Updated At: " + respuesta["detalle"][0].fechamodificacion);

    if (respuesta["detalle"][0].estado == "1") {
        $("#inlineRadio1").prop("checked", true);
    }
    if (respuesta["detalle"][0].estado == "0") {
        $("#inlineRadio2").prop("checked", true);
    }
}

function cargaServiciositem() {
    let tabladsp = initDataTable("#tablaDetalle");
    matriz = new Array(1);
    matriz[0] = "obtserviciositem";
    respuesta = callAjax(matriz, "app/ajax/serviciositem.ajax.php");

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepBorrar =
            '<button class="btn btn-datatable btn-icon " type="button" onclick="btnEliServiciositem(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-delete"></i></button>';
        detDepLeer =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerServiciositem(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-eye"></i></i></button>';
        detDepActualizar =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActServiciositem(' +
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
                ' <button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliServiciositem(' +
                respuesta[clave].id +
                ')"><i data-feather="trash-2"></i></button>';
        } else {
            detDepBorrar = "";
        }

        if (auxDspLeer == "1") {
            detDepLeer =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerServiciositem(' +
                respuesta[clave].id +
                ')"><i data-feather="clipboard"></i> </button>';
        } else {
            detDepLeer = "";
        }

        if (auxDspActualizar == "1") {
            detDepActualizar =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActServiciositem(' +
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
                respuesta[clave].subcategoria,
                respuesta[clave].categoria,
                respuesta[clave].precio,
                auxstatus,
                respuesta[clave].fecha,
                detDepLeer + detDepActualizar + detDepBorrar,
            ])
            .draw(false);
    }
    feather.replace();
}

function btnActServiciositem(id) {
    window.location = "serviciositem-update-" + id;
}
function btnverServiciositem(id) {
    window.location = "serviciositem-read-" + id;
}
function btnNuevoServiciositem() {
    window.location = "serviciositem-create";
}

function grabarNuevoServiciositem() {
    nombre = $("#nombre").val();
    categoria = $("#categoria").val();
    subcategoria = $("#subcategoria").val();
    precio = $("#precio").val();
    puerto = $("#puerto").val();
    moneda = $("#moneda").val();

    auxValidacion = "";
    auxValidacion = auxValidacion + validar_espacio(nombre, "nombre", "nombre");
    auxValidacion = auxValidacion + validar_espacio(precio, "precio", "precio");
    auxValidacion = auxValidacion + validar_select(categoria, "categoria", "categoria");
    auxValidacion = auxValidacion + validar_select(subcategoria, "subcategoria", "subcategoria");

    if (auxValidacion != "") {
        return;
    }

    matriz = new Array(1);
    matriz[0] = "nuevoServiciositem";
    matriz[1] = "nombre";
    matriz[2] = nombre;
    matriz[3] = "categoria";
    matriz[4] = categoria;
    matriz[5] = "subcategoria";
    matriz[6] = subcategoria;
    matriz[7] = "precio";
    matriz[8] = precio;
    matriz[9] = "puerto";
    matriz[10] = puerto;
    matriz[11] = "moneda";
    matriz[12] = moneda;

    respuesta = callAjax(matriz, "app/ajax/serviciositem.ajax.php");

    console.log(respuesta);
    id = respuesta.detalle[0].id;
    if (respuesta["status"] == "200") {
        console.log("id => " + id);

        window.location = "serviciositem-update-" + id;
    } else {
        console.log("llegando desde crear, error");
        alert("Codigo ya existe en la BD");
    }
}

function grabarActServiciositem() {
    nombre = $("#nombre").val();
    precio = $("#precio").val();
    categoria = $("#categoria").val();
    subcategoria = $("#subcategoria").val();
    id = $("#indice").val();

    puerto = $("#puerto").val();
    moneda = $("#moneda").val();

    val1 = $("#inlineRadio1").prop("checked");
    val2 = $("#inlineRadio2").prop("checked");

    if ($("#inlineRadio1").prop("checked")) {
        estado = "1";
    } else {
        estado = "0";
    }

    auxValidacion = "";
    auxValidacion = auxValidacion + validar_espacio(nombre, "nombre", "nombre");
    auxValidacion = auxValidacion + validar_espacio(precio, "precio", "precio");
    auxValidacion = auxValidacion + validar_select(categoria, "categoria", "categoria");
    auxValidacion = auxValidacion + validar_select(subcategoria, "subcategoria", "subcategoria");

    if (auxValidacion != "") {  return;  }

    matriz = new Array(1);
    matriz[0] = "actServiciositem";
    matriz[1] = "nombre";
    matriz[2] = nombre;
    matriz[3] = "categoria";
    matriz[4] = categoria;
    matriz[5] = "subcategoria";
    matriz[6] = subcategoria;
    matriz[7] = "estado";
    matriz[8] = estado;
    matriz[9] = "id";
    matriz[10] = id;
    matriz[11] = "precio";
    matriz[12] = precio;
    matriz[13] = "puerto";
    matriz[14] = puerto;
    matriz[15] = "moneda";
    matriz[16] = moneda;

    respuesta = callAjax(matriz, "app/ajax/serviciositem.ajax.php");
    /*
    titulo = "serviciositem";
    mensaje = "Ha sido Actualizado Con Exito";
    carga = "base";

    mnsActOk(titulo, mensaje, carga);
    */
}

function btnEliServiciositem(id) {
    titulo = "Eliminar";
    mensaje = "¿Eliminar ?";
    carga = "eliminarserviciositem";
    modalEliminar(titulo, mensaje, carga, id);
}

function eliminarserviciositem(id) {
    matriz = new Array(1);
    matriz[0] = "eliminarserviciositem";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/serviciositem.ajax.php");

    window.location = "serviciositem";
}
