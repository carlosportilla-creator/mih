/**
 * Módulo Consignatarios
 * Refactorización MIHSystem V2
 * @description Gestión de consignatarios (CRUD) con arquitectura modular.
 * @author Arquitecto de Software
 */
const Consignatarios = (() => {
    'use strict';

    // ==========================================
    // 1. CONFIGURACIÓN Y ESTADO
    // ==========================================
    
    const CONFIG = {
        API_URL: "app/ajax/consignatarios.ajax.php",
        PAIS_URL: "app/ajax/paises.ajax.php"
    };

    const state = {
        tabla: null
    };

    // ==========================================
    // 2. HELPERS DE INFRAESTRUCTURA
    // ==========================================

    const _el = (s) => document.querySelector(s);
    const _val = (s) => _el(s)?.value || "";
    
    /** Adaptador AJAX Genérico */
    const _ajax = (accion, params = {}, url = CONFIG.API_URL) => {
        const matriz = [accion];
        Object.entries(params).forEach(([k, v]) => { matriz.push(k); matriz.push(v); });
        return callAjax(matriz, url);
    };

    /** Adaptador para Selects */
    const _ajaxSelect = (accion, params = {}, url) => {
        const matriz = [accion];
        Object.entries(params).forEach(([k, v]) => { matriz.push(k); matriz.push(v); });
        return callAjaxSelect(matriz, url);
    };

    // ==========================================
    // 3. LÓGICA DE NEGOCIO ESPECÍFICA
    // ==========================================
    
    // Las funciones de validación globales (validar_espacio, validar_select) se mantienen como llamadas externas
    // ya que son utilidades del sistema, no específicas de este módulo.

    // ==========================================
    // 4. FUNCIONES PRINCIPALES
    // ==========================================

    /**
     * Carga los consignatarios en la tabla principal
     */
    const cargaConsignatarios = () => {
        state.tabla = initDataTable("#tablaConsignatarios");

        const respuesta = _ajax("obtconsignatarios");

        // Validación de datos antes de iterar
        if (!respuesta) return;

        state.tabla.clear();

        const claves = Object.keys(respuesta);
        
        for (let i = 0; i < claves.length; i++) {
            const clave = claves[i];
            const item = respuesta[clave];
            
            let auxstatus = "";
            let detDepBorrar = "";
            let detDepLeer = "";
            let detDepActualizar = "";

            if (item.estado == "1") {
                auxstatus = "<span class='badge bg-success'>Activo</span>";
            }
            if (item.estado == "0") {
                auxstatus = "<span class='badge bg-danger'>Inactivo</span>";
            }

            const auxDspBorrar = "1";
            const auxDspActualizar = "1";
            const auxDspLeer = "1";

            if (auxDspBorrar == "1") {
                detDepBorrar =
                    ` <button class="btn btn-outline-secondary btn-xs" type="button" onclick="Consignatarios.btnEliConsignatarios(${item.id})"><i data-feather="trash-2"></i></button>`;
            }

            if (auxDspLeer == "1") {
                detDepLeer =
                    `<button class="btn btn-outline-secondary btn-xs" type="button" onclick="Consignatarios.verConsignatarios(${item.id})">VER</button>`;
            }

            if (auxDspActualizar == "1") {
                detDepActualizar =
                    `<button class="btn btn-outline-secondary btn-xs" type="button" onclick="Consignatarios.btnActConsignatarios(${item.id})"><i data-feather="edit"></i> </button>`;
            }

            state.tabla.row
                .add([
                    item.id,
                    truncarTexto(item.nombre, 55),
                    truncarTexto(item.direccion, 30),
                    truncarTexto(item.paisnombre, 20) || "NULL",
                    auxstatus,
                    item.fecha,
                    detDepLeer,
                ])
                .draw(false);
        }
        feather.replace();
    };

    /**
     * Carga datos iniciales para el formulario de creación
     */
    const cargaConsignatariosInicio = () => {
        $("#pais").empty();
        const respuesta = _ajaxSelect("obtpaisesselect", {}, CONFIG.PAIS_URL);
        $("#pais").append(respuesta);
    };

    /**
     * Carga datos para el formulario de actualización
     */
    const cargaConsignatariosUpd = () => {
        // Cargar países
        $("#pais").empty();
        const respuestaPaises = _ajaxSelect("obtpaisesselect", {}, CONFIG.PAIS_URL);
        $("#pais").append(respuestaPaises);

        const indice = _val("#indice");
        console.log("Cargando consignatario: " + indice);

        const respuesta = _ajax("obtconsignatario", { id: indice });

        if(respuesta && respuesta.detalle && respuesta.detalle[0]) {
            const data = respuesta.detalle[0];
            $("#nombre").val(data.nombre);
            $("#direccion").val(data.direccion);
            $("#pais").val(data.pais);
            $("#fec1").html("Created At: " + data.fecha);
            $("#fec2").html("Updated At: " + data.fechamodificacion);

            if (data.estado == "1") {
                $("#inlineRadio1").prop("checked", true);
            }
            if (data.estado == "0") {
                $("#inlineRadio2").prop("checked", true);
            }
        }
    };

    /**
     * Navega a la vista de creación
     */
    const btnNewConsignatarios = () => {
        window.location = "consignatarios-create";
    };

    /**
     * Graba un nuevo consignatario
     */
    const grabarNewConsignatarios = () => {
        const nombre = _val("#nombre").toUpperCase();
        const direccion = _val("#direccion").toUpperCase();
        const pais = _val("#pais");

        let auxValidacion = "";
        auxValidacion += validar_espacio(direccion, "direccion", "direccion");
        auxValidacion += validar_espacio(nombre, "nombre", "nombre");
        
        // validar_select espera el valor, id del elemento, y nombre para alerta
        auxValidacion += validar_select(pais, "pais", "pais");

        if (auxValidacion != "") {
            return;
        }

        const respuesta = _ajax("nuevoconsignatario", {
            nombre: nombre,
            direccion: direccion,
            pais: pais
        });

        console.log(respuesta);

        // Control de errores básicos en respuesta
        if (respuesta && respuesta.status == "200" && respuesta.detalle && respuesta.detalle[0]) {
            const id = respuesta.detalle[0].id;
            console.log("id => " + id);
            mnsNuevoRegistroURL(
                "Consignatario",
                "Consignatario " + nombre + " Id " + id + " Creado correctamente",
                "consignatarios-update-" + id
            );
        } else {
            console.log("Error al crear consignatario");
        }
    };

    /**
     * Navega a la vista de lectura
     */
    const verConsignatarios = (id) => {
        window.location = "consignatarios-read-" + id;
    };

    /**
     * Navega a la vista de actualización
     */
    const btnActConsignatarios = (id) => {
        window.location = "consignatarios-update-" + id;
    };

    /**
     * Actualiza un consignatario existente
     */
    const grabarActConsignatarios = () => {
        const nombre = _val("#nombre").toUpperCase();
        const direccion = _val("#direccion").toUpperCase();
        const pais = _val("#pais");
        const id = _val("#indice");
        
        let estado = "0";
        if ($("#inlineRadio1").prop("checked")) {
            estado = "1";
        }

        let auxValidacion = "";
        auxValidacion += validar_espacio(nombre, "nombre", "nombre");
        auxValidacion += validar_espacio(direccion, "direccion", "direccion");
        auxValidacion += validar_select(pais, "pais", "pais");

        if (auxValidacion != "") {
            return;
        }

        const respuesta = _ajax("actconsignatario", {
            nombre: nombre,
            direccion: direccion,
            pais: pais,
            estado: estado,
            id: id
        });

        const titulo = "Consignatarios";
        const mensaje = "Ha sido Actualizado Con Exito";
        const carga = "base"; // "base" indica recarga o acción por defecto en mnsActOk

        mnsActOk(titulo, mensaje, carga);
    };

    /**
     * Muestra modal de confirmación para eliminar
     */
    const btnEliConsignatarios = (id) => {
        const titulo = "Eliminar";
        const mensaje = "¿Eliminar Consignatario?";
        const carga = "eliminarconsignatarios"; 
        // Nota: 'eliminarconsignatarios' es el string que identifica la función a llamar tras confirmar
        // pero en el bridge la función JS se llama igual, así que modalEliminar podrá invocarla.
        modalEliminar(titulo, mensaje, carga, id);
    };

    /**
     * Elimina un consignatario (Acción real tras confirmación del modal)
     */
    const eliminarconsignatarios = (id) => {
        const respuesta = _ajax("eliminarconsignatario", { id: id });
        window.location = "consignatarios";
    };

    // ==========================================
    // 5. INICIALIZACIÓN
    // ==========================================
    
    const init = () => {
        console.log("Módulo Consignatarios V2.5 inicializado.");
        // Si estuviéramos en la vista principal donde existe la tabla, podríamos cargarla automáticamente
        // pero respetamos que los scripts PHP al final de la vista llamen a cargaConsignatarios() manualmente.
    };

    document.addEventListener("DOMContentLoaded", init);

    // ==========================================
    // 6. API PÚBLICA (BRIDGE)
    // ==========================================

    return {
        cargaConsignatarios,
        cargaConsignatariosInicio,
        cargaConsignatariosUpd,
        grabarNewConsignatarios,
        grabarActConsignatarios,
        btnNewConsignatarios,
        verConsignatarios,
        btnActConsignatarios,
        btnEliConsignatarios,
        eliminarconsignatarios
    };
})();

// Bridge para compatibilidad con HTML Legacy
Object.keys(Consignatarios).forEach(fn => {
    window[fn] = Consignatarios[fn];
});
