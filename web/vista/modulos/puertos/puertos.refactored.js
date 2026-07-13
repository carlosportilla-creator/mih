/**
 * Módulo Refactorizado V2: Puertos
 * Arquitectura: Vanilla JS + API Client V2
 */

const PuertosModulo = (() => {

    const state = {
        tabla: null,
        paisesCache: []
    };

    /** Helpers del DOM */
    const _el = (s) => document.querySelector(s);
    const _val = (s) => _el(s)?.value || "";
    const _setVal = (s, v) => { const el = _el(s); if (el) el.value = v; };

    /**
     * Cargar el select de países (usado en crear/actualizar)
     */
    const cargarPaisesSelect = async () => {
        try {
            const selectPais = _el("#pais");
            if (!selectPais) return;

            // En V2 tenemos /v2/paises o asumo que puedo llamar a ApiClient.get("paises/select") o similar.
            // En legacy el endpoint era app/ajax/paises.ajax.php -> "obtpaisesselect".
            // Para V2, el endpoint probablemente es "paises" o "paises/select"
            const respuesta = await ApiClient.get("paises"); 
            selectPais.innerHTML = "";
            const defaultOpt = document.createElement("option");
            defaultOpt.value = "0";
            defaultOpt.textContent = "Seleccione";
            selectPais.appendChild(defaultOpt);

            if (respuesta && (respuesta.status == 200 || respuesta.status === 200) && respuesta.detalle) {
                respuesta.detalle.forEach(pais => {
                    const opt = document.createElement("option");
                    opt.value = pais.id;
                    opt.textContent = pais.nombre;
                    selectPais.appendChild(opt);
                });
            }
        } catch (error) {
            logger.error("Error cargando países", error);
        }
    };

    const cargaDetPuertos = async () => {
        await cargarPaisesSelect();
    };

    const cargaPuertos = async () => {
        try {
            state.tabla = initDataTable("#tablaPuertos", {
                pageLength: 25,
                columnDefs: [
                    { targets: "no-sort", orderable: false }
                ]
            });

            const respuesta = await ApiClient.get("puertos");

            if (!respuesta || (respuesta.status != 200 && respuesta.status !== 200) || !respuesta.detalle) {
                logger.warn("No se encontraron puertos");
                return;
            }

            state.tabla.clear();

            respuesta.detalle.forEach(item => {
                const statusBadge = UI.StatusBadge(item.estado);

                let btnAcciones = "";
                // Como legacy auxDspLeer, asumo que existen permisos
                btnAcciones += UI.ActionButton({ 
                    id: item.id, action: "view", onClick: "btnVerPuertos", label: "VER"
                });
                btnAcciones += UI.ActionButton({ 
                    id: item.id, action: "edit", onClick: "btnActPuertos", label: "EDITAR"
                });

                state.tabla.row.add([
                    item.id,
                    item.nombre,
                    item.codigo,
                    item.paisRel ? item.paisRel.nombre : item.pais,
                    statusBadge,
                    item.fechamodificacion || item.fecha || "",
                    btnAcciones
                ]);
            });
            
            state.tabla.columns.adjust().draw(false);
            feather.replace();
        } catch (error) {
            logger.error("Error cargando puertos", error);
        }
    };

    const grabarNuevoPuertos = async () => {
        const pais = _val("#pais");
        const nombre = _val("#nombre");
        const codigo = _val("#codigo");

        let auxValidacion = "";
        auxValidacion += validar_espacio(nombre, "nombre", "nombre");

        if (auxValidacion !== "") return;

        $("#loadingScreen").show();
        try {
            const payload = {
                pais: parseInt(pais),
                nombre: nombre,
                codigo: codigo,
                usuario: parseInt(window.API_USER_ID || 1)
            };

            const respuesta = await ApiClient.post("puertos", payload);

            if (respuesta && (respuesta.status == 200 || respuesta.status === 200)) {
                alertaNotificacion({
                    title: "Puertos",
                    text: "Ha sido Creado Con Éxito",
                    icon: "success"
                }, () => {
                    const id = (respuesta.detalle && respuesta.detalle[0]) ? respuesta.detalle[0].id : 0;
                    window.location = "puertos-update-" + id;
                });
            } else {
                alertaNotificacion({ title: "Error", text: "Error al crear: " + (respuesta?.detalle || "Desconocido"), icon: "error" });
            }
        } catch (error) {
            logger.error("Error al guardar nuevo puerto:", error);
            alertaNotificacion({ title: "Error de red", text: "Fallo al conectar con la API.", icon: "error" });
        } finally {
            $("#loadingScreen").hide();
        }
    };

    const btnNuevoPuertos = () => { window.location = "puertos-create"; };
    const btnActPuertos = (id) => { window.location = "puertos-update-" + id; };
    const btnVerPuertos = (id) => { window.location = "puertos-read-" + id; };

    const cargaPuertosUpd = async () => {
        $("#loadingScreen").show();
        await cargarPaisesSelect();

        const indice = _val("#indice");
        
        try {
            const respuesta = await ApiClient.get(`puertos/${indice}`);
            
            if (respuesta && respuesta.status === 200 && respuesta.detalle && respuesta.detalle[0]) {
                const d = respuesta.detalle[0];
                _setVal("#pais", d.pais);
                _setVal("#nombre", d.nombre);
                _setVal("#codigo", d.codigo);
                
                const fec1El = _el("#fec1");
                if (fec1El) fec1El.innerText = `Created At: ${d.fechacreacion || d.fecha || 'N/A'}`;
                
                const fec2El = _el("#fec2");
                if (fec2El) fec2El.innerText = `Updated At: ${d.fechamodificacion || 'N/A'}`;

                if (d.estado == "1") {
                    $("#inlineRadio1").prop("checked", true);
                } else {
                    $("#inlineRadio2").prop("checked", true);
                }
            } else {
                logger.error("Registro no encontrado.");
            }
        } catch (error) {
            logger.error("Error al cargar detalle de puerto:", error);
        } finally {
            $("#loadingScreen").hide();
        }
    };

    const grabarActPuertos = async () => {
        const pais = _val("#pais");
        const nombre = _val("#nombre");
        const codigo = _val("#codigo");
        const id = _val("#indice");
        const estado = $("#inlineRadio1").prop("checked") ? 1 : 0;

        let auxValidacion = "";
        auxValidacion += validar_espacio(nombre, "nombre", "nombre");
        auxValidacion += validar_espacio(codigo, "codigo", "codigo");
        auxValidacion += validar_select(pais, "pais", "pais");

        if (auxValidacion !== "") return;

        $("#loadingScreen").show();
        try {
            const payload = {
                id: parseInt(id),
                pais: parseInt(pais),
                nombre: nombre,
                codigo: codigo,
                estado: estado,
                usuario: parseInt(window.API_USER_ID || 1)
            };

            const respuesta = await ApiClient.post("puertos/update", payload);
            
            if (respuesta && (respuesta.status == 200 || respuesta.status === 200)) {
                alertaNotificacion({
                    title: "Puertos",
                    text: "Ha sido Actualizado Con Éxito",
                    icon: "success"
                }, () => {
                    cargaPuertosUpd();
                });
            } else {
                alertaNotificacion({ title: "Error", text: "Error al actualizar: " + (respuesta?.detalle || "Desconocido"), icon: "error" });
            }
        } catch (error) {
            logger.error("Error al actualizar puerto:", error);
            alertaNotificacion({ title: "Error de red", text: "Error al conectar con la API.", icon: "error" });
        } finally {
            $("#loadingScreen").hide();
        }
    };
    
    const btnEliPuertos = async (id) => {
        confirmarAccion({
            title: "Eliminar Puerto",
            text: "¿Está seguro de eliminar este puerto?",
            confirmButtonText: "Sí, eliminar"
        }, async () => {
            $("#loadingScreen").show();
            try {
                const respuesta = await ApiClient.delete(`puertos/${id}`);
                if (respuesta && (respuesta.status == 200 || respuesta.status === 200)) {
                    alertaNotificacion({ title: "Eliminado", text: "El puerto fue eliminado con éxito.", icon: "success" });
                    // No podemos recargar la vista entera o si
                    window.location = "puertos";
                } else {
                    alertaNotificacion({ title: "Error", text: "Error al eliminar: " + (respuesta?.detalle || "Desconocido"), icon: "error" });
                }
            } catch (error) {
                logger.error("Error al eliminar puerto:", error);
                alertaNotificacion({ title: "Error de red", text: "Fallo al conectar con la API.", icon: "error" });
            } finally {
                $("#loadingScreen").hide();
            }
        });
    };

    /**
     * Inicializa el módulo
     */
    const init = () => {
        logger.info("Módulo Puertos V2 inicializado.");
    };

    document.addEventListener("DOMContentLoaded", init);

    /**
     * Exposición de la API Pública
     */
    return {
        cargaPuertos,
        cargaDetPuertos,
        grabarNuevoPuertos,
        btnNuevoPuertos,
        btnActPuertos,
        btnVerPuertos,
        cargaPuertosUpd,
        grabarActPuertos,
        btnEliPuertos
    };

})();

Object.keys(PuertosModulo).forEach(fn => {
    window[fn] = PuertosModulo[fn];
});
