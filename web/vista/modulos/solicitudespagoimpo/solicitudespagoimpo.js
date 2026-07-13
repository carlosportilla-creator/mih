/**
 * - 21-07-2025 URL ARROJA ARROR AL CARGAR SE CAMBIA POR ESTE NOMBRE ERROR FUE EN =>SOLICITUDESDEPAGO<=   SE CAMBIA A SOLICITUDESPAGO  
 * 
 * ESTADOS 1=>BORRADOR 2=>CORREO 3=>ANULADO 4=>PAGADO
 **/

/**
 * Función para gestionar la navegación entre diferentes paneles en la interfaz.
 *
 * @param {string|null} opc - El número del panel para mostrar como un string.
 */
function toggleNavPanelInstructivo(opc) {
    // Los ID de los elementos que representan los paneles.
    const navs = [
        "#nav1",
        "#nav2",
    ];

    // Los ID de los elementos que representan los enlaces de navegación.
    const ps = [
        "#p1",
        "#p2",
    ];

    // Obtén la opción seleccionada desde el almacenamiento local (si existe).
    const storedOpc = localStorage.getItem("selectedOpc");

    // Si no se pasa una opción o no existe ninguna en localStorage, usa "1" por defecto.
    opc = opc || storedOpc || "1";

    // Si opc no es un valor numérico válido o está fuera de los límites, se asigna "1" por defecto.
    if (isNaN(opc) || parseInt(opc) < 1 || parseInt(opc) > navs.length) {
        opc = "1";
    }

    // Itera sobre todos los paneles y enlaces de navegación.
    for (let i = 0; i < navs.length; i++) {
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
        if (typeof actTotalesCal === "function") {
            actTotalesCal();
        }
    }
}

// Llama a la función al cargar la página con la opción almacenada o por defecto.
document.addEventListener("DOMContentLoaded", function () { toggleNavPanelInstructivo(null); });

let marcarPagadoPendiente = false;

/**
 * Muestra el modal para subir adjuntos.
 */
function agregarAdjunto(marcarPagado = false) {
    marcarPagadoPendiente = marcarPagado;
    $("#modalAdjunto").modal("show");
}

/**
 * Procesa y sube los archivos seleccionados para una solicitud de pago.
 */
function subirAdj() {
    const nombreadjunto = $("#nombreadjunto").val();
    const files = $("#archivo")[0].files;
    const indice = $("#indice").val();

    // Validaciones tempranas (Early Exit)
    if (files.length === 0) {
        alert("Por favor, seleccione al menos un archivo.");
        return;
    }
    if (nombreadjunto === "") {
        alert("Por favor, seleccione el tipo de documento.");
        return;
    }

    $("#modalAdjunto").modal("hide");
    console.info(`[Adjuntos] Iniciando subida de ${files.length} archivo(s) para OT/Índice: ${indice}`);

    // Iterar sobre todos los archivos seleccionados
    for (let i = 0; i < files.length; i++) {
        let formData = new FormData();
        formData.append("nombre", nombreadjunto);
        formData.append("archivo", files[i]);
        formData.append("indice", indice);

        // Subida física del archivo (Síncrona para asegurar orden y registro)
        $.ajax({
            url: "app/ajax/subir_archivo_impo.php",
            type: "POST",
            data: formData,
            async: false, // Esperamos a que termine esta subida
            contentType: false,
            processData: false,
            success: function (data) {
                // Registrar este adjunto específico en la base de datos
                let matriz = new Array();
                matriz[0] = "nuevoAdjunto";
                matriz[1] = "indice";
                matriz[2] = indice;
                matriz[3] = "nombre";
                matriz[4] = nombreadjunto;
                matriz[5] = "ruta";
                matriz[6] = data;

                callAjax(matriz, "app/ajax/solicitudesdepagoimpo.ajax.php");
                console.log(`[Adjuntos] Archivo ${i + 1} de ${files.length} (${nombreadjunto}) procesado correctamente.`);
            },
            error: function () {
                console.error("Error al subir el archivo: " + files[i].name);
            }
        });
    }

    // Al finalizar el bucle (todos los archivos cargados)
    cargaAdjunto($("#indice").val()); // Refrescar la tabla una sola vez

    if (marcarPagadoPendiente) {
        proceso("2");        // Disparar el aviso de pago una sola vez con TODOS los adjuntos
        marcarPagadoPendiente = false;
    }
}

/**
 * Carga y renderiza la lista de archivos adjuntos asociados a una solicitud.
 */
function cargaAdjunto(indice) {
    const $tablaAdjuntos = $("#tablaDetalleAdjuntos tbody");
    $tablaAdjuntos.empty();

    let matriz = new Array();

    matriz[0] = "obtAdjuntos";
    matriz[1] = "id";
    matriz[2] = indice;

    let respuesta = callAjax(matriz, "app/ajax/solicitudesdepagoimpo.ajax.php");

    if (respuesta == "SN") { return; }

    let claves = Object.keys(respuesta);

    console.log(" en adjunto cantidad => " + claves.length);

    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];
        let descargar = "solicitudesdepago/" + indice + "/" + respuesta[clave].ruta;

        let botonEliminar = "";
        if ($("#idrol").val() == "1") {
            botonEliminar = ` <button type="button" class="btn btn-sm btn-outline-danger ms-2" onclick="eliminarAdjunto(${respuesta[clave].id})" title="Eliminar Adjunto"><i class="fas fa-trash"></i></button>`;
        }

        // Generar fila HTML
        let fila = `
        <tr>
            <td>${respuesta[clave].id}</td>
            <td>${respuesta[clave].nombre}</td>
            <td>
                <a href="${descargar}" download="${respuesta[clave].ruta}">Descargar archivo</a>
                ${botonEliminar}
            </td>
        </tr>
        `;

        $tablaAdjuntos.append(fila);
    }
}

/**
 * Elimina un adjunto de la solicitud de pago
 */
function eliminarAdjunto(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "Este documento adjunto será eliminado permanentemente.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            let matriz = new Array();
            matriz[0] = "eliminarAdjunto";
            matriz[1] = "id";
            matriz[2] = id;

            callAjax(matriz, "app/ajax/solicitudesdepagoimpo.ajax.php");
            cargaAdjunto($("#indice").val());

            Swal.fire(
                'Eliminado!',
                'El archivo adjunto ha sido eliminado.',
                'success'
            );
        }
    });
}


/**
 * Obtiene y lista las Órdenes de Trabajo (OT) y su cantidad de solicitudes de pago.
 */
function cargaSolicitudes() {

    // Inicializar DataTable con orden: ID DESC
    let tabladsp = initDataTable("#tablaSolicitudesPago");
    tabladsp.order([[0, 'desc']]).draw();

    let matriz = new Array(1);
    matriz[0] = "obtsolicitudesdepagopanel";
    let respuesta = callAjax(matriz, "app/ajax/solicitudesdepagoimpo.ajax.php");

    if (typeof respuesta === "string" || !Array.isArray(respuesta) || (respuesta && respuesta.status && respuesta.status != 200)) {
        tabladsp.clear().draw();
        return;
    }

    let claves = Object.keys(respuesta);
    console.info(`[Listado] Se cargaron ${claves.length} solicitudes de pago.`);
    tabladsp.clear().draw();

    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];
        let registro = respuesta[clave];
        
        let auxestado = "EN PROCESO";
        if (registro.estado == "1") { auxestado = '<span class="badge bg-secondary">BORRADOR</span>'; }
        if (registro.estado == "2") { auxestado = '<span class="badge bg-info">CORREO ENVIADO</span>'; }
        if (registro.estado == "3") { auxestado = '<span class="badge bg-danger">ANULADO</span>'; }
        if (registro.estado == "4") { auxestado = '<span class="badge bg-success">PAGADO</span>'; }

        // Mapeo visual similar a controlsolicitudespago
        let idVisual = "SP2-" + registro.id;
        let montoAmo = "$ " + Number(registro.monto || 0).toLocaleString("es-CL");
        let fechaFormat = registro.fechacreacion ? registro.fechacreacion.substring(0, 10) : "-";
        
        // Badge simple para servicio si existe
        let servicioBadge = registro.servicio 
            ? `<span class="badge bg-light text-dark border">${registro.servicio}</span>`
            : "-";

        let detDepActualizar = '<button class="btn btn-blue btn-xs" type="button" onclick="btnActSolicitudpago(' + registro.id + ')">EDITAR</button>';
        
        tabladsp.row
            .add([
                idVisual,
                registro.bookingfinal || "-",
                registro.cliente || "-",
                registro.rut_exportador || "-",
                registro.motonave || "-",
                servicioBadge,
                Math.floor(Number(registro.cantidad || 0)).toString(),
                `<div class="text-end">${montoAmo}</div>`,
                auxestado,
                fechaFormat,
                detDepActualizar
            ])
            .draw(false);
    }
    feather.replace();
}



/**
 * Redirige al formulario de actualización de una solicitud de pago específica.
 * @param {number|string} id - ID de la Solicitud de Pago.
 */
function btnActSolicitudpago(id) { window.location = "solicitudespagoimpo-update-" + id; }

/**
 * Redirige al formulario de creación de una nueva solicitud de pago.
 * @param {number|string} id - ID de la Orden de Trabajo.
 */

/**
 * Carga el formulario de actualización de solicitud de pago con los datos existentes.
 */
function cargaSolicitudespagoimpoupdate() {
    console.log("Cargando formulario de actualización...");

    const id = $("#indice").val();
    let matriz = new Array(1);
    let respuesta, respuesta1, respuesta2, respuesta3;

    // Se eliminaron las llamadas a obtinstructivos y obtbooking2 porque no aplican para Importaciones.

    respuesta1 = callAjaxSelect("obtproveedoresselect", "app/ajax/solicitudesdepagoimpo.ajax.php");
    $("#proveedor").prepend(respuesta1);

    respuesta2 = callAjaxSelect("obtserviciosselect", "app/ajax/solicitudesdepagoimpo.ajax.php");
    $("#servicio").prepend(respuesta2);

    respuesta3 = callAjaxSelect("obttiposerviciosselect", "app/ajax/solicitudesdepagoimpo.ajax.php");
    $("#tiposervicio").prepend(respuesta3);

    const indice = $("#indice").val();

    matriz = new Array(1);
    matriz[0] = "obtsolicituddetalle";
    matriz[1] = "id";
    matriz[2] = indice;
    respuesta = callAjax(matriz, "app/ajax/solicitudesdepagoimpo.ajax.php");

    // Validación temprana para evitar errores de renderizado si no hay respuesta
    console.error("DEBUG API RESPUESTA:", respuesta);
    if (!respuesta || respuesta === "SN" || !respuesta[0]) {
        Swal.fire({
            title: "Solicitud no encontrada",
            text: "El número de solicitud de pago que intenta buscar no existe en los registros (posiblemente no fue creada por un rechazo previo).",
            icon: "error",
            confirmButtonText: "Cerrar"
        });
        return;
    }

    if (respuesta[0].error_sql) {
        console.error("SQL Error in PROD:", respuesta[0].error_sql);
        Swal.fire({
            title: "Error de Base de Datos",
            text: "Ocurrió un error al ejecutar la consulta: " + respuesta[0].error_sql,
            icon: "error",
            confirmButtonText: "Cerrar"
        });
        return;
    }

    // Crear opción dinámica para Expediente si el select está vacío
    let impo_expediente_id = respuesta[0].impo_expediente_id;
    if ($('#expediente').find("option[value='" + impo_expediente_id + "']").length === 0) {
        $('#expediente').append(new Option("Expediente " + impo_expediente_id, impo_expediente_id, true, true));
    }
    if ($('#booking').find("option[value='" + impo_expediente_id + "']").length === 0) {
        $('#booking').append(new Option(respuesta[0].bookingfinal || impo_expediente_id, impo_expediente_id, true, true));
    }

    // Asignación en caché del DOM (optimización de lectura)
    $("#booking").val(impo_expediente_id);
    $("#estado").val(respuesta[0].estado);
    $("#prioridad").val(respuesta[0].prioridad);
    $("#expediente").val(impo_expediente_id);
    $("#cliente").val(respuesta[0].cliente);
    $("#motonave").val("Pendiente de implementar");
    $("#expediente_id").val(impo_expediente_id);
    $("#proforma").val(respuesta[0].impo_proforma);
    $("#servicio").val(respuesta[0].servicio);
    $("#cantidad").val(respuesta[0].cantidad);
    $("#monto").val(respuesta[0].monto);
    $("#proveedor").val(respuesta[0].proveedor);
    $("#correo").val(respuesta[0].correo);
    $("#rut").val(respuesta[0].rut);
    $("#rut_cliente").val(respuesta[0].rut_cliente);
    $("#banco").val(respuesta[0].nombrebanco);
    $("#tipocuenta").val(respuesta[0].nombretipocuenta);
    $("#cuenta").val(respuesta[0].numero);
    $("#tiposervicio").val(respuesta[0].tiposervicio);
    $("#notas").val(respuesta[0].obs);
    $("#nombrebroker").val("DIRECTO");
    $("#estadosolicitud").val(respuesta[0].estado);

    // Lógica de visibilidad y bloqueo de botones según Rol de usuario
    let idRol = $("#idrol").val();
    let estadoActual = respuesta[0].estado;

    // 1. El botón testing solo visible para rol = 1 (Admin/Webmaster)
    if (idRol != "1") {
        $("#btnTest").hide();
    } else {
        $("#btnTest").show();
    }

    // 2. Si está PAGADO (estado 4), bloquea botones de anulación y pago, habilita adjuntos.
    if (estadoActual == "4") {
        $("#btn3").prop("disabled", true).addClass("disabled").attr("title", "No se puede anular una solicitud pagada");
        $("#btn2").prop("disabled", true).addClass("disabled").attr("title", "Esta solicitud ya ha sido marcada como pagada");
    } else {
        $("#btn3").prop("disabled", false).removeClass("disabled").removeAttr("title");
        $("#btn2").prop("disabled", false).removeClass("disabled").removeAttr("title");
    }

    // btnAdjuntar solo debe estar habilitado DESPUÉS de pagar.
    if (estadoActual == "4") {
        $("#btnAdjuntar").prop("disabled", false).removeClass("disabled").removeAttr("title");
    } else {
        $("#btnAdjuntar").prop("disabled", true).addClass("disabled").attr("title", "Debe marcar como pagado para adjuntar documentos adicionales");
    }

    console.info("Cargando adjuntos asociados...");
    cargaAdjunto($("#indice").val());
    
    console.groupEnd();
}

/**
 * Actualiza la información vinculada al instructivo/booking seleccionado.
 */
function actconbooking() {
    const expediente = $("#expediente").val();
    $("#booking").val(expediente);
    const expediente_id = $("#indice").val();
    $("#expediente_id").val(expediente_id);

    let matriz = new Array();
    matriz[0] = "obtinfosolicitudes";
    matriz[1] = "instructivo";
    matriz[2] = expediente;

    let respuesta = callAjax(matriz, "app/ajax/solicitudesdepagoimpo.ajax.php");

    if (respuesta && respuesta.length > 0) {
        $("#cliente").val(respuesta[0].nombreexportador);
        $("#rut_cliente").val(respuesta[0].rutexportador);
        $("#motonave").val(respuesta[0].nombrenave);
        // Muestra el broker (despachador) registrado en el instructivo DUS
        $("#nombrebroker").val(respuesta[0].nombrebroker || "-");
    }
}

/**
 * Actualiza los datos del banco asociados al proveedor seleccionado.
 */
function actbanco() {
    const correo = $("#proveedor").find('option:selected').data('correo');
    $("#correo").val(correo);

    const rut = $("#proveedor").find('option:selected').data('rut');
    $("#rut").val(rut);

    $("#banco").empty();
    $("#tipocuenta").empty();
    $("#cuenta").empty();

    const id = $("#proveedor").val();
    let matriz = new Array(1);
    matriz[0] = "obtbancosproveedor";
    matriz[1] = "id";
    matriz[2] = id;

    let respuesta = callAjaxSelectID(matriz, "app/ajax/solicitudesdepagoimpo.ajax.php");
    $("#banco").prepend(respuesta);
}

/**
 * Carga los tipos de cuenta en base al banco y proveedor.
 */
function acttipocuenta() {
    const proveedor = $("#proveedor").val();
    const banco = $("#banco").val();

    $("#cuenta").empty();
    $("#tipocuenta").empty();

    let matriz = new Array();
    matriz[0] = "obttipocuentaproveedor";
    matriz[1] = "proveedor";
    matriz[2] = proveedor;
    matriz[3] = "banco";
    matriz[4] = banco;

    let respuesta = callAjaxSelectID(matriz, "app/ajax/solicitudesdepagoimpo.ajax.php");
    $("#tipocuenta").prepend(respuesta);
}

/**
 * Carga el número de cuenta en base a banco, tipo cuenta y proveedor.
 */
function actcuenta() {
    const proveedor = $("#proveedor").val();
    const banco = $("#banco").val();
    const tipocuenta = $("#tipocuenta").val();

    $("#cuenta").empty();

    let matriz = new Array();
    matriz[0] = "obtcuentaproveedor";
    matriz[1] = "proveedor";
    matriz[2] = proveedor;
    matriz[3] = "banco";
    matriz[4] = banco;
    matriz[5] = "tipocuenta";
    matriz[6] = tipocuenta;

    let respuesta = callAjaxSelectID(matriz, "app/ajax/solicitudesdepagoimpo.ajax.php");
    $("#cuenta").prepend(respuesta);
}

/**
 * Guarda una nueva solicitud de pago de forma asíncrona validando campos requeridos.
 */


/**
 * Actualiza los montos, cantidades y notas de una solicitud existente.
 */
function actSolicitudDetalle() {

    const notas = $('#notas').val();
    let correo = $('#correo').val();
    const cantidad = $('#cantidad').val();
    const monto = $('#monto').val();
    const indice = $('#indice').val();
    const rut_cliente = $('#rut_cliente').val();

    let respuestaValidacion = "";
    respuestaValidacion += validar_espacio(cantidad, "cantidad", "cantidad");
    respuestaValidacion += validar_espacio(monto, "monto", "monto");

    if (respuestaValidacion != "") {
        return;
    }

    if (correo == "") { correo = "S/I"; }

    let matriz = new Array(1);
    matriz[0] = "actsolicitudesdepago";
    matriz[1] = "id";
    matriz[2] = indice;
    matriz[3] = "correo";
    matriz[4] = correo;
    matriz[5] = "notas";
    matriz[6] = notas;
    matriz[7] = "cantidad";
    matriz[8] = cantidad;
    matriz[9] = "monto";
    matriz[10] = monto;
    matriz[11] = "rut_cliente";
    matriz[12] = rut_cliente;

    let respuesta = callAjax(matriz, "app/ajax/solicitudesdepagoimpo.ajax.php");
    if (respuesta["status"] == "200") {
        console.log(`[Actualización] Solicitud ID: ${indice} actualizada exitosamente.`);
        mnsActOk("AVISOS", "Actualizado Correctamente.", "");
        window.location = "solicitudespagoimpo-update-" + indice;
    } else {
        console.error(`[Actualización] Error al actualizar la solicitud ID: ${indice}`, respuesta);
        let dbError = JSON.stringify(respuesta);
        mnsActOk("ERROR AL ACTUALIZAR", "Respuesta del servidor: " + dbError, "error");
    }
}



/**
 * Ejecuta transiciones de estado para solicitudes (Enviada, Pagada, Anulada) y notifica vía Ajax.
 * @param {string} opcion - Código de operación a ejecutar (ej. "1"=Correo, "2"=Pagada).
 */
function proceso(opcion) {

    const indice = $("#indice").val();
    const aviso = "9"; // aviso de importaciones es 9

    console.group(`[Transición de Estado] ID: ${indice}`);
    console.info(`Operación solicitada: ${opcion}`);

    // Testing sin enviar correos reales
    if (opcion == "9_test" || opcion == "9_test_anulacion") {
        console.log("Modo: TEST (sin envío real a cliente)");
        let matriz = new Array(1);
        matriz[0] = "avisoSolicitudes";
        matriz[1] = "indice";
        matriz[2] = indice;
        matriz[3] = "aviso";
        matriz[4] = opcion;
        matriz[5] = "estado";
        matriz[6] = $("#estadosolicitud").val();

        console.log("Payload AJAX (Test):", matriz);
        let respuesta = callAjax(matriz, "app/ajax/solicitudesdepagoimpo.ajax.php");
        console.log("Respuesta API (Test):", respuesta);

        if (respuesta && respuesta["detalle"] == "SI") { mnsActOk("AVISOS", "[TEST] Correo enviado correctamente.", ""); }
        else { mnsActOk("AVISOS", "[TEST] Error: " + (respuesta ? respuesta["detalle"] : "Sin respuesta"), ""); }
        console.groupEnd();
        return;
    }

    const auxestado = $("#estadosolicitud").val();
    let dspestado = "";
    let matriz, respuesta;

    console.log(`Estado actual en la vista: ${auxestado}`);

    // Envio Correo
    if (opcion == "1") {
        if (auxestado == "4") {
            dspestado = "4";
        } else {
            dspestado = "2";
        }
        console.log(`Calculando nuevo estado para Envio Correo. Nuevo estado: ${dspestado}`);

        matriz = new Array(1);
        matriz[0] = "avisoSolicitudes";
        matriz[1] = "indice";
        matriz[2] = indice;
        matriz[3] = "aviso";
        matriz[4] = aviso;
        matriz[5] = "estado";
        matriz[6] = dspestado;

        console.log("Payload AJAX (Aviso 9):", matriz);
        respuesta = callAjax(matriz, "app/ajax/solicitudesdepagoimpo.ajax.php");
        console.log("Respuesta API:", respuesta);

        mnsActOk("AVISOS", "Procesando Envío.", "");
        setTimeout(function () {
            if (respuesta["detalle"] == "SI") { mnsActOk("AVISOS", "Correo enviado correctamente.", ""); }
            if (respuesta["detalle"] == "NO") { mnsActOk("AVISOS", "Correo NO ha sido enviado, problemas en la generacion de la informacion.", ""); }
            if (respuesta["detalle"] == "NO2") { mnsActOk("AVISOS", "Correo NO ha sido enviado, problemas al enviar.", ""); }
        }, 2000);
    }

    // Pagada
    if (opcion == "2") {
        matriz = new Array(1);
        matriz[0] = "avisoSolicitudes";
        matriz[1] = "indice";
        matriz[2] = indice;
        matriz[3] = "aviso";
        matriz[4] = aviso;
        matriz[5] = "estado";
        matriz[6] = "4";

        console.log("Payload AJAX (Pagada):", matriz);
        respuesta = callAjax(matriz, "app/ajax/solicitudesdepagoimpo.ajax.php");
        console.log("Respuesta API:", respuesta);

        mnsActOk("AVISOS", "Marcando como Pagada.", "");

        if (respuesta["detalle"] == "SI") { mnsActOk("AVISOS", "Correo enviado correctamente.", ""); }
        if (respuesta["detalle"] == "NO") { mnsActOk("AVISOS", "Correo NO ha sido enviado, problemas en la generacion de la informacion.", ""); }
        if (respuesta["detalle"] == "NO2") { mnsActOk("AVISOS", "Correo NO ha sido enviado, problemas al enviar.", ""); }

        setTimeout(function () { window.location = "solicitudespagoimpo-update-" + indice; }, 2000);
    }

    // ANULADA
    if (opcion == "3") {
        matriz = new Array(1);
        matriz[0] = "avisoSolicitudes";
        matriz[1] = "indice";
        matriz[2] = indice;
        matriz[3] = "aviso";
        matriz[4] = aviso;
        matriz[5] = "estado";
        matriz[6] = "3";

        console.log("Payload AJAX (Anulada):", matriz);
        respuesta = callAjax(matriz, "app/ajax/solicitudesdepagoimpo.ajax.php");
        console.log("Respuesta API:", respuesta);

        if (respuesta["detalle"] == "SI") { mnsActOk("AVISOS", "Correo de anulación enviado correctamente.", ""); }
        if (respuesta["detalle"] == "NO") { mnsActOk("AVISOS", "Correo NO ha sido enviado, problemas en la generacion de la informacion.", ""); }
        if (respuesta["detalle"] == "NO2") { mnsActOk("AVISOS", "Correo NO ha sido enviado, problemas al enviar.", ""); }

        setTimeout(function () { window.location = "solicitudespagoimpo-update-" + indice; }, 1000);
    }
    console.groupEnd();
}

/**
 * Consulta la base de datos para obtener la cantidad total de solicitudes en una OT.
 * @param {string|number} otId - El ID de la Orden de Trabajo.
 * @returns {number} La cantidad total de solicitudes.
 */
function obtenerCantidadSolicitudes(otId) {
    let matriz = new Array(1);
    matriz[0] = "contarSolicitudesPorOT";
    matriz[1] = "otId";
    matriz[2] = otId;

    let respuesta = callAjax(matriz, "app/ajax/solicitudesdepagoimpo.ajax.php");
    return respuesta.cantidad;
}

// ==========================================
// FUNCIONES REASIGNACIÓN ADMIN
// ==========================================

/**
 * Abre el modal y limpia los campos requeridos para la reasignación de solicitudes (Solo Admins).
 */
function abrirModalReasignacion() {
    $("#reasignar_instructivo").val("");
    $("#reasignar_cliente").val("");
    $("#reasignar_rut").val("");
    $("#reasignar_booking").val("");
    $("#btnConfirmarReasignacion").prop("disabled", true);
    $("#modalReasignar").modal("show");
}

/**
 * Busca y trae los datos de un instructivo para asignarlos al formulario de reasignación.
 */
function buscarInfoInstructivoReasignacion() {
    const instructivo = $("#reasignar_instructivo").val();
    if (!instructivo) {
        Swal.fire("Atención", "Debe ingresar un número de instructivo", "warning");
        return;
    }

    let matriz = new Array(1);
    matriz[0] = "obtinfosolicitudes";
    matriz[1] = "instructivo";
    matriz[2] = instructivo;

    let respuesta = callAjax(matriz, "app/ajax/solicitudesdepagoimpo.ajax.php");

    if (respuesta && respuesta.length > 0) {
        $("#reasignar_cliente").val(respuesta[0].nombreexportador || "-");
        $("#reasignar_rut").val(respuesta[0].rutexportador || "-");
        $("#reasignar_booking").val(respuesta[0].booking || "-");
        $("#btnConfirmarReasignacion").prop("disabled", false);
    } else {
        $("#reasignar_cliente").val("No encontrado");
        $("#reasignar_rut").val("-");
        $("#reasignar_booking").val("-");
        $("#btnConfirmarReasignacion").prop("disabled", true);
        Swal.fire("No encontrado", "No se encontró información para el instructivo ingresado", "error");
    }
}

/**
 * Envía la petición final para reasignar la solicitud de pago a otra Orden de Trabajo/Instructivo.
 */
function confirmarReasignacion() {
    const id_solicitud = $("#indice").val();
    const nuevo_instructivo = $("#reasignar_instructivo").val();
    const nuevo_cliente = $("#reasignar_cliente").val();
    const nuevo_rut = $("#reasignar_rut").val();
    const nuevo_booking = $("#reasignar_booking").val();

    if (!nuevo_instructivo || !nuevo_cliente || nuevo_cliente === "No encontrado") {
        Swal.fire("Atención", "Debe buscar un instructivo válido primero", "warning");
        return;
    }

    Swal.fire({
        title: '¿Confirmar Reasignación?',
        html: `Esta solicitud pasará al Instructivo <b>${nuevo_instructivo}</b><br>Cliente: <b>${nuevo_cliente}</b>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, reasignar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            let matriz = new Array(1);
            matriz[0] = "solicitudesdepagoreasignar";
            matriz[1] = "id";
            matriz[2] = id_solicitud;
            matriz[3] = "instructivo";
            matriz[4] = nuevo_instructivo;
            matriz[5] = "cliente";
            matriz[6] = nuevo_cliente;
            matriz[7] = "rut_cliente";
            matriz[8] = nuevo_rut;
            matriz[9] = "booking";
            matriz[10] = nuevo_booking;

            let respuesta = callAjax(matriz, "app/ajax/solicitudesdepagoimpo.ajax.php");

            if (respuesta && respuesta.status == 200) {
                Swal.fire('Reasignado!', 'La solicitud ha sido reasignada con éxito.', 'success')
                    .then(() => {
                        location.reload();
                    });
            } else {
                Swal.fire('Error', 'No se pudo reasignar: ' + (respuesta.detalle || "Error desconocido"), 'error');
            }
        }
    });
}
