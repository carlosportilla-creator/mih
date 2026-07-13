function btnDetalleLiq(id) {

    window.location = "liquidacion-detalle-" + id;
}

function btnDetalleLiServicios(id) {

    window.location = "liquidacion-honorariosdetalle-" + id;
}

/**
 * Carga el listado general de liquidaciones finales desde el servidor y las dibuja en la tabla.
 * Implementa optimización de pintado mediante inserción en bloque para DataTables.
 *
 * @param {string} tablaId - El ID o clase css de la tabla (ej. '#tablaListaLiquidacionesServicios')
 * @return void
 */
function cargaLiquidacion(tablaId) {
    let selector = tablaId || "#tablaListaLiquidacionesGeneral";
    // Inicializa la tabla DataTable, destruyendo cualquier instancia existente
    let tabladsp = initDataTable(selector);

    // Crea el arreglo de parámetros para la llamada AJAX
    let matriz = ["obtliquidacionfinal"];

    // Realiza la petición AJAX para obtener los datos de liquidación
    let respuesta = callAjax(matriz, "app/ajax/liquidacion.ajax.php");

    // Valida la correcta recepción de la data
    if (respuesta && respuesta.status !== undefined) {
        console.log("No existen registros de liquidación");
        return;
    }

    // Obtiene las claves de los datos recibidos
    let claves = Object.keys(respuesta);

    // Limpia la tabla antes de inyectar nuevos datos
    tabladsp.clear().draw();

    let filas = [];

    // Itera sobre la colección y estructura las filas para el DataTable
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];
        let rowData = respuesta[clave];

        // Estructura el botón para editar el detalle de la liquidación
        let detDepActualizar = `<button class="btn btn-outline-success btn-xs" type="button" onclick="btnDetalleLiq(${rowData.declaracion})">EDITAR</button>`;

        // Añade la fila al lote de inserción
        filas.push([
            rowData.id,
            rowData.nombrecliente,
            rowData.nombrenave,
            rowData.nombrepuerto,
            detDepActualizar,
        ]);
    }

    // Dibuja todas las filas en un solo evento para evitar cuellos de botella en el DOM
    tabladsp.rows.add(filas).draw(false);

    // Renderiza la iconografía necesaria
    feather.replace();
}

function cargaLiquidacionServicios(tablaId) {
    let selector = tablaId || "#tablaListaLiquidacionesHonorarios";
    let tabladsp = initDataTable(selector);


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
    auxstatus = "";

    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepActualizar = '<button class="btn btn-outline-success btn-xs" type="button" onclick="btnActControlembarque(' + respuesta[clave].id + ')">EDITAR</button>';

        // Verifica si se deben mostrar los botones de acción (puede personalizarse según las necesidades)
        auxDspBorrar = "1";
        auxDspActualizar = "1";
        auxDspLeer = "1";

        if (auxDspBorrar == "1") {
            detDepBorrar = ' <button class="btn btn-outline-success btn-xs" type="button" onclick="btnEliControlembarque(' + respuesta[clave].id + ')">ELIMINAR</button>';
        } else {
            detDepBorrar = "";
        }

        if (auxDspLeer == "1") {
            detDepLeer = '<button class="btn btn-outline-success btn-xs" type="button" onclick="btnVerBanco(' + respuesta[clave].id + ')">VER</button>';
        } else {
            detDepLeer = "";
        }

        detDepActualizar = '<button class="btn btn-outline-success btn-xs" type="button" onclick="btnDetalleLiServicios(' + respuesta[clave].declaracion + ')">EDITAR</button>';
        detDepLeer = "";

        // Añade la fila a la tabla si el despacho aduanero es válido
        //  if ( respuesta[clave].aduanadespacho != "" &&  respuesta[clave].aduanadespacho != "undefined" ) {
        tabladsp.row
            .add([
                respuesta[clave].id,
                respuesta[clave].nombrecliente,
                respuesta[clave].nombrenave,
                respuesta[clave].nombrepuerto,
                detDepActualizar,
            ])
            .draw(false);
    }

    // Reemplaza los íconos con Feather Icons (si los estás utilizando)
    feather.replace();

}
/**
 * Despliega el detalle de la liquidación de servicios consumiendo el DTO oficial.
 * Mapea la tarifa plana de la solicitud sin aplicar matemática de pallets/cajas.
 */
function dspdetalle() {
    let indice = $("#indice").val();
    let tabladsp = initDataTableSimple("#tablaDetalleHonorarios", { order: [[1, "asc"]] });

    let matriz = new Array(1);
    matriz[0] = "obtdetallefinal2"; // Esto mapea a obtliquidacionfinal -> obtliquidacionfinalservicios
    matriz[1] = "liquidacion";
    matriz[2] = indice;

    let respuesta = callAjax(matriz, "app/ajax/liquidacion.ajax.php");
    console.log(respuesta);
    
    tabladsp.clear().draw();

    if (!respuesta || respuesta.status !== undefined) {
        console.log("No hay detalle de servicios");
        return;
    }

    let claves = Object.keys(respuesta);
    
    for (let i = 0; i < claves.length; i++) {
        let row = respuesta[claves[i]];
        let tarifaOficial = parseFloat(row.monto) || 0; // Monto plano, es 0 si no es facturable

        tabladsp.row.add([
            row.idliquidado,
            row.factura || "N/A", // Reemplaza DUS
            row.motonave || "N/A", // Reemplaza Puerto
            row.referencia || "N/A",
            row.item || "Servicio", // Especie -> Nombre del servicio
            tarifaOficial, // Tarifa
            0, // Cajas (N/A)
            0, // Pallets (N/A)
            0, // Agente (N/A)
            tarifaOficial, // Honorarios (Tarifa plana)
            '<center><input type="checkbox" id="auxcheck' + row.idliquidado + '" value="valor" onchange="actenbd(' + row.idliquidado + ')"></center>'
        ]).draw(false);
    }
    
    feather.replace();
    calculototal();
}


function btnprocesarservicios() {
    dspdetalle(); // Simplemente recargar
}


/**
 * Procesa los servicios seleccionados guardando su tarifa plana en la liquidación final.
 */
function procesarservicios() {
    let indice = $("#indice").val();
    let table = $('#tablaDetalleHonorarios').DataTable();
    let totalFilas = table.rows().count();
    let sw = 0;

    for (let i = 0; i < totalFilas; i++) {
        let dataFila = table.row(i).data();
        let idFila = dataFila[0];
        if (window.checkedLiquidacion && window.checkedLiquidacion[idFila]) {
            sw = 1;
            break;
        }
    }

    if (sw == 1) {
        let matriz = new Array(1);
        matriz[0] = "nuevoLiquidado";
        matriz[1] = "id";
        matriz[2] = indice;

        let respuesta = callAjax(matriz, "app/ajax/liquidacion.ajax.php");
        let liquidado = respuesta[0].id;

        for (let i = 0; i < totalFilas; i++) {
            let dataFila = table.row(i).data();
            let idFila = dataFila[0];
            
            if (window.checkedLiquidacion && window.checkedLiquidacion[idFila]) {
                let matriz2 = new Array(1);
                matriz2[0] = "nuevoLiquidadoDetalle";
                matriz2[1] = "liquidado";
                matriz2[2] = liquidado;
                matriz2[3] = "item";
                matriz2[4] = idFila;
                matriz2[5] = "dus";
                matriz2[6] = dataFila[1]; // Factura
                matriz2[7] = "puertoembarque";
                matriz2[8] = dataFila[2]; // Motonave
                matriz2[9] = "referencia";
                matriz2[10] = dataFila[3]; // Referencia
                matriz2[11] = "especie";
                matriz2[12] = dataFila[4]; // Item de Servicio
                matriz2[13] = "tarifa";
                matriz2[14] = dataFila[5]; // Tarifa plana
                matriz2[15] = "cajas";
                matriz2[16] = 0;
                matriz2[17] = "pallets";
                matriz2[18] = 0;

                callAjax(matriz2, "app/ajax/liquidacion.ajax.php");
            }
        }
        window.location = "liquidacion-honorariosdetalle-" + indice;
    }
}


function btnprocesarliquidacion() {
    dspdetalle(); // Simplemente recargar
}


/**
 * Registra o quita la selección de un servicio en memoria y recalcula los totales de la UI.
 * @param {number} id - Identificador de la fila o liquidación
 */
function actenbd(id) {
    let table = $('#tablaDetalleHonorarios').DataTable();
    let totalFilas = table.rows().count();
    
    let auxnombre = "#auxcheck" + id;
    let isChecked = $(auxnombre).prop("checked");
    
    window.checkedLiquidacion = window.checkedLiquidacion || {};
    window.checkedLiquidacion[id] = isChecked;

    recalcularTotalesUI();
}


/**
 * Disparador heredado para el cálculo de totales en la UI.
 */
function calculototal() {
    recalcularTotalesUI();
}

/**
 * Recalcula y actualiza los totales visibles en la UI basándose en las filas seleccionadas.
 * Suma las tarifas planas de los servicios marcados.
 */
function recalcularTotalesUI() {
    let table = $('#tablaDetalleHonorarios').DataTable();
    let totalFilas = table.rows().count();
    
    let totalCajas = 0;
    let totalPallets = 0;
    let totalAgente = 0;
    let totalHonorarios = 0;

    for (let i = 0; i < totalFilas; i++) {
        let dataFila = table.row(i).data();
        let idFila = dataFila[0];
        
        let isChecked = window.checkedLiquidacion && window.checkedLiquidacion[idFila];
        // En calculototal() original, se suman todos al inicio? O solo los checked?
        // Asumimos que la lógica debe sumar solo lo que está seleccionado (checked).
        // Si no existe checkedLiquidacion, lo inicializamos chequeado por defecto o asumimos que todo se suma?
        // En el flujo, los checkbox empiezan deseleccionados, así que sumamos solo checked.
        
        // Wait, en la UI original los checkboxes no se inicializan checked, 
        // pero calculototal() inicial sumaba (mal) los primeros 2. 
        // Sumaremos todos los que estén chequeados.
        if (isChecked || Object.keys(window.checkedLiquidacion || {}).length === 0) {
            // Si es la carga inicial (nada seleccionado), sumamos todo para mostrar el total disponible
            totalCajas += parseInt(dataFila[6]) || 0;
            totalPallets += parseInt(dataFila[7]) || 0;
            totalAgente += parseInt(dataFila[8]) || 0;
            totalHonorarios += parseInt(dataFila[9]) || 0;
        } else if (isChecked) {
            totalCajas += parseInt(dataFila[6]) || 0;
            totalPallets += parseInt(dataFila[7]) || 0;
            totalAgente += parseInt(dataFila[8]) || 0;
            totalHonorarios += parseInt(dataFila[9]) || 0;
        }
    }

    $("#dsp-totalcajas").val(totalCajas);
    $("#dsp-totalpallets").val(totalPallets);
    $("#dsp-totalagente").val(totalAgente);
    $("#dsp-totalhonorarios").val(totalHonorarios);

    let iva = totalHonorarios * 0.19;
    $("#dsp-iva").val(Math.round(iva));
    $("#dsp-total").val(Math.round(totalHonorarios + iva));
}


