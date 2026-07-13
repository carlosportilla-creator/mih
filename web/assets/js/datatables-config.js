// Mapa para el seguimiento de tooltips activos y prevención de fugas de memoria (Memory Leaks)
const activeTooltipsMap = new Map();

/**
 * Limpia las instancias de tooltips cuyos elementos asociados ya no existen en el DOM.
 * Esto evita el crecimiento desmedido de objetos huérfanos en memoria.
 */
function cleanupOrphanedTooltips() {
    for (const [element, tooltipInstance] of activeTooltipsMap.entries()) {
        if (!document.contains(element)) {
            try {
                tooltipInstance.dispose();
            } catch (error) {
                // Se ignoran errores si la instancia ya fue destruida previamente
            }
            activeTooltipsMap.delete(element);
        }
    }
}

/**
 * Inicializa tooltips en todos los elementos que contienen data-bs-toggle="tooltip".
 * Soporta aislamiento de contexto para evitar escanear el document global de forma innecesaria.
 *
 * @param {HTMLElement|jQuery|Document} container - Contenedor raíz para buscar elementos (aislamiento de contexto).
 */
function initTooltips(container = document) {
    cleanupOrphanedTooltips();

    const rootElement = container instanceof jQuery ? container[0] : container;
    if (!rootElement) return;

    const tooltipTriggerElements = rootElement.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltipTriggerElements.forEach((el) => {
        // Si ya existe un tooltip activo para este elemento, se destruye antes de crear el nuevo
        if (activeTooltipsMap.has(el)) {
            try {
                activeTooltipsMap.get(el).dispose();
            } catch (error) {
                // Control preventivo
            }
            activeTooltipsMap.delete(el);
        }

        const tooltipInstance = new bootstrap.Tooltip(el);
        activeTooltipsMap.set(el, tooltipInstance);
    });
}

/**
 * Función base para la configuración de DataTable.
 * Incluye la configuración común entre todas las instancias de DataTable.
 *
 * @param {string} selector - Selector de la tabla a inicializar.
 * @param {string} domConfig - Configuración DOM personalizada para la instancia.
 * @param {Array} buttonsConfig - Configuración de botones específica (puede ser vacío).
 * @param {object} options - Opciones adicionales opcionales para casos específicos.
 * @returns {object} - Instancia de DataTable inicializada.
 */
function configureDataTable(selector, domConfig, buttonsConfig, options = {}) {
    // Configuración base altamente optimizada
    const baseConfig = {
        bDestroy: true,
        lengthChange: true,
        deferRender: true, // Optimización crítica para grandes volúmenes de datos
        processing: true, // Muestra el indicador de carga nativo
        dom: domConfig, // Configuración DOM personalizada
        buttons: buttonsConfig, // Configuración de botones
        fixedHeader: { headerOffset: $("#sidenavAccordion").outerHeight() },
        // OPTIMIZACIÓN: Acotamos el tope máximo a 100 o 200 filas. Eliminamos el -1 ("Todos").
        lengthMenu: [
            [25, 50, 100],
            [25, 50, 100]
        ],
        pageLength: 25, // Forzamos explícitamente el inicio seguro en 25
        order: [0, "desc"],
        responsive: true,
        scrollX: true, // Asegura que la tabla sea desplazable horizontalmente
        autoWidth: false, // APAGADO: Desactiva el cálculo automático y síncrono de anchos para prevenir Reflows
        columnDefs: [{ targets: "no-sort", orderable: false }],
        language: getSpanishLanguageSettings(),
        // Eventos optimizados para procesar iconos y tooltips de forma contextual y local (evita global querySelector)
        drawCallback: function () {
            const tableElement = this.api().table().node();
            if (typeof feather !== "undefined") {
                feather.replace(tableElement);
            }
            initTooltips(tableElement);
        },
        initComplete: function () {
            const tableElement = this.api().table().node();
            if (typeof feather !== "undefined") {
                feather.replace(tableElement);
            }
            initTooltips(tableElement);
        },
    };

    // Fusionar configuración base con opciones adicionales
    const finalConfig = { ...baseConfig, ...options };
    const table = $(selector).DataTable(finalConfig);

    return table;
}

/**
 * Configura y devuelve una instancia de DataTable para una tabla específica
 * con botones de exportación y funcionalidad de visibilidad de columnas.
 *
 * @param {string} selector - Selector de la tabla a inicializar.
 * @returns {object} - Instancia de DataTable con exportación.
 */
function initDataTable(selector, options = {}) {
    const domConfig =
        "<'row gx-2 mb-3'<'col-sm-12 col-md-4 pb-3 d-flex justify-content-start align-items-center'f><'col-sm-12 col-md-8 d-flex justify-content-sm-between justify-content-md-end align-items-center'lB>>" +
        "<'row gx-2'<'col-12 mb-3'tr>>" +
        "<'row gx-2'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>";
    const buttonsConfig = getExportButtons();
    return configureDataTable(selector, domConfig, buttonsConfig, options);
}

/**
 * Configura una instancia simple de DataTable sin opciones de exportación.
 *
 * @param {string} selector - Selector de la tabla a inicializar.
 * @param {object} options - Opciones adicionales opcionales.
 * @returns {object} - Instancia de DataTable simple sin exportación.
 */
function initDataTableSimple(selector, options = {}) {
    const domConfig =
        "<'row gx-2 mb-3'<'col-sm-12 col-md-4 pb-3 d-flex justify-content-start align-items-center'f><'col-sm-12 col-md-8 d-flex justify-content-sm-between justify-content-md-end align-items-center'l>>" +
        "<'row gx-2'<'col-12 mb-3'tr>>" +
        "<'row gx-2'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>";
    const buttonsConfig = []; // Sin botones de exportación
    return configureDataTable(selector, domConfig, buttonsConfig, options);
}

/**
 * Función para optimizar DataTables cuando se detecta lentitud.
 * Solo se debe usar cuando se confirme que una tabla específica es lenta.
 *
 * @param {string} selector - Selector de la tabla a optimizar.
 * @param {string} domConfig - Configuración DOM personalizada.
 * @param {Array} buttonsConfig - Configuración de botones.
 * @returns {object} - Instancia de DataTable optimizada.
 */
function configureDataTableOptimized(selector, domConfig, buttonsConfig) {
    const optimizedOptions = {
        searchDelay: 300, // Retardo en búsqueda para disminuir hits innecesarios
        pageLength: 25,
        destroy: true,
        retrieve: false,
        // Eventos diferidos para optimizar rendimiento de renderizado en el Hilo Principal
        drawCallback: function () {
            setTimeout(() => {
                const tableElement = this.api().table().node();
                if (typeof feather !== "undefined") {
                    feather.replace(tableElement);
                }
                initTooltips(tableElement);
            }, 50);
        },
        initComplete: function () {
            setTimeout(() => {
                const tableElement = this.api().table().node();
                if (typeof feather !== "undefined") {
                    feather.replace(tableElement);
                }
                initTooltips(tableElement);
            }, 50);
        },
    };

    return configureDataTable(
        selector,
        domConfig,
        buttonsConfig,
        optimizedOptions
    );
}

/**
 * Función para inicializar DataTable con optimizaciones específicas para grandes volúmenes.
 * Solo usar cuando se confirme que la tabla tiene 1000+ registros y es lenta.
 *
 * @param {string} selector - Selector de la tabla a inicializar.
 * @returns {object} - Instancia de DataTable optimizada para grandes volúmenes.
 */
function initDataTableLargeVolume(selector) {
    const domConfig =
        "<'row gx-2 mb-3'<'col-sm-12 col-md-4 pb-3 d-flex justify-content-start align-items-center'f><'col-sm-12 col-md-8 d-flex justify-content-sm-between justify-content-md-end align-items-center'lB>>" +
        "<'row gx-2'<'col-12 mb-3'tr>>" +
        "<'row gx-2'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>";
    const buttonsConfig = getExportButtons();

    return configureDataTableOptimized(selector, domConfig, buttonsConfig);
}

/**
 * Función para inicializar DataTable simple con optimizaciones para grandes volúmenes.
 * Solo usar cuando se confirme que la tabla tiene 1000+ registros y es lenta.
 *
 * @param {string} selector - Selector de la tabla a inicializar.
 * @returns {object} - Instancia de DataTable simple optimizada para grandes volúmenes.
 */
function initDataTableSimpleLargeVolume(selector) {
    const domConfig =
        "<'row gx-2 mb-3'<'col-sm-12 col-md-4 pb-3 d-flex justify-content-start align-items-center'f><'col-sm-12 col-md-8 d-flex justify-content-sm-between justify-content-md-end align-items-center'l>>" +
        "<'row gx-2'<'col-12 mb-3'tr>>" +
        "<'row gx-2'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>";
    const buttonsConfig = []; // Sin botones de exportación

    return configureDataTableOptimized(selector, domConfig, buttonsConfig);
}

/**
 * Devuelve la configuración de botones para exportar y visibilidad de columnas.
 * @returns {Array} - Configuración de botones de DataTable.
 */
function getExportButtons() {
    return [
        {
            extend: "collection",
            text: "COLECCION",
            className: "btn-green btn-sm dropdown-toggle ms-3",
            buttons: [
                { extend: "pdf", exportOptions: { columns: exportColumns } },
                { extend: "excel", exportOptions: { columns: exportColumns } },
                { extend: "print", exportOptions: { columns: exportColumns } },
                { extend: "copy", exportOptions: { columns: exportColumns } },
            ],
        },
        {
            extend: "colvis",
            text: "VISIBILIDAD",
            className: "btn btn-sm btn-dark",
        },
    ];
}

/**
 * Define las columnas para exportar, excluyendo aquellas como 'Actions' o 'Position'.
 * @param {number} idx - Índice de columna.
 * @param {string} data - Datos de la columna.
 * @param {Node} node - Nodo de columna.
 * @returns {boolean} - Si se incluye o no la columna en la exportación.
 */
function exportColumns(idx, data, node) {
    return $(node).text() !== "Actions" && $(node).text() !== "Position";
}

/**
 * Configuración de idioma en español para DataTable.
 * @returns {object} - Objeto de configuración de idioma.
 */
function getSpanishLanguageSettings() {
    return {
        processing: "Procesando...",
        lengthMenu:
            "<span class='small d-none d-sm-inline'>Mostrar</span> _MENU_ <span class='small d-none d-sm-inline'>registros</span>",
        zeroRecords: "No se encontraron resultados",
        emptyTable: "Ningún dato disponible en esta tabla",
        infoEmpty: "Mostrando registros del 0 al 0 de un total de 0 registros",
        infoFiltered: "(filtrado de un total de _MAX_ registros)",
        search: "",
        searchPlaceholder: "Buscar...",
        infoThousands: ",",
        loadingRecords: "Cargando...",
        paginate: {
            first: "Primero",
            last: "Último",
            next: "Siguiente",
            previous: "Anterior",
        },
        aria: {
            sortAscending:
                ": Activar para ordenar la columna de manera ascendente",
            sortDescending:
                ": Activar para ordenar la columna de manera descendente",
        },
        buttons: {
            copy: "Copiar",
            colvis: "Visibilidad",
            collection: "Colección",
            colvisRestore: "Restaurar visibilidad",
            copyKeys:
                "Presione ctrl o ⌘ + C para copiar los datos de la tabla al portapapeles del sistema.",
            copySuccess: {
                1: "Copiada 1 fila al portapapeles",
                _: "Copiadas %d filas al portapapeles",
            },
            copyTitle: "Copiar al portapapeles",
            csv: "Export CSV",
            excel: "Export Excel",
            pdf: "Export PDF",
            print: "Imprimir",
        },
        autoFill: {
            cancel: "Cancelar",
            fill: "Rellene todas las celdas con <i>%d</i>",
            fillHorizontal: "Rellenar celdas horizontalmente",
            fillVertical: "Rellenar celdas verticalmente",
        },
        decimal: ",",
        searchBuilder: {
            add: "Añadir condición",
            button: {
                0: "Constructor de búsqueda",
                _: "Constructor de búsqueda (%d)",
            },
            clearAll: "Borrar todo",
            condition: "Condición",
            conditions: {
                date: {
                    after: "Después",
                    before: "Antes",
                    between: "Entre",
                    empty: "Vacío",
                    equals: "Igual a",
                    notBetween: "No entre",
                    notEmpty: "No Vacío",
                    not: "Diferente de",
                },
                number: {
                    between: "Entre",
                    empty: "Vacío",
                    equals: "Igual a",
                    gt: "Mayor a",
                    gte: "Mayor o igual a",
                    lt: "Menor que",
                    lte: "Menor o igual que",
                    notBetween: "No entre",
                    notEmpty: "No vacío",
                    not: "Diferente de",
                },
                string: {
                    contains: "Contiene",
                    empty: "Vacío",
                    endsWith: "Termina en",
                    equals: "Igual a",
                    notEmpty: "No Vacío",
                    startsWith: "Empieza con",
                    not: "Diferente de",
                },
                array: {
                    not: "Diferente de",
                    equals: "Igual",
                    empty: "Vacío",
                    contains: "Contiene",
                    notEmpty: "No Vacío",
                    without: "Sin",
                },
            },
            data: "Data",
            deleteTitle: "Eliminar regla de filtrado",
            leftTitle: "Criterios anulados",
            logicAnd: "Y",
            logicOr: "O",
            rightTitle: "Criterios de sangría",
            title: {
                0: "Constructor de búsqueda",
                _: "Constructor de búsqueda (%d)",
            },
            value: "Valor",
        },
        searchPanes: {
            clearMessage: "Borrar todo",
            collapse: {
                0: "Paneles de búsqueda",
                _: "Paneles de búsqueda (%d)",
            },
            count: "{total}",
            countFiltered: "{shown} ({total})",
            emptyPanes: "Sin paneles de búsqueda",
            loadMessage: "Cargando paneles de búsqueda",
            title: "Filtros Activos - %d",
        },
        select: {
            cells: { 1: "1 celda seleccionada", _: "%d celdas seleccionadas" },
            columns: {
                1: "1 columna seleccionada",
                _: "%d columnas seleccionadas",
            },
            rows: { 1: "1 fila seleccionada", _: "%d filas seleccionadas" },
        },
        thousands: ".",
        datetime: {
            previous: "Anterior",
            next: "Próximo",
            hours: "Horas",
            minutes: "Minutos",
            seconds: "Segundos",
            unknown: "-",
            amPm: ["AM", "PM"],
            months: {
                0: "Enero",
                1: "Febrero",
                10: "Noviembre",
                11: "Diciembre",
                2: "Marzo",
                3: "Abril",
                4: "Mayo",
                5: "Junio",
                6: "Julio",
                7: "Agosto",
                8: "Septiembre",
                9: "Octubre",
            },
            weekdays: ["Dom", "Lun", "Mar", "Mié", "Jue", "Vie", "Sáb"],
        },
        info: "<small>Mostrando <strong>_START_</strong> a <strong>_END_</strong> de <strong>_TOTAL_</strong> registros</small>",
    };
}

/**
 * Función general para cargar datos en una tabla de DataTable con acciones opcionales.
 * OPTIMIZACIÓN: Se eliminan listeners duplicados al dibujar la tabla. El reemplazo de íconos
 * y tooltips ocurre únicamente dentro de las callbacks nativas (drawCallback) de configureDataTable.
 *
 * @param {string} tablaId - ID de la tabla en el HTML.
 * @param {Function} tablaInicializacion - Función para inicializar la tabla.
 * @param {string} ajaxUrl - URL del archivo AJAX.
 * @param {Array} matrizParametros - Parámetros para la llamada AJAX.
 * @param {Array} columnas - Arreglo de nombres de columnas.
 * @param {Object} acciones - Acciones con permisos y callbacks para los botones.
 */
function cargarTablaConAcciones(
    tablaId,
    tablaInicializacion,
    ajaxUrl,
    matrizParametros,
    columnas,
    acciones
) {
    const tabla = tablaInicializacion(tablaId);
    const respuesta = callAjax(matrizParametros, ajaxUrl);

    if (!respuesta || !Object.keys(respuesta).length) {
        console.warn("No se encontraron datos para cargar en la tabla.");
        return;
    }

    tabla.clear();
    Object.keys(respuesta).forEach((clave) => {
        const fila = respuesta[clave];
        const estadoBadge =
            columnas.includes("estado") && "estado" in fila
                ? obtenerBadgeEstado(fila.estado)
                : "";

        const botonesAccion = [];
        if (acciones.leer?.permiso === "1") {
            botonesAccion.push(
                crearBotonAccion(fila.id, "leer", acciones.leer.callback)
            );
        }
        if (acciones.actualizar?.permiso === "1") {
            botonesAccion.push(
                crearBotonAccion(
                    fila.id,
                    "actualizar",
                    acciones.actualizar.callback
                )
            );
        }
        if (acciones.borrar?.permiso === "1") {
            botonesAccion.push(
                crearBotonAccion(fila.id, "borrar", acciones.borrar.callback)
            );
        }

        const filaDatos = columnas.map((col) =>
            col === "estado" ? estadoBadge : fila[col]
        );
        filaDatos.push(botonesAccion.join(" "));

        tabla.row.add(filaDatos);
    });

    tabla.draw(); // Esto dispara automáticamente drawCallback (iconos y tooltips contextuales)
}

/**
 * Función para generar un objeto de acciones de manera modular y reutilizable.
 * Si la acción 'actualizar' está permitida, se omite la acción 'leer'.
 *
 * @param {Array} accionesPermitidas - Array de acciones permitidas.
 * @param {string} entidad - Prefijo de la entidad para los nombres de callback.
 * @returns {Object} Objeto de acciones con permisos y callbacks configurados.
 */
function obtenerAcciones(accionesPermitidas, entidad) {
    const tiposDeAccion = {
        leer: { permiso: "1", callback: `btnVer${entidad}` },
        actualizar: { permiso: "1", callback: `btnAct${entidad}` },
        borrar: { permiso: "1", callback: `btnEli${entidad}` },
    };

    const acciones = {};

    // Verificar si 'actualizar' tiene permiso; si es así, excluir 'leer'
    const tienePermisoActualizar =
        accionesPermitidas.includes("actualizar") &&
        tiposDeAccion.actualizar.permiso === "1";

    accionesPermitidas.forEach((accion) => {
        // Omite 'leer' si 'actualizar' está permitido
        if (accion === "leer" && tienePermisoActualizar) return;
        if (tiposDeAccion[accion]) acciones[accion] = tiposDeAccion[accion];
    });

    return acciones;
}

/**
 * Función para obtener el badge de estado.
 * @param {string} estado - Estado del elemento (1 = Activo, 0 = Inactivo).
 * @returns {string} Badge de estado en formato HTML.
 */
function obtenerBadgeEstado(estado) {
    return estado === "1"
        ? "<span class='badge bg-danger'>Inactivo</span>"
        : "<span class='badge bg-success'>Activo</span>";
}

/**
 * Crea botones de acción según el tipo y la función de callback proporcionada.
 *
 * @param {number} id - ID del elemento.
 * @param {string} tipo - Tipo de botón (borrar, leer, actualizar).
 * @param {Function} callback - Función de callback para el botón.
 * @returns {string} HTML del botón.
 */
function crearBotonAccion(id, tipo, callback) {
    const iconos = { borrar: "trash-2", leer: "clipboard", actualizar: "edit" };

    return `
        <button class="btn btn-datatable btn-icon btn-transparent-dark"
                type="button"
                onclick="${callback}(${id})">
            <i data-feather="${iconos[tipo]}"></i>
        </button>`;
}

/**
 * Función para crear una tabla HTML pura sin DataTable (sin paginación, búsqueda, etc.)
 * OPTIMIZACIÓN: Se implementa inserción en bloque mediante DocumentFragment para evitar
 * múltiples ciclos de Reflow/Repaint al añadir filas de forma iterativa.
 *
 * @param {string} selector - Selector de la tabla (ej: "#miTabla")
 * @param {Array} headers - Array de encabezados de columna
 * @param {Array} data - Array de datos para las filas (cada elemento es un array de celdas)
 * @param {Function} actionCallback - Función opcional para generar acciones por fila
 * @returns {Object} Objeto con métodos para manipular la tabla
 */
function initTableHTML(
    selector,
    headers = [],
    data = [],
    actionCallback = null
) {
    const $table = $(selector);

    // Verificar que la tabla existe
    if ($table.length === 0) {
        console.warn(`Tabla ${selector} no encontrada`);
        return null;
    }

    // Destruir instancia DataTable si existe para evitar conflictos
    if ($.fn.DataTable.isDataTable(selector)) {
        $(selector).DataTable().destroy();
    }

    let tbodyElement = $table[0].querySelector("tbody");

    // Si no existe tbody, crearlo
    if (!tbodyElement) {
        tbodyElement = document.createElement("tbody");
        $table[0].appendChild(tbodyElement);
    }

    // Limpiar tabla existente de forma eficiente
    tbodyElement.innerHTML = "";

    // Crear encabezados si no existen
    const theadRow = $table[0].querySelector("thead tr");
    if (!theadRow) {
        let theadElement = $table[0].querySelector("thead");
        if (!theadElement) {
            theadElement = document.createElement("thead");
            $table[0].insertBefore(theadElement, tbodyElement);
        }
        const newRow = document.createElement("tr");
        headers.forEach((header) => {
            const th = document.createElement("th");
            th.textContent = header;
            newRow.appendChild(th);
        });

        if (actionCallback) {
            const th = document.createElement("th");
            th.className = "no-sort";
            th.textContent = "Acciones";
            newRow.appendChild(th);
        }
        theadElement.appendChild(newRow);
    }

    // Constructor de nodos de fila nativos
    const createRowNode = (rowData, rowIndex = 0) => {
        const tr = document.createElement("tr");

        rowData.forEach((cellData) => {
            const td = document.createElement("td");
            td.innerHTML = cellData;
            tr.appendChild(td);
        });

        if (actionCallback) {
            const actions = actionCallback(rowData, rowIndex);
            if (actions) {
                const td = document.createElement("td");
                td.innerHTML = actions;
                tr.appendChild(td);
            }
        }
        return tr;
    };

    // Función para agregar fila individual dinámicamente
    const addRow = (rowData, rowIndex = 0) => {
        const rowNode = createRowNode(rowData, rowIndex);
        tbodyElement.appendChild(rowNode);
    };

    // Renderizado en lote (Bulk Rendering) utilizando DocumentFragment
    const fragment = document.createDocumentFragment();
    if (data.length === 0) {
        const emptyMessage = '<span class="text-muted"><i data-feather="info"></i> No hay datos disponibles</span>';
        const emptyRow = new Array(headers.length).fill("");
        emptyRow[emptyRow.length - 1] = emptyMessage; // Mensaje informativo
        fragment.appendChild(createRowNode(emptyRow, 0));
    } else {
        data.forEach((rowData, index) => {
            fragment.appendChild(createRowNode(rowData, index));
        });
    }
    tbodyElement.appendChild(fragment);

    // Procesar iconos de feather y tooltips contextualizados a esta tabla
    if (typeof feather !== "undefined") {
        feather.replace($table[0]);
    }
    initTooltips($table[0]);

    // Retornar interfaz pública idéntica con métodos compatibles para manipulación
    return {
        addRow: addRow,
        clear: () => { tbodyElement.innerHTML = ""; },
        refresh: () => {
            if (typeof feather !== "undefined") {
                feather.replace($table[0]);
            }
            initTooltips($table[0]);
        },
        getRowCount: () => tbodyElement.querySelectorAll("tr").length,
        getTable: () => $table,
        row: {
            add: (data) => {
                addRow(data);
                if (typeof feather !== "undefined") {
                    feather.replace($table[0]);
                }
                initTooltips($table[0]);
                return { draw: () => { } }; // Compatibilidad nativa
            },
        },
        draw: () => { }, // Compatibilidad nativa
    };
}

/**
 * Función para ajustar tablas DataTable cuando se muestre un panel oculto.
 * Ejecuta feather.replace() y ajusta el ancho de las tablas en el panel especificado.
 *
 * @param {string} panelSelector - Selector del panel (ej: "#nav1", "#nav2", etc.)
 * @param {number} delay - Delay en milisegundos antes de ejecutar (opcional, default: 100)
 */
function ajustarTablasEnPanel(panelSelector, delay = 100) {
    setTimeout(() => {
        // Procesar iconos de feather
        if (typeof feather !== "undefined") {
            feather.replace();
        }

        // Ajustar el ancho de todas las tablas DataTable en el panel de manera segura
        $(`${panelSelector} table`).each(function () {
            if ($.fn.DataTable.isDataTable(this)) {
                try {
                    $(this).DataTable().columns.adjust().responsive.recalc();
                } catch (e) {
                    console.warn("Ignored DataTable adjust error on", this, e);
                }
            }
        });
    }, delay);
}

/**
 * Función global para truncar texto con puntos suspensivos.
 * @param {string} texto - Texto a truncar.
 * @param {number} longitud - Longitud máxima del texto (por defecto 30).
 * @returns {string} Texto truncado con "..." si excede la longitud.
 */
function truncarTexto(texto, longitud = 30) {
    if (texto && texto.length > longitud) {
        return texto.substring(0, longitud) + "...";
    }
    return texto || "";
}

// Estilos CSS inyectados para header fijo oscuro
const style = document.createElement("style");
style.textContent = `
    /* Sobrescribir el background-color blanco del header fijo de DataTables */
    table.dataTable.fixedHeader-floating,
    table.dataTable.fixedHeader-locked {
        background-color: #272f3b !important;
    }

    /* Estilos adicionales para el header fijo oscuro */
    table.dataTable.fixedHeader-floating thead th,
    table.dataTable.fixedHeader-locked thead th {
        background-color: #272f3b !important;
        color: #ffffff !important;
        border-color: #868e96 !important;
        font-weight: 600 !important;
    }

    /* Sombra sutil para efecto de profundidad */
    table.dataTable.fixedHeader-floating,
    table.dataTable.fixedHeader-locked {
        box-shadow: 0 2px 6px rgba(0,0,0,0.12) !important;
    }
`;
document.head.appendChild(style);

document.addEventListener("DOMContentLoaded", function () {
    initTooltips();
});
