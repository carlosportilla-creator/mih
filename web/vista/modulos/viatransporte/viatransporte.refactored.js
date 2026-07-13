/**
 * Módulo Via Transporte
 * Refactorización MIHSystem V2 (ORM V2)
 * @description Gestión de mantenedor utilizando arquitectura V2 (ApiClient, DataTables, UI Components).
 * @author Arquitecto de Software
 */
const ViaTransporteModulo = (() => {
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
    const cargarViaTransporte = async () => {
        if (!state.tabla) {
            state.tabla = initDataTable("#tablaViaTransporte");
        }

        $("#loadingScreen").show();

        try {
            const respuesta = await ApiClient.get("viatransporte");
            state.tabla.clear();

            const datos = respuesta && Array.isArray(respuesta) ? respuesta : (respuesta?.detalle ? respuesta.detalle : []);

            Object.values(datos).forEach(item => {
                const statusBadge = UI.StatusBadge(item.estado);

                let btnAcciones = "";
                btnAcciones += UI.ActionButton({ 
                    id: item.id, action: "view", onClick: "btnVerViaTransporte", label: "VER",
                    showIf: (typeof auxDspLeer !== 'undefined' && auxDspLeer == "1") || (typeof auxPermLeer !== 'undefined' && auxPermLeer == 1) || true
                });
                btnAcciones += UI.ActionButton({ 
                    id: item.id, action: "edit", onClick: "btnActViaTransporte", label: "EDITAR",
                    showIf: (typeof auxDspActualizar !== 'undefined' && auxDspActualizar == "1") || (typeof auxPermActualizar !== 'undefined' && auxPermActualizar == 1) || true
                });

                state.tabla.row.add([
                    item.id,
                    item.nombre,
                    item.codigo,
                    statusBadge,
                    item.fechamodificacion ? item.fechamodificacion.split(' ')[0] : (item.fecha ? item.fecha.split(' ')[0] : "-"),
                    btnAcciones
                ]);
            });
            
            state.tabla.draw(false);
            if (typeof feather !== 'undefined') feather.replace();
        } catch (error) {
            logger.error("Error al cargar vias de transporte:", error);
            alertaNotificacion({ title: "Error", text: "No se pudieron cargar los datos.", icon: "error" });
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Creación de un nuevo registro (CREATE)
     * @returns {Promise<void>}
     */
    const grabarNuevoViaTransporte = async () => {
        const payload = {
            nombre: _val("#nombre"),
            codigo: _val("#codigo")
        };

        let auxValidacion = "";
        auxValidacion += typeof validar_espacio === 'function' ? validar_espacio(payload.nombre, "nombre", "nombre") : "";
        auxValidacion += typeof validar_espacio === 'function' ? validar_espacio(payload.codigo, "codigo", "codigo") : "";

        if (auxValidacion !== "") {
            return;
        }

        $("#loadingScreen").show();

        try {
            const respuesta = await ApiClient.post("viatransporte", payload);
            if (respuesta && respuesta.id) {
                alertaNotificacion({
                    title: "Éxito",
                    text: "Registro creado exitosamente.",
                    icon: "success"
                }, () => {
                    window.location = "viatransporte-update-" + respuesta.id;
                });
            } else {
                alertaNotificacion({ title: "Error", text: "Error al crear: " + (respuesta?.detalle || "Desconocido"), icon: "error" });
            }
        } catch (error) {
            logger.error("Error al crear:", error);
            alertaNotificacion({ title: "Error de red", text: error.mensaje || "Error al conectar con la API.", icon: "error" });
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Carga de datos para edición/lectura
     * @returns {Promise<void>}
     */
    const cargarViaTransporteUpd = async () => {
        const id = _val("#indice");
        if (!id || id == 0) return;

        $("#loadingScreen").show();

        try {
            const respuesta = await ApiClient.get(`viatransporte/${id}`);
            const data = respuesta && respuesta.status === 200 ? respuesta.detalle : respuesta;

            if (data && (data.id || data.nombre)) {
                $("#nombre").val(data.nombre);
                $("#codigo").val(data.codigo);
                
                if (data.estado === 1 || data.estado === "1") {
                    $("#inlineRadio1").prop("checked", true);
                } else {
                    $("#inlineRadio2").prop("checked", true);
                }
                
                const fec1 = document.getElementById("fec1");
                if (fec1) fec1.textContent = "Created At: " + (data.fecha || '-');
                
                const fec2 = document.getElementById("fec2");
                if (fec2) fec2.textContent = "Updated At: " + (data.fechamodificacion || '-');
            } else {
                alertaNotificacion({ title: "Error", text: "No se encontraron los datos.", icon: "error" });
            }
        } catch (error) {
            logger.error("Error al cargar detalles:", error);
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Actualización de un registro (UPDATE)
     * @returns {Promise<void>}
     */
    const grabarActViaTransporte = async () => {
        const payload = {
            id: _val("#indice"),
            nombre: _val("#nombre"),
            codigo: _val("#codigo"),
            estado: $("#inlineRadio1").is(":checked") ? 1 : 0
        };

        let auxValidacion = "";
        auxValidacion += typeof validar_espacio === 'function' ? validar_espacio(payload.nombre, "nombre", "nombre") : "";

        if (auxValidacion !== "") {
            return;
        }

        $("#loadingScreen").show();

        try {
            const respuesta = await ApiClient.post("viatransporte/update", payload);
            if (respuesta) {
                alertaNotificacion({
                    title: "Éxito",
                    text: "Registro actualizado exitosamente.",
                    icon: "success"
                }, () => {
                    cargarViaTransporteUpd();
                });
            } else {
                alertaNotificacion({ title: "Error", text: "Error al actualizar: " + (respuesta?.detalle || "Desconocido"), icon: "error" });
            }
        } catch (error) {
            logger.error("Error al actualizar:", error);
            alertaNotificacion({ title: "Error de red", text: error.mensaje || "Error al conectar con la API.", icon: "error" });
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Eliminación lógica (DELETE)
     * @param {number|string} id
     */
    const btnEliViaTransporte = async (id) => {
        if (!id) return;
        
        confirmarAccion(
            "Eliminar",
            "¿Está seguro que desea eliminar este registro?",
            async () => {
                $("#loadingScreen").show();
                try {
                    const respuesta = await ApiClient.delete(`viatransporte/${id}`);
                    window.location = "viatransporte";
                } catch (error) {
                    logger.error("Error al eliminar:", error);
                    alertaNotificacion("Error", "No se pudo eliminar el registro", "error");
                } finally {
                    $("#loadingScreen").hide();
                }
            }
        );
    };

    /**
     * Exposición Global
     */
    window.cargarViaTransporte = cargarViaTransporte;
    window.grabarNuevoViaTransporte = grabarNuevoViaTransporte;
    window.cargarViaTransporteUpd = cargarViaTransporteUpd;
    window.grabarActViaTransporte = grabarActViaTransporte;
    window.btnEliViaTransporte = btnEliViaTransporte;

    window.btnVerViaTransporte = (id) => { window.location = `viatransporte-read-${id}`; };
    window.btnActViaTransporte = (id) => { window.location = `viatransporte-update-${id}`; };
    window.btnNuevoViaTransporte = () => { window.location = `viatransporte-create`; };

    return {
        carga: cargarViaTransporte
    };
})();
