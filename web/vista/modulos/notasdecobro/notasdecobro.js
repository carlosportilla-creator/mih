/**
 * Broker MIH = 1. Cualquier otro valor (o null/undefined mal tipado) se trata como externo solo si hay id válido.
 */
function esBrokerExterno(brokerId) {
    if (brokerId === null || brokerId === undefined || brokerId === "") {
        return false;
    }
    return String(brokerId) !== "1";
}

function dspdetalle() {
    indice = $("#indice").val();

    let tabladsp = initDataTableSimple("#tablaDetalleHonorarios");
    let tabladsp2 = initDataTableSimple("#tablaDetalleHonorarios2");

    // Eliminamos DataTables de tablaDetalleNotas y usamos HTML normal
    $("#tablaDetalleNotas tbody").empty();

    matriz2 = new Array(1);

    matriz = new Array(1);
    matriz[0] = "solicituddetallenota";
    matriz[1] = "id";
    matriz[2] = indice;
    respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");

    if (respuesta == "SN" || !respuesta || Object.keys(respuesta).length == 0) {
        return;
    }

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    tabladsp2.clear().draw();

    auxstatus = "";

    auxtot = 0;
    auxdet = "";
    auxcliente = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];
        auxcliente = respuesta[clave].cliente;
        auxrut = respuesta[clave].rut;
        auxcorreo = respuesta[clave].mailcliente || respuesta[clave].mailciente;

        if (auxcorreo == undefined) {
            auxcorreo = "S/I";
        }
        auxdireccion = respuesta[clave].direccion;
        auxcomuna = respuesta[clave].comunacliente;
        auxfono = respuesta[clave].fonocliente;

        let fila = `<tr>
                        <td>${respuesta[clave].id}</td>
                        <td>${respuesta[clave].ot}</td>
                        <td>${respuesta[clave].cliente}</td>
                         <td>${respuesta[clave].bookingfinal}</td>
                         <td class="text-center">${respuesta[clave].cantidad}</td>
                         <td>${respuesta[clave].tiposol} - ${respuesta[clave].tipserv}</td>
                         <td class="text-end">$${Number(respuesta[clave].monto).toLocaleString("es-CL")}</td>
                     </tr>`;

        $("#tablaDetalleNotas tbody").append(fila);

        auxdet = auxdet + "<tr>";
        auxdet =
            auxdet +
            "<td style='padding: 8px; border: 1px solid #000;'>" +
            respuesta[clave].cantidad +
            "</td>";
        auxdet =
            auxdet +
            "<td style='padding: 8px; border: 1px solid #000;'>" +
            respuesta[clave].tiposol +
            "-" +
            respuesta[clave].tipserv +
            " <strong>Nave :</strong> " +
            respuesta[clave].motonave +
            " </td>";
        auxdet =
            auxdet +
            "<td style='padding: 8px; border: 1px solid #000;'>" +
            respuesta[clave].referencia +
            "</td>";
        auxdet =
            auxdet +
            "<td style='padding: 8px; border: 1px solid #000;'>" +
            respuesta[clave].id +
            "</td>";
        auxdet =
            auxdet +
            "<td style='padding: 8px; border: 1px solid #000; text-align: right;'>$" +
            Number(respuesta[clave].monto).toLocaleString("es-CL") +
            "</td>";
        auxdet =
            auxdet +
            "<td style='padding: 8px; border: 1px solid #000; text-align: right;'>$" +
            Number(respuesta[clave].monto).toLocaleString("es-CL") +
            "</td>";
        auxdet = auxdet + "</tr>";

        auxtot = auxtot + parseInt(respuesta[clave].monto);
    }
    // Crear un objeto Date con la fecha actual
    const fecha = new Date();

    // Obtener día, mes y año
    const dia = String(fecha.getDate()).padStart(2, "0");
    const mes = String(fecha.getMonth() + 1).padStart(2, "0"); // Los meses van de 0 a 11
    const anio = fecha.getFullYear();

    // Formatear como dd-mm-aaaa
    const fechaFormateada = `${dia}-${mes}-${anio}`;

    let broker_id = null;
    let rutexportador = "";
    const primeraClave = claves.length > 0 ? claves[0] : null;
    if (primeraClave) {
        broker_id = respuesta[primeraClave].broker_id ?? null;
        rutexportador = respuesta[primeraClave].rutexportador || "";
    }

    const brokerExterno = esBrokerExterno(broker_id);
    if (
        (broker_id === null || broker_id === undefined || broker_id === "") &&
        rutexportador
    ) {
        console.warn(
            "Nota de cobro: falta broker_id en solicituddetallenota. Desplegar prod-api-v1 (modelo solicitudesdepago con JOIN dus_encabezado).",
        );
    }

    const headerTitle = window.EMISOR_TITLE || "AGENCIA DE EMBARQUES MIH SPA";
    const headerRut = window.EMISOR_RUT || "RUT: 76.617.109-5";
    const headerAddress =
        window.EMISOR_ADDRESS || "ALMIRANTE SEÑORET 70 OF. 51, VALPARAÍSO";
    const headerPhone = window.EMISOR_PHONE || "Fono: +56 32 335 1074";
    const headerLogo =
        typeof resolveAssetUrl === "function"
            ? resolveAssetUrl(
                window.EMISOR_LOGO || "/assets/images/logo-mih.png",
            )
            : (window.BASE_URL || "") +
            (window.EMISOR_LOGO || "/assets/images/logo-mih.png");
    const headerLogoHtml = `<img src="${headerLogo}" crossorigin="anonymous" alt="Logo" style="width: 90px; height: auto;">`;

    if (broker_id !== null && broker_id !== undefined && broker_id !== "") {
        let targetRut = "";
        let targetId = "";

        if (!brokerExterno) {
            if (rutexportador) {
                targetRut = rutexportador;
            }
        } else {
            let respBroker = callAjax(
                ["obtBrokerdet", "id", broker_id],
                "app/ajax/broker.ajax.php",
            );
            if (
                respBroker &&
                respBroker.status == 200 &&
                respBroker.detalle &&
                respBroker.detalle.length > 0
            ) {
                let titularId = respBroker.detalle[0].titular;
                if (titularId && titularId != "0") {
                    targetId = titularId;
                }
            } else {
                console.warn(
                    "Nota de cobro: no se pudo obtener titular del broker",
                    broker_id,
                    respBroker,
                );
            }
            if (!targetId && rutexportador) {
                targetRut = rutexportador;
            }
        }

        if (targetRut || targetId) {
            let respCliente = null;
            if (targetRut) {
                respCliente = callAjax(
                    ["obtclienteporrut", "rut", targetRut],
                    "app/ajax/clientes.ajax.php",
                );
            } else if (targetId) {
                respCliente = callAjax(
                    ["obtcliente", "id", targetId],
                    "app/ajax/clientes.ajax.php",
                );
            }

            if (
                respCliente &&
                respCliente.status == 200 &&
                respCliente.detalle &&
                respCliente.detalle.length > 0
            ) {
                let clientData = respCliente.detalle[0];
                auxcliente = clientData.razon || clientData.nombre;
                auxrut = clientData.rut;
                auxcorreo = clientData.mailcliente || clientData.mail || "S/I";
                let fullAddress = clientData.direccion || "";
                if (clientData.nombrecomuna) {
                    fullAddress += ", " + clientData.nombrecomuna;
                }
                auxdireccion = fullAddress || "S/I";
                auxcomuna = clientData.nombrecomuna || "S/I";
                auxfono = clientData.fono ? clientData.fono : "S/I";
            } else if (brokerExterno) {
                console.warn(
                    "Nota de cobro: no se resolvió destinatario titular",
                    { targetId, targetRut, respCliente },
                );
            }
        }
    }

    const documentoHtml = `
            <div class="documento" style="font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #000; line-height: 1.4;">

                <!-- Encabezado Principal -->
                <div class="header" style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 15px;">
                    <div style="display: flex; align-items: center; gap: 20px;">
                        ${headerLogoHtml}
                        <div class="empresa" style="font-size: 13px;">
                            <strong style="font-size: 16px; color: #000;">${headerTitle}</strong><br>
                            <span style="color: #000;">${headerRut}</span><br>
                            <span style="color: #000;">${headerAddress}</span><br>
                            <span style="color: #000;">${headerPhone}</span><br>
                            <strong style="color: #000;">Fecha de Emisión: ${fechaFormateada}</strong>
                        </div>
                    </div>
                    <div class="nota-cobro-box" style="border: 2px solid #000; padding: 10px 20px; text-align: center; border-radius: 4px; background: #fff;">
                        <h2 style="margin: 0; font-size: 14px; color: #000; text-transform: uppercase; letter-spacing: 1px;">Nota de Cobro</h2>
                        <div class="num" style="font-size: 24px; font-weight: bold; color: #000;">N° ${indice}</div>
                    </div>
                </div>

                <div style="background: #000; color: white; padding: 8px 15px; font-weight: bold; font-size: 13px; text-transform: uppercase; margin-bottom: 20px; border-radius: 3px;">
                    Reintegro de Gastos, Pagados por Cuenta del Cliente
                </div>

                <!-- Bloque de Datos -->
                <div style="display: flex; justify-content: space-between; gap: 30px; margin-bottom: 25px;">
                    <div style="flex: 1;">
                        <h3 style="font-size: 14px; border-bottom: 1px solid #000; padding-bottom: 5px; margin-bottom: 10px; color: #000;">Datos del Cliente</h3>
                        <div style="display: grid; grid-template-columns: 120px auto; font-size: 12px; row-gap: 4px;">
                            <div style="font-weight: bold; color: #000;">Razón Social:</div><div>${auxcliente}</div>
                            <div style="font-weight: bold; color: #000;">RUT Cliente:</div><div>${auxrut}</div>
                            <div style="font-weight: bold; color: #000;">Email:</div><div>${auxcorreo}</div>
                            <div style="font-weight: bold; color: #000;">Condición:</div><div>5 días</div>
                        </div>
                    </div>
                    <div style="flex: 1;">
                        <h3 style="font-size: 14px; border-bottom: 1px solid #000; padding-bottom: 5px; margin-bottom: 10px; color: #000;">Datos de Envío</h3>
                        <div style="display: grid; grid-template-columns: 100px auto; font-size: 12px; row-gap: 4px;">
                            <div style="font-weight: bold; color: #000;">Dirección:</div><div>${auxdireccion}</div>
                            <div style="font-weight: bold; color: #000;">Comuna:</div><div>${auxcomuna}</div>
                            <div style="font-weight: bold; color: #000;">Teléfono:</div><div>${auxfono}</div>
                            ${brokerExterno && primeraClave && respuesta[primeraClave].cliente
            ? `
                            <div style="font-weight: bold; color: #000;">Cliente Real:</div><div>${respuesta[primeraClave].cliente}</div>
                            `
            : ""
        }
                        </div>
                    </div>
                </div>

                <!-- Detalle de Productos/Servicios -->
                <div style="background: #eee; border: 1px solid #000; padding: 5px 15px; font-weight: bold; font-size: 12px; margin-bottom: 10px;">
                    DETALLE DE COBROS
                </div>

                <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 11px; color: #000;">
                    <thead>
                        <tr style="background: #eee; border-bottom: 2px solid #000; text-align: left;">
                        <th style="padding: 8px; width: 50px; border: 1px solid #000;">CANT.</th>
                        <th style="padding: 8px; border: 1px solid #000;">DESCRIPCIÓN / NAVE</th>
                        <th style="padding: 8px; width: 100px; border: 1px solid #000;">REF.</th>
                        <th style="padding: 8px; width: 50px; border: 1px solid #000;">SOLICITUD</th>
                            <th style="padding: 8px; width: 100px; text-align: right; border: 1px solid #000;">UNITARIO</th>
                            <th style="padding: 8px; width: 100px; text-align: right; border: 1px solid #000;">TOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${auxdet}
                    </tbody>
                </table>

                <!-- Bloque de Totales -->
                <div style="display: flex; justify-content: flex-end;">
                    <table style="width: 250px; border-collapse: collapse; font-size: 13px; border: 1px solid #000;">
                        <tr style="background: #000; color: white;">
                            <td style="padding: 10px; font-weight: bold;">TOTAL A PAGAR</td>
                            <td style="padding: 10px; text-align: right; font-weight: bold; font-size: 16px;">$${Number(auxtot).toLocaleString("es-CL")}</td>
                        </tr>
                    </table>
                </div>

                <!-- Footer / Pie de página -->
                <div style="margin-top: 40px; padding-top: 15px; border-top: 1px solid #000; font-size: 10px; color: #000; text-align: left; display: flex; justify-content: space-between;">
                    <span>ORIGINAL: CLIENTE — ${headerTitle}</span>
                    <span>Documento generado por MIHSystem</span>
                </div>
            </div>`;
    // Actualizamos los nuevos elementos visuales de la UI (Bootstrap 5.1)
    $("#indice_display").text(indice);
    $("#dsp-subtotal").text("$" + Number(auxtot).toLocaleString("es-CL"));
    $("#dsp-totalserv-display").text(
        "$" + Number(auxtot).toLocaleString("es-CL"),
    );

    $("#impdet2").html(documentoHtml);
    $("#dsp-totalserv").val(auxtot);
    feather.replace();
}
/**
 * Exporta la Nota de Cobro a PDF utilizando la librería especializada PdfExporter.
 * Captura el contenido inyectado en el contenedor #base.
 */
function imprimirLiq() {
    const elemento = document.getElementById("base");
    if (!elemento) return;

    try {
        if (typeof PdfExporter !== "undefined") {
            const originalDisplay = elemento.style.display;
            const originalPosition = elemento.style.position;
            const originalLeft = elemento.style.left;
            const originalWidth = elemento.style.width;

            // TRUCO PARA CAPTURA INVISIBLE:
            // Lo hacemos 'visible' para el motor de captura pero lo sacamos de la vista del usuario
            elemento.style.display = "block";
            elemento.style.position = "fixed";
            elemento.style.left = "-10000px";
            elemento.style.width = "816px";

            const miExportador = new PdfExporter({
                elementId: "base",
                filename: "NC_" + ($("#indice").val() || "documento"),
                html2pdfOptions: {
                    jsPDF: {
                        unit: "mm",
                        format: "letter",
                        orientation: "portrait",
                    },
                },
            });

            // USAMOS CAPTURA: Para asegurar fidelidad visual
            miExportador.download("captura");

            // Limpieza: Restauramos todo a su estado original
            setTimeout(() => {
                elemento.style.display = originalDisplay;
                elemento.style.position = originalPosition;
                elemento.style.left = originalLeft;
                elemento.style.width = originalWidth;
            }, 1500);
        } else {
            window.print();
        }
    } catch (error) {
        console.error("Error al exportar:", error);
    }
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

function cargaNotasdecobro() {
    let tabladsp = initDataTable("#tablaDetalle");
    matriz = new Array(1);
    matriz[0] = "obtnotasdecobro";
    respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        let displayBroker = respuesta[clave].broker;
        if (!displayBroker || displayBroker === "MIH") {
            displayBroker = "DIRECTO";
        }

        detDepActualizar =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btndetNotas(' +
            respuesta[clave].id +
            ')"><i data-feather="edit"></i></button>';

        tabladsp.row
            .add([
                respuesta[clave].id,
                respuesta[clave].ot,
                respuesta[clave].cliente,
                displayBroker,
                respuesta[clave].motonave,
                detDepActualizar,
            ])
            .draw(false);
    }
    feather.replace();
}

function btnReversarNota(id) {
    Swal.fire({
        title: "¿Estás seguro de REVERSAR?",
        text: "ADVERTENCIA: Este proceso no se puede deshacer. Las solicitudes volverán a estar disponibles para ser procesadas nuevamente en una nueva nota de cobro.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Sí, REVERSAR AHORA",
        cancelButtonText: "Cancelar",
    }).then((result) => {
        if (result.isConfirmed) {
            let matriz = new Array(1);
            matriz[0] = "reversarNota";
            matriz[1] = "id";
            matriz[2] = id;
            let respuesta = callAjax(
                matriz,
                "app/ajax/solicitudesdepago.ajax.php",
            );
            if (respuesta == "ok") {
                Swal.fire(
                    "¡Reversado!",
                    "La nota de cobro ha sido reversada y los ítems liberados con éxito.",
                    "success",
                ).then(() => {
                    window.location = "notasdecobro";
                });
            } else {
                Swal.fire(
                    "Error",
                    "No se pudo completar la reversión: " +
                    JSON.stringify(respuesta),
                    "error",
                );
            }
        }
    });
}

function cargasolicitudesdepagodetalle() {
    indice = $("#indice").val();

    let tabladsp = initDataTable("#tablaDetalle");
    matriz = new Array(1);
    matriz[0] = "obtsolicitidesdetalle";
    matriz[1] = "id";
    matriz[2] = indice;
    respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");

    if (respuesta == "SN") {
        return;
    }

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        auxestado = "EN PROCESO";

        if (respuesta[clave].estado == "1") {
            auxestado = "BORRADOR";
        }
        if (respuesta[clave].estado == "2") {
            auxestado = "CORREO ENVIADO";
        }
        if (respuesta[clave].estado == "3") {
            auxestado = "ANULADO";
        }
        if (respuesta[clave].estado == "4") {
            auxestado = "PAGADO";
        }
        ingresochck =
            '<center><input type="checkbox" id="auxcheck' +
            respuesta[clave].id +
            '"  value="valor" onchange="actenbd(' +
            respuesta[clave].id +
            ')"></center>';

        detDepActualizar =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActSolicitudpago(' +
            respuesta[clave].id +
            ')"><i data-feather="edit"></i></button>';
        tabladsp.row
            .add([
                ingresochck,
                respuesta[clave].ot,
                respuesta[clave].cliente,
                respuesta[clave].bookingfinal,
                respuesta[clave].cantidad,
                respuesta[clave].monto,
                auxestado,
                detDepActualizar,
            ])
            .draw(false);
    }
    feather.replace();
}

function btndetNotas(id) {
    window.location = "notasdecobro-detalle-" + id;
}

function btnEliNotacobro(id) {
    modalEliminar(
        "Eliminar",
        "¿Eliminar esta Nota de Cobro?",
        "eliminarnota",
        id,
    );
}

function eliminarnota(id) {
    let matriz = new Array(1);
    matriz[0] = "eliminarnota";
    matriz[1] = "id";
    matriz[2] = id;

    let respuesta = callAjax(matriz, "app/ajax/notasdecobro.ajax.php");

    window.location = "notasdecobro";
}

function btnDetalleNota(id) {
    window.location = "notasdecobro-detalle-" + id;
}

function cargaServiciosDetalle() {
    indice = $("#indice").val();

    respuesta = callAjaxSelect(
        "obtservicioscategoriaselect",
        "app/ajax/servicioscategoria.ajax.php",
    );
    $("#categoria").prepend(respuesta);

    const select = document.getElementById("categoria");
    select.remove(1);

    matriz = new Array(1);
    matriz[0] = "obtDetalle";
    matriz[1] = "indice";
    matriz[2] = indice;

    respuesta = callAjax(matriz, "app/ajax/servicios.ajax.php");

    let tabladsp = initDataTable("#table_servicios");
    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];
        // en caso de despliegue de precio => respuesta[clave].precioitem
        let detDepBorrar =
            '<button class="btn btn-datatable btn-icon " type="button" onclick="btnEliServicio(' +
            respuesta[clave].id +
            ')"><i data-feather="trash-2"></i></button>';
        tabladsp.row
            .add([
                respuesta[clave].nombreitem,
                respuesta[clave].nombrecategoria,
                respuesta[clave].nombresubcategoria,
                detDepBorrar,
            ])
            .draw(false);
    }
    feather.replace();
}
