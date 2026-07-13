/**
* - 21-07-2025 URL ARROJA ARROR AL CARGAR SE CAMBIA POR ESTE NOMBRE ERROR FUE EN =>SOLICITUDESDEPAGO<=   SE CAMBIA A SOLICITUDESPAGO  
**/

/**
* Función para gestionar la navegación entre diferentes paneles en la interfaz.
*
* @param {string|null} opc - El número del panel para mostrar como un string.
*/
function toggleNavPanelInstructivo(opc) {
    // Los ID de los elementos que representan los paneles.
    // HOLA
    var navs = [
        "#nav1",
        "#nav2",
    ];

    // Los ID de los elementos que representan los enlaces de navegación.
    var ps = [
        "#p1",
        "#p2",
    ];

    // Obtén la opción seleccionada desde el almacenamiento local (si existe).
    var storedOpc = localStorage.getItem("selectedOpc");

    // Si no se pasa una opción o no existe ninguna en localStorage, usa "1" por defecto.
    opc = opc || storedOpc || "1";

    // Si opc no es un valor numérico válido o está fuera de los límites, se asigna "1" por defecto.
    if (isNaN(opc) || parseInt(opc) < 1 || parseInt(opc) > navs.length) {
        opc = "1";
    }

    // Itera sobre todos los paneles y enlaces de navegación.
    for (var i = 0; i < navs.length; i++) {
        // Si la opción seleccionada corresponde a este índice, muestra el panel y marca el enlace como activo.
        if ((i + 1).toString() === opc) {
            $(navs[i]).show();
            $(ps[i]).addClass("active");
        } else {
            // Si la opción seleccionada no corresponde a este índice, oculta el panel y marca el enlace como inactivo.
            $(navs[i]).hide();
            $(ps[i]).removeClass("active");
        }
    }

    // Guarda la opción seleccionada en el almacenamiento local para mantener la selección entre recargas de página.
    localStorage.setItem("selectedOpc", opc);

    // Acción específica para el panel 8 (puedes eliminar esto si no es relevante).
    if (opc === "8") {
        actTotalesCal();
    }
}

// Llama a la función al cargar la página con la opción almacenada o por defecto.
document.addEventListener("DOMContentLoaded", function () { toggleNavPanelInstructivo(null); });

function agregarAdjunto() {
    $("#modalAdjunto").modal("show");
}

function subirAdj() {
    $("#modalAdjunto").modal("hide");
    var nombreArchivo = $("#nombreadjunto").val();
    var archivo = $("#archivo")[0].files[0];
    indice = $("#indice").val();
    var formData = new FormData();
    formData.append("nombre", nombreArchivo);
    formData.append("archivo", archivo);
    formData.append("indice", indice);


    $.ajax({
        url: "app/ajax/subir_archivo.php",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function (data) {


            matriz = new Array(1);
            matriz[0] = "nuevoAdjunto";
            matriz[1] = "indice";
            matriz[2] = indice;
            matriz[3] = "nombre";
            matriz[4] = nombreArchivo;
            matriz[7] = "ruta";
            matriz[8] = data;

            respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");
            console.log("aca esta el archivo " + respuesta);
            cargaTablaAdjuntos();


        },
    });

}

function cargaTablaAdjuntos() {

    let tabladsp = $("#tablaDetalleAdjuntos").DataTable({ bDestroy: true });
    indice = $("#indice").val();

    matriz = new Array(1);
    matriz[0] = "obtAdjuntos";
    matriz[1] = "id";
    matriz[2] = indice;

    respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");

    if (respuesta == "SN") { return; }

    let claves = Object.keys(respuesta);

    tabladsp.clear().draw();
    auxstatus = "";
    console.log(" en adjunto cantidad => " + claves.length);
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];
        detDepBorrar = '<button class="btn btn-datatable btn-icon " type="button" onclick="btnEliAdjunto(' + respuesta[clave].id + ')"><i class="mdi mdi-delete"></i></button>';
        detDepLeer = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="verZonas(' + respuesta[clave].id + ')"><i class="mdi mdi-eye"></i></i></button>';
        detDepActualizar = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActAdjunto(' + respuesta[clave].id + ')"><i class="mdi mdi-grease-pencil"></i></button>';

        descargar = "solicitudespago/" + respuesta[clave].id + "/" + respuesta[clave].ruta;

        //   $("#buttonContainer").html('<a href="'+descargar+'" download="'+respuesta[clave].ruta+'">Descargar archivo</a>');

        tabladsp.row
            .add([
                respuesta[clave].id,
                respuesta[clave].nombre,

                '<a href="' + descargar + '" download="' + respuesta[clave].ruta + '">Descargar archivo</a>',
            ])
            .draw(false);
    }
}
function cargaSolicitudes() {

    let tabladsp = initDataTable("#tablaDetalle");
    matriz = new Array(1);
    matriz[0] = "obtcertificacion";
    respuesta = callAjax(matriz, "app/ajax/certificacion.ajax.php");

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepActualizar = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btndetSolicitud(' + respuesta[clave].id + ')"><i data-feather="edit"></i></button>';
        tabladsp.row
            .add([
                respuesta[clave].ot,
                respuesta[clave].nombrepuerto,
                respuesta[clave].nombrenave,
                respuesta[clave].fechamodificacion,
                detDepActualizar,
            ])
            .draw(false);
    }
    feather.replace();

}

function btndetSolicitud(id) { window.location = "solicitudesservicio-detalle-" + id; }

function btnActSolicitud(id) { window.location = "solicitudesservicio-update-" + id; }

function btnNuevoSolicitud(id) { window.location = "solicitudesservicio-create-" + id; }

function actsubcategoria() {
    $("#subcategoria").empty();
    $("#item").empty();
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
function actitem() {
    $("#item").empty();
    id = $("#subcategoria").val();

    matriz = new Array(1);
    matriz[0] = "obtserviciositemdetselect";
    matriz[1] = "id";
    matriz[2] = id;
    respuesta = callAjaxSelectID(matriz, "app/ajax/serviciositem.ajax.php");
    $("#item").prepend(respuesta);


}

function validaritem() {

    valorData = $('#item option:selected').data('valor');

    if (valorData == "0") {
        $("#itemfacturable").val("2");

    } else {
        $("#itemfacturable").val("1");
    }

}

function cargaSolicitudescreate() {

    id = $("#indice").val();

    respuesta = callAjaxSelect("obtservicioscategoriaselect", "app/ajax/servicioscategoria.ajax.php");
    $("#categoria").prepend(respuesta);

    $('#categoria option[value="1"]').remove();

    matriz = new Array(1);
    matriz[0] = "obtinstructivos1";
    matriz[1] = "id";
    matriz[2] = id;
    respuesta = callAjaxSelectID(matriz, "app/ajax/solicitudesdepago.ajax.php");
    $("#instructivo").prepend(respuesta);

    matriz = new Array(1);
    matriz[0] = "obtbooking";
    matriz[1] = "id";
    matriz[2] = id;
    respuesta = callAjaxSelectID(matriz, "app/ajax/solicitudesdepago.ajax.php");
    $("#booking").prepend(respuesta);

    respuesta1 = callAjaxSelect("obtproveedoresselect", "app/ajax/solicitudesdepago.ajax.php");
    $("#proveedor").prepend(respuesta1);

    respuesta2 = callAjaxSelect("obtserviciosselect", "app/ajax/solicitudesdepago.ajax.php");
    $("#servicio").prepend(respuesta2);

    respuesta3 = callAjaxSelect("obttiposerviciosselect", "app/ajax/solicitudesdepago.ajax.php");
    $("#tiposervicio").prepend(respuesta3);

    $("#banco").empty();

}

function cargaSolicitudespagoupdate() {

    id = $("#indice").val();
    matriz = new Array(1);
    matriz[0] = "obtinstructivos";
    matriz[1] = "id";
    matriz[2] = id;
    respuesta = callAjaxSelectID(matriz, "app/ajax/solicitudesdepago.ajax.php");
    $("#instructivo").prepend(respuesta);

    matriz = new Array(1);
    matriz[0] = "obtbooking";
    matriz[1] = "id";
    matriz[2] = id;
    respuesta = callAjaxSelectID(matriz, "app/ajax/solicitudesdepago.ajax.php");
    $("#booking").prepend(respuesta);

    respuesta1 = callAjaxSelect("obtproveedoresselect", "app/ajax/solicitudesdepago.ajax.php");
    $("#proveedor").prepend(respuesta1);

    respuesta2 = callAjaxSelect("obtserviciosselect", "app/ajax/solicitudesdepago.ajax.php");
    $("#servicio").prepend(respuesta2);

    respuesta3 = callAjaxSelect("obttiposerviciosselect", "app/ajax/solicitudesdepago.ajax.php");
    $("#tiposervicio").prepend(respuesta3);

    indice = $("#indice").val();




    matriz = new Array(1);
    matriz[0] = "obtsolicituddetalle";
    matriz[1] = "id";
    matriz[2] = indice;
    respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");


    $("#booking").val(respuesta[0].booking);
    $("#estado").val(respuesta[0].estado);
    $("#prioridad").val(respuesta[0].prioridad);
    $("#instructivo").val(respuesta[0].instructivo);
    $("#cliente").val(respuesta[0].cliente);
    $("#motonave").val(respuesta[0].motonave);
    $("#ot").val(respuesta[0].ot);
    $("#servicio").val(respuesta[0].servicio);
    $("#cantidad").val(respuesta[0].cantidad);
    $("#monto").val(respuesta[0].monto);
    $("#proveedor").val(respuesta[0].proveedor);
    $("#correo").val(respuesta[0].correo);
    $("#rut").val(respuesta[0].rut);

    $("#banco").val(respuesta[0].nombrebanco);
    $("#tipocuenta").val(respuesta[0].nombretipocuenta);
    $("#cuenta").val(respuesta[0].numero);

    $("#tiposervicio").val(respuesta[0].tiposervicio);

    $("#notas").val(respuesta[0].obs);

    cargaTablaAdjuntos();

}
function actconbooking() {


    instructivo = $("#instructivo").val();
    $("#booking").val(instructivo);
    ot = $("#indice").val();
    // $("#instructivo").val(instructivo);
    $("#ot").val(ot);
    matriz[0] = "obtinfosolicitudes";
    matriz[1] = "instructivo";
    matriz[2] = instructivo;

    respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");

    $("#cliente").val(respuesta[0].nombreexportador);
    $("#idcliente").val(respuesta[0].idcliente);
    $("#motonave").val(respuesta[0].nombrenave);


}





function grabarSolicitudDetalle() {


    instructivo = $('#instructivo').val();
    booking = $('#booking option:selected').text();
    ot = $('#ot').val();
    motonave = $('#motonave').val();
    cliente = $('#cliente').val();
    idcliente = $('#idcliente').val();

    categoria = $('#categoria').val();
    subcategoria = $('#subcategoria').val();
    item = $('#item').val();

    monto = $('#item option:selected').data('valor');;

    notas = $('#notas').val();

    auxValidacion = "";
    auxValidacion = auxValidacion + validar_select(booking, "booking", "booking");




    if (auxValidacion != "") { return; }



    matriz = new Array(1);
    matriz[0] = "nuevoSolicitudesservicio";
    matriz[1] = "instructivo";
    matriz[2] = instructivo;
    matriz[3] = "booking";
    matriz[4] = booking;
    matriz[5] = "ot";
    matriz[6] = ot;
    matriz[7] = "motonave";
    matriz[8] = motonave;
    matriz[9] = "cliente";
    matriz[10] = cliente;
    matriz[11] = "categoria";
    matriz[12] = categoria;
    matriz[13] = "subcategoria";
    matriz[14] = subcategoria;
    matriz[15] = "item";
    matriz[16] = item;
    matriz[17] = "monto";
    matriz[18] = monto;
    matriz[19] = "notas";
    matriz[20] = notas;
    matriz[21] = "idcliente";
    matriz[22] = idcliente;

    respuesta = callAjax(matriz, "app/ajax/solicitudesservicio.ajax.php");

    console.log(respuesta);
    id = respuesta.detalle[0].id;
    if (respuesta["status"] == "200") {
        console.log("id => " + id);

        window.location = "solicitudesservicio-update-" + id;
    } else {
        console.log("llegando desde crear, error");
        alert("Codigo ya existe en la BD");
    }
}

function cargasolicitudesdetalle() {

    indice = $("#indice").val();

    let tabladsp = initDataTable("#tablaDetalle");
    matriz = new Array(1);
    matriz[0] = "obtsolicitudesservicio";
    matriz[1] = "id";
    matriz[2] = indice;
    respuesta = callAjax(matriz, "app/ajax/solicitudesservicio.ajax.php");

    console.log(respuesta);

    if (respuesta.status !== undefined) {
        console.log(obj.status); // 404
        return;
    } else {
        console.log("La propiedad status no existe");
    }
    if (respuesta == "SN") { return; }

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepBorrar = ' <button class="btn btn-danger btn-xs" type="button" onclick="btnEliSolicitudServicio(' + respuesta[clave].id + ')">Eliminar</button>';
        detDepActualizar = '<button class="btn btn-blue btn-xs ms-1" type="button" onclick="btnActSolicitud(' + respuesta[clave].id + ')">Editar</button>';

        if (respuesta[clave].monto == "0") {
            auxfac = "NO FACTURABLE";
        } else {
            auxfac = "FACTURABLE";
        }

        ingresochck = '<center><input type="checkbox" id="auxcheck' + respuesta[clave].id + '"  value="valor" onchange="actenbd(' + respuesta[clave].id + ')"></center>';

        tabladsp.row
            .add([
                ingresochck,
                respuesta[clave].ot,
                respuesta[clave].instructivo,
                respuesta[clave].cliente,
                respuesta[clave].motonave,
                respuesta[clave].nombreitem,
                auxfac,
                detDepActualizar + detDepBorrar,
            ])
            .draw(false);
    }
    feather.replace();



}

// ACTUALIZAR PROCESO PARA SERVICIOS

function actenbd(id) {
    var table = $("#tablaDetalleHonorarios").DataTable();
    var table2 = $("#tablaDetalleHonorarios").DataTable();
    var totalFilas = table2.rows().count();
    //  alert(totalFilas);
    // Obtener los datos de la fila en el índice 0
    var dataFila0 = table.row(0).data();

    // Obtener los datos de la fila en el índice 5

    // 'dataFila0' y 'dataFila5' serán objetos o arrays que contienen los datos de la fila.
    //  console.log(dataFila0);
    //  console.log(dataFila5);

    for (var i = 0; i < totalFilas; i++) {
        var dataFila = table.row(i).data();
        console.log("Fila " + i + ":", dataFila + "-");
        console.log("-----");
        console.log(dataFila[0]);
        console.log("----------------------------------------------");

        if (id == dataFila[0]) {
            auxnombre = "#auxcheck" + id;
            if ($(auxnombre).prop("checked")) {
                $("#dsp-iva").val("0");
                $("#dsp-total").val("0");
                auxtotalcajas = $("#dsp-totalcajas").val();
                auxtotalcajas = parseInt(auxtotalcajas) + parseInt(dataFila[6]);
                $("#dsp-totalcajas").val(auxtotalcajas);

                auxtotalpallets = $("#dsp-totalpallets").val();
                auxtotalpallets =
                    parseInt(auxtotalpallets) + parseInt(dataFila[7]);
                $("#dsp-totalpallets").val(auxtotalpallets);

                auxtotalagente = $("#dsp-totalagente").val();
                auxtotalagente =
                    parseInt(auxtotalagente) + parseInt(dataFila[8]);
                $("#dsp-totalagente").val(auxtotalagente);

                auxtotalhonorarios = $("#dsp-totalhonorarios").val();
                auxtotalhonorarios =
                    parseInt(auxtotalhonorarios) + parseInt(dataFila[9]);
                $("#dsp-totalhonorarios").val(auxtotalhonorarios);

                $("#dsp-iva").val(auxtotalhonorarios * 0.19);

                $("#dsp-total").val(auxtotalhonorarios * 1.19);
            } else {
                $("#dsp-iva").val("0");
                $("#dsp-total").val("0");
                auxtotalcajas = $("#dsp-totalcajas").val();
                auxtotalcajas = parseInt(auxtotalcajas) - parseInt(dataFila[6]);
                $("#dsp-totalcajas").val(auxtotalcajas);

                auxtotalpallets = $("#dsp-totalpallets").val();
                auxtotalpallets =
                    parseInt(auxtotalpallets) - parseInt(dataFila[7]);
                $("#dsp-totalpallets").val(auxtotalpallets);

                auxtotalagente = $("#dsp-totalagente").val();
                auxtotalagente =
                    parseInt(auxtotalagente) - parseInt(dataFila[8]);
                $("#dsp-totalagente").val(auxtotalagente);

                auxtotalhonorarios = $("#dsp-totalhonorarios").val();
                auxtotalhonorarios =
                    parseInt(auxtotalhonorarios) - parseInt(dataFila[9]);
                $("#dsp-totalhonorarios").val(auxtotalhonorarios);
            }
        }
    }
}

function proceso(opcion) {

    indice = $("#indice").val();
    //aviso de creacion de 7
    aviso = "7";
    //Envio Correo
    if (opcion == "1") {
        matriz = new Array(1);
        matriz[0] = "avisoSolicitudes";
        matriz[1] = "indice";
        matriz[2] = indice;
        matriz[3] = "aviso";
        matriz[4] = aviso;
        matriz[5] = "estado";
        matriz[6] = "2";

        respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");

        if (respuesta["detalle"] == "SI") { mnsActOk("AVISOS", "Correo enviado correctamente.", ""); }

        if (respuesta["detalle"] == "NO") { mnsActOk("AVISOS", "Correo NO ha sido enviado, problemas en la generacion de la informacion.", ""); }

        if (respuesta["detalle"] == "NO2") { mnsActOk("AVISOS", "Correo NO ha sido enviado, problemas al enviar.", ""); }

        window.location = "solicitudespago-update-" + indice;
    }

    //Pagada
    if (opcion == "2") {

        matriz = new Array(1);
        matriz[0] = "avisoSolicitudes";
        matriz[1] = "indice";
        matriz[2] = indice;
        matriz[3] = "aviso";
        matriz[4] = aviso;
        matriz[5] = "estado";
        matriz[6] = "4";

        respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");

        if (respuesta["detalle"] == "SI") { mnsActOk("AVISOS", "Correo enviado correctamente.", ""); }

        if (respuesta["detalle"] == "NO") { mnsActOk("AVISOS", "Correo NO ha sido enviado, problemas en la generacion de la informacion.", ""); }

        if (respuesta["detalle"] == "NO2") { mnsActOk("AVISOS", "Correo NO ha sido enviado, problemas al enviar.", ""); }

        window.location = "solicitudespago-update-" + indice;
    }
    //ANULADA
    if (opcion == "3") {

        matriz = new Array(1);
        matriz[0] = "avisoSolicitudes";
        matriz[1] = "indice";
        matriz[2] = indice;
        matriz[3] = "aviso";
        matriz[4] = aviso;
        matriz[5] = "estado";
        matriz[6] = "3";

        respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");

        if (respuesta["detalle"] == "SI") { mnsActOk("AVISOS", "Correo enviado correctamente.", ""); }

        if (respuesta["detalle"] == "NO") { mnsActOk("AVISOS", "Correo NO ha sido enviado, problemas en la generacion de la informacion.", ""); }

        if (respuesta["detalle"] == "NO2") { mnsActOk("AVISOS", "Correo NO ha sido enviado, problemas al enviar.", ""); }

        window.location = "solicitudespago-update-" + indice;
    }
}

function cargaSolicitudesupdate() {

    id = $("#indice").val();

    matriz = new Array(1);
    matriz[0] = "obtsolicitudesdet";
    matriz[1] = "id";
    matriz[2] = id;
    respuestasol = callAjax(matriz, "app/ajax/solicitudesservicio.ajax.php");

    matriz = new Array(1);
    matriz[0] = "obtinstructivos1";
    matriz[1] = "id";
    matriz[2] = respuestasol[0].ot;
    respuesta = callAjaxSelectID(matriz, "app/ajax/solicitudesdepago.ajax.php");
    $("#instructivo").prepend(respuesta);
    $("#instructivo").val(respuestasol[0].instructivo);

    matriz = new Array(1);
    matriz[0] = "obtbooking";
    matriz[1] = "id";
    matriz[2] = respuestasol[0].ot;
    respuesta = callAjaxSelectID(matriz, "app/ajax/solicitudesdepago.ajax.php");

    $("#booking").prepend(respuesta);

    $('#booking option').filter(':contains("' + respuestasol[0].booking + '")').prop('selected', true);
    // $("#booking").val(respuestasol[0].booking);

    respuesta = callAjaxSelect("obtservicioscategoriaselect", "app/ajax/servicioscategoria.ajax.php");
    $("#categoria").prepend(respuesta);
    $('#categoria option[value="1"]').remove();
    $("#categoria").val(respuestasol[0].categoria);

    actsubcategoria();

    $("#notas").val(respuestasol[0].notas);
    $("#subcategoria").val(respuestasol[0].subcategoria);
    actitem();
    if (respuestasol[0].monto == "0") {
        $("#itemfacturable").val("2");

    } else {
        $("#itemfacturable").val("1");
    }
    $("#item").val(respuestasol[0].item);

    $("#ot").val(respuestasol[0].ot);

    $("#motonave").val(respuestasol[0].motonave);

    $("#cliente").val(respuestasol[0].cliente);



}

function btnactservicio() {
    id = $("#indice").val();
    instructivo = $('#instructivo').val();
    categoria = $('#categoria').val();
    subcategoria = $('#subcategoria').val();
    item = $('#item').val();

    monto = $('#item option:selected').data('valor');;

    notas = $('#notas').val();

    matriz = new Array(1);
    matriz[0] = "actSolicitudesservicio";
    matriz[1] = "instructivo";
    matriz[2] = instructivo;
    matriz[3] = "categoria";
    matriz[4] = categoria;
    matriz[5] = "subcategoria";
    matriz[6] = subcategoria;
    matriz[7] = "item";
    matriz[8] = item;
    matriz[9] = "monto";
    matriz[10] = monto;
    matriz[11] = "notas";
    matriz[12] = notas;
    matriz[13] = "id";
    matriz[14] = id;

    respuesta = callAjax(matriz, "app/ajax/solicitudesservicio.ajax.php");

    console.log(respuesta);

    if (respuesta["status"] == "200") {
        console.log("id => " + id);

        window.location = "solicitudesservicio-update-" + id;
    } else {
        console.log("llegando desde crear, error");
        alert("Codigo ya existe en la BD");
    }
}

/**
 * Muestra modal de confirmación para eliminar un ítem de solicitud de servicio.
 * @param {number} id - ID del registro a eliminar.
 */
function btnEliSolicitudServicio(id) {
    modalEliminar("Eliminar", "¿Está seguro de eliminar este ítem de servicio?", "eliminarsoliservicio", id);
}

/**
 * Ejecuta la eliminación (soft-delete) del ítem de solicitud de servicio.
 * @param {number} id - ID del registro a eliminar.
 */
function eliminarsoliservicio(id) {
    matriz = new Array(1);
    matriz[0] = "eliminarsoliservicio";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/solicitudesservicio.ajax.php");

    indice = $("#indice").val();
    cargasolicitudesdetalle();
}
