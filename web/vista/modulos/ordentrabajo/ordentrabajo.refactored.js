/**
 * OrdenTrabajoModule
 * Refactorización MIHSystem V2 - Prompt V5
 * @description Módulo para gestión de Órdenes de Trabajo (FASE 1: Core Crítico)
 * @author Arquitecto de Software
 */
const OrdenTrabajoModule = (() => {
    'use strict';

    // ==========================================
    // 1. CONFIGURACIÓN Y ESTADO
    // ==========================================

    const CONFIG = {
        API_URL: "app/ajax/ordentrabajo.ajax.php",
        API_NAVES: "app/ajax/naves.ajax.php",
        API_CLIENTES: "app/ajax/clientes.ajax.php",
        API_EMBARQUE: "app/ajax/controlembarque.ajax.php"
    };

    const state = {
        tabla: null,
        declaraciones: [], // Declaraciones de carga actuales para la OT/Manifiesto
        temporales: {
            embarque: [],  // Array de objetos: {codigo, nombre, manifiesto, fechaetd, horaetd}
            destino: [],   // Array de objetos: {codigo, nombre, fechaeta, horaeta}
            compania: []   // Array de objetos: {codigo, nombre}
        }
    };


    // ==========================================
    // 2. HELPERS DE INFRAESTRUCTURA (NO TOCAR)
    // ==========================================

    const _el = (s) => document.querySelector(s);
    const _val = (s) => _el(s)?.value || "";
    const _setVal = (s, v) => { const el = _el(s); if (el) el.value = v; };
    const _html = (s, h) => { const el = _el(s); if (el) el.innerHTML = h; };

    /**
     * Confirmación con SweetAlert antes de eliminar puerto
     */
    window.confirmarEliminacionPuerto = (btnElement) => {
        confirmarAccion({
            title: '¿Está seguro?',
            text: 'Si existen instructivos (DUS) asociados a este puerto, debe pasarlos a un nuevo puerto antes de eliminarlo.',
            confirmButtonText: 'Sí, eliminar fila'
        }, async () => {
            $(btnElement).closest('tr').remove();
        });
    };

    /** Adaptador Asíncrono para Reemplazar callAjax síncrono */
    const callAjaxAsync = async (parametros, archivo) => {
        const datos = new FormData();
        if (parametros.length > 0) {
            datos.append(parametros[0], "ok");
        }
        for (let i = 1; i < parametros.length; i += 2) {
            datos.append(parametros[i], parametros[i + 1]);
        }

        try {
            const respuesta = await fetch(archivo, {
                method: "POST",
                body: datos
            });
            if (!respuesta.ok) return "SN";
            const json = await respuesta.json();
            return json;
        } catch (error) {
            console.error("AJAX Async Error:", error);
            return "SN";
        }
    };

    /** Adaptador AJAX Genérico Asíncrono */
    const _ajaxAsync = async (accion, params = {}, url = CONFIG.API_URL) => {
        const matriz = [accion];
        Object.entries(params).forEach(([k, v]) => { matriz.push(k); matriz.push(v); });
        return await callAjaxAsync(matriz, url);
    };

    /** Adaptador para Selects */
    const _ajaxSelect = async (accion, params = {}, url) => {
        const matriz = [accion];
        Object.entries(params).forEach(([k, v]) => { matriz.push(k); matriz.push(v); });
        return await callAjaxSelectIDAsync(matriz, url);
    };

    /** Adaptador Asíncrono para SelectID */
    const callAjaxSelectIDAsync = async (parametros, archivo) => {
        const datos = new FormData();
        if (parametros.length > 0) {
            datos.append(parametros[0], "ok");
        }
        for (let i = 1; i < parametros.length; i += 2) {
            datos.append(parametros[i], parametros[i + 1]);
        }
        try {
            const respuesta = await fetch(archivo, { method: "POST", body: datos });
            if (!respuesta.ok) return "SN";
            const text = await respuesta.text();
            return text;
        } catch (error) {
            console.error("AJAX Async Error:", error);
            return "SN";
        }
    };

    const _ajaxSelectAsync = async (accion, params = {}, url) => {
        const matriz = [accion];
        Object.entries(params).forEach(([k, v]) => { matriz.push(k); matriz.push(v); });
        return await callAjaxSelectIDAsync(matriz, url);
    };

    // ==========================================
    // 3. HELPERS DE NEGOCIO (V5 Principio 2)
    // ==========================================

    /**
     * Formatea una fecha dada en el formato "YYYY-MM-DD HH:MM:SS"
     * @param {Date} fecha Fecha a formatear
     * @returns {string} Fecha formateada
     */
    const formatearFecha = (fecha = new Date()) => {
        const año = fecha.getFullYear();
        const mes = String(fecha.getMonth() + 1).padStart(2, "0");
        const dia = String(fecha.getDate()).padStart(2, "0");
        const horas = String(fecha.getHours()).padStart(2, "0");
        const minutos = String(fecha.getMinutes()).padStart(2, "0");
        const segundos = String(fecha.getSeconds()).padStart(2, "0");
        return `${año}-${mes}-${dia} ${horas}:${minutos}:${segundos}`;
    };

    /**
     * Compara dos fechas dadas
     * @param {string} fecha1 Fecha 1 a comparar
     * @param {string} fecha2 Fecha 2 a comparar
     * @returns {boolean} True si fecha1 es menor que fecha2, false en caso contrario
     */
    const compararfechas = (fecha1, fecha2) => {
        if (!fecha1 || !fecha2) {
            logger.error("Ambas fechas son requeridas");
            return null;
        }

        try {
            const date1 = fecha1 instanceof Date ? fecha1 : new Date(fecha1);
            const date2 = fecha2 instanceof Date ? fecha2 : new Date(fecha2);

            if (isNaN(date1.getTime()) || isNaN(date2.getTime())) {
                // Fechas como "0000-00-00" o vacías son esperadas y no deben arrojar error en consola
                return null;
            }

            return date1.getTime() < date2.getTime();
        } catch (error) {
            logger.error("Error al procesar fechas:", error.message);
            return null;
        }
    };

    /**
     * Compara una fecha con la fecha actual (solo día)
     * @param {string} fechaString Fecha a comparar
     * @returns {string} "0" si fecha > hoy, "1" si fecha <= hoy
     */
    const compararFecha = (fechaString) => {
        if (!fechaString || fechaString === "0000-00-00") return "0";
        const fechaDada = new Date(fechaString + "T00:00:00");
        if (isNaN(fechaDada.getTime())) return "0";

        const fechaHoy = new Date();
        fechaHoy.setHours(0, 0, 0, 0);
        fechaDada.setHours(0, 0, 0, 0);

        if (fechaDada <= fechaHoy) {
            return "1"; // Expirada (pasado o hoy)
        } else {
            return "0"; // Futuro (no expirada)
        }
    };

    /**
     * Genera un número de manifiesto aleatorio de 8 dígitos y verifica su unicidad en la BD
     */
    const generarManifiestoUnico = async () => {
        let unico = false;
        let numAleatorio = "";
        let intentos = 0;
        while (!unico && intentos < 10) {
            intentos++;
            // Generar número de 8 dígitos (entre 10000000 y 99999999)
            numAleatorio = Math.floor(10000000 + Math.random() * 90000000);

            let matrizBusqueda = ["consultamanifiesto", "manifiesto", numAleatorio];
            let resp = await callAjaxAsync(matrizBusqueda, CONFIG.API_URL);

            if (resp && resp.detalle && resp.detalle[0] && resp.detalle[0].cantidad == "0") {
                unico = true;
            }
        }
        return numAleatorio;
    };

    /**
     * Gestiona el estado de los campos de manifiesto de forma reactiva
     */
    const refrescarEstadoManifiesto = () => {
        const val = $("#tipoviaje").val();
        const esTerrestre = (val == "07" || val == "7");
        if (esTerrestre) {
            $("#manifiesto").prop("disabled", true);
            $("#manifiestomod").prop("disabled", true);
        } else {
            $("#manifiesto").prop("disabled", false);
            $("#manifiestomod").prop("disabled", false);
        }
    };

    // ==========================================
    // 4. FUNCIONES PRINCIPALES
    // ==========================================

    /**
     * Carga naves según tipo de viaje seleccionado
     * V5 Principio 3: Variables declaradas explícitamente para strict mode
     */
    const actNave = async () => {
        var tipoviaje = $("#tipoviaje").val();
        $("#nave").empty();

        // Si es Aéreo (04), se asigna automáticamente Nave ID 2
        if (tipoviaje == "04") {
            $("#nave").append('<option value="2" selected>AEREO</option>');
            return;
        }
        // Si es Transporte Terrestre (07), se asigna automáticamente Nave ID 1
        if (tipoviaje == "07") {
            $("#nave").append('<option value="1" selected>TERRESTRE</option>');
            return;
        }

        var matriz = new Array(1);
        matriz[0] = "obtNavesVia";
        matriz[1] = "id";
        matriz[2] = tipoviaje;

        var respuesta = await callAjaxSelectIDAsync(matriz, "app/ajax/naves.ajax.php");
        console.log(respuesta);
        $("#nave").append(respuesta);
    };

    /**
     * Carga tabla principal de Órdenes de Trabajo
     * V5 Principio 1: Mantiene lógica completa de estado ZARPADO/NO ZARPADO
     * V5 Principio 5: Usa tabla.clear() para evitar duplicados
     */
    const cargaOTs = async () => {
        // 1. Obtener fechas de los inputs
        let fechaInicio = $("#fechaInicioOT").val();
        let fechaFin = $("#fechaFinOT").val();

        // 2. Si están vacías, establecer último mes por defecto
        if (!fechaInicio || !fechaFin) {
            const hoy = new Date();
            const haceUnMes = new Date(hoy);
            haceUnMes.setMonth(hoy.getMonth() - 1);

            const formatear = (d) => {
                const año = d.getFullYear();
                const mes = String(d.getMonth() + 1).padStart(2, "0");
                const dia = String(d.getDate()).padStart(2, "0");
                return `${año}-${mes}-${dia}`;
            };

            fechaInicio = formatear(haceUnMes);
            fechaFin = formatear(hoy);

            $("#fechaInicioOT").val(fechaInicio);
            $("#fechaFinOT").val(fechaFin);
        }

        state.tabla = initDataTable("#tablaDetalle");

        var matriz = new Array(1);
        matriz[0] = "obtordentrabajo";
        matriz[1] = "fechaInicio";
        matriz[2] = fechaInicio;
        matriz[3] = "fechaFin";
        matriz[4] = fechaFin;

        var respuesta = await callAjaxAsync(matriz, CONFIG.API_URL);

        if (!respuesta) return;

        // V5 Principio 5: CRÍTICO - Limpiar tabla antes de llenar
        state.tabla.clear();

        let claves = Object.keys(respuesta);

        for (let i = 0; i < claves.length; i++) {
            let clave = claves[i];
            let item = respuesta[clave];

            // Tipo de operación
            let dspTipo = "";
            if (item.tipo == "1") dspTipo = "IMPO";
            if (item.tipo == "2") dspTipo = "EXPO";

            // V5 Principio 1: Lógica completa de botón CARGA (NO hardcoded)
            let tieneDespacho = item.tiene_despacho == "1" || item.tiene_despacho == 1;
            let auxdeclaracion = "";
            let safeManifiesto = item.manifiesto ? `'${item.manifiesto}'` : `'0'`;
            
            if (!tieneDespacho) {
                auxdeclaracion = '<button class="btn btn-xs btn-secondary ms-2" type="button" disabled>SIN DUS</button>';
            } else {
                auxdeclaracion = `<button class="btn btn-xs btn-indigo ms-2" type="button" onclick="btnIrDeclarar(${item.id}, ${safeManifiesto})">CARGA</button>`;
            }

            // Botón de instructivos (siempre visible)
            let auxmanifiesto = `<button class="btn btn-xs btn-orange" type="button" onclick="btnIrInstructivo(${item.id}, ${safeManifiesto})">INSTRUCTIVOS</button>`;

            let acciones = construirAcciones(item.id, "btnVerOrdenTrabajo", "btnActOrdenTrabajo", null);

            // V5 Principio 1: Estado ZARPADO/NO ZARPADO con lógica completa (NO hardcoded)
            const fecha1 = `${item.fechaedt} ${item.horaedt}`;
            const fechaActual = formatearFecha();
            const auxrespuestafecha = compararfechas(fecha1, fechaActual);

            let auxest = "";
            if (auxrespuestafecha) {
                auxest = "<span class='text-xs text-red'>ZARPADO</span>";
            } else {
                auxest = "<span class='text-xs text-green'>NO ZARPADO</span>";
            }

            state.tabla.row.add([
                item.id,
                dspTipo,
                item.manifiesto,
                item.nombrepuerto,
                item.nave,
                auxest,
                auxmanifiesto,
                auxdeclaracion,
                fecha1,
                acciones
            ]).draw(false);
        }

        feather.replace();
    };

    /**
     * Abre modal de declaración de carga
     * @param {number} id ID de la orden de trabajo
     * @param {string} manifiesto Manifiesto de la orden de trabajo
     */
    const btnIrDeclarar = async (id, manifiesto) => {
        _setVal("#idDeclarar", id);
        _setVal("#manifiestoDeclarar", manifiesto);

        $("#clienteot, #camaracontendorot, #unidadesot").removeClass("is-valid is-invalid");
        $("#clienteot").empty();
        _setVal("#camaracontendorot", "0");
        _setVal("#unidadesot", "");

        $("#modiniciodiv").show();
        $("#modalDeclaracionCarga").modal("show");

        var matriz = new Array(1);
        matriz[0] = "obtclientesotselect";
        matriz[1] = "id";
        matriz[2] = manifiesto;
        var respuesta = await callAjaxSelectIDAsync(matriz, CONFIG.API_CLIENTES);

        matriz = new Array(1);
        matriz[0] = "obtdeclarados";
        matriz[1] = "ot";
        matriz[2] = id;
        matriz[3] = "manifiesto";
        matriz[4] = manifiesto;
        var data = await callAjaxAsync(matriz, CONFIG.API_URL);

        // Guardar declaraciones en el estado para validación/actualización inteligente
        state.declaraciones = data || {};

        _setVal("#auxot", id);
        _setVal("#auxmanifiesto", manifiesto);
        $("#clienteot").empty();
        $("#clienteot").prepend(respuesta);

        // Mostrar el número de OT en el título del modal
        $("#dspOtNumero").text(id);


        let tbody = document.querySelector("#tablaDetalleDeclaracion2 tbody");
        if (tbody) {
            tbody.innerHTML = "";
            let claves = Object.keys(state.declaraciones);

            for (let i = 0; i < claves.length; i++) {
                let clave = claves[i];
                let item = state.declaraciones[clave];
                let botones = "";

                if (item.estado == "1") {
                    botones = `<button class="btn btn-green btn-sm" type="button" onclick="actUnidadesLiquidar(${item.id}, ${item.unidades})">ACTUALIZAR</button>`;
                    botones += `<button class="btn btn-outline-danger btn-sm ms-2" type="button" disabled>POR CUADRAR</button>`;
                }

                if (item.estado == "2") {
                    botones = `<button class="btn btn-green btn-sm" type="button" onclick="actUnidadesLiquidar(${item.id}, ${item.unidades})">ACTUALIZAR</button>`;
                    botones += `<button class="btn btn-danger btn-sm ms-2" type="button" onclick="actliquidar(${item.id})">LIQUIDAR</button>`;
                }

                if (item.estado == "3") {
                    botones = `<button class="btn btn-outline-success btn-sm" type="button" disabled>ACTUALIZADO</button>`;
                    botones += `<button class="btn btn-outline-danger btn-sm ms-2" type="button" disabled>LIQUIDADO</button>`;
                    if (window.USER_ROLE === "1" || window.USER_ROLE === "2") {
                        botones += `<button class="btn btn-warning btn-sm ms-2" type="button" onclick="actdesliquidar(${item.id})">DESLIQUIDAR</button>`;
                    }
                }

                let auxtipo = item.tipocarga == "1" ? "Camara" : "Contenedor";

                let row = document.createElement("tr");
                row.innerHTML = `
                    <td scope="row">${item.clientenombre}</td>
                    <td>${auxtipo}</td>
                    <td>${item.unidades}</td>
                    <td>${botones}</td>
                `;
                tbody.appendChild(row);
            }
        }
    };


    /**
     * Abre modal de actualización de unidades
     */
    const actUnidadesLiquidar = (id, unidades) => {
        $("#modunidadesdiv").show();
        $("#dspunidadesdiv").hide();
        _setVal("#unidadesotMod", unidades);
        _setVal("#idMod", id);
    };

    /**
     * Actualiza las unidades de la orden de trabajo
     */
    const btnActUnidades = async () => {
        var unidades = _val("#unidadesotMod");
        var id = _val("#idMod");

        var matriz = new Array(1);
        matriz[0] = "actdeclarados";
        matriz[1] = "id";
        matriz[2] = id;
        matriz[3] = "unidades";
        matriz[4] = unidades;

        var data = await callAjaxAsync(matriz, CONFIG.API_URL);

        $("#modunidadesdiv").hide();
        $("#dspunidadesdiv").show();

        var auxid = _val("#idDeclarar");
        var auxmanifiesto = _val("#manifiestoDeclarar");
        btnIrDeclarar(auxid, auxmanifiesto);
    };

    /**
     * Cierra modal de actualización de unidades
     */
    const btnSalirAct = () => {
        $("#modunidadesdiv").hide();
        $("#dspunidadesdiv").show();
    };

    /**
     * Liquidar la orden de trabajo
     */
    const actliquidar = async (id) => {
        confirmarAccion({
            title: '¿Está seguro?',
            text: "Va a liquidar esta Declaración de Carga. Una vez liquidada, la operación de Control de Embarque se bloqueará.",
            confirmButtonText: 'Sí, Liquidar'
        }, async () => {
            var matriz = new Array(1);
            matriz[0] = "actCuadrar";
            matriz[1] = "id";
            matriz[2] = id;
            matriz[3] = "estado";
            matriz[4] = "3";

            var respuesta = await callAjaxAsync(matriz, CONFIG.API_EMBARQUE);

            alertaNotificacion({
                title: '¡Liquidado!',
                text: 'La carga ha sido liquidada exitosamente.'
            }, async () => {
                window.location = "ordentrabajo";
            });
        });
    };

    /**
     * Desliquidar la orden de trabajo (solo para Roles 1 y 2)
     */
    const actdesliquidar = async (id) => {
        confirmarAccion({
            title: '¿Está seguro?',
            text: "Va a desliquidar esta Declaración de Carga, devolviéndola al estado Cuadrado. Esto permitirá a Operaciones descuadrarla nuevamente si es necesario.",
            confirmButtonText: 'Sí, Desliquidar'
        }, async () => {
            var matriz = new Array(1);
            matriz[0] = "actCuadrar";
            matriz[1] = "id";
            matriz[2] = id;
            matriz[3] = "estado";
            matriz[4] = "2";
            matriz[5] = "origen";
            matriz[6] = "ordentrabajo";

            var respuesta = await callAjaxAsync(matriz, CONFIG.API_EMBARQUE);

            alertaNotificacion({
                title: '¡Desliquidado!',
                text: 'La carga ha vuelto a estado Cuadrado.'
            }, () => {
                window.location = "ordentrabajo";
            });
        });
    };

    /**
     * Muestra modal de completar carga
     */
    const dspCompletarCarga = () => { };

    /**
     * Activa la declaración de la carga
     * Modificado para detectar si ya existe una declaración y actualizarla en lugar de duplicarla/sumarla
     */
    const actDeclaracionCarga = async () => {
        var clienteot = _val("#clienteot");
        var camaracontendorot = _val("#camaracontendorot");
        var unidadesot = _val("#unidadesot");
        var auxot = _val("#auxot");
        var auxmanifiesto = _val("#auxmanifiesto");

        var auxValidacion = "";
        auxValidacion += validar_select(clienteot, "clienteot", "clienteot");
        auxValidacion += validar_select(camaracontendorot, "camaracontendorot", "camaracontendorot");
        auxValidacion += validar_numero(unidadesot, "unidadesot", "unidadesot");

        if (auxValidacion != "") return;

        // Buscar si ya existe una declaración para este cliente y tipo para evitar duplicados/sumas no deseadas
        let idExistente = null;
        Object.values(state.declaraciones).forEach(item => {
            // Comparación robusta (ID de cliente y tipo de carga como strings)
            let clienteId = item.cliente || item.idcliente;
            if (String(clienteId) === String(clienteot) && String(item.tipocarga) === String(camaracontendorot)) {
                idExistente = item.id;
            }
        });

        var matriz = new Array(1);
        if (idExistente) {

            // Si ya existe, usamos la acción de actualización directa (SET)
            matriz[0] = "actdeclarados";
            matriz[1] = "id";
            matriz[2] = idExistente;
            matriz[3] = "unidades";
            matriz[4] = unidadesot;
        } else {
            // Si es nuevo, usamos la acción de creación original
            matriz[0] = "actDeclaracionCarga";
            matriz[1] = "ot";
            matriz[2] = auxot;
            matriz[3] = "manifiesto";
            matriz[4] = auxmanifiesto;
            matriz[5] = "cliente";
            matriz[6] = clienteot;
            matriz[7] = "tipo";
            matriz[8] = camaracontendorot;
            matriz[9] = "unidades";
            matriz[10] = unidadesot;
        }

        var respuesta = await callAjaxAsync(matriz, CONFIG.API_URL);

        if (respuesta && (respuesta["status"] == "200" || respuesta["detalle"] == "SI")) {
            $("#modalDeclaracionCarga").modal("hide");
            // Refrescar para mostrar cambios
            btnIrDeclarar(auxot, auxmanifiesto);
        } else {
            console.log("Error al procesar declaración de carga");
        }
    };


    /**
     * Muestra/oculta campos según tipo de operación
     */
    const actTipoOperacion = () => {
        var tipo = _val("#nuevoTipooperacion");
        console.log("=> " + tipo);
        if (tipo == "1") {
            $(".otExportacion").css("display", "none");
        } else {
            $(".otExportacion").css("display", "block");
            desplegarCampos();
        }
    };

    /**
     * Despliega campos de exportación
     */
    const desplegarCampos = () => {
        dspPuertoEmbarque();
    };

    /**
     * Muestra puertos de embarque ingresados
     */
    const agregarFilaPuertoEmbarque = () => {
        let options = $("#templatePuertoEmbarque").html();
        let timestamp = Date.now();

        let nuevaFila = `
            <tr class="fila-puerto-embarque" id="fila_emb_${timestamp}">
                <td>
                    <select class="form-select form-select-sm select-puerto-emb">
                        ${options}
                    </select>
                </td>
                <td>
                    <input type="text" class="form-control form-control-sm input-manifiesto-emb" placeholder="Manifiesto" onblur="validarManifiestoInline(this)">
                </td>
                <td>
                    <input type="date" class="form-control form-control-sm input-fecha-emb">
                </td>
                <td>
                    <input type="time" class="form-control form-control-sm input-hora-emb">
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-xs" onclick="confirmarEliminacionPuerto(this)">ELIMINAR</button>
                </td>
            </tr>
        `;
        $("#puertosEmbarquesIngresados").append(nuevaFila);
        feather.replace();
    };

    const recolectarPuertosEmbarque = () => {
        state.temporales.embarque = [];
        $("#puertosEmbarquesIngresados tr.fila-puerto-embarque").each(function () {
            let select = $(this).find(".select-puerto-emb");
            let codigoAduana = select.val();
            let idReal = select.find("option:selected").attr("value2");
            let nombre = select.find("option:selected").text();
            let manifiesto = $(this).find(".input-manifiesto-emb").val();
            let fechaetd = $(this).find(".input-fecha-emb").val();
            let horaetd = $(this).find(".input-hora-emb").val();

            if (codigoAduana !== "0" && codigoAduana !== null) {
                state.temporales.embarque.push({
                    codigo: codigoAduana,
                    nombre: nombre,
                    manifiesto: manifiesto,
                    fechaetd: fechaetd,
                    horaetd: horaetd,
                    idcod: idReal || codigoAduana
                });
            }
        });
    };

    const validarManifiestoInline = async (inputElement) => {
        let valor = $(inputElement).val();
        if (valor == null || valor.trim() === "") return;

        // Misma validación que había en obtPuertoEmbarqueManifiesto()
        var matriz = new Array(1);
        matriz[0] = "consultamanifiesto";
        matriz[1] = "manifiesto";
        matriz[2] = valor;
        var respuesta = await callAjaxAsync(matriz, CONFIG.API_URL);

        if (respuesta && respuesta.status == 404) {
            alert(respuesta.detalle);
            $(inputElement).val(""); // Limpiar si es inválido o duplicado
            $(inputElement).focus();
        }
    };

    const dspPuertoEmbarque = () => {
        $("#puertosEmbarquesIngresados").empty();
        let options = $("#templatePuertoEmbarque").html();
        let isReadMode = window.location.href.includes("ordentrabajo-read");

        for (var i = 0; i < state.temporales.embarque.length; i++) {
            let item = state.temporales.embarque[i];
            let timestamp = Date.now() + i;

            let auxresp = compararFecha(item.fechaetd);
            let disabledCorreo = (auxresp == "0") ? "disabled" : "";
            let btnCorreo = `<button type="button" class="btn btn-blue btn-xs me-2" onclick="modEvioCorreoWrap(${i})" ${disabledCorreo}>ENVIAR EMAIL</button>`;

            let isLocked = false;
            // Permitir edición a Rol 1 (Admin), Rol 2 (Jefatura) y Rol 9 (Claudio Fuentes)
            if (window.USER_ROLE !== "1" && window.USER_ROLE !== "2" && window.USER_ROLE !== "9" && item.fechaetd) {
                let fechaZarpeObj = new Date(item.fechaetd + "T00:00:00");
                fechaZarpeObj.setDate(fechaZarpeObj.getDate() + 1);
                let hoy = new Date();
                hoy.setHours(0, 0, 0, 0);

                if (hoy > fechaZarpeObj) {
                    isLocked = true;
                }
            }
            let disabledAttr = isLocked ? "disabled" : "";

            let fila = "";
            if (isReadMode) {
                fila = `
                    <tr class="fila-puerto-embarque">
                        <td class="align-middle">${item.nombre}</td>
                        <td class="align-middle">${item.manifiesto}</td>
                        <td class="align-middle">${item.fechaetd}</td>
                        <td class="align-middle">${item.horaetd}</td>
                        <td class="text-center align-middle text-muted">-</td>
                    </tr>
                `;
                $("#puertosEmbarquesIngresados").append(fila);
            } else {
                fila = `
                    <tr class="fila-puerto-embarque" id="fila_emb_${timestamp}">
                        <td class="align-middle">
                            <select class="form-select form-select-sm select-puerto-emb" ${disabledAttr}>
                                ${options}
                            </select>
                        </td>
                        <td class="align-middle">
                            <input type="text" class="form-control form-control-sm input-manifiesto-emb" value="${item.manifiesto}" ${disabledAttr}>
                        </td>
                        <td class="align-middle">
                            <input type="date" class="form-control form-control-sm input-fecha-emb" value="${item.fechaetd}" ${disabledAttr}>
                        </td>
                        <td class="align-middle">
                            <input type="time" class="form-control form-control-sm input-hora-emb" value="${item.horaetd}" ${disabledAttr}>
                        </td>
                        <td class="text-center align-middle">
                            ${btnCorreo}
                            <button type="button" class="btn btn-danger btn-xs" onclick="confirmarEliminacionPuerto(this)" ${disabledAttr}>ELIMINAR</button>
                        </td>
                    </tr>
                `;
                $("#puertosEmbarquesIngresados").append(fila);

                // Buscar la opción que tenga el ID real (value2) igual al idcod
                let selectObj = $(`#fila_emb_${timestamp} .select-puerto-emb`);
                selectObj.find(`option[value2='${item.idcod}']`).prop('selected', true);
                if (!selectObj.val()) { // Fallback si no encuentra por value2
                    selectObj.val(item.codigo);
                }
                selectObj.trigger('change');
            }
        }
        feather.replace();
    };

    window.modEvioCorreoWrap = async (indice) => {
        recolectarPuertosEmbarque(); // Aseguramos que state tenga lo escrito en los inputs
        if (state.temporales.embarque[indice]) {
            await modEvioCorreo(state.temporales.embarque[indice].codigo, indice);
        }
    };

    /**
     * Envía correo de aviso de zarpe
     */
    const modEvioCorreo = async (aux1, aux2) => {
        console.log("-> INICIO modEvioCorreo", aux1, aux2);

        if (!state.temporales.embarque || !state.temporales.embarque[aux2]) {
            logger.error("ERROR: No hay datos en state para el índice", aux2);
            alert("No hay datos de embarque cargados.");
            return;
        }

        var manifiesto = state.temporales.embarque[aux2].manifiesto;
        console.log("Manifiesto a enviar:", manifiesto);

        confirmarAccion({
            title: "¿Enviar Aviso de Zarpe?",
            text: `¿Está seguro de enviar el aviso de zarpe para el manifiesto ${manifiesto}?`,
            confirmButtonText: "Sí, enviar"
        }, async () => {
            $("#loadingScreen").show();

            var matriz = new Array(1);
            matriz[0] = "avisoZarpe";
            matriz[1] = "manifiesto";
            matriz[2] = manifiesto;
            matriz[3] = "aviso";
            matriz[4] = "1";

            console.log("Llamando callAjax con matriz:", matriz);
            var respuesta = await callAjaxAsync(matriz, CONFIG.API_URL);
            console.log("<- RESPUESTA callAjax:", respuesta);

            if (respuesta) {
                let detalleStr = respuesta["detalle"];

                if (typeof detalleStr === 'string' && detalleStr.trim().startsWith('{')) {
                    try {
                        let parsed = JSON.parse(detalleStr);
                        detalleStr = parsed.detalle || detalleStr;
                    } catch (e) { }
                }

                console.log("Evaluando detalle:", detalleStr);
                if (detalleStr == "SI" || detalleStr == "OK") {
                    console.log("Mostrando Swal SI");
                    Swal.fire("AVISOS", "Correo enviado correctamente.", "success");
                } else if (detalleStr == "NO") {
                    console.log("Mostrando Swal NO");
                    Swal.fire("AVISOS", "No se encontraron Datos.", "error");
                } else if (detalleStr.includes("ERROR")) {
                    console.log("Mostrando Swal ERROR");
                    Swal.fire("Error", detalleStr, "error");
                } else {
                    console.log("Respuesta genérica:", detalleStr);
                    Swal.fire("Resultado", detalleStr, "info");
                }
            }
            $("#loadingScreen").hide();
        });
    };

    /**
     * Prueba de envío de correo de aviso de zarpe (Admin solamente)
     */
    const probarAvisoZarpe = (manifiesto) => {
        if (!manifiesto || manifiesto == "0") {
            alert("No hay un manifiesto válido para probar.");
            return;
        }

        if (confirm(`¿Enviar prueba de Zarpe?\nSe enviará el resumen consolidado únicamente a administración (Manifiesto: ${manifiesto})`)) {
            var datos = new FormData();
            datos.append("enviarAviso", "ok");
            datos.append("aviso", "1_test");
            datos.append("manifiesto", manifiesto);

            $.ajax({
                url: "app/ajax/avisos.ajax.php",
                method: "POST",
                data: datos,
                cache: false,
                contentType: false,
                processData: false,
                dataType: "json",
                success: function (respuesta) {
                    let detalle = (respuesta && respuesta.detalle) ? respuesta.detalle : respuesta;

                    if (typeof detalle === 'string' && detalle.trim().startsWith('{')) {
                        try {
                            let parsed = JSON.parse(detalle);
                            detalle = parsed.detalle || detalle;
                        } catch (e) { }
                    }

                    if (detalle == "SI" || detalle == "OK") {
                        alert("¡Enviado! La prueba de zarpe ha sido enviada a administración.");
                    } else {
                        alert("Error: No se pudo enviar la prueba: " + (typeof detalle === 'object' ? JSON.stringify(detalle) : detalle));
                    }
                },
                error: function () {
                    alert("Error: Error de conexión con el servidor.");
                },
            });
        }
    };

    /**
     * Prueba general usando el primer manifiesto disponible
     */
    const probarAvisoZarpeGeneral = () => {
        if (state.temporales.embarque.length > 0) {
            probarAvisoZarpe(state.temporales.embarque[0].manifiesto);
        } else {
            alert("Atención: No hay manifiestos ingresados en esta OT para realizar la prueba.");
        }
    };

    // ==========================================
    // MODALES (V5 Principio 4: IDs exactos)
    // ==========================================

    /**
     * Abre modal para agregar puerto de embarque
     * V5 Principio 1: Validación completa (no simplificada)
     * V5 Principio 4: ID correcto #modalnviaje
     */
    const obtPuertoEmbarque = () => {
        var aux = _val("#puertoEmbarque");
        var auxValidacion = validar_select(aux, "puertoEmbarque", "puertoEmbarque");

        if (aux != "0" && auxValidacion === "") {
            // Lógica reactiva para transporte terrestre
            const valViaje = $("#tipoviaje").val();
            if (valViaje == "07" || valViaje == "7") {
                $("#manifiesto").val("AUTO-GENERADO");
            } else {
                $("#manifiesto").val("");
            }
            $("#modalnviaje").modal("show");
        }
    };

    /**
     * Abre modal para agregar puerto de destino
     * V5 Principio 1: Validación completa (no simplificada)
     * V5 Principio 4: ID correcto #modalpuertodestino
     */
    const obtPuertoDestino = () => {
        var aux = _val("#puertoDestino");
        var auxValidacion = validar_select(aux, "puertoDestino", "puertoDestino");

        if (aux != "0" && auxValidacion === "") {
            $("#modalpuertodestino").modal("show");
        }
    };

    /**
     * Procesa compañía transportadora
     * V5 Principio 1: Validación de valor "0" (no simplificada)
     */
    const obtCompania = () => {
        var codPuerto = _val("#compania");
        var nomPuerto = $("#compania option:selected").text();
        var auxValidacion = validar_select(codPuerto, "compania", "compania");

        if (auxValidacion !== "") return;

        if (codPuerto != "0") {
            agregarPasoArr("3", codPuerto, nomPuerto);
        }
    };

    /**
     * Procesa puerto de embarque desde manifiesto
     */
    const obtPuertoEmbarqueManifiesto = async () => {
        var tipoviaje = _val("#tipoviaje");

        // Generación automática para transporte terrestre (07 o 7)
        if (tipoviaje == "07" || tipoviaje == "7") {
            let numUnico = generarManifiestoUnico();
            console.log("Generado manifiesto terrestre: " + numUnico);
            $("#manifiesto").prop("disabled", false);
            $("#manifiesto").val(numUnico);
            $("#manifiesto").prop("disabled", true);
        }

        var manifiesto = _val("#manifiesto");
        var fecha = _val("#fechamanifiesto");
        var hora = _val("#horamanifiesto");

        var auxValidacion = "";

        // Si no es terrestre (07/7), validar manifiesto
        if (tipoviaje != "07" && tipoviaje != "7") {
            auxValidacion += validar_espacio(manifiesto, "manifiesto", "manifiesto");
        }

        auxValidacion += validar_espacio(fecha, "fechamanifiesto", "fechamanifiesto");
        auxValidacion += validar_espacio(hora, "horamanifiesto", "horamanifiesto");

        // VALIDACIÓN MANIFIESTO
        var matriz = new Array(1);
        matriz[0] = "consultamanifiesto";
        matriz[1] = "manifiesto";
        matriz[2] = manifiesto;

        var respuesta = await callAjaxAsync(matriz, CONFIG.API_URL);

        // VALIDACIÓN MANIFIESTO EN OT
        // Si cantidad == "1" significa que el manifiesto YA EXISTE y está asignado a otra OT
        if (respuesta.detalle[0].cantidad == "1") {
            $("#manifiesto").val("");
            auxValidacion += validar_espacio("", "manifiesto", "manifiesto");
            mnsActOk("ERROR", "Manifiesto ya asignado a otra OT.", "");
            return;
        }

        if (auxValidacion != "") {
            return;
        }

        $("#modalnviaje").modal("hide");

        if (manifiesto != "" && manifiesto != "0") {
            let codPaso = "1";
            var codPuerto = _val("#puertoEmbarque");
            var nomPuerto = $("#puertoEmbarque option:selected").text();

            var idPuerto = $("#puertoEmbarque option:selected").attr('value2');
            $("#auxidcodigo").val(idPuerto);

            if (codPuerto != "0") {
                var respuesta2 = agregarPasoArr(codPaso, codPuerto, nomPuerto);
            }
        } else {
            alert("debe ingresar numero de manifiesto");
        }
    };

    /**
     * Procesa puerto de destino con ETA
     */
    const obtPuertoDestinoEta = () => {
        var codPuerto = _val("#puertoDestino");
        var nomPuerto = $("#puertoDestino option:selected").text();
        var fechaeta = _val("#fechaeta");
        var horaeta = _val("#horaeta");

        var auxValidacion = "";
        auxValidacion += validar_select(codPuerto, "puertoDestino", "puertoDestino");
        auxValidacion += validar_espacio(fechaeta, "fechaeta", "fechaeta");
        auxValidacion += validar_espacio(horaeta, "horaeta", "horaeta");

        if (auxValidacion != "") return;

        agregarPasoArr("2", codPuerto, nomPuerto);
        $("#modalpuertodestino").modal("hide");
    };

    /**
     * Registra puerto de destino desde manifiesto
     */
    const regPuertoDestinoEmbarqueManifiesto = () => {
        var codPuerto = _val("#puertoDestino");
        var nomPuerto = $("#puertoDestino option:selected").text();
        var fechaeta = _val("#fechaeta");
        var horaeta = _val("#horaeta");

        var idPuerto = $("#puertoDestino option:selected").attr('value2');
        $("#auxidcodigo").val(idPuerto);
        var auxValidacion = "";

        auxValidacion += validar_select(codPuerto, "puertoDestino", "puertoDestino");
        auxValidacion += validar_espacio(fechaeta, "fechaeta", "fechaeta");
        auxValidacion += validar_espacio(horaeta, "horaeta", "horaeta");

        if (auxValidacion != "") return;

        agregarPasoArr("2", codPuerto, nomPuerto);
        $("#modalpuertodestino").modal("hide");
    };

    // ==========================================
    // GESTIÓN DE ARRAYS TEMPORALES (FASE 1 - BÁSICO)
    // ==========================================

    /**
     * Agrega item a arrays temporales
     * NOTA: Versión básica para Fase 1, se mejorará en Fase 2
     */
    const agregarPasoArr = (codpaso, codigo, nombre) => {
        if (codpaso == "1") {
            // Puerto Embarque
            for (var i = 0; i < state.temporales.embarque.length; i++) {
                if (state.temporales.embarque[i].codigo == codigo) {
                    validar_errorsinact("OT", "Codigo puerto embarque existente.", "puertoEmbarque");
                    return "error";
                }
            }

            var manifiesto = _val("#manifiesto");
            var fechamanifiesto = _val("#fechamanifiesto");
            var horamanifiesto = _val("#horamanifiesto");
            var idcod = $("#auxidcodigo").val();

            state.temporales.embarque.push({
                codigo: codigo,
                nombre: nombre,
                manifiesto: manifiesto,
                fechaetd: fechamanifiesto,
                horaetd: horamanifiesto,
                idcod: idcod
            });

            _setVal("#manifiesto", "0");
            _setVal("#fechamanifiesto", "");
            _setVal("#horamanifiesto", "");
            dspPuertoEmbarque();
        }

        if (codpaso == "2") {
            // Puerto Destino
            var fechaeta = _val("#fechaeta");
            var horaeta = _val("#horaeta");
            var idcod = $("#auxidcodigo").val();

            for (var i = 0; i < state.temporales.destino.length; i++) {
                if (state.temporales.destino[i].idcod == idcod) {
                    return "error";
                }
            }



            state.temporales.destino.push({
                codigo: codigo,
                nombre: nombre,
                fechaeta: fechaeta,
                idcod: idcod,
                horaeta: horaeta
            });

            dspPuertoDestino();
        }

        if (codpaso == "3") {
            // Compañía
            for (var i = 0; i < state.temporales.compania.length; i++) {
                if (state.temporales.compania[i].codigo == codigo) {
                    validar_errorsinact("OT", "Codigo Compañia existente.", "compania");
                    return "error";
                }
            }

            state.temporales.compania.push({
                codigo: codigo,
                nombre: nombre
            });

            dspCompania();
        }

        return "ok";
    };

    /**
     * Elimina item de arrays temporales
     * NOTA: Versión básica para Fase 1, se mejorará en Fase 2
     */
    const quitarCampoArr = (codigo, opc) => {
        if (opc == 0) {
            // Puerto Embarque
            state.temporales.embarque = state.temporales.embarque.filter(item => item.codigo != codigo);
            dspPuertoEmbarque();
        }

        if (opc == 1) {
            // Puerto Destino
            state.temporales.destino = state.temporales.destino.filter(item => item.codigo != codigo);
            dspPuertoDestino();
        }

        if (opc == 2) {
            // Compañía
            state.temporales.compania = state.temporales.compania.filter(item => item.codigo != codigo);
            dspCompania();
        }
    };

    const agregarFilaPuertoDestino = () => {
        let options = $("#templatePuertoDestino").html();
        let timestamp = Date.now();

        let nuevaFila = `
            <tr class="fila-puerto-destino" id="fila_dest_${timestamp}">
                <td>
                    <select class="form-select form-select-sm select-puerto-dest">
                        ${options}
                    </select>
                </td>
                <td>
                    <input type="date" class="form-control form-control-sm input-fecha-dest">
                </td>
                <td>
                    <input type="time" class="form-control form-control-sm input-hora-dest">
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-xs" onclick="confirmarEliminacionPuerto(this)">ELIMINAR</button>
                </td>
            </tr>
        `;
        $("#puertosDestinoIngresados").append(nuevaFila);
        feather.replace();
    };

    const recolectarPuertosDestino = () => {
        state.temporales.destino = [];
        $("#puertosDestinoIngresados tr.fila-puerto-destino").each(function () {
            let select = $(this).find(".select-puerto-dest");
            let codigoAduana = select.val(); // Esto es el código de aduana
            let idReal = select.find("option:selected").attr("value2"); // Esto es el ID único real
            let nombre = select.find("option:selected").text();
            let fechaeta = $(this).find(".input-fecha-dest").val();
            let horaeta = $(this).find(".input-hora-dest").val();

            if (codigoAduana !== "0" && codigoAduana !== null) {
                state.temporales.destino.push({
                    codigo: codigoAduana,
                    nombre: nombre,
                    fechaeta: fechaeta,
                    horaeta: horaeta,
                    idcod: idReal || codigoAduana // Preferir el ID real, fallback a código
                });
            }
        });
    };

    const dspPuertoDestino = () => {
        $("#puertosDestinoIngresados").empty();
        let options = $("#templatePuertoDestino").html() || "";
        let isReadMode = window.location.href.includes("ordentrabajo-read");

        for (var i = 0; i < state.temporales.destino.length; i++) {
            let item = state.temporales.destino[i];
            let timestamp = Date.now() + i;

            let fila = "";
            if (isReadMode) {
                fila = `
                    <tr class="fila-puerto-destino">
                        <td class="align-middle">${item.nombre}</td>
                        <td class="align-middle">${item.fechaeta}</td>
                        <td class="align-middle">${item.horaeta}</td>
                        <td class="text-center align-middle text-muted">-</td>
                    </tr>
                `;
                $("#puertosDestinoIngresados").append(fila);
            } else {
                fila = `
                    <tr class="fila-puerto-destino" id="fila_dest_${timestamp}">
                        <td class="align-middle">
                            <select class="form-select form-select-sm select-puerto-dest">
                                ${options}
                            </select>
                        </td>
                        <td class="align-middle">
                            <input type="date" class="form-control form-control-sm input-fecha-dest" value="${item.fechaeta}">
                        </td>
                        <td class="align-middle">
                            <input type="time" class="form-control form-control-sm input-hora-dest" value="${item.horaeta}">
                        </td>
                        <td class="text-center align-middle">
                            <button type="button" class="btn btn-danger btn-xs" onclick="confirmarEliminacionPuerto(this)">ELIMINAR</button>
                        </td>
                    </tr>
                `;
                $("#puertosDestinoIngresados").append(fila);

                // Buscar la opción que tenga el ID real (value2) igual al idcod
                let selectObj = $(`#fila_dest_${timestamp} .select-puerto-dest`);
                selectObj.find(`option[value2='${item.idcod}']`).prop('selected', true);
                if (!selectObj.val()) { // Fallback si no encuentra por value2
                    selectObj.val(item.codigo);
                }
                selectObj.trigger('change');
            }
        }
        feather.replace();
    };

    /**
     * Muestra compañías ingresadas
     */
    const dspCompania = () => {
        $("#companiasIngresados").empty();
        let options = $("#templateCompania").html() || "";
        let isReadMode = window.location.href.includes("ordentrabajo-read");

        for (var i = 0; i < state.temporales.compania.length; i++) {
            let item = state.temporales.compania[i];
            let timestamp = Date.now() + i;

            let rut = item.rut;
            if (!rut) {
                let option = $("#templateCompania option[value='" + item.codigo + "']");
                if (option.length > 0) {
                    rut = option.attr("rut") || "";
                }
            }

            let fila = "";
            if (isReadMode) {
                fila = `
                    <tr class="fila-compania">
                        <td class="align-middle">${item.nombre}</td>
                        <td class="align-middle">${rut}</td>
                        <td class="text-center align-middle text-muted">-</td>
                    </tr>
                `;
                $("#companiasIngresados").append(fila);
            } else {
                fila = `
                    <tr class="fila-compania" id="fila_comp_${timestamp}">
                        <td class="align-middle">
                            <select class="form-select form-select-sm select-compania" onchange="actualizarRutCompania(this)">
                                ${options}
                            </select>
                        </td>
                        <td class="align-middle">
                            <input type="text" class="form-control form-control-sm input-rut-compania" value="${rut}" disabled>
                        </td>
                        <td class="text-center align-middle">
                            <button type="button" class="btn btn-danger btn-xs" onclick="confirmarEliminacionCompania(this)">ELIMINAR</button>
                        </td>
                    </tr>
                `;
                $("#companiasIngresados").append(fila);
                $(`#fila_comp_${timestamp} .select-compania`).val(item.codigo).trigger("change");
            }
        }
        feather.replace();
    };

    window.confirmarEliminacionCompania = (btn) => {
        confirmarAccion("¿Desea eliminar esta compañía?", async () => {
            let fila = $(btn).closest("tr");
            let codigo = fila.find(".select-compania").val();
            quitarCampoArr(codigo, 2);
        });
    };

    window.actualizarRutCompania = (selectElement) => {
        let rut = $(selectElement).find("option:selected").attr("rut") || "";
        $(selectElement).closest("tr").find(".input-rut-compania").val(rut);
    };

    const recolectarCompanias = () => {
        state.temporales.compania = [];
        $("#companiasIngresados tr.fila-compania").each(function () {
            let select = $(this).find(".select-compania");
            if (select.length > 0) {
                let codigoAduana = select.val();
                let nombre = select.find("option:selected").text();
                let rut = select.find("option:selected").attr("rut") || "";

                if (codigoAduana !== "0" && codigoAduana !== null) {
                    state.temporales.compania.push({
                        codigo: codigoAduana,
                        nombre: nombre,
                        rut: rut
                    });
                }
            }
        });
    };

    const agregarFilaCompania = () => {
        let options = $("#templateCompania").html() || "";
        let timestamp = Date.now();
        let nuevaFila = `
            <tr class="fila-compania" id="fila_comp_${timestamp}">
                <td class="align-middle">
                    <select class="form-select form-select-sm select-compania" onchange="actualizarRutCompania(this)">
                        ${options}
                    </select>
                </td>
                <td class="align-middle">
                    <input type="text" class="form-control form-control-sm input-rut-compania" disabled>
                </td>
                <td class="text-center align-middle">
                    <button type="button" class="btn btn-danger btn-xs" onclick="confirmarEliminacionCompania(this)">ELIMINAR</button>
                </td>
            </tr>
        `;
        $("#companiasIngresados").append(nuevaFila);
        feather.replace();
    };

    // ==========================================
    // FUNCIONES DE GRABADO (FASE 3 - ADELANTADAS)
    // ==========================================

    /**
     * Registra detalles de OT (puertos y compañías)
     * Adaptado a state.temporales en lugar de arrays paralelos
     */
    const regDetOt = async (id) => {
        console.log("Registrar detalle OT");

        // REGISTRAR PUERTOS DE EMBARQUE CON OT
        console.log("puerto de embarque");
        for (var i = 0; i < state.temporales.embarque.length; i++) {
            var matriz = new Array(1);
            matriz[0] = "nuevoOrdenTrabajoDet";
            matriz[1] = "tipo";
            matriz[2] = "1";
            matriz[3] = "ot";
            matriz[4] = id;
            matriz[5] = "codigo";
            matriz[6] = state.temporales.embarque[i].codigo;
            matriz[7] = "manifiesto";
            matriz[8] = state.temporales.embarque[i].manifiesto;
            matriz[9] = "fechamanifiesto";
            matriz[10] = state.temporales.embarque[i].fechaetd;
            matriz[11] = "horamanifiesto";
            matriz[12] = state.temporales.embarque[i].horaetd;
            matriz[13] = "idcodigo";
            matriz[14] = state.temporales.embarque[i].idcod;

            var respuesta = await callAjaxAsync(matriz, CONFIG.API_URL);
        }

        // REGISTRAR PUERTOS DESTINO CON OT
        for (var i = 0; i < state.temporales.destino.length; i++) {
            console.log("reg puerto destino " + id + "-" + state.temporales.destino[i].codigo);

            var matriz = new Array(1);
            matriz[0] = "nuevoOrdenTrabajoDet";
            matriz[1] = "tipo";
            matriz[2] = "2";
            matriz[3] = "ot";
            matriz[4] = id;
            matriz[5] = "codigo";
            matriz[6] = state.temporales.destino[i].codigo;
            matriz[7] = "fechamanifiesto";
            matriz[8] = state.temporales.destino[i].fechaeta;
            matriz[9] = "horamanifiesto";
            matriz[10] = state.temporales.destino[i].horaeta;
            matriz[11] = "idcodigo";
            matriz[12] = state.temporales.destino[i].idcod;

            var respuesta = await callAjaxAsync(matriz, CONFIG.API_URL);

        }

        // REGISTRAR COMPAÑÍA CON OT
        console.log(state.temporales.compania);
        for (var i = 0; i < state.temporales.compania.length; i++) {
            console.log("reg compania " + id + "-" + state.temporales.compania[i].codigo);

            var matriz = new Array(1);
            matriz[0] = "nuevoOrdenTrabajoDet";
            matriz[1] = "tipo";
            matriz[2] = "3";
            matriz[3] = "ot";
            matriz[4] = id;
            matriz[5] = "codigo";
            matriz[6] = state.temporales.compania[i].codigo;

            var respuesta = await callAjaxAsync(matriz, CONFIG.API_URL);
        }
    };

    /**
     * Graba nueva Orden de Trabajo
     * Adaptado a state.temporales para validación de arrays
     */
    const grabarNuevaOrdenTrabajo = async () => {
        recolectarPuertosEmbarque();
        recolectarPuertosDestino();
        recolectarCompanias();
        var nuevoTipooperacion = _val("#nuevoTipooperacion");
        var operador = _val("#operador");
        var tipoviaje = _val("#tipoviaje");
        var nave = _val("#nave");

        var puertoEmbarque = state.temporales.embarque.length > 0 ? state.temporales.embarque[0].codigo : "0";
        var puertoDestino = state.temporales.destino.length > 0 ? state.temporales.destino[0].codigo : "0";

        var compania = state.temporales.compania.length > 0 ? state.temporales.compania[0].codigo : "0";
        var obs = _val("#obs");

        if (obs == "") {
            obs = " ";
        }

        var auxValidacion = "";
        if (nave == null) {
            nave = "0";
        }

        auxValidacion += validar_select(nuevoTipooperacion, "nuevoTipooperacion", "nuevoTipooperacion");
        auxValidacion += validar_select(operador, "operador", "operador");
        auxValidacion += validar_select(tipoviaje, "tipoviaje", "tipoviaje");
        auxValidacion += validar_select(nave, "nave", "nave");

        // AUTO-LLENADO PARA SERVICIOS (Evita que el backend falle por falta de datos)
        if (tipoviaje == "11") {
            let td = new Date();
            let tdDate = td.toISOString().split('T')[0];
            let tdTime = td.toTimeString().split(' ')[0].substring(0, 5);

            puertoEmbarque = "0";
            puertoDestino = "0";
            compania = "1238";

            if (state.temporales.embarque.length == 0) {
                let numUnico = generarManifiestoUnico();
                state.temporales.embarque.push({ codigo: "0", nombre: "SERVICIO", manifiesto: numUnico, fechaetd: tdDate, horaetd: tdTime, idcod: "449" });
            }
            if (state.temporales.destino.length == 0) {
                state.temporales.destino.push({ codigo: "0", nombre: "SERVICIO", fechaeta: tdDate, horaeta: tdTime, idcod: "449" });
            }
            if (state.temporales.compania.length == 0) {
                state.temporales.compania.push({ codigo: "1238", nombre: "SERVICIO" });
            }
            dspPuertoEmbarque();
            dspPuertoDestino();
            dspCompania();
        }

        // Validar que haya al menos un puerto de embarque
        if (state.temporales.embarque.length == 0) {
            validar_errorsinact("OT", "Debe agregar al menos un Puerto de Embarque.", "puertosEmbarquesIngresados");
            auxValidacion += "Error_Embarque";
        }
        // Validar que haya al menos un puerto de destino
        if (state.temporales.destino.length == 0) {
            validar_errorsinact("OT", "Debe agregar al menos un Puerto de Destino.", "puertosDestinoIngresados");
            auxValidacion += "Error_Destino";
        }
        // Validar que haya al menos una compañía
        if (state.temporales.compania.length == 0) {
            validar_errorsinact("OT", "Debe seleccionar al menos una Compañía.", "compania");
            auxValidacion += "Error_Compania";
        }

        // Validar puertos duplicados en embarque
        let setEmbarque = new Set();
        for (let i = 0; i < state.temporales.embarque.length; i++) {
            let key = state.temporales.embarque[i].codigo + "|" + (state.temporales.embarque[i].manifiesto || "");
            if (setEmbarque.has(key)) {
                validar_errorsinact("OT", "Existen puertos de embarque duplicados.", "puertoEmbarque");
                return;
            }
            setEmbarque.add(key);
        }

        // Validar puertos duplicados en destino
        let setDestino = new Set();
        for (let i = 0; i < state.temporales.destino.length; i++) {
            let key = state.temporales.destino[i].codigo + "|" + (state.temporales.destino[i].fechaeta || "") + "|" + (state.temporales.destino[i].horaeta || "");
            if (setDestino.has(key)) {
                validar_errorsinact("OT", "Existen puertos de destino duplicados.", "puertoDestino");
                return;
            }
            setDestino.add(key);
        }

        if (auxValidacion != "") {
            return;
        }

        var matriz = new Array(1);
        matriz[0] = "nuevoOrdenTrabajo";
        matriz[1] = "tipo";
        matriz[2] = nuevoTipooperacion;
        matriz[3] = "operador";
        matriz[4] = operador;
        matriz[5] = "tipoviaje";
        matriz[6] = tipoviaje;
        matriz[7] = "nave";
        matriz[8] = nave;
        matriz[9] = "puertoembarque";
        matriz[10] = puertoEmbarque;
        matriz[11] = "puertodestino";
        matriz[12] = puertoDestino;
        matriz[13] = "compania";
        matriz[14] = compania;
        matriz[15] = "obs";
        matriz[16] = obs;

        var respuesta = await callAjaxAsync(matriz, CONFIG.API_URL);

        console.log(respuesta);
        var id = respuesta.detalle[0].id;
        if (respuesta["status"] == "200") {
            console.log("id => " + id);
            regDetOt(id);
            var resp = mnsNuevoRegistroURL(
                "Orden de Trabajo",
                "OT Nro " + id + " Creada correctamente",
                "ordentrabajo-update-" + id
            );
        } else {
            console.log("llegando desde crear OT");
        }
    };

    /**
     * Graba actualización de Orden de Trabajo
     * Adaptado a state.temporales para validación de arrays
     */
    const grabarActOrdenTrabajo = () => {
        recolectarPuertosEmbarque();
        recolectarPuertosDestino();
        recolectarCompanias();

        var operador = _val("#operador");
        var tipoviaje = _val("#tipoviaje");
        var nave = _val("#nave");
        var obs = _val("#obs");

        var auxValidacion = "";
        if (nave == null) {
            nave = "0";
        }

        auxValidacion += validar_select(tipoviaje, "tipoviaje", "tipoviaje");
        auxValidacion += validar_select(nave, "nave", "nave");
        auxValidacion += validar_select(operador, "operador", "operador");

        // AUTO-LLENADO PARA SERVICIOS (Evita que el backend falle por falta de datos)
        if (tipoviaje == "11") {
            let td = new Date();
            let tdDate = td.toISOString().split('T')[0];
            let tdTime = td.toTimeString().split(' ')[0].substring(0, 5);

            puertoEmbarque = "0";
            puertoDestino = "0";
            compania = "1238";

            if (state.temporales.embarque.length == 0) {
                let numUnico = generarManifiestoUnico();
                state.temporales.embarque.push({ codigo: "0", nombre: "SERVICIO", manifiesto: numUnico, fechaetd: tdDate, horaetd: tdTime, idcod: "449" });
            }
            if (state.temporales.destino.length == 0) {
                state.temporales.destino.push({ codigo: "0", nombre: "SERVICIO", fechaeta: tdDate, horaeta: tdTime, idcod: "449" });
            }
            if (state.temporales.compania.length == 0) {
                state.temporales.compania.push({ codigo: "1238", nombre: "SERVICIO" });
            }
            dspPuertoEmbarque();
            dspPuertoDestino();
            dspCompania();
        }

        // Validar que haya al menos un puerto de embarque
        if (state.temporales.embarque.length == 0) {
            validar_errorsinact("OT", "Debe agregar al menos un Puerto de Embarque.", "puertosEmbarquesIngresados");
            auxValidacion += "Error_Embarque";
        }
        // Validar que haya al menos un puerto de destino
        if (state.temporales.destino.length == 0) {
            validar_errorsinact("OT", "Debe agregar al menos un Puerto de Destino.", "puertosDestinoIngresados");
            auxValidacion += "Error_Destino";
        }
        // Validar que haya al menos una compañía
        if (state.temporales.compania.length == 0) {
            validar_errorsinact("OT", "Debe seleccionar al menos una Compañía.", "compania");
            auxValidacion += "Error_Compania";
        }

        // Validar puertos duplicados en embarque
        let setEmbarque = new Set();
        for (let i = 0; i < state.temporales.embarque.length; i++) {
            let key = state.temporales.embarque[i].codigo + "|" + (state.temporales.embarque[i].manifiesto || "");
            if (setEmbarque.has(key)) {
                validar_errorsinact("OT", "Existen puertos de embarque duplicados.", "puertoEmbarque");
                return;
            }
            setEmbarque.add(key);
        }

        // Validar puertos duplicados en destino
        let setDestino = new Set();
        for (let i = 0; i < state.temporales.destino.length; i++) {
            let key = state.temporales.destino[i].codigo + "|" + (state.temporales.destino[i].fechaeta || "") + "|" + (state.temporales.destino[i].horaeta || "");
            if (setDestino.has(key)) {
                validar_errorsinact("OT", "Existen puertos de destino duplicados.", "puertoDestino");
                return;
            }
            setDestino.add(key);
        }

        if (auxValidacion != "") {
            return;
        }

        var id = _val("#modId");

        var datos = new FormData();
        datos.append("actOrdenTrabajo", "ok");
        datos.append("operador", operador);
        datos.append("tipoviaje", tipoviaje);
        datos.append("nave", nave);
        datos.append("obs", obs);
        datos.append("id", id);

        $.ajax({
            url: "ajax/ordentrabajo.ajax.php",
            method: "POST",
            data: datos,
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function (respuesta) {
                if (respuesta["status"] == "200") {
                    var titulo = "OT";
                    var mensaje = "Ha sido Actualizado Con Exito";
                    var carga = "base";
                    var reli = eliDetOt(id);
                    regDetOt(id);
                    mnsActOk(titulo, mensaje, carga);
                } else {
                    alert(respuesta);
                }
            },
        });
    };

    /**
     * Elimina detalles de OT (puertos y compañías)
     */
    const eliDetOt = async (id) => {
        var matriz = new Array(1);
        matriz[0] = "eliminarOrdenTrabajoDet";
        matriz[1] = "id";
        matriz[2] = id;

        var respuesta = await callAjaxAsync(matriz, CONFIG.API_URL);
        return "ok";
    };

    /**
     * Carga OT para actualización
     * Adaptado a state.temporales
     */
    const cargaOTUpdate = async () => {
        var id = _val("#modId");

        // Limpiar arrays temporales antes de cargar nuevos datos
        state.temporales.embarque = [];
        state.temporales.destino = [];
        state.temporales.compania = [];

        // Cargar puertos de embarque
        var matriz = new Array(1);
        matriz[0] = "puertosembarque";
        matriz[1] = "id";
        matriz[2] = id;

        var respuesta = await callAjaxAsync(matriz, CONFIG.API_URL);

        if (Array.isArray(respuesta)) {
            respuesta.forEach((item) => {
                // Prevenir duplicados
                let existe = state.temporales.embarque.find(
                    (p) => p.codigo === item.codigo && p.manifiesto === (item.manifiesto || "")
                );

                if (!existe) {
                    state.temporales.embarque.push({
                        codigo: item.codigo,
                        nombre: item.nombre,
                        manifiesto: item.manifiesto || "",
                        fechaetd: item.fechaedt || "",
                        horaetd: item.horaedt || "",
                        idcod: item.idpuerto || item.codigo
                    });
                }
            });
            dspPuertoEmbarque();
        } else {
            console.warn("No se encontraron puertos de embarque válidos o la API devolvió un error.", respuesta);
        }

        // Cargar puertos de destino
        matriz = new Array(1);
        matriz[0] = "puertosdestino";
        matriz[1] = "id";
        matriz[2] = id;

        respuesta = await callAjaxAsync(matriz, CONFIG.API_URL);

        if (Array.isArray(respuesta)) {
            respuesta.forEach((item) => {
                // Prevenir inserción de duplicados que llegan desde la base de datos (Explosión Cartesiana por código)
                let existe = state.temporales.destino.find(
                    (p) => p.codigo === item.codigo && p.fechaeta === item.fechaeta && p.horaeta === item.horaeta
                );

                if (!existe) {
                    state.temporales.destino.push({
                        codigo: item.codigo,
                        nombre: item.nombre,
                        fechaeta: item.fechaeta || "",
                        horaeta: item.horaeta || "",
                        idcod: item.idpuerto || item.codigo
                    });
                }
            });
            dspPuertoDestino();
        } else {
            console.warn("No se encontraron puertos de destino válidos o la API devolvió un error.", respuesta);
        }

        // Cargar compañías
        matriz = new Array(1);
        matriz[0] = "companiaot";
        matriz[1] = "id";
        matriz[2] = id;

        respuesta = await callAjaxAsync(matriz, CONFIG.API_URL);

        if (Array.isArray(respuesta)) {
            respuesta.forEach((item) => {
                agregarPasoArr("3", item.compania, item.nombre);
            });
        } else {
            console.warn("No se encontraron compañías válidas o la API devolvió un error.", respuesta);
        }
    };

    /**
     * Abre modal para modificar ETA de puerto destino
     */
    const modETA = (id, i) => {
        console.log("modificar ETA");
        $("#modalmodeta").modal("show");
        $("#modetaindice").val(i);
        $("#fechaetamod").val(state.temporales.destino[i].fechaeta);
        $("#horaetamod").val(state.temporales.destino[i].horaeta);
    };

    /**
     * Actualiza ETA de puerto destino
     */
    const actEta = () => {
        var indice = _val("#modetaindice");
        var fecha = _val("#fechaetamod");
        var hora = _val("#horaetamod");

        var auxValidacion = "";
        auxValidacion += validar_espacio(fecha, "fechaetamod", "fechaetamod");
        auxValidacion += validar_espacio(hora, "horaetamod", "horaetamod");

        if (auxValidacion != "") {
            return;
        }

        state.temporales.destino[indice].fechaeta = fecha;
        state.temporales.destino[indice].horaeta = hora;

        dspPuertoDestino();
        $("#modalmodeta").modal("hide");
    };

    /**
     * Abre modal para modificar manifiesto
     */
    const modManifiesto = (id, i) => {
        console.log("modificar manifiesto" + id);
        $("#modalmodmanifiesto").modal("show");
        _setVal("#modmanifiestoid", id);
        _setVal("#modmanifiestoindice", i);
        _setVal("#fechamanifiestomod", state.temporales.embarque[i].fechaetd);
        _setVal("#horamanifiestomod", state.temporales.embarque[i].horaetd);
        _setVal("#manifiestomod", state.temporales.embarque[i].manifiesto);

        if (_val("#tipoviaje") == "07" || _val("#tipoviaje") == "7") {
            $("#manifiestomod").prop("disabled", true);
        } else {
            $("#manifiestomod").prop("disabled", false);
        }
    };

    /**
     * Registra modificación de manifiesto
     */
    const regmodManifiesto = async () => {
        var indice = _val("#modId");
        var indicearr = _val("#modmanifiestoindice");
        var manifiesto = _val("#manifiestomod");
        var fecha = _val("#fechamanifiestomod");
        var hora = _val("#horamanifiestomod");

        var auxValidacion = "";
        auxValidacion += validar_espacio(manifiesto, "manifiestomod", "manifiestomod");
        auxValidacion += validar_espacio(fecha, "fechamanifiestomod", "fechamanifiestomod");
        auxValidacion += validar_espacio(hora, "horamanifiestomod", "horamanifiestomod");

        // VALIDACION MANIFIESTO
        var matriz = new Array(1);
        matriz[0] = "consultamanifiesto";
        matriz[1] = "manifiesto";
        matriz[2] = manifiesto;

        var respuesta = await callAjaxAsync(matriz, CONFIG.API_URL);
        console.log("respuesta =>" + respuesta.detalle[0].cantidad);

        // VALIDACION MANIFIESTO EN OT
        if (respuesta.detalle[0].cantidad == "1") {
            matriz = new Array(1);
            matriz[0] = "consultamanifiestoot";
            matriz[1] = "manifiesto";
            matriz[2] = manifiesto;
            matriz[3] = "ot";
            matriz[4] = indice;
            respuesta = await callAjaxAsync(matriz, CONFIG.API_URL);
            console.log("=>" + respuesta.detalle[0].cantidad);
            if (respuesta.detalle[0].cantidad == "0") {
                $("#modalmodmanifiesto").modal("hide");
                mnsActOk("ERROR", "Manifiesto ya asignado a otra OT.", "");
                return;
            }
        }

        if (auxValidacion != "") {
            return;
        }

        console.log("llego a act");
        state.temporales.embarque[indicearr].manifiesto = manifiesto;
        state.temporales.embarque[indicearr].fechaetd = fecha;
        state.temporales.embarque[indicearr].horaetd = hora;

        var id = _val("#modmanifiestoid");
        var ot = _val("#modId");
        console.log("indice =>" + indicearr + "<=");
        dspPuertoEmbarque();

        $("#modalmodmanifiesto").modal("hide");
    };

    /**
     * Obtiene código de nave
     */
    const obtCodigoNave = () => {
        var nave = _val("#nave");
        if (nave != "0") {
            _setVal("#codigoNave", nave);
        }
    };

    /**
     * Botón eliminar OT
     */
    const btnEliOrdenTrabajo = (id) => {
        var titulo = "Orden de Trabajo: " + id;
        var mensaje = "¿Esta seguro de eliminar la Orden de Trabajo ?";
        var carga = "eliminarOrdenTrabajo";
        modalEliminar(titulo, mensaje, carga, id);
    };

    /**
     * Eliminar Orden de Trabajo
     * Después de eliminar, redirige a la lista principal
     */
    const eliminarOrdenTrabajo = (id) => {
        var datos = new FormData();
        datos.append("eliminarOrdenTrabajo", "ok");
        datos.append("id", id);

        $.ajax({
            url: "ajax/ordentrabajo.ajax.php",
            method: "POST",
            data: datos,
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function (respuesta) {
                console.log(respuesta["status"]);

                if (respuesta["status"] == "200") {
                    // Redirigir a la lista principal después de eliminar
                    window.location = "ordentrabajo";
                } else {
                    swal({
                        title: "Error ",
                        text: "¡Error al Eliminar!",
                        type: "error",
                        confirmButtonText: "¡Cerrar!",
                    });
                }
            },
        });
    };

    /**
     * Nuevo instructivo de embarque
     */
    const nuevoInstructivoEmbarque2 = (id) => {
        window.location = "instructivoembarque-create-" + id;
    };

    /**
     * Obtiene cantidad de instructivos DUS por OT
     */
    const obtenerCantidadInstructivos = async (otId) => {
        var matriz = new Array(1);
        matriz[0] = "contarInstructivosPorOT";
        matriz[1] = "otId";
        matriz[2] = otId;

        var respuesta = await callAjaxAsync(matriz, CONFIG.API_URL);
        return respuesta.cantidad;
    };

    // ==========================================
    // NAVEGACIÓN (FUNCIONES SIMPLES)
    // ==========================================

    const btnIrInstructivo = (id, manifiesto) => {
        window.location = "instructivoembarque-" + id + "a" + manifiesto;
    };

    const btnNuevaOrdenTrabajo = () => {
        window.location = "ordentrabajo-create";
    };

    const btnActOrdenTrabajo = (id) => {
        window.location = "ordentrabajo-update-" + id;
    };

    const btnVerOrdenTrabajo = (id) => {
        window.location = "ordentrabajo-read-" + id;
    };

    // ==========================================
    // 5. INICIALIZACIÓN
    // ==========================================

    /** Inicialización del módulo */
    const init = () => {
        // Listener reactivo para tipo de viaje
        $(document).on("change", "#tipoviaje", function () {
            refrescarEstadoManifiesto();
        });

        const idMod = _val("#modId");
        if (idMod && idMod !== "") {
            cargaOTUpdate().catch(e => console.error("Error in cargaOTUpdate:", e));
        } else {
            cargaOTs().catch(e => console.error("Error in cargaOTs:", e));
        }

        // Refresco inicial de estado
        refrescarEstadoManifiesto();
    };

    // Arranque seguro al cargar DOM
    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", init);
    } else {
        init();
    }

    // ==========================================
    // 6. API PÚBLICA
    // ==========================================

    return {
        // Funciones de carga
        actNave,
        cargaOTs,
        cargaOTUpdate,

        // Funciones de declaración
        btnIrDeclarar,
        actUnidadesLiquidar,
        btnActUnidades,
        btnSalirAct,
        actliquidar,
        actdesliquidar,
        dspCompletarCarga,
        actDeclaracionCarga,

        // Funciones de UI
        actTipoOperacion,
        desplegarCampos,
        dspPuertoEmbarque,
        dspPuertoDestino,
        dspCompania,

        // Modales y Puertos (Nuevos)
        obtPuertoEmbarque,
        obtPuertoEmbarqueManifiesto,
        obtPuertoDestino,
        obtPuertoDestinoEta,
        regPuertoDestinoEmbarqueManifiesto,
        obtCompania,
        agregarFilaPuertoEmbarque,
        agregarFilaPuertoDestino,
        agregarFilaCompania,
        confirmarEliminacionPuerto,
        validarManifiestoInline,

        // Gestión de arrays
        agregarPasoArr,
        quitarCampoArr,

        // Funciones de grabado
        grabarNuevaOrdenTrabajo,
        grabarActOrdenTrabajo,
        regDetOt,
        eliDetOt,

        // Modificación de datos
        modETA,
        actEta,
        modManifiesto,
        regmodManifiesto,
        obtCodigoNave,

        // Navegación
        btnNuevaOrdenTrabajo,
        btnIrInstructivo,
        btnVerOrdenTrabajo,
        btnActOrdenTrabajo,
        btnEliOrdenTrabajo,
        eliminarOrdenTrabajo,
        nuevoInstructivoEmbarque2,

        // Auxiliares
        modEvioCorreo,
        probarAvisoZarpe,
        probarAvisoZarpeGeneral,
        obtenerCantidadInstructivos
    };
})();

// ==========================================
// BRIDGE DE COMPATIBILIDAD
// ==========================================
Object.keys(OrdenTrabajoModule).forEach(fn => {
    window[fn] = OrdenTrabajoModule[fn];
});
