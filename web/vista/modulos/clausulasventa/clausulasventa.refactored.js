/**
 * Módulo Clausulas de Venta
 * Refactorización MIHSystem V2 (ORM V2)
 * @description Gestión de clausulas de venta con arquitectura modular y limpia usando ApiClient V2.
 * @author Arquitecto de Software
 */
const ClausulasVentaModulo = (() => {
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
    const _setVal = (s, v) => { const el = _el(s); if(el) el.value = v; };

    /**
     * Inyecta HTML en un elemento.
     * @param {string} s - Selector CSS
     * @param {string} v - HTML a inyectar
     */
    const _html = (s, v) => { const el = _el(s); if(el) el.innerHTML = v; };

    /**
     * Defensivo contra la posible ausencia de truncarTexto global
     * @param {string} str - Cadena original
     * @param {number} limit - Límite de caracteres
     * @returns {string} Cadena truncada
     */
    const truncText = (str, limit) => {
        if (typeof truncarTexto === 'function') {
            return truncarTexto(str, limit);
        }
        if (!str) return "";
        return str.length > limit ? str.substring(0, limit) + '...' : str;
    };

    /**
     * Inicializa DataTables con configuración regional y de ordenamiento.
     * @param {string} selector - Selector CSS de la tabla
     * @returns {Object} Instancia de DataTables
     */
    const initDataTable = (selector) => {
        return $(selector).DataTable({
            destroy: true,
            responsive: true,
            pageLength: 25,
            language: typeof getSpanishLanguageSettings === 'function' ? getSpanishLanguageSettings() : {},
            columnDefs: [{ targets: "no-sort", orderable: false }],
            order: [[0, "desc"]]
        });
    };

    /**
     * Carga la tabla de clausulas usando ApiClient.
     * @param {string} estadoFiltro Estado opcional a filtrar (1=Activo, 0=Inactivo, ""=Todos). Default: "1".
     */
    const cargaClausulasventa = async (estadoFiltro = "1") => {
        // ID del DOM original respetado, deshabilitamos autoWidth para respetar los anchos del HTML
        state.tabla = initDataTable("#tablaDetalle", { autoWidth: false });
        
        $("#loadingScreen").show();
        
        try {
            state.filtroActual = estadoFiltro;
            
            // Si quieres mandar filtro post, lo mandas en el body
            const payload = { estado: estadoFiltro }; 
            
            // Utilizamos GET si el index acepta query params o POST si lo manda en body 
            // V2 GET index() puede tomar body a través de Request custom, o podemos omitirlo. 
            // En MIHSystem, get/post pueden compartir la inyección del payload dependiendo de ApiClient
            const respuesta = await ApiClient.get("clausulasventa");

            state.tabla.clear();
            
            // Comprobación segura del array
            const datos = respuesta && Array.isArray(respuesta) ? respuesta : (respuesta?.detalle ? respuesta.detalle : []);

            Object.values(datos).forEach(item => {
                // Determinar estado con badge (Componente Centralizado)
                const statusBadge = UI.StatusBadge(item.estado);

                // Botones de acción declarativos (Controlados por permisos)
                let btnAcciones = "";
                btnAcciones += UI.ActionButton({ 
                    id: item.id, action: "view", onClick: "btnVerClausulasventa", label: "VER",
                    showIf: (typeof auxDspLeer !== 'undefined' && auxDspLeer == "1") || (typeof auxPermLeer !== 'undefined' && auxPermLeer == 1)
                });
                btnAcciones += UI.ActionButton({ 
                    id: item.id, action: "edit", onClick: "btnActClausulasventa", label: "EDITAR",
                    showIf: (typeof auxDspActualizar !== 'undefined' && auxDspActualizar == "1") || (typeof auxPermActualizar !== 'undefined' && auxPermActualizar == 1)
                });

                state.tabla.row.add([
                    item.id,
                    item.nombre,
                    item.codigo,
                    statusBadge,
                    item.fecha || "",
                    btnAcciones
                ]);
            });
            
            state.tabla.draw(false);
            if(typeof feather !== 'undefined') feather.replace();

        } catch (error) {
            logger.error("Error al cargar clausulas:", error);
            alertaNotificacion({ title: "Error", text: "Fallo al conectar con la API de Clausulas.", icon: "error" });
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Filtra la tabla por estado
     * @param {string} estado 
     */
    const filtrarPorEstado = (estado) => {
        cargaClausulasventa(estado);
    };

    /**
     * Carga el registro específico para Update o Read
     */
    const cargaUpdClausulasventa = async () => {
        const id = _val("#indice");
        if (!id) return;

        $("#loadingScreen").show();
        try {
            const respuesta = await ApiClient.get(`clausulasventa/${id}`);
            
            // Asume que la API V2 devuelve array con 1 elemento o el objeto directo
            const item = (respuesta && Array.isArray(respuesta) && respuesta.length > 0) 
                         ? respuesta[0] 
                         : (respuesta?.detalle && respuesta.detalle[0] ? respuesta.detalle[0] : respuesta);

            if (item && item.id) {
                _setVal("#nombre", item.nombre);
                _setVal("#codigo", item.codigo);
                _html("#fec1", "Created At: " + (item.fecha || ""));
                _html("#fec2", "Updated At: " + (item.fechamodificacion || ""));

                if (item.estado == "1") {
                    $("#inlineRadio1").prop("checked", true);
                } else {
                    $("#inlineRadio2").prop("checked", true);
                }
            } else {
                alertaNotificacion({ title: "Atención", text: "Registro no encontrado.", icon: "warning" });
            }
        } catch (error) {
            logger.error("Error al cargar detalle de clausula:", error);
            alertaNotificacion({ title: "Error", text: "Fallo al conectar con la API.", icon: "error" });
        } finally {
            $("#loadingScreen").hide();
        }
    };

    const btnVerClausulasventa = (id) => {
        window.location = "clausulasventa-read-" + id;
    };

    const btnActClausulasventa = (id) => {
        window.location = "clausulasventa-update-" + id;
    };

    const btnNuevoClausulasventa = () => {
        window.location = "clausulasventa-create";
    };

    /**
     * Crea un nuevo registro
     */
    const grabarNuevoClausulasventa = async () => {
        const nombre = _val("#nombre");
        const codigo = _val("#codigo");

        let auxValidacion = "";
        if (typeof validar_espacio === 'function') {
            auxValidacion += validar_espacio(nombre, "nombre", "nombre");
        } else if (!nombre.trim()) {
            auxValidacion += "El nombre es obligatorio.";
        }

        if (auxValidacion !== "") {
            if(typeof validar_espacio !== 'function') alertaNotificacion({ title: "Validación", text: auxValidacion, icon: "warning" });
            return;
        }

        $("#loadingScreen").show();
        
        try {
            const payload = {
                nombre: nombre,
                codigo: codigo
            };

            const respuesta = await ApiClient.post("clausulasventa", payload);

            if (respuesta && (respuesta.status == 200 || respuesta.status === 200 || respuesta.id || (respuesta.detalle && respuesta.detalle[0]))) {
                alertaNotificacion({
                    title: "Clausulas de Venta",
                    text: "Ha sido Creada Con Éxito",
                    icon: "success"
                }, () => {
                    // Determinar ID para redirección
                    let id = 0;
                    if (respuesta.id) id = respuesta.id;
                    else if (respuesta.detalle && respuesta.detalle[0] && respuesta.detalle[0].id) id = respuesta.detalle[0].id;
                    else if (Array.isArray(respuesta) && respuesta[0] && respuesta[0].id) id = respuesta[0].id;
                    
                    window.location = "clausulasventa-update-" + id;
                });
            } else {
                logger.error(respuesta);
                alertaNotificacion({ title: "Error", text: "Error al crear: " + (respuesta?.detalle || respuesta || "Desconocido"), icon: "error" });
            }
        } catch (error) {
            logger.error("Error al crear:", error);
            alertaNotificacion({ title: "Error de red", text: "Fallo al conectar con la API.", icon: "error" });
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Actualiza un registro existente
     */
    const grabarActClausulasventa = async () => {
        const nombre = _val("#nombre");
        const codigo = _val("#codigo");
        const id = _val("#indice");
        
        const estado = $("#inlineRadio1").prop("checked") ? "1" : "0";

        let auxValidacion = "";
        if (typeof validar_espacio === 'function') {
            auxValidacion += validar_espacio(nombre, "nombre", "nombre");
        } else if (!nombre.trim()) {
            auxValidacion += "El nombre es obligatorio.";
        }

        if (auxValidacion !== "") {
            if(typeof validar_espacio !== 'function') alertaNotificacion({ title: "Validación", text: auxValidacion, icon: "warning" });
            return;
        }

        $("#loadingScreen").show();
        
        try {
            const payload = {
                id: id,
                nombre: nombre,
                codigo: codigo,
                estado: estado
            };

            const respuesta = await ApiClient.post("clausulasventa/update", payload);
            
            if (respuesta && (respuesta.status == 200 || respuesta.status === 200 || respuesta === "ok" || respuesta.detalle === "ok")) {
                alertaNotificacion({
                    title: "Clausulas de Venta",
                    text: "Ha sido Actualizada Con Éxito",
                    icon: "success"
                }, () => {
                    cargaUpdClausulasventa();
                });
            } else {
                alertaNotificacion({ title: "Error", text: "Error al actualizar: " + (respuesta?.detalle || "Desconocido"), icon: "error" });
            }
        } catch (error) {
            logger.error("Error al actualizar:", error);
            alertaNotificacion({ title: "Error de red", text: "Error al conectar con la API.", icon: "error" });
        } finally {
            $("#loadingScreen").hide();
        }
    };
    
    /**
     * Elimina lógicamente el registro (reubicado a vista detalle por reglas V2)
     */
    const btnEliClausulasventa = async (id) => {
        confirmarAccion({
            title: "Eliminar Clausula",
            text: "¿Está seguro de eliminar esta clausula?",
            confirmButtonText: "Sí, eliminar"
        }, async () => {
            $("#loadingScreen").show();
            try {
                const respuesta = await ApiClient.delete(`clausulasventa/${id}`);
                if (respuesta && (respuesta.status == 200 || respuesta.status === 200 || respuesta === "ok" || respuesta.detalle === "ok")) {
                    alertaNotificacion({ title: "Eliminado", text: "La clausula fue eliminada con éxito.", icon: "success" }, () => {
                        window.location = "clausulasventa";
                    });
                } else {
                    alertaNotificacion({ title: "Error", text: "Error al eliminar: " + (respuesta?.detalle || "Desconocido"), icon: "error" });
                }
            } catch (error) {
                logger.error("Error al eliminar:", error);
                alertaNotificacion({ title: "Error de red", text: "Fallo al conectar con la API.", icon: "error" });
            } finally {
                $("#loadingScreen").hide();
            }
        });
    };

    /**
     * Inicializa el módulo una vez que el DOM está listo.
     */
    const init = () => {
        logger.info("Módulo Clausulas de Venta V2 inicializado.");
    };

    document.addEventListener("DOMContentLoaded", init);

    /**
     * Exposición de la API Pública (Patrón Bridge)
     */
    return {
        cargaClausulasventa,
        filtrarPorEstado,
        cargaUpdClausulasventa,
        btnVerClausulasventa,
        btnActClausulasventa,
        btnEliClausulasventa,
        btnNuevoClausulasventa,
        grabarNuevoClausulasventa,
        grabarActClausulasventa
    };

})();

/**
 * Vinculación global de las funciones expuestas por el módulo.
 */
Object.keys(ClausulasVentaModulo).forEach(fn => {
    window[fn] = ClausulasVentaModulo[fn];
});
