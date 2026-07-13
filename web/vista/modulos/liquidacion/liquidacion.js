function btnDetalleLiq(id) {
    window.location = "liquidacion-detalle-" + id;
}

function btnDetalleLiHonorarios(id) {
    window.location = "liquidacionhonorarios-detalle-" + id;
}

function procesarMemo() {

    tabladsp = initDataTable("#tablaDetalleLiquidacion", { pageLength: 25 });

    // Al no recibir parámetros, la función busca 'tabladsp' en el alcance (scope) superior
    const seleccionados = [];
    const clientesUnicos = new Set();

    // 1. Obtenemos todas las filas (<tr>) usando directamente la variable 'tabladsp'
    const filas = tabladsp.rows().nodes().toArray();

    // 2. Recorremos cada fila con un forEach nativo
    filas.forEach(tr => {
        const checkbox = tr.querySelector('.checkExport');

        // Verificamos si el checkbox está seleccionado
        if (checkbox && checkbox.checked) {
            const id = checkbox.value;

            // Obtenemos los datos originales de la fila
            const datosFila = tabladsp.row(tr).data();
            const cliente = datosFila[5]; // El cliente está en la posición 5

            // Guardamos la relación de ID y Cliente
            seleccionados.push({
                id: id,
                cliente: cliente
            });

            // Agregamos el cliente al Set para evitar duplicados
            if (cliente) {
                clientesUnicos.add(cliente);
            }
        }
    });
    console.log(seleccionados);
    console.log(clientesUnicos.size);
    console.log(clientesUnicos);

    if (clientesUnicos.size == 0) { alert("Debe seleccionar al menos un cliente parae generar memo"); }
    if (clientesUnicos.size > 1) {
        alert("Solo puede generar memo para un cliente a la vez");
    } else {
        //continua proceso MEMO
        console.log(" Voy por codigo memo con => " + clientesUnicos.values().next().value);

        //registro meno
        matriz = new Array(1);
        matriz[0] = "nuevomemo";
        matriz[1] = "cliente";
        matriz[2] = clientesUnicos.values().next().value;
        respuesta = callAjax(matriz, "app/ajax/memo.ajax.php");
        idmemo = respuesta[0].id;
        console.log("id memo =>" + idmemo);

        // registro detalle meno
        seleccionados.forEach((item, index) => {
            console.log(`Fila Seleccionada N° ${index + 1}:`);
            console.log(`   • ID del Checkbox: ${item.id}`);
            console.log(`   • Nombre Cliente : ${item.cliente}`);
            console.log(`   • Memo : ${idmemo}`);
            console.log('-----------------------------------------');

            matriz = new Array(1);
            matriz[0] = "registrarmemo";
            matriz[1] = "id";
            matriz[2] = item.id;
            matriz[3] = "memo";
            matriz[4] = idmemo;

            respuesta = callAjax(matriz, "app/ajax/liquidacion.ajax.php");
        });
    }
}

function cargaLiquidacion() {
    let fechaInicio = $("#fechaInicio").val();
    let fechaFin = $("#fechaFin").val();

    if (!fechaInicio || !fechaFin) {
        const hoy = new Date();
        const haceTresMeses = new Date(hoy);
        haceTresMeses.setMonth(hoy.getMonth() - 3);

        const añoIni = haceTresMeses.getFullYear();
        const mesIni = String(haceTresMeses.getMonth() + 1).padStart(2, "0");
        const diaIni = String(haceTresMeses.getDate()).padStart(2, "0");

        const añoFin = hoy.getFullYear();
        const mesFin = String(hoy.getMonth() + 1).padStart(2, "0");
        const diaFin = String(hoy.getDate()).padStart(2, "0");

        fechaInicio = `${añoIni}-${mesIni}-${diaIni}`;
        fechaFin = `${añoFin}-${mesFin}-${diaFin}`;

        $("#fechaInicio").val(fechaInicio);
        $("#fechaFin").val(fechaFin);
    }

    // Inicializa la tabla DataTable, destruyendo cualquier instancia existente
    let tabladsp = initDataTable("#tablaDetalleLiquidacion", { pageLength: 25 });

    // Crea la matriz de datos para la llamada AJAX
    let matriz = new Array(5);
    matriz[0] = "obtliquidado";
    matriz[1] = "fecha_inicio";
    matriz[2] = fechaInicio;
    matriz[3] = "fecha_fin";
    matriz[4] = fechaFin;

    // Realiza la llamada AJAX para obtener los datos de control de embarque
    respuesta = callAjax(matriz, "app/ajax/liquidacion.ajax.php");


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

        if (typeof respuesta[clave] !== 'object' || respuesta[clave] === null || !respuesta[clave].id) continue;

        detDepActualizar = '<button class="btn btn-blue btn-xs text-uppercase" type="button" onclick="btnDetalleLiq(' + respuesta[clave].id + ')">Editar</button>';

        if (respuesta[clave].factura == "0") {
            auxfactura = "S/I";
        } else {
            auxfactura = respuesta[clave].factura;
        }
        let auxtipo = "S/I";
        if (respuesta[clave].tipo == "1") {
            auxtipo = "HONORARIOS";
        }
        if (respuesta[clave].tipo == "2") {
            auxtipo = "SERVICIOS";
        }
        if (respuesta[clave].tipo == "0") {
            auxtipo = "S/I";
        }
        //VALIDANDO LA EXISTENCIA DE MEMO
        if (Number(respuesta[clave].memo) > 0) {
            auxinput = '<input type="checkbox" class="checkExport form-check-input" checked disabled style="filter: grayscale(1); opacity: 0.6; cursor: not-allowed;" value="' + respuesta[clave].id + '" title="Procesado (Memo: ' + respuesta[clave].memo + ')">';
        } else {
            auxinput = '<input type="checkbox" class="checkExport form-check-input" value="' + respuesta[clave].id + '">';
        }

        tabladsp.row
            .add([
                auxinput,
                respuesta[clave].ot,
                auxfactura,
                auxtipo,
                respuesta[clave].nombrenave,
                respuesta[clave].cliente,
                respuesta[clave].fecha,
                detDepActualizar,
            ])
            .draw(false);
    }

    // Reemplaza los íconos con Feather Icons (si los estás utilizando)
    feather.replace();

    //REGISTROS PARA SERVICIOS

    let matriz2 = new Array(5);
    matriz2[0] = "obtliquidado2";
    matriz2[1] = "fecha_inicio";
    matriz2[2] = fechaInicio;
    matriz2[3] = "fecha_fin";
    matriz2[4] = fechaFin;
    respuesta2 = callAjax(matriz2, "app/ajax/liquidacion.ajax.php");
    console.log("2");
    console.log(respuesta2);


    if (respuesta2.detalles == "No hay ningún  registrado") { return; };
    let claves2 = Object.keys(respuesta2);

    for (let i = 0; i < claves2.length; i++) {
        let clave2 = claves2[i];

        if (typeof respuesta2[clave2] !== 'object' || respuesta2[clave2] === null || !respuesta2[clave2].id) continue;

        detDepActualizar = '<button class="btn btn-outline-success btn-xs" type="button" onclick="btnDetalleLiq(' + respuesta2[clave2].id + ')"><i data-feather="edit"></i></button>';

        if (respuesta2[clave2].factura == "0") {
            auxfactura = "S/I";
        } else {
            auxfactura = respuesta2[clave2].factura;
        }
        let auxtipo = "S/I";
        if (respuesta2[clave2].tipo == "1") {
            auxtipo = "HONORARIOS";
        }
        if (respuesta2[clave2].tipo == "2") {
            auxtipo = "SERVICIOS";
        }
        if (respuesta2[clave2].tipo == "0") {
            auxtipo = "S/I";
        }

        tabladsp.row
            .add([
                '<input type="checkbox" class="checkExport" value="' + respuesta2[clave2].id + '">',
                respuesta2[clave2].ot,
                respuesta2[clave2].factura,
                auxtipo,
                respuesta2[clave2].nombrenave,
                respuesta2[clave2].nombre,
                respuesta2[clave2].fechaedt,
                detDepActualizar,
            ])
            .draw(false);
    }


    feather.replace();


}

function cargaLiquidacionHonorarios() {

    let tabladsp = initDataTable("#tablaDetalleLiquidacion", { pageLength: 25 });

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

        detDepActualizar = '<button class="btn btn-blue btn-xs text-uppercase" type="button" onclick="btnActControlembarque(' + respuesta[clave].id + ')">Editar</button>';

        // Verifica si se deben mostrar los botones de acción (puede personalizarse según las necesidades)
        auxDspBorrar = "1";
        auxDspActualizar = "1";
        auxDspLeer = "1";

        if (auxDspBorrar == "1") {
            detDepBorrar = ' <button class="btn btn-danger btn-xs text-uppercase" type="button" onclick="btnEli(' + respuesta[clave].id + ')">Eliminar</button>';
        } else {
            detDepBorrar = "";
        }

        if (auxDspLeer == "1") {
            detDepLeer = '<button class="btn btn-outline-secondary btn-xs text-uppercase" type="button" onclick="btnVer(' + respuesta[clave].id + ')">Ver</button>';
        } else {
            detDepLeer = "";
        }

        detDepActualizar = '<button class="btn btn-blue btn-xs text-uppercase" type="button" onclick="btnDetalleLiHonorarios(' + respuesta[clave].declaracion + ')">Editar</button>';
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

function dspdetalle() {

    indice = $("#indice").val();

    // obtener honorario  agente tipo especie/tipoembarque/agente

    let tabladsp = initTableHTML("#tablaItemsHonorarios");
    let tabladsp2 = initTableHTML("#tablaContenedoresHonorarios");

    let tabladsp3 = initTableHTML("#tablaItemsServicios");

    matriz2 = new Array(1);

    matriz = new Array(1);
    matriz[0] = "obtdetallefinal2";
    matriz[1] = "liquidacion";
    matriz[2] = indice;

    console.log("voy por liquidacion");

    respuesta = callAjax(matriz, "app/ajax/liquidacion.ajax.php");

    console.log("llego liquidacion");
    console.log(respuesta);

    let claves = Object.keys(respuesta);
    // Resolución dinámica de cliente según el broker de la operación
    let resolvedClientName = "";
    if (claves.length > 0) {
        let firstRow = respuesta[claves[0]];
        let broker_id = firstRow.broker_id;
        let rutexportador = firstRow.rutexportador;
        if (broker_id) {
            let targetRut = "";
            let targetId = "";
            if (broker_id == "1") {
                if (rutexportador) {
                    targetRut = rutexportador;
                }
            } else {
                console.log("Detectado broker externo. Obteniendo cliente titular para liquidación...");
                let paramBroker = ["obtBrokerdet", "id", broker_id];
                let respBroker = callAjax(paramBroker, "app/ajax/broker.ajax.php");
                if (respBroker && respBroker.status == 200 && respBroker.detalle && respBroker.detalle.length > 0) {
                    let titularId = respBroker.detalle[0].titular;
                    if (titularId && titularId != "0") {
                        targetId = titularId;
                    }
                }

                // Fallback: Si no tiene titular el broker externo, usar el dueño de la carga
                if (!targetId && rutexportador) {
                    targetRut = rutexportador;
                }
            }

            if (targetRut || targetId) {
                let respCliente = null;
                if (targetRut) {
                    let paramCliente = ["obtclienteporrut", "rut", targetRut];
                    respCliente = callAjax(paramCliente, "app/ajax/clientes.ajax.php");
                } else if (targetId) {
                    let paramCliente = ["obtcliente", "id", targetId];
                    respCliente = callAjax(paramCliente, "app/ajax/clientes.ajax.php");
                }

                if (respCliente && respCliente.status == 200 && respCliente.detalle && respCliente.detalle.length > 0) {
                    let clientData = respCliente.detalle[0];
                    resolvedClientName = clientData.razon || clientData.nombre;
                }
            }
        }
    }

    if (tabladsp) tabladsp.clear();
    if (tabladsp2) tabladsp2.clear();
    if (tabladsp3) tabladsp3.clear();
    auxstatus = "";

    auxtipoembalaje = "0";
    auxdet = "";
    auxreferencia = "";
    auxdespacho = "";
    auxhonorariostipo = "0";
    aereo = 0;
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        //DETECTO AEREO
        if (respuesta[clave].nombrenave == "AEREO") { aereo = "1"; }

        // ** DETALLE CONFIGURACION DOLAR
        valordolar = "1";
        // Convertimos el nombre del exportador a mayúsculas y preguntamos si INCLUYE "AGROMAR"

        console.log("exportador  =" + respuesta[clave].nombreexportador);
        if (respuesta[clave].nombreexportador && respuesta[clave].nombreexportador.toUpperCase().includes("AGROMAR")) {
            valordolar = respuesta[clave].dolar;
            $("#estadodolar").val(valordolar);
        } else {
            $("#estadodolar").val(valordolar);
        }

        console.log("=>>>" + respuesta[clave].nombredeplanta + "-" + valordolar);

        if (respuesta?.[clave]?.serv !== undefined) {

            console.log("SERVICIOS");
            $('#tablaItemsHonorariosDspX1').hide();
            referencia = respuesta[clave].referencia;
            dspnave = respuesta[clave].motonave;
            dspfecha = "";
            dspfactura = respuesta[clave].factura;
            dspdolar = respuesta[clave].dolar;
            dspexportador = resolvedClientName || respuesta[clave].cliente;

            tabladsp3.addRow([
                respuesta[clave].id,
                respuesta[clave].referencia,
                respuesta[clave].item,
                "S/I",
                "1",
                respuesta[clave].monto,
            ]);

            if (respuesta[clave].monto != "0") {
                auxdet = auxdet + "<tr>";
                auxdet = auxdet + "<td>" + respuesta[clave].id + "</td>";
                auxdet = auxdet + "<td>" + respuesta[clave].referencia + "</td>";
                auxdet = auxdet + "<td>" + respuesta[clave].item + "</td>";
                auxdet = auxdet + "<td>S/I</td>";
                auxdet = auxdet + "<td>1</td>";
                auxdet = auxdet + "<td>" + respuesta[clave].monto + "</td>";
                auxdet = auxdet + "</tr>";
            }

            $("#dspexportador").html(dspexportador);
            $("#dspnave").html(dspnave);
            $("#dspfecha").html(dspfecha);
            $("#dspfactura").html(dspfactura);
            $("#dspdolar").html(dspdolar);

            $("#dspreferencia").html(auxreferencia);
            $("#dspdespacho").html(auxdespacho);

            $("#tab02").show();
            $("#tit02").show();
            $("#tot02").show();
            $("#dsptot02").show();
            calculototalserv();

        } else {
            console.log("HONORARIOS");
            $('#tablaItemsHonorariosDspX2').hide();
            auxhonorariostipo = "1";
            dspexportador = resolvedClientName || respuesta[clave].nombreexportador;
            let nombreClienteDetalle = (dspexportador || "").toLowerCase();
            let rutExp = (respuesta[clave].rutexportador || "");
            let esFrusanDetalle = nombreClienteDetalle.includes("frusan") || rutExp.includes("86381300");
            dspnave = respuesta[clave].nombrenave;
            dspfecha = respuesta[clave].fechaedt;
            dspfactura = respuesta[clave].factura;
            dspdolar = respuesta[clave].dolar;

            if (auxreferencia.indexOf(respuesta[clave].referencia) === -1) {
                auxreferencia = auxreferencia + (auxreferencia === "" ? "" : ", ") + respuesta[clave].referencia;
            }
            if (auxdespacho.indexOf(respuesta[clave].despacho) === -1) {
                auxdespacho = auxdespacho + (auxdespacho === "" ? "" : ", ") + respuesta[clave].despacho;
            }
            // obtener honorario agente
            matriz = new Array(1);
            matriz[0] = "obthonorario";
            matriz[1] = "dus";
            matriz[2] = respuesta[clave].dus;
            matriz[3] = "tipocarga";
            matriz[4] = esFrusanDetalle ? "1" : respuesta[clave].tipocarga;

            respuesta2 = callAjax(matriz, "app/ajax/liquidacion.ajax.php");
            valorhonorario = respuesta2[0].precio;
            console.log(respuesta[clave].tipocarga + " honorario precio " + respuesta2[0].precio);

            // obtener honorario item

            matriz = new Array(1);
            matriz[0] = "obthonorarioitem";
            matriz[1] = "dus";
            matriz[2] = respuesta[clave].dus;
            matriz[3] = "puerto";
            matriz[4] = respuesta[clave].puerto;

            respuesta3 = callAjax(matriz, "app/ajax/liquidacion.ajax.php");
            console.log(respuesta3);
            let claves3 = Object.keys(respuesta3);
            auxpreciocontenedor = 0;
            auxpreciopallet = 0;
            let auxtipo = "";

            for (let i = 0; i < claves3.length; i++) {
                let clave3 = claves3[i];
                textotipo = respuesta3[clave3].item;
                console.log("texto tipo " + textotipo);
                if (textotipo.includes("CONTENEDOR")) {

                    // ACTUALIZAMOS A VALOR DOLAR
                    auxtipo = "Contenedor";

                    if (valordolar == "1") {

                        if (!textotipo.includes("(USD)")) {

                            if (respuesta3[clave3].preciocliente == "0") {
                                auxpreciocontenedor = respuesta3[clave3].preciolista;
                            } else {
                                auxpreciocontenedor = respuesta3[clave3].preciocliente;
                            }
                        }

                    } else {

                        if (textotipo.includes("(USD)")) {

                            if (respuesta3[clave3].preciocliente == "0") {
                                auxpreciocontenedor = Number((respuesta3[clave3].preciolista * valordolar).toFixed(2));
                            } else {
                                auxpreciocontenedor = Number((respuesta3[clave3].preciocliente * valordolar).toFixed(2));
                            }
                        }
                    }



                }

                if (textotipo.includes("PALLET")) {
                    auxtipo = "Pallet";
                    console.log("Pallet =>" + respuesta3[clave3].preciocliente);
                    if (respuesta3[clave3].preciocliente == "0") {
                        auxpreciopallet = respuesta3[clave3].preciolista;
                    } else {
                        auxpreciopallet = respuesta3[clave3].preciocliente;
                    }
                }
            }

            console.log("precio contenedor para  calculos " + auxpreciocontenedor);
            auxpreciocontenedor = Math.round(auxpreciocontenedor);
            //  un contenor poria tener dos dus
            if (respuesta[clave].tipofinal == "1" || esFrusanDetalle) {
                console.log("tipo carga 1 PALLETS o Excepción Frusan");
                valorhonorarioitem = auxpreciopallet;
                console.log(valorhonorarioitem);
                auxtipo = "PALLETS";
                //CALCULO PARA AEREOS
                if (aereo == "1") {
                    auxagente = valorhonorario * 1;
                    auxhonorarios = valorhonorarioitem * 1 - valorhonorario * 1;
                } else {
                    auxagente = valorhonorario * respuesta[clave].pallets;
                    auxhonorarios = valorhonorarioitem * respuesta[clave].pallets - valorhonorario * respuesta[clave].pallets;
                }

            } else if (respuesta[clave].tipofinal == "2") {
                console.log("tipo carga 2 CONTENEDOR");
                valorhonorarioitem = auxpreciocontenedor;
                console.log("valor honorario item" + valorhonorarioitem);
                auxtipo = "CONTENEDOR";
                auxagente = valorhonorario;
                if (valordolar == "1") {
                    auxhonorarios = valorhonorarioitem - valorhonorario;
                } else {
                    // auxhonorarios = (valorhonorarioitem - valorhonorario).toFixed(2);
                    auxhonorarios = valorhonorarioitem - valorhonorario;
                }

            }

            // ** DETALLE CONFIGURACION DOLAR

            //   if (valordolar == "1") {
            auxvalorhonorarioitem = valorhonorarioitem;
            auxhonorariosD = auxhonorarios;
            auxagenteD = auxagente;

            // } else {
            //  auxvalorhonorarioitem = (valorhonorarioitem / valordolar).toFixed(2);
            // auxhonorariosD = (auxhonorarios / valordolar).toFixed(2);
            // auxagenteD = (auxagente / valordolar).toFixed(2);
            // }

            auxespecie = truncarTexto(respuesta[clave].especie, 20);

            if (auxespecie.toLowerCase() === "seleccione") { auxespecie = "S/I"; }

            $("#dsp-tarifa").val(auxvalorhonorarioitem);

            auxtipoembalaje = respuesta[clave].tipoembalaje;

            tabladsp.row
                .add([
                    respuesta[clave].id,
                    auxtipo,
                    respuesta[clave].nombrepuerto,
                    respuesta[clave].referencia,
                    respuesta[clave].dus,
                    auxespecie,
                    auxvalorhonorarioitem,
                    respuesta[clave].cajas,
                    respuesta[clave].pallets,
                    auxagenteD,
                    auxhonorariosD,
                    '<center><input type="checkbox" id="auxcheck' + respuesta[clave].id + '"  value="valor" onchange="actenbd(' + respuesta[clave].id + ')"></center>',
                ])
                .draw(false);
            // ** DETALLE CONFIGURACION DOLAR
            auxdet = auxdet + "<tr>";

            auxdet = auxdet + "<td>" + respuesta[clave].dus + "</td>";
            auxdet = auxdet + "<td>" + respuesta[clave].nombrepuerto + "</td>";
            auxdet = auxdet + "<td>" + respuesta[clave].referencia + "</td>";
            auxdet = auxdet + "<td>" + auxespecie + "</td>";
            auxdet = auxdet + "<td>" + auxvalorhonorarioitem + "</td>";
            auxdet = auxdet + "<td>" + respuesta[clave].cajas + "</td>";
            auxdet = auxdet + "<td>" + respuesta[clave].pallets + "</td>";
            auxdet = auxdet + "<td>" + auxagenteD + "</td>";
            auxdet = auxdet + "<td>" + auxhonorariosD + "</td>";

            auxdet = auxdet + "</tr>";

            $("#dspexportador").html(dspexportador);
            $("#dspnave").html(dspnave);
            $("#dspfecha").html(dspfecha);
            $("#dspfactura").html(dspfactura);

            $("#dspdolar").html(Number(dspdolar).toFixed(2));

            $("#dspreferencia").html(auxreferencia);
            $("#dspdespacho").html(auxdespacho);
            $("#tab01").show();
            $("#tit01").show();
            $("#tot01").show();
            $("#dsptot01").show();

            calculototal();


        }




    }

    if (auxhonorariostipo == "0") {
        $("#impdet").html(auxdet);
        //   $("#impdet2").html(auxdet);

        feather.replace();
    }
    if (auxhonorariostipo == "1") {
        $("#impdet2").html(auxdet);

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

        calculototal();
    }

    // Lógica de cabecera dinámica de liquidación de servicios u honorarios
    $("#liq-header-doc-num").html("N° " + indice);
    if (auxhonorariostipo == "0") {
        $("#liq-header-doc-type").html("LIQUIDACIÓN DE SERVICIOS");
    } else {
        $("#liq-header-doc-type").html("LIQUIDACIÓN DE HONORARIOS");
    }

}

function dspprocesarhonorarios() {
    indice = $("#indice").val();
    swcontenedor = 0;

    // obtener honorario  agente tipo especie/tipoembarque/
    // $("#tablaItemsHonorariosCon").hide();

    let tabladsp = initTableHTML("#tablaItemsHonorarios");
    //tabla  para despliegue de contenedores
    let tabladsp2 = initTableHTML("#tablaContenedoresHonorarios");

    matriz2 = new Array(1);

    matriz = new Array(1);
    matriz[0] = "obtdetalle";
    matriz[1] = "liquidacion";
    matriz[2] = indice;

    respuesta = callAjax(matriz, "app/ajax/liquidacion.ajax.php");
    console.log(respuesta);
    let claves = Object.keys(respuesta);
    if (tabladsp) tabladsp.clear();
    if (tabladsp2) tabladsp2.clear();
    auxstatus = "";

    let tablaDatos = [];
    let indicedatos = 0;

    console.log(tablaDatos);

    auxtipoembalaje = "0";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];
        auxGuia = respuesta[clave].guia;
        dspmanifiesto = respuesta[clave].manifiesto;
        auxbroker = respuesta[clave].broker;
        // obtener honorario agente
        matriz = new Array(1);
        matriz[0] = "obthonorario";
        matriz[1] = "dus";
        matriz[2] = respuesta[clave].dus;
        matriz[3] = "tipocarga";
        matriz[4] = respuesta[clave].tipocarga;
        console.log(
            "esto es lo buscado " +
            respuesta[clave].dus +
            " " +
            respuesta[clave].tipocarga
        );
        respuesta2 = callAjax(matriz, "app/ajax/liquidacion.ajax.php");
        valorhonorario = respuesta2[0].precio;

        dspot = respuesta2[0].nave;

        console.log(
            respuesta[clave].tipocarga +
            " honoracio precio " +
            respuesta2[0].precio
        );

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
        auxtipo = "";
        for (let i = 0; i < claves3.length; i++) {
            let clave3 = claves3[i];
            textotipo = respuesta3[clave3].item;
            textotipo = textotipo.toUpperCase();

            if (textotipo.includes("CONTENEDOR")) {
                auxtipo = "CONTENEDOR";
                console.log("Contenedor =>" + respuesta3[clave3].preciocliente);
                auxpreciocontenedor = respuesta3[clave3].preciocliente;
            }

            if (textotipo.includes("PALLET")) {
                auxtipo = "PALLET";
                console.log("Pallet =>" + respuesta3[clave3].preciocliente);
                auxpreciopallet = respuesta3[clave3].preciocliente;
            }
        }

        if (respuesta[clave].tipofinal == "1") {
            console.log("tipo carga 1");
            valorhonorarioitem = auxpreciopallet;
        }
        if (respuesta[clave].tipofinal == "2") {
            console.log("tipo carga 2");
            valorhonorarioitem = auxpreciocontenedor;
        }

        console.log(respuesta3);

        $("#dsp-tarifa").val(valorhonorarioitem);

        auxespecie = respuesta[clave].especie;
        btndetalle =
            '<button class="btn btn-success" type="button" onclick="verdatalle(' +
            respuesta[clave].id +
            ')">Detalle</button>';
        auxtipoembalaje = respuesta[clave].tipoembalaje;
        dsppuerto = respuesta[clave].puertodeembarque;

        if (auxtipo == "CONTENEDOR") {
            swcontenedor = 1;

            btndetalleContenedor =
                '<button class="btn btn-success" type="button" onclick="verdatalleContenedor(' +
                "'" +
                respuesta[clave].contenedor +
                "'" +
                ')">Detalle</button>';
            tabladsp.addRow([
                respuesta[clave].id,
                respuesta[clave].dus,
                auxGuia,
                auxbroker,
                auxtipo,
                respuesta[clave].puertodeembarque,
                respuesta[clave].referenciaexportador,
                auxespecie,
                valorhonorarioitem,
                respuesta[clave].cajas,
                respuesta[clave].pallets,
                valorhonorario,
                valorhonorarioitem - valorhonorario,
                btndetalle,
                '<center><input type="checkbox" id="auxcheck' +
                respuesta[clave].id +
                '"  value="valor" onchange="actenbd(' +
                respuesta[clave].id +
                ')"></center>',
                respuesta[clave].contenedor,
            ]);

            console.log("busqueda elementos repetidos");
            const resultadoR = buscarEnBidimensional(
                tablaDatos,
                respuesta[clave].contenedor
            );

            if (resultadoR.existe) {
                tablaDatos[resultadoR.posiciones[0]][4] =
                    parseInt(tablaDatos[resultadoR.posiciones[0]][4]) +
                    parseInt(respuesta[clave].cajas);
                tablaDatos[resultadoR.posiciones[0]][5] =
                    parseInt(tablaDatos[resultadoR.posiciones[0]][5]) +
                    parseInt(respuesta[clave].pallets);
            } else {
                tablaDatos[indicedatos] = [];
                tablaDatos[indicedatos][0] = respuesta[clave].contenedor;
                tablaDatos[indicedatos][1] = respuesta[clave].dus;
                tablaDatos[indicedatos][2] = auxespecie;
                tablaDatos[indicedatos][3] = valorhonorarioitem;
                tablaDatos[indicedatos][4] = respuesta[clave].cajas;
                tablaDatos[indicedatos][5] = respuesta[clave].pallets;
                tablaDatos[indicedatos][6] = valorhonorario;
                tablaDatos[indicedatos][7] =
                    valorhonorarioitem - valorhonorario;
                (tablaDatos[indicedatos][8] = btndetalleContenedor),
                    indicedatos++;
            }
        }

        if (auxtipo == "PALLET") {
            tabladsp.addRow([
                respuesta[clave].id,
                respuesta[clave].dus,
                auxGuia,
                auxbroker,
                auxtipo,
                respuesta[clave].puertodeembarque,
                respuesta[clave].referenciaexportador,
                auxespecie,
                valorhonorarioitem,
                respuesta[clave].cajas,
                respuesta[clave].pallets,
                valorhonorario,
                valorhonorarioitem - valorhonorario,
                btndetalle,
                '<center><input type="checkbox" id="auxcheck' +
                respuesta[clave].id +
                '"  value="valor" onchange="actenbd(' +
                respuesta[clave].id +
                ')"></center>',
                respuesta[clave].contenedor,
            ]);
        }

        console.log("tabla de datos");
        console.log(tablaDatos);
    }

    auxdsp =
        "<span>OT: " +
        indice +
        " </span> | <span>Manifiesto:  " +
        dspmanifiesto +
        ' </span> | <span id="puertosalida">Puerto Salida: ' +
        dsppuerto +
        ' </span> | <span id="nombrenave">Nave: ' +
        dspot +
        " </span>";

    $("#dspinfo").html(auxdsp);
    if (auxtipoembalaje == "0") {
        $("#dsptipoembalaje").html("Cliente Sin INFO");
    }
    if (auxtipoembalaje == "1") {
        $("#dsptipoembalaje").html("Contenedor");
    }
    if (auxtipoembalaje == "2") {
        $("#dsptipoembalaje").html("Pallet");
    }

    //desplegar tabla cuando sea contenedor
    swn = 0;
    if (swcontenedor == 1) {
        $("#tablaItemsHonorariosCon").hide();
        for (let i = 0; i < indicedatos; i++) {
            tabladsp2.addRow([
                '<center><input type="checkbox" id="auxcheck2' +
                tablaDatos[i][0] +
                '"  value="valor" onchange="actenbdContainer(' +
                "'" +
                tablaDatos[i][0] +
                "'" +
                ')"></center>',
                tablaDatos[i][0],
                tablaDatos[i][3],
                tablaDatos[i][4],
                tablaDatos[i][5],
                tablaDatos[i][6],
                tablaDatos[i][7],
                tablaDatos[i][8],
            ]);
        }
    } else {
        $("#tablaContenedoresHonorarios").hide();
    }

    feather.replace();
}
function verdatalleContenedor(container) {
    $("#detalleModalContainer").modal("show");

    var table = $("#tablaItemsHonorarios").DataTable();
    var table2 = $("#tablaItemsHonorarios").DataTable();
    var totalFilas = table2.rows().count();
    auxtabla = "";
    for (var i = 0; i < totalFilas; i++) {
        var dataFila = table.row(i).data();

        if (container == dataFila[15]) {
            console.log("=>" + dataFila[0] + "-" + dataFila[15]);

            auxtabla =
                auxtabla +
                "<tr><td>" +
                dataFila[0] +
                "</td><td>" +
                dataFila[1] +
                "</td><td>" +
                dataFila[2] +
                "</td><td>" +
                dataFila[3] +
                "</td><td>" +
                dataFila[4] +
                "</td><td>" +
                dataFila[5] +
                "</td>";
            auxtabla =
                auxtabla +
                "<td>" +
                dataFila[6] +
                "</td><td>" +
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
                "</td></tr>";
        }
    }

    $("#tablaDetalleContainer").html(auxtabla);
}
function actenbdContainer(container) {
    console.log(container);

    var table = $("#tablaItemsHonorarios").DataTable();
    var table2 = $("#tablaItemsHonorarios").DataTable();
    var totalFilas = table2.rows().count();
    for (var i = 0; i < totalFilas; i++) {
        var dataFila = table.row(i).data();

        if (container == dataFila[15]) {
            console.log("=>" + dataFila[0] + "-" + dataFila[15]);

            auxnombre = "#auxcheck" + dataFila[0];
            if ($(auxnombre).prop("checked")) {
                $(auxnombre).prop("checked", false);
            } else {
                $(auxnombre).prop("checked", true);
            }

            actenbd(dataFila[0]);
        }
    }
}

function actenbd(id) {
    var table = $("#tablaItemsHonorarios").DataTable();
    var table2 = $("#tablaItemsHonorarios").DataTable();
    var totalFilas = table2.rows().count();
    //  alert(totalFilas);
    // Obtener los datos de la fila en el índice 0
    var dataFila0 = table.row(0).data();

    // Obtener los datos de la fila en el índice 5

    // 'dataFila0' y 'dataFila5' serán objetos o arrays que contienen los datos de la fila.
    //  console.log(dataFila0);
    //  console.log(dataFila5);

    for (var i = 0; i < totalFilas; i++) {
        var dataFila = table.row(i).data();
        console.log("Fila " + i + ":", dataFila + "-");
        console.log("-----");
        console.log(dataFila[0]);
        console.log("----------------------------------------------");

        if (id == dataFila[0]) {
            auxnombre = "#auxcheck" + id;
            if ($(auxnombre).prop("checked")) {
                $("#dsp-iva").val("0");
                $("#dsp-total").val("0");
                auxtotalcajas = $("#dsp-totalcajas").val();
                auxtotalcajas = parseInt(auxtotalcajas) + parseInt(dataFila[7]);
                $("#dsp-totalcajas").val(auxtotalcajas);

                auxtotalpallets = $("#dsp-totalpallets").val();
                auxtotalpallets =
                    parseInt(auxtotalpallets) + parseInt(dataFila[8]);
                $("#dsp-totalpallets").val(auxtotalpallets);

                auxtotalagente = $("#dsp-totalagente").val();
                auxtotalagente =
                    parseInt(auxtotalagente) + parseInt(dataFila[9]);
                $("#dsp-totalagente").val(auxtotalagente);

                auxtotalhonorarios = $("#dsp-totalhonorarios").val();
                auxtotalhonorarios =
                    parseInt(auxtotalhonorarios) + parseInt(dataFila[10]);
                $("#dsp-totalhonorarios").val(auxtotalhonorarios);

                $("#dsp-iva").val(auxtotalhonorarios * 0.19);

                $("#dsp-total").val(auxtotalhonorarios * 1.19);
            } else {
                $("#dsp-iva").val("0");
                $("#dsp-total").val("0");
                auxtotalcajas = $("#dsp-totalcajas").val();
                auxtotalcajas = parseInt(auxtotalcajas) - parseInt(dataFila[7]);
                $("#dsp-totalcajas").val(auxtotalcajas);

                auxtotalpallets = $("#dsp-totalpallets").val();
                auxtotalpallets =
                    parseInt(auxtotalpallets) - parseInt(dataFila[8]);
                $("#dsp-totalpallets").val(auxtotalpallets);

                auxtotalagente = $("#dsp-totalagente").val();
                auxtotalagente =
                    parseInt(auxtotalagente) - parseInt(dataFila[9]);
                $("#dsp-totalagente").val(auxtotalagente);

                auxtotalhonorarios = $("#dsp-totalhonorarios").val();
                auxtotalhonorarios =
                    parseInt(auxtotalhonorarios) - parseInt(dataFila[10]);
                $("#dsp-totalhonorarios").val(auxtotalhonorarios);
            }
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
    console.log("en proc");

    indice = $("#indice").val();
    var table = $("#tablaItemsHonorarios").DataTable();

    var table2 = $("#tablaItemsHonorarios").DataTable();
    var totalFilas = table2.rows().count();

    sw = 0;
    for (var i = 0; i < totalFilas; i++) {
        var dataFilaAux = table.row(i).data();

        auxnombre = "#auxcheck" + dataFilaAux[0];
        if ($(auxnombre).prop("checked")) {
            sw = 1;
            console.log("procesar =>" + dataFilaAux[0] + "-" + dataFilaAux[1]);
        }
    }

    if (sw == 1) {
        indice = $("#indice").val();

        matriz = new Array(1);
        matriz[0] = "nuevoLiquidado";
        matriz[1] = "id";
        matriz[2] = indice;

        respuesta = callAjax(matriz, "app/ajax/liquidacion.ajax.php");

        liquidado = respuesta[0].id;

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
                matriz2[6] = dataFila[4];
                matriz2[7] = "puertoembarque";
                matriz2[8] = dataFila[2];
                matriz2[9] = "referencia";
                matriz2[10] = dataFila[3];
                matriz2[11] = "especie";
                matriz2[12] = dataFila[5];
                matriz2[13] = "tarifa";
                matriz2[14] = dataFila[6];
                matriz2[15] = "cajas";
                matriz2[16] = dataFila[7];
                matriz2[17] = "pallets";
                matriz2[18] = dataFila[8];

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

    let tabladsp = initDataTable("#tablaItemsHonorarios");

    matriz2 = new Array(1);

    matriz = new Array(1);
    matriz[0] = "obtdetalle";
    matriz[1] = "liquidacion";
    matriz[2] = indice;

    respuesta = callAjax(matriz, "app/ajax/liquidacion.ajax.php");
    console.log(respuesta);
    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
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
        tabladsp.row
            .add([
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
            ])
            .draw(false);
    }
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
/**
 * Calcula y totaliza los servicios adicionales aplicados a la liquidación.
 * Recorre la tabla HTML nativa de servicios (sin depender de DataTable) y
 * actualiza los montos brutos, impuestos (IVA) y totales en el DOM.
 * 
 * @api
 * @return {void}
 */
function calculototalserv() {
    // Hito: Reseteo del acumulador total en memoria
    auxtotal = 0;

    // Nodo: Recorrido eficiente de filas HTML estándar (tbody tr)
    $("#tablaItemsServicios tbody tr").each(function () {
        var celdas = $(this).find("td");

        // Verificamos que la fila tenga columnas suficientes (índice 5)
        // Evita fallos con filas vacías o mensajes de "Sin registros"
        if (celdas.length > 5) {
            var valorCelda = celdas.eq(5).text().trim();
            auxtotal += parseInt(valorCelda) || 0;
        }
    });

    // Nodo: Cálculo de impuestos y total general de servicios
    var ivaserv = auxtotal * 0.19;
    var totserv = auxtotal * 1.19;

    // Hito: Volcado en bloque al DOM para optimizar rendimiento visual
    $("#dsp-totalserv").val(auxtotal);
    $("#dsp-totalserv2").html(auxtotal);

    $("#dsp-ivaserv").val(ivaserv);
    $("#dsp-ivaserv2").html("<strong> " + ivaserv + "</strong>");

    $("#dsp-totserv").val(totserv);
    $("#dsp-totserv2").html(totserv);
}

/**
 * Calcula y totaliza los honorarios, cajas, pallets, agente e impuestos (IVA).
 * Lee los valores directamente desde DataTable e itera sumándolos de forma agregada,
 * respetando la configuración de la divisa (dólar).
 * 
 * @api
 * @return {void}
 */
function calculototal() {
    console.log("voy a carga detalle");

    // Nodo: Estado de moneda
    estadodolar = $("#estadodolar").val();

    // Hito: Inicialización de acumuladores locales para cálculo en memoria (optimización)
    auxtotalcajas = 0;
    auxtotalpallets = 0;
    auxtotalagente = 0;
    auxtotalhonorarios = 0;

    // Nodo: Recorrido eficiente de filas HTML estándar (tbody tr)
    $("#tablaItemsHonorarios tbody tr").each(function () {
        var celdas = $(this).find("td");

        // Verificamos que la fila tenga columnas suficientes (índice 10)
        // Evita fallos con filas vacías o mensajes de "Sin registros"
        if (celdas.length > 10) {
            auxtotalcajas += parseInt(celdas.eq(7).text().trim()) || 0;
            auxtotalpallets += parseInt(celdas.eq(8).text().trim()) || 0;

            if (estadodolar == "1") {
                auxtotalagente += parseInt(celdas.eq(9).text().trim()) || 0;
                auxtotalhonorarios += parseInt(celdas.eq(10).text().trim()) || 0;
            } else {
                auxtotalagente += parseFloat(celdas.eq(9).text().trim()) || 0;
                auxtotalhonorarios += parseFloat(celdas.eq(10).text().trim()) || 0;
            }
        }
    });

    // Nodo: Cálculo final de impuestos y total general
    ivafinal = Math.round(auxtotalhonorarios * 0.19);
    totalfinal = Math.round(auxtotalhonorarios * 1.19);

    // Hito: Volcado en bloque al DOM para evitar múltiples reflows/layouts
    $("#dsp-totalcajas").val(auxtotalcajas);
    $("#dsp-totalcajas2").html("<strong> " + auxtotalcajas + "</strong>");

    $("#dsp-totalpallets").val(auxtotalpallets);
    $("#dsp-totalpallets2").html("<strong> " + auxtotalpallets + "</strong>");

    $("#dsp-totalagente").val(auxtotalagente);
    $("#dsp-totalagente2").html("<strong>" + auxtotalagente + "</strong>");

    $("#dsp-totalhonorarios").val(auxtotalhonorarios);
    $("#dsp-totalhonorarios2").html("<strong> " + auxtotalhonorarios + "</strong>");

    $("#dsp-iva").val(ivafinal);
    $("#dsp-iva2").html("<strong> " + ivafinal + "</strong>");

    $("#dsp-total").val(totalfinal);
    $("#dsp-total2").html("<strong> " + totalfinal + "</strong>");
}

function imprimirLiq() {


    const elementoOriginal = document.getElementById("base");

    // Clonar el elemento
    const elemento = elementoOriginal.cloneNode(true);
    elemento.id = "base-clone";
    elemento.style.display = "block";

    // Crear e inyectar estilos forzados para sobreescribir estilos en línea (inline styles)
    const styleTag = document.createElement('style');
    styleTag.innerHTML = `
        #base-clone {
            background-color: #ffffff !important;
            padding: 15px !important;
        }
        #base-clone * {
            color: #000000 !important;
            font-weight: 700 !important;
            border-color: #000000 !important;
            font-family: Arial, sans-serif !important;
        }
        #base-clone .invoice {
            font-size: 14px !important;
        }
        #base-clone th, #base-clone td {
            border: 1.5px solid #000000 !important;
            font-size: 11px !important;
            padding: 4px !important;
        }
        #base-clone span, #base-clone div, #base-clone h4, #base-clone h6 {
            font-size: 11px !important;
        }
        #base-clone .fw-bold {
            font-weight: 900 !important;
        }
        #base-clone .card {
            border: 1.5px solid #000000 !important;
            margin-bottom: 10px !important;
        }
        #base-clone .card-header {
            background-color: #eeeeee !important;
            border-bottom: 1.5px solid #000000 !important;
        }
    `;
    elemento.appendChild(styleTag);

    // Agregar el clon al cuerpo temporalmente
    document.body.appendChild(elemento);

    // Configuración para html2pdf
    const opciones = {
        margin: 5, // Margen más pequeño
        filename: "liquidacion.pdf",
        image: { type: "jpeg", quality: 1 },
        html2canvas: { scale: 4, useCORS: true, scrollY: 0, letterRendering: true },
        jsPDF: { unit: "mm", format: "a4", orientation: "portrait" },
    };

    // Generar el PDF
    html2pdf()
        .set(opciones)
        .from(elemento)
        .save()
        .then(() => {
            document.body.removeChild(elemento);
        });

    //  $("#base").hide();
}

function aplicarEstilos(elemento, estilos) {
    for (const selector in estilos) {
        const elementos = elemento.querySelectorAll(selector);
        elementos.forEach((el) => {
            for (const propiedad in estilos[selector]) {
                el.style[propiedad] = estilos[selector][propiedad];
            }
        });
    }
}

$(document).ready(function () {
    $("#fechaInicio, #fechaFin").off("change").on("change", function () {
        cargaLiquidacion();
    });
});
