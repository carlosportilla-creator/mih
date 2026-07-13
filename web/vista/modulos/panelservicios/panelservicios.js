/**
 * Carga las cabeceras de las solicitudes de servicio en el panel principal.
 * 
 * @api
 * @return {void}
 */
function cargaSolicitudes() {

    const tabladsp = initDataTable("#tablaPanelServicios");
    const matriz = new Array(1);
    matriz[0] = "obtpanelservicios";
    const respuesta = callAjax(matriz, "app/ajax/panelservicios.ajax.php");

    const claves = Object.keys(respuesta);
    tabladsp.clear();

    const rowsToAdd = [];
    for (let i = 0; i < claves.length; i++) {
        const item = respuesta[claves[i]];
        const detDepActualizar = '<button class="btn btn-blue btn-xs" type="button" onclick="btndetSolicitud(' + item.ot + ',' + item.id_cliente + ')">EDITAR</button>';

        rowsToAdd.push([
            item.ot,
            item.cliente,
            item.motonave,
            item.cantidad,
            detDepActualizar,
        ]);
    }

    tabladsp.rows.add(rowsToAdd).draw();
    feather.replace();
}

/**
 * Redirige al detalle de una solicitud de servicio específica.
 * 
 * @param {number|string} ot - Número de Orden de Trabajo.
 * @param {number|string} cliente - ID del cliente.
 * @return {void}
 */
function btndetSolicitud(ot, cliente) {


    window.location = "panelservicios-detalle-" + ot + "c" + cliente;
}

/**
 * Carga el detalle de una solicitud de servicio para una OT y cliente específicos.
 * 
 * @api
 * @return {void}
 */
function cargasolicitudesdetalle() {
    const indice = $("#indice").val();
    const numeros = indice.split('c');
    const ot = numeros[0];
    const cliente = numeros[1];
    $("#ot").val(ot);
    $("#cliente").val(cliente);

    const tabladsp = initDataTableSimple("#tablaPanelServiciosDetalle", { order: [[1, "desc"]] });
    const matriz = new Array(1);
    matriz[0] = "obtsolicitudesservicio";
    matriz[1] = "ot";
    matriz[2] = ot;
    matriz[3] = "cliente";
    matriz[4] = cliente;
    const respuesta = callAjax(matriz, "app/ajax/panelservicios.ajax.php");

    console.log(respuesta);

    if (respuesta == "SN") { return; }

    const claves = Object.keys(respuesta);
    tabladsp.clear();
    let auxcontador = 0;

    const rowsToAdd = [];
    for (let i = 0; i < claves.length; i++) {
        const item = respuesta[claves[i]];

        const detDepActualizar = '<button class="btn btn-blue btn-xs" type="button" onclick="btnActSolicitud(' + item.id + ')">EDITAR</button>';
        const auxfac = item.monto == "0" ? "NO FACTURABLE" : "FACTURABLE";

        let ingresochck = "";
        if (item.estado == "1") {
            ingresochck = '<center><input type="checkbox" id="auxcheck' + item.id + '"  value="valor" onchange="actenbd(' + item.id + ')"></center>';
            auxcontador++;
        } else {
            ingresochck = '<center><input type="checkbox" checked disabled></center>';
        }

        rowsToAdd.push([
            ingresochck,
            item.id,
            item.ot,
            item.instructivo,
            item.cliente,
            item.motonave,
            item.nombreitem,
            item.monto,
            auxfac,
            detDepActualizar,
        ]);
    }

    tabladsp.rows.add(rowsToAdd).draw();
    feather.replace();

    if (auxcontador == 0) {
        $('#btnprocesar').prop('disabled', true);
    }
}

/**
 * Despliega el modal de confirmación para liquidar servicios.
 * 
 * @api
 * @return {void}
 */
function procesar() {

    $("#liquidarModal").modal("show");

}

/**
 * Procesa la liquidación masiva de servicios seleccionados.
 * Genera la cabecera del liquidado y sus respectivos detalles.
 * 
 * @api
 * @return {void}
 */
function procesarservicios() {

    console.log("en proc");

    const indice = $("#ot").val();
    const factura = $("#dspfactura").val() || "0";
    const dolar = $("#dspdolar").val() || "0";

    const table = $("#tablaPanelServiciosDetalle").DataTable();
    const totalFilas = table.rows().count();

    const checkedRows = [];
    for (let i = 0; i < totalFilas; i++) {
        const dataFilaAux = table.row(i).data();
        if ($("#auxcheck" + dataFilaAux[1]).prop("checked")) {
            checkedRows.push(dataFilaAux);
            console.log("procesar =>" + dataFilaAux[1] + "-" + dataFilaAux[2]);
        }
    }

    if (checkedRows.length > 0) {

        const matriz = new Array(1);
        matriz[0] = "nuevoLiquidado";
        matriz[1] = "id";
        matriz[2] = indice;
        matriz[3] = "tipo";
        matriz[4] = "2";
        matriz[5] = "factura";
        matriz[6] = factura;
        matriz[7] = "dolar";
        matriz[8] = dolar;

        const respuesta = callAjax(matriz, "app/ajax/liquidacion.ajax.php");
        const liquidado = respuesta[0].id;

        for (let i = 0; i < checkedRows.length; i++) {
            const dataFila = checkedRows[i];

            const matriz2 = new Array(1);
            matriz2[0] = "nuevoLiquidadoDetalle";
            matriz2[1] = "liquidado";
            matriz2[2] = liquidado;
            matriz2[3] = "item";
            matriz2[4] = dataFila[1];
            matriz2[5] = "dus";
            matriz2[6] = "1";
            matriz2[7] = "puertoembarque";
            matriz2[8] = "1";
            matriz2[9] = "referencia";
            matriz2[10] = "1";
            matriz2[11] = "especie";
            matriz2[12] = "1";
            matriz2[13] = "tarifa";
            matriz2[14] = "1";
            matriz2[15] = "cajas";
            matriz2[16] = "1";
            matriz2[17] = "pallets";
            matriz2[18] = "1";

            callAjax(matriz2, "app/ajax/liquidacion.ajax.php");
        }

        const idx = $("#indice").val();
        window.location = "panelservicios-detalle-" + idx;
    } else {
        alert("no procesar");
    }
}