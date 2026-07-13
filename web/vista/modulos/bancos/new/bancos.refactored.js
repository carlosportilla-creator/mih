/**
 * Módulo Bancos
 * Refactorización MIHSystem V2.5
 * @description Gestión de bancos (CRUD con DataTables y ApiClient moderno)
 */
const BancosModulo = (() => {
    'use strict';

    // ==========================================
    // 1. CONFIGURACIÓN Y ESTADO
    // ==========================================
    const state = {
        tabla: null,
        filtroActual: "1" // Default: Activos (1)
    };

    // ==========================================
    // 2. HELPERS DE INFRAESTRUCTURA
    // ==========================================
    const _el = (s) => document.querySelector(s);
    const _val = (s) => _el(s)?.value || "";
    const _setVal = (s, v) => { const el = _el(s); if(el) el.value = v; };
    const _html = (s, v) => { const el = _el(s); if(el) el.innerHTML = v; };

    // Defensivo contra la posible ausencia de truncarTexto global
    const truncText = (str, limit) => {
        if (typeof truncarTexto === 'function') {
            return truncarTexto(str, limit);
        }
        return str.length > limit ? str.substring(0, limit) + '...' : str;
    };

    const initDataTable = (selector) => {
        return $(selector).DataTable({
            responsive: true,
            language: {
                url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Spanish.json"
            },
            order: [[0, "desc"]]
        });
    };

    // ==========================================
    // 3. FUNCIONES CRUD Y CARGA ASÍNCRONA
    // ==========================================

    /**
     * Carga la tabla de bancos usando ApiClient.
     * @param {string} estadoFiltro Estado opcional a filtrar (1=Activo, 0=Inactivo, ""=Todos). Default: "1".
     */
    const cargaBancos = async (estadoFiltro = "1") => {
        state.filtroActual = estadoFiltro;

        // Inicializar DataTable si no existe
        if (state.tabla === null) {
            state.tabla = initDataTable("#tablaDetalle");
        }

        // Mostrar loading
        $("#loadingScreen").show();

        try {
            console.log("Cargando Bancos con filtro:", estadoFiltro);
            const url = estadoFiltro !== "" ? `bancos?estado=${estadoFiltro}` : 'bancos';
            const respuesta = await ApiClient.get(url);

            let data = respuesta;
            
            if (respuesta && respuesta.status) {
                if (respuesta.status != 200) {
                    state.tabla.clear().draw();
                    $("#loadingScreen").hide();
                    actualizarBotonesFiltro(estadoFiltro);
                    return;
                }
                data = respuesta.detalle;
            }

            if (!data || (Array.isArray(data) && data.length === 0) || data === "No hay ningún registrado") {
                state.tabla.clear().draw();
                $("#loadingScreen").hide();
                actualizarBotonesFiltro(estadoFiltro);
                return;
            }

            state.tabla.clear();

            for (let i = 0; i < data.length; i++) {
                let item = data[i];
                if (!item || !item.id) continue;

                // Determinar estado con badge
                let auxstatus = "";
                if (item.estado == "1") {
                    auxstatus = "<span class='badge bg-success'>Activo</span>";
                } else {
                    auxstatus = "<span class='badge bg-danger'>Inactivo</span>";
                }

                // Botones de acción (usando clases de estilo moderno)
                const btnVer = `<button class="btn btn-transparent-dark btn-icon btn-datatable ms-1" type="button" onclick="btnVerBancos(${item.id})"><i data-feather="eye"></i></button>`;
                const btnEditar = `<button class="btn btn-transparent-dark btn-icon btn-datatable ms-1" type="button" onclick="btnActBancos(${item.id})"><i data-feather="edit"></i></button>`;
                const btnEliminar = `<button class="btn btn-icon btn-datatable ms-1" type="button" onclick="btnEliBancos(${item.id})"><i data-feather="trash-2"></i></button>`;

                // Fecha
                let fechaDisplay = item.fechamodificacion || item.fecha || "";

                // Agregar fila
                state.tabla.row.add([
                    item.id,
                    truncText(item.nombre || "", 65),
                    auxstatus,
                    fechaDisplay,
                    btnVer + btnEditar + btnEliminar
                ]);
            }
            state.tabla.draw(false);

            // Reemplazar iconos con Feather
            if (window.feather) {
                feather.replace();
            }

        } catch (error) {
            console.error("Error al cargar bancos:", error);
            state.tabla.clear().draw();
        } finally {
            $("#loadingScreen").hide();
            actualizarBotonesFiltro(estadoFiltro);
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
                const id = (respuesta.detalle && respuesta.detalle[0]) ? respuesta.detalle[0].id : 0;
                window.location = "bancos-update-" + id;
            } else {
                console.error(respuesta);
                alert("Error al crear el registro: " + (respuesta?.detalle || "Desconocido"));
            }
        } catch (error) {
            console.error("Error al guardar nuevo banco:", error);
            alert("Error de red al conectar con la API.");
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
                console.error("Registro no encontrado.");
            }
        } catch (error) {
            console.error("Error al cargar detalle del banco:", error);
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
                if (typeof mnsActOk === 'function') {
                    mnsActOk("bancos", "Actualizado con éxito", "base");
                } else {
                    alert("Actualizado con éxito");
                    window.location = "bancos";
                }
            } else {
                alert("Error al actualizar: " + (respuesta?.detalle || "Desconocido"));
            }
        } catch (error) {
            console.error("Error al actualizar banco:", error);
            alert("Error de red al conectar con la API.");
        } finally {
            $("#loadingScreen").hide();
        }
    };
    
    const btnEliBancos = async (id) => {
        if (confirm("¿Está seguro de que desea eliminar este banco?")) {
            $("#loadingScreen").show();
            try {
                const respuesta = await ApiClient.delete(`bancos/${id}`);
                if (respuesta && (respuesta.status == 200 || respuesta.status === 200)) {
                    await cargaBancos(state.filtroActual);
                } else {
                    alert("Error al eliminar: " + (respuesta?.detalle || "Desconocido"));
                }
            } catch (error) {
                console.error("Error al eliminar banco:", error);
                alert("Error al conectar con la API.");
            } finally {
                $("#loadingScreen").hide();
            }
        }
    };

    // ==========================================
    // 4. INICIALIZACIÓN
    // ==========================================
    const init = () => {
        console.log("Módulo Bancos V2.5 (Refactorizado) inicializado.");
    };

    document.addEventListener("DOMContentLoaded", init);

    // ==========================================
    // 5. API PÚBLICA (BRIDGE)
    // ==========================================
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

// ==========================================
// BRIDGE GLOBAL
// ==========================================
Object.keys(BancosModulo).forEach(fn => {
    window[fn] = BancosModulo[fn];
});
