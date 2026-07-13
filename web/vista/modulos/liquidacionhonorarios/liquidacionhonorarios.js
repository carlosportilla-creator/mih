/**
 * Determina si el registro pertenece al cliente Frusan.
 *
 * @param {Object} item Registro de liquidación
 * @returns {boolean} True si es Frusan
 */
function esClienteFrusan(item) {
    if (!item) return false;
    let nombre = (item.nomcli || "").toLowerCase();
    let razon = (item.nombreexportador || "").toLowerCase();
    let rut = (item.rutexportador || "");
    return nombre.includes("frusan") || razon.includes("frusan") || rut.includes("86381300");
}

function btnDetalleLiq(id) {
    window.location = "liquidacion-detalle-" + id;
}

function btnDetalleLiHonorarios(id, nombre) {
    sessionStorage.setItem('cliente', nombre);

    window.location = "liquidacionhonorarios-detalle-" + id;
}

/**
 * Carga el listado general de OTs que tienen liquidaciones procesadas y validadas,
 * preparando la tabla para navegación a las vistas de detalle o edición.
 *
 * @function cargaLiquidacion
 * @returns {void} Renderiza la DataTable principal de liquidaciones en la UI.
 */
function cargaLiquidacion() {
    // Inicializa la tabla DataTable, destruyendo cualquier instancia existente
    let tabladsp = initDataTable("#tablaDetalle");

    // Crea la matriz de datos para la llamada AJAX
    matriz = new Array(1);
    matriz[0] = "obtliquidacionfinal";

    // Realiza la llamada AJAX para obtener los datos de control de embarque
    respuesta = callAjax(matriz, "app/ajax/liquidacion.ajax.php");
    console.log(respuesta.status);

    if (respuesta && respuesta.status !== undefined) {
        console.log("no existe");
        return;
    } else {
        console.log("existe");
    }
    //   const objeto = JSON.parse( respuesta);

    // Acceder al valor 'status'
    // const estatus = objeto.status;
    //   if(estatus =="404"){exit;}

    // Obtiene las claves de los datos recibidos
    let claves = Object.keys(respuesta);

    // Limpia la tabla antes de agregar nuevos datos
    tabladsp.clear().draw();
    let filas = [];
    auxstatus = "";

    // Itera sobre cada clave de la respuesta
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepActualizar = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActControlembarque(' + respuesta[clave].id + ')"><i class="mdi mdi-grease-pencil"></i></button>';

        // Verifica si se deben mostrar los botones de acción (puede personalizarse según las necesidades)
        auxDspBorrar = "1";
        auxDspActualizar = "1";
        auxDspLeer = "1";

        if (auxDspBorrar == "1") {
            detDepBorrar = ' <button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliControlembarque(' + respuesta[clave].id + ')"><i data-feather="trash-2"></i></button>';
        } else {
            detDepBorrar = "";
        }

        if (auxDspLeer == "1") {
            detDepLeer = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerBanco(' + respuesta[clave].id + ')"><i data-feather="clipboard"></i> </button>';
        } else {
            detDepLeer = "";
        }

        detDepActualizar = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnDetalleLiq(' + respuesta[clave].declaracion + ')"><i data-feather="edit"></i></button>';
        detDepLeer = "";

        // Añade la fila a la tabla si el despacho aduanero es válido
        //  if ( respuesta[clave].aduanadespacho != "" &&  respuesta[clave].aduanadespacho != "undefined" ) {
        filas.push([
            respuesta[clave].id,
            respuesta[clave].nombrenave,
            respuesta[clave].nombrecliente,
            respuesta[clave].nombrepuerto,
            detDepActualizar,
        ]);
    }

    tabladsp.rows.add(filas).draw(false);

    // Reemplaza los íconos con Feather Icons (si los estás utilizando)
    feather.replace();
}
function esFechaHoraMayorActual(fechaStr, horaStr) {
    const fechaHoraDada = new Date(`${fechaStr}T${horaStr}`);
    const fechaHoraActual = new Date();
    return fechaHoraDada > fechaHoraActual;
}
/**
 * Carga el panel de liquidación de honorarios pendientes, evaluando
 * el estado operativo del despacho (ej. Zarpado / No Zarpado) para
 * habilitar o bloquear la visualización/edición de cada OT.
 *
 * @function cargaLiquidacionHonorarios
 * @returns {void} Renderiza la tabla de OTs disponibles para liquidación.
 */
function cargaLiquidacionHonorarios() {
    let tabladsp = initDataTable("#tablaDetalle");

    matriz = new Array(1);
    matriz[0] = "obtliquidacion";

    respuesta = callAjax(matriz, "app/ajax/liquidacion.ajax.php");
    console.log(respuesta.status);

    if (respuesta && respuesta.status !== undefined) {
        console.log("no existe");
        return;
    } else {
        console.log("existe");
    }

    let claves = Object.keys(respuesta);

    tabladsp.clear().draw();
    let filas = [];
    auxstatus = "";

    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        // detDepActualizar = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActControlembarque(' +  respuesta[clave].id +     ')"><i class="mdi mdi-grease-pencil"></i></button>';

        // Verifica si se deben mostrar los botones de acción (puede personalizarse según las necesidades)
        auxDspBorrar = "1";
        auxDspActualizar = "1";
        auxDspLeer = "1";


        // detDepActualizar = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnDetalleLiHonorarios(' + respuesta[clave].id +  ','+ respuesta[clave].nombrecliente +')"><i data-feather="edit"></i></button>';

        // Nota las comillas simples ' rodeando a ${respuesta[clave].nombrecliente}

        detDepLeer = "";

        // Añade la fila a la tabla si el despacho aduanero es válido
        //  if ( respuesta[clave].aduanadespacho != "" &&  respuesta[clave].aduanadespacho != "undefined" ) {
        resultado = esFechaHoraMayorActual(respuesta[clave].fechazarpe, respuesta[clave].horazarpe);
        dspresultado = "";
        $swestado = "0";
        if (resultado) {
            dspresultado = "NO ZARPADO";
            detDepActualizar = `<button disabled class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnDetalleLiHonorarios(${respuesta[clave].declaracion}, '${respuesta[clave].nombrecliente}')"><i data-feather="edit"></i></button>`;
            $swestado = "1";
        } else {
            dspresultado = "ZARPADO";
            detDepActualizar = `<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnDetalleLiHonorarios(${respuesta[clave].declaracion}, '${respuesta[clave].nombrecliente}')"><i data-feather="edit"></i></button>`;

        }

        if (respuesta[clave].cantidad == "0") {
            detDepActualizar = `<button disabled class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnDetalleLiHonorarios(${respuesta[clave].declaracion}, '${respuesta[clave].nombrecliente}')"><i data-feather="edit"></i></button>`;
            $swestado = "1";
        }
        if ($swestado == "0") {

            filas.push([
                respuesta[clave].id,
                respuesta[clave].nombrecliente,
                respuesta[clave].nombrenave,
                respuesta[clave].nombrepuerto,
                dspresultado,
                respuesta[clave].cantidad,
                respuesta[clave].fechazarpe,
                detDepActualizar,
            ]);

        }

    }

    tabladsp.rows.add(filas).draw(false);

    // Reemplaza los íconos con Feather Icons (si los estás utilizando)
    feather.replace();
}
/**
 * Recupera, calcula y renderiza el detalle de liquidación de honorarios para una Orden de Trabajo (OT).
 * 
 * Este método implementa la lógica de negocio "Business Data First", priorizando los datos
 * históricamente guardados (bultos y tarifas de liquidado_detalle) sobre los datos de origen,
 * para asegurar que la visualización coincida matemáticamente con lo procesado.
 * Además, inyecta reglas de negocio absolutas, como la "Excepción Frusan", que fuerza
 * el cobro mediante lógica de Pallets independientemente de lo declarado en el DUS.
 *
 * @function dspdetalle
 * @returns {void} Renderiza la tabla DataTable con el detalle calculado.
 */
function dspdetalle() {
    // 1. Inicialización y captura del identificador de la OT
    let indice = $("#indice").val();
    let tabladsp = initDataTable("#tablaDetalleHonorarios", { order: [[7, "asc"]] });

    // Única petición AJAX al controlador consolidado de historial
    let matriz = ["obtliquidacionfinalConsolidado", "liquidacion", indice];
    let respuesta = callAjax(matriz, "app/ajax/liquidacion.ajax.php");

    if (!respuesta || respuesta.status === 404) return;

    tabladsp.clear().draw();
    let filas = [];
    let auxtipoembalaje = "0";

    let claves = Object.keys(respuesta);

    // 2. Iteración sobre cada registro (ítem) de la liquidación
    for (let i = 0; i < claves.length; i++) {
        let item = respuesta[claves[i]];

        // [SECURE DTO] Lectura directa desde el Backend (Fuente de la Verdad)
        let valorhonorarioitem = parseFloat(item.tarifa_oficial) || 0;
        let auxhonorariosDetalle = parseFloat(item.honorario_oficial) || 0;
        let auxagenteDetalle = parseFloat(item.costo_oficial) || 0;
        
        let palletsParaCalculo = parseFloat(item.pallets_liquidado);
        if (isNaN(palletsParaCalculo)) palletsParaCalculo = parseFloat(item.pallets) || 0;
        
        let cajasParaCalculo = parseFloat(item.cajas_liquidado);
        if (isNaN(cajasParaCalculo)) cajasParaCalculo = parseFloat(item.cajas) || 0;

        // El tipo de embalaje visual se deriva simplificadamente
        let esFrusanDetalle = esClienteFrusan(item);
        let auxtipo = (item.tipocarga == "1" || esFrusanDetalle) ? "PALLETS" : "CONTENEDOR";

        $("#dsp-tarifa").val(valorhonorarioitem);
        auxtipoembalaje = item.tipoembalaje;

        filas.push([
            "",                                              // 0 (#)
            item.id,                                         // 1 (ID)
            item.dus,                                        // 2 (DUS)
            "",                                              // 3 (GUIA)
            item.broker,                                     // 4 (BROKER)
            auxtipo,                                         // 5 (TIPO)
            truncarTexto(item.glosapuertoembarque51, 15),    // 6 (Puerto)
            item.referencia,                                 // 7 (Referencia)
            item.especie,                                    // 8 (Especie)
            valorhonorarioitem,                              // 9 (Tarifa)
            cajasParaCalculo,                                // 10 (Cajas)
            palletsParaCalculo,                              // 11 (Pallets)
            auxagenteDetalle,                                // 12 (Agente)
            auxhonorariosDetalle,                            // 13 (H.O. Margen)
            `<center><input type="checkbox" id="auxcheck${item.id}" value="valor" onchange="actenbd(${item.id})"></center>`, // 14 (Detalle)
            item.contenedor                                  // 15 (CONTENEDOR)
        ]);
    }

    tabladsp.rows.add(filas).draw(false);
    feather.replace();
    tabladsp.order([7, 'asc']).draw();

    // Actualización del panel informativo de embalaje
    if (auxtipoembalaje == "0") {
        $("#dsptipoembalaje").html("Cliente Sin INFO");
    } else if (auxtipoembalaje == "1") {
        $("#dsptipoembalaje").html("Contenedor");
    } else if (auxtipoembalaje == "2") {
        $("#dsptipoembalaje").html("Pallet");
    }

    // Dispara la sumarización total de la tabla
    calculototal();
}


function liquidarhonorarios() {
    $("#liquidarModal").modal("show");
}

/**
 * Procesa la lógica de negocio para pre-calcular y preparar los honorarios de una Orden de Trabajo (OT)
 * antes de su guardado en base de datos.
 *
 * Implementa la validación de tarifas y aplica reglas de negocio estrictas (como la "Excepción Frusan")
 * para determinar si el cobro debe realizarse por Contenedor o por Pallets, priorizando
 * siempre el Cierre de Negocio por sobre la declaración original del DUS.
 *
 * @function btnprocesarhonorarios
 * @returns {void} Llena las tablas visuales de procesamiento y actualiza variables globales para el guardado.
 */
function btnprocesarhonorarios() {
    let auxcli = sessionStorage.getItem('cliente');
    let indice = $("#indice").val();
    let swcontenedor = 0;

    let tabladsp = initDataTable("#tablaDetalleHonorarios", { order: [[7, "asc"]] });
    let tabladsp2 = initDataTableSimple("#tablaDetalleHonorarios2");

    // Única petición estructurada al controlador
    let matriz = ["obtdetalleConsolidado", "liquidacion", indice];
    let respuesta = callAjax(matriz, "app/ajax/liquidacion.ajax.php");

    if (!respuesta || respuesta.status === 404) return;

    tabladsp.clear().draw();
    tabladsp2.clear().draw();

    let filasTabladsp = [];
    let filasTabladsp2 = [];
    let tablaDatos = [];
    let indicedatos = 0;

    let claves = Object.keys(respuesta);

    // Capturamos el ot_id devuelto por obtdetalleConsolidado para guardarlo
    if (claves.length > 0) {
        let id_ot_real = respuesta[claves[0]].id_ot;
        let manifiesto = respuesta[claves[0]].manifiesto || "0";
        $("#indice_ot").val(id_ot_real);
        // Actualizamos el breadcrumb con el id de la OT correcta
        $("#bc_ot_enlace").attr("href", "instructivoembarque-" + id_ot_real + "a" + manifiesto);
        $("#bc_ot_texto").text(id_ot_real);
    }

    let auxtipoembalaje = "0";

    for (let i = 0; i < claves.length; i++) {
        let item = respuesta[claves[i]];

        // [SECURE DTO] Lectura directa desde el Backend (Fuente de la Verdad)
        let valorhonorarioitem = parseFloat(item.tarifa_oficial) || 0;
        let auxhonorarios = parseFloat(item.honorario_oficial) || 0;
        let auxagente = parseFloat(item.costo_oficial) || 0;

        let esFrusanProc = esClienteFrusan(item);
        let auxtipo = (item.tipocarga == "1" || esFrusanProc) ? "PALLETS" : "CONTENEDOR";

        $("#dsp-tarifa").val(valorhonorarioitem);
        auxtipoembalaje = item.tipoembalaje;

        let auxespecie = (item.especie && item.especie.toLowerCase() !== "seleccione") ? item.especie : "S/I";
        let ingresochck = (item.estado == "1") ? `<center><input type="checkbox" id="auxcheck${item.id}" value="valor" onchange="actenbd(${item.id})"></center>` : "";
        let btndetalle = (item.estado == "1") ? `<button class="btn btn-light btn-sm" type="button" onclick="verdatalle(${item.id})">Detalle</button>` : '<button class="btn btn-light btn-sm" type="button" disabled>PROCESADO</button>';

        if (item.nomcli === auxcli) {
            // Estructura limpia y mapeada de la fila
            let filaMeta = [
                ingresochck,                     // 0
                item.id,                         // 1
                item.dus,                        // 2
                item.guia,                       // 3
                item.broker,                     // 4
                auxtipo,                         // 5
                item.glosapuertoembarque51,      // 6
                item.referencia,                 // 7
                auxespecie,                      // 8
                valorhonorarioitem,              // 9 -> Tarifa Unidad
                parseFloat(item.cajas),          // 10
                parseFloat(item.pallets),        // 11
                auxagente,                       // 12
                auxhonorarios,                   // 13
                btndetalle,                      // 14
                item.contenedor                  // 15
            ];

            filasTabladsp.push(filaMeta);

            if (auxtipo === "CONTENEDOR") {
                swcontenedor = 1;
                let btndetalleContenedor = `<button class="btn btn-light btn-sm" type="button" onclick="verdatalleContenedor('${item.contenedor}')">Detalle</button>`;
                let resultadoR = buscarEnBidimensional(tablaDatos, item.contenedor);

                if (resultadoR.existe) {
                    tablaDatos[resultadoR.posiciones[0]][4] += parseFloat(item.cajas);
                    tablaDatos[resultadoR.posiciones[0]][5] += parseFloat(item.pallets);
                } else {
                    tablaDatos[indicedatos] = [
                        item.contenedor, item.dus, auxespecie, valorhonorarioitem,
                        parseFloat(item.cajas), parseFloat(item.pallets), auxagente, auxhonorarios, btndetalleContenedor
                    ];
                    indicedatos++;
                }
            }
        }
    }

    // Inyección de cabecera informativa
    if (claves.length > 0) {
        let first = respuesta[claves[0]];
        let auxdsp = "<span>OT: " + first.id_ot + " </span> | <span>Manifiesto:  " + first.manifiesto + ' </span> | <span id="puertosalida">Puerto Salida: ' + first.glosapuertoembarque51 + ' </span> | <span id="nombrenave">Nave: ' + first.nombrenave + " </span>";
        $("#dspinfo").html(auxdsp);
        $("#dspcliente").text(first.nomcli);
    }

    if (auxtipoembalaje == "0") {
        $("#dsptipoembalaje").html("Cliente Sin INFO");
    } else if (auxtipoembalaje == "1") {
        $("#dsptipoembalaje").html("Contenedor");
    } else if (auxtipoembalaje == "2") {
        $("#dsptipoembalaje").html("Pallet");
    }

    // Carga de contenedores si aplica
    if (swcontenedor === 1) {
        for (let i = 0; i < indicedatos; i++) {
            filasTabladsp2.push([
                `<center><input type="checkbox" id="auxcheck2${tablaDatos[i][0]}" value="valor" onchange="actenbdContainer('${tablaDatos[i][0]}')"></center>`,
                tablaDatos[i][0], // Contenedor
                tablaDatos[i][3], // Tarifa
                tablaDatos[i][4], // Total Cajas
                tablaDatos[i][5], // Total Pallets
                tablaDatos[i][6], // Total Agente
                tablaDatos[i][7], // Total Honorarios
                tablaDatos[i][8]  // Botón
            ]);
        }
        tabladsp2.rows.add(filasTabladsp2).draw(false);
    } else {
        $("#tablaDetalleHonorarios2").hide();
    }

    tabladsp.rows.add(filasTabladsp).draw(false);
    feather.replace();
    tabladsp.order([7, 'asc']).draw();
}

/**
 * Muestra un modal con el desglose interno de los ítems agrupados dentro de un contenedor específico.
 * Extrae las filas correspondientes desde la tabla principal en memoria, usando los índices correctos.
 *
 * @function verdatalleContenedor
 * @param {string} container - El identificador o sigla del contenedor a desglosar.
 * @returns {void} Rellena y despliega el modal #detalleModalContainer.
 */
function verdatalleContenedor(container) {
    $("#detalleModalContainer").modal("show");

    var table = $("#tablaDetalleHonorarios").DataTable();
    var table2 = $("#tablaDetalleHonorarios").DataTable();
    var totalFilas = table2.rows().count();
    auxtabla = "";
    for (var i = 0; i < totalFilas; i++) {
        var dataFila = table.row(i).data();

        if (container == dataFila[15]) {
            console.log("=>" + dataFila[1] + "-" + dataFila[15]);

            auxtabla =
                auxtabla +
                "<tr><td>" +
                dataFila[1] +
                "</td><td>" +
                dataFila[2] +
                "</td><td>" +
                dataFila[3] +
                "</td><td>" +
                dataFila[4] +
                "</td><td>" +
                dataFila[5] +
                "</td><td>" +
                dataFila[6] +
                "</td>";
            auxtabla =
                auxtabla +
                "<td>" +
                dataFila[7] +
                "</td><td>" +
                dataFila[8] +
                "</td><td>" +
                dataFila[9] +
                "</td><td>" +
                dataFila[10] +
                "</td><td>" +
                dataFila[11] +
                "</td><td>" +
                dataFila[12] +
                "</td><td>" +
                dataFila[13] +
                "</td></tr>";
        }
    }

    $("#tablaDetalleContainer").html(auxtabla);
}
/**
 * Marca o desmarca masivamente (checkbox) todos los ítems de liquidación que pertenecen
 * al mismo contenedor, y dispara la actualización matemática y visual para cada uno.
 * Usa los índices correctos para apuntar al ID de la fila.
 *
 * @function actenbdContainer
 * @param {string} container - El identificador del contenedor a seleccionar/deseleccionar.
 * @returns {void}
 */
function actenbdContainer(container) {
    console.log(container);

    var table = $("#tablaDetalleHonorarios").DataTable();
    var table2 = $("#tablaDetalleHonorarios").DataTable();
    var totalFilas = table2.rows().count();
    for (var i = 0; i < totalFilas; i++) {
        var dataFila = table.row(i).data();

        if (container == dataFila[15]) {
            console.log("=>" + dataFila[1] + "-" + dataFila[15]);

            auxnombre = "#auxcheck" + dataFila[1];
            if ($(auxnombre).prop("checked")) {
                $(auxnombre).prop("checked", false);
            } else {
                $(auxnombre).prop("checked", true);
            }

            actenbd(dataFila[1]);
        }
    }
}

/**
 * Selecciona o deselecciona masivamente todos los checkboxes de la tabla de honorarios,
 * disparando la actualización en cascada de los subtotales y totales.
 *
 * @function toggleSelectAllHonorarios
 * @param {HTMLInputElement} master - El checkbox master del encabezado.
 * @returns {void}
 */
function toggleSelectAllHonorarios(master) {
    let state = $(master).prop("checked");
    let table = $("#tablaDetalleHonorarios").DataTable();
    let totalFilas = table.rows().count();

    for (let i = 0; i < totalFilas; i++) {
        let dataFila = table.row(i).data();
        let id = dataFila[1];
        let auxcheck = "#auxcheck" + id;

        if ($(auxcheck).length && $(auxcheck).prop("checked") !== state) {
            $(auxcheck).prop("checked", state);
            actenbd(id);
        }
    }
}

/**
 * Se ejecuta al seleccionar/deseleccionar el checkbox de una liquidación en la tabla.
 * Recalcula en tiempo real los totales seleccionados y prepara el ID para
 * posteriores procesamientos y actualizaciones de base de datos.
 *
 * @function actenbd
 * @param {number|string} id - El ID de la fila en la tabla principal.
 * @returns {void} Actualiza visualmente los montos y totales inferiores.
 */
function actenbd(id) {
    let table = $("#tablaDetalleHonorarios").DataTable();
    let totalFilas = table.rows().count();

    for (let i = 0; i < totalFilas; i++) {
        let dataFila = table.row(i).data();

        if (id == dataFila[1]) { // El ID está en el índice 1 del array mapeado
            let auxnombre = "#auxcheck" + id;

            let cajas = parseInt(dataFila[10]) || 0;
            let pallets = parseInt(dataFila[11]) || 0;
            let agente = parseFloat(dataFila[12]) || 0;
            let honorarios = parseFloat(dataFila[13]) || 0;

            let currentCajas = parseInt($("#dsp-totalcajas").val()) || 0;
            let currentPallets = parseInt($("#dsp-totalpallets").val()) || 0;
            let currentAgente = parseFloat($("#dsp-totalagente").val()) || 0;
            let currentHonorarios = parseFloat($("#dsp-totalhonorarios").val()) || 0;

            if ($(auxnombre).prop("checked")) {
                $("#dsp-totalcajas").val(currentCajas + cajas);
                $("#dsp-totalpallets").val(currentPallets + pallets);
                $("#dsp-totalagente").val(currentAgente + agente);
                $("#dsp-totalhonorarios").val(currentHonorarios + honorarios);
                window.checkedLiquidacion = window.checkedLiquidacion || {};
                window.checkedLiquidacion[id] = true;
            } else {
                $("#dsp-totalcajas").val(currentCajas - cajas);
                $("#dsp-totalpallets").val(currentPallets - pallets);
                $("#dsp-totalagente").val(currentAgente - agente);
                $("#dsp-totalhonorarios").val(currentHonorarios - honorarios);
                window.checkedLiquidacion = window.checkedLiquidacion || {};
                window.checkedLiquidacion[id] = false;
            }

            let finalHonorarios = parseFloat($("#dsp-totalhonorarios").val()) || 0;
            $("#dsp-iva").val((finalHonorarios * 0.19).toFixed(2));
            $("#dsp-total").val((finalHonorarios * 1.19).toFixed(2));
            break;
        }
    }
}
function buscarEnBidimensional(arr, elemento) {
    const resultados = [];

    // Buscar en cada sub-arreglo en la posición [X][0]
    for (let x = 0; x < arr.length; x++) {
        if (arr[x][0] === elemento) {
            resultados.push(x); // Guardamos el índice X donde se encontró
        }
    }

    return {
        elemento: elemento,
        cantidad: resultados.length,
        posiciones: resultados,
        existe: resultados.length > 0,
    };
}

function verdatalle(id) {
    matriz = new Array(1);
    matriz[0] = "obtdetalleid";
    matriz[1] = "liquidacion";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/liquidacion.ajax.php");

    $("#dspdus").val(respuesta[0].dus);
    $("#dspcontenedor").val(respuesta[0].contenedor);

    console.log(respuesta);
    $("#detalleModal").modal("show");
}
function procesarhonorarios() {

    indice = $("#indice").val();
    factura = $("#dspfactura").val();
    dolar = $("#dspdolar").val();

    if (dolar == "") { dolar = "0"; }
    if (factura == "") { factura = "0"; }

    var table = $("#tablaDetalleHonorarios").DataTable();

    var table2 = $("#tablaDetalleHonorarios").DataTable();
    var totalFilas = table2.rows().count();

    sw = 0;
    for (var i = 0; i < totalFilas; i++) {
        var dataFilaAux = table.row(i).data();

        auxnombre = "#auxcheck" + dataFilaAux[1];
        let isChecked = window.checkedLiquidacion && window.checkedLiquidacion[dataFilaAux[1]];
        if (isChecked) {
            sw = 1;
            console.log("procesar =>" + dataFilaAux[1] + "-" + dataFilaAux[2]);
        }
    }

    if (sw == 1) {
        indice = $("#indice").val(); // Mantiene el ID de URL actual (declaracion)
        indice_ot = $("#indice_ot").val(); // Este es el ID de la OT real
        //liquidado tipo = 1 => liquidacion  tipo honorarios
        matriz = new Array(1);
        matriz[0] = "nuevoLiquidado";
        matriz[1] = "id";
        matriz[2] = indice_ot;
        matriz[3] = "tipo";
        matriz[4] = "1";
        matriz[5] = "factura";
        matriz[6] = factura;
        matriz[7] = "dolar";
        matriz[8] = dolar;

        respuesta = callAjax(matriz, "app/ajax/liquidacion.ajax.php");

        if (!respuesta || !respuesta[0] || !respuesta[0].id) {
            Swal.fire("Error", "No se pudo generar la liquidación base. Revisa los datos o contacta soporte.", "error");
            return;
        }

        liquidado = respuesta[0].id;

        for (var i = 0; i < totalFilas; i++) {
            var dataFila = table.row(i).data();

            auxnombre = "#auxcheck" + dataFila[1];
            let isChecked = window.checkedLiquidacion && window.checkedLiquidacion[dataFila[1]];
            if (isChecked) {
                matriz2 = new Array(1);
                matriz2[0] = "nuevoLiquidadoDetalle";
                matriz2[1] = "liquidado";
                matriz2[2] = liquidado;
                matriz2[3] = "item";
                matriz2[4] = dataFila[1];
                matriz2[5] = "dus";
                matriz2[6] = dataFila[2];
                matriz2[7] = "puertoembarque";
                matriz2[8] = dataFila[6];
                matriz2[9] = "referencia";
                matriz2[10] = dataFila[7];
                matriz2[11] = "especie";
                matriz2[12] = dataFila[8];
                matriz2[13] = "tarifa";
                matriz2[14] = dataFila[9];
                matriz2[15] = "cajas";
                matriz2[16] = dataFila[10];
                matriz2[17] = "pallets";
                matriz2[18] = dataFila[11];
                matriz2[19] = "honorario";
                matriz2[20] = dataFila[13];

                // alert("procesar " +  auxnombre);
                respuesta = callAjax(matriz2, "app/ajax/liquidacion.ajax.php");
            }
        }
        window.location = "liquidacionhonorarios-detalle-" + indice;
    }
}

function btnprocesarliquidacion() {
    indice = $("#indice").val();

    // obtener honorario  agente tipo especie/tipoembarque/agente

    let tabladsp = initDataTable("#tablaDetalleHonorarios");

    matriz2 = new Array(1);

    matriz = new Array(1);
    matriz[0] = "obtdetalle";
    matriz[1] = "liquidacion";
    matriz[2] = indice;

    respuesta = callAjax(matriz, "app/ajax/liquidacion.ajax.php");
    console.log(respuesta);
    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    let filas = [];
    auxstatus = "";

    auxtipoembalaje = "0";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        // obtener honorario agente
        matriz = new Array(1);
        matriz[0] = "obthonorario";
        matriz[1] = "dus";
        matriz[2] = respuesta[clave].dus;
        matriz[3] = "tipocarga";
        matriz[4] = respuesta[clave].tipocarga;

        respuesta2 = callAjax(matriz, "app/ajax/liquidacion.ajax.php");
        valorhonorario = respuesta2[0].precio;
        // alert("precio " + respuesta2[0].precio);

        // obtener honorario item

        matriz = new Array(1);
        matriz[0] = "obthonorarioitem";
        matriz[1] = "dus";
        matriz[2] = respuesta[clave].dus;
        matriz[3] = "puerto";
        matriz[4] = respuesta[clave].codigopuertoembarque;

        respuesta3 = callAjax(matriz, "app/ajax/liquidacion.ajax.php");

        let claves3 = Object.keys(respuesta3);
        auxpreciocontenedor = 0;
        auxpreciopallet = 0;
        for (let i = 0; i < claves3.length; i++) {
            let clave3 = claves3[i];
            textotipo = respuesta3[clave3].item;

            if (textotipo.includes("Contenedor")) {
                console.log("Contenedor =>" + respuesta3[clave3].preciocliente);
                auxpreciocontenedor = respuesta3[clave3].preciocliente;
            }

            if (textotipo.includes("Pallet")) {
                console.log("Pallet =>" + respuesta3[clave3].preciocliente);
                auxpreciopallet = respuesta3[clave3].preciocliente;
            }
        }

        if (respuesta[clave].tipocarga == "1") {
            valorhonorarioitem = auxpreciocontenedor;
        }
        if (respuesta[clave].tipocarga == "2") {
            valorhonorarioitem = auxpreciopallet;
        }

        console.log(respuesta3);

        $("#dsp-tarifa").val(valorhonorario + valorhonorarioitem);
        auxtipoembalaje = respuesta[clave].tipoembalaje;
        filas.push([
            respuesta[clave].id,
            respuesta[clave].dus,
            respuesta[clave].puertodeembarque,
            respuesta[clave].referenciaexportador,
            respuesta[clave].especie,
            valorhonorario + valorhonorarioitem,
            respuesta[clave].cajas,
            respuesta[clave].pallets,
            valorhonorario * respuesta[clave].pallets,
            valorhonorarioitem * respuesta[clave].pallets,
            '<center><input type="checkbox" id="auxcheck' +
            respuesta[clave].id +
            '"  value="valor" onchange="actenbd(' +
            respuesta[clave].id +
            ')"></center>',
        ]);
    }
    tabladsp.rows.add(filas).draw(false);
    feather.replace();

    if (auxtipoembalaje == "0") {
        $("#dsptipoembalaje").html("Cliente Sin INFO");
    }
    if (auxtipoembalaje == "1") {
        $("#dsptipoembalaje").html("Contenedor");
    }
    if (auxtipoembalaje == "2") {
        $("#dsptipoembalaje").html("Pallet");
    }
}

function calculototal() {
    console.log("voy a carga detalle");
    var table = $("#tablaDetalleHonorarios").DataTable();
    var totalFilas = table.rows().count();

    // Reset values first
    $("#dsp-totalcajas").val("0");
    $("#dsp-totalpallets").val("0");
    $("#dsp-totalagente").val("0");
    $("#dsp-totalhonorarios").val("0");
    $("#dsp-iva").val("0");
    $("#dsp-total").val("0");

    let totalCajas = 0;
    let totalPallets = 0;
    let totalAgente = 0;
    let totalHonorarios = 0;

    for (var i = 0; i < totalFilas; i++) {
        var dataFila = table.row(i).data();

        totalCajas += parseInt(dataFila[10]) || 0;
        totalPallets += parseInt(dataFila[11]) || 0;
        totalAgente += parseFloat(dataFila[12]) || 0;
        totalHonorarios += parseFloat(dataFila[13]) || 0;
    }

    $("#dsp-totalcajas").val(totalCajas);
    $("#dsp-totalpallets").val(totalPallets);
    $("#dsp-totalagente").val(totalAgente);
    $("#dsp-totalhonorarios").val(totalHonorarios);
    $("#dsp-iva").val((totalHonorarios * 0.19).toFixed(2));
    $("#dsp-total").val((totalHonorarios * 1.19).toFixed(2));
}
