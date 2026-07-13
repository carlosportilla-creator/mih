/**
 * Módulo Compañía Transportadora
 * Refactorización MIHSystem V2
 * @description Gestión de compañías transportadoras (CRUD con DataTables)
 * @author Arquitecto de Software
 */
const CompaniatransportadoraModulo = (() => {
    'use strict';

    // ==========================================
    // 1. CONFIGURACIÓN Y ESTADO
    // ==========================================
    
    const CONFIG = {
        API_URL: "app/ajax/companiatransportadora.ajax.php",
        API_PAISES_URL: "app/ajax/paises.ajax.php"
    };

    const state = {
        tabla: null,
    };

    // ==========================================
    // 2. HELPERS DE INFRAESTRUCTURA (NO TOCAR)
    // ==========================================

    const _el = (s) => document.querySelector(s);
    const _val = (s) => _el(s)?.value || "";
    const _setVal = (s, v) => { const el = _el(s); if(el) el.value = v; };
    const _html = (s, v) => { const el = _el(s); if(el) el.innerHTML = v; };

    /** Adaptador AJAX Genérico */
    const _ajax = (accion, params = {}, url = CONFIG.API_URL) => {
        const matriz = [accion];
        Object.entries(params).forEach(([k, v]) => { matriz.push(k); matriz.push(v); });
        return callAjax(matriz, url);
    };

    /** Adaptador para Selects */
    const _ajaxSelect = (accion, params = {}, url = CONFIG.API_URL) => {
        const matriz = [accion];
        Object.entries(params).forEach(([k, v]) => { matriz.push(k); matriz.push(v); });
        return callAjaxSelect(matriz, url);
    };

    // ==========================================
    // 3. LÓGICA DE NEGOCIO ESPECÍFICA (MIGRAR TODO AQUÍ)
    // ==========================================

    // ==========================================
    // 4. FUNCIONES PRINCIPALES
    // ==========================================

    const cargaReadCompaniatransportadora = () => {
        const indice = _val("#modId");

        // Cargar Select Paises
        const respPaises = _ajaxSelect("obtpaisesselect", {}, CONFIG.API_PAISES_URL);
        _html("#pais", respPaises);

        // Cargar Select Tipos
        const respTipos = _ajaxSelect("obtcompaniatransportadoraselecttipo");
        _html("#tipo", respTipos);

        // Cargar Detalle
        const respuesta = _ajax("obtcompaniatransportadoradet", { id: indice });

        if(respuesta && respuesta.detalle && respuesta.detalle[0]) {
            _setVal("#tipo", respuesta.detalle[0].tipo);
            _setVal("#pais", respuesta.detalle[0].pais);
        }
    };

    const cargaUpdCompaniatransportadora = () => {
        const indice = _val("#indice");

        // Cargar Select Paises
        const respPaises = _ajaxSelect("obtpaisesselect", {}, CONFIG.API_PAISES_URL);
        _html("#pais", respPaises);

        // Cargar Select Tipos
        const respTipos = _ajaxSelect("obtcompaniatransportadoraselecttipo");
        _html("#tipo", respTipos);

        // Cargar Detalle
        const respuesta = _ajax("obtcompaniatransportadoradet", { id: indice });

        if (respuesta && respuesta.detalle && respuesta.detalle[0]) {
            const item = respuesta.detalle[0];
            _setVal("#nombre", item.nombre);
            _setVal("#abreviatura", item.abreviatura);
            _setVal("#rut", item.rut);
            _setVal("#tipo", item.tipo);
            _setVal("#pais", item.pais);
            
            if (item.estado == "1") {
                $("#inlineRadio1").prop("checked", true);
            }
            if (item.estado == "0" || item.estado == "2") {
                $("#inlineRadio2").prop("checked", true);
            }
        }
    };

    /**
     * Carga la tabla de compañías.
     * @param {string} estadoFiltro Estado opcional a filtrar (1=Activo, 0=Inactivo, ""=Todos). Default: "1" para optimizar.
     */
    const cargaCompaniatransportadora = (estadoFiltro = "1") => {
        // Inicializar DataTable
        if (state.tabla === null) {
            state.tabla = initDataTable("#tablaDetalle");
        }

        // Mostrar loading
        $("#loadingScreen").show();

        // Usar setTimeout para permitir que el navegador renderice el spinner antes de congelar con AJAX síncrono
        setTimeout(() => {
            // Realizar llamada AJAX condicional
            // Si estadoFiltro es "", no enviamos param para que backend decida (o enviamos vacío)
            const respuesta = _ajax("obtcompaniatransportadora", { estado: estadoFiltro });
            console.log(respuesta);

            // Verificar si hay registros
            let data = respuesta;
            if (respuesta && respuesta.status && respuesta.detalle) {
                if (respuesta.status != 200) {
                     // Si status no es 200, limpiamos tabla
                    state.tabla.clear().draw();
                    $("#loadingScreen").hide();
                    return;
                }
                data = respuesta.detalle;
            } else if (respuesta && respuesta.total_registros == "0") {
                 state.tabla.clear().draw();
                 $("#loadingScreen").hide();
                return;
            }

            if(!data) {
                 state.tabla.clear().draw();
                 $("#loadingScreen").hide();
                 return;
            }

            // Si data es un string de error o similar, limpiar
            if (typeof data === 'string') {
                 state.tabla.clear().draw();
                 $("#loadingScreen").hide();
                 return;
            }

            const claves = Object.keys(data);
            state.tabla.clear().draw();

            for (let i = 0; i < claves.length; i++) {
                let clave = claves[i];
                let item = data[clave];

                // Determinar estado con badge
                let auxstatus = "";
                if (item.estado == "1") {
                    auxstatus = "<span class='badge bg-success'>Activo</span>";
                } else {
                    auxstatus = "<span class='badge bg-danger'>Inactivo</span>";
                }

                // Configurar permisos (siguiendo patrón de cargaInstructivos)
                const auxDspBorrar = "1";
                const auxDspActualizar = "1";
                const auxDspLeer = "1";

                // Generar botones de acción
                let detDepBorrar = "";
                let detDepLeer = "";
                let detDepActualizar = "";

                if (auxDspBorrar == "1") {
                     detDepBorrar =
                        '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliCompaniatransportadora(' +
                        item.id +
                        ')">BORRAR</button>';
                }

                if (auxDspLeer == "1") {
                    detDepLeer =
                        '<button class="btn btn-outline-secondary btn-xs" type="button" onclick="btnVerCompaniatransportadora(' +
                        item.id +
                        ')">VER</button>';
                }

                if (auxDspActualizar == "1") {
                    detDepActualizar =
                        '<button class="btn btn-outline-secondary btn-xs" type="button" onclick="btnActCompaniatransportadora(' +
                        item.id +
                        ')">ACTUALIZAR</button>';
                }

                // Agregar fila a la tabla
                state.tabla.row
                    .add([
                        item.id,
                        item.nombre,
                        item.rut,
                        truncarTexto(item.nombretipo, 30),
                        auxstatus,
                        item.fecha || "", 
                        detDepLeer,
                    ])
                    .draw(false);
            }

            // Reemplazar iconos feather
            feather.replace();

            // Ocultar loading al final
            $("#loadingScreen").hide();

             // Actualizar UI de botones de filtro
            actualizarBotonesFiltro(estadoFiltro);

        }, 50); // Delay de 50ms para permitir renderizado UI
    };

    /**
     * Helper para actualizar estado visual de botones de filtro.
     */
    const actualizarBotonesFiltro = (estado) => {
        $(".btn-group button").removeClass("active");
        // Lógica simple: buscar el botón que tenga el onclick exacto o data attribute
        // Aqui asumimos que los botones tienen onclick="filtrarPorEstado('X')"
        // Una manera robusta es usar selectores atributo
        $(`button[onclick="filtrarPorEstado('${estado}')"]`).addClass("active");
    };

    /**
     * Función pública para filtrar desde la UI.
     */
    const filtrarPorEstado = (estado) => {
        cargaCompaniatransportadora(estado);
    };

    const btnActCompaniatransportadora = (id) => {
        window.location = "companiatransportadora-update-" + id;
    };

    const btnVerCompaniatransportadora = (id) => {
        window.location = "companiatransportadora-read-" + id;
    };

    const btnNuevoCompaniatransportadora = () => {
        window.location = "companiatransportadora-create";
    };

    const cargaCreateCompaniatransportadora = () => {
        const respuesta = _ajaxSelect("obtcompaniatransportadoraselecttipo");
        _html("#tipo", respuesta);
    };

    const grabarNewCompaniatransportadora = () => {
        const nombre = _val("#nombre");
        const abreviatura = _val("#abreviatura");
        const rut = _val("#rut");
        const tipo = _val("#tipo");
        const pais = _val("#pais");

        let auxValidacion = "";
        auxValidacion += validar_espacio(nombre, "nombre", "nombre");
        auxValidacion += validar_espacio(rut, "rut", "rut");
        auxValidacion += validar_select(tipo, "tipo", "tipo");
        auxValidacion += validar_select(pais, "pais", "pais");

        if (nombre.length > 50) {
            auxValidacion += "El nombre no puede exceder los 50 caracteres. ";
        }

        if (abreviatura.length > 35) {
            auxValidacion += "El nombre fantasía no puede exceder los 35 caracteres. ";
        }

        if (auxValidacion !== "") {
            alert(auxValidacion);
            return;
        }

        const respuesta = _ajax("nuevocompaniatransportadora", {
            nombre: nombre,
            abreviatura: abreviatura,
            rut: rut.replace(/\./g, ''),
            tipo: tipo,
            pais: pais
        });

        console.log(respuesta);

        // Standardized response handling: API returns {status: 200, detalle: [...]}
        if (respuesta && (respuesta.status == "200" || respuesta.status === 200)) {
            // El API retorna "detalle" que es un array de objetos, tomamos el ID del primero
            const id = (respuesta.detalle && respuesta.detalle[0]) ? respuesta.detalle[0].id : null;
            if(id) {
                console.log("id => " + id);
                window.location = "companiatransportadora-update-" + id;
            } else {
                 // Fallback si no viene el ID como esperamos
                 console.log("ID no encontrado en respuesta", respuesta);
                 window.location = "companiatransportadora";
            }
        } else {
            console.log("llegando desde crear, error");
            alert("Error al crear la compañía transportadora");
        }
    };

    // Alias para compatibilidad con llamadas legacy si existen
    const grabarNuevoCompaniatransportadora = grabarNewCompaniatransportadora;

    const grabarActCompaniatransportadora = () => {
        const nombre = _val("#nombre");
        const abreviatura = _val("#abreviatura");
        const rut = _val("#rut");
        const tipo = _val("#tipo");
        const pais = _val("#pais");
        const id = _val("#indice");

        // Determinar estado
        const estado = $("#inlineRadio1").prop("checked") ? "1" : "0";

        // Validaciones
        let auxValidacion = "";
        auxValidacion += validar_espacio(nombre, "nombre", "nombre");
        auxValidacion += validar_espacio(rut, "rut", "rut");
        auxValidacion += validar_select(tipo, "tipo", "tipo");
        auxValidacion += validar_select(pais, "pais", "pais");

        if (nombre.length > 50) {
            auxValidacion += "El nombre no puede exceder los 50 caracteres. ";
        }

        if (abreviatura.length > 35) {
            auxValidacion += "El nombre fantasía no puede exceder los 35 caracteres. ";
        }

        if (auxValidacion !== "") {
            alert(auxValidacion);
            return;
        }

        const respuesta = _ajax("actcompaniatransportadora", {
            nombre: nombre,
            abreviatura: abreviatura,
            rut: rut.replace(/\./g, ''),
            tipo: tipo,
            pais: pais,
            estado: estado,
            id: id
        });

        // Verificar respuesta
        if (respuesta && (respuesta.status == "200" || respuesta.status === 200)) {
            const titulo = "Compañía Transportadora";
            const mensaje = "Ha sido actualizada con éxito";
            const carga = "base";
            mnsActOk(titulo, mensaje, carga);
        } else {
            logger.error("Error al actualizar:", respuesta);
            alert("Error al actualizar la compañía transportadora");
        }
    };

    const btnEliCompaniatransportadora = (id) => {
        const titulo = "Eliminar";
        const mensaje = "¿Eliminar ?";
        const carga = "eliminarcompaniatransportadora";
        modalEliminar(titulo, mensaje, carga, id);
    };

    const eliminarcompaniatransportadora = (id) => {
        const respuesta = _ajax("eliminarcompaniatransportadora", { id: id });
        window.location = "companiatransportadora";
    };

    // ==========================================
    // 5. INICIALIZACIÓN
    // ==========================================
    
    const init = () => {
        console.log("Módulo Compañía Transportadora inicializado.");
        // Carga inicial optimizada (solo activos por defecto con V5)
        // PERO! como el HTML llama a cargaCompaniatransportadora() en window.onload,
        // debemos asegurarnos que esa llamada use el default "1" definido en la función.
    };

    document.addEventListener("DOMContentLoaded", init);

    // ==========================================
    // 6. API PÚBLICA (BRIDGE)
    // ==========================================

    return {
        cargaReadCompaniatransportadora,
        cargaUpdCompaniatransportadora,
        cargaCompaniatransportadora,
        filtrarPorEstado, // Nueva funcion expuesta
        btnActCompaniatransportadora,
        btnVerCompaniatransportadora,
        btnNuevoCompaniatransportadora,
        cargaCreateCompaniatransportadora,
        grabarNewCompaniatransportadora,
        grabarNuevoCompaniatransportadora,
        grabarActCompaniatransportadora,
        btnEliCompaniatransportadora,
        eliminarcompaniatransportadora
    };
})();

// Bridge para compatibilidad con HTML Legacy
Object.keys(CompaniatransportadoraModulo).forEach(fn => {
    window[fn] = CompaniatransportadoraModulo[fn];
});
