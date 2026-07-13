/**
 * Módulo Bancos
 * Refactorización MIHSystem V2 (ORM V2)
 * @description Gestión de bancos con arquitectura modular y limpia usando ApiClient V2.
 * @author Arquitecto de Software
 */
const BancosModulo = (() => {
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
     * Carga la tabla de bancos usando ApiClient.
     * @param {string} estadoFiltro Estado opcional a filtrar (1=Activo, 0=Inactivo, ""=Todos). Default: "1".
     */
    const cargaBancos = async (estadoFiltro = "1") => {
             // ID del DOM original respetado, deshabilitamos autoWidth para respetar los anchos del HTML
        state.tabla = initDataTable("#tablaDetalle", { autoWidth: false });
        
        try {
            const respuesta = await ApiClient.get("bancos");
            console.log(respuesta);
            if (!respuesta || !respuesta.detalle) return;
            console.log(respuesta);
            state.tabla.clear();
            
            Object.values(respuesta.detalle).forEach(item => {
                // Determinar estado con badge (Componente Centralizado)
                const statusBadge = UI.StatusBadge(item.estado);

                // Botones de acción declarativos (Controlados por permisos)
                let btnAcciones = "";
                btnAcciones += UI.ActionButton({ 
                    id: item.id, action: "view", onClick: "btnVerBancos", label: "VER",
                    showIf: (typeof auxDspLeer !== 'undefined' && auxDspLeer == "1") || (typeof auxPermLeer !== 'undefined' && auxPermLeer == 1)
                });
                btnAcciones += UI.ActionButton({ 
                    id: item.id, action: "edit", onClick: "btnActBancos", label: "EDITAR",
                    showIf: (typeof auxDspActualizar !== 'undefined' && auxDspActualizar == "1") || (typeof auxPermActualizar !== 'undefined' && auxPermActualizar == 1)
                });

                state.tabla.row.add([
                    item.id,
                    item.nombre,
                    statusBadge,
                    item.fecha || "",
                    btnAcciones
                ]);
            });
            
            state.tabla.columns.adjust().draw(false);
            feather.replace();
        } catch (error) {
            logger.error("Error cargando paises", error);
        }
    };

    const actualizarBotonesFiltro = (estado) => {
        $(".btn-group .btn").removeClass("active");
        if (estado === "1") {
            $("#btnFiltroActivos").addClass("active");
        } else if (estado === "0") {
            $("#btnFiltroInactivos").addClass("active");
        } else {
            $("#btnFiltroTodos").addClass("active");
        }
    };

    const filtrarPorEstado = (estado) => {
        cargaBancos(estado);
    };

    const grabarNuevoBancos = async () => {
        const nombre = _val("#nombre");

        let auxValidacion = "";
        auxValidacion += validar_espacio(nombre, "nombre", "nombre");

        if (auxValidacion !== "") return;

        $("#loadingScreen").show();
        try {
            const payload = {
                nombre: nombre,
                usuario: parseInt(window.API_USER_ID || 1)
            };

            const respuesta = await ApiClient.post("bancos", payload);

            if (respuesta && (respuesta.status == 200 || respuesta.status === 200)) {
                alertaNotificacion({
                    title: "Bancos",
                    text: "Ha sido Creado Con Éxito",
                    icon: "success"
                }, () => {
                    const id = (respuesta.detalle && respuesta.detalle[0]) ? respuesta.detalle[0].id : 0;
                    window.location = "bancos-update-" + id;
                });
            } else {
                logger.error(respuesta);
                alertaNotificacion({ title: "Error", text: "Error al crear el registro: " + (respuesta?.detalle || "Desconocido"), icon: "error" });
            }
        } catch (error) {
            logger.error("Error al guardar nuevo banco:", error);
            alertaNotificacion({ title: "Error de red", text: "Fallo al conectar con la API.", icon: "error" });
        } finally {
            $("#loadingScreen").hide();
        }
    };

    const btnNuevoBancos = () => { window.location = "bancos-create"; };
    const btnActBancos = (id) => { window.location = "bancos-update-" + id; };
    const btnVerBancos = (id) => { window.location = "bancos-read-" + id; };

    const cargaBancosUpd = async () => {
        $("#loadingScreen").show();
        const indice = _val("#indice");
        
        try {
            const respuesta = await ApiClient.get(`bancos/${indice}`);
            
            if (respuesta && respuesta.status === 200 && respuesta.detalle && respuesta.detalle[0]) {
                const d = respuesta.detalle[0];
                _setVal("#nombre", d.nombre);
                
                // Mostrar fechas de auditoría si existen los contenedores en el DOM
                const fec1El = _el("#fec1");
                if (fec1El) {
                    fec1El.innerText = `Created At: ${d.fechacreacion || d.fecha || 'N/A'}`;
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
            logger.error("Error al cargar detalle del banco:", error);
        } finally {
            $("#loadingScreen").hide();
        }
    };

    const grabarActBancos = async () => {
        const nombre = _val("#nombre");
        const id = _val("#indice");
        const estado = $("#inlineRadio1").prop("checked") ? 1 : 0;

        let auxValidacion = "";
        auxValidacion += validar_espacio(nombre, "nombre", "nombre");

        if (auxValidacion !== "") return;

        $("#loadingScreen").show();
        try {
            const payload = {
                id: parseInt(id),
                nombre: nombre,
                estado: estado,
                usuario: parseInt(window.API_USER_ID || 1)
            };

            const respuesta = await ApiClient.post("bancos/update", payload);
            
            if (respuesta && (respuesta.status == 200 || respuesta.status === 200)) {
                alertaNotificacion({
                    title: "Bancos",
                    text: "Ha sido Actualizado Con Éxito",
                    icon: "success"
                }, () => {
                    cargaBancosUpd();
                });
            } else {
                alertaNotificacion({ title: "Error", text: "Error al actualizar: " + (respuesta?.detalle || "Desconocido"), icon: "error" });
            }
        } catch (error) {
            logger.error("Error al actualizar banco:", error);
            alertaNotificacion({ title: "Error de red", text: "Error al conectar con la API.", icon: "error" });
        } finally {
            $("#loadingScreen").hide();
        }
    };
    
    const btnEliBancos = async (id) => {
        confirmarAccion({
            title: "Eliminar Banco",
            text: "¿Está seguro de eliminar este banco?",
            confirmButtonText: "Sí, eliminar"
        }, async () => {
            $("#loadingScreen").show();
            try {
                const respuesta = await ApiClient.delete(`bancos/${id}`);
                if (respuesta && (respuesta.status == 200 || respuesta.status === 200)) {
                    alertaNotificacion({ title: "Eliminado", text: "El banco fue eliminado con éxito.", icon: "success" });
                    await cargaBancos(state.filtroActual);
                } else {
                    alertaNotificacion({ title: "Error", text: "Error al eliminar: " + (respuesta?.detalle || "Desconocido"), icon: "error" });
                }
            } catch (error) {
                logger.error("Error al eliminar banco:", error);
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
        logger.info("Módulo Bancos V2 inicializado.");
    };

    document.addEventListener("DOMContentLoaded", init);

    /**
     * Exposición de la API Pública (Patrón Bridge)
     */
    return {
        cargaBancos,
        filtrarPorEstado,
        grabarNuevoBancos,
        btnNuevoBancos,
        btnActBancos,
        btnVerBancos,
        cargaBancosUpd,
        grabarActBancos,
        btnEliBancos
    };

})();

/**
 * Vinculación global de las funciones expuestas por el módulo.
 */
Object.keys(BancosModulo).forEach(fn => {
    window[fn] = BancosModulo[fn];
});
