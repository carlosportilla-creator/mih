/**
 * Módulo Modalidad de Venta
 * Refactorización MIHSystem V2
 * @description Gestión de modalidades de venta (CRUD con DataTables y ApiClient moderno)
 */
const ModalidadVentaModulo = (() => {
    'use strict';

    /** @type {Object} Estado local del módulo */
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
     * Carga el listado principal de la tabla desde la API.
     * @async
     */
    const cargaModalidadventa = async () => {
        $("#loadingScreen").show();
        try {
            const respuesta = await ApiClient.get("modalidadventa");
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
     * Renderiza o actualiza la instancia de DataTables con los datos obtenidos.
     * @param {Array} data - Array de objetos que representan los registros
     */
    const renderTabla = (data) => {
        if ($.fn.DataTable.isDataTable('#tablaDetalle')) {
            state.tabla.clear().destroy();
        }

        const tbody = _el('#tablaDetalle tbody');
        if (tbody) tbody.innerHTML = '';

        state.tabla = $('#tablaDetalle').DataTable({
            data: data,
            pageLength: 25,
            columns: [
                { data: 'id' },
                { data: 'nombre' },
                { data: 'codigo' },
                { 
                    data: 'estado',
                    render: (data) => UI.StatusBadge(data)
                },
                { data: 'fechamodificacion' },
                {
                    data: null,
                    render: (data) => {
                        return UI.ActionButton({ id: data.id, action: "view", onClick: "btnVerModalidadventa", label: "Ver" }) +
                               UI.ActionButton({ id: data.id, action: "edit", onClick: "btnActModalidadventa", label: "Editar" });
                    },
                    orderable: false,
                    className: "no-sort"
                }
            ],
            drawCallback: function() {
                if (feather) feather.replace();
            }
        });
    };

    /**
     * Filtra la tabla por estado (Activo, Inactivo, Todos).
     * Utiliza componentes de interfaz estándar para iluminar el botón activo.
     * @param {string} estado - "1" activo, "0" inactivo, "" todos
     */
    const filtrarPorEstado = (estado) => {
        state.filtroActual = estado;
        if (state.tabla) {
            state.tabla.column(3).search(estado ? `^${estado}$` : '', true, false).draw();
        }
        
        UI.UpdateFilterButtons(".btn-group", estado, { "1": "#btnFiltroActivos", "0": "#btnFiltroInactivos", "": "#btnFiltroTodos" });
    };

    /**
     * Redirige a la vista de creación.
     */
    const btnNuevoModalidadventa = () => {
        window.location = "modalidadventa-create";
    };

    /**
     * Redirige a la vista de detalle/lectura.
     * @param {number|string} id - Identificador del registro
     */
    const btnVerModalidadventa = (id) => {
        window.location = "modalidadventa-read-" + id;
    };

    /**
     * Redirige a la vista de edición.
     * @param {number|string} id - Identificador del registro
     */
    const btnActModalidadventa = (id) => {
        window.location = "modalidadventa-update-" + id;
    };

    /**
     * Carga los datos existentes de un registro para actualizar.
     * @async
     */
    const cargaUpdModalidadventa = async () => {
        const id = _val("#indice");
        if (!id) return;
        
        $("#loadingScreen").show();
        try {
            const respuesta = await ApiClient.get(`modalidadventa/${id}`);
            if (respuesta && respuesta.status === 200 && respuesta.detalle.length > 0) {
                const item = respuesta.detalle[0];
                _setVal("#nombre", item.nombre);
                _setVal("#codigo", item.codigo);
                _setVal("#estado", item.estado);
                _setVal("#modId", item.id);
            }
        } catch (error) {
            logger.error("Error:", error);
            alertaNotificacion({ title: "Error", text: "Fallo al cargar datos.", icon: "error" });
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Guarda la creación o actualización de un registro en la base de datos.
     * @async
     * @param {string} action - 'create' o 'update'
     */
    const grabarModalidadventa = async (action) => {
        const valNombre = validar_espacio(_val("#nombre"), "Nombre", "nombre");
        if (valNombre !== "") {
            alertaNotificacion({ title: "Atención", text: "El campo nombre es obligatorio", icon: "warning" });
            return;
        }

        const payload = {
            nombre: _val("#nombre"),
            codigo: _val("#codigo"),
            estado: _val("#estado"),
            id: _val("#modId")
        };

        const endpoint = action === 'update' ? 'modalidadventa/update' : 'modalidadventa';
        
        $("#loadingScreen").show();
        try {
            const respuesta = await ApiClient.post(endpoint, payload);
            if (respuesta && respuesta.status === 200) {
                alertaNotificacion({ title: "Éxito", text: "Guardado correctamente", icon: "success" });
                if (action === 'update') {
                    cargaUpdModalidadventa();
                } else {
                    window.location = "modalidadventa";
                }
            } else {
                alertaNotificacion({ title: "Error", text: respuesta.detalle || "Error al guardar", icon: "error" });
            }
        } catch (error) {
            logger.error("Error al guardar:", error);
            alertaNotificacion({ title: "Error", text: "Fallo en la comunicación con el servidor", icon: "error" });
        } finally {
            $("#loadingScreen").hide();
        }
    };

    /**
     * Aplica el borrado lógico a un registro seleccionado.
     * Confirma mediante alerta interactiva y luego solicita la eliminación a la API.
     * @async
     */
    const btnEliModalidadventa = async () => {
        const id = _val("#modId");
        if (!id) return;

        const result = await confirmarAccion("¿Deseas eliminar este registro?", "No podrás revertir esto");
        if (result.isConfirmed) {
            $("#loadingScreen").show();
            try {
                const respuesta = await ApiClient.delete(`modalidadventa/${id}`);
                if (respuesta && respuesta.status === 200) {
                    alertaNotificacion({ title: "Eliminado", text: "Registro eliminado", icon: "success" });
                    setTimeout(() => window.location = "modalidadventa", 1000);
                } else {
                    alertaNotificacion({ title: "Error", text: respuesta.detalle || "Error al eliminar", icon: "error" });
                }
            } catch (error) {
                logger.error("Error al eliminar:", error);
                alertaNotificacion({ title: "Error", text: "Fallo en la conexión", icon: "error" });
            } finally {
                $("#loadingScreen").hide();
            }
        }
    };

    // Retorna los métodos públicos del patrón Bridge
    return {
        cargaModalidadventa,
        filtrarPorEstado,
        btnNuevoModalidadventa,
        btnVerModalidadventa,
        btnActModalidadventa,
        cargaUpdModalidadventa,
        grabarModalidadventa,
        btnEliModalidadventa
    };
})();

// Inyección global de métodos para ser accesibles desde los eventos del DOM (onclick)
Object.keys(ModalidadVentaModulo).forEach(fn => window[fn] = ModalidadVentaModulo[fn]);
