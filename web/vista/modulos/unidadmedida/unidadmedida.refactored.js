/**
 * Módulo Unidad de Medida (Unidadmedida)
 * Arquitectura V2: ApiClient + DataTables
 */

const UnidadmedidaModulo = (() => {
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
    const cargaUnidadmedida = async () => {
        if (!state.tabla) {
            state.tabla = initDataTable("#tablaUnidadmedida");
        }

        try {
            $("#loadingScreen").show();
            const respuesta = await ApiClient.get("unidadmedida");
            state.tabla.clear();

            const datos = respuesta && Array.isArray(respuesta) ? respuesta : (respuesta?.detalle ? respuesta.detalle : []);

            datos.forEach((item) => {
                const statusBadge = UI.StatusBadge(item.estado);

                let btnAcciones = "";
                btnAcciones += UI.ActionButton({
                    id: item.id, action: "view", onClick: "btnVerUnidadmedida", label: "VER"
                });
                btnAcciones += UI.ActionButton({
                    id: item.id, action: "edit", onClick: "btnActUnidadmedida", label: "EDITAR"
                });

                state.tabla.row.add([
                    item.id,
                    item.nombre || "",
                    item.codigo || "",
                    item.descripcion || "",
                    statusBadge,
                    btnAcciones
                ]);
            });

            state.tabla.draw(false);
            if (typeof feather !== "undefined") feather.replace();
        } catch (error) {
            logger.error("Error cargando unidades de medida", error);
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Crear nuevo registro
     */
    const grabarNuevaUnidadmedida = async () => {
        const payload = {
            nombre: $("#nombre").val(),
            codigo: $("#codigo").val(),
            descripcion: $("#descripcion").val()
        };

        if (!payload.nombre || !payload.codigo) {
            alertaNotificacion({
                icon: "warning",
                title: "Faltan datos",
                text: "El Nombre y Código son obligatorios."
            });
            return;
        }

        try {
            $("#loadingScreen").show();
            const respuesta = await ApiClient.post("unidadmedida", payload);

            if (respuesta && respuesta.id) {
                alertaNotificacion(
                    {
                        icon: "success",
                        title: "Éxito",
                        text: "Unidad de medida creada correctamente."
                    },
                    () => {
                        window.location.href = `unidadmedida-update-${respuesta.id}`;
                    }
                );
            }
        } catch (error) {
            logger.error("Error al crear unidad de medida:", error);
            alertaNotificacion({
                icon: "error",
                title: "Error",
                text: "No se pudo crear la unidad de medida."
            });
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Cargar vista de Detalle / Actualización
     */
    const cargaUnidadmedidaUpd = async () => {
        const id = $("#indice").val();
        if (!id) return;

        try {
            $("#loadingScreen").show();
            const respuesta = await ApiClient.get(`unidadmedida/${id}`);
            const data = respuesta && respuesta.status === 200 ? respuesta.detalle : respuesta;

            if (data && data.id) {
                $("#nombre").val(data.nombre);
                $("#codigo").val(data.codigo);
                $("#descripcion").val(data.descripcion);
                $("#fec1").text(`Created At: ${data.fecha}`);
                $("#fec2").text(`Updated At: ${data.fechamodificacion}`);

                if (data.estado == 1) {
                    $("#inlineRadio1").prop("checked", true);
                } else {
                    $("#inlineRadio2").prop("checked", true);
                }
            } else {
                logger.error("Registro no encontrado.");
            }
        } catch (error) {
            logger.error("Error al cargar detalle de unidad de medida:", error);
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Actualizar registro existente
     */
    const grabarActUnidadmedida = async () => {
        const id = $("#indice").val();
        const payload = {
            id: id,
            nombre: $("#nombre").val(),
            codigo: $("#codigo").val(),
            descripcion: $("#descripcion").val(),
            estado: $("#inlineRadio1").is(":checked") ? 1 : 0
        };

        if (!payload.nombre || !payload.codigo) {
            alertaNotificacion({
                icon: "warning",
                title: "Faltan datos",
                text: "El Nombre y Código son obligatorios."
            });
            return;
        }

        try {
            $("#loadingScreen").show();
            const respuesta = await ApiClient.post("unidadmedida/update", payload);

            alertaNotificacion(
                {
                    icon: "success",
                    title: "Éxito",
                    text: "Unidad de medida actualizada correctamente."
                },
                () => {
                    cargaUnidadmedidaUpd();
                }
            );
        } catch (error) {
            logger.error("Error al actualizar unidad de medida:", error);
            alertaNotificacion({
                icon: "error",
                title: "Error",
                text: "No se pudo actualizar la unidad de medida."
            });
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Eliminar registro (lógicamente)
     */
    const eliminarUnidadmedida = () => {
        const id = $("#indice").val();
        if (!id) return;

        confirmarAccion(
            {
                title: "¿Estás seguro?",
                text: "Se eliminará esta unidad de medida.",
                confirmText: "Sí, eliminar",
                cancelText: "Cancelar",
                icon: "warning"
            },
            async () => {
                try {
                    $("#loadingScreen").show();
                    await ApiClient.delete(`unidadmedida/${id}`);
                    alertaNotificacion(
                        {
                            icon: "success",
                            title: "Eliminado",
                            text: "Unidad de medida eliminada correctamente."
                        },
                        () => {
                            window.location.href = "unidadmedida";
                        }
                    );
                } catch (error) {
                    logger.error("Error al eliminar unidad de medida:", error);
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
        cargaUnidadmedida,
        grabarNuevaUnidadmedida,
        cargaUnidadmedidaUpd,
        grabarActUnidadmedida,
        eliminarUnidadmedida
    };
})();

window.cargaUnidadmedida = UnidadmedidaModulo.cargaUnidadmedida;
window.grabarNuevaUnidadmedida = UnidadmedidaModulo.grabarNuevaUnidadmedida;
window.cargaUnidadmedidaUpd = UnidadmedidaModulo.cargaUnidadmedidaUpd;
window.grabarActUnidadmedida = UnidadmedidaModulo.grabarActUnidadmedida;
window.eliminarUnidadmedida = UnidadmedidaModulo.eliminarUnidadmedida;

window.btnVerUnidadmedida = (id) => { window.location.href = `unidadmedida-read-${id}`; };
window.btnActUnidadmedida = (id) => { window.location.href = `unidadmedida-update-${id}`; };
