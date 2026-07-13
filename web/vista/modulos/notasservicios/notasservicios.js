

 function cargaNotasservicios(){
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
    auxstatus = "";

    // Itera sobre cada clave de la respuesta
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepActualizar = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActControlembarque(' + respuesta[clave].id +     ')"><i class="mdi mdi-grease-pencil"></i></button>';

        // Verifica si se deben mostrar los botones de acción (puede personalizarse según las necesidades)
        auxDspBorrar = "1";
        auxDspActualizar = "1";
        auxDspLeer = "1";

        if (auxDspBorrar == "1") {
            detDepBorrar =' <button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliControlembarque(' +respuesta[clave].id +')"><i data-feather="trash-2"></i></button>';
        } else {
            detDepBorrar = "";
        }

        if (auxDspLeer == "1") {
            detDepLeer = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerBanco(' + respuesta[clave].id + ')"><i data-feather="clipboard"></i> </button>';
        } else {
            detDepLeer = "";
        }

        detDepActualizar = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnDetalleNota('+respuesta[clave].declaracion +')"><i data-feather="edit"></i></button>';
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

function btnDetalleNota(id) {
    window.location = "notasservicios-detalle-" + id;
}

 function cargaServiciosDetalle(){

     $("#auxtotal").val("0");
     indice = $("#indice").val();
  
     matriz = new Array(1);
     matriz[0] = "obtDetalle";
     matriz[1] = "indice";
     matriz[2] = indice;
    
     respuesta = callAjax(matriz, "app/ajax/notasservicios.ajax.php");
     
      let tabladsp = initDataTable("#table_servicios");
      let claves = Object.keys(respuesta);
      tabladsp.clear().draw();
      auxstatus = "";
      auxnave="";
      auxpuerto="";
      auxmanifiesto ="";
      for (let i = 0; i < claves.length; i++) {
            let clave = claves[i];
             auxnave =respuesta[clave].nave;
             auxpuerto =respuesta[clave].puertodeembarque;
             auxmanifiesto = respuesta[clave].manifiesto;
             if(respuesta[clave].nota=="0"){
                  auxdesp = '<center><input type="checkbox" id="auxcheck' + respuesta[clave].id + '"  value="valor" onchange="actenbd('+respuesta[clave].id+')"></center>';  
             }else{
                   auxdesp = '<center><input type="checkbox" id="auxcheck' + respuesta[clave].id + '"  value="valor" onchange="actenbd('+respuesta[clave].id+')" disabled></center>';  
             }       
             tabladsp.row
                .add([
                    auxdesp,
                    respuesta[clave].id ,
                    respuesta[clave].nombreitem,
                    respuesta[clave].nombrecategoria,
                    respuesta[clave].nombresubcategoria,
                    respuesta[clave].precio,
                 ])
                .draw(false);
      }
      feather.replace();
      auxdsp = '<span>OT: '+indice+' </span> | <span>Manifiesto: '+auxmanifiesto+'  </span> | <span id="puertosalida">Puerto Salida: '+auxpuerto+' </span> | <span id="nombrenave">Nave: '+auxnave+' </span>';
     
      $("#dspinfo").html(auxdsp);

}

 function actenbd(id) {
    var table  = $("#table_servicios").DataTable();
    var table2 = $("#table_servicios").DataTable();
    var totalFilas = table2.rows().count();
   
    auxtotal = $("#auxtotal").val();
    for (var i = 0; i < totalFilas; i++) {
        var dataFila = table.row(i).data();
      
        if (id == dataFila[1]) {
            auxnombre = "#auxcheck" + id;
            if ($(auxnombre).prop("checked")) {
                auxtotal = parseInt(auxtotal) + parseInt(dataFila[5]);
               
            } else {
                auxtotal = parseInt(auxtotal) - parseInt(dataFila[5]);
               
            }

             $("#auxtotal").val(auxtotal);

             $("#dsp-total").val(auxtotal);

        }
    }
}

function btnprocesarnota(){
       
     indice = $("#indice").val();
     auxtotal = $("#auxtotal").val();
     
     var table  = $("#table_servicios").DataTable();
     var table2 = $("#table_servicios").DataTable();
     var totalFilas = table2.rows().count();

     sw = 0;
     for (var i = 0; i < totalFilas; i++) {

        var dataFilaAux = table.row(i).data();

        auxnombre = "#auxcheck" + dataFilaAux[1];
        console.log(auxnombre);
        if ($(auxnombre).prop("checked")) {
            sw = 1;
            console.log("procesar =>" + dataFilaAux[0] + "-" + dataFilaAux[1]);
        }
     }

     if (sw == 1) {
                //CREAR NOTA DE COBRO
                 matriz = new Array(1);
                 matriz[0] = "nuevoNotacobro";
                 matriz[1] = "ot";
                 matriz[2] = indice;
                 matriz[3] = "total";
                 matriz[4] = auxtotal;
                 respuesta = callAjax(matriz, "app/ajax/notasservicios.ajax.php");

                 idnota = respuesta[0].id;

                 for (var i = 0; i < totalFilas; i++) {

                     var dataFila = table.row(i).data();
                     auxnombre = "#auxcheck" + dataFila[1];
                     if ($(auxnombre).prop("checked")) {

                        console.log("id => " + dataFila[1] );

                         matriz2 = new Array(1);
                         matriz2[0] = "actservicio";
                         matriz2[1] = "id";
                         matriz2[2] = dataFila[1];
                         matriz2[3] = "nota";
                         matriz2[4] = idnota;

                         respuesta = callAjax(matriz2, "app/ajax/notasservicios.ajax.php");

                     }

                 }

                  window.location = "notasservicios-detalle-" + indice;
                 
                /*
               
               

                for (var i = 0; i < totalFilas; i++) {
                    var dataFila = table.row(i).data();

                    auxnombre = "#auxcheck" + dataFila[0];
                    if ($(auxnombre).prop("checked")) {
                        matriz2 = new Array(1);
                        matriz2[0] = "nuevoLiquidadoDetalle";
                        matriz2[1] = "liquidado";
                        matriz2[2] = liquidado;
                        matriz2[3] = "item";
                        matriz2[4] = dataFila[0];
                        matriz2[5] = "dus";
                        matriz2[6] = dataFila[1];
                        matriz2[7] = "puertoembarque";
                        matriz2[8] = dataFila[5];
                        matriz2[9] = "referencia";
                        matriz2[10] = dataFila[6];
                        matriz2[11] = "especie";
                        matriz2[12] = dataFila[7];
                        matriz2[13] = "tarifa";
                        matriz2[14] = dataFila[8];
                        matriz2[15] = "cajas";
                        matriz2[16] = dataFila[9];
                        matriz2[17] = "pallets";
                        matriz2[18] = dataFila[10];

                        // alert("procesar " +  auxnombre);
                        respuesta = callAjax(matriz2, "app/ajax/liquidacion.ajax.php");
                    }
                }
                window.location = "liquidacionhonorarios-detalle-" + indice;
                */
    }

}