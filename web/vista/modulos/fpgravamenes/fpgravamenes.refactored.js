/**
 * Archivo JS para Control Front-end del Modulo Formas de Pago de Gravamenes
 * @author Generado por Agente V2
 * @version 2.0
 */
const FpGravamenesModulo = (() => {
    'use strict';

    const state = {
        tabla: null,
        filtroActual: "1"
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
     * Carga y renderiza la tabla de formas de pago en el Index.
     */
    const cargaFpGravamenes = async () => {
        $("#loadingScreen").show();
        try {
            const respuesta = await ApiClient.get("fpgravamenes");
            const data = (respuesta && respuesta.status === 200) ? respuesta.detalle : [];
            renderTabla(data);
        } catch (error) {
            logger.error("Error al cargar la grilla:", error);
            alertaNotificacion({ title: "Error", text: "Fallo al conectar con la API.", icon: "error" });
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Filtra los registros en la tabla por estado (Mock para Mantener Interfaz).
     * Nota: En este módulo parece que no hay 'estado' en BD, pero simulamos si fuese necesario, 
     * o simplemente refrescamos.
     * @param {string} estado 
     */
    const filtrarPorEstado = async (estado) => {
        $("#loadingScreen").show();
        // Ajustar visual de los botones de filtro
        $("#btnFiltroActivos, #btnFiltroInactivos, #btnFiltroTodos").removeClass("active");
        if (estado === "1") $("#btnFiltroActivos").addClass("active");
        else if (estado === "0") $("#btnFiltroInactivos").addClass("active");
        else $("#btnFiltroTodos").addClass("active");

        try {
            // Nota: Si la API de FpGravamenes soporta filtro por estado, usaríamos:
            // const uri = estado !== "" ? `fpgravamenes?estado=${estado}` : "fpgravamenes";
            // Pero como no lo vimos en la tabla, lo dejamos en /fpgravamenes por defecto
            const respuesta = await ApiClient.get("fpgravamenes");
            const data = (respuesta && respuesta.status === 200) ? respuesta.detalle : [];
            renderTabla(data);
        } catch (error) {
            logger.error("Error al filtrar la grilla:", error);
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Inicializa DataTables con configuración regional y de ordenamiento.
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
     * Función interna para renderizar la tabla DataTables.
     */
    const renderTabla = (data) => {
        if (state.tabla === null) {
            state.tabla = initDataTable("#tablaFpGravamenes");
        }

        if (!data || (Array.isArray(data) && data.length === 0)) {
            state.tabla.clear().draw();
            return;
        }

        state.tabla.clear();

        for (let i = 0; i < data.length; i++) {
            let item = data[i];
            if (!item || !item.id) continue;

            const puedeLeer = typeof window.auxDspLeer !== 'undefined' ? window.auxDspLeer : "1";
            const puedeActualizar = typeof window.auxDspActualizar !== 'undefined' ? window.auxDspActualizar : "1";

            const btnVer = UI.ActionButton({
                id: item.id, action: 'view', label: 'VER', onClick: 'btnVerFpGravamenes',
                showIf: (puedeLeer === "1" || puedeLeer === 1)
            });

            const btnEditar = UI.ActionButton({
                id: item.id, action: 'edit', label: 'EDITAR', onClick: 'btnActFpGravamenes',
                showIf: (puedeActualizar === "1" || puedeActualizar === 1)
            });

            state.tabla.row.add([
                item.id,
                item.tipo || '',
                item.sigla || '',
                item.codigo || '',
                btnVer + btnEditar
            ]);
        }

        state.tabla.draw(false);

        if (typeof feather !== 'undefined' && window.feather) {
            feather.replace();
        }
    };

    /**
     * Envía payload POST a la API para crear una nueva forma de pago.
     */
    const grabarNuevoFpGravamenes = async () => {
        const codigo = _val("#codigo");
        const tipo = _val("#tipo");
        const sigla = _val("#sigla");

        let auxValidacion = "";
        auxValidacion += validar_espacio(codigo, "codigo", "codigo");
        auxValidacion += validar_espacio(tipo, "tipo", "tipo");
        auxValidacion += validar_espacio(sigla, "sigla", "sigla");

        if (auxValidacion !== "") return;

        $("#loadingScreen").show();
        try {
            const payload = {
                codigo: codigo,
                tipo: tipo,
                sigla: sigla,
                usuario: parseInt(window.API_USER_ID || 1)
            };

            const respuesta = await ApiClient.post("fpgravamenes", payload);

            if (respuesta && (respuesta.status == 200 || respuesta.status === 200)) {
                alertaNotificacion({
                    title: "Forma de Pago",
                    text: "Guardada Con Éxito",
                    icon: "success"
                }, () => {
                    window.location = "fpgravamenes";
                });
            } else {
                logger.error(respuesta);
                alertaNotificacion({ title: "Error", text: "Error al crear el registro: " + (respuesta?.detalle || "Desconocido"), icon: "error" });
            }
        } catch (error) {
            logger.error("Error al guardar nuevo:", error);
            alertaNotificacion({ title: "Error de red", text: "Fallo al conectar con la API.", icon: "error" });
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Navegación hacia Vistas.
     */
    const btnNuevoFpGravamenes = () => { window.location = "fpgravamenes-create"; };
    const btnActFpGravamenes = (id) => { window.location = "fpgravamenes-update-" + id; };
    const btnVerFpGravamenes = (id) => { window.location = "fpgravamenes-read-" + id; };

    /**
     * Carga detalle para Update/Read
     */
    const cargaUpdFpGravamenes = async () => {
        $("#loadingScreen").show();
        const indice = _val("#indice");

        try {
            const respuesta = await ApiClient.get(`fpgravamenes/${indice}`);

            if (respuesta && respuesta.status === 200 && respuesta.detalle && respuesta.detalle[0]) {
                const d = respuesta.detalle[0];
                _setVal("#codigo", d.codigo);
                _setVal("#tipo", d.tipo);
                _setVal("#sigla", d.sigla);

                const fec1El = _el("#fec1");
                if (fec1El) fec1El.innerText = `Created At: ${d.fechacreacion || 'N/A'}`;

                const fec2El = _el("#fec2");
                if (fec2El) fec2El.innerText = `Updated At: ${d.fechamodificacion || 'N/A'}`;
            } else {
                logger.error("Registro no encontrado.");
            }
        } catch (error) {
            logger.error("Error al cargar detalle:", error);
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Envía payload POST de Update.
     */
    const grabarActFpGravamenes = async () => {
        const codigo = _val("#codigo");
        const tipo = _val("#tipo");
        const sigla = _val("#sigla");
        const id = _val("#indice");

        let auxValidacion = "";
        auxValidacion += validar_espacio(codigo, "codigo", "codigo");
        auxValidacion += validar_espacio(tipo, "tipo", "tipo");
        auxValidacion += validar_espacio(sigla, "sigla", "sigla");

        if (auxValidacion !== "") return;

        $("#loadingScreen").show();
        try {
            const payload = {
                id: parseInt(id),
                codigo: codigo,
                tipo: tipo,
                sigla: sigla,
                usuario: parseInt(window.API_USER_ID || 1)
            };

            const respuesta = await ApiClient.post("fpgravamenes/update", payload);

            if (respuesta && (respuesta.status == 200 || respuesta.status === 200)) {
                alertaNotificacion({
                    title: "Forma de Pago",
                    text: "Actualizada Con Éxito",
                    icon: "success"
                }, () => {
                    cargaUpdFpGravamenes();
                });
            } else {
                alertaNotificacion({ title: "Error", text: "Error al actualizar: " + (respuesta?.detalle || "Desconocido"), icon: "error" });
            }
        } catch (error) {
            logger.error("Error al actualizar:", error);
            alertaNotificacion({ title: "Error de red", text: "Fallo al conectar con la API.", icon: "error" });
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Elimina el registro por ID vía DELETE.
     */
    const btnEliFpGravamenes = async (id) => {
        confirmarAccion({
            title: "Eliminar Registro",
            text: "¿Está seguro de que desea eliminar este registro?",
            confirmButtonText: "Sí, eliminar"
        }, async () => {
            $("#loadingScreen").show();
            try {
                const respuesta = await ApiClient.delete(`fpgravamenes/${id}`);
                if (respuesta && (respuesta.status == 200 || respuesta.status === 200)) {
                    alertaNotificacion({ title: "Éxito", text: "El registro fue eliminado", icon: "success" }, () => {
                        window.location = "fpgravamenes";
                    });
                } else {
                    alertaNotificacion({ title: "Error", text: "Error al eliminar: " + (respuesta?.detalle || "Desconocido"), icon: "error" });
                }
            } catch (error) {
                logger.error("Error al eliminar:", error);
                alertaNotificacion({ title: "Error de red", text: "Error al conectar con la API.", icon: "error" });
            } finally {
                $("#loadingScreen").hide();
            }
        });
    };

    return {
        cargaFpGravamenes,
        filtrarPorEstado,
        grabarNuevoFpGravamenes,
        btnNuevoFpGravamenes,
        btnActFpGravamenes,
        btnVerFpGravamenes,
        cargaUpdFpGravamenes,
        grabarActFpGravamenes,
        btnEliFpGravamenes
    };

})();

Object.keys(FpGravamenesModulo).forEach(fn => {
    window[fn] = FpGravamenesModulo[fn];
});
