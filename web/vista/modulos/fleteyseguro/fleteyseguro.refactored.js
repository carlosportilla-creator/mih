/**
 * Módulo Flete y Seguro
 * Refactorización MIHSystem V2 (ORM V2)
 * @description Gestión de mantenedor utilizando arquitectura V2 (ApiClient, DataTables, UI Components).
 * @author Arquitecto de Software
 */
const FleteyseguroModulo = (() => {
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
     * Inicializa DataTables
     * @param {string} selector
     * @returns {Object}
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
     * Carga de datos de la grilla (READ)
     * @returns {Promise<void>}
     */
    const cargaFleteyseguro = async () => {
        if (!state.tabla) {
            state.tabla = initDataTable("#tablaDetalle");
        }

        $("#loadingScreen").show();

        try {
            const respuesta = await ApiClient.get("fleteyseguro");
            state.tabla.clear();

            const datos = respuesta && Array.isArray(respuesta) ? respuesta : (respuesta?.detalle ? respuesta.detalle : []);

            Object.values(datos).forEach(item => {
                const statusBadge = UI.StatusBadge(item.estado);

                let btnAcciones = "";
                btnAcciones += UI.ActionButton({ 
                    id: item.id, action: "view", onClick: "btnVerFleteyseguro", label: "VER",
                    showIf: (typeof auxDspLeer !== 'undefined' && auxDspLeer == "1") || (typeof auxPermLeer !== 'undefined' && auxPermLeer == 1)
                });
                btnAcciones += UI.ActionButton({ 
                    id: item.id, action: "edit", onClick: "btnActFleteyseguro", label: "EDITAR",
                    showIf: (typeof auxDspActualizar !== 'undefined' && auxDspActualizar == "1") || (typeof auxPermActualizar !== 'undefined' && auxPermActualizar == 1)
                });

                state.tabla.row.add([
                    item.id,
                    item.tipo,
                    item.codigo,
                    statusBadge,
                    item.fechamodificacion ? item.fechamodificacion.split(' ')[0] : (item.fecha ? item.fecha.split(' ')[0] : ""),
                    btnAcciones
                ]);
            });
            
            state.tabla.draw(false);
        } catch (error) {
            logger.error("Error al cargar fletes y seguros:", error);
            alertaNotificacion({ title: "Error", text: "No se pudieron cargar los datos.", icon: "error" });
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Creación de un nuevo registro (CREATE)
     * @returns {Promise<void>}
     */
    const grabarNuevoFleteyseguro = async () => {
        const payload = {
            tipo: _val("#tipo"),
            codigo: _val("#codigo"),
            estado: $("#estado").is(":checked") ? 1 : 0
        };

        if (!payload.tipo || !payload.codigo) {
            alertaNotificacion({ title: "Error", text: "Faltan datos obligatorios.", icon: "error" });
            return;
        }

        $("#loadingScreen").show();

        try {
            const respuesta = await ApiClient.post("fleteyseguro", payload);
            if (respuesta && respuesta.status === 200) {
                alertaNotificacion({
                    title: "Éxito",
                    text: "Registro creado exitosamente.",
                    icon: "success"
                }, () => {
                    window.location = "fleteyseguro";
                });
            } else {
                alertaNotificacion({ title: "Error", text: "Error al crear: " + (respuesta?.detalle || "Desconocido"), icon: "error" });
            }
        } catch (error) {
            logger.error("Error al crear:", error);
            alertaNotificacion({ title: "Error de red", text: "Error al conectar con la API.", icon: "error" });
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Carga de datos para edición/lectura
     * @returns {Promise<void>}
     */
    const cargaUpdFleteyseguro = async () => {
        const id = _val("#modId");
        if (!id || id == 0) return;

        $("#loadingScreen").show();

        try {
            const respuesta = await ApiClient.get(`fleteyseguro/${id}`);
            const data = respuesta && respuesta.status === 200 ? respuesta.detalle : respuesta;

            if (data && data.id) {
                $("#tipo").val(data.tipo);
                $("#codigo").val(data.codigo);
                $("#estado").prop("checked", data.estado == 1);
            } else {
                alertaNotificacion({ title: "Error", text: "No se encontraron los datos.", icon: "error" });
            }
        } catch (error) {
            logger.error("Error al cargar detalles:", error);
        } finally {
            $("#loadingScreen").hide();
        }
    };

    const actualizaFleteyseguro = async () => {
        const payload = {
            id: _val("#modId"),
            tipo: _val("#tipo"),
            codigo: _val("#codigo"),
            estado: $("#estado").is(":checked") ? 1 : 0
        };

        if (!payload.id || !payload.tipo || !payload.codigo) {
            alertaNotificacion({ title: "Error", text: "Faltan datos obligatorios.", icon: "error" });
            return;
        }

        $("#loadingScreen").show();

        try {
            const respuesta = await ApiClient.post("fleteyseguro/update", payload);
            if (respuesta && respuesta.status === 200) {
                alertaNotificacion({
                    title: "Éxito",
                    text: "Registro actualizado exitosamente.",
                    icon: "success"
                }, () => {
                    cargaUpdFleteyseguro();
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
     * Eliminación lógica (DELETE)
     * @param {number|string} id
     */
    const deleteFleteyseguro = async (id) => {
        if (!id) return;
        
        confirmarAccion({
            title: "¿Estás seguro?",
            text: "El registro será eliminado lógicamente.",
            icon: "warning",
            confirmText: "Sí, eliminar",
            cancelText: "Cancelar",
            onConfirm: async () => {
                $("#loadingScreen").show();
                try {
                    const respuesta = await ApiClient.delete(`fleteyseguro/${id}`);
                    if (respuesta && respuesta.status === 200) {
                        alertaNotificacion({
                            title: "Eliminado",
                            text: "El registro ha sido eliminado.",
                            icon: "success"
                        }, () => {
                            window.location = "fleteyseguro";
                        });
                    } else {
                        alertaNotificacion({ title: "Error", text: "Error al eliminar: " + (respuesta?.detalle || "Desconocido"), icon: "error" });
                    }
                } catch (error) {
                    logger.error("Error al eliminar:", error);
                    alertaNotificacion({ title: "Error de red", text: "No se pudo conectar con la API.", icon: "error" });
                } finally {
                    $("#loadingScreen").hide();
                }
            }
        });
    };

    /**
     * Exposición Global
     */
    window.cargaFleteyseguro = cargaFleteyseguro;
    window.grabarNuevoFleteyseguro = grabarNuevoFleteyseguro;
    window.cargaUpdFleteyseguro = cargaUpdFleteyseguro;
    window.actualizaFleteyseguro = actualizaFleteyseguro;
    window.deleteFleteyseguro = deleteFleteyseguro;

    window.btnVerFleteyseguro = (id) => { window.location = `fleteyseguro-read-${id}`; };
    window.btnActFleteyseguro = (id) => { window.location = `fleteyseguro-update-${id}`; };

    return {
        carga: cargaFleteyseguro
    };
})();
