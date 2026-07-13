let tablaArchivos = null;

// Mapa de búsqueda (Lookup Table) para badges de estado DUS
const ESTADOS_DUS_BADGES = {
    2: '<span class="badge bg-primary">ACTIVO</span>',
    4: '<span class="badge bg-danger">ANULADO</span>'
};

$(document).ready(function () {
    _establecerFechasPorDefecto();
    cargarArchivosDUS();

    // Filtros dinámicos de búsqueda
    $("#fechaInicio, #fechaFin, #filtroEstado").on("change", function () {
        cargarArchivosDUS();
    });
});

/**
 * Inicializa los campos de fecha en la interfaz con un rango por defecto (últimos 6 meses).
 * @returns {Object} Rango de fechas { fechaInicio, fechaFin }
 */
function _establecerFechasPorDefecto() {
    let fechaInicio = $("#fechaInicio").val();
    let fechaFin = $("#fechaFin").val();

    if (!fechaInicio || !fechaFin) {
        const hoy = new Date();
        const haceSeisMeses = new Date(hoy);
        haceSeisMeses.setMonth(hoy.getMonth() - 6);

        const pad = (n) => String(n).padStart(2, '0');

        fechaInicio = `${haceSeisMeses.getFullYear()}-${pad(haceSeisMeses.getMonth() + 1)}-${pad(haceSeisMeses.getDate())}`;
        fechaFin = `${hoy.getFullYear()}-${pad(hoy.getMonth() + 1)}-${pad(hoy.getDate())}`;

        $("#fechaInicio").val(fechaInicio);
        $("#fechaFin").val(fechaFin);
    }

    return { fechaInicio, fechaFin };
}

/**
 * Renderiza el control HTML (botón de subir o grupo de acciones ver/reemplazar) de un archivo DUS.
 * Deshabilita acciones de carga/modificación si el DUS está anulado (estado 4).
 * @param {number} id_dus - ID del instructivo DUS.
 * @param {string} tipo - Tipo de archivo ('AT', 'LEG', 'FULL-SET').
 * @param {Object|null} archivo - Datos del archivo registrado en BD, si existe.
 * @param {number} dus_estado - Estado actual del DUS.
 * @returns {string} Markup HTML renderizado para la celda.
 */
function _renderColumnaArchivo(id_dus, tipo, archivo, dus_estado) {
    const yaSubido = archivo && archivo.archivo_estado == 2;
    const esAnulado = parseInt(dus_estado) === 4;

    // CASO 1: Archivo no se ha subido (Pendiente)
    if (!yaSubido) {
        if (esAnulado) {
            return `
                <div class="text-center">
                    <button class="btn btn-sm btn-light text-muted border-dashed shadow-none" 
                            disabled 
                            title="DUS Anulado - No se pueden subir documentos">
                        <i data-feather="slash" class="me-1"></i> Bloqueado
                    </button>
                </div>`;
        }
        return `
            <div class="text-center">
                <button class="btn btn-sm btn-light text-warning border-warning shadow-sm" 
                        title="Subir ${tipo}" 
                        onclick="abrirModalSubida('${tipo}', '${id_dus}', false)">
                    <i data-feather="upload-cloud" class="me-1"></i> Subir
                </button>
            </div>`;
    }

    // CASO 2: Archivo subido previamente
    if (esAnulado) {
        return `
            <div class="text-center">
                <div class="btn-group shadow-sm" role="group">
                    <a href="${archivo.ruta}" 
                       target="_blank" 
                       class="btn btn-sm btn-success" 
                       title="Ver ${tipo}">
                        <i data-feather="eye"></i>
                    </a>
                    <button class="btn btn-sm btn-light border" 
                            disabled 
                            title="DUS Anulado - No se pueden reemplazar documentos">
                        <i data-feather="slash" class="text-muted"></i>
                    </button>
                </div>
            </div>`;
    }

    return `
        <div class="text-center">
            <div class="btn-group shadow-sm" role="group">
                <a href="${archivo.ruta}" 
                   target="_blank" 
                   class="btn btn-sm btn-success" 
                   title="Ver ${tipo}">
                    <i data-feather="eye"></i>
                </a>
                <button class="btn btn-sm btn-light border" 
                        title="Reemplazar ${tipo}" 
                        onclick="abrirModalSubida('${tipo}', '${id_dus}', true)">
                    <i data-feather="refresh-cw" class="text-muted"></i>
                </button>
            </div>
        </div>`;
}

/**
 * Retorna el badge HTML correspondiente al estado de procesamiento del DUS.
 * @param {number} estado - Código de estado del DUS (2: ACTIVO, 4: ANULADO).
 * @returns {string} Badge HTML del estado.
 */
function _renderBadgeEstado(estado) {
    const cleanEstado = parseInt(estado, 10);
    return ESTADOS_DUS_BADGES[cleanEstado] || `<span class="badge bg-secondary">OTRO (${estado || 'S/I'})</span>`;
}

/**
 * Agrupa los registros de la API indexando las sub-archivos por su tipo bajo el id_dus correspondiente.
 * @param {Array} detalle - Listado plano de archivos devuelto por la API.
 * @returns {Object} Estructura agrupada por id_dus.
 */
function _agruparArchivos(detalle) {
    return detalle.reduce((acc, current) => {
        const id = current.id_dus;
        if (!acc[id]) {
            acc[id] = {
                id_dus: id,
                cliente: current.cliente,
                referencia: current.referencia,
                agente: current.agente,
                despacho: current.numerointernodedespacho,
                aduana: current.aduanadespacho,
                dv: current.aduanadv,
                dus_estado: current.dus_estado,
                fechaedt: current.fechaedt,
                archivos: {}
            };
        }
        acc[id].archivos[current.tipo_archivo] = current;
        return acc;
    }, {});
}

/**
 * Realiza la petición AJAX para listar los despachos y actualiza el DataTables.
 * Aplica filtros de fecha y estado de archivo, y alinea las columnas correctamente.
 */
function cargarArchivosDUS() {
    const { fechaInicio, fechaFin } = _establecerFechasPorDefecto();
    const estado = $("#filtroEstado").val();

    if (tablaArchivos === null) {
        tablaArchivos = initDataTable("#tablaArchivosDUS", { autoWidth: false, responsive: false });
    }

    // Feedback visual de carga en el botón de actualización
    const btnRefresco = $("button[onclick='cargarArchivosDUS()']");
    const iconoOriginal = btnRefresco.html();
    btnRefresco.prop("disabled", true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');

    const data = new FormData();
    data.append("listarArchivosDUS", "ok");
    data.append("fecha_inicio", fechaInicio);
    data.append("fecha_fin", fechaFin);
    data.append("estado", estado);

    $.ajax({
        url: "app/ajax/dusarchivo.ajax.php",
        method: "POST",
        data: data,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            btnRefresco.prop("disabled", false).html(iconoOriginal);
            tablaArchivos.clear();

            if (respuesta.status == 200 && respuesta.detalle) {
                const grupos = _agruparArchivos(respuesta.detalle);

                Object.values(grupos).forEach(g => {
                    const fechaZarpe = (g.fechaedt && g.fechaedt !== '0000-00-00') ? g.fechaedt : 'S/I';

                    // Alineación exacta de 10 columnas correspondientes a los headers del HTML
                    tablaArchivos.row.add([
                        g.id_dus,                                                               // 1. ID
                        `<span class="text-uppercase small">${g.cliente || 'Desconocido'}</span>`,// 2. Cliente
                        `<div class="text-center">${_renderBadgeEstado(g.dus_estado)}</div>`,   // 3. Status
                        `<span class="small">${g.referencia || 'S/R'}</span>`,                  // 4. Referencia
                        g.despacho || 'N/A',                                                    // 5. Despacho
                        g.aduana ? `${g.aduana}-${g.dv}` : 'N/A',                               // 6. DUS
                        `<span class="small">${fechaZarpe}</span>`,                             // 7. Zarpe
                        _renderColumnaArchivo(g.id_dus, "AT", g.archivos["AT"], g.dus_estado),   // 8. AT
                        _renderColumnaArchivo(g.id_dus, "LEG", g.archivos["LEG"], g.dus_estado), // 9. LEG
                        _renderColumnaArchivo(g.id_dus, "FULL-SET", g.archivos["FULL-SET"], g.dus_estado)// 10. FULL-SET
                    ]);
                });

                tablaArchivos.draw();
                feather.replace();
            }
        },
        error: function () {
            btnRefresco.prop("disabled", false).html(iconoOriginal);
            console.error("Error de comunicación con el servidor.");
        }
    });
}

/**
 * Abre el modal de subida de archivos y prepara los campos del formulario.
 * @param {string} tipo - Tipo de archivo ('AT', 'LEG', 'FULL-SET').
 * @param {number} id_dus - ID del instructivo DUS.
 * @param {boolean} yaSubido - Indica si el archivo ya fue subido previamente para confirmar reemplazo.
 */
function abrirModalSubida(tipo, id_dus, yaSubido) {
    $("#spanTipoArchivo").text(tipo);
    $("#tipo_archivo_upload").val(tipo);
    $("#id_dus_upload").val(id_dus);
    $("#ya_subido_hidden").val(yaSubido ? '1' : '0');
    $("#alertSubida").addClass("d-none");
    $("#inputArchivoDUS").val("");
    $("#modalSubirArchivo").modal("show");
}

/**
 * Gestiona el envío del formulario de subida, requiriendo confirmación si es un reemplazo.
 */
function procesarSubida() {
    const yaSubido = $("#ya_subido_hidden").val() === '1';

    if (yaSubido) {
        if (confirm("Ya existe un archivo cargado para este despacho. ¿Deseas reemplazarlo por el nuevo?")) {
            _ejecutarSubida();
        }
    } else {
        _ejecutarSubida();
    }
}

/**
 * Envía la petición AJAX multipart/form-data con el archivo PDF al endpoint de la API.
 * Bloquea botones de control durante la transacción y maneja la respuesta o errores.
 */
function _ejecutarSubida() {
    const id_dus = $("#id_dus_upload").val();
    const tipo = $("#tipo_archivo_upload").val();
    const fileInput = document.getElementById('inputArchivoDUS');
    const alertBox = $("#alertSubida");

    if (fileInput.files.length === 0) {
        alertBox.text("Por favor seleccione un archivo.").removeClass("d-none alert-success").addClass("alert-danger");
        return;
    }

    const formData = new FormData();
    formData.append("crearArchivo", "ok");
    formData.append("id_dus", id_dus);
    formData.append("tipo_archivo", tipo);
    formData.append("archivo", fileInput.files[0]);

    $("#btnConfirmarSubida").prop("disabled", true).text("Subiendo...");

    $.ajax({
        url: "app/ajax/dusarchivo.ajax.php",
        method: "POST",
        data: formData,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            console.log("Respuesta subida:", respuesta);
            $("#btnConfirmarSubida").prop("disabled", false).text("Subir Archivo");
            if (respuesta.status == 200) {
                alertBox.text("Archivo cargado exitosamente.").removeClass("d-none alert-danger").addClass("alert-success");
                setTimeout(() => {
                    $("#modalSubirArchivo").modal("hide");
                    cargarArchivosDUS();
                }, 1500);
            } else {
                const errorMsg = respuesta.detalle || JSON.stringify(respuesta) || "Error desconocido";
                alertBox.text("Error: " + errorMsg).removeClass("d-none alert-success").addClass("alert-danger");
            }
        },
        error: function (xhr, status, error) {
            console.error("Error AJAX:", xhr.responseText, error);
            $("#btnConfirmarSubida").prop("disabled", false).text("Subir Archivo");
            alertBox.text("Error de comunicación con el servidor.").removeClass("d-none alert-success").addClass("alert-danger");
        }
    });
}
