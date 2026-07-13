function btnElifacturamemo(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "Se eliminará esta factura del memo. Esta acción desvinculará el documento del memo actual.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar factura!',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            eliminarfacturamemo(id);
        }
    });
}
function eliminarfacturamemo(id) {
    let matriz = new Array(5);
    matriz[0] = "eliminarfacturasmemo";
    matriz[1] = "id";
    matriz[2] = id;

    console.log(`[MemoDetalle] Solicitando eliminación individual de factura ID: ${id}`);
    const respuesta = callAjax(matriz, "app/ajax/memo.ajax.php");

    if (respuesta && respuesta.status == 200) {
        console.log(`[MemoDetalle] Factura ID: ${id} desvinculada exitosamente.`);
        Swal.fire(
            'Eliminada!',
            'La factura ha sido eliminada del memo.',
            'success'
        ).then(() => {
            const indice = $("#indice").val();
            window.location = "memo-detalle-" + indice;
        });
    } else {
        console.error(`[MemoDetalle] Error al eliminar factura ID: ${id}. Respuesta:`, respuesta);
        Swal.fire(
            'Error!',
            'Hubo un problema al intentar eliminar la factura del memo.',
            'error'
        );
    }
}

function btnElinotamemo(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "Se eliminará esta nota de cobro del memo. Esta acción desvinculará el documento del memo actual.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar nota!',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            eliminarnotamemo(id);
        }
    });
}
function eliminarnotamemo(id) {
    let matriz = new Array(5);
    matriz[0] = "eliminarnotamemo";
    matriz[1] = "id";
    matriz[2] = id;

    console.log(`[MemoDetalle] Solicitando eliminación individual de nota de cobro ID: ${id}`);
    const respuesta = callAjax(matriz, "app/ajax/memo.ajax.php");

    if (respuesta && respuesta.status == 200) {
        console.log(`[MemoDetalle] Nota de cobro ID: ${id} desvinculada exitosamente.`);
        Swal.fire(
            'Eliminada!',
            'La nota de cobro ha sido eliminada del memo.',
            'success'
        ).then(() => {
            const indice = $("#indice").val();
            window.location = "memo-detalle-" + indice;
        });
    } else {
        console.error(`[MemoDetalle] Error al eliminar nota de cobro ID: ${id}. Respuesta:`, respuesta);
        Swal.fire(
            'Error!',
            'Hubo un problema al intentar eliminar la nota de cobro del memo.',
            'error'
        );
    }
}
/**
 * Inicializa y coordina la carga del detalle del Memo (Facturas y Notas de Cobro).
 * Valida permisos de borrado y genera la vista de impresión.
 */
function dspdetalle() {
    const id = $("#indice").val();
    const puedeBorrar = (typeof auxPermBorrar !== "undefined" && auxPermBorrar == 1);

    console.log(`[MemoDetalle] Inicializando carga para Memo ID: ${id}. Permiso de borrado: ${puedeBorrar}`);

    // 1. Obtener datos básicos del encabezado del Memo
    const memoData = obtenerDatosMemo(id);
    const auxcliente = memoData.cliente;
    const fechaMemo = memoData.fecha;

    // 2. Cargar listado de Facturas asociadas
    const resFacturas = cargarFacturasMemo(id, auxcliente, puedeBorrar);

    // 3. Cargar listado de Notas de Cobro asociadas
    const resNotas = cargarNotasMemo(id, auxcliente, puedeBorrar);

    // 4. Consolidar montos y registros para renderizado
    const auxtot = resFacturas.total + resNotas.total;
    const auxdet = resFacturas.html + resNotas.html;
    const broker_id = resFacturas.broker_id || resNotas.broker_id;
    const rutexportador = resFacturas.rutexportador || resNotas.rutexportador;

    console.log(`[MemoDetalle] Totales calculados - General: $${auxtot.toLocaleString("es-CL")}. Items consolidados: ${resFacturas.total > 0 ? "Facturas " : ""}${resNotas.total > 0 ? "Notas" : ""}`);

    // 5. Cargar información de contacto relacional del cliente
    const clienteData = cargarDetallesCliente(broker_id, rutexportador, auxcliente);

    // 6. Generar plantilla HTML final para exportación/impresión
    generarHtmlImpresion(id, fechaMemo, clienteData, auxdet, auxtot);

    // 7. Renderizar íconos Feather en las filas dinámicas de DataTables
    if (typeof feather !== "undefined") {
        feather.replace();
    }
}

/**
 * Obtiene el cliente y la fecha del Memo.
 * @param {string|number} id - ID del Memo.
 * @returns {{cliente: string, fecha: string}} Datos de cabecera.
 */
function obtenerDatosMemo(id) {
    const matrizMemos = ["obtmemoscreados"];
    const allMemos = callAjax(matrizMemos, "app/ajax/memo.ajax.php");
    let auxcliente = "CLIENTE DESCONOCIDO";
    let fechaMemo = "";

    if (allMemos && Object.keys(allMemos).length > 0) {
        for (let key in allMemos) {
            if (allMemos[key].id == id) {
                auxcliente = allMemos[key].cliente;
                fechaMemo = allMemos[key].fecha || "";
                break;
            }
        }
    }

    if (!fechaMemo) {
        const fecha = new Date();
        const dia = String(fecha.getDate()).padStart(2, "0");
        const mes = String(fecha.getMonth() + 1).padStart(2, "0");
        const anio = fecha.getFullYear();
        fechaMemo = `${dia}-${mes}-${anio}`;
    } else {
        if (fechaMemo.includes("-") && fechaMemo.split("-")[0].length === 4) {
            const p = fechaMemo.split("-");
            fechaMemo = `${p[2]}-${p[1]}-${p[0]}`;
        }
    }

    return { cliente: auxcliente, fecha: fechaMemo };
}

/**
 * Carga las Facturas asociadas en el DataTable y genera el HTML para impresión.
 * @param {string|number} id - ID del Memo.
 * @param {string} auxcliente - Nombre de cliente.
 * @param {boolean} puedeBorrar - Permiso de eliminación.
 * @returns {{html: string, total: number, broker_id: number|null, rutexportador: string}}
 */
function cargarFacturasMemo(id, auxcliente, puedeBorrar) {
    const tabladspfacturas = initTableHTML("#tablaFacturas");
    tabladspfacturas.clear();

    const matrizf = ["obtfacturasmemo", "id", id];
    const respuestafacturas = callAjax(matrizf, "app/ajax/memo.ajax.php");

    let auxdet = "";
    let auxtot = 0;
    let broker_id = null;
    let rutexportador = "";

    if (!respuestafacturas || respuestafacturas.total_registros === 0) {
        console.log(`[MemoDetalle] No se encontraron facturas activas para Memo ID: ${id}`);
        $("#tablaDetalleHonorariosDspX1").hide();
    } else {
        $("#tablaDetalleHonorariosDspX1").show();
        const clavesfacturas = Object.keys(respuestafacturas);

        auxdet += `<tr>
             <td style="font-weight: bold; padding: 5px;">FACTURA</td>
             <td style="font-weight: bold; padding: 5px;">CLIENTE</td>
             <td style="font-weight: bold; text-align: right; padding: 5px;">VALOR</td>
         </tr>`;

        if (clavesfacturas.length > 0) {
            const primeraClaveF = clavesfacturas[0];
            broker_id = respuestafacturas[primeraClaveF].broker_id ?? null;
            rutexportador = respuestafacturas[primeraClaveF].rutexportador || "";
        }

        for (let i = 0; i < clavesfacturas.length; i++) {
            const clave = clavesfacturas[i];
            const disabledAttr = puedeBorrar ? "" : "disabled";
            const clickEvent = puedeBorrar ? `onclick="btnElifacturamemo(${respuestafacturas[clave].id})"` : "";
            const detDepBorrar = `<button class="btn btn-danger btn-xs" type="button" ${clickEvent} ${disabledAttr}>ELIMINAR</button>`;

            const valFact = parseInt(respuestafacturas[clave].total || 0);
            const _brokerIdF = respuestafacturas[clave].broker_id;
            const _esExternoF = (_brokerIdF !== null && _brokerIdF !== undefined && _brokerIdF !== "" && String(_brokerIdF) !== "1");
            const _textoClienteF = _esExternoF ? auxcliente : "DIRECTO";

            tabladspfacturas.row.add([
                formatDocumentNumber(respuestafacturas[clave].documento_formatado || respuestafacturas[clave].factura),
                `$ ${valFact.toLocaleString("es-CL")}`,
                detDepBorrar,
            ]).draw(false);

            auxdet += `<tr>
                <td style="padding: 2px 5px;">${formatDocumentNumber(respuestafacturas[clave].documento_formatado || respuestafacturas[clave].factura)}</td>
                <td style="padding: 2px 5px;">${_textoClienteF}</td>
                <td style="text-align: right; padding: 2px 5px;">$ ${valFact.toLocaleString("es-CL")}</td>
             </tr>`;
            auxtot += valFact;
        }
        auxdet += `<tr><td colspan="3" style="padding: 10px;"></td></tr>`;
    }

    return { html: auxdet, total: auxtot, broker_id: broker_id, rutexportador: rutexportador };
}

/**
 * Carga las Notas de Cobro asociadas en el DataTable y genera el HTML para impresión.
 * @param {string|number} id - ID del Memo.
 * @param {string} auxcliente - Nombre de cliente.
 * @param {boolean} puedeBorrar - Permiso de eliminación.
 * @returns {{html: string, total: number, broker_id: number|null, rutexportador: string}}
 */
function cargarNotasMemo(id, auxcliente, puedeBorrar) {
    const tabladspnotas = initTableHTML("#tablaNotas");
    tabladspnotas.clear();

    const matrizn = ["obtnotasmemo", "id", id];
    const respuestanotas = callAjax(matrizn, "app/ajax/memo.ajax.php");

    let auxdet = "";
    let auxtot = 0;
    let broker_id = null;
    let rutexportador = "";

    if (!respuestanotas || respuestanotas.total_registros === 0) {
        console.log(`[MemoDetalle] No se encontraron notas activas para Memo ID: ${id}`);
        $("#tablaDetalleHonorariosDspX2").hide();
    } else {
        $("#tablaDetalleHonorariosDspX2").show();
        const clavesnotas = Object.keys(respuestanotas);

        auxdet += `<tr>
             <td style="font-weight: bold; padding: 5px;">NOTA COBRO</td>
             <td style="font-weight: bold; padding: 5px;">CLIENTE</td>
             <td style="font-weight: bold; text-align: right; padding: 5px;">VALOR</td>
         </tr>`;

        if (clavesnotas.length > 0) {
            const primeraClaveN = clavesnotas[0];
            broker_id = respuestanotas[primeraClaveN].broker_id ?? null;
            rutexportador = respuestanotas[primeraClaveN].rutexportador || "";
        }

        for (let i = 0; i < clavesnotas.length; i++) {
            const clavenota = clavesnotas[i];
            const disabledAttr = puedeBorrar ? "" : "disabled";
            const clickEvent = puedeBorrar ? `onclick="btnElinotamemo(${respuestanotas[clavenota].id})"` : "";
            const detDepBorrar = `<button class="btn btn-danger btn-xs" type="button" ${clickEvent} ${disabledAttr}>ELIMINAR</button>`;

            const valNota = parseInt(respuestanotas[clavenota].total || 0);
            const _brokerIdN = respuestanotas[clavenota].broker_id;
            const _esExternoN = (_brokerIdN !== null && _brokerIdN !== undefined && _brokerIdN !== "" && String(_brokerIdN) !== "1");
            const _textoClienteN = _esExternoN ? auxcliente : "DIRECTO";

            tabladspnotas.row.add([
                formatDocumentNumber(respuestanotas[clavenota].documento_formatado || respuestanotas[clavenota].id),
                `$ ${valNota.toLocaleString("es-CL")}`,
                detDepBorrar,
            ]).draw(false);

            auxdet += `<tr>
                <td style="padding: 2px 5px;">${formatDocumentNumber(respuestanotas[clavenota].documento_formatado || "N° " + respuestanotas[clavenota].id)}</td>
                <td style="padding: 2px 5px;">${_textoClienteN}</td>
                <td style="text-align: right; padding: 2px 5px;">$ ${valNota.toLocaleString("es-CL")}</td>
             </tr>`;
            auxtot += valNota;
        }
        auxdet += `<tr><td colspan="3" style="padding: 10px;"></td></tr>`;
    }

    return { html: auxdet, total: auxtot, broker_id: broker_id, rutexportador: rutexportador };
}

/**
 * Obtiene los detalles de contacto relacionales del cliente cruzando Broker y Exportador.
 * @param {number|null} broker_id - ID de Broker.
 * @param {string} rutexportador - RUT de Exportador.
 * @param {string} auxcliente - Cliente predeterminado.
 * @returns {object} Información estructurada del cliente.
 */
function cargarDetallesCliente(broker_id, rutexportador, auxcliente) {
    const esBrokerExterno = (id) => (id !== null && id !== undefined && id !== "" && String(id) !== "1");
    const brokerExterno = esBrokerExterno(broker_id);

    let displayCliente = auxcliente;
    let displayRut = "";
    let displayCorreo = "S/I";
    let displayDireccion = "S/I";
    let displayComuna = "S/I";
    let displayFono = "S/I";
    let displayClienteReal = "";

    if (broker_id !== null && broker_id !== undefined && broker_id !== "") {
        console.log(`[MemoDetalle] Evaluando Broker ID: ${broker_id} (Externo: ${brokerExterno}). Exportador: ${rutexportador}`);
        let targetRut = "";
        let targetId = "";

        // Si el Broker no es externo, se utiliza el RUT del exportador directo
        // para obtener los datos de facturación del cliente en la impresión.
        if (!brokerExterno) {
            if (rutexportador) targetRut = rutexportador;
        } else {
            // Si es Broker externo, se consulta el detalle del Broker para obtener
            // el titular asociado (cliente principal para el cobro).
            const respBroker = callAjax(["obtBrokerdet", "id", broker_id], "app/ajax/broker.ajax.php");
            if (respBroker && respBroker.status == 200 && respBroker.detalle && respBroker.detalle.length > 0) {
                const titularId = respBroker.detalle[0].titular;
                if (titularId && titularId != "0") targetId = titularId;
            }
            // Si no se encuentra un titular en el Broker, se utiliza el RUT del exportador
            // como plan de respaldo para no perder los datos de facturación.
            if (!targetId && rutexportador) targetRut = rutexportador;
            displayClienteReal = auxcliente;
        }

        // Una vez definido el identificador del cliente (RUT o ID), se realiza la consulta
        // a la API de clientes para rellenar la ficha del documento de impresión.
        if (targetRut || targetId) {
            let respCliente = null;
            if (targetRut) {
                respCliente = callAjax(["obtclienteporrut", "rut", targetRut], "app/ajax/clientes.ajax.php");
            } else if (targetId) {
                respCliente = callAjax(["obtcliente", "id", targetId], "app/ajax/clientes.ajax.php");
            }

            // Mapeo detallado de campos requeridos para la correcta impresión en PDF/Excel.
            // Si esta resolución falla o se altera la lógica, se mostrarán valores genéricos
            // o vacíos, afectando directamente la validez del documento impreso/exportado.
            if (respCliente && respCliente.status == 200 && respCliente.detalle && respCliente.detalle.length > 0) {
                const clientData = respCliente.detalle[0];
                displayCliente = clientData.razon || clientData.nombre;
                displayRut = clientData.rut;
                displayCorreo = clientData.mailcliente || clientData.mail || "S/I";

                let fullAddress = clientData.direccion || "";
                if (clientData.nombrecomuna) fullAddress += `, ${clientData.nombrecomuna}`;

                displayDireccion = fullAddress || "S/I";
                displayComuna = clientData.nombrecomuna || "S/I";
                displayFono = clientData.fono ? clientData.fono : "S/I";
                console.log(`[MemoDetalle] Mapeo de cliente exitoso: ${displayCliente} (RUT: ${displayRut})`);
            } else {
                console.warn("[MemoDetalle] Fallo al extraer datos del cliente desde la API.");
            }
        }
    }

    return {
        displayCliente,
        displayRut,
        displayCorreo,
        displayDireccion,
        displayComuna,
        displayFono,
        displayClienteReal,
        brokerExterno
    };
}

/**
 * Genera e inyecta la plantilla HTML estructurada del Memo en la sección de impresión.
 * @param {string|number} id - ID del Memo.
 * @param {string} fechaFormateada - Fecha de emisión.
 * @param {object} clienteData - Datos formateados del cliente.
 * @param {string} detalleHtml - Detalle consolidado en filas HTML.
 * @param {number} totalGeneral - Monto acumulado final.
 */
function generarHtmlImpresion(id, fechaFormateada, clienteData, detalleHtml, totalGeneral) {
    const headerTitle = window.EMISOR_TITLE || "AGENCIA DE EMBARQUES MIH SPA";
    const headerRut = window.EMISOR_RUT || "RUT: 76.617.109-5";
    const headerAddress = window.EMISOR_ADDRESS || "ALMIRANTE SEÑORET 70 OF. 51, VALPARAÍSO";
    const headerPhone = window.EMISOR_PHONE || "Fono: +56 32 335 1074";
    const headerLogo = typeof resolveAssetUrl === "function"
        ? resolveAssetUrl(window.EMISOR_LOGO || "/assets/images/logo-mih.png")
        : (window.BASE_URL || "") + (window.EMISOR_LOGO || "/assets/images/logo-mih.png");
    const headerLogoHtml = `<img src="${headerLogo}" crossorigin="anonymous" alt="Logo" style="width: 90px; height: auto;">`;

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
                        <h2 style="margin: 0; font-size: 14px; color: #000; text-transform: uppercase; letter-spacing: 1px;">Memo de Documentos</h2>
                        <div class="num" style="font-size: 24px; font-weight: bold; color: #000;">N° ${id}</div>
                    </div>
                </div>

                <div style="background: #000; color: white; padding: 8px 15px; font-weight: bold; font-size: 13px; text-transform: uppercase; margin-bottom: 20px; border-radius: 3px;">
                    ENVÍO DE DOCUMENTOS Y COBROS
                </div>

                <!-- Bloque de Datos -->
                <div style="display: flex; justify-content: space-between; gap: 30px; margin-bottom: 25px;">
                    <div style="flex: 1;">
                        <h3 style="font-size: 14px; border-bottom: 1px solid #000; padding-bottom: 5px; margin-bottom: 10px; color: #000;">Datos del Cliente</h3>
                        <div style="display: grid; grid-template-columns: 120px auto; font-size: 12px; row-gap: 4px;">
                            <div style="font-weight: bold; color: #000;">Razón Social:</div><div>${clienteData.displayCliente}</div>
                            <div style="font-weight: bold; color: #000;">RUT Cliente:</div><div>${clienteData.displayRut}</div>
                            <div style="font-weight: bold; color: #000;">Email:</div><div>${clienteData.displayCorreo}</div>
                            <div style="font-weight: bold; color: #000;">Condición:</div><div>5 días</div>
                        </div>
                    </div>
                    <div style="flex: 1;">
                        <h3 style="font-size: 14px; border-bottom: 1px solid #000; padding-bottom: 5px; margin-bottom: 10px; color: #000;">Datos de Envío</h3>
                        <div style="display: grid; grid-template-columns: 100px auto; font-size: 12px; row-gap: 4px;">
                            <div style="font-weight: bold; color: #000;">Dirección:</div><div>${clienteData.displayDireccion}</div>
                            <div style="font-weight: bold; color: #000;">Comuna:</div><div>${clienteData.displayComuna}</div>
                            <div style="font-weight: bold; color: #000;">Teléfono:</div><div>${clienteData.displayFono}</div>
                            ${clienteData.brokerExterno && clienteData.displayClienteReal ? `<div style="font-weight: bold; color: #000;">Cliente Real:</div><div>${clienteData.displayClienteReal}</div>` : ""}
                        </div>
                    </div>
                </div>

                <!-- Detalle de Productos/Servicios -->
                <div style="background: #eee; border: 1px solid #000; padding: 5px 15px; font-weight: bold; font-size: 12px; margin-bottom: 10px;">
                    DETALLE DE DOCUMENTOS
                </div>

                <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 11px; color: #000;">
                    <thead>
                        <tr style="background: #eee; border-bottom: 2px solid #000; text-align: left;">
                        <th style="padding: 8px; border: 1px solid #000;">DOCUMENTO</th>
                        <th style="padding: 8px; border: 1px solid #000;">CLIENTE</th>
                        <th style="padding: 8px; width: 100px; text-align: right; border: 1px solid #000;">VALOR</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${detalleHtml}
                    </tbody>
                </table>

                <!-- Bloque de Totales -->
                <div style="display: flex; justify-content: flex-end;">
                    <table style="width: 250px; border-collapse: collapse; font-size: 13px; border: 1px solid #000;">
                        <tr style="background: #000; color: white;">
                            <td style="padding: 10px; font-weight: bold;">TOTAL GENERAL</td>
                            <td style="padding: 10px; text-align: right; font-weight: bold; font-size: 16px;">$ ${Number(totalGeneral).toLocaleString("es-CL")}</td>
                        </tr>
                    </table>
                </div>

                <!-- Footer / Pie de página -->
                <div style="margin-top: 40px; padding-top: 15px; border-top: 1px solid #000; font-size: 10px; color: #000; text-align: left; display: flex; justify-content: space-between;">
                    <span>ORIGINAL: CLIENTE — ${headerTitle}</span>
                    <span>Documento generado por MIHSystem</span>
                </div>
            </div>`;

    $("#impdet2").html(documentoHtml);
}

function imprimirLiq() {
    const elemento = document.getElementById("base");
    if (!elemento) return;

    try {
        if (typeof PdfExporter !== "undefined") {
            const originalDisplay = elemento.style.display;
            const originalPosition = elemento.style.position;
            const originalLeft = elemento.style.left;
            const originalWidth = elemento.style.width;

            // Mostrar invisible para el PdfExporter
            elemento.style.display = "block";
            elemento.style.position = "fixed";
            elemento.style.left = "-10000px";
            elemento.style.width = "816px";

            const miExportador = new PdfExporter({
                elementId: "base",
                filename: "Memo_" + ($("#indice").val() || "documento"),
                html2pdfOptions: {
                    jsPDF: {
                        unit: "mm",
                        format: "letter",
                        orientation: "portrait",
                    },
                },
            });

            miExportador.download("captura");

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

function cargaMemosCreados() {
    console.log("[Memo] Cargando memos creados...");
    let tabladsp = initDataTable("#tablaMemo", { pageLength: 25 });

    let matriz = new Array(5);
    matriz[0] = "obtmemoscreados";

    respuesta = callAjax(matriz, "app/ajax/memo.ajax.php");

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();

    if (respuesta["status"] == "404" || respuesta["status"] == 404) {
        console.log("[Memo] No se encontraron memos creados.");
        return;
    }

    console.log(`[Memo] Memos creados recuperados: ${claves.length}`);
    let auxstatus = ""; // Variable para el estado del banco.
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];
        detDepActualizar =
            '<button class="btn btn-outline-success btn-xs text-uppercase" type="button" onclick="btndetalle(' +
            respuesta[clave].id +
            ')">Detalle</button>';

        // Carga el ID real en 'value' y añade la clase 'checkExport'
        tabladsp.row
            .add([
                respuesta[clave].id,
                respuesta[clave].cliente,
                respuesta[clave].fecha,
                detDepActualizar,
            ])
            .draw(false);
    }

    // Reemplaza los íconos con Feather Icons (si los estás utilizando)
    feather.replace();
    console.log("[Memo] Renderizado de tabla de memos creados finalizado.");
}
function btndetalle(id) {
    window.location = "memo-detalle-" + id;
}

function formatDocumentNumber(docStr) {
    if (!docStr) return docStr;
    // Agrega un guion después de los primeros 4 caracteres si coinciden con un prefijo de 2 letras y 2 números
    return String(docStr).replace(/^(NK\d{2}|LT\d{2})(\d+)$/, "$1-$2");
}

/**
 * Carga el listado de documentos pendientes (Facturas/Notas) disponibles para asociar a un Memo.
 * Utiliza un loader temporal para asegurar la fluidez visual en el dibujado de DataTables.
 */
function cargaMemo() {
    // 1. Mostramos la pantalla de carga inmediatamente
    document.getElementById("loadingScreen").style.display = "block";
    console.log("[Memo] Iniciando carga de documentos pendientes...");

    // 2. Usamos setTimeout (aunque sea de 50ms) para darle tiempo al navegador
    // de pintar visualmente el bloqueo antes de que comience la carga pesada.
    setTimeout(function () {
        let tabladsp = initDataTable("#tablaMemo", { pageLength: 25 });

        let matriz = new Array(5);
        matriz[0] = "obtmemo";

        // Tu llamada AJAX (que asumo es síncrona)
        respuesta = callAjax(matriz, "app/ajax/memo.ajax.php");

        let claves = Object.keys(respuesta);
        tabladsp.clear().draw();

        if (respuesta["status"] == "404" || respuesta["status"] == 404) {
            console.log("[Memo] No se encontraron documentos pendientes para asociar.");
            document.getElementById("loadingScreen").style.display = "none";
            return;
        }

        console.log(`[Memo] Se encontraron ${claves.length} documentos pendientes.`);
        let auxstatus = "";
        for (let i = 0; i < claves.length; i++) {
            let clave = claves[i];

            detDepActualizar =
                '<button class="btn btn-outline-success btn-xs text-uppercase" type="button" onclick="btndetalle(' +
                respuesta[clave].id +
                ')">Detalle</button>';

            // Determinar el prefijo del documento dinámicamente desde el backend (PrefixDictionary).
            // Si el backend no envía el prefijo, se aplica fallback según tipo (NK01 para Notas, LT01 para Facturas).
            const prefijoDoc = respuesta[clave].prefijo
                ? (respuesta[clave].prefijo + "-")
                : (respuesta[clave].tipo == "Nota" ? "NK01-" : "LT01-");

            tabladsp.row
                .add([
                    '<center><div class="d-inline-flex align-items-center"><input type="checkbox" class="checkExport" id="auxcheck_' +
                    respuesta[clave].tipo + '_' + respuesta[clave].id +
                    '" value="' +
                    respuesta[clave].id +
                    '" onchange="actmemo(\'' +
                    respuesta[clave].tipo + '_' + respuesta[clave].id +
                    '\')"><label class="mb-0 ms-2 cursor-pointer fw-bold" for="auxcheck_' + respuesta[clave].tipo + '_' + respuesta[clave].id + '">' + prefijoDoc + respuesta[clave].id + '</label></div></center>',
                    respuesta[clave].cliente,
                    respuesta[clave].documento,
                    respuesta[clave].tipo == 'Nota' ? 'NOTA DE COBRO' : 'LIQUIDACION',
                    respuesta[clave].ot,
                    '<div class="text-end">' + '$ ' + new Intl.NumberFormat('es-CL').format(respuesta[clave].total || 0) + '</div>',
                ])
                .draw(false);
        }

        // Reemplaza los íconos con Feather Icons
        feather.replace();

        // 3. Una vez terminado todo el procesamiento y dibujado, ocultamos la pantalla de carga
        document.getElementById("loadingScreen").style.display = "none";
        console.log("[Memo] Carga y renderizado de tabla finalizado exitosamente.");
    }, 50); // 50 milisegundos son suficientes para asegurar el renderizado en el DOM
}
function actmemo(id) { }

function procesarMemo() {
    // 1. Mostramos la pantalla de carga inmediatamente
    document.getElementById("loadingScreen").style.display = "block";
    console.log("[Memo] Generando nuevo Memo de Documentos...");

    // 2. Pausamos un instante para permitir que el navegador dibuje el "loading"
    setTimeout(function () {
        let table = $("#tablaMemo").DataTable();

        const seleccionados = [];
        const clientesUnicos = new Set();

        table.rows().every(function (rowIdx, tableLoop, rowLoop) {
            const node = this.node();

            if (!node) return;

            const checkbox = node.querySelector(".checkExport");

            if (checkbox && checkbox.checked) {
                const id = checkbox.value;
                const datosFila = this.data();
                const cliente = datosFila[1]; // Índice 1 es Cliente
                const tipo = datosFila[3]; // Índice 3 es Tipo

                seleccionados.push({
                    id: id,
                    tipo: tipo,
                    cliente: cliente,
                });

                if (cliente) {
                    clientesUnicos.add(cliente);
                }
            }
        });

        console.log("[Memo] Ítems seleccionados para agrupar:", seleccionados);
        console.log("[Memo] Clientes únicos detectados:", Array.from(clientesUnicos));

        // --- VALIDACIONES ---

        // Si no hay clientes seleccionados
        if (clientesUnicos.size == 0) {
            console.warn("[Memo] Validación fallida: No se seleccionó ningún documento.");
            document.getElementById("loadingScreen").style.display = "none"; // Ocultamos el loader
            alert("Debe seleccionar al menos un cliente para generar memo");
            return; // Detiene la ejecución aquí
        }

        // Si hay más de un cliente seleccionado
        if (clientesUnicos.size > 1) {
            console.warn("[Memo] Validación fallida: Intento de mezclar múltiples clientes en un solo memo.");
            document.getElementById("loadingScreen").style.display = "none"; // Ocultamos el loader
            alert("Solo puede generar memo para un cliente a la vez");
            return; // Detiene la ejecución aquí
        }

        // --- CONTINÚA PROCESO MEMO (Si pasa las validaciones, llega acá) ---
        let clienteSeleccionado = clientesUnicos.values().next().value;
        console.log(`[Memo] Cliente validado: ${clienteSeleccionado}. Iniciando creación del registro en backend.`);

        // Registro memo
        let matriz = new Array(3);
        matriz[0] = "nuevomemo";
        matriz[1] = "cliente";
        matriz[2] = clienteSeleccionado;

        let respuesta = callAjax(matriz, "app/ajax/memo.ajax.php");
        let idmemo = respuesta[0].id;

        console.log(`[Memo] Registro de Memo exitoso. ID Asignado: ${idmemo}`);

        // Registro detalle memo
        seleccionados.forEach((item, index) => {
            console.log(`[Memo] Asociando ítem ${index + 1}/${seleccionados.length}: ID: ${item.id} | Tipo: ${item.tipo} | Cliente: ${item.cliente} -> Memo: ${idmemo}`);

            if (item.tipo == "NOTA DE COBRO" || item.tipo == "Nota") {
                let idsArray = String(item.id).split(",");
                idsArray.forEach((singleId) => {
                    let matrizNota = new Array(5);
                    matrizNota[0] = "registrarmemonota";
                    matrizNota[1] = "id";
                    matrizNota[2] = singleId;
                    matrizNota[3] = "memo";
                    matrizNota[4] = idmemo;
                    callAjax(matrizNota, "app/ajax/memo.ajax.php");
                });
            }

            if (item.tipo == "LIQUIDACION" || item.tipo == "Factura") {
                let idsArray = String(item.id).split(",");
                idsArray.forEach((singleId) => {
                    let matrizFactura = new Array(5);
                    matrizFactura[0] = "registrarmemofactura";
                    matrizFactura[1] = "id";
                    matrizFactura[2] = singleId;
                    matrizFactura[3] = "memo";
                    matrizFactura[4] = idmemo;
                    callAjax(matrizFactura, "app/ajax/memo.ajax.php");
                });
            }
        });

        console.log(`[Memo] Todo el detalle se ha asociado con éxito. Redirigiendo a memo-detalle-${idmemo}...`);
        // NOTA: No ocultamos el "loadingScreen" aquí porque la línea siguiente
        // redirige la página. Es mejor dejar el bloqueo visible para que el usuario
        // vea que está "cargando" la nueva sección mientras el navegador procesa el cambio.
        window.location = "memo-detalle-" + idmemo;
    }, 50); // Fin del setTimeout
}

function btndetalle(id) {
    window.location = "memo-detalle-" + id;
}
$(document).ready(function () {
    $("#fechaInicio, #fechaFin")
        .off("change")
        .on("change", function () {
            cargaMemo();
        });
});

function descargarExcelMemo() {
    let id = $("#indice").val();
    if (!id) {
        alert("Error: No se encontró el ID del Memo.");
        return;
    }

    const formData = new FormData();
    formData.append("descargar_excel_memo", "true");
    formData.append("id", id);

    fetch(window.location.origin + "/app/ajax/memo.ajax.php", {
        method: "POST",
        body: formData,
        credentials: "same-origin",
    })
        .then(async (response) => {
            if (!response.ok) {
                let errText = await response.text();
                console.error("Error response:", errText);
                throw new Error("HTTP " + response.status);
            }
            return response.blob();
        })
        .then((blob) => {
            if (blob.type === "text/html" || blob.size < 1000) {
                blob.text().then((text) =>
                    console.error("Error en contenido binario:", text),
                );
                alert("El archivo generado no es válido. Revisa la consola.");
                return;
            }

            const url = window.URL.createObjectURL(blob);
            const a = document.createElement("a");
            a.style.display = "none";
            a.href = url;
            a.download = "Memo_" + id + ".xlsx";
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);
        })
        .catch((error) => {
            console.error("Error al generar el documento:", error);
            alert("Hubo un error al generar el documento. Revisa la consola.");
        });
}

function btnRevertirMemo() {
    let id = $("#indice").val();

    Swal.fire({
        title: '¿Estás seguro?',
        text: "Al revertir este memo, se liberarán todas las facturas y notas de cobro asociadas. ¡Esta acción no se puede deshacer!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, revertir memo!',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            let matriz = new Array(1);
            matriz[0] = "revertirmemo";
            matriz[1] = "id";
            matriz[2] = id;

            let respuesta = callAjax(matriz, "app/ajax/memo.ajax.php");

            if (respuesta["status"] == "200") {
                Swal.fire(
                    'Revertido!',
                    'El memo ha sido revertido exitosamente.',
                    'success'
                ).then(() => {
                    window.location = "memo";
                });
            } else {
                Swal.fire(
                    'Error!',
                    'Hubo un problema al intentar revertir el memo.',
                    'error'
                );
            }
        }
    })
}
