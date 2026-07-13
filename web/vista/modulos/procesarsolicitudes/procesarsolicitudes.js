function procesar() {


    indice = $("#indice").val();




    var table = $("#tablaSolPagoDetalle").DataTable();

    var table2 = $("#tablaSolPagoDetalle").DataTable();
    var totalFilas = table2.rows().count();
    console.log("total filas " + totalFilas);
    sw = 0;
    total=0;
    for (var i = 0; i < totalFilas; i++) {
         var dataFilaAux = table.row(i).data();

        auxnombre = "#auxcheck" + dataFilaAux[1];
        console.log("nombre " + auxnombre);
        if ($(auxnombre).prop("checked")) {
            sw = 1;
            
            total = total + Number(dataFilaAux[6]);
        }
    }
     

    if (sw == "1") {

        matriz = new Array(1);
        matriz[0] = "nuevoNotas";
        matriz[1] = "id";
        matriz[2] = indice;
        matriz[3] = "total";
        matriz[4] = total;

        respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");


        let nota = respuesta[0].id;


        console.log("nota=> " + nota);
        for (var i = 0; i < totalFilas; i++) {
            var dataFila = table.row(i).data();

            auxnombre = "#auxcheck" + dataFila[1];



            if ($(auxnombre).prop("checked")) {
                matriz2 = new Array(1);
                matriz2[0] = "actDetalleSolicitud";
                matriz2[1] = "id";
                matriz2[2] = dataFila[1];
                matriz2[3] = "nota";
                matriz2[4] = nota;

                respuesta = callAjax(matriz2, "app/ajax/solicitudesdepago.ajax.php");
            }

        }

        indice = $("#indice").val();
        window.location = "procesarsolicitudes-detalle-" + indice;

    }
       
    /*
    if (sw=="1"){

             matriz = new Array(1);
             matriz[0] = "nuevoLiquidado";
             matriz[1] = "id";
             matriz[2] = indice;
             matriz[3] = "tipo";
             matriz[4] = "2";
             matriz[5] = "factura";
             matriz[6] = factura;
             matriz[7] = "dolar";
             matriz[8] = dolar;

             respuesta = callAjax(matriz, "app/ajax/liquidacion.ajax.php");

             liquidado = respuesta[0].id;
             
             for (var i = 0; i < totalFilas; i++) {
             var dataFila = table.row(i).data();

             auxnombre = "#auxcheck" + dataFila[1];
             if ($(auxnombre).prop("checked")) {
                 matriz2 = new Array(1);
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
                 matriz2[16] =  "1";
                 matriz2[17] = "pallets";
                 matriz2[18] = "1";

                 respuesta = callAjax(matriz2, "app/ajax/liquidacion.ajax.php");
             }
        }
            
                 indice = $("#indice").val();
                 window.location = "panelservicios-detalle-" + indice;
    }else{
        alert("no procesar");
    }

    */

}


function cargaSolicitudes() {

    let tabladsp = initDataTable("#tablaSolPagoIndex");
    matriz = new Array(1);
    matriz[0] = "obtsolicitudesdepago";
    respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");
    console.log(respuesta);
    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        //    detDepActualizar ='<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btndetNotas('+respuesta[clave].ot+',"'+respuesta[clave].cliente+'")"><i data-feather="edit"></i></button>';
        detDepActualizar = `<button class="btn btn-outline-blue btn-xs ms-1 text-uppercase" 
                                        type="button" 
                                        onclick="btndetNotas(${respuesta[clave].ot}, '${respuesta[clave].cliente}')">
                                       Editar
                                    </button>`;
        if (respuesta[clave].cantidad > 0) {
            let estadoBadge = '';
            if (parseInt(respuesta[clave].pendientes) > 0) {
                estadoBadge = '<span class="badge bg-danger text-uppercase">PENDIENTE</span>';
            } else {
                estadoBadge = '<span class="badge bg-success text-uppercase">PROCESADO</span>';
            }

            tabladsp.row
                .add([
                    respuesta[clave].ot,
                    respuesta[clave].motonave,
                    respuesta[clave].cliente,
                    respuesta[clave].broker,
                    respuesta[clave].puerto,
                    respuesta[clave].cantidad,
                    estadoBadge,
                    detDepActualizar,
                ])
                .draw(false);
        }

    }
    feather.replace();

}

function btndetNotas(id, cliente) {

    localStorage.setItem('clienteActual', cliente);
    window.location = "procesarsolicitudes-detalle-" + id;

}

function cargasolicitudesdepagodetalle() {

    indice = $("#indice").val();
    let clienteGuardado = localStorage.getItem('clienteActual');
    let tabladsp = initDataTableSimple("#tablaSolPagoDetalle");
    matriz = new Array(1);
    matriz[0] = "obtsolicitidesdetalle";
    matriz[1] = "id";
    matriz[2] = indice;
    respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");

    if (respuesta == "SN") { return; }

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    auxcont = 0;
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        auxestado = "EN PROCESO";

        let isNoNota = !respuesta[clave].notadecobro || respuesta[clave].notadecobro == "0" || respuesta[clave].notadecobro == 0;

        if (isNoNota) {
            ingresochck = '<center><input type="checkbox" id="auxcheck' + respuesta[clave].id + '"  value="valor" onchange="actenbd(' + respuesta[clave].id + ')"></center>';
        } else {
            ingresochck = '';
        }


        // detDepActualizar ='<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActSolicitudpago('+respuesta[clave].id+')"><i data-feather="edit"></i></button>';

        let cliG = (clienteGuardado || "").trim().toLowerCase();
        let cliR = (respuesta[clave].cliente || "").trim().toLowerCase();

        console.log("Fila " + i + " | id: " + respuesta[clave].id + " | clienteGuardado: '" + cliG + "' | clienteAPI: '" + cliR + "' | notadecobro: " + respuesta[clave].notadecobro + " | isNoNota: " + isNoNota + " | estado: " + respuesta[clave].estado);

        if (cliG === cliR) {

            if (respuesta[clave].estado == "4") {

                if (isNoNota) { auxcont = auxcont + 1; }

                tabladsp.row
                    .add([
                        ingresochck,
                        respuesta[clave].id,
                        respuesta[clave].ot,
                        respuesta[clave].cliente,
                        respuesta[clave].bookingfinal,
                        respuesta[clave].cantidad,
                        respuesta[clave].monto,
                    ])
                    .draw(false);
            }

        }


    }
    console.log("cont =>" + auxcont + "<=");
    if (auxcont == 0) {
        $("#btnprocesar").prop('disabled', true);

    }
    feather.replace();

}

function actenbd(id) {
    console.log("actenbd called with id:", id);
}