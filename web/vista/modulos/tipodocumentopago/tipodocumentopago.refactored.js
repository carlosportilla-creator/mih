/**
 * Módulo Tipo Documento Pago
 * Refactorización MIHSystem V2 (ORM V2)
 * @description Gestión de mantenedor utilizando arquitectura V2 (ApiClient, DataTables, UI Components).
 * @author Arquitecto de Software
 */
const TipoDocumentoPagoModulo = (() => {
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
    const cargaTipodocumentopago = async () => {
        if (!state.tabla) {
            state.tabla = initDataTable("#tablaDetalle");
        }

        $("#loadingScreen").show();

        try {
            const respuesta = await ApiClient.get("tipodocumentopago");
            state.tabla.clear();

            const datos = respuesta && Array.isArray(respuesta) ? respuesta : (respuesta?.detalle ? respuesta.detalle : []);

            Object.values(datos).forEach(item => {
                const statusBadge = UI.StatusBadge(item.estado);

                let btnAcciones = "";
                btnAcciones += UI.ActionButton({ 
                    id: item.id, action: "view", onClick: "btnVerTipodocumentopago", label: "VER",
                    showIf: (typeof auxDspLeer !== 'undefined' && auxDspLeer == "1") || (typeof auxPermLeer !== 'undefined' && auxPermLeer == 1)
                });
                btnAcciones += UI.ActionButton({ 
                    id: item.id, action: "edit", onClick: "btnActTipodocumentopago", label: "EDITAR",
                    showIf: (typeof auxDspActualizar !== 'undefined' && auxDspActualizar == "1") || (typeof auxPermActualizar !== 'undefined' && auxPermActualizar == 1)
                });
                btnAcciones += UI.ActionButton({ 
                    id: item.id, action: "delete", onClick: "btnEliTipodocumentopago", label: "ELIMINAR",
                    showIf: (typeof auxDspBorrar !== 'undefined' && auxDspBorrar == "1") || (typeof auxPermBorrar !== 'undefined' && auxPermBorrar == 1)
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
            logger.error("Error al cargar tipos de documento de pago:", error);
            alertaNotificacion({ title: "Error", text: "No se pudieron cargar los datos.", icon: "error" });
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Creación de un nuevo registro (CREATE)
     * @returns {Promise<void>}
     */
    const grabarNuevoTipodocumentopago = async () => {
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
            const respuesta = await ApiClient.post("tipodocumentopago", payload);
            if (respuesta && respuesta.status === 200) {
                alertaNotificacion({
                    title: "Éxito",
                    text: "Registro creado exitosamente.",
                    icon: "success"
                }, () => {
                    window.location = "tipodocumentopago";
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
    const cargaUpdTipodocumentopago = async () => {
        const id = _val("#modId");
        if (!id || id == 0) return;

        $("#loadingScreen").show();

        try {
            const respuesta = await ApiClient.get(`tipodocumentopago/${id}`);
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

    const actualizaTipodocumentopago = async () => {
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
            const respuesta = await ApiClient.post("tipodocumentopago/update", payload);
            if (respuesta && respuesta.status === 200) {
                alertaNotificacion({
                    title: "Éxito",
                    text: "Registro actualizado exitosamente.",
                    icon: "success"
                }, () => {
                    cargaUpdTipodocumentopago();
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
    const eliminartipodocumentopago = async (id) => {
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
                    const respuesta = await ApiClient.delete(`tipodocumentopago/${id}`);
                    if (respuesta && respuesta.status === 200) {
                        alertaNotificacion({
                            title: "Eliminado",
                            text: "El registro ha sido eliminado.",
                            icon: "success"
                        }, () => {
                            window.location = "tipodocumentopago";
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
    window.cargaTipodocumentopago = cargaTipodocumentopago;
    window.grabarNuevoTipodocumentopago = grabarNuevoTipodocumentopago;
    window.cargaUpdTipodocumentopago = cargaUpdTipodocumentopago;
    window.actualizaTipodocumentopago = actualizaTipodocumentopago;
    window.btnEliTipodocumentopago = eliminartipodocumentopago;

    window.btnVerTipodocumentopago = (id) => { window.location = `tipodocumentopago-read-${id}`; };
    window.btnActTipodocumentopago = (id) => { window.location = `tipodocumentopago-update-${id}`; };

    return {
        carga: cargaTipodocumentopago
    };
})();
