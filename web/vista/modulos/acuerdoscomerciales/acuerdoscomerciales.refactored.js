/**
 * Módulo Acuerdos Comerciales
 * Refactorización MIHSystem V2
 * @description Gestión de acuerdos comerciales (CRUD con DataTables y ApiClient moderno)
 */
const AcuerdosComercialesModulo = (() => {
    'use strict';

    /** @type {Object} Estado local del módulo */
    const state = {
        tabla: null,
        filtroActual: "1" // Default: Activos (1)
    };

    /**
     * Obtiene un elemento del DOM.
     * @param {string} s - Selector CSS
     * @returns {HTMLElement|null}
     */
    const _el = (s) => document.querySelector(s);

    /**
     * Obtiene el valor de un input.
     * @param {string} s - Selector CSS
     * @returns {string}
     */
    const _val = (s) => _el(s)?.value || "";

    /**
     * Establece el valor de un input.
     * @param {string} s - Selector CSS
     * @param {string} v - Valor a establecer
     */
    const _setVal = (s, v) => { const el = _el(s); if (el) el.value = v; };

    /**
     * Establece el HTML interno de un elemento.
     * @param {string} s - Selector CSS
     * @param {string} v - HTML a inyectar
     */
    const _html = (s, v) => { const el = _el(s); if (el) el.innerHTML = v; };

    /**
     * Trunca un texto si excede el límite.
     * @param {string} str - Texto original
     * @param {number} limit - Límite de caracteres
     * @returns {string} Texto truncado
     */
    const truncText = (str, limit) => {
        if (typeof truncarTexto === 'function') {
            return truncarTexto(str, limit);
        }
        return str.length > limit ? str.substring(0, limit) + '...' : str;
    };

    /**
     * Inicializa DataTables con configuración regional y de ordenamiento.
     * @param {string} selector - Selector CSS de la tabla
     * @returns {Object} Instancia de DataTables
     */
    const initDataTable = (selector) => {
        return $(selector).DataTable({
            responsive: true,
            pageLength: 25,
            language: typeof getSpanishLanguageSettings === 'function' ? getSpanishLanguageSettings() : {},
            order: [[0, "desc"]],
            columnDefs: [{ targets: "no-sort", orderable: false }]
        });
    };

    /**
     * Carga la tabla de acuerdos comerciales usando ApiClient.
     * @param {string} estadoFiltro Estado opcional a filtrar (1=Activo, 0=Inactivo, ""=Todos). Default: "1".
     */
    const cargaAcuerdosComerciales = async (estadoFiltro = "1") => {
        state.filtroActual = estadoFiltro;

        // Inicializar DataTable si no existe
        if (state.tabla === null) {
            state.tabla = initDataTable("#tablaAcuerdosComerciales");
        }

        // Mostrar loading
        $("#loadingScreen").show();

        try {
            logger.info("Cargando Acuerdos con filtro:", estadoFiltro);

            // [HITO] Solicitud GET a la API V2
            const url = estadoFiltro !== "" ? `acuerdoscomerciales?estado=${estadoFiltro}` : 'acuerdoscomerciales';
            const respuesta = await ApiClient.get(url);

            let data = respuesta;

            if (respuesta && respuesta.status) {
                if (respuesta.status != 200) {
                    state.tabla.clear().draw();
                    $("#loadingScreen").hide();
                    actualizarBotonesFiltro(estadoFiltro);
                    return;
                }
                data = respuesta.detalle;
            }

            if (!data || (Array.isArray(data) && data.length === 0) || data === "No hay ningún registrado") {
                state.tabla.clear().draw();
                $("#loadingScreen").hide();
                actualizarBotonesFiltro(estadoFiltro);
                return;
            }

            state.tabla.clear();

            for (let i = 0; i < data.length; i++) {
                let item = data[i];
                if (!item || !item.id) continue;

                // Determinar estado con badge (Componente Centralizado)
                const auxstatus = UI.StatusBadge(item.estado);

                // Botones de acción declarativos (Controlados por permisos)
                const btnEditar = UI.ActionButton({
                    id: item.id, action: 'edit', label: 'EDITAR', onClick: 'btnActAcuerdosComerciales',
                    showIf: (typeof auxPermActualizar !== 'undefined' && auxPermActualizar === 1)
                });

                const btnVer = UI.ActionButton({
                    id: item.id, action: 'view', label: 'VER', onClick: 'btnVerAcuerdosComerciales',
                    showIf: (typeof auxPermLeer !== 'undefined' && auxPermLeer === 1)
                });

                // Fecha
                let fechaDisplay = item.fechamodificacion || item.fecha || "";

                // Agregar fila
                state.tabla.row.add([
                    item.id,
                    truncText(item.nombre || "", 65),
                    item.sigla,
                    item.codigo,
                    auxstatus,
                    fechaDisplay,
                    btnVer + btnEditar
                ]);
            }
            state.tabla.draw(false);

            // Reemplazar iconos con Feather
            if (window.feather) {
                feather.replace();
            }

        } catch (error) {
            logger.error("Error al cargar acuerdos comerciales:", error);
            state.tabla.clear().draw();
        } finally {
            $("#loadingScreen").hide();
            actualizarBotonesFiltro(estadoFiltro);
        }
    };

    /**
     * Actualiza la vista de los botones de filtro de estado.
     * @param {string} estado - Estado actual activo
     */
    const actualizarBotonesFiltro = (estado) => {
        UI.UpdateFilterButtons(".btn-group", estado, {
            "1": "#btnFiltroActivos",
            "0": "#btnFiltroInactivos",
            "": "#btnFiltroTodos"
        });
    };

    /**
     * Aplica el filtro por estado a la tabla.
     * @param {string} estado - Estado a filtrar
     */
    const filtrarPorEstado = (estado) => {
        cargaAcuerdosComerciales(estado);
    };

    /**
     * Envía el payload para crear un nuevo acuerdo comercial.
     */
    const grabarNuevoAcuerdosComerciales = async () => {
        const tipoacuerdo = _val("#tipoacuerdo");
        const pais = _val("#pais");
        const sigla = _val("#sigla");
        const nombre = _val("#nombre");
        const codigo = _val("#codigo");

        // [HITO] Validación de formularios del cliente
        let auxValidacion = "";
        auxValidacion += validar_espacio(nombre, "nombre", "nombre");
        auxValidacion += validar_espacio(codigo, "codigo", "codigo");
        auxValidacion += validar_espacio(sigla, "sigla", "sigla");
        // pais es opcional, no se valida con validar_select
        auxValidacion += validar_select(tipoacuerdo, "tipoacuerdo", "tipoacuerdo");

        if (auxValidacion !== "") return;

        $("#loadingScreen").show();
        try {
            // [HITO] Construcción de Payload V2
            const payload = {
                tipoacuerdo: parseInt(tipoacuerdo),
                pais: parseInt(pais),
                sigla: sigla,
                nombre: nombre,
                codigo: codigo,
                usuario: parseInt(window.API_USER_ID || 1)
            };

            const respuesta = await ApiClient.post("acuerdoscomerciales", payload);

            if (respuesta && (respuesta.status == 200 || respuesta.status === 200)) {
                alertaNotificacion({
                    title: "Acuerdo Comercial",
                    text: "Creado Con Éxito",
                    icon: "success"
                }, () => {
                    const id = (respuesta.detalle && respuesta.detalle[0]) ? respuesta.detalle[0].id : 0;
                    window.location = "acuerdoscomerciales-update-" + id;
                });
            } else {
                logger.error(respuesta);
                alertaNotificacion({ title: "Error", text: "Error al crear el registro: " + (respuesta?.detalle || "Desconocido"), icon: "error" });
            }
        } catch (error) {
            logger.error("Error al guardar nuevo acuerdo comercial:", error);
            alertaNotificacion({ title: "Error de red", text: "Fallo al conectar con la API.", icon: "error" });
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Redirige a la vista de creación.
     */
    const btnNuevoAcuerdosComerciales = () => { window.location = "acuerdoscomerciales-create"; };

    /**
     * Redirige a la vista de edición.
     * @param {number} id - Identificador del registro
     */
    const btnActAcuerdosComerciales = (id) => { window.location = "acuerdoscomerciales-update-" + id; };

    /**
     * Redirige a la vista de lectura.
     * @param {number} id - Identificador del registro
     */
    const btnVerAcuerdosComerciales = (id) => { window.location = "acuerdoscomerciales-read-" + id; };

    /**
     * Carga los datos maestros para los selectores del formulario.
     */
    const cargaDetAcuerdosComerciales = async () => {
        try {
            // Cargar tipos de acuerdos comerciales
            const respTipos = await ApiClient.get("acuerdoscomerciales/tipos");
            const dataTipos = (respTipos && respTipos.status === 200) ? respTipos.detalle : [];
            _html("#tipoacuerdo", UI.SelectOptions(dataTipos, 'id', 'nombre', 'Seleccione', '0'));

            // Cargar países
            const respPaises = await ApiClient.get("acuerdoscomerciales/paises");
            const dataPaises = (respPaises && respPaises.status === 200) ? respPaises.detalle : [];
            _html("#pais", UI.SelectOptions(dataPaises, 'id', 'nombre', 'Seleccione', '0'));
        } catch (error) {
            logger.error("Error al poblar selectores:", error);
        }
    };

    /**
     * Carga los datos de un acuerdo comercial específico para su edición.
     */
    const cargaUpdAcuerdosComerciales = async () => {
        $("#loadingScreen").show();
        await cargaDetAcuerdosComerciales();
        const indice = _val("#indice");

        try {
            const respuesta = await ApiClient.get(`acuerdoscomerciales/${indice}`);

            if (respuesta && respuesta.status === 200 && respuesta.detalle && respuesta.detalle[0]) {
                const d = respuesta.detalle[0];
                _setVal("#tipoacuerdo", d.tipoacuerdo);
                _setVal("#pais", d.pais);
                _setVal("#sigla", d.sigla);
                _setVal("#nombre", d.nombre);
                _setVal("#codigo", d.codigo);

                // Mostrar fechas de auditoría si existen los contenedores en el DOM
                const fec1El = _el("#fec1");
                if (fec1El) {
                    fec1El.innerText = `Created At: ${d.fechacreacion || 'N/A'}`;
                }
                const fec2El = _el("#fec2");
                if (fec2El) {
                    fec2El.innerText = `Updated At: ${d.fechamodificacion || 'N/A'}`;
                }

                if (d.estado == "1") {
                    $("#inlineRadio1").prop("checked", true);
                } else {
                    $("#inlineRadio2").prop("checked", true);
                }
            } else {
                logger.error("Registro no encontrado.");
            }
        } catch (error) {
            logger.error("Error al cargar detalle del acuerdo comercial:", error);
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Envía el payload para actualizar un acuerdo comercial existente.
     */
    const grabarActAcuerdosComerciales = async () => {
        const tipoacuerdo = _val("#tipoacuerdo");
        const pais = _val("#pais");
        const sigla = _val("#sigla");
        const nombre = _val("#nombre");
        const codigo = _val("#codigo");
        const id = _val("#indice");
        const estado = $("#inlineRadio1").prop("checked") ? 1 : 0;

        let auxValidacion = "";
        auxValidacion += validar_espacio(nombre, "nombre", "nombre");
        auxValidacion += validar_espacio(codigo, "codigo", "codigo");
        auxValidacion += validar_espacio(sigla, "sigla", "sigla");
        // pais es opcional
        auxValidacion += validar_select(tipoacuerdo, "tipoacuerdo", "tipoacuerdo");

        if (auxValidacion !== "") return;

        // [HITO] Envío de Update a la API V2
        try {
            const payload = {
                id: parseInt(id),
                tipoacuerdo: parseInt(tipoacuerdo),
                pais: parseInt(pais),
                sigla: sigla,
                nombre: nombre,
                codigo: codigo,
                estado: estado,
                usuario: parseInt(window.API_USER_ID || 1)
            };

            const respuesta = await ApiClient.post("acuerdoscomerciales/update", payload);

            if (respuesta && (respuesta.status == 200 || respuesta.status === 200)) {
                alertaNotificacion({
                    title: "Acuerdo Comercial",
                    text: "Actualizado Con Éxito",
                    icon: "success"
                }, () => {
                    cargaAcuerdosComercialesUpd();
                });
            } else {
                alertaNotificacion({ title: "Error", text: "Error al actualizar: " + (respuesta?.detalle || "Desconocido"), icon: "error" });
            }
        } catch (error) {
            logger.error("Error al actualizar acuerdo comercial:", error);
            alertaNotificacion({ title: "Error de red", text: "Fallo al conectar con la API.", icon: "error" });
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Elimina un acuerdo comercial previa confirmación del usuario.
     * @param {number} id - Identificador del registro
     */
    const btnEliAcuerdosComerciales = async (id) => {
        confirmarAccion({
            title: "Eliminar Acuerdo",
            text: "¿Está seguro de que desea eliminar este acuerdo comercial?",
            confirmButtonText: "Sí, eliminar"
        }, async () => {
            $("#loadingScreen").show();
            // [HITO] Solicitud DELETE a la API V2
            try {
                const respuesta = await ApiClient.delete(`acuerdoscomerciales/${id}`);
                if (respuesta && (respuesta.status == 200 || respuesta.status === 200)) {
                    alertaNotificacion({ title: "Éxito", text: "El acuerdo fue eliminado", icon: "success" }, () => {
                        window.location = "acuerdoscomerciales";
                    });
                } else {
                    alertaNotificacion({ title: "Error", text: "Error al eliminar: " + (respuesta?.detalle || "Desconocido"), icon: "error" });
                }
            } catch (error) {
                logger.error("Error al eliminar acuerdo comercial:", error);
                alertaNotificacion({ title: "Error de red", text: "Error al conectar con la API.", icon: "error" });
            } finally {
                $("#loadingScreen").hide();
            }
        });
    };

    /**
     * Inicializa el módulo una vez que el DOM está listo.
     */
    const init = () => {
        logger.info("Módulo Acuerdos Comerciales V2 inicializado.");
    };

    document.addEventListener("DOMContentLoaded", init);

    /**
     * Exposición de la API Pública (Patrón Bridge)
     */
    return {
        cargaAcuerdosComerciales,
        filtrarPorEstado,
        grabarNuevoAcuerdosComerciales,
        btnNuevoAcuerdosComerciales,
        cargaDetAcuerdosComerciales,
        btnActAcuerdosComerciales,
        btnVerAcuerdosComerciales,
        cargaUpdAcuerdosComerciales,
        grabarActAcuerdosComerciales,
        btnEliAcuerdosComerciales
    };

})();

/**
 * Vinculación global de las funciones expuestas por el módulo.
 */
Object.keys(AcuerdosComercialesModulo).forEach(fn => {
    window[fn] = AcuerdosComercialesModulo[fn];
});
