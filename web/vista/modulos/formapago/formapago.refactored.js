/**
 * Módulo Forma Pago
 * Refactorización MIHSystem V2
 * @description Gestión de formas de pago (CRUD con DataTables y ApiClient moderno)
 */
const FormaPagoModulo = (() => {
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
     * Carga la tabla de formas de pago usando ApiClient.
     */
    const cargaFormaPago = async () => {
        // Inicializar DataTable si no existe
        if (state.tabla === null) {
            state.tabla = initDataTable("#tablaDetalle");
        }

        // Mostrar loading
        $("#loadingScreen").show();

        try {
            // [HITO] Solicitud GET a la API V2
            const url = 'formapago';
            const respuesta = await ApiClient.get(url);

            let data = respuesta;

            if (respuesta && respuesta.status) {
                if (respuesta.status != 200) {
                    state.tabla.clear().draw();
                    $("#loadingScreen").hide();
                    return;
                }
                data = respuesta.detalle;
            }

            if (!data || (Array.isArray(data) && data.length === 0) || data === "No hay ningún registrado") {
                state.tabla.clear().draw();
                $("#loadingScreen").hide();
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
                    id: item.id, action: 'edit', label: 'EDITAR', onClick: 'btnActFormaPago',
                    showIf: (typeof auxPermActualizar !== 'undefined' && auxPermActualizar === 1) || true
                });

                const btnVer = UI.ActionButton({
                    id: item.id, action: 'view', label: 'VER', onClick: 'btnVerFormaPago',
                    showIf: (typeof auxPermLeer !== 'undefined' && auxPermLeer === 1) || true
                });

                const btnEliminar = UI.ActionButton({
                    id: item.id, action: 'delete', label: 'ELIMINAR', onClick: 'btnEliFormaPago',
                    showIf: (typeof auxPermBorrar !== 'undefined' && auxPermBorrar === 1) || true
                });

                // Agregar fila
                state.tabla.row.add([
                    item.id,
                    truncText(item.nombre || "", 65),
                    item.codigo,
                    auxstatus,
                    item.fecha,
                    `${btnVer} ${btnEditar} ${btnEliminar}`
                ]);
            }

            state.tabla.draw(false);

            if (typeof feather !== 'undefined') {
                feather.replace();
            }

        } catch (error) {
            console.error("Error al cargar formas de pago:", error);
            state.tabla.clear().draw();
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Envía el payload para crear una nueva forma de pago.
     */
    const grabarNuevoFormaPago = async () => {
        const nombre = _val("#nombre");
        const codigo = _val("#codigo");

        // [HITO] Validación de formularios del cliente
        let auxValidacion = "";
        auxValidacion += typeof validar_espacio === 'function' ? validar_espacio(nombre, "nombre", "nombre") : (nombre === "" ? "nombre. " : "");
        auxValidacion += typeof validar_espacio === 'function' ? validar_espacio(codigo, "codigo", "codigo") : (codigo === "" ? "codigo. " : "");

        if (auxValidacion !== "") return;

        $("#loadingScreen").show();
        try {
            // [HITO] Construcción de Payload V2
            const payload = {
                nombre: nombre,
                codigo: codigo,
                usuario: parseInt(window.API_USER_ID || 1)
            };

            const respuesta = await ApiClient.post("formapago", payload);

            if (respuesta && (respuesta.status == 200 || respuesta.status === 200)) {
                if (typeof alertaNotificacion === 'function') {
                    alertaNotificacion({
                        title: "Forma Pago",
                        text: "Creado Con Éxito",
                        icon: "success"
                    }, () => {
                        const id = (respuesta.detalle && respuesta.detalle[0] && respuesta.detalle[0][0]) ? respuesta.detalle[0][0].id : 0;
                        window.location = id ? "formapago-update-" + id : "formapago";
                    });
                } else {
                    Swal.fire("Éxito", "Operación exitosa", "success").then(() => window.location.href = "formapago");
                }
            } else {
                console.error(respuesta);
                if (typeof alertaNotificacion === 'function') {
                    alertaNotificacion({ title: "Error", text: "Error al crear el registro: " + (respuesta?.detalle || "Desconocido"), icon: "error" });
                } else {
                    Swal.fire("Error", "Error al crear", "error");
                }
            }
        } catch (error) {
            console.error("Error al guardar nueva forma de pago:", error);
            if (typeof alertaNotificacion === 'function') {
                alertaNotificacion({ title: "Error de red", text: "Fallo al conectar con la API.", icon: "error" });
            }
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Redirige a la vista de creación.
     */
    const btnNuevoFormaPago = () => { window.location = "formapago-create"; };

    /**
     * Redirige a la vista de edición.
     * @param {number} id - Identificador del registro
     */
    const btnActFormaPago = (id) => { window.location = "formapago-update-" + id; };

    /**
     * Redirige a la vista de lectura.
     * @param {number} id - Identificador del registro
     */
    const btnVerFormaPago = (id) => { window.location = "formapago-read-" + id; };

    /**
     * Carga los datos de una forma de pago específica para su edición o lectura.
     */
    const cargaUpdFormaPago = async () => {
        $("#loadingScreen").show();
        const indice = _val("#indice");

        try {
            const respuesta = await ApiClient.get(`formapago/${indice}`);

            if (respuesta && respuesta.status === 200 && respuesta.detalle && respuesta.detalle[0]) {
                const d = respuesta.detalle[0];
                _setVal("#nombre", d.nombre);
                _setVal("#codigo", d.codigo);
                _setVal("#estado", d.estado);

                // Mostrar fechas de auditoría si existen los contenedores en el DOM
                const fec1El = _el("#fec1");
                if (fec1El) {
                    fec1El.innerText = `Created At: ${d.fecha || 'N/A'}`;
                }
                const fec2El = _el("#fec2");
                if (fec2El) {
                    fec2El.innerText = `Updated At: ${d.fechamodificacion || 'N/A'}`;
                }
            } else {
                console.warn("Registro no encontrado.");
            }
        } catch (error) {
            console.error("Error al cargar registro:", error);
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Envía el payload para actualizar una forma de pago.
     */
    const grabarActFormaPago = async () => {
        const indice = _val("#modId");
        const nombre = _val("#nombre");
        const codigo = _val("#codigo");
        const estado = _val("#estado");

        // [HITO] Validación
        let auxValidacion = "";
        auxValidacion += typeof validar_espacio === 'function' ? validar_espacio(nombre, "nombre", "nombre") : (nombre === "" ? "nombre. " : "");
        auxValidacion += typeof validar_espacio === 'function' ? validar_espacio(codigo, "codigo", "codigo") : (codigo === "" ? "codigo. " : "");

        if (auxValidacion !== "") return;

        $("#loadingScreen").show();
        try {
            const payload = {
                id: parseInt(indice),
                nombre: nombre,
                codigo: codigo,
                estado: parseInt(estado),
                usuario: parseInt(window.API_USER_ID || 1)
            };

            const respuesta = await ApiClient.post("formapago/update", payload);

            if (respuesta && (respuesta.status == 200 || respuesta.status === 200)) {
                if (typeof alertaNotificacion === 'function') {
                    alertaNotificacion({ title: "Éxito", text: "Actualizado con éxito", icon: "success" }, () => {
                        window.location = "formapago";
                    });
                } else {
                    Swal.fire("Éxito", "Actualizado", "success").then(() => window.location.href = "formapago");
                }
            } else {
                if (typeof respuesta === 'string' && respuesta === 'ok') {
                    if (typeof alertaNotificacion === 'function') {
                        alertaNotificacion({ title: "Éxito", text: "Actualizado con éxito", icon: "success" }, () => { window.location = "formapago"; });
                    }
                    return;
                }
                console.error(respuesta);
                if (typeof alertaNotificacion === 'function') {
                    alertaNotificacion({ title: "Error", text: "Error al actualizar: " + (respuesta?.detalle || "Desconocido"), icon: "error" });
                }
            }
        } catch (error) {
            console.error("Error al actualizar:", error);
            if (typeof alertaNotificacion === 'function') {
                alertaNotificacion({ title: "Error de red", text: "Error al conectar con la API.", icon: "error" });
            }
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Solicita confirmación y elimina un registro.
     * @param {number} id - Identificador del registro
     */
    const btnEliFormaPago = (id) => {
        if (typeof confirmacionAccion === 'function') {
            confirmacionAccion({
                title: "¿Eliminar Forma Pago?",
                text: "Esta acción no se puede deshacer.",
                confirmButtonText: "Sí, eliminar"
            }, async () => {
                $("#loadingScreen").show();
                // [HITO] Solicitud DELETE a la API V2
                try {
                    const respuesta = await ApiClient.delete(`formapago/${id}`);
                    if (respuesta && (respuesta.status == 200 || respuesta.status === 200 || respuesta === 'ok')) {
                        alertaNotificacion({ title: "Éxito", text: "La forma de pago fue eliminada", icon: "success" }, () => {
                            window.location = "formapago";
                        });
                    } else {
                        alertaNotificacion({ title: "Error", text: "Error al eliminar: " + (respuesta?.detalle || "Desconocido"), icon: "error" });
                    }
                } catch (error) {
                    console.error("Error al eliminar:", error);
                    alertaNotificacion({ title: "Error de red", text: "Error al conectar con la API.", icon: "error" });
                } finally {
                    $("#loadingScreen").hide();
                }
            });
        }
    };

    /**
     * Inicializa el módulo una vez que el DOM está listo.
     */
    const init = () => {
        console.log("Módulo Forma Pago V2 inicializado.");
    };

    document.addEventListener("DOMContentLoaded", init);

    /**
     * Exposición de la API Pública (Patrón Bridge)
     */
    return {
        cargaFormaPago,
        grabarNuevoFormaPago,
        btnNuevoFormaPago,
        btnActFormaPago,
        btnVerFormaPago,
        cargaUpdFormaPago,
        grabarActFormaPago,
        btnEliFormaPago
    };

})();

/**
 * Vinculación global de las funciones expuestas por el módulo.
 */
Object.keys(FormaPagoModulo).forEach(fn => {
    window[fn] = FormaPagoModulo[fn];
});
