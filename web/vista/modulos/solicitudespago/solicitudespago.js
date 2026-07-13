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
            url: "app/ajax/subir_archivo.php",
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

                callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");
                console.log(`[Adjuntos] Archivo ${i + 1} de ${files.length} (${nombreadjunto}) procesado correctamente.`);
            },
            error: function () {
                console.error("Error al subir el archivo: " + files[i].name);
            }
        });
    }

    // Al finalizar el bucle (todos los archivos cargados)
    cargaTablaAdjuntos(); // Refrescar la tabla una sola vez

    if (marcarPagadoPendiente) {
        proceso("2");        // Disparar el aviso de pago una sola vez con TODOS los adjuntos
        marcarPagadoPendiente = false;
    }
}

/**
 * Carga y renderiza la lista de archivos adjuntos asociados a una solicitud.
 */
function cargaTablaAdjuntos() {

    const $tablaAdjuntos = $("#tablaDetalleAdjuntos tbody");
    $tablaAdjuntos.empty();

    const indice = $("#indice").val();

    let matriz = new Array(1);
    matriz[0] = "obtAdjuntos";
    matriz[1] = "id";
    matriz[2] = indice;

    let respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");

    if (respuesta == "SN" || !respuesta || respuesta.status === 404) { return; }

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

            callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");
            cargaTablaAdjuntos();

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

    // Inicializar DataTable con orden múltiple: Fecha DESC, luego Cantidad DESC
    let tabladsp = initDataTable("#tablaSolicitudesPago");
    tabladsp.order([[3, 'desc'], [0, 'desc']]).draw();

    let matriz = new Array(1);
    matriz[0] = "obtsolicitudesdepagopanel";
    let respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");

    if (typeof respuesta === "string" || !Array.isArray(respuesta) || (respuesta && respuesta.status && respuesta.status != 200)) {
        tabladsp.clear().draw();
        return;
    }

    let claves = Object.keys(respuesta);
    console.info(`[Listado] Se cargaron ${claves.length} Órdenes de Trabajo (OT) con solicitudes.`);
    tabladsp.clear().draw();

    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        // Determinar texto según cantidad
        let cantidadSolicitudesPorOT = respuesta[clave].cantidad == 0
            ? '<span class="text-danger small">0 Solicitudes</span>'
            : '<span class="text-success small">' + respuesta[clave].cantidad + ' Solicitudes</span>';

        let detDepActualizar = '<button class="btn btn-outline-secondary btn-xs" type="button" onclick="btndetSolicitudpago(' + respuesta[clave].id + ')">VER</button>';
        tabladsp.row
            .add([
                respuesta[clave].ot,
                respuesta[clave].nombrepuerto,
                respuesta[clave].nombrenave,
                cantidadSolicitudesPorOT,
                respuesta[clave].fechamodificacion,
                detDepActualizar,
            ])
            .draw(false);
    }
    feather.replace();
}

/**
 * Redirige al detalle de la solicitud de pago de una OT.
 * @param {number|string} id - ID de la Orden de Trabajo.
 */
function btndetSolicitudpago(id) { window.location = "solicitudespago-detalle-" + id; }

/**
 * Redirige al formulario de actualización de una solicitud de pago específica.
 * @param {number|string} id - ID de la Solicitud de Pago.
 */
function btnActSolicitudpago(id) { window.location = "solicitudespago-update-" + id; }

/**
 * Redirige al formulario de creación de una nueva solicitud de pago.
 * @param {number|string} id - ID de la Orden de Trabajo.
 */
function btnNuevoSolicitudpago(id) { window.location = "solicitudespago-create-" + id; }

/**
 * Pre-carga los selectores (dropdowns) en el formulario de creación de solicitudes de pago.
 */
function cargaSolicitudespagocreate() {

    const id = $("#indice").val();
    let matriz = new Array(1);
    let respuesta, respuesta1, respuesta2, respuesta3;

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

/**
 * Carga el formulario de actualización de solicitud de pago con los datos existentes.
 */
function cargaSolicitudespagoupdate() {
    console.log("Cargando formulario de actualización...");

    const id = $("#indice").val();
    let matriz = new Array(1);
    let respuesta, respuesta1, respuesta2, respuesta3;

    matriz[0] = "obtinstructivos";
    matriz[1] = "id";
    matriz[2] = id;
    respuesta = callAjaxSelectID(matriz, "app/ajax/solicitudesdepago.ajax.php");
    $("#instructivo").prepend(respuesta);

    matriz = new Array(1);
    matriz[0] = "obtbooking2";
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

    const indice = $("#indice").val();

    matriz = new Array(1);
    matriz[0] = "obtsolicituddetalle";
    matriz[1] = "id";
    matriz[2] = indice;
    respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");

    // Validación temprana para evitar errores de renderizado si no hay respuesta
    if (!respuesta || respuesta === "SN" || !respuesta[0]) {
        console.error("Error: No se pudo obtener el detalle de la solicitud.");
        return;
    }

    // Asignación en caché del DOM (optimización de lectura)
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
    $("#rut_cliente").val(respuesta[0].rut_cliente);
    $("#banco").val(respuesta[0].nombrebanco);
    $("#tipocuenta").val(respuesta[0].nombretipocuenta);
    $("#cuenta").val(respuesta[0].numero);
    $("#tiposervicio").val(respuesta[0].tiposervicio);
    $("#notas").val(respuesta[0].obs);
    $("#nombrebroker").val(respuesta[0].nombrebroker || "-");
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

    // Lógica de botones según el estado
    // estado 1: Borrador, 2: Enviado, 3: Anulada, 4: Pagada, 0: Eliminada
    if (estadoActual == "1") {
        // En borrador se puede eliminar, pero no anular
        $("#btnEliminar").show();
        $("#btn3").hide().prop("disabled", true).addClass("disabled").attr("title", "Solo se puede anular una solicitud enviada");
        $("#btn2").prop("disabled", false).removeClass("disabled").removeAttr("title");
    } else if (estadoActual == "2") {
        // Enviado: Se puede anular, pero no eliminar
        $("#btnEliminar").hide();
        $("#btn3").show().prop("disabled", false).removeClass("disabled").removeAttr("title");
        $("#btn2").prop("disabled", false).removeClass("disabled").removeAttr("title");
    } else if (estadoActual == "3" || estadoActual == "4") {
        // Anulada o Pagada: No se puede eliminar ni anular
        $("#btnEliminar").hide();
        $("#btn3").show().prop("disabled", true).addClass("disabled").attr("title", estadoActual == "3" ? "La solicitud ya está anulada" : "No se puede anular una solicitud pagada");
        $("#btn2").prop("disabled", true).addClass("disabled").attr("title", estadoActual == "3" ? "La solicitud está anulada" : "Esta solicitud ya ha sido marcada como pagada");
    } else if (estadoActual == "0") {
        // Eliminada
        // Mostrar botones pero deshabilitados para mantener UI
        $("#btnEliminar").show().prop("disabled", true).addClass("disabled").attr("title", "Solicitud eliminada");
        $("#btn1").show().prop("disabled", true).addClass("disabled").attr("title", "Solicitud eliminada");
        $("#btn2").show().prop("disabled", true).addClass("disabled").attr("title", "Solicitud eliminada");
        $("#btn3").show().prop("disabled", true).addClass("disabled").attr("title", "Solicitud eliminada");
        $("#btn4").show().prop("disabled", true).addClass("disabled").attr("title", "Solicitud eliminada");
        $("#btnReversar").show().prop("disabled", true).addClass("disabled").attr("title", "Solicitud eliminada");
        
        // Modo Lectura forzado
        $("input, select, textarea").prop("disabled", true);
    } else {
        // Fallback para otros estados no reconocidos
        $("#btnEliminar").hide();
        $("#btn3").hide().prop("disabled", true);
    }

    // btnAdjuntar solo debe estar habilitado DESPUÉS de pagar.
    if (estadoActual == "4") {
        $("#btnAdjuntar").prop("disabled", false).removeClass("disabled").removeAttr("title");
    } else {
        $("#btnAdjuntar").prop("disabled", true).addClass("disabled").attr("title", "Debe marcar como pagado para adjuntar documentos adicionales");
    }

    cargaTablaAdjuntos();
}

/**
 * Actualiza la información vinculada al instructivo/booking seleccionado.
 */
function actconbooking() {
    const instructivo = $("#instructivo").val();
    $("#booking").val(instructivo);
    const ot = $("#indice").val();
    $("#ot").val(ot);

    let matriz = new Array();
    matriz[0] = "obtinfosolicitudes";
    matriz[1] = "instructivo";
    matriz[2] = instructivo;

    let respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");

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

    let respuesta = callAjaxSelectID(matriz, "app/ajax/solicitudesdepago.ajax.php");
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

    let respuesta = callAjaxSelectID(matriz, "app/ajax/solicitudesdepago.ajax.php");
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

    let respuesta = callAjaxSelectID(matriz, "app/ajax/solicitudesdepago.ajax.php");
    $("#cuenta").prepend(respuesta);
}

/**
 * Guarda una nueva solicitud de pago de forma asíncrona validando campos requeridos.
 */
function grabarSolicitudDetalle() {
    const booking = $('#booking option:selected').text();
    const estado = $('#estado').val();
    const prioridad = $('#prioridad').val();
    const instructivo = $('#instructivo').val();
    const cliente = $('#cliente').val();
    const motonave = $('#motonave').val();
    const tipoembarque = $('#tipoembarque').val();
    const ot = $('#ot').val();
    const servicio = $('#servicio').val();
    const cantidad = $('#cantidad').val();
    const monto = $('#monto').val();
    const proveedor = $('#proveedor').val();
    const correo = $('#correo').val();
    const rut = $('#rut').val();
    const rut_cliente = $('#rut_cliente').val();
    const banco = $('#banco').val();
    const tipocuenta = $('#tipocuenta').val();
    const cuenta = $('#cuenta').val();
    const tiposervicio = $('#tiposervicio').val();
    const notas = $('#notas').val();

    let auxValidacion = "";

    auxValidacion += validar_espacio(cantidad, "cantidad", "cantidad");
    auxValidacion += validar_numero(cantidad, "cantidad", "cantidad");
    auxValidacion += validar_espacio(monto, "monto", "monto");
    auxValidacion += validar_select(servicio, "servicio", "servicio");
    auxValidacion += validar_select(proveedor, "proveedor", "proveedor");
    auxValidacion += validar_select(banco, "banco", "banco");
    auxValidacion += validar_select(tipocuenta, "tipocuenta", "tipocuenta");
    auxValidacion += validar_select(cuenta, "cuenta", "cuenta");
    auxValidacion += validar_select(tiposervicio, "tiposervicio", "tiposervicio");

    // Early Exit ante fallo de validación
    if (auxValidacion != "") { return; }

    let matriz = new Array(1);
    matriz[0] = "nuevosolicitudesdepago";
    matriz[1] = "booking";
    matriz[2] = booking;
    matriz[3] = "estado";
    matriz[4] = estado;
    matriz[5] = "prioridad";
    matriz[6] = prioridad;
    matriz[7] = "instructivo";
    matriz[8] = instructivo;
    matriz[9] = "cliente";
    matriz[10] = cliente;
    matriz[11] = "motonave";
    matriz[12] = motonave;
    matriz[13] = "tipoembarque";
    matriz[14] = tipoembarque;
    matriz[15] = "ot";
    matriz[16] = ot;
    matriz[17] = "servicio";
    matriz[18] = servicio;
    matriz[19] = "cantidad";
    matriz[20] = cantidad;
    matriz[21] = "monto";
    matriz[22] = monto;
    matriz[23] = "proveedor";
    matriz[24] = proveedor;
    matriz[25] = "correo";
    matriz[26] = correo;
    matriz[27] = "rut";
    matriz[28] = rut;
    matriz[29] = "rut_cliente";
    matriz[30] = rut_cliente;
    matriz[31] = "banco";
    matriz[32] = banco;
    matriz[33] = "tipocuenta";
    matriz[34] = tipocuenta;
    matriz[35] = "cuenta";
    matriz[36] = cuenta;
    matriz[37] = "tiposervicio";
    matriz[38] = tiposervicio;
    matriz[39] = "notas";
    matriz[40] = notas;

    let respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");

    console.log(respuesta);

    if (respuesta["status"] == "200") {
        let id = respuesta.detalle[0].id;
        console.log(`[Grabación] Solicitud creada con éxito (ID interno: ${id}). Redirigiendo...`);
        window.location = "solicitudespago-update-" + id;
    } else if (respuesta["status"] == "403" && respuesta["detalle"] === "REQUIRE_ADMIN_OVERRIDE") {
        Swal.fire({
            title: 'Atención Administrador: Zarpe Vencido',
            text: respuesta["mensaje"],
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, crear bajo mi responsabilidad',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                matriz.push("admin_override", "1");
                let respForzada = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");
                if (respForzada["status"] == "200") {
                    let idForzado = respForzada.detalle[0].id;
                    window.location = "solicitudespago-update-" + idForzado;
                } else {
                    console.error("[Grabación] Error al crear la solicitud forzada.", respForzada);
                    alert(respForzada.detalle || "Error al forzar la creación");
                }
            }
        });
    } else {
        console.error("[Grabación] Error al crear la solicitud: Código duplicado o fallo en inserción.", respuesta);
        alert(respuesta.detalle || "Codigo ya existe en la BD o error de inserción");
    }
}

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

    let respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");
    if (respuesta["status"] == "200") {
        console.log(`[Actualización] Solicitud ID: ${indice} actualizada exitosamente.`);
        mnsActOk("AVISOS", "Actualizado Correctamente.", "");
        window.location = "solicitudespago-update-" + indice;
    } else {
        console.error(`[Actualización] Error al actualizar la solicitud ID: ${indice}`, respuesta);
        let dbError = JSON.stringify(respuesta);
        mnsActOk("ERROR AL ACTUALIZAR", "Respuesta del servidor: " + dbError, "error");
    }
}

/**
 * Carga el listado de solicitudes detalladas para una Orden de Trabajo en el DataTable.
 */
function cargasolicitudesdepagodetalle() {

    const indice = $("#indice").val();
    let tabladsp = initDataTable("#tablaSolicitudesPagoDetalle");

    let matriz = new Array(1);
    matriz[0] = "obtsolicitidesdetalle";
    matriz[1] = "id";
    matriz[2] = indice;

    let respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");

    // Verificar problemas con la respuesta antes de poblar la tabla
    if (typeof respuesta === "string" || !Array.isArray(respuesta) || (respuesta && respuesta.status && respuesta.status != 200)) {
        tabladsp.clear().draw();
        return;
    }

    let claves = Object.keys(respuesta);
    console.info(`[Detalle] Cargando ${claves.length} detalle(s) para la OT ${indice}`);
    tabladsp.clear().draw();

    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];
        let auxestado = "EN PROCESO";

        // Asignación de Badges para mejorar UI visual (usando clases bg- para bootstrap 5)
        if (respuesta[clave].estado == "0") { auxestado = '<span class="badge bg-dark">ELIMINADO</span>'; }
        if (respuesta[clave].estado == "1") { auxestado = '<span class="badge bg-secondary">BORRADOR</span>'; }
        if (respuesta[clave].estado == "2") { auxestado = '<span class="badge bg-info">CORREO ENVIADO</span>'; }
        if (respuesta[clave].estado == "3") { auxestado = '<span class="badge bg-danger">ANULADO</span>'; }
        if (respuesta[clave].estado == "4") { auxestado = '<span class="badge bg-success">PAGADO</span>'; }

        let detDepActualizar = '<button class="btn btn-blue btn-xs" type="button" onclick="btnActSolicitudpago(' + respuesta[clave].id + ')">' + (respuesta[clave].estado == "0" ? 'VER' : 'EDITAR') + '</button>';
        tabladsp.row
            .add([
                respuesta[clave].id,
                respuesta[clave].cliente,
                respuesta[clave].nombrebroker || '-',
                respuesta[clave].bookingfinal,
                respuesta[clave].cantidad,
                respuesta[clave].monto,
                auxestado,
                detDepActualizar,
            ])
            .draw(false);
    }
    feather.replace();
}

/**
 * Ejecuta transiciones de estado para solicitudes (Enviada, Pagada, Anulada) y notifica vía Ajax.
 * @param {string} opcion - Código de operación a ejecutar (ej. "1"=Correo, "2"=Pagada).
 */
function proceso(opcion) {

    const indice = $("#indice").val();
    const aviso = "7"; // aviso de creacion de 7

    console.info(`[Transición] Ejecutando operación de estado '${opcion}' sobre ID: ${indice}`);

    // Testing sin enviar correos reales
    if (opcion == "7_test" || opcion == "7_test_anulacion") {
        let matriz = new Array(1);
        matriz[0] = "avisoSolicitudes";
        matriz[1] = "indice";
        matriz[2] = indice;
        matriz[3] = "aviso";
        matriz[4] = opcion;
        matriz[5] = "estado";
        matriz[6] = $("#estadosolicitud").val();

        let respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");
        if (respuesta && respuesta["detalle"] == "SI") { mnsActOk("AVISOS", "[TEST] Correo enviado correctamente.", ""); }
        else { mnsActOk("AVISOS", "[TEST] Error: " + (respuesta ? respuesta["detalle"] : "Sin respuesta"), ""); }
        return;
    }

    const auxestado = $("#estadosolicitud").val();
    let dspestado = "";
    let matriz, respuesta;

    // Envio Correo
    if (opcion == "1") {
        if (auxestado == "4") {
            dspestado = "4";
        } else {
            dspestado = "2";
        }
        matriz = new Array(1);
        matriz[0] = "avisoSolicitudes";
        matriz[1] = "indice";
        matriz[2] = indice;
        matriz[3] = "aviso";
        matriz[4] = aviso;
        matriz[5] = "estado";
        matriz[6] = dspestado;

        respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");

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

        respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");
        mnsActOk("AVISOS", "Marcando como Pagada.", "");

        if (respuesta["detalle"] == "SI") { mnsActOk("AVISOS", "Correo enviado correctamente.", ""); }
        if (respuesta["detalle"] == "NO") { mnsActOk("AVISOS", "Correo NO ha sido enviado, problemas en la generacion de la informacion.", ""); }
        if (respuesta["detalle"] == "NO2") { mnsActOk("AVISOS", "Correo NO ha sido enviado, problemas al enviar.", ""); }

        setTimeout(function () { window.location = "solicitudespago-update-" + indice; }, 2000);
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

        respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");

        if (respuesta["detalle"] == "SI") { mnsActOk("AVISOS", "Correo de anulación enviado correctamente.", ""); }
        if (respuesta["detalle"] == "NO") { mnsActOk("AVISOS", "Correo NO ha sido enviado, problemas en la generacion de la informacion.", ""); }
        if (respuesta["detalle"] == "NO2") { mnsActOk("AVISOS", "Correo NO ha sido enviado, problemas al enviar.", ""); }

        setTimeout(function () { window.location = "solicitudespago-update-" + indice; }, 1000);
    }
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

    let respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");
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

    let respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");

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

            let respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");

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



/**
 * Elimina (borrado lógico) una solicitud en estado Borrador
 */
function eliminarSolicitud() {
    Swal.fire({
        title: '¿Eliminar Solicitud?',
        text: "La solicitud será eliminada permanentemente.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            let matriz = new Array();
            matriz[0] = "eliminarSolicitudPago";
            matriz[1] = "id";
            matriz[2] = $("#indice").val();
            
            let respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");
            
            if (respuesta && respuesta.status == 200) {
                Swal.fire('Eliminado', 'La solicitud fue eliminada con éxito.', 'success').then(() => {
                    window.location = "solicitudespago";
                });
            } else {
                Swal.fire('Error', respuesta ? respuesta.detalle : 'No se pudo eliminar la solicitud.', 'error');
            }
        }
    });
}
