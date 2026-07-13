/**
 * Módulo Regiones
 * Arquitectura V2: ApiClient + DataTables
 */

const RegionesModulo = (() => {
    const state = {
        tabla: null
    };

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
     * Cargar grilla principal
     */
    const cargaRegiones = async () => {
        if (!state.tabla) {
            state.tabla = initDataTable("#tablaDetalle");
        }

        try {
            $("#loadingScreen").show();
            const respuesta = await ApiClient.get("regiones");
            state.tabla.clear();

            const datos = respuesta && Array.isArray(respuesta) ? respuesta : (respuesta?.detalle ? respuesta.detalle : []);

            datos.forEach((item) => {
                const statusBadge = UI.StatusBadge(item.estado);

                let btnAcciones = "";
                btnAcciones += UI.ActionButton({ 
                    id: item.id, action: "view", onClick: "btnVerRegiones", label: "VER"
                });
                btnAcciones += UI.ActionButton({ 
                    id: item.id, action: "edit", onClick: "btnActRegiones", label: "EDITAR"
                });

                state.tabla.row.add([
                    item.id,
                    item.nombre || "",
                    item.codigo || "",
                    statusBadge,
                    item.fechamodificacion || item.fecha || "",
                    btnAcciones
                ]);
            });

            state.tabla.draw(false);
            if (typeof feather !== "undefined") feather.replace();
        } catch (error) {
            logger.error("Error cargando regiones", error);
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Cargar Select de Países
     */
    const cargarSelectPaises = async (seleccionado = null) => {
        try {
            const respuesta = await ApiClient.get("regiones/paises");
            const datos = respuesta && Array.isArray(respuesta) ? respuesta : (respuesta?.detalle ? respuesta.detalle : []);
            
            const $select = $("#pais");
            $select.empty();
            $select.append(new Option("Seleccione un País", ""));
            
            datos.forEach(pais => {
                const isSelected = seleccionado && seleccionado == pais.id;
                $select.append(new Option(pais.nombre, pais.id, false, isSelected));
            });
        } catch (error) {
            logger.error("Error cargando select de países", error);
        }
    };

    /**
     * Cargar vista de Creación
     */
    const cargaRegionesInicio = async () => {
        $("#loadingScreen").show();
        await cargarSelectPaises();
        $("#loadingScreen").hide();
    };

    /**
     * Crear nuevo registro
     */
    const grabarNuevoRegiones = async () => {
        const payload = {
            nombre: $("#nombre").val(),
            codigo: $("#codigo").val(),
            iso: $("#iso").val(),
            pais: $("#pais").val()
        };

        if (payload.nombre === "" || payload.codigo === "") {
            alertaNotificacion({
                icon: "warning",
                title: "Faltan datos",
                text: "Los campos Nombre y Código son obligatorios."
            });
            return;
        }

        try {
            $("#loadingScreen").show();
            const respuesta = await ApiClient.post("regiones", payload);

            if (respuesta && respuesta.id) {
                alertaNotificacion(
                    {
                        icon: "success",
                        title: "Éxito",
                        text: "Región creada correctamente."
                    },
                    () => {
                        window.location.href = `regiones-update-${respuesta.id}`;
                    }
                );
            }
        } catch (error) {
            logger.error("Error al crear región:", error);
            alertaNotificacion({
                icon: "error",
                title: "Error",
                text: "No se pudo crear la región."
            });
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Cargar vista de Detalle / Actualización
     */
    const cargaRegionesUpd = async () => {
        const id = $("#indice").val() || window.location.href.split('-').pop();
        if (!id) return;

        try {
            $("#loadingScreen").show();
            const respuesta = await ApiClient.get(`regiones/${id}`);
            const data = respuesta && respuesta.status === 200 ? respuesta.detalle : respuesta;

            if (data && data.id) {
                $("#nombre").val(data.nombre);
                $("#codigo").val(data.codigo);
                $("#iso").val(data.iso);
                
                // Cargar países y seleccionar el actual
                await cargarSelectPaises(data.pais);

                if (data.estado == 1) {
                    $("#inlineRadio1").prop("checked", true);
                } else {
                    $("#inlineRadio2").prop("checked", true);
                }
            } else {
                logger.error("Registro no encontrado.");
            }
        } catch (error) {
            logger.error("Error al cargar detalle de región:", error);
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Actualizar registro existente
     */
    const grabarActRegiones = async () => {
        const id = window.location.href.split('-').pop();
        const payload = {
            id: id,
            nombre: $("#nombre").val(),
            codigo: $("#codigo").val(),
            iso: $("#iso").val(),
            pais: $("#pais").val(),
            estado: $("#inlineRadio1").is(":checked") ? 1 : 0
        };

        if (payload.nombre === "" || payload.codigo === "") {
            alertaNotificacion({
                icon: "warning",
                title: "Faltan datos",
                text: "Los campos Nombre y Código son obligatorios."
            });
            return;
        }

        try {
            $("#loadingScreen").show();
            await ApiClient.post("regiones/update", payload);

            alertaNotificacion(
                {
                    icon: "success",
                    title: "Éxito",
                    text: "Región actualizada correctamente."
                },
                () => {
                    cargaRegionesUpd();
                }
            );
        } catch (error) {
            logger.error("Error al actualizar región:", error);
            alertaNotificacion({
                icon: "error",
                title: "Error",
                text: "No se pudo actualizar la región."
            });
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Eliminar registro (lógicamente)
     */
    const eliminarRegiones = () => {
        const id = window.location.href.split('-').pop();
        if (!id) return;

        confirmarAccion(
            {
                title: "¿Estás seguro?",
                text: "Se eliminará esta región.",
                confirmText: "Sí, eliminar",
                cancelText: "Cancelar",
                icon: "warning"
            },
            async () => {
                try {
                    $("#loadingScreen").show();
                    await ApiClient.delete(`regiones/${id}`);
                    alertaNotificacion(
                        {
                            icon: "success",
                            title: "Eliminado",
                            text: "Región eliminada correctamente."
                        },
                        () => {
                            window.location.href = "regiones";
                        }
                    );
                } catch (error) {
                    logger.error("Error al eliminar región:", error);
                    alertaNotificacion({
                        icon: "error",
                        title: "Error",
                        text: "No se pudo eliminar."
                    });
                } finally {
                    $("#loadingScreen").hide();
                }
            }
        );
    };

    return {
        cargaRegiones,
        cargaRegionesInicio,
        grabarNuevoRegiones,
        cargaRegionesUpd,
        grabarActRegiones,
        eliminarRegiones
    };
})();

window.cargaRegiones = RegionesModulo.cargaRegiones;
window.cargaRegionesInicio = RegionesModulo.cargaRegionesInicio;
window.grabarNuevoRegiones = RegionesModulo.grabarNuevoRegiones;
window.cargaRegionesUpd = RegionesModulo.cargaRegionesUpd;
window.grabarActRegiones = RegionesModulo.grabarActRegiones;
window.eliminarRegiones = RegionesModulo.eliminarRegiones;

window.btnNuevoRegiones = () => { window.location.href = `regiones-create`; };
window.btnVerRegiones = (id) => { window.location.href = `regiones-read-${id}`; };
window.btnActRegiones = (id) => { window.location.href = `regiones-update-${id}`; };
