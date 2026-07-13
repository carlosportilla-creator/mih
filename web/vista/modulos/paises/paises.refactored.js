/**
 * Módulo Paises
 * Refactorización MIHSystem V2 (ORM V2)
 * @description Gestión de países con arquitectura modular y limpia usando ApiClient V2.
 * @author Arquitecto de Software
 */
const ModuloPaises = (() => {
    'use strict';

    /** @type {Object} Estado local del módulo */
    const state = {
        tabla: null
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
     * Inicializa DataTables con configuración regional y de ordenamiento.
     * @param {string} selector - Selector CSS de la tabla
     * @returns {Object} Instancia de DataTables
     */
    const initDataTable = (selector) => {
        return $(selector).DataTable({
            responsive: true,
            pageLength: 25,
            autoWidth: false,
            language: typeof getSpanishLanguageSettings === 'function' ? getSpanishLanguageSettings() : {},
            order: [[0, "desc"]],
            columnDefs: [{ targets: "no-sort", orderable: false }]
        });
    };

    /**
     * Valida los datos requeridos para grabar o actualizar.
     * @param {Object} datos - Objeto con los campos a validar.
     * @returns {boolean} True si es válido, False si hay errores.
     */
    const validarDatos = (datos) => {
        let error = "";
        error += validar_espacio(datos.nombre, "nombre", "nombre");
        if (datos.codigo !== undefined) {
            error += validar_espacio(datos.codigo, "codigo", "codigo");
        }
        return error === "";
    };

    /**
     * Cargar todos los países en la DataTable
     */
    const cargaPaises = async () => {
        // Inicializar DataTable si no existe
        if (state.tabla === null) {
            state.tabla = initDataTable("#tablaPaises");
        }

        // Mostrar loading
        $("#loadingScreen").show();
        
        try {
            logger.info("Cargando Paises");

            // [HITO] Solicitud GET a la API V2
            const respuesta = await ApiClient.get("paises");
            
            if (!respuesta || !respuesta.detalle) {
                state.tabla.clear().draw();
                return;
            }

            state.tabla.clear();
            
            Object.values(respuesta.detalle).forEach(item => {
                if (!item || !item.id) return;

                // Determinar estado con badge (Componente Centralizado)
                const statusBadge = UI.StatusBadge(item.estado);

                // Botones de acción declarativos (Controlados por permisos)
                const btnVer = UI.ActionButton({ 
                    id: item.id, action: "view", onClick: "ModuloPaises.btnVerPaises", label: "VER",
                    showIf: (typeof auxPermLeer !== 'undefined' && auxPermLeer === 1)
                });
                
                const btnEditar = UI.ActionButton({ 
                    id: item.id, action: "edit", onClick: "ModuloPaises.btnActPaises", label: "EDITAR",
                    showIf: (typeof auxPermActualizar !== 'undefined' && auxPermActualizar === 1)
                });
                
                const btnBorrar = UI.ActionButton({ 
                    id: item.id, action: "delete", onClick: "ModuloPaises.btnEliPaises", label: "ELIMINAR",
                    showIf: (typeof auxPermBorrar !== 'undefined' && auxPermBorrar === 1)
                });

                state.tabla.row.add([
                    item.id,
                    item.nombre,
                    item.codigo,
                    statusBadge,
                    item.fecha || "",
                    btnVer + btnEditar + btnBorrar
                ]);
            });
            
            state.tabla.columns.adjust().draw(false);

            // Reemplazar iconos con Feather
            if (window.feather) {
                feather.replace();
            }

        } catch (error) {
            logger.error("Error cargando paises:", error);
            state.tabla.clear().draw();
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Cargar detalle para el formulario de actualización/lectura
     */
    const cargaPaisesUpd = async () => {
        const id = _val("#indice");
        $("#loadingScreen").show();

        try {
            const respuesta = await ApiClient.get(`paises/${id}`);
            if (respuesta.status !== 200 || !respuesta.detalle || !respuesta.detalle.length) {
                logger.error("Registro no encontrado.");
                return;
            }

            const item = respuesta.detalle[0];
            _setVal("#nombre", item.nombre);
            _setVal("#nombrecorto", item.nombrecorto);
            _setVal("#iso", item.iso);
            _setVal("#codigo", item.codigo);
            
            // Mostrar fechas de auditoría si existen los contenedores en el DOM
            const fec1El = _el("#fec1");
            if (fec1El) {
                fec1El.innerHTML = `Created At: ${item.fechacreacion || item.fecha || 'N/A'}`;
            }
            const fec2El = _el("#fec2");
            if (fec2El) {
                fec2El.innerHTML = `Updated At: ${item.fechamodificacion || 'N/A'}`;
            }

            if (item.estado == "1") {
                $("#inlineRadio1").prop("checked", true);
            } else {
                $("#inlineRadio2").prop("checked", true);
            }
        } catch (error) {
            logger.error("Error al cargar detalle del país:", error);
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Envía el payload para crear un nuevo país.
     */
    const grabarNuevoPaises = async () => {
        const datos = {
            nombre: _val("#nombre"),
            nombrecorto: _val("#nombrecorto"),
            iso: _val("#iso"),
            codigo: _val("#codigo"),
            usuario: parseInt(window.API_USER_ID || 1)
        };

        if (!validarDatos(datos)) return;

        $("#loadingScreen").show();
        try {
            // [HITO] Construcción de Payload V2
            const respuesta = await ApiClient.post("paises", datos);
            
            if (respuesta && (respuesta.status == 200 || respuesta.status === 200)) {
                alertaNotificacion({
                    title: "PAISES",
                    text: "Ha sido Creado Con Éxito",
                    icon: "success"
                }, () => {
                    const id = (respuesta.detalle && respuesta.detalle[0]) ? respuesta.detalle[0].id : 0;
                    window.location = "paises-update-" + id;
                });
            } else {
                logger.error(respuesta);
                alertaNotificacion({ title: "Error", text: "Error al crear el registro: " + (respuesta?.detalle || "Desconocido"), icon: "error" });
            }
        } catch (error) {
            logger.error("Error al guardar nuevo país:", error);
            alertaNotificacion({ title: "Error de red", text: "Fallo al conectar con la API.", icon: "error" });
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Envía el payload para actualizar un país existente.
     */
    const grabarActPaises = async () => {
        const datos = {
            id: parseInt(_val("#indice")),
            nombre: _val("#nombre"),
            nombrecorto: _val("#nombrecorto"),
            iso: _val("#iso"),
            codigo: _val("#codigo"),
            estado: $("#inlineRadio1").prop("checked") ? 1 : 0,
            usuario: parseInt(window.API_USER_ID || 1)
        };

        if (!validarDatos(datos)) return;

        $("#loadingScreen").show();
        try {
            // [HITO] Envío de Update a la API V2
            const respuesta = await ApiClient.post("paises/update", datos);
            
            if (respuesta && (respuesta.status == 200 || respuesta.status === 200)) {
                alertaNotificacion({
                    title: "PAISES",
                    text: "Ha sido Actualizado Con Éxito",
                    icon: "success"
                }, () => {
                    cargaPaisesUpd();
                });
            } else {
                const msg = respuesta.txt_error || respuesta.detalle || JSON.stringify(respuesta);
                alertaNotificacion({ title: "Error", text: "Servidor respondió: " + msg, icon: "error" });
            }
        } catch (error) {
            logger.error("Error al actualizar país:", error);
            alertaNotificacion({ title: "Error de red", text: "Fallo al conectar con la API.", icon: "error" });
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Elimina un país previa confirmación del usuario.
     * @param {number} id - Identificador del registro
     */
    const eliminarpaises = async (id) => {
        $("#loadingScreen").show();
        try {
            // [HITO] Solicitud DELETE a la API V2
            const respuesta = await ApiClient.delete(`paises/${id}`);
            if (respuesta && (respuesta.status == 200 || respuesta.status === 200)) {
                alertaNotificacion({ title: "Eliminado", text: "El país fue eliminado con éxito.", icon: "success" });
                await cargaPaises();
            } else {
                alertaNotificacion({ title: "Error", text: "Error al eliminar: " + (respuesta?.detalle || "Desconocido"), icon: "error" });
            }
        } catch (error) {
            logger.error("Error al eliminar país:", error);
            alertaNotificacion({ title: "Error de red", text: "Fallo al conectar con la API.", icon: "error" });
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Inicializa el módulo una vez que el DOM está listo.
     */
    const init = () => {
        logger.info("Módulo Paises V2 inicializado.");
        // Solo inicializa carga automática si estamos en los módulos correctos
        if (_el("#tablaPaises")) cargaPaises();
        if (_el("#indice") && (window.location.href.includes("update") || window.location.href.includes("read"))) {
            cargaPaisesUpd();
        }
    };

    document.addEventListener("DOMContentLoaded", init);

    /**
     * Exposición de la API Pública (Patrón Bridge)
     */
    return {
        cargaPaises,
        cargaPaisesUpd,
        btnActPaises: (id) => window.location = "paises-update-" + id,
        btnVerPaises: (id) => window.location = "paises-read-" + id,
        btnNuevoPaises: () => window.location = "paises-create",
        grabarNuevoPaises,
        grabarActPaises,
        btnEliPaises: (id) => confirmarAccion({
            title: "Eliminar País",
            text: "¿Está seguro de eliminar este país?",
            confirmButtonText: "Sí, eliminar"
        }, () => ModuloPaises.eliminarpaises(id)),
        eliminarpaises
    };
})();

/**
 * Vinculación global de las funciones expuestas por el módulo.
 */
Object.keys(ModuloPaises).forEach(fn => {
    window[fn] = ModuloPaises[fn];
});
