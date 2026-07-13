/**
 * Gestiona la visibilidad y navegación de los paneles en la interfaz (instructivos).
 * @param {string|null} opc - El número del panel a mostrar. Por defecto '1'.
 */
function toggleNavPanelInstructivo(opc) {
    const navs = ["#nav1", "#nav2"];
    const ps = ["#p1", "#p2"];

    // Recuperar opción desde localStorage
    const storedOpc = localStorage.getItem("selectedOpc");

    // Asignación segura del parámetro
    let currentOpc = opc || storedOpc || "1";

    if (isNaN(currentOpc) || parseInt(currentOpc) < 1 || parseInt(currentOpc) > navs.length) {
        currentOpc = "1";
    }

    // Iteración para controlar la visibilidad del DOM
    for (let i = 0; i < navs.length; i++) {
        if ((i + 1).toString() === currentOpc) {
            $(navs[i]).show();
            $(ps[i]).addClass("active");
        } else {
            $(navs[i]).hide();
            $(ps[i]).removeClass("active");
        }
    }

    localStorage.setItem("selectedOpc", currentOpc);

    if (currentOpc === "8") {
        actTotalesCal();
    }
}

document.addEventListener("DOMContentLoaded", function () {
    toggleNavPanelInstructivo(null);
});

/**
 * Abre el modal para ingresar un nuevo documento adjunto.
 */
function agregarAdjunto() {
    $("#modalAdjunto").modal("show");
}

/**
 * Gestiona la subida de un archivo adjunto enviando un FormData al backend.
 */
function subirAdj() {
    $("#modalAdjunto").modal("hide");

    // Captura de elementos DOM
    const nombreArchivo = $("#nombreadjunto").val();
    const archivo = $("#archivo")[0].files[0];
    const indice = $("#indice").val();

    // Preparación del payload multipart
    const formData = new FormData();
    formData.append("nombre", nombreArchivo);
    formData.append("archivo", archivo);
    formData.append("indice", indice);

    console.info(`[SP] Iniciando subida de archivo: ${nombreArchivo}`);

    $.ajax({
        url: "app/ajax/subir_archivo.php",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function (data) {
            // Registro en la base de datos tras subida física
            const matriz = [
                "nuevoAdjunto",
                "indice", indice,
                "nombre", nombreArchivo,
                "ruta", data
            ];

            const respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");
            console.info("[SP] Archivo subido y registrado exitosamente:", respuesta);
            cargaTablaAdjuntos();
        },
        error: function (xhr, status, error) {
            console.error("[SP] Error de red al subir archivo adjunto:", status, error);
        }
    });
}

/**
 * Carga y renderiza la tabla de documentos adjuntos asociados a una solicitud de pago.
 */
function cargaTablaAdjuntos() {
    const tabladsp = $("#tablaDetalleAdjuntos").DataTable({ bDestroy: true });
    const indice = $("#indice").val();

    // Payload de consulta
    const matriz = [
        "obtAdjuntos",
        "id", indice
    ];

    const respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");

    if (respuesta === "SN" || !respuesta) return;

    // Detectar la estructura del JSON devuelto
    let dataArr = [];
    if (Array.isArray(respuesta)) {
        dataArr = respuesta;
    } else if (respuesta && respuesta.detalle && Array.isArray(respuesta.detalle)) {
        dataArr = respuesta.detalle;
    } else if (respuesta && typeof respuesta === 'object' && respuesta.status != 404) {
        dataArr = Object.values(respuesta).filter(item => typeof item === 'object' && item !== null && item.id !== undefined);
    }

    tabladsp.clear().draw();
    console.info(`[SP] Cantidad de adjuntos procesados: ${dataArr.length}`);

    for (let i = 0; i < dataArr.length; i++) {
        const item = dataArr[i];
        if (!item || item.id === undefined || item.id === null) continue;

        // La carpeta física se nombra con el 'indice' (OT de la solicitud), no con el ID del adjunto.
        const descargar = `solicitudesdepago/${indice}/${item.ruta}`;

        tabladsp.row.add([
            item.id,
            item.nombre,
            `<a href="${descargar}" download="${item.ruta}">Descargar archivo</a>`
        ]).draw(false);
    }
}
/**
 * Obtiene y renderiza el listado principal de solicitudes activas.
 */
function cargaSolicitudes() {
    const tabladsp = initDataTable("#tablaDetalle");

    // Fetch inicial
    const matriz = ["obtcertificacion"];
    const respuesta = callAjax(matriz, "app/ajax/certificacion.ajax.php");

    if (!respuesta || typeof respuesta !== 'object') return;

    const claves = Object.keys(respuesta);
    tabladsp.clear().draw();

    console.info(`[SP] Renderizando ${claves.length} solicitudes principales.`);

    for (let i = 0; i < claves.length; i++) {
        const clave = claves[i];
        const item = respuesta[clave];
        if (!item || !item.id) continue;

        const detDepActualizar = `<button class="btn btn-blue btn-xs" type="button" onclick="btndetSolicitudpago(${item.id})">EDITAR</button>`;

        tabladsp.row.add([
            item.ot || '-',
            item.nombrepuerto || '-',
            item.nombrenave || '-',
            item.fechamodificacion || '-',
            detDepActualizar
        ]).draw(false);
    }
    feather.replace();
}

/**
 * Redirecciones de navegación a nivel de módulo.
 * @param {number} id - Identificador del registro.
 */
function btndetSolicitudpago(id) { window.location = `solicitudesdepago-detalle-${id}`; }
function btnActSolicitudpago(id) { window.location = `solicitudesdepago-update-${id}`; }
function btnNuevoSolicitudpago(id) { window.location = `solicitudesdepago-create-${id}`; }

/**
 * Inicializa la vista de creación cargando las colecciones de datos auxiliares.
 */
function cargaSolicitudespagocreate() {
    const id = $("#indice").val();
    console.info(`[SP] Inicializando formulario de creación. Índice: ${id}`);

    // Carga de comboboxes dinámicos
    const matrizBooking = ["obtbooking", "id", id];
    const respuestaBooking = callAjaxSelectID(matrizBooking, "app/ajax/solicitudesdepago.ajax.php");
    $("#booking").prepend(respuestaBooking);

    const respuestaProveedores = callAjaxSelect("obtproveedoresselect", "app/ajax/solicitudesdepago.ajax.php");
    $("#proveedor").prepend(respuestaProveedores);

    const respuestaServicios = callAjaxSelect("obtserviciosselect", "app/ajax/solicitudesdepago.ajax.php");
    $("#servicio").prepend(respuestaServicios);

    const respuestaTipoServicios = callAjaxSelect("obttiposerviciosselect", "app/ajax/solicitudesdepago.ajax.php");
    $("#tiposervicio").prepend(respuestaTipoServicios);

    $("#banco").empty();
}

/**
 * Inicializa la vista de actualización cargando las colecciones y valores iniciales.
 */
function cargaSolicitudespagoupdate() {
    console.info("[SP] Inicializando formulario de actualización.");

    // Poblamiento de selects
    const respuestaProveedores = callAjaxSelect("obtproveedoresselect", "app/ajax/solicitudesdepago.ajax.php");
    $("#proveedor").prepend(respuestaProveedores);

    const respuestaServicios = callAjaxSelect("obtserviciosselect", "app/ajax/solicitudesdepago.ajax.php");
    $("#servicio").prepend(respuestaServicios);

    const respuestaTipoServicios = callAjaxSelect("obttiposerviciosselect", "app/ajax/solicitudesdepago.ajax.php");
    $("#tiposervicio").prepend(respuestaTipoServicios);

    const indice = $("#indice").val();

    // Rehidratación del broker (despachador) asociado a la solicitud
    const matrizdet = ["obtsolicituddetalle", "id", indice];
    const respuestadet = callAjax(matrizdet, "app/ajax/solicitudesdepago.ajax.php");

    if (respuestadet && respuestadet[0]) {
        $("#nombrebroker").val(respuestadet[0].nombrebroker || "-");
    }
}
/**
 * Actualiza los datos base del DOM según el booking seleccionado.
 */
function actconbooking() {
    const instructivo = $("#booking").val();
    const ot = $("#indice").val();

    // Sincronización del formulario
    $("#instructivo").val(instructivo);
    $("#ot").val(ot);

    const matriz = ["obtinfosolicitudes", "instructivo", instructivo];
    const respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");

    if (respuesta && respuesta[0]) {
        $("#cliente").val(respuesta[0].nombreexportador || "");
        $("#motonave").val(respuesta[0].nombrenave || "");
        $("#nombrebroker").val(respuesta[0].nombrebroker || "-");
    }
}

/**
 * Carga el combo de bancos dependiente del proveedor seleccionado.
 */
function actbanco() {
    const proveedorSelect = $("#proveedor").find('option:selected');
    const correo = proveedorSelect.data('correo') || "";
    const rut = proveedorSelect.data('rut') || "";

    $("#correo").val(correo);
    $("#rut").val(rut);

    // Reinicio de combos hijos en cascada
    $("#banco").empty();
    $("#tipocuenta").empty();
    $("#cuenta").empty();

    const idProveedor = $("#proveedor").val();
    const matriz = ["obtbancosproveedor", "id", idProveedor];
    const respuesta = callAjaxSelectID(matriz, "app/ajax/solicitudesdepago.ajax.php");

    $("#banco").prepend(respuesta);
}

/**
 * Carga los tipos de cuenta asociados a un banco y proveedor.
 */
function acttipocuenta() {
    const proveedor = $("#proveedor").val();
    const banco = $("#banco").val();

    // Reinicio de combos hijos
    $("#cuenta").empty();
    $("#tipocuenta").empty();

    const matriz = [
        "obttipocuentaproveedor",
        "proveedor", proveedor,
        "banco", banco
    ];
    const respuesta = callAjaxSelectID(matriz, "app/ajax/solicitudesdepago.ajax.php");

    $("#tipocuenta").prepend(respuesta);
}

/**
 * Carga las cuentas asociadas al tipo de cuenta y banco del proveedor.
 */
function actcuenta() {
    const proveedor = $("#proveedor").val();
    const banco = $("#banco").val();
    const tipocuenta = $("#tipocuenta").val();

    $("#cuenta").empty();

    const matriz = [
        "obtcuentaproveedor",
        "proveedor", proveedor,
        "banco", banco,
        "tipocuenta", tipocuenta
    ];
    const respuesta = callAjaxSelectID(matriz, "app/ajax/solicitudesdepago.ajax.php");

    $("#cuenta").prepend(respuesta);
}

/**
 * Valida y persiste la creación de un nuevo registro de Solicitud de Pago.
 */
function grabarSolicitudDetalle() {
    // Lectura de inputs del DOM
    const booking = $('#booking').val();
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
    const banco = $('#banco').val();
    const tipocuenta = $('#tipocuenta').val();
    const cuenta = $('#cuenta').val();
    const tiposervicio = $('#tiposervicio').val();
    const notas = $('#notas').val();

    // Validación de obligatoriedad (Frontend estricto)
    let auxValidacion = "";
    auxValidacion += validar_select(booking, "booking", "booking");
    auxValidacion += validar_select(estado, "estado", "estado");
    auxValidacion += validar_select(prioridad, "prioridad", "prioridad");
    auxValidacion += validar_espacio(cantidad, "cantidad", "cantidad");
    auxValidacion += validar_numero(cantidad, "cantidad", "cantidad");
    auxValidacion += validar_espacio(monto, "monto", "monto");
    auxValidacion += validar_select(servicio, "servicio", "servicio");
    auxValidacion += validar_select(proveedor, "proveedor", "proveedor");
    auxValidacion += validar_select(banco, "banco", "banco");
    auxValidacion += validar_select(tipocuenta, "tipocuenta", "tipocuenta");
    auxValidacion += validar_select(cuenta, "cuenta", "cuenta");
    auxValidacion += validar_select(tiposervicio, "tiposervicio", "tiposervicio");

    if (auxValidacion !== "") return;

    // Payload plano de guardado
    const matriz = [
        "nuevoSolicitudesdepago",
        "booking", booking,
        "estado", estado,
        "prioridad", prioridad,
        "instructivo", instructivo,
        "cliente", cliente,
        "motonave", motonave,
        "tipoembarque", tipoembarque,
        "ot", ot,
        "servicio", servicio,
        "cantidad", cantidad,
        "monto", monto,
        "proveedor", proveedor,
        "correo", correo,
        "rut", rut,
        "banco", banco,
        "tipocuenta", tipocuenta,
        "cuenta", cuenta,
        "tiposervicio", tiposervicio,
        "notas", notas
    ];

    const respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");
    console.info("[SP] Respuesta de guardado API:", respuesta);

    // Redirección o Error
    if (respuesta?.status == 200 && respuesta.detalle?.[0]) {
        const id = respuesta.detalle[0].id;
        console.info(`[SP] Solicitud creada exitosamente con ID: ${id}`);
        window.location = `solicitudesdepago-update-${id}`;
    } else if (respuesta?.status == 403) {
        Swal.fire({
            icon: 'error',
            title: 'Acción Bloqueada',
            text: respuesta.detalle || 'La acción no está permitida.'
        });
    } else {
        console.warn("[SP] Fallo al guardar la solicitud de pago.", respuesta);
        alert("Código ya existe en la BD o error interno");
    }
}

/**
 * Renderiza la tabla de detalles hijos para una solicitud específica.
 */
function cargasolicitudesdepagodetalle() {
    const indice = $("#indice").val();
    const tabladsp = initDataTable("#tablaDetalle");

    const matriz = ["obtsolicitidesdetalle", "id", indice];
    const respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");

    if (respuesta === "SN" || !respuesta) return;

    const claves = Object.keys(respuesta);
    tabladsp.clear().draw();

    for (let i = 0; i < claves.length; i++) {
        const clave = claves[i];
        const item = respuesta[clave];
        if (!item || !item.id) continue;

        const detDepActualizar = `<button class="btn btn-blue btn-xs" type="button" onclick="btnActSolicitudpago(${item.id})">EDITAR</button>`;

        tabladsp.row.add([
            item.ot,
            item.nombrebroker || '-',
            item.cliente,
            item.bookingfinal,
            item.cantidad,
            item.monto,
            detDepActualizar,
        ]).draw(false);
    }
    feather.replace();
}
