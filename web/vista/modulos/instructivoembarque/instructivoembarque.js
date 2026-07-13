/**
 * Wrappers seguros para console condicionados por el Rol del Usuario
 */
const DEBUG_MODE = (typeof window.USER_ROLE !== "undefined" && window.USER_ROLE === "1");
const formatArgs = (args) => {
    if (typeof args[0] === 'string' && !args[0].startsWith('[')) {
        args[0] = '[Instructivo] ' + args[0];
    } else if (typeof args[0] !== 'string') {
        args.unshift('[Instructivo]');
    }
    return args;
};
const debugLog = function (...args) { if (DEBUG_MODE) console.log(...formatArgs(args)); };
const debugError = function (...args) { if (DEBUG_MODE) console.error(...formatArgs(args)); };
const debugInfo = function (...args) { if (DEBUG_MODE) console.info(...formatArgs(args)); };

/**
 * Función para gestionar la navegación entre diferentes paneles en la interfaz.
 *
 * @param {string|null} opc - El número del panel para mostrar como un string.
 */
function toggleNavPanelInstructivo(opc) {
    // Los ID de los elementos que representan los paneles.
    // HOLA
    var navs = [
        "#nav1",
        "#nav2",
        "#nav3",
        "#nav4",
        "#nav5",
        "#nav6",
        "#nav7",
        "#nav8",
        "#nav9",
        "#nav10",
    ];

    // Los ID de los elementos que representan los enlaces de navegación.
    var ps = [
        "#p1",
        "#p2",
        "#p3",
        "#p4",
        "#p5",
        "#p6",
        "#p7",
        "#p8",
        "#p9",
        "#p10",
    ];

    // Obtén la opción seleccionada desde el almacenamiento local (si existe).
    var storedOpc = localStorage.getItem("selectedOpc");

    // Si no se pasa una opción o no existe ninguna en localStorage, usa "1" por defecto.
    opc = opc || storedOpc || "1";

    // Si opc no es un valor numérico válido o está fuera de los límites, se asigna "1" por defecto.
    if (isNaN(opc) || parseInt(opc) < 1 || parseInt(opc) > navs.length) { opc = "1"; }

    // Itera sobre todos los paneles y enlaces de navegación.
    for (var i = 0; i < navs.length; i++) {
        // Si la opción seleccionada corresponde a este índice, muestra el panel y marca el enlace como activo.
        if ((i + 1).toString() === opc) {
            $(navs[i]).show();
            $(ps[i]).addClass("active");
        } else {
            // Si la opción seleccionada no corresponde a este índice, oculta el panel y marca el enlace como inactivo.
            $(navs[i]).hide();
            $(ps[i]).removeClass("active");
        }
    }

    // Guarda la opción seleccionada en el almacenamiento local para mantener la selección entre recargas de página.
    localStorage.setItem("selectedOpc", opc);

    // Acción específica para el panel 8 (puedes eliminar esto si no es relevante).
    if (opc === "8") {
        actTotalesCal();
    }
}

// Llama a la función al cargar la página con la opción almacenada o por defecto.
document.addEventListener("DOMContentLoaded", function () { toggleNavPanelInstructivo(null); });


function imprimirCaratula() {


    $("#base").show();
    const especiesSet = new Set();

    $('#detItem tr').each(function () {
        // La especie está en la tercera columna (índice 2)
        const especie = $(this).find('td').eq(2).text().trim();
        if (especie) {
            especiesSet.add(especie);
        }
    });

    especiesUnicas = Array.from(especiesSet).sort();


    // debugLog('Especies únicas:', especiesUnicas);

    $('td:contains("XyXJJ01")').html(function (_, html) { return html.replace('XyXJJ01', $("#ot").val()); });
    $('td:contains("XyXJJ02")').html(function (_, html) { return html.replace('XyXJJ02', $("#instructivo").val()); });
    $('td:contains("XyXJJ03")').html(function (_, html) { return html.replace('XyXJJ03', $("#booking").val()); });
    $('td:contains("XyXJJ04")').html(function (_, html) { return html.replace('XyXJJ04', $("#Referencia").val()); });
    $('td:contains("XyXJJ05")').html(function (_, html) { return html.replace('XyXJJ05', $("#numerointernodepacho").val()); });
    $('td:contains("XyXJJ06")').html(function (_, html) { return html.replace('XyXJJ06', $("#auxdusaduana").val() + "-" + $("#auxdusaduanadv").val()) });
    $('td:contains("XyXJJ07")').html(function (_, html) { return html.replace('XyXJJ07', $("#auxdusaduanafecha").val()) });
    $('td:contains("XyXJJ08")').html(function (_, html) { return html.replace('XyXJJ08', $("#nombrecorto").val()); });
    $('td:contains("XyXJJ09")').html(function (_, html) { return html.replace('XyXJJ09', $("#nave option:selected").html()) });
    $('td:contains("XyXJJ10")').html(function (_, html) { return html.replace('XyXJJ10', $("#CodigoOficinaAduana option:selected").text() + " - " + $("#dusAgente option:selected").text()) });
    $('td:contains("XyXJJ11")').html(function (_, html) { return html.replace('XyXJJ11', $("#dusPuertoDestino option:selected").text() + " - " + $("#dusPaisDestino option:selected").text()) });
    $('td:contains("XyXJJ12")').html(function (_, html) { return html.replace('XyXJJ12', $("#dusCompaniaTrans option:selected").text()) });
    $('td:contains("XyXJJ13")').html(function (_, html) { return html.replace('XyXJJ13', $("#dusConsignatario option:selected").text()) });
    $('td:contains("XyXJJ14")').html(function (_, html) { return html.replace('XyXJJ14', $("#dustipoespecie option:selected").text() + "-" + especiesUnicas) });


    auxfechamod = $("#auxdusaduanafecha").val();

    let fecha = new Date(auxfechamod);
    fecha.setDate(fecha.getDate() + 25);
    let resultadoFecha = fecha.toISOString().split('T')[0];
    $('td:contains("XyXJJ15")').html(function (_, html) { return html.replace('XyXJJ15', resultadoFecha) });

    const reportElement = document.getElementById('base');


    // Crear un contenedor temporal
    const container = document.createElement('div');
    container.appendChild(reportElement.cloneNode(true));


    // Configuración de html2pdf
    const options = {
        margin: 5,
        filename: 'caratula-' + instructivo + '.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
    };

    // Generar PDF
    html2pdf().set(options).from(container).save();

    $("#base").hide();
}


function cargaInstructivos() {
    ot = $("#auxot").val();
    manifiesto = $("#auxmanifiesto").val();

    // debugLog("en carga " + manifiesto);

    let tabladsp = initDataTable("#tablaDetalle");
    let matriz = new Array(1);
    let respuesta;

    if (!manifiesto || manifiesto === "0" || manifiesto === "") {
        matriz[0] = "obtenerInstructivosOT";
        matriz[1] = "ot";
        matriz[2] = ot;
        respuesta = callAjax(matriz, "app/ajax/ordentrabajo.ajax.php");
    } else {
        matriz[0] = "obtinstructivosmanifiesto";
        matriz[1] = "manifiesto";
        matriz[2] = manifiesto;
        respuesta = callAjax(matriz, "app/ajax/instructivoembarque.ajax.php");
    }
    // debugLog(respuesta);
    if (respuesta.total_registros == "0") {
        return;
    }

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        if (respuesta[clave].aduanadespacho == null) {
            auxNro = respuesta[clave].numerointernodedespacho;
            dusaux = "";
        } else {
            auxNro = respuesta[clave].numerointernodedespacho;
            dusaux = respuesta[clave].aduanadespacho + "-" + respuesta[clave].aduanadv;
        }
        if (auxNro == "0") { auxNro = "S/I"; }
        if (auxNro == "") { auxNro = "S/I"; }
        if (dusaux == "") { dusaux = "S/I"; }
        auxTexto = "";
        if (respuesta[clave].aduanadespacho == null) {
            auxTexto = '<a href="#!" class="btn btn-sm py-1 btn-orange" onclick="btnActInst(' + respuesta[clave].id + ')">AT</a>';
            detDepActualizar = '<button class="btn btn-blue btn-xs" type="button" onclick="btnActInst(' + respuesta[clave].id + ')">EDITAR</button>';
            detDepActualizar = detDepActualizar + '<button class="btn btn-danger btn-xs ms-2" type="button" onclick="btnEliDus(' + respuesta[clave].id + ')">ELIMINAR</button>';
        } else {
            auxTexto = '<a href="#!" class="btn btn-sm py-1 btn-orange" onclick="btnActInst(' + respuesta[clave].id + ')">AT</a>';
            detDepActualizar = '<button class="btn btn-blue btn-xs" type="button" onclick="btnActInst(' + respuesta[clave].id + ')">EDITAR</button>';
        }

        $("#puertosalida").html("Puerto Salida : " + respuesta[clave].puerto);
        $("#nombrenave").html("Nave : " + respuesta[clave].nombrenave);

        auxstatus = obtenerBadgeEstadoInstructivo(respuesta[clave].status);
        tabladsp.row
            .add([
                respuesta[clave].id,
                auxNro,
                dusaux,
                respuesta[clave].nombre,
                auxstatus,
                respuesta[clave].fechamodificacion,
                detDepActualizar,
            ])
            .draw(false);
    }
    feather.replace();
}
function btnEliDus(id) {
    modalEliminar("Eliminar", "¿Está seguro de eliminar el registro? ¡Esta acción no se puede deshacer!", "eliminardus", id);
}

function btnAnularDus(id) {
    $("#anu_id").val(id);
    $("#anu_resolucion").val("");
    $("#anu_motivo").val("");
    $("#modalAnularUI").modal("show");

    if (typeof feather !== 'undefined') {
        feather.replace();
    }
}

function confirmarAnularDus() {
    let id = $("#anu_id").val();
    let resolucion = $("#anu_resolucion").val();
    let motivo = $("#anu_motivo").val();

    if (resolucion == "" || motivo == "") {
        mnsValidacionCampos("Campos Requeridos", "Debe ingresar el N° de Resolución y el Motivo.");
        return;
    }

    ejecutarAnularDus(id, resolucion, motivo);
}

/**
 * Ejecuta la anulación lógica del DUS en el sistema y en Aduana si corresponde.
 * @param {number|string} id - ID interno del DUS.
 * @param {string} resolucion - N° de Resolución.
 * @param {string} motivo - Motivo de la anulación.
 */
function ejecutarAnularDus(id, resolucion, motivo) {
    debugInfo(`[DUS] Ejecutando anulación lógica para DUS ID: ${id}`);

    const datos = new FormData();
    datos.append("anularInstructivo", "ok");
    datos.append("id", id);
    datos.append("resolucion", resolucion);
    datos.append("motivo", motivo);

    // Opcional: mostrar loading (si aplica en la interfaz actual)
    if (document.getElementById("loadingScreen")) {
        document.getElementById("loadingScreen").style.display = "block";
    }

    $.ajax({
        url: "app/ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        success: function (respuesta) {
            try {
                const res = JSON.parse(respuesta);
                if (res.status == 200) {
                    debugInfo(`[DUS] Anulación exitosa: ${res.detalle}`);
                    $("#modalAnularUI").modal("hide");
                    mnsNuevoRegistroURL("¡Anulado!", res.detalle, window.location.href);
                } else {
                    console.warn(`[DUS] Anulación rechazada: ${res.detalle}`);
                    mnsValidacionCampos("Error", res.detalle);
                }
            } catch (e) {
                debugError("[DUS] Error parseando respuesta JSON (AnularDUS):", e, respuesta);
                mnsValidacionCampos("Error", "La respuesta del servidor no es válida.");
            }
        },
        error: function (xhr, status, err) {
            debugError("[DUS] Error de red al anular DUS:", status, err);
            mnsValidacionCampos("Error", "No se pudo conectar con el servidor.");
        },
        complete: function () {
            if (document.getElementById("loadingScreen")) {
                document.getElementById("loadingScreen").style.display = "none";
            }
        }
    });
}

/**
 * =====================================================================
 * EVALUACIÓN DEL ESTADO DEL INSTRUCTIVO (Ciclo de Vida del DUS)
 * =====================================================================
 * Relación de correspondencia visual según el campo `dus.status` de la base de datos.
 * 
 * 0 = BORRADOR  : Instructivo recién creado, aún no enviado a Aduana.
 *                 (Correspondencia: dus.status = 0)
 * 1 = ACTIVO    : Documento Único de Salida (DUS) generado (Primer Envío AT exitoso).
 *                 (Correspondencia: dus_encabezado.estado = 2 -> dus.status = 1)
 * 2 = ACTIVO    : Documento Único de Salida (DUS) generado (Primer Envío AT exitoso).
 *                 (Correspondencia: dus_encabezado.estado = 2 -> dus.status = 2)
 * 3 = ELIMINADO : Instructivo Borrador eliminado de forma lógica.
 *                 (Correspondencia: dus_encabezado.estado = 0 -> dus.status = 3)
 * 4 = ANULADO   : DUS anulado voluntariamente o por resolución de Aduana.
 *                 (Correspondencia: dus.status = 2)
 * 
 * @param {string|number} status Estado numérico del DUS.
 * @returns {string} Código HTML con el badge correspondiente para la interfaz.
 */
function obtenerBadgeEstadoInstructivo(status) {
    switch (String(status)) {
        // NOTA: El case "0" teóricamente no debería existir, ya que la lógica actual 
        // de la tabla asume "1" como el estado inicial (BORRADOR) del instructivo.
        case "1":
            return '<span class="badge bg-light text-dark">BORRADOR</span>';
        case "2":
            return '<span class="badge bg-blue text-white">ACTIVO</span>';
        case "3":
            return '<span class="badge bg-dark text-white">ELIMINADO</span>';
        case "4":
            return '<span class="badge bg-danger text-white">ANULADO</span>';
        default:
            return '<span class="badge bg-dark text-white">DESCONOCIDO</span>';
    }
}

/**
 * Elimina el registro local del DUS.
 * @param {string|number} id - ID del DUS.
 */
function eliminardus(id) {
    debugInfo(`[DUS] Eliminando registro DUS ID: ${id}`);

    const matriz = ["eliminardus", "id", id];
    const auxot = $("#auxot").val();
    const auxmanifiesto = $("#auxmanifiesto").val();

    // Llamar a la función AJAX síncrona para eliminar el dus.
    const respuesta = callAjax(matriz, "app/ajax/dus2.ajax.php");
    debugInfo("[DUS] Respuesta eliminación:", respuesta);

    // Redirigir a la lista de dus después de eliminar.
    window.location = `instructivoembarque-${auxot}a${auxmanifiesto}`;
}
// Carga Detalle instructivo de embarque nuevo GL
function cargaDetInstructivoNuevo() {

    // debugLog("obt select clientes");

    auxmani = $("#auxmani").val();

    matriz = new Array(1);
    matriz[0] = "obtTipooperacionselect";
    respuesta = callAjaxSelect(matriz, "app/ajax/tipooperacion.ajax.php");
    $("#tipooperacion").html(respuesta);
    $("#tipooperacion").val("200");
    /*********************** */

    matriz = new Array(1);
    matriz[0] = "obtagenteselect";
    respuesta = callAjaxSelect(matriz, "app/ajax/agentes.ajax.php");
    $("#dusAgente").html(respuesta);
    $("#dusAgente").prop("selectedIndex", 1);
    recDusAgente();

    /*********************** */


    matriz = new Array(1);
    matriz[0] = "obtaduanasselect";
    respuesta = callAjaxSelect(matriz, "app/ajax/aduanas.ajax.php");
    $("#CodigoOficinaAduana").html(respuesta);

    /*********************** */

    matriz = new Array(1);
    matriz[0] = "obtnavesselect";
    respuesta = callAjaxSelect(matriz, "app/ajax/naves.ajax.php");
    $("#dusNave").html(respuesta);

    /*********************** */
    matriz = new Array(1);
    matriz[0] = "obtbrokerselect";
    respuesta = callAjaxSelect(matriz, "app/ajax/broker.ajax.php");
    $("#dusbroker").html(respuesta);
    $("#dusbroker").val("0");

    /*********************** */

    matriz = new Array(1);
    matriz[0] = "obtclientesselect";
    respuesta = callAjaxSelect(matriz, "app/ajax/clientes.ajax.php");
    $("#dusExportador").html(respuesta);

    /*********************** */
    matriz = new Array(1);
    matriz[0] = "obttipoespecieselect";
    respuesta = callAjaxSelect(matriz, "app/ajax/tipoespecie.ajax.php");
    $("#dustipoespecie").html(respuesta);
    /*********************** */
    recDusPuerto();
    /*********************** */
    ot = $("#ot").val();

    if (ot && ot !== "undefined" && ot !== "0" && ot !== "") {
        matriz = new Array(1);
        matriz[0] = "obtOT";
        matriz[1] = "id";
        matriz[2] = ot;

        respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");

        if (respuesta && respuesta.length > 0 && respuesta[0]) {
            $("#dusNave").val(respuesta[0].nave);
            $("#CodigoNave51").val(respuesta[0].nave);
            $("#dusViaTransporte").val(respuesta[0].tipoviaje);
            $("#dusCompaniaTrans").val(respuesta[0].compania);
            $("#EmisorDocumentoTransporte").val(respuesta[0].compania);
        }
    }


    var cantidadOptions1 = $('#dusPuertoDestino option').length;
    if (cantidadOptions1 == "2") { $('#dusPuertoDestino option:eq(1)').prop('selected', true); }

    var cantidadOptions2 = $('#dusPaisDestino option').length;
    if (cantidadOptions2 == "2") { $('#dusPaisDestino option:eq(1)').prop('selected', true); }

    recDusPuertoDestino();

    recDusPaisDestino();

    recDusCompaniaTrans2();
    recDusEmiCompaniaTrans3();
    recDusExportador();


}


function actcodPuertoDestino() {

    valor = $('#dusPuertoDestino').val();

    $('#CodigoPuertoDeDesembarque51').val(valor);

}


var itemArr0 = new Array();
var itemArr1 = new Array();
var itemArr2 = new Array();
var itemArr3 = new Array();
var itemArr4 = new Array();
var itemArr5 = new Array();
var itemArr6 = new Array();
var itemArr7 = new Array();
var itemArr8 = new Array();
var itemArr9 = new Array();
var itemArr10 = new Array();
var itemArr11 = new Array();
var itemArr12 = new Array();
var itemArr13 = new Array();

var itemArrE = new Array();
var itemObs1 = new Array();
var itemObs2 = new Array();
var itemObs3 = new Array();
var itemVal1 = new Array();
var itemVal2 = new Array();
var itemVal3 = new Array();
var itemValEstado = new Array();
var itemGlosa1 = new Array();
var itemGlosa2 = new Array();
var itemGlosa3 = new Array();
var itemDescriptor = new Array();

var itemArr21 = new Array();
var itemArr22 = new Array();
var itemArr23 = new Array();
var itemArr24 = new Array();
var itemArr25 = new Array();
var itemArr26 = new Array();
var itemArr27 = new Array();
var itemArr28 = new Array();

var itemArr31 = new Array();
var itemArr32 = new Array();
var itemArr33 = new Array();
var itemArr34 = new Array();
var itemArr35 = new Array();
var itemArr36 = new Array();

var itemArrEstado = new Array();

var opcArr1 = 0;
var opcArr2 = 0;
var opcArr3 = 0;

let auxvartotalpesobruto = 0;
let auxvarcantidadbultos = 0;

function generarDescriptor() {

    let tipoOperacion = $("#CodigoTipoOperacion").val() || $("#tipooperacion").val();
    if (tipoOperacion === "202") {
        $("#descriptor").prop("disabled", false);
    }

    baseaux = "SIN-CODIGO      ; ";

    especie = $("#codigoespecie option:selected").text().trim();

    variedad = $("#codigovariedad option:selected").text().trim();

    nombrecorto = $("#nombrecorto").val();

    embalaje = $("#dusBultoitem :selected").text().trim();
    embalajecod = $("#dusBultoitem :selected").attr("value");

    cantidad = $("#cantidadcajas").val();

    kiloneto = $("#kiloneto").val();

    baseaux = baseaux + especie + "; " + nombrecorto + "-F; " + variedad + "; " + cantidad + " " + embalaje + "; " + kiloneto + " KN";

    base2aux = cantidad + " " + embalaje + "(" + embalajecod + ")";

    // emabalaje codigo embalaje y total crear bulto

    $("#descriptor").val(baseaux);
    $("#subcontinente").val(base2aux);

    $("#bultoembalaje").val(embalaje);
    $("#bultocodembalaje").val(embalajecod);
    $("#bultocantidad").val(cantidad);

    generaritems();
}
//
function generaritems() {

    dustipoespecie = $("#dustipoespecie").val();
    // 1 => FRUTA PARA VIA DE TRANSPOR TERRESTRE MARITIMO 
    if (dustipoespecie == "1") {
        $("#obs1").val("61");
        $("#obs2").val("72");
        $("#obs3").val("99");
        actobs("1");
        actobs("2");
        actobs("3");
    }

    // 2 =>  PARA VIA DE TRANSPOR TERRESTRE MARITIMO 
    if (dustipoespecie == "2") {
        $("#obs1").val("61");
        $("#obs2").val("72");
        $("#obs3").val("99");
        actobs("1");
        actobs("2");
        actobs("3");
    }

}

function actobs(tipo) {

    if (tipo == "1") {
        val = $("#obs1").val();
        val2 = $("#obs2").val();
        val3 = $("#obs3").val();

        let baseVal = (val && val.startsWith("95-")) ? "95" : val;
        let baseVal2 = (val2 && val2.startsWith("95-")) ? "95" : val2;
        let baseVal3 = (val3 && val3.startsWith("95-")) ? "95" : val3;

        if (baseVal !== "0" && (baseVal == baseVal2 || baseVal == baseVal3)) {
            validar_errorsinact("Error", "Observacion ya ha sido ingresada.", "Error2");

            $("#obs1").val(0);
            $("#valor1").val(" ");
            $("#glosa1").val(" ");
            //return;
        }

        if (val == "0") {
            $("#valor1").val(" ");
            $("#glosa1").val(" ");
        }
        if (val == "58") {
            aux1 = $("#booking").val();
            $("#valor1").val("");
            $("#glosa1").hide();
            $("#dspalma").show();
            $("#dsptitalma").show();
        }

        if (val == "61") {
            $("#dspalma").hide();
            $("#dsptitalma").hide();
            $("#glosa1").show();
            aux1 = $("#booking").val();
            $("#valor1").val("");
            $("#glosa1").val(aux1);
        }

        if (val == "72") {
            $("#dspalma").hide();
            $("#dsptitalma").hide();
            $("#glosa1").show();
            aux1 = $("#fobunitario").val();
            $("#valor1").val(aux1);
            $("#glosa1").val("PRECIO PROMEDIO");
        }

        if (val == "99") {
            aux1 = $("#cantidadcajas").val();
            $("#dspalma").hide();
            $("#dsptitalma").hide();
            $("#glosa1").show();
            let numero_str = aux1.toString().padStart(10, "0");
            $("#valor1").val(numero_str);
            let auxglosa = $("#dusBultoitem").find(":selected").text().trim() || "EMBALAJE";
            $("#glosa1").val(auxglosa);
        }

        if (val == "95-CR") {
            $("#dspalma").hide();
            $("#dsptitalma").hide();
            $("#glosa1").show();
            $("#valor1").val("CR");
            $("#glosa1").val("REPARACION");
        }

        if (val == "95-CP") {
            $("#dspalma").hide();
            $("#dsptitalma").hide();
            $("#glosa1").show();
            $("#valor1").val("CP");
            $("#glosa1").val("PROCESAMIENTO");
        }
    }
    if (tipo == "2") {
        val = $("#obs2").val();
        val2 = $("#obs1").val();
        val3 = $("#obs3").val();

        let baseVal = (val && val.startsWith("95-")) ? "95" : val;
        let baseVal2 = (val2 && val2.startsWith("95-")) ? "95" : val2;
        let baseVal3 = (val3 && val3.startsWith("95-")) ? "95" : val3;

        if (baseVal !== "0" && (baseVal == baseVal2 || baseVal == baseVal3)) {
            validar_errorsinact(
                "Error",
                "Observacion ya ha sido ingresada.",
                "Error2"
            );

            $("#obs2").val(0);
            $("#valor2").val(" ");
            $("#glosa2").val(" ");
            return;
        }

        if (val == "61") {
            aux1 = $("#booking").val();
            $("#valor2").val("");
            $("#glosa2").val(aux1);
        }

        if (val == "72") {
            aux2 = $("#fobunitario").val();
            $("#valor2").val(aux2);
            $("#glosa2").val("PRECIO PROMEDIO");
        }

        if (val == "99") {
            aux1 = $("#cantidadcajas").val();

            let numero_str = aux1.toString().padStart(10, "0");
            $("#valor2").val(numero_str);
            let auxglosa = $("#dusBultoitem").find(":selected").text().trim() || "EMBALAJE";
            $("#glosa2").val(auxglosa);
        }

        if (val == "95-CR") {
            $("#valor2").val("CR");
            $("#glosa2").val("REPARACION");
        }

        if (val == "95-CP") {
            $("#valor2").val("CP");
            $("#glosa2").val("PROCESAMIENTO");
        }
    }
    if (tipo == "3") {
        val = $("#obs3").val();
        val2 = $("#obs2").val();
        val3 = $("#obs1").val();

        let baseVal = (val && val.startsWith("95-")) ? "95" : val;
        let baseVal2 = (val2 && val2.startsWith("95-")) ? "95" : val2;
        let baseVal3 = (val3 && val3.startsWith("95-")) ? "95" : val3;

        if (baseVal !== "0" && (baseVal == baseVal2 || baseVal == baseVal3)) {
            validar_errorsinact(
                "Error",
                "Observacion ya ha sido ingresada.",
                "Error2"
            );

            $("#obs3").val(0);
            $("#valor3").val(" ");
            $("#glosa3").val(" ");
            return;
        }

        if (val == "61") {
            aux1 = $("#booking").val();
            $("#valor3").val("");
            $("#glosa3").val(aux1);
        }

        if (val == "72") {
            aux3 = $("#fobunitario").val();
            $("#valor3").val(aux3);
            $("#glosa3").val("PRECIO PROMEDIO");
        }

        if (val == "99") {
            aux1 = $("#cantidadcajas").val();

            let numero_str = aux1.toString().padStart(10, "0");
            $("#valor3").val(numero_str);
            auxglosa = $("#dusBultoitem").find(":selected").text().trim() || "EMBALAJE";
            $("#glosa3").val(auxglosa);
        }

        if (val == "95-CR") {
            $("#valor3").val("CR");
            $("#glosa3").val("REPARACION");
        }

        if (val == "95-CP") {
            $("#valor3").val("CP");
            $("#glosa3").val("PROCESAMIENTO");
        }
    }
}

function actDeclarado() {
    indice = $("#instructivo").val();
    tipo = $("#tipo-declarado").val();
    cantidad = $("#cantidad-declarado").val();

    matriz = new Array(1);
    matriz[0] = "actDeclarados";
    matriz[1] = "instructivo";
    matriz[2] = instructivo;
    matriz[3] = "tipo";
    matriz[4] = tipo;
    matriz[5] = "cantidad";
    matriz[6] = cantidad;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");

    titulo = "Creacion Declarados";
    mns = "Creado con exito";

    mnsActOk(titulo, mns, "no");
}

/**
 * Solicita al servidor la generación del archivo físico XML del DUS y procesa su descarga.
 */
function generarXML() {
    debugInfo("[DUS] Solicitando generación de XML físico...");

    // Aislando scope global
    const ot = $("#ot").val();
    const interno = $("#interno").val();
    const instructivo = $("#instructivo").val();

    const datos = new FormData();
    datos.append("generarXML", "ok");
    datos.append("interno", interno);
    datos.append("instructivo", instructivo);

    // Mostrar loading screen opcional
    const loadingScreen = document.getElementById("loadingScreen");
    if (loadingScreen) loadingScreen.style.display = "block";

    $.ajax({
        url: "app/ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        success: function (respuesta) {
            try {
                // Si la respuesta es XML nativo, empieza con "<"
                if (typeof respuesta === "string" && respuesta.trim().startsWith("<")) {
                    debugInfo("[DUS] El servidor retornó XML nativo. Iniciando descarga...");
                    const blob = new Blob([respuesta], { type: 'text/xml' });
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = `DUS_${interno || 'Documento'}.xml`;
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(url);
                    document.body.removeChild(a);

                    mnsActOk("Éxito", "XML generado y descargado correctamente", " ");
                    return;
                }

                // Intento como JSON (en caso de error del backend o API V2)
                const json = typeof respuesta === 'object' ? respuesta : JSON.parse(respuesta);
                if (json.status === "ok") {
                    let rapi = $("#rapi").val() || "";
                    if (rapi && !rapi.endsWith("/") && !json.url?.startsWith("/")) {
                        rapi += "/";
                    }
                    const downloadUrl = rapi + (json.url || "");

                    debugInfo(`[DUS] XML generado exitosamente vía API. Descargando de: ${downloadUrl}`);

                    fetch(downloadUrl)
                        .then(response => {
                            if (!response.ok) throw new Error("Archivo no encontrado en el servidor");
                            return response.blob();
                        })
                        .then(blob => {
                            const url = window.URL.createObjectURL(blob);
                            const a = document.createElement('a');
                            a.href = url;
                            a.download = json.archivo || 'documento_aduanero.xml';
                            document.body.appendChild(a);
                            a.click();
                            window.URL.revokeObjectURL(url);
                            document.body.removeChild(a);
                            debugInfo("[DUS] XML descargado físicamente.");
                        })
                        .catch(err => {
                            debugError("[DUS] Error al descargar el archivo físico:", err);
                            mnsValidacionCampos("Error de Descarga", `No se pudo descargar el archivo físico. ${err.message}`);
                        });

                    mnsActOk("Éxito", "XML generado correctamente", " ");
                } else {
                    const errorMsg = json.mensaje || json.txt_error || "Error desconocido al generar XML";
                    console.warn("[DUS] Error de generación XML:", errorMsg);
                    mnsValidacionCampos("Error", errorMsg);
                }
            } catch (e) {
                debugError("[DUS] Error interpretando respuesta (generarXML):", e, respuesta);
                mnsValidacionCampos("Error Crítico", "La respuesta del servidor no es válida.");
            }
        },
        error: function (xhr, status, error) {
            debugError("[DUS] Error de red al solicitar generación de XML:", status, error);
            mnsValidacionCampos("Error de Red", "No se pudo contactar al servidor para generar el XML.");
        },
        complete: function () {
            if (loadingScreen) loadingScreen.style.display = "none";
        }
    });
}

function dspDetItem(i, tipo) {
    $("#modalActDetItem").modal("show");

    $("#kilonetoModal").val(parseFloat(itemArr11[i]).toFixed(2));
    $("#kilobrutoModal").val(parseFloat(itemArr12[i]).toFixed(2));

    $("#cantidadcajasModal").val(parseInt(itemArr3[i]) || 0);

    $("#codigoespecieModal").val(itemArr7[i]);

    //$("#").val(itemArr7[i]);

    $("#pesonetomodal").val(parseFloat(itemArr0[i]).toFixed(2));
    $("#pesobrutomodal").val(parseFloat(itemArr6[i]).toFixed(2));
    $("#fobusmodal").val(parseFloat(itemArr5[i]).toFixed(2));
    $("#fobunitarimodal").val(parseFloat(itemArr4[i]).toFixed(6));
    $("#fobcajamodal").val(parseFloat(itemArr10[i]).toFixed(2));
    $("#codigoarancelmodal").val(itemArr1[i]);
    $("#codigoespecieModal").val(itemArr7[i]);
    $("#codigovariedadModal").val(itemArr8[i]);

    $("#detobsmodal").val(itemArr9[i]);

    // Mostrar observaciones guardadas
    $("#verObs1").val(itemObs1[i] ? itemObs1[i] : "");
    $("#verVal1").val(itemVal1[i] ? itemVal1[i] : "");
    $("#verGlosa1").val(itemGlosa1[i] ? itemGlosa1[i] : "");

    $("#verObs2").val(itemObs2[i] ? itemObs2[i] : "");
    $("#verVal2").val(itemVal2[i] ? itemVal2[i] : "");
    $("#verGlosa2").val(itemGlosa2[i] ? itemGlosa2[i] : "");

    $("#verObs3").val(itemObs3[i] ? itemObs3[i] : "");
    $("#verVal3").val(itemVal3[i] ? itemVal3[i] : "");
    $("#verGlosa3").val(itemGlosa3[i] ? itemGlosa3[i] : "");
}

function dspDetBulto(i, tipo) {

    $("#modalActDetBulto").modal("show");

    $("#dusBulto").val(itemArr21[i]);
    $("#nombrebulto").val(itemArr22[i]);
    $("#subcontinente").val(itemArr23[i]);
    $("#cantidadbultos").val(itemArr24[i]);
    $("#auxbulto25").val(itemArr25[i]);
    $("#auxbulto26").val(itemArr26[i]);
    $("#auxbulto27").val(itemArr27[i]);

    $("#idbulto").val(i);
}

function actBulto() {
    i = $("#idbulto").val();

    itemArr21[i] = $("#dusBulto").val();
    itemArr22[i] = $("#nombrebulto").val();
    itemArr23[i] = $("#subcontinente").val();
    itemArr24[i] = $("#cantidadbultos").val();
    itemArr25[i] = $("#auxbulto25").val();
    itemArr26[i] = $("#auxbulto26").val();
    itemArr27[i] = $("#auxbulto27").val();
    itemArr28[i] = $("#dusBulto").find(":selected").text();

    dspBulto();

    $("#modalActDetBulto").modal("hide");
}

function dspItem() {
    $("#detItem").empty();

    auxvartotalpesobruto = 0;
    auxvaltotal = 0;
    for (var i = 0; i < opcArr1; i++) {
        auxvartotalpesobruto = auxvartotalpesobruto + parseFloat(itemArr6[i]);

        auxvaltotal = auxvaltotal + parseFloat(itemArr5[i]);

        if (itemArrE[i] == "2") {
            auxclase = 'class=""';
        } else {
            auxclase = 'class=""';
        }

        naux = i + 1;
        $("#detItem").append(
            "<tr " +
            auxclase +
            " >" +
            "<td>" +
            naux +
            "</td>" +
            "<td class='text-truncate'>" +
            itemArr1[i] +
            "</td>" +
            "<td class='text-truncate' title=\"" + (itemArr7[i] || "") + "\">" +
            ((itemArr7[i] || "").length > 25 ? (itemArr7[i] || "").substring(0, 22) + "..." : (itemArr7[i] || "")) +
            "</td>" +
            "<td class='text-truncate' title=\"" + (itemArr8[i] || "") + "\">" +
            ((itemArr8[i] || "").length > 25 ? (itemArr8[i] || "").substring(0, 22) + "..." : (itemArr8[i] || "")) +
            "</td>" +
            "<td class='text-truncate'>" +
            (parseInt(itemArr3[i]) || 0) +
            "</td>" +
            "<td class='text-truncate'>" +
            parseFloat(itemArr6[i]).toFixed(2) +
            "</td>" +
            "<td class='text-truncate'>" +
            parseFloat(itemArr0[i]).toFixed(2) +
            "</td>" +
            "<td class='text-truncate'>" +
            parseFloat(itemArr5[i]).toFixed(2) +
            "</td>" +
            '<td class="text-truncate"><div class="d-grid gap-2 d-md-flex justify-content-md-end"><button type="button" class="btn btn-sm btn-blue" onclick="dspDetItem(' +
            i +
            ',0)">Editar</button><button type="button" class="btn btn-sm btn-danger" onclick="quitarCArr(' +
            i +
            ',0)">Eliminar</button></td></div>' +
            "</tr>"
        );
    }

    $("#pesototal").val(auxvartotalpesobruto.toFixed(2));
    $("#totalitems").val(naux);
    $("#valorfobtotal").val(auxvaltotal.toFixed(2));
}

function dspBulto() {
    $("#detBulto").empty();

    auxvarcantidadbultos = 0;

    for (var i = 0; i < opcArr2; i++) {
        auxvarcantidadbultos = auxvarcantidadbultos + parseFloat(itemArr24[i]);
        naux = i + 1;
        $("#detBulto").append(
            "<tr>" +
            "<td>" +
            naux +
            "</td>" +
            "<td>" +
            itemArr21[i] +
            "</td>" +
            "<td>" +
            itemArr28[i] +
            "</td>" +
            "<td>" +
            itemArr24[i] +
            "</td>" +
            "<td class='text-truncate'>" +
            itemArr22[i] +
            "</td>" +
            "<td class='text-truncate'>" +
            itemArr23[i] +
            "</td>" +
            '<td class="text-truncate"><button type="button" class="btn btn-sm btn-blue" onclick="dspDetBulto(' +
            i +
            ',1)">Editar</button></td>' +
            "</tr>"
        );
    }

    //<button type="button" class="btn btn-text text-danger" onclick="quitarCArr('+ i + ',1)">Eliminar</button>

    $("#totalbultos").val(auxvarcantidadbultos);
}

function dspVB() {
    $("#detVB").empty();

    for (var i = 0; i < opcArr3; i++) {
        naux = i + 1;
        $("#detVB").append(
            "<tr>" +
            "<td>" +
            itemArr31[i] +
            "</td>" +
            "<td>" +
            itemArr32[i] +
            "</td>" +
            "<td>" +
            itemArr34[i] +
            "</td>" +
            "<td>" +
            itemArr35[i] +
            "</td>" +
            "<td class='text-truncate'>" +
            itemArr36[i] +
            "</td>" +
            '<td class="text-truncate"><button type="button" class="btn btn-sm btn-danger" onclick="quitarCArr(' +
            i +
            ',3)">Eliminar</button></td>' +
            "</tr>"
        );
    }
}

function quitarCArr(codigo, opc) {
    if (opc == 0) {
        for (var i = 0; i < opcArr1; i++) {
            if (i == codigo) {
                actualizarBultos(itemArr13[i], itemArr3[i]);

                itemArr0.splice(i, 1);
                itemArr1.splice(i, 1);
                itemArr2.splice(i, 1);
                itemArr3.splice(i, 1);
                itemArr4.splice(i, 1);
                itemArr5.splice(i, 1);
                itemArr6.splice(i, 1);
                itemArr7.splice(i, 1);
                itemArr8.splice(i, 1);
                itemArr9.splice(i, 1);
                itemArr10.splice(i, 1);
                itemArr11.splice(i, 1);
                itemArr12.splice(i, 1);
                itemArr13.splice(i, 1);

                itemObs1.splice(i, 1);
                itemObs2.splice(i, 1);
                itemObs3.splice(i, 1);
                itemVal1.splice(i, 1);
                itemVal2.splice(i, 1);
                itemVal3.splice(i, 1);

                itemValEstado.splice(i, 1);

                itemGlosa1.splice(i, 1);
                itemGlosa2.splice(i, 1);
                itemGlosa3.splice(i, 1);

                itemDescriptor.splice(i, 1);
                opcArr1--;

                dspItem();
            }
        }
    }

    if (opc == 1) {
        for (var i = 0; i < opcArr2; i++) {
            if (i == codigo) {
                itemArr21.splice(i, 1);
                itemArr22.splice(i, 1);
                itemArr23.splice(i, 1);
                itemArr24.splice(i, 1);
                itemArr25.splice(i, 1);
                itemArr26.splice(i, 1);
                itemArr27.splice(i, 1);
                itemArr28.splice(i, 1);

                opcArr2--;
                dspBulto();
            }
        }
    }


    if (opc == 3) {
        for (var i = 0; i < opcArr3; i++) {
            if (i == codigo) {
                itemArr31.splice(i, 1);
                itemArr32.splice(i, 1);
                itemArr33.splice(i, 1);
                itemArr34.splice(i, 1);
                itemArr35.splice(i, 1);
                itemArr36.splice(i, 1);

                opcArr3--;
                dspVB();
            }
        }
    }
}
function dspobservacionModal() {

    let auxValidacion = "";
    kiloneto = $("#kiloneto").val();
    auxValidacion = auxValidacion + validar_numeromayorcero(kiloneto, "kiloneto", "kiloneto");
    kilobruto = $("#kiloneto").val();
    auxValidacion = auxValidacion + validar_numeromayorcero(kilobruto, "kilobruto", "kilobruto");
    cantidadcajas = $("#cantidadcajas").val();
    auxValidacion = auxValidacion + validar_numeromayorcero(cantidadcajas, "cantidadcajas", "cantidadcajas");
    fobcaja = $("#fobcaja").val();
    auxValidacion = auxValidacion + validar_numeromayorcero(fobcaja, "fobcaja", "fobcaja");
    descriptor = $("#descriptor").val();
    auxValidacion = auxValidacion + validar_espacio(descriptor, "descriptor", "descriptor");

    codigoespecie = $("#codigoespecie").val();
    auxValidacion = auxValidacion + validar_select(codigoespecie, "codigoespecie", "codigoespecie");

    codigovariedad = $("#codigovariedad").val();
    auxValidacion = auxValidacion + validar_select(codigovariedad, "codigovariedad", "codigovariedad");

    dusBultoitem = $("#dusBultoitem").val();
    auxValidacion = auxValidacion + validar_select(dusBultoitem, "dusBultoitem", "dusBultoitem");

    codigoareanceldb = $("#codigoareanceldb").val();
    auxValidacion = auxValidacion + validar_select(codigoareanceldb, "codigoareanceldb", "codigoareanceldb");


    if (auxValidacion != "") { return; }

    let tipoOp = $("#CodigoTipoOperacion").val() || $("#tipooperacion").val();
    if (tipoOp == "202") {
        $("#obs1, #obs2, #obs3").each(function () {
            if ($(this).find("option[value='82']").length === 0) {
                $(this).append('<option value="82">82</option>');
            }
        });
        $("#obs1").val("82");
        $("#glosa1").val("SERVICIO SIN SOPORTE MATERIAL");
    }

    $("#observacionModal").modal("show");

}

function agregarItemInsctructivo() {

    $("#observacionModal").modal('hide');
    // debugLog("agregar item instructivo");

    // BLINDAJE: Límite de 100 ítems por DUS (Regla de Negocio)
    if (typeof opcArr1 !== 'undefined' && opcArr1 >= 100) {
        titulo = "Límite Alcanzado";
        mns = "Se ha alcanzado el límite máximo de 100 ítems por DUS para garantizar la estabilidad del envío. Si requiere agregar más productos, por favor cree un nuevo Instructivo de Embarque.";
        mnsActOk(titulo, mns, "");
        return;
    }

    respuestaEstado = 0;

    codigoareancel = $("#codigoarancel").val();
    respuestaValidacion = validar_espacio(codigoareancel, "codigoareancel", "codigoareancel");
    if (respuestaValidacion != "") { respuestaEstado++; }

    especie = $("#codigoespecie option:selected").text().trim();
    variedad = $("#codigovariedad option:selected").text().trim();
    codvariedad = $("#codigovariedad").val();
    codigoareanceldb = $("#codigoareanceldb").val();

    kilobruto = $("#kilobruto").val();
    kiloneto = $("#kiloneto").val();

    dusBultoitem = $("#dusBultoitem :selected").attr("value");

    cantidadmercancias = $("#cantidadcajas").val();

    fobus = $("#fobus").val();
    fobunitario = $("#fobunitario").val();

    fobcaja = $("#fobcaja").val();

    pesoneto = $("#cantidadmercancias").val();
    pesobruto = $("#pesobruto").val();

    if (parseFloat(pesobruto) < parseFloat(pesoneto)) {
        titulo = "Error de Pesos";
        mns = "El Peso Bruto (" + pesobruto + ") no puede ser menor al Peso Neto / Cantidad de Mercancías (" + pesoneto + "). Por favor revise el Kilo Bruto ingresado.";
        mnsActOk(titulo, mns, "");
        return;
    }

    descriptor = $("#descriptor").val();




    if (respuestaEstado > 0) {

        titulo = "Info";
        mns = "Debe completar los campos";
        mnsActOk(titulo, mns, "");
        return;

    }

    for (let i = 0; i < opcArr1; i++) {

        if (itemArr8[i] == variedad) {
            // debugLog(itemArr13);
            // debugLog("busco bulto => " + dusBultoitem);
            dusBultoitem = parseInt(dusBultoitem.toString().trim());
            indiceitem = itemArr13.indexOf(dusBultoitem);

            // alert("bulto => " + indiceitem );

            // validacion variedad ya ingresada,  se elimina para  tdos los casos, debe ser solo enterrestres
            /*
               if (indiceitem=="-1"){
                   // alert("producto- embalaje no ingresado, ingresar");
               } else {
                   titulo="Error";
                   mns ="variedad ya ha sido ingresada";
                   mnsActOk(titulo, mns, "");
                   return;
               } 
           
               */


        }
    }

    obs1 = $("#obs1").val();
    if (obs1 && obs1.startsWith("95-")) obs1 = "95";
    valor1 = $("#valor1").val();
    glosa1 = $("#glosa1").val();
    obs2 = $("#obs2").val();
    if (obs2 && obs2.startsWith("95-")) obs2 = "95";
    valor2 = $("#valor2").val();
    glosa2 = $("#glosa2").val();
    obs3 = $("#obs3").val();
    if (obs3 && obs3.startsWith("95-")) obs3 = "95";
    valor3 = $("#valor3").val();
    glosa3 = $("#glosa3").val();

    let tipoOp = $("#CodigoTipoOperacion").val();
    if (tipoOp == "202") {
        if (obs1 != "82" && obs2 != "82" && obs3 != "82") {
            if (!obs1 || obs1.trim() == "") {
                obs1 = "82"; glosa1 = "SERVICIO SIN SOPORTE MATERIAL"; valor1 = "";
            } else if (!obs2 || obs2.trim() == "") {
                obs2 = "82"; glosa2 = "SERVICIO SIN SOPORTE MATERIAL"; valor2 = "";
            } else if (!obs3 || obs3.trim() == "") {
                obs3 = "82"; glosa3 = "SERVICIO SIN SOPORTE MATERIAL"; valor3 = "";
            }
        }
    }

    respuestaEstado = 0;
    respuestaValidacion = validar_espacio(obs1, "obs1", "obs1");
    if (respuestaValidacion != "ok") { respuestaEstado++; }

    respuestaValidacion = validar_espacio(obs2, "obs2", "obs2");
    if (respuestaValidacion != "ok") { respuestaEstado++; }

    respuestaValidacion = validar_espacio(obs3, "obs3", "obs3");
    if (respuestaValidacion != "ok") { respuestaEstado++; }

    respuestaValidacion = validar_espacio(valor1, "valor1", "valor1");
    if (respuestaValidacion != "ok") { respuestaEstado++; }

    respuestaValidacion = validar_espacio(valor2, "valor2", "valor2");
    if (respuestaValidacion != "ok") { respuestaEstado++; }

    respuestaValidacion = validar_espacio(valor3, "valor3", "valor3");
    if (respuestaValidacion != "ok") { respuestaEstado++; }

    respuestaValidacion = validar_espacio(glosa1, "glosa1", "glosa1");
    if (respuestaValidacion != "ok") { respuestaEstado++; }

    respuestaValidacion = validar_espacio(glosa2, "glosa2", "glosa2");
    if (respuestaValidacion != "ok") { respuestaEstado++; }

    respuestaValidacion = validar_espacio(glosa3, "glosa3", "glosa3");
    if (respuestaValidacion != "ok") { respuestaEstado++; }

    // if (respuestaEstado  > 0){ return respuestaEstado;   }

    descriptor = $("#descriptor").val();

    // VALIDACION TIPO BULTO, SI NO EXISTE TIPO DE BULTO PERMITIR EL REGISTRO DE ITEM





    // AL SELECCIONAR TODAS LAS VARIEDADES 00
    if (codvariedad == "00") {
        codigo = $("#codigoespecie").val();

        // debugLog("agregando TODOS");

        rut = $("#RutExportador").val();
        rutf = rut.split("-")[0];

        // verificar  especies
        var datos = new FormData();
        datos.append("obtvaridadcliente", "ok");
        datos.append("especie", codigo);
        datos.append("rut", rutf);
        $.ajax({
            async: false,
            url: "app/ajax/variedades.ajax.php",
            method: "POST",
            data: datos,
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function (respuesta) {
                // debugLog(respuesta);
                for (var i in respuesta) {
                    auxdesc2 = descriptor.replace("Todos", respuesta[i].descripcion);

                    itemArr1[opcArr1] = respuesta[i].arancel;
                    itemArr2[opcArr1] = codigoareanceldb;
                    itemArr3[opcArr1] = cantidadmercancias;
                    itemArr4[opcArr1] = fobunitario;
                    itemArr5[opcArr1] = fobus;
                    itemArr0[opcArr1] = pesoneto;
                    itemArr6[opcArr1] = pesobruto;
                    itemArr7[opcArr1] = especie;
                    itemArr8[opcArr1] = respuesta[i].descripcion;
                    itemArr9[opcArr1] = auxdesc2;
                    itemArr10[opcArr1] = fobcaja; //fob caja
                    itemArr11[opcArr1] = kiloneto; //kilobruto
                    itemArr12[opcArr1] = kilobruto; //kilobruto
                    itemArr13[opcArr1] = dusBultoitem;
                    itemArrEstado[opcArr1] = "1";

                    itemObs1[opcArr1] = obs1;
                    itemObs2[opcArr1] = obs2;
                    itemObs3[opcArr1] = obs3;
                    itemVal1[opcArr1] = valor1;
                    itemVal2[opcArr1] = valor2;
                    itemVal3[opcArr1] = valor3;
                    itemGlosa1[opcArr1] = glosa1;
                    itemGlosa2[opcArr1] = glosa2;
                    itemGlosa3[opcArr1] = glosa3;

                    itemDescriptor[opcArr1] = auxdesc2;

                    agregarBultoInsctructivo(cantidadmercancias);

                    opcArr1++;
                }
            },
        });
    } else {
        itemArr1[opcArr1] = codigoareancel;
        itemArr2[opcArr1] = codigoareanceldb;
        itemArr3[opcArr1] = cantidadmercancias;
        itemArr4[opcArr1] = fobunitario;
        itemArr5[opcArr1] = fobus;
        itemArr0[opcArr1] = pesoneto;
        itemArr6[opcArr1] = pesobruto;
        itemArr7[opcArr1] = especie;
        itemArr8[opcArr1] = variedad;
        itemArr9[opcArr1] = descriptor;
        itemArr10[opcArr1] = fobcaja;
        itemArr11[opcArr1] = kiloneto; //kilobruto
        itemArr12[opcArr1] = kilobruto; //kilobruto
        itemArr13[opcArr1] = dusBultoitem;
        itemArrEstado[opcArr1] = "1";

        itemObs1[opcArr1] = obs1;
        itemObs2[opcArr1] = obs2;
        itemObs3[opcArr1] = obs3;
        itemVal1[opcArr1] = valor1;
        itemVal2[opcArr1] = valor2;
        itemVal3[opcArr1] = valor3;
        itemGlosa1[opcArr1] = glosa1;
        itemGlosa2[opcArr1] = glosa2;
        itemGlosa3[opcArr1] = glosa3;

        itemDescriptor[opcArr1] = descriptor + "----9";
        opcArr1++;

        agregarBultoInsctructivo(cantidadmercancias);

        $("#descriptor").val("");
    }

    dspItem();
}

function actualizarBultos(codigo, cantidad) {
    swexiste = 0;
    for (var i = 0; i < opcArr2; i++) {
        if (itemArr26[i] == codigo) {
            itemArr27[i] = parseInt(itemArr27[i]) - parseInt(cantidad);

            itemArr23[i] = itemArr27[i] + " " + itemArr25[i] + "(" + itemArr26[i] + ")";
            swexiste = 1;

            if (itemArr27[i] == "0") {
                quitarCArr(i, "1");
            }
        }
    }

    dspBulto();
}

function agregarBultoInsctructivo(cantidad) {

    // debugLog("agrego registro a bultos");
    embalaje = $("#bultoembalaje").val() || $("#dusBultoitem :selected").text().trim();
    embalajecod = $("#bultocodembalaje").val() || $("#dusBultoitem :selected").attr("value");
    // cantidad    = $("#bultocantidad").val();

    //VALIDAR QUE  NO EXISTE  EMBALAJE.. SI EXISTE  SUMAR A BULTOCANTIDAD
    auxvarcantidadbultos = 0;
    swexiste = 0;
    // debugLog("cantidad " + opcArr2);
    for (var i = 0; i <= opcArr2; i++) {
        // debugLog("entro a for bultos");

        if (itemArr26[i] == embalajecod) {
            // debugLog("entro a if for");
            itemArr27[i] = parseInt(itemArr27[i]) + parseInt(cantidad);

            itemArr23[i] = itemArr27[i] + " " + itemArr25[i] + "(" + itemArr26[i] + ")";
            swexiste = 1;
        }
    }

    if (swexiste == 0) {
        // debugLog("no existe registro en bultos agrego");
        subcontinente = cantidad + " " + embalaje + "(" + embalajecod + ")";
        codigobulto = "0";
        cantidadbultos = "1";
        nombrebulto = " ";
        // debugLog(codigobulto + "-" + cantidadbultos + "-" + subcontinente + "-" + nombrebulto + "-" + embalaje + "-" + embalajecod + "-" + cantidad);
        itemArr21[opcArr2] = codigobulto;
        itemArr22[opcArr2] = cantidadbultos;
        itemArr23[opcArr2] = subcontinente;
        itemArr24[opcArr2] = nombrebulto;
        itemArr25[opcArr2] = embalaje;
        itemArr26[opcArr2] = embalajecod;
        itemArr27[opcArr2] = cantidad;

        opcArr2++;
    }

    // debugLog(itemArr21);
    // debugLog(itemArr22);
    // debugLog(itemArr23);
    // debugLog(itemArr24);
    // debugLog(itemArr25);
    // debugLog(itemArr26);
    // debugLog(itemArr27);


    dspBulto();
}

function agregarVB() {

    maxsecuencia = 1;
    for (let i = 0; i < opcArr3; i++) {
        if (parseInt(itemArr31[i]) <= maxsecuencia) { maxsecuencia = maxsecuencia + 1; }

    }

    secuencia = maxsecuencia;
    vistobueno = $("#vistobueno").val();
    codigo = $("#codigovistobueno").val();
    resolucion = $("#resolucionvistobueno").val();
    glosa = $("#glosavistobueno").val();
    serie = $("#serievistobueno").val();
    fecha = $("#fechavistobueno").val();

    let auxValidacion = "";
    auxValidacion = auxValidacion + validar_select(vistobueno, "vistobueno", "vistobueno");
    if (auxValidacion != "") { return; }

    itemArr31[opcArr3] = secuencia;
    itemArr32[opcArr3] = codigo;
    itemArr33[opcArr3] = resolucion;
    itemArr34[opcArr3] = glosa;
    itemArr35[opcArr3] = serie;
    itemArr36[opcArr3] = fecha;

    opcArr3++;

    dspVB();
}

function regObservacion() {
    comentarios = $("#comentarios").val();
    instructivo = $("#instructivo").val();

    matriz[0] = "crearObservacion";
    matriz[1] = "instructivo";
    matriz[2] = instructivo;
    matriz[3] = "comentarios";
    matriz[4] = comentarios;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
    // debugLog(respuesta);
    $("#comentarios").val("");

    desplegarMensajes();
}

function desplegarMensajes() {
    $("#dspMensajes").empty();
    instructivo = $("#instructivo").val();
    matriz[0] = "cargarObservacion";
    matriz[1] = "instructivo";
    matriz[2] = instructivo;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
    // debugLog(respuesta);
    aux = "";
    let claves = Object.keys(respuesta);
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];
        aux = aux + respuesta[clave].id + "-";
        // debugLog("=> " + respuesta[clave].comentario);
        $("#dspMensajes").append(
            '<div class="col-12">' +
            '<div class="card-deck mb-3 text-center">' +
            '<div class="card mb-4 shadow-sm">' +
            '<div class="card-header"><h4 class="my-0 font-weight-normal">' +
            respuesta[clave].nombre +
            " - " +
            respuesta[clave].fecha +
            "</h4></div>" +
            '<div class="card-body"><h2 class="card-title pricing-card-title">' +
            respuesta[clave].comentario +
            "</h2></div>" +
            "</div></div></div>"
        );
    }
    // debugLog(respuesta);
    //  alert("==>" + aux);
}

/*************************************************************/
/*INICIO FUNCION  */
/*************************************************************/
function btnEliInst(id) {
    titulo = "DUS";
    mensaje = "¿Eliminar ?";
    carga = "eliminarInst";
    modalEliminar(titulo, mensaje, carga, id);
}

function eliminarInst(id) {
    var datos = new FormData();
    datos.append("eliminarInsEmb", "ok");
    datos.append("id", id);

    $.ajax({
        async: false,
        url: "ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            // debugLog("llego de vuelta DE ELIMINAR");
            window.location = "ordentrabajo";
        },
    });
}

function btnActLeg(id) {
    window.location = "legalizacion-update-" + id;
}

/*************************************************************/
/*INICIO FUNCION BTN ACT inst */
/*************************************************************/
function btnActInst(id) {
    manifiesto = $("#auxmanifiesto").val();
    window.location = "instructivoembarque-update-" + id + "-" + manifiesto;
}

function recDusAgente() {
    codigo = $("#dusAgente").val();
    descripcion = $("#dusAgente option:selected").html();

    id = $("#dusAgente :selected").attr("value2");

    // debugLog(" obtener cod " + codigo);

    $("#CodigoDespachador").val(codigo);
}

function actvalfob() {
    otrosClausulaVenta = parseFloat($("#otrosClausulaVenta").val()) || 0;
    ValorClausulaVenta = parseFloat($("#ValorClausulaVenta").val()) || 0;
    ComisionesEnElExterior = parseFloat($("#ComisionesEnElExterior").val()) || 0;

    fob = otrosClausulaVenta - ValorClausulaVenta - ComisionesEnElExterior;

    $("#ValorTotalFOB").val(fob.toFixed(2));
}

function actValFobItemDet() {
    cantidad = $("#cantidadcajas").val();
    fobcaja = $("#fobcaja").val();

    fob = cantidad * fobcaja;

    $("#fobus").val(fob.toFixed(2));

    actCantMerca();
}

function actCantMerca() {
    let cantidad = parseFloat($("#cantidadcajas").val()) || 0;
    let kiloneto = parseFloat($("#kiloneto").val()) || 0;

    kilobruto = $("#kilobruto").val();

    cantmerca = cantidad * kiloneto;
    $("#cantidadmercancias").val(cantmerca.toFixed(4));

    cantmerca2 = cantidad * kilobruto;
    $("#pesobruto").val(cantmerca2.toFixed(2));

    fob = $("#fobus").val();

    fobunitario = fob / cantmerca;

    $("#fobunitario").val(fobunitario.toFixed(6));
}

function validarCambioEstatus() {
    respuestaValidacion = "";

    CodigoOficinaAduana = $("#CodigoOficinaAduana").val();
    dusAgente = $("#dusAgente").val();
    numerointernodepacho = $("#numerointernodepacho").val();
    booking = ($("#booking").val() || "").trim();
    $("#booking").val(booking);
    dusConsignatario = $("#dusConsignatario").val();
    dusTipoCarga = $("#dusTipoCarga").val();
    dusCompaniaTrans = $("#dusCompaniaTrans").val();
    EmisorDocumentoTransporte = $("#EmisorDocumentoTransporte").val();
    dusPuerto = $("#dusPuerto").val();
    dusPuertoDestino = $("#dusPuertoDestino").val();
    dusPaisDestino = $("#dusPaisDestino").val();
    dusMoneda = $("#dusMoneda").val();
    ModalidadVenta = $("#ModalidadVenta").val();
    ClausulaVentaTransaccion51 = $("#ClausulaVentaTransaccion51").val();
    CodigoFormaPago = $("#CodigoFormaPago").val();

    respuestaValidacion = validar_select(
        CodigoOficinaAduana,
        "CodigoOficinaAduana",
        "CodigoOficinaAduana"
    );
    respuestaValidacion =
        respuestaValidacion +
        validar_select(dusAgente, "dusAgente", "dusAgente");
    respuestaValidacion =
        respuestaValidacion +
        validar_espacio(
            numerointernodepacho,
            "numerointernodepacho",
            "numerointernodepacho"
        );
    respuestaValidacion =
        respuestaValidacion + validar_espacio(booking, "booking", "booking");
    respuestaValidacion =
        respuestaValidacion +
        validar_select(
            dusConsignatario,
            "dusConsignatario",
            "dusConsignatario"
        );
    respuestaValidacion =
        respuestaValidacion +
        validar_select(dusTipoCarga, "dusTipoCarga", "dusTipoCarga");
    respuestaValidacion =
        respuestaValidacion +
        validar_select(
            dusCompaniaTrans,
            "dusCompaniaTrans",
            "dusCompaniaTrans"
        );
    respuestaValidacion =
        respuestaValidacion +
        validar_select(
            EmisorDocumentoTransporte,
            "EmisorDocumentoTransporte",
            "EmisorDocumentoTransporte"
        );
    respuestaValidacion =
        respuestaValidacion +
        validar_select(dusPuerto, "dusPuerto", "dusPuerto");
    respuestaValidacion =
        respuestaValidacion +
        validar_select(
            dusPuertoDestino,
            "dusPuertoDestino",
            "dusPuertoDestino"
        );
    respuestaValidacion =
        respuestaValidacion +
        validar_select(dusPaisDestino, "dusPaisDestino", "dusPaisDestino");

    auxtipoespecie = $("#dustipoespecie").val();
    // VALIDACION VB VOLVER   ATRAS, Y GENERAR OPCION POR TIPO => PASAS FUERA 
    //TIPO ESPECIE 3 MISELANEO auxtipoespecie = 3
    if (auxtipoespecie != "3") {
        if (itemArr31[0] != "1") {
            respuestaValidacion = respuestaValidacion + "- VB <br>-" + itemArr31[0] + "-";
        }

    }

    respuestaValidacion = respuestaValidacion + validar_select(dusMoneda, "dusMoneda", "dusMoneda");
    respuestaValidacion = respuestaValidacion + validar_select(ModalidadVenta, "ModalidadVenta", "ModalidadVenta");
    respuestaValidacion =
        respuestaValidacion +
        validar_select(
            ClausulaVentaTransaccion51,
            "ClausulaVentaTransaccion51",
            "ClausulaVentaTransaccion51"
        );
    respuestaValidacion =
        respuestaValidacion +
        validar_select(CodigoFormaPago, "CodigoFormaPago", "CodigoFormaPago");

    if (opcArr1 == 0) {
        respuestaValidacion = respuestaValidacion + "- No Existen ITEM ";
    }

    if (opcArr2 == 0) {
        respuestaValidacion = respuestaValidacion + "- Bultos ";
    }

    if (respuestaValidacion == "") {
        //  alert("Cambio Estado");
        $("#status_proceso").val("1");
        return "1";
    } else {
        // alert(respuestaValidacion);
        //  titulo = "Instructivo";
        // mensaje = respuestaValidacion;
        // carga = "base";
        // mnsActOk(titulo, mensaje, carga);

        return respuestaValidacion;
    }
}

//ACTUALIZA INSTRUCTIVO DE EMBARQUE

function btnactInstructivo() {

    document.getElementById("loadingScreen").style.display = "block";
    setTimeout(actInstructivo, 5000);

    loadingScreen.style.display = "none";

}
function validarParcialidad() {
    const parcial = $("#IndicaDocumentoParcialDus").val();
    const numero = parseInt($("#numeroparcial").val()) || 0;
    const total = parseInt($("#totalparcial").val()) || 0;

    if (parcial == "1") { // SI
        if (numero < 1) {
            validar_error("Error de Parcialidad", "El número de parcialidad debe ser al menos 1.", "numeroparcial");
            return false;
        }
        if (total < 2) {
            validar_error("Error de Parcialidad", "El total de documentos parciales debe ser al menos 2.", "totalparcial");
            return false;
        }
        if (numero > total) {
            validar_error("Error de Parcialidad", "El número parcial no puede ser superior al total.", "numeroparcial");
            return false;
        }
    }
    return true;
}

function initParcialidad() {
    const aux = $("#IndicaDocumentoParcialDus").val();
    if (aux == "1") {
        $("#numeroparcial").prop("disabled", false);
        $("#totalparcial").prop("disabled", false);
    } else {
        $("#numeroparcial").prop("disabled", true);
        $("#numeroparcial").val("0");
        $("#totalparcial").prop("disabled", true);
        $("#totalparcial").val("0");
    }
}

$("#IndicaDocumentoParcialDus").change(function (event) {
    initParcialidad();
});

function actInstructivo() {


    if (!validarParcialidad()) return;

    document.getElementById("loadingScreen").style.display = "block";

    $('#btnPrimerEnvio3').hide();

    bloquearBoton("btnPrimerEnvio11");

    setTimeout(function () {

        const statusProceso = validarCambioEstatus();

        const instructivo = $("#instructivo").val();
        let numeroDus = 0;

        respuesta = eliminarRegistrosItem(instructivo, numeroDus);

        respuestaEncabezado = actEncabezado(instructivo, numeroDus);

        respuestaTemperatura = acttemperatura();

        respuestaExportador = actExportador(instructivo, numeroDus);

        respuestaConsignatario = actConsignatario(instructivo, numeroDus);

        respuestaDYT = actDestinoTransporte(instructivo, numeroDus);

        respuestavb = actVB(instructivo, numeroDus);

        respuestaDYT = actAntecedenteFinancieros(instructivo, numeroDus);

        respobs = actItem(numeroDus, instructivo);

        booking = ($("#booking").val() || "").trim();
        $("#booking").val(booking);
        nombre = $("#nombrecorto").val();

        respubultos = regBultos(instructivo, numeroDus);

        respuestatotales = actTotales(instructivo, numeroDus);

        respuestaDocTrans = actDocTrans(instructivo, numeroDus);

        document.getElementById("loadingScreen").style.display = "none";


        if (statusProceso == "1") {
            // $("#btnPrimerEnvio3").show();
            $("#btnPrimerEnvio4").show();
            titulo = "Instructivo";
            mensaje = "Ha sido Actualizado Con Exito";
            carga = "base";
            loadingScreen.style.display = "none";
            mnsActOk(titulo, mensaje, carga);
        } else {
            titulo = "Instructivo";
            mensaje = "Ha sido Actualizado Con Exito <br> " + statusProceso;
            carga = "base";
            loadingScreen.style.display = "none";
            mnsActOk(titulo, mensaje, carga);
        }
        $('#btnPrimerEnvio11').prop('disabled', false);
        // debugLog("fin actualizar registro");

        desbloquearBoton("btnPrimerEnvio11");
    }, 200);


}

// Parte 2
function eliminarRegistrosItem(instructivo, numeroDus) {
    // debugLog("=> eliminar item / bultos / vb / obs item");

    matriz = new Array(1);
    matriz[0] = "eliminarItemBultosins";
    matriz[1] = "instructivo";
    matriz[2] = instructivo;
    matriz[3] = "numeroDus";
    matriz[4] = numeroDus;

    respuesta = callAjax(matriz, "app/ajax/dus2.ajax.php");
}

function actEncabezado(instructivo, numeroDus) {
    // debugLog("Actualizando Encabezado " + instructivo);

    dustipoespecie = $("#dustipoespecie").val();
    dusbroker = $("#dusbroker").val();

    TipoEnvio = $("#TipoEnvio").val();
    CodigoOficinaAduana = $("#CodigoOficinaAduana").val();
    CodigoTipoOperacion = $("#tipooperacion").val();
    numerointernodepacho = $("#numerointernodepacho").val();
    numeroparcial = $("#numeroparcial").val();
    totalparcial = $("#totalparcial").val();
    porcentaje = $("#porcentaje").val();
    CodigoDespachador = $("#CodigoDespachador").val();

    if (numerointernodepacho == "S/I") { numerointernodepacho = "0"; }
    sps = $("#sps").val();
    status_proceso = $("#status_proceso").val();

    // return respuestaEstado;

    IndicaDocumentoParcialDus = $("#IndicaDocumentoParcialDus").val();

    matriz = new Array(1);
    matriz[0] = "actRegEncabezado";
    matriz[1] = "numerodus";
    matriz[2] = numeroDus;
    matriz[3] = "instructivo";
    matriz[4] = instructivo;
    matriz[5] = "TipoEnvio";
    matriz[6] = TipoEnvio;
    matriz[7] = "CodigoOficinaAduana";
    matriz[8] = CodigoOficinaAduana;
    matriz[9] = "CodigoTipoOperacion";
    matriz[10] = CodigoTipoOperacion;
    matriz[11] = "numerointernodepacho";
    matriz[12] = numerointernodepacho;
    matriz[13] = "numeroparcial";
    matriz[14] = numeroparcial;
    matriz[15] = "totalparcial";
    matriz[16] = totalparcial;
    matriz[17] = "porcentaje";
    matriz[18] = porcentaje;
    matriz[19] = "CodigoDespachador";
    matriz[20] = CodigoDespachador;
    matriz[21] = "tipoespecie";
    matriz[22] = dustipoespecie;
    matriz[23] = "broker";
    matriz[24] = dusbroker;
    matriz[25] = "sps";
    matriz[26] = sps;
    matriz[27] = "status_proceso";
    matriz[28] = status_proceso;
    matriz[29] = "IndicaDocumentoParcialDus";
    matriz[30] = IndicaDocumentoParcialDus;

    dustipoespecie;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
}

// ACTUALIZACION EXPORTADOR PARA DUS
function actExportador(instructivo, numeroDus) {
    // EXPORTADOR
    // debugLog("Actualizando Exportador " + instructivo);

    dusExportador = $("#dusExportador").val();
    CodigoTipoDocumentoIdentificacion = $("#CodigoTipoDocumentoIdentificacion").val();
    RutExportador = $("#RutExportador").val();
    NombreExportador = $("#NombreExportador").val();

    ApellidoExportador = $("#ApellidoExportador").val();
    ApellidoExportador = $("#ApellidoExportador").val();
    comuna = $("#dusComunaExportador").val();
    nombrecorto = $("#nombrecorto").val();
    booking = ($("#booking").val() || "").trim();
    $("#booking").val(booking);

    codigoAgente = $("#dusAgente").val();
    descripcionAgente = $("#dusAgente option:selected").html();
    idAgente = $("#dusAgente :selected").attr("value2");
    referencia = $("#Referencia").val();
    correo = "";
    // debugLog("codigo agente " + codigoAgente);

    respuestaEstado = 0;

    respuestaValidacion = validar_select(dusExportador, "dusExportador", "dusExportador");
    if (respuestaValidacion != "ok") {
        respuestaEstado++;
    }

    respuestaValidacion = validar_select(
        codigoAgente,
        "dusAgente",
        "dusAgente"
    );
    if (respuestaValidacion != "ok") {
        respuestaEstado++;
    }

    /*
    if (respuestaEstado > 0) {
      return respuestaEstado;
    }
   */

    matriz = new Array(1);
    matriz[0] = "actRegExportador";
    matriz[1] = "numeroDus";
    matriz[2] = numeroDus;
    matriz[3] = "instructivo";
    matriz[4] = instructivo;
    matriz[5] = "dusExportador";
    matriz[6] = dusExportador;
    matriz[7] = "CodigoTipoDocumentoIdentificacion";
    matriz[8] = CodigoTipoDocumentoIdentificacion;
    matriz[9] = "RutExportador";
    matriz[10] = RutExportador;
    matriz[11] = "NombreExportador";
    matriz[12] = NombreExportador;
    matriz[13] = "ApellidoExportador";
    matriz[14] = ApellidoExportador;
    matriz[15] = "comuna";
    matriz[16] = comuna;
    matriz[17] = "nombrecorto";
    matriz[18] = nombrecorto;
    matriz[19] = "booking";
    matriz[20] = booking;
    matriz[21] = "codigoAgente";
    matriz[22] = codigoAgente;
    matriz[23] = "descripcionAgente";
    matriz[24] = descripcionAgente;
    matriz[25] = "idAgente";
    matriz[26] = idAgente;
    matriz[27] = "referencia";
    matriz[28] = referencia;
    matriz[29] = "correo";
    matriz[30] = correo;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
}

// ACTUALIZACION CONSIGNATARIO PARA DUS
function actConsignatario(instructivo, numeroDus) {
    // debugLog("Actualizando consigantario " + instructivo);

    NombreConsignatario = $("#NombreConsignatario").val();
    dusConsignatario = $("#dusConsignatario").val();

    respuestaValidacion = validar_select(
        dusConsignatario,
        "dusConsignatario",
        "dusConsignatario"
    );
    if (respuestaValidacion != "ok") {
        respuestaEstado++;
    }
    /*
    if (respuestaEstado > 0) {
      return respuestaEstado;
    }
  */
    matriz = new Array(1);
    matriz[0] = "actRegConsignatario";
    matriz[1] = "numeroDus";
    matriz[2] = numeroDus;
    matriz[3] = "instructivo";
    matriz[4] = instructivo;
    matriz[5] = "NombreConsignatario";
    matriz[6] = NombreConsignatario;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");

    return respuesta;
}

function actDestinoTransporte(instructivo, numeroDus) {
    //DESTINO Y TRANSPORTE

    // debugLog("Actualizando Destino y Transporte " + instructivo);

    dusPuerto = $("#dusPuerto").val();
    dusRegion = $("#dusRegion").val();
    dusTipoCarga = $("#TipoCarga").val();
    GlosaPuertoEmbarque51 = $("#dusPuerto option:selected").text();
    dusViaTransporte = $("#dusViaTransporte").val();
    dusPuertoDestino = $("#dusPuertoDestino").val();
    CodigoPuertoDeDesembarque51 = $("#dusPuertoDestino option:selected").val();
    GlosaPuertoDesembarque51 = $("#dusPuertoDestino option:selected").text();

    dusPaisDestino2 = $("#dusPaisDestino").val();
    dusPaisDestino = $("#dusPaisDestino option:selected").text();
    CodigoPaisDestino51 = $("#CodigoPaisDestino51").val();
    GlosaPaisDestino51 = $("#dusPaisDestino option:selected").text();
    dusPaisAdquisicion = $("#dusPaisAdquisicion option:selected").text();
    dusPaisAdquisicion2 = $("#dusPaisAdquisicion").val();
    CodigoPaisAdquisicion51 = $("#CodigoPaisAdquisicion51").val();
    dusCompaniaTrans = $("#dusCompaniaTrans").val();
    CodigoPaisCompaniaTransportadora51 = $("#dusCompaniaTrans  option:selected").attr("pais");
    NombreCompaniaTransportadora = $("#dusCompaniaTrans option:selected").text();
    RUTCompaniaTransportadora = $("#RUTCompaniaTransportadora").val();
    EmisorDocumentoTransporte = $("#EmisorDocumentoTransporte option:selected").text();
    RUTEmisorDocumentoTransporte = $("#RUTEmisorDocumentoTransporte").val();

    iddusPuertoDestino = $("#dusPuertoDestino option:selected").attr("value2");

    matriz = new Array(1);
    matriz[0] = "actRegDestinoTranporte";
    matriz[1] = "numeroDus";
    matriz[2] = numeroDus;
    matriz[3] = "instructivo";
    matriz[4] = instructivo;
    matriz[5] = "puertoembarque";
    matriz[6] = dusPuerto;
    matriz[7] = "GlosaPuertoEmbarque51";
    GlosaPuertoEmbarque51 = (GlosaPuertoEmbarque51 || "").slice(0, 20);
    matriz[8] = GlosaPuertoEmbarque51;
    matriz[9] = "dusRegion";
    matriz[10] = dusRegion;
    matriz[11] = "dusTipoCarga";
    matriz[12] = dusTipoCarga;
    matriz[13] = "dusRegion";
    matriz[14] = dusRegion;
    matriz[15] = "dusViaTransporte";
    matriz[16] = dusViaTransporte;
    matriz[17] = "dusPuertoDestino";
    matriz[18] = dusPuertoDestino;
    matriz[19] = "CodigoPuertoDeDesembarque51";
    matriz[20] = CodigoPuertoDeDesembarque51;
    matriz[21] = "GlosaPuertoDesembarque51";
    matriz[22] = GlosaPuertoDesembarque51;
    matriz[23] = "dusPaisDestino";
    matriz[24] = dusPaisDestino;
    matriz[25] = "CodigoPaisDestino51";
    matriz[26] = CodigoPaisDestino51;
    matriz[27] = "GlosaPaisDestino51";
    matriz[28] = GlosaPaisDestino51;
    matriz[29] = "dusPaisAdquisicion";
    matriz[30] = dusPaisAdquisicion;
    matriz[31] = "CodigoPaisAdquisicion51";
    matriz[32] = CodigoPaisAdquisicion51;
    matriz[33] = "dusCompaniaTrans";
    matriz[34] = dusCompaniaTrans;
    matriz[35] = "CodigoPaisCompaniaTransportadora51";
    matriz[36] = CodigoPaisCompaniaTransportadora51;
    matriz[37] = "NombreCompaniaTransportadora";
    matriz[38] = NombreCompaniaTransportadora;
    matriz[39] = "RUTCompaniaTransportadora";
    matriz[40] = RUTCompaniaTransportadora;
    matriz[41] = "EmisorDocumentoTransporte";
    matriz[42] = EmisorDocumentoTransporte;
    matriz[43] = "RUTEmisorDocumentoTransporte";
    matriz[44] = RUTEmisorDocumentoTransporte;
    matriz[45] = "iddusPuertoDestino";
    matriz[46] = iddusPuertoDestino;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");

    return respuesta;
}

function actAntecedenteFinancieros(instructivo, numeroDus) {
    // debugLog("Antecedentes Financieros " + instructivo);
    // antecedentes finiancieros

    dusMoneda = $("#dusMoneda").val();
    ModalidadVenta = $("#ModalidadVenta").val();
    ClausulaVentaTransaccion51 = $("#ClausulaVentaTransaccion51").val();
    CodigoFormaPago = $("#CodigoFormaPago").val();
    ValorClausulaVenta = "0"; //"$("#ValorClausulaVenta").val()";
    ComisionesEnElExterior = "0"; //$("#ComisionesEnElExterior").val();
    otrosgastosdeducibles = "0"; //$("#otrosgastosdeducibles").val();
    ValorTotalFOB = "0"; // $("#ValorTotalFOB").val();
    fechapago = $("#fechapago").val() || "";
    valorliquidoretorno = "0"; // $("#valorliquidoretorno").val();

    totalcif = "0";

    flete = "0";
    seguro = "0";

    otros = 0; // $("#ValorTotalFOB").val();
    const fechaActual = new Date();

    const dia = fechaActual.getDate();
    const mes = fechaActual.getMonth() + 1; // Los meses comienzan desde 0
    const anio = fechaActual.getFullYear();

    const fechaTexto2 = `${anio}/${mes}/${dia}`;
    respuestaEstado = 0;

    fechapago = $("#fechapago").val() || "";

    matriz = new Array(1);
    matriz[0] = "actAntecedentesFinancieros";
    matriz[1] = "numeroDus";
    matriz[2] = numeroDus;
    matriz[3] = "instructivo";
    matriz[4] = instructivo;
    matriz[5] = "dusMoneda";
    matriz[6] = dusMoneda;
    matriz[7] = "ModalidadVenta";
    matriz[8] = ModalidadVenta;
    matriz[9] = "ClausulaVentaTransaccion51";
    matriz[10] = ClausulaVentaTransaccion51;
    matriz[11] = "CodigoFormaPago";
    matriz[12] = CodigoFormaPago;
    matriz[13] = "ValorClausulaVenta";
    matriz[14] = ValorClausulaVenta;
    matriz[15] = "ComisionesEnElExterior";
    matriz[16] = ComisionesEnElExterior;
    matriz[17] = "otrosgastosdeducibles";
    matriz[18] = otrosgastosdeducibles;
    matriz[19] = "ValorTotalFOB";
    matriz[20] = ValorTotalFOB;
    matriz[21] = "fechapago";
    matriz[22] = fechapago;
    matriz[23] = "valorliquidoretorno";
    matriz[24] = valorliquidoretorno;
    matriz[25] = "regsusp";
    matriz[26] = 0;
    matriz[27] = "flete";
    matriz[28] = flete;
    matriz[29] = "seguro";
    matriz[30] = seguro;
    matriz[31] = "totalcif";
    matriz[32] = totalcif;

    // debugLog(matriz);
    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");

    return respuesta;
}

// fn act instructivo
//******************************** */
// FUNCIONES ACTUALIZAR INSTRUCTIVO
//******************************** */

function actVB(instructivo, numeroDus) {
    // ACTUALIZAR VISTOS BUENOS

    let largo = itemArr31.length;
    respuestaEstado = 0;

    contadorvb = 0;
    // debugLog("Actualizando Vistos Buenos " + instructivo);
    const fechaActual = new Date();

    const dia = fechaActual.getDate();
    const mes = fechaActual.getMonth() + 1; // Los meses comienzan desde 0
    const anio = fechaActual.getFullYear();

    const fechaTexto2 = `${anio}/${mes}/${dia}`;
    for (var i = 0; i < opcArr3; i++) {
        secuenciavistobueno = itemArr31[i];
        codigovistobueno = itemArr32[i];
        resolucionvistobueno = itemArr33[i];
        glosavistobueno = itemArr34[i];
        serievistobueno = itemArr35[i];
        fechavistobueno = itemArr36[i];

        contadorvb++;

        if (fechavistobueno == "") {
            fechavistobueno = fechaTexto2;
            // debugLog("entre a asignar fecha");
        }
        matriz = new Array(1);
        matriz[0] = "crearVistosBuenos";
        matriz[1] = "numeroDus";
        matriz[2] = numeroDus;
        matriz[3] = "instructivo";
        matriz[4] = instructivo;
        matriz[5] = "secuenciavistobueno";
        matriz[6] = secuenciavistobueno;
        matriz[7] = "codigovistobueno";
        matriz[8] = codigovistobueno;
        matriz[9] = "resolucionvistobueno";
        matriz[10] = "1";
        matriz[11] = "glosavistobueno";
        matriz[12] = glosavistobueno;
        matriz[13] = "serievistobueno";
        matriz[14] = serievistobueno;
        matriz[15] = "fechavistobueno";
        matriz[16] = fechavistobueno;
        // debugLog("=>" + fechavistobueno + "<=");
        // debugLog(matriz);
        respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
    }
}

function actItem(numeroDus, instructivo) {
    // REGISTRAR ITEMS  cajas bruto unodad * cantidad
    // debugLog("REGISTRAR ITEM");

    if (opcArr1 == 0) {
        return;
    }

    let largo = itemArr1.length;
    respuestaEstado = 0;

    cantaux = 0;
    for (var i = 0; i < opcArr1; i++) {
        auxsecuencia = i + 1;
        codigoarancel = itemArr1[i];
        codigoaranceludm = itemArr2[i];
        cantidaddemercancias = itemArr3[i];
        fobunitario = itemArr4[i];
        fobus = itemArr5[i];
        pesoneto = itemArr0[i];
        pesobrutoitem = itemArr6[i];
        especie = itemArr7[i];
        variedad = itemArr8[i];
        descriptor = itemArr9[i];
        fobcaja = itemArr10[i];
        kiloneto = itemArr11[i];
        kilobruto = itemArr12[i];
        bultoitem = itemArr13[i];

        cantaux = cantaux + parseFloat(cantidaddemercancias);

        matriz[0] = "crearRegItem";
        matriz[1] = "numeroDus";
        matriz[2] = numeroDus;
        matriz[3] = "instructivo";
        matriz[4] = instructivo;
        matriz[5] = "secuencia";
        matriz[6] = auxsecuencia;
        matriz[7] = "codigoarancel";
        matriz[8] = codigoarancel;
        matriz[9] = "codigoaranceludm";
        matriz[10] = codigoaranceludm;
        matriz[11] = "cantidaddemercancias";
        matriz[12] = cantidaddemercancias;
        matriz[13] = "fobunitario";
        matriz[14] = fobunitario;
        matriz[15] = "fobus";
        matriz[16] = fobus;
        matriz[17] = "pesoneto";
        matriz[18] = pesoneto;
        matriz[19] = "pesobrutoitem";
        matriz[20] = pesobrutoitem;
        matriz[21] = "especie";
        matriz[22] = especie;
        matriz[23] = "variedad";
        matriz[24] = variedad;
        matriz[25] = "descriptor";
        matriz[26] = descriptor;
        matriz[27] = "fobcaja";
        matriz[28] = fobcaja;
        matriz[29] = "kiloneto";
        matriz[30] = kiloneto;
        matriz[31] = "kilobruto";
        matriz[32] = kilobruto;
        matriz[33] = "bultoitem";
        matriz[34] = bultoitem;
        matriz[35] = "leg";
        matriz[36] = "1";

        respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
        iditem = respuesta.detalle[0].id;
        // debugLog(respuesta);

        regObsItem(numeroDus, instructivo, i, variedad, iditem);
        // debugLog("fin item ver");
    }

    $("#auxcant").val(cantaux);
}

function actDocTrans(instructivo, numeroDus) {
    // debugLog("Actualizar Doc Transporte " + instructivo);

    let totalFilas = $("#tablaDocumentosTransporte tbody tr").length;

    if (totalFilas > 0) {
        // Iteramos sobre las filas de la tabla de documentos de transporte
        // y guardamos aquellas que estén pendientes (habilitadas/editadas).
        $("#tablaDocumentosTransporte tbody tr").each(function () {
            let disabled = $(this).find("input").prop("disabled");
            if (!disabled) {
                let idAttr = $(this).attr("id");
                if (idAttr) {
                    let idx = idAttr.split("_")[1];
                    guardarDocumentoTransporte(idx);
                }
            }
        });
    } else {
        // Legacy fallback: si la tabla no existe o está vacía, usamos el comportamiento original.
        ot = $("#ot").val();
        dusPuerto = $("#dusPuerto").val();

        let matriz = new Array(1);
        matriz[0] = "crearRegDocumentoTransporte";
        matriz[1] = "numeroDus";
        matriz[2] = numeroDus;
        matriz[3] = "instructivo";
        matriz[4] = instructivo;
        matriz[5] = "ot";
        matriz[6] = ot;
        matriz[7] = "puerto";
        matriz[8] = dusPuerto;

        respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
    }

    // debugLog("Fin Actualizar Doc Transporte");
}

function actTotales(instructivo, numeroDus) {
    // debugLog("Actualizar Totales");

    totalitems = $("#totalitems").val();
    totalbultos = $("#totalbultos").val();
    pesototal = $("#pesototal").val();
    valorfobtotal = $("#valorfobtotal").val();
    if (valorfobtotal == "") {
        valorfobtotal = "0";
    }
    segurototal = $("#segurototal").val();
    if (segurototal == "") {
        segurototal = "0";
    }
    fletetotal = $("#fletetotal").val();
    if (fletetotal == "") {
        fletetotal = "0";
    }
    valorciftotal = $("#valorciftotal").val();
    if (valorciftotal == "") {
        valorciftotal = "0";
    }
    obsgenerales = $("#obsgenerales").val();
    if (obsgenerales == "") {
        obsgenerales = "    ";
    }

    matriz[0] = "actRegTotales";
    matriz[1] = "numeroDus";
    matriz[2] = numeroDus;
    matriz[3] = "instructivo";
    matriz[4] = instructivo;
    matriz[5] = "totalitems";
    matriz[6] = totalitems;
    matriz[7] = "totalbultos";
    matriz[8] = totalbultos;
    matriz[9] = "pesototal";
    matriz[10] = pesototal;
    matriz[11] = "valorfobtotal";
    matriz[12] = valorfobtotal;
    matriz[13] = "segurototal";
    matriz[14] = segurototal;
    matriz[15] = "fletetotal";
    matriz[16] = fletetotal;
    matriz[17] = "valorciftotal";
    matriz[18] = valorciftotal;
    matriz[19] = "obsgenerales";
    matriz[20] = obsgenerales;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
}
//Calculos valores input
function actTotalesCal() {
    suma = 0;

    // debugLog("largo arreglo " + itemArr5.length);

    for (let i = 0; i < itemArr5.length; i++) {
        // debugLog("entro a sumar ");
        suma += parseFloat(itemArr5[i]);
        // debugLog(itemArr5[i]);
    }

    $("#valorfobtotal").val(suma.toFixed(2));

    // debugLog("calculando valores entrada totales " + suma);
}
function obtSubContinnente() {
    sub = "nuevosubcontinente";
    return sub;
}


// REGISTRO BULTOS  PARA DUS 
function regBultos(instructivo, numeroDus) {
    // debugLog("REGISTRAR BULTOS para => " + opcArr2);

    if (opcArr2 == 0) {
        // debugLog("sin registros bultos");
        return;
    }
    sunconti = obtSubContinnente();

    for (var i = 0; i < opcArr2; i++) {

        // debugLog("entro a registrar bulto");
        auxsecuencia = i + 1;
        codigobulto51 = itemArr21[i];
        cantidadbultos = itemArr24[i];
        subcontinente = itemArr23[i];

        let cadena = subcontinente || "";
        let palabras = cadena.split(" ");
        let auxcant = $("#auxcant").val();

        // Si auxcant tiene valor, lo usamos; de lo contrario mantenemos el prefijo original
        let prefijo = (auxcant && auxcant.trim() !== "") ? auxcant : (palabras[0] || "");

        // Filtramos el resto de las palabras para evitar "undefined" o elementos vacíos
        let resto = palabras.slice(1).filter(p => typeof p !== "undefined" && p !== "undefined" && p !== "");

        if (resto.length > 0) {
            subcontinente = prefijo + " " + resto.join(" ");
        } else {
            subcontinente = prefijo;
        }


        nombre = itemArr22[i];
        bultoembalaje = itemArr25[i];
        bultoembalajecod = itemArr26[i];
        bultocantidad = itemArr27[i];
        bultodsc = itemArr28[i];

        matriz = new Array(1);
        matriz[0] = "crearRegBulto";
        matriz[1] = "numeroDus";
        matriz[2] = numeroDus;
        matriz[3] = "instructivo";
        matriz[4] = instructivo;
        matriz[5] = "secuencia";
        matriz[6] = auxsecuencia;
        matriz[7] = "codigobulto51";
        matriz[8] = codigobulto51;
        matriz[9] = "cantidadbultos";
        matriz[10] = cantidadbultos;
        matriz[11] = "subcontinente";
        matriz[12] = subcontinente;
        matriz[13] = "nombre";
        matriz[14] = nombre;
        matriz[15] = "bultoembalaje";
        matriz[16] = bultoembalaje;
        matriz[17] = "bultoembalajecod";
        matriz[18] = bultoembalajecod;
        matriz[19] = "bultocantidad";
        matriz[20] = bultocantidad;
        matriz[21] = "bultodsc";
        matriz[22] = bultodsc;

        respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");

        if (typeof window.logger !== 'undefined') {
            window.logger.info("Respuesta de crearRegBulto:", respuesta);
        }
        
        let hasError = false;
        if (!respuesta) {
            hasError = true;
        } else if (typeof respuesta === 'string') {
            hasError = respuesta.includes("error") || respuesta === "";
        } else if (typeof respuesta === 'object') {
            hasError = respuesta.status !== 200 && respuesta.status !== "success";
        }

        if (hasError) {
            if (typeof window.logger !== 'undefined') {
                window.logger.error("Fallo al crear bulto. Matriz enviada:", matriz, "Respuesta:", respuesta);
            }
            alert("Error interno al generar el bulto. Revisa la consola para más detalles.");
        }

        //  alert("vuelvo de registrar bulto " + respuesta);
    }
    // debugLog("salgo de  registrar bulto");
    return "ok";
}
// REGISTRO ITEM PARA DUS
function regObsItem(numeroDus, instructivo, i, variedad, iditem) {
    // debugLog("Comienzo a Registrar Obs Item");

    obs1 = itemObs1[i];
    valor1 = itemVal1[i];
    glosa1 = itemGlosa1[i];

    obs2 = itemObs2[i];
    valor2 = itemVal2[i];
    glosa2 = itemGlosa2[i];

    obs3 = itemObs3[i];
    valor3 = itemVal3[i];
    glosa3 = itemGlosa3[i];

    if (obs1 == "") {
        obs1 = " ";
    }
    if (valor1 == "") {
        valor1 = " ";
    }
    if (glosa1 == "") {
        glosa1 = " ";
    }

    if (obs2 == "") {
        obs2 = " ";
    }
    if (valor2 == "") {
        valor2 = " ";
    }
    if (glosa2 == "") {
        glosa2 = " ";
    }

    if (obs3 == "") {
        obs3 = " ";
    }
    if (valor3 == "") {
        valor3 = " ";
    }
    if (glosa3 == "") {
        glosa3 = " ";
    }

    matriz = new Array(1);
    matriz[0] = "newObsItem";
    matriz[1] = "numeroDus";
    matriz[2] = numeroDus;
    matriz[3] = "instructivo";
    matriz[4] = instructivo;
    matriz[5] = "obs1";
    matriz[6] = obs1;
    matriz[7] = "valor1";
    matriz[8] = valor1;
    matriz[9] = "glosa1";
    matriz[10] = glosa1;
    matriz[11] = "obs2";
    matriz[12] = obs2;
    matriz[13] = "valor2";
    matriz[14] = valor2;
    matriz[15] = "glosa2";
    matriz[16] = glosa2;
    matriz[17] = "obs3";
    matriz[18] = obs3;
    matriz[19] = "valor3";
    matriz[20] = valor3;
    matriz[21] = "glosa3";
    matriz[22] = glosa3;
    matriz[23] = "variedad";
    matriz[24] = variedad;
    matriz[25] = "iditem";
    matriz[26] = iditem;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
}

//************************************ */
// FIN  FUNCIONES ACTUALIZAR INSTRUCTIVO
//************************************ */

//******************************** */
// LEGALIZACION
//******************************** */
function grabarLegalizacion() {
    instructivo = $("#instructivo").val();

    // LEGALIZACION
    // debugLog("Inicio Legalizacion " + instructivo);

    var datos = new FormData();
    datos.append("actLegalizacion", "ok");
    datos.append("instructivo", instructivo);

    $.ajax({
        url: "ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) { },
    });

    return "ok";
}

//******************************** */
// FIN LEGALIZACION
//******************************** */

function grabarSinAduana() {
    // debugLog("entrando a  grabar sin aduana");

    numeroDus = 0;
    //ot = $("#ot").val();
    //  interno = $("#interno").val();
    interno = "0";
    ot = $("#ot").val();
    var datos = new FormData();
    datos.append("crearRegDus", "ok");
    datos.append("ot", ot);
    datos.append("interno", "0");
    $.ajax({
        async: false,
        url: "ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            // debugLog("llego de vuelta");
            //numeroDus = respuesta["detalle"][0].id;
            //debugLog(numeroDus);
        },
    });
}

// ACTUALIZAR ESPECIE - VARIEDAD  ---NO MIGRADO GUZZLE
function actCodEspecie() {

    $("#codigovariedad").empty();
    rut = $("#RutExportador").val();
    rutf = rut.split("-")[0];

    codigo = $("#codigoespecie").val();

    matriz = new Array(1);
    matriz[0] = "obtvaridadselectcliente33";
    matriz[1] = "rut";
    matriz[2] = rutf;
    matriz[3] = "especie";
    matriz[4] = codigo;

    // debugLog(matriz);

    respuesta = callAjaxSelectID(matriz, "app/ajax/variedades.ajax.php");

    $("#codigovariedad").prepend(respuesta);

    // ELIMINAR OPCION => TODOS
    $("#codigovariedad option:contains('Todos')").remove();

    // Automatización de Unidad de Medida (UDM)
    if (codigo && codigo !== "0" && codigo !== "") {
        let matEspecie = new Array(1);
        matEspecie[0] = "obtespeciesdet";
        matEspecie[1] = "id";
        matEspecie[2] = codigo;

        let resEspecie = callAjax(matEspecie, "app/ajax/especies.ajax.php");

        if (resEspecie && resEspecie.status == "200" && resEspecie.detalle && resEspecie.detalle.length > 0) {
            let udm = resEspecie.detalle[0].unidadmedidacodigo;
            if (udm && udm.toString().trim() !== "" && udm.toString().trim() !== "0") {
                // Existe relación
                $("#codigoareanceldb").val(udm).trigger("change");
                $("#codigoareanceldb").prop("disabled", true);
            } else {
                // No existe relación
                $("#codigoareanceldb").val("0").trigger("change");
                $("#codigoareanceldb").prop("disabled", true);
                mnsValidacionCampos("Atención", "La especie seleccionada no tiene una Unidad de Medida (UDM) relacionada en la base de datos.", "");
            }
        } else {
            $("#codigoareanceldb").prop("disabled", false);
        }
    } else {
        $("#codigoareanceldb").val("0").trigger("change");
        $("#codigoareanceldb").prop("disabled", false);
    }
}
// ACTUALIZAR ESPECIE - VARIEDAD
function actCodVariedad() {
    codigo = $("#codigovariedad").val();

    $("#codigoarancel").val(codigo);

    // debugLog("condigo => " + codigo);
}

$("#IndicaDocumentoParcialDus").change("onselect", function (event) {
    aux = $("#IndicaDocumentoParcialDus").val();
    if (aux == "1") {
        $("#numeroparcial").prop("disabled", false);
        $("#totalparcial").prop("disabled", false);
    }
    if (aux == "2") {
        $("#numeroparcial").prop("disabled", true);
        $("#numeroparcial").val("0");
        $("#totalparcial").prop("disabled", true);
        $("#totalparcial").val("0");
    }
});

// BOTON NUEVA INSTRUCTIVOEMBARQUE
function nuevoInstructivoEmbarqueCab(id) {
    auxmanifiesto = $("#auxmanifiesto").val();
    window.location = "instructivoembarque-create-" + id + "-" + auxmanifiesto;
}

// Parte 3
/** A rev */
function grabarNuevoInst() {
    id = $("#idauxot").val();

    nuevoReferencia = $("#nuevoReferencia").val();
    nuevoCierre = $("#nuevoCierre").val();
    nuevoExportador = $("#nuevoExportador").val();
    nuevoPorcentaje = $("#nuevoPorcentaje").val();
    nuevoFecha = $("#nuevoFecha").val();
    nuevoHora = $("#nuevoHora").val();
    nuevoNroViaje = $("#nuevoNroViaje").val();
    nuevoNroViajeDet = $("#nuevoNroViajeDet").val();
    nuevoFechaV = $("#nuevoFechaV").val();
    nuevoCompania = $("#nuevoCompania").val();
    nuevoEmisor = $("#nuevoEmisor").val();
    nuevoBooking = ($("#nuevoBooking").val() || "").trim();
    $("#nuevoBooking").val(nuevoBooking);
    nuevoPuertoEmbarque = $("#nuevoPuertoEmbarque").val();
    nuevoPuertoDestino = $("#nuevoPuertoDestino").val();
    nuevoPaisDestino = $("#nuevoPaisDestino").val();
    nuevoAduanaPresentacion = $("#nuevoAduanaPresentacion").val();
    nuevoConsignatario = $("#nuevoConsignatario").val();
    nuevoCodigoFrusan = $("#nuevoCodigoFrusan").val();
    nuevoObs = $("#nuevoObs").val();

    nuevoTipoEmbarque = $("#nuevoTipoEmbarque").val();
    nuevoTipoBulto = $("#nuevoTipoBulto").val();
    nuevoNumeroContenedores = $("#nuevoNumeroContenedores").val();
    nuevoGradosCelsius = $("#nuevoGradosCelsius").val();
    nuevoVentilacion = $("#nuevoVentilacion").val();
    nuevoTipoCarga = $("#nuevoTipoCarga").val();
    nuevoFormaPago = $("#nuevoFormaPago").val();
    nuevoModalidadVenta = $("#nuevoModalidadVenta").val();
    nuevoMarca = $("#nuevoMarca").val();
    nuevoViaTransporte = $("#nuevoViaTransporte").val();
    nuevoClausulaVenta = $("#nuevoClausulaVenta").val();
    nuevoMoneda = $("#nuevoMoneda").val();
    nuevoFechaPago = $("#nuevoFechaPago").val();
    nuevoPallet = $("#nuevoPallet").val();
    nuevoRegion = $("#nuevoRegion").val();
    nuevoNAduana = $("#nuevoNAduana").val();
    nuevoOtros1 = $("#nuevoOtros1").val();
    nuevoOtros2 = $("#nuevoOtros2").val();
    nuevoObsAduana = $("#nuevoObsAduana").val();

    auxValidacion = "";
    auxValidacion =
        auxValidacion +
        validar_espacio(nuevoReferencia, "Referencia", "nuevoReferencia");
    auxValidacion =
        auxValidacion +
        validar_espacio(nuevoCierre, "nuevoCierre", "nuevoCierre");
    auxValidacion =
        auxValidacion +
        validar_espacio(nuevoExportador, "nuevoExportador", "nuevoExportador");
    auxValidacion =
        auxValidacion +
        validar_espacio(nuevoPorcentaje, "nuevoPorcentaje", "nuevoPorcentaje");
    auxValidacion =
        auxValidacion + validar_espacio(nuevoFecha, "nuevoFecha", "nuevoFecha");
    auxValidacion =
        auxValidacion + validar_espacio(nuevoHora, "nuevoHora", "nuevoHora");
    auxValidacion =
        auxValidacion +
        validar_espacio(nuevoNroViaje, "nuevoNroViaje", "nuevoNroViaje");
    auxValidacion =
        auxValidacion +
        validar_espacio(
            nuevoNroViajeDet,
            "nuevoNroViajeDet",
            "nuevoNroViajeDet"
        );
    auxValidacion =
        auxValidacion +
        validar_espacio(nuevoFechaV, "nuevoFechaV", "nuevoFechaV");
    auxValidacion =
        auxValidacion +
        validar_espacio(nuevoCompania, "nuevoCompania", "nuevoCompania");
    auxValidacion =
        auxValidacion +
        validar_espacio(nuevoEmisor, "nuevoEmisor", "nuevoEmisor");
    auxValidacion =
        auxValidacion +
        validar_espacio(nuevoBooking, "nuevoBooking", "nuevoBooking");
    auxValidacion =
        auxValidacion +
        validar_select(
            nuevoPuertoEmbarque,
            "nuevoPuertoEmbarque",
            "nuevoPuertoEmbarque"
        );
    auxValidacion =
        auxValidacion +
        validar_select(
            nuevoPuertoDestino,
            "nuevoPuertoDestino",
            "nuevoPuertoDestino"
        );
    auxValidacion =
        auxValidacion +
        validar_select(
            nuevoPaisDestino,
            "nuevoPaisDestino",
            "nuevoPaisDestino"
        );
    auxValidacion =
        auxValidacion +
        validar_select(
            nuevoAduanaPresentacion,
            "nuevoAduanaPresentacion",
            "nuevoAduanaPresentacion"
        );
    auxValidacion =
        auxValidacion +
        validar_select(
            nuevoConsignatario,
            "nuevoConsignatario",
            "nuevoConsignatario"
        );
    auxValidacion =
        auxValidacion +
        validar_espacio(
            nuevoCodigoFrusan,
            "nuevoCodigoFrusan",
            "nuevoCodigoFrusan"
        );
    auxValidacion =
        auxValidacion + validar_espacio(nuevoObs, "nuevoObs", "nuevoObs");

    auxValidacion =
        auxValidacion +
        validar_select(
            nuevoTipoEmbarque,
            "nuevoTipoEmbarque",
            "nuevoTipoEmbarque"
        );
    auxValidacion =
        auxValidacion +
        validar_select(nuevoTipoBulto, "nuevoTipoBulto", "nuevoTipoBulto");
    auxValidacion =
        auxValidacion +
        validar_espacio(
            nuevoNumeroContenedores,
            "nuevoNumeroContenedores",
            "nuevoNumeroContenedores"
        );
    auxValidacion =
        auxValidacion +
        validar_espacio(
            nuevoGradosCelsius,
            "nuevoGradosCelsius",
            "nuevoGradosCelsius"
        );
    auxValidacion =
        auxValidacion +
        validar_espacio(
            nuevoVentilacion,
            "nuevoVentilacion",
            "nuevoVentilacion"
        );
    auxValidacion =
        auxValidacion +
        validar_select(nuevoTipoCarga, "nuevoTipoCarga", "nuevoTipoCarga");
    auxValidacion =
        auxValidacion +
        validar_select(nuevoFormaPago, "nuevoFormaPago", "nuevoFormaPago");
    auxValidacion =
        auxValidacion +
        validar_select(
            nuevoModalidadVenta,
            "nuevoModalidadVenta",
            "nuevoModalidadVenta"
        );
    auxValidacion =
        auxValidacion + validar_espacio(nuevoMarca, "nuevoMarca", "nuevoMarca");
    auxValidacion =
        auxValidacion +
        validar_select(
            nuevoViaTransporte,
            "nuevoViaTransporte",
            "nuevoViaTransporte"
        );
    auxValidacion =
        auxValidacion +
        validar_select(
            nuevoClausulaVenta,
            "nuevoClausulaVenta",
            "nuevoClausulaVenta"
        );
    auxValidacion =
        auxValidacion +
        validar_select(nuevoMoneda, "nuevoMoneda", "nuevoMoneda");
    auxValidacion =
        auxValidacion +
        validar_espacio(nuevoFechaPago, "nuevoFechaPago", "nuevoFechaPago");
    auxValidacion =
        auxValidacion +
        validar_espacio(nuevoPallet, "nuevoPallet", "nuevoPallet");
    auxValidacion =
        auxValidacion +
        validar_select(nuevoRegion, "nuevoRegion", "nuevoRegion");
    auxValidacion =
        auxValidacion +
        validar_espacio(nuevoNAduana, "nuevoNAduana", "nuevoNAduana");
    auxValidacion =
        auxValidacion +
        validar_espacio(nuevoOtros1, "nuevoOtros1", "nuevoOtros1");
    auxValidacion =
        auxValidacion +
        validar_espacio(nuevoOtros2, "nuevoOtros2", "nuevoOtros2");
    auxValidacion =
        auxValidacion +
        validar_espacio(nuevoObsAduana, "nuevoObsAduana", "nuevoObsAduana");

    //  auxValidacion = auxValidacion + validar_numero(codigo, "Codigo", "nuevoCodigoAduana");

    aux =
        "<DocumentoAduaneroDUS>" +
        "<Encabezado>" +
        "<TipoEnvio></TipoEnvio>" +
        "<CodigoDespachador></CodigoDespachador>" +
        "<CodigoOficinaAduana></CodigoOficinaAduana>" +
        "<CodigoTipoOperacion></CodigoTipoOperacion>" +
        "<NumeroInternoDeDespacho></NumeroInternoDeDespacho>" +
        "<CodigoAceptacion></CodigoAceptacion>" +
        "<DvCodigoAceptacion></DvCodigoAceptacion>" +
        "<FechaAceptacion></FechaAceptacion>" +
        "<NumeroAclaracion></NumeroAclaracion>" +
        "<CodigoEncriptadoDus></CodigoEncriptadoDus>" +
        "<IndicaDocumentoParcialDus></IndicaDocumentoParcialDus>" +
        "<CorrelativoParcialidadDus></CorrelativoParcialidadDus>" +
        "<TotalDocumentosParcialesDus></TotalDocumentosParcialesDus>" +
        "<ObservacionesGenerales></ObservacionesGenerales>" +
        "</Encabezado>";

    //   alert(aux);
    if (auxValidacion != "") {
        //   mnsValidacionCampos("Error", auxValidacion);
        exit;
    }

    /*
       var datos = new FormData();
       datos.append("nuevoInstOT","ok");
       datos.append("id",id);

       $.ajax({

          url:"ajax/ordentrabajo.ajax.php",
          method: "POST",
          data: datos,
          cache: false,
          contentType: false,
          processData: false,
          dataType:"json",
          success:function(respuesta){

          }

      });

      */
}
// eliminar *
function grabarNI() {
    //Crear registro dus
    //ot
    //interno

    // GRABAR DUS
    numeroDus = 0;
    ot = $("#ot").val();
    interno = $("#interno").val();

    var datos = new FormData();
    datos.append("crearRegDus", "ok");
    datos.append("ot", ot);
    datos.append("interno", interno);
    $.ajax({
        async: false,
        url: "ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            numeroDus = respuesta["detalle"][0].id;
            // debugLog(numeroDus);
        },
    });

    TipoEnvio = $("#TipoEnvio").val();
    CodigoDespachador = $("#CodigoDespachador").val();
    CodigoOficinaAduana = $("#CodigoOficinaAduana").val();
    CodigoTipoOperacion = $("#CodigoTipoOperacion").val();
    IndicaDocumentoParcialDus = $("#IndicaDocumentoParcialDus").val();
    numerointernodepacho = $("#numerointernodepacho").val();

    var datos = new FormData();
    datos.append("crearRegEncabezado", "ok");
    datos.append("numeroDus", numeroDus);
    datos.append("TipoEnvio", TipoEnvio);
    datos.append("CodigoDespachador", CodigoDespachador);
    datos.append("CodigoOficinaAduana", CodigoOficinaAduana);
    datos.append("CodigoTipoOperacion", CodigoTipoOperacion);
    datos.append("IndicaDocumentoParcialDus", IndicaDocumentoParcialDus);
    datos.append("numerointernodepacho", numerointernodepacho);

    $.ajax({
        async: false,
        url: "ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            // debugLog(respuesta);
        },
    });

    dusExportador = $("#dusExportador").val();
    CodigoTipoDocumentoIdentificacion = $(
        "#CodigoTipoDocumentoIdentificacion"
    ).val();
    RutExportador = $("#RutExportador").val();
    NombreExportador = $("#NombreExportador").val();
    ApellidoExportador = $("#ApellidoExportador").val();

    var datos = new FormData();
    datos.append("crearRegExportador", "ok");
    datos.append("numeroDus", numeroDus);
    datos.append("dusExportador", dusExportador);
    datos.append(
        "CodigoTipoDocumentoIdentificacion",
        CodigoTipoDocumentoIdentificacion
    );
    datos.append("RutExportador", RutExportador);
    datos.append("NombreExportador", NombreExportador);
    datos.append("ApellidoExportador", ApellidoExportador);

    $.ajax({
        async: false,
        url: "ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            // debugLog(respuesta);
        },
    });

    NombreConsignatario = $("#NombreConsignatario").val();

    var datos = new FormData();
    datos.append("crearRegConsignatario", "ok");
    datos.append("numeroDus", numeroDus);
    datos.append("NombreConsignatario", NombreConsignatario);

    $.ajax({
        async: false,
        url: "ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            // debugLog(respuesta);
        },
    });

    NombreConsignatario = $("#NombreConsignatario").val();

    var datos = new FormData();
    datos.append("crearRegConsignatario", "ok");
    datos.append("numeroDus", numeroDus);
    datos.append("NombreConsignatario", NombreConsignatario);

    $.ajax({
        async: false,
        url: "ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            // debugLog(respuesta);
        },
    });

    var datos = new FormData();
    datos.append("crearRegDestinoTranporte", "ok");
    datos.append("numeroDus", numeroDus);
    datos.append("ot", ot);

    $.ajax({
        async: false,
        url: "ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            // debugLog(respuesta);
        },
    });

    // id="1";

    //OBTENER  CABECERA

    var datos = new FormData();
    datos.append("primerEnvio", "ok");
    datos.append("id", numeroDus);
    $.ajax({
        url: "ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            alert(respuesta["respuesta"]["estado"]);
        },
    });
}

function obtVistoBueno() {
    vistobueno = $("#vistobueno option:selected").html();
    idvistobueno = $("#vistobueno").val();

    $("#secuenciavistobueno").val("1");
    $("#codigovistobueno").val(idvistobueno);
    $("#resolucionvistobueno").val("1");
    $("#glosavistobueno").val(vistobueno);
    $("#serievistobueno").val("0");

    // alert(vistobueno +" "+ idvistobueno);
}

/********************************************/
/*** CREACION INSTRUCTIVO DE EMBARQUE GZ ****/
/********************************************/
function grabarCrearInstructivo() {

    document.getElementById("loadingScreen").style.display = "block";

    // debugLog("=> inicio proceso grabar nuevo instructivo ");
    numeroDus = 0;
    ot = $("#ot").val();
    interno = "0";

    cantidad = 0;
    cantidad = validarNuevoIns();

    if (cantidad > 0) { document.getElementById("loadingScreen").style.display = "none"; return; }

    nroInstructivo = obtNroInst();

    if (typeof nroInstructivo === 'object' && nroInstructivo.status === 403) {
        document.getElementById("loadingScreen").style.display = "none";
        if (nroInstructivo.detalle === "REQUIRE_ADMIN_OVERRIDE") {
            Swal.fire({
                title: 'Atención Administrador: Zarpe Vencido',
                text: nroInstructivo.mensaje,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, forzar creación',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById("loadingScreen").style.display = "block";
                    let forzado = obtNroInstForzado();
                    if (typeof forzado === 'object' && forzado.status === 403) {
                        document.getElementById("loadingScreen").style.display = "none";
                        Swal.fire('Error', forzado.detalle, 'error');
                        return;
                    }
                    _continuarGrabandoInstructivo(forzado);
                }
            });
            return;
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Acción Bloqueada',
                text: nroInstructivo.detalle
            });
            return;
        }
    }

    _continuarGrabandoInstructivo(nroInstructivo);
}

function _continuarGrabandoInstructivo(nroInstructivo) {
    // debugLog("=> Nuevo numero de instructivo " + nroInstructivo);

    resp1 = nuevaCabecera(nroInstructivo);
    resp11 = nuevaTemperatura(nroInstructivo);
    resp2 = nuevoExportador(nroInstructivo);
    resp3 = nuevoConsignatario(nroInstructivo);

    resp5 = nuevoDocTransporte(nroInstructivo);

    resp6 = nuevoDestinoTranporte(nroInstructivo);

    resp7 = nuevoAntecedentesFinancieros(nroInstructivo);

    resp8 = nuevoTotales(nroInstructivo);
    // debugLog("recargo pagina con nro " + nroInstructivo);

    resp9 = nuevoDeclarados(nroInstructivo);


    /**
     * Define los Vistos Buenos (VB) requeridos según el Tipo de Especie.
     * Mapeo basado estrictamente en el Anexo 51 (Tabla 38) de Aduanas de Chile.
     * 
     * Mapeo de campos a DUS (XML Anexo 35):
     * - itemArr31: SecuencialVistoBueno (Correlativo del VB en el DUS)
     * - itemArr32: CodigoVistoBueno51   (1 = SAG, 5 = SERNAPESCA)
     * - itemArr33: ResolucionVistoBueno (N° Resolución que ampara el VB)
     * - itemArr34: GlosaVistoBueno51    (Sigla o nombre corto de la entidad)
     * - itemArr35: Serie
     * - itemArr36: FechaResolucionVistoBueno
     */
    dustipoespecie = $("#dustipoespecie").val();

    // =========================================================================
    // VISTO BUENO PARA FRUTA - SAG (Servicio Agrícola y Ganadero)
    // =========================================================================
    if (dustipoespecie == "1") {
        itemArr31[0] = "1";   // SecuencialVistoBueno
        itemArr32[0] = "1";   // CodigoVistoBueno51   (Anexo 51-38: 1 -> SAG)
        itemArr33[0] = "1";   // ResolucionVistoBueno
        itemArr34[0] = "SAG"; // GlosaVistoBueno51
        itemArr35[0] = "0";   // Serie
        itemArr36[0] = "";    // FechaResolucionVistoBueno
        opcArr3 = "1";
    }

    // =========================================================================
    // VISTO BUENO PARA CONGELADO - SERNAPESCA (Servicio Nacional de Pesca)
    // PARA LA CONGELADOS, LA GENERACION DE DUS (AT) NO ES REQUERIDO POR SERNAPESCA
    // =========================================================================
    if (dustipoespecie == "2") {
        itemArr31[0] = "1";          // SecuencialVistoBueno
        itemArr32[0] = "5";          // CodigoVistoBueno51   (Anexo 51-38: 5 -> SERNAPESCA)
        itemArr33[0] = "1";          // ResolucionVistoBueno
        itemArr34[0] = "SERNAPESCA"; // GlosaVistoBueno51
        itemArr35[0] = "0";          // Serie
        itemArr36[0] = "";           // FechaResolucionVistoBueno
        opcArr3 = "1";
    }

    respuestavb = actVB(nroInstructivo, "0");

    booking = ($("#booking").val() || "").trim();
    $("#booking").val(booking);
    nombre = $("#nombrecorto").val();

    // debugLog("REGISTRAR ITEM");

    for (var i = 0; i < opcArr1; i++) {
        auxsecuencia = i + 1;
        codigoarancel = itemArr1[i];
        codigoaranceludm = itemArr2[i];
        cantidaddemercancias = itemArr3[i];
        fobunitario = itemArr4[i];
        fobus = itemArr5[i];
        pesobrutoitem = itemArr6[i];
        especie = itemArr7[i];
        variedad = itemArr8[i];
        var datos = new FormData();
        datos.append("crearRegItem", "ok");
        datos.append("numeroDus", numeroDus);
        datos.append("instructivo", instructivo);
        datos.append("secuencia", auxsecuencia);
        datos.append("codigoarancel", codigoarancel);
        datos.append("codigoaranceludm", codigoaranceludm);
        datos.append("cantidaddemercancias", cantidaddemercancias);
        datos.append("fobunitario", fobunitario);
        datos.append("fobus", fobus);
        datos.append("pesobrutoitem", pesobrutoitem);
        datos.append("especie", especie);
        datos.append("variedad", variedad);
        datos.append("booking", booking);
        datos.append("nombre", nombre);

        $.ajax({
            async: false,
            url: "ajax/dus.ajax.php",
            method: "POST",
            data: datos,
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function (respuesta) {
                // debugLog(respuesta);
            },
        });
    }

    // REGISTRAR BULTOS

    // debugLog("REGISTRAR BULTOS");

    for (var i = 0; i < opcArr2; i++) {
        auxsecuencia = i + 1;
        codigobulto51 = itemArr21[i];
        cantidadbultos = itemArr22[i];
        subcontinente = itemArr23[i];

        var datos = new FormData();
        datos.append("crearRegBulto", "ok");
        datos.append("numeroDus", numeroDus);
        datos.append("instructivo", instructivo);
        datos.append("secuencia", auxsecuencia);
        datos.append("codigobulto51", codigobulto51);
        datos.append("cantidadbultos", cantidadbultos);
        datos.append("subcontinente", subcontinente);
        datos.append("nombre", " ");

        $.ajax({
            async: false,
            url: "ajax/dus.ajax.php",
            method: "POST",
            data: datos,
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function (respuesta) {
                // debugLog(respuesta);
            },
        });
    }

    // GRABAR VISTOS BUENOS
    // debugLog("fin  Crear Instructivo de Embarque");

    //CARGA
    document.getElementById("loadingScreen").style.display = "none";


    resp = mnsNuevoRegistroURL("Instructivo ", "Instructivo Nro " + nroInstructivo + " Creada correctamente", "instructivoembarque-update-" + nroInstructivo);


}

function nuevoVistobueno() {
    secuenciavistobueno = $("#secuenciavistobueno").val();
    codigovistobueno = $("#codigovistobueno").val();
    resolucionvistobueno = $("#resolucionvistobueno").val();
    glosavistobueno = $("#glosavistobueno").val();

    var datos = new FormData();
    datos.append("crearVistosBuenos", "ok");
    datos.append("numeroDus", numeroDus);
    datos.append("instructivo", instructivo);
    datos.append("secuenciavistobueno", secuenciavistobueno);
    datos.append("codigovistobueno", codigovistobueno);
    datos.append("resolucionvistobueno", resolucionvistobueno);
    datos.append("glosavistobueno", glosavistobueno);

    $.ajax({
        async: false,
        url: "ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            // debugLog(respuesta);
        },
    });
}

function validarNuevoIns() {
    respuestaEstado = 0;

    CodigoDespachador = $("#CodigoDespachador").val();
    numerointernodepacho = $("#numerointernodepacho").val();
    exportador = $("#dusExportador").val();
    dusReferencia = $("#Referencia").val();
    dusCompaniaTrans = $("#dusCompaniaTrans").val();
    EmisorDocumentoTransporte = $("#EmisorDocumentoTransporte").val();
    dusPuerto = $("#dusPuerto").val();
    dusPuertoDestino = $("#dusPuertoDestino").val();
    dusPaisDestino = $("#dusPaisDestino").val();
    dusConsignatario = $("#dusConsignatario").val();
    CodigoOficinaAduana = $("#CodigoOficinaAduana").val();
    dusRegion = $("#dusRegion").val();

    dustipoespecie = $("#dustipoespecie").val();
    dusbroker = $("#dusbroker").val();

    respuestaValidacion = validar_select(dusRegion, "dusRegion", "dusRegion");
    respuestaValidacion = validar_espacio(dusReferencia, "Referencia", "Referencia");

    if (respuestaValidacion != "") {
        respuestaEstado++;
    }

    respuestaValidacion = validar_select(CodigoDespachador, "dusAgente", "dusAgente");
    if (respuestaValidacion != "") {
        respuestaEstado++;
    }

    respuestaValidacion = validar_select(
        dustipoespecie,
        "dustipoespecie",
        "dustipoespecie"
    );
    if (respuestaValidacion != "") {
        respuestaEstado++;
    }

    respuestaValidacion = validar_select(dusbroker, "dusbroker", "dusbroker");
    if (respuestaValidacion != "") {
        respuestaEstado++;
    }

    if (respuestaValidacion != "") {
        respuestaEstado++;
    }

    respuestaValidacion = validar_select(
        exportador,
        "dusExportador",
        "dusExportador"
    );
    if (respuestaValidacion != "") {
        respuestaEstado++;
    }

    respuestaValidacion = validar_select(
        dusCompaniaTrans,
        "dusCompaniaTrans",
        "dusCompaniaTrans"
    );
    if (respuestaValidacion != "") {
        respuestaEstado++;
    }

    respuestaValidacion = validar_select(
        EmisorDocumentoTransporte,
        "EmisorDocumentoTransportes",
        "EmisorDocumentoTransporte"
    );
    if (respuestaValidacion != "") {
        respuestaEstado++;
    }

    respuestaValidacion = validar_select(dusPuerto, "dusPuerto", "dusPuerto");
    if (respuestaValidacion != "") {
        respuestaEstado++;
    }

    respuestaValidacion = validar_select(
        dusPuertoDestino,
        "dusPuertoDestino",
        "dusPuertoDestino"
    );
    if (respuestaValidacion != "") {
        respuestaEstado++;
    }

    respuestaValidacion = validar_select(
        dusPaisDestino,
        "dusPaisDestino",
        "dusPaisDestino"
    );
    if (respuestaValidacion != "") {
        respuestaEstado++;
    }

    respuestaValidacion = validar_select(
        dusConsignatario,
        "dusConsignatario",
        "dusConsignatario"
    );
    if (respuestaValidacion != "") {
        respuestaEstado++;
    }

    respuestaValidacion = validar_select(
        CodigoOficinaAduana,
        "CodigoOficinaAduana",
        "CodigoOficinaAduana"
    );
    if (respuestaValidacion != "") {
        respuestaEstado++;
    }

    // respuestaValidacion =  validarLongitud(numerointernodepacho,5,7,"numerointernodepacho");
    // if (respuestaValidacion != "ok"){respuestaEstado++;}

    return respuestaEstado;
}

function generarObservacionesGenerales() {
    let tipoEspecie = $("#dustipoespecie").val();
    let obs = "";

    switch (tipoEspecie) {
        case "1": // Fruta
            obs = "BOOKING N° " + $("#booking").val() + " ; REF: " + $("#Referencia").val() + ";";
            break;
        case "2": // Congelado
            obs = "BOOKING N° " + $("#booking").val() + " ; REF: " + $("#Referencia").val() + ";";
            let paisDestino = $("#dusPaisDestino option:selected").text();
            let puertoDestino = $("#dusPuertoDestino option:selected").text();
            if (paisDestino || puertoDestino) {
                obs += " DESTINO FINAL: " + puertoDestino + ", " + paisDestino + ";";
            }
            break;
        case "3": // Misceláneo u otros
            obs = ""; // En blanco por ahora
            break;
        default:
            obs = "BOOKING N° " + $("#booking").val() + " ; REF: " + $("#Referencia").val() + ";";
            break;
    }

    return obs;
}

function nuevoTotales(nroInstructivo) {
    // debugLog("REGISTRAR TOTALES");
    numeroDus = "0";
    totalitems = "0"; //$("#totalitems").val();
    totalbultos = "0"; // $("#totalbultos").val();
    pesototal = "0"; //$("#pesototal").val();
    obs = generarObservacionesGenerales();
    let matriz = new Array(1);
    matriz[0] = "crearRegTotales";
    matriz[1] = "numeroDus";
    matriz[2] = numeroDus;
    matriz[3] = "instructivo";
    matriz[4] = nroInstructivo;

    matriz[5] = "totalitems";
    matriz[6] = totalitems;
    matriz[7] = "totalbultos";
    matriz[8] = totalbultos;
    matriz[9] = "pesototal";
    matriz[10] = pesototal;
    matriz[11] = "obs";
    matriz[12] = obs;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
}

function nuevoDeclarados(nroInstructivo) {
    // debugLog("REGISTRAR DECLARADOS");

    let matriz = new Array(1);
    matriz[0] = "crearRegDeclarados";
    matriz[1] = "instructivo";
    matriz[2] = nroInstructivo;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");

    // debugLog("SALGO REGISTRAR DECLARADOS");
}

function nuevoAntecedentesFinancieros(nroInstructivo) {
    // antecedentes finiancieros

    numeroDus = "0";
    dusMoneda = "0";
    ModalidadVenta = "0";
    ClausulaVentaTransaccion51 = "0";
    CodigoFormaPago = "0";
    ValorClausulaVenta = "0";
    ComisionesEnElExterior = "0";
    ValorTotalFOB = "0";

    // debugLog("genero antecedentes financieros ");

    let matriz = new Array(1);
    matriz[0] = "crearRegAntecedentesFinancieros";
    matriz[1] = "numeroDus";
    matriz[2] = numeroDus;
    matriz[3] = "instructivo";
    matriz[4] = nroInstructivo;
    matriz[5] = "dusMoneda";
    matriz[6] = dusMoneda;
    matriz[7] = "ModalidadVenta";
    matriz[8] = ModalidadVenta;
    matriz[9] = "ClausulaVentaTransaccion51";
    matriz[10] = ClausulaVentaTransaccion51;
    matriz[11] = "CodigoFormaPago";
    matriz[12] = CodigoFormaPago;
    matriz[13] = "ValorClausulaVenta";
    matriz[14] = ValorClausulaVenta;
    matriz[15] = "ComisionesEnElExterior";
    matriz[16] = ComisionesEnElExterior;
    matriz[17] = "ValorTotalFOB";
    matriz[18] = ValorTotalFOB;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
}

function nuevoDestinoTranporte(nroInstructivo) {

    //DESTINO Y TRANSPORTE
    // debugLog("grabando distino y transporte ");
    dusPuerto = $("#dusPuerto").val();
    dusRegion = $("#RegionOrigen").val();
    dusTipoCarga = $("#TipoCarga").val();
    GlosaPuertoEmbarque51 = $("#dusPuerto option:selected").text();
    dusViaTransporte = $("#dusViaTransporte").val();
    dusPuertoDestino = $("#dusPuertoDestino").val();
    CodigoPuertoDeDesembarque51 = $("#dusPuertoDestino option:selected").val();
    GlosaPuertoDesembarque51 = $("#dusPuertoDestino option:selected").text();
    dusPaisDestino = $("#dusPaisDestino").val();
    CodigoPaisDestino51 = $("#CodigoPaisDestino51").val();
    GlosaPaisDestino51 = $("#dusPaisDestino option:selected").text();
    dusPaisAdquisicion = $("#dusPaisAdquisicion").val();

    CodigoPaisAdquisicion51 = $("#CodigoPaisDestino51").val();

    // dusCompaniaTrans = $("#dusCompaniaTrans").val();
    dusCompaniaTrans = $("#dusCompaniaTrans option:selected").text();
    CodigoPaisCompaniaTransportadora51 = $("#dusCompaniaTrans  option:selected").attr("pais");

    NombreCompaniaTransportadora = $("#NombreCompaniaTransportadora").val();
    RUTCompaniaTransportadora = $("#dusCompaniaTrans  option:selected").attr("rut");
    EmisorDocumentoTransporte = $("#EmisorDocumentoTransporte option:selected").text();
    RUTEmisorDocumentoTransporte = $("#EmisorDocumentoTransporte  option:selected").attr("rut");

    matriz = new Array(1);
    matriz[0] = "crearRegDestinoTranporte";
    matriz[1] = "numeroDus";
    matriz[2] = numeroDus;
    matriz[3] = "instructivo";
    matriz[4] = nroInstructivo;
    matriz[5] = "puertoembarque";
    matriz[6] = dusPuerto;
    matriz[7] = "GlosaPuertoEmbarque51";
    GlosaPuertoEmbarque51 = (GlosaPuertoEmbarque51 || "").slice(0, 20);
    matriz[8] = GlosaPuertoEmbarque51;
    matriz[9] = "dusRegion";
    matriz[10] = dusRegion;
    matriz[11] = "dusTipoCarga";
    matriz[12] = dusTipoCarga;
    matriz[13] = "dusViaTransporte";
    matriz[14] = dusViaTransporte;
    matriz[15] = "dusPuertoDestino";
    matriz[16] = dusPuertoDestino;
    matriz[17] = "CodigoPuertoDeDesembarque51";
    matriz[18] = CodigoPuertoDeDesembarque51;
    matriz[19] = "GlosaPuertoDesembarque51";
    matriz[20] = GlosaPuertoDesembarque51;
    dusPaisDestino = (dusPaisDestino || "").slice(0, 19);
    matriz[21] = "dusPaisDestino";
    matriz[22] = dusPaisDestino;
    matriz[23] = "CodigoPaisDestino51";
    matriz[24] = CodigoPaisDestino51;
    matriz[25] = "GlosaPaisDestino51";
    matriz[26] = GlosaPaisDestino51;
    matriz[27] = "dusPaisAdquisicion";
    matriz[28] = dusPaisAdquisicion;
    matriz[29] = "CodigoPaisAdquisicion51";
    matriz[30] = CodigoPaisAdquisicion51;
    matriz[31] = "dusCompaniaTrans";
    matriz[32] = dusCompaniaTrans;
    matriz[33] = "CodigoPaisCompaniaTransportadora51";
    matriz[34] = CodigoPaisCompaniaTransportadora51;
    matriz[35] = "NombreCompaniaTransportadora";
    matriz[36] = NombreCompaniaTransportadora;
    matriz[37] = "RUTCompaniaTransportadora";
    matriz[38] = RUTCompaniaTransportadora;
    matriz[39] = "EmisorDocumentoTransporte";
    matriz[40] = EmisorDocumentoTransporte;
    matriz[41] = "RUTEmisorDocumentoTransporte";
    matriz[42] = RUTEmisorDocumentoTransporte;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");

    // debugLog(respuesta);

}

function nuevoDocTransporte(nroInstructivo) {
    // debugLog("Genero Doc Transporte " + nroInstructivo);
    numeroDus = "0";
    dusPuerto = "0";
    ot = $("#ot").val();
    dusPuerto = $("#dusPuerto").val();

    let matriz = new Array(1);
    matriz[0] = "crearRegDocumentoTransporte";
    matriz[1] = "numeroDus";
    matriz[2] = numeroDus;
    matriz[3] = "instructivo";
    matriz[4] = nroInstructivo;
    matriz[5] = "ot";
    matriz[6] = ot;
    matriz[7] = "puerto";
    matriz[8] = dusPuerto;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");

    // debugLog("Documento de Transporte");
}

function nuevoConsignatario(nroInstructivo) {
    // debugLog("Genero Consignatario " + nroInstructivo);

    NombreConsignatario = $("#dusConsignatario option:selected").text();
    numeroDus = "0";

    let matriz = new Array(1);
    matriz[0] = "crearRegConsignatario";
    matriz[1] = "numeroDus";
    matriz[2] = numeroDus;
    matriz[3] = "instructivo";
    matriz[4] = nroInstructivo;
    matriz[5] = "NombreConsignatario";
    matriz[6] = NombreConsignatario;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
}

function nuevoExportador(instructivo) {
    // debugLog("genero exportador " + instructivo);

    idagente = $("#dusAgente  option:selected").attr("value2");
    dusAgentenombre = $("#dusAgente option:selected").text();
    CodigoDespachador = $("#CodigoDespachador").val();

    dusExportador = $("#dusExportador").val();
    dusReferencia = $("#Referencia").val();

    CodigoTipoDocumentoIdentificacion = "3";
    RutExportador = $("#RutExportador").val();
    NombreExportador = $("#dusExportador option:selected").text();
    ApellidoExportador = ".";

    comuna = $("#dusExportador  option:selected").attr("value-comuna");
    direccion = $("#dusExportador  option:selected").attr("value-direccion");
    correo = $("#dusExportador  option:selected").attr("value-correo");
    booking = ($("#booking").val() || "").trim();
    $("#booking").val(booking);
    porcentaje = $("#porcentaje").val();
    nombre = $("#NombreExportador").val();

    matriz = new Array(1);
    matriz[0] = "crearRegExportador";
    matriz[1] = "instructivo";
    matriz[2] = instructivo;
    matriz[3] = "numeroDus";
    matriz[4] = numeroDus;
    matriz[5] = "referencia";
    matriz[6] = dusReferencia;
    matriz[7] = "dusReferencia";
    matriz[8] = dusReferencia;
    matriz[9] = "CodigoTipoDocumentoIdentificacion";
    matriz[10] = CodigoTipoDocumentoIdentificacion;
    matriz[11] = "RutExportador";
    matriz[12] = RutExportador;
    matriz[13] = "NombreExportador";
    matriz[14] = nombre;
    matriz[15] = "ApellidoExportador";
    matriz[16] = ApellidoExportador;
    matriz[17] = "comuna";
    matriz[18] = comuna;
    matriz[19] = "booking";
    matriz[20] = booking;
    matriz[21] = "nombre";
    matriz[22] = NombreExportador;
    matriz[23] = "idagente";
    matriz[24] = idagente;
    matriz[25] = "dusAgentenombre";
    matriz[26] = dusAgentenombre;
    matriz[27] = "CodigoDespachador";
    matriz[28] = CodigoDespachador;
    matriz[29] = "direccion";
    matriz[30] = direccion;
    matriz[31] = "porcentaje";
    matriz[32] = porcentaje;
    matriz[33] = "correo";
    matriz[34] = correo;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");

    return respuesta["detalle"][0].id;
}

function nuevaCabecera(instructivo) {
    // debugLog("=> creacion de cabecera " + instructivo);
    numeroDus = "0";
    CodigoTipoOperacion = $("#tipooperacion").val();
    TipoEnvio = (CodigoTipoOperacion === "202") ? "LEG" : "AT";
    CodigoDespachador = $("#CodigoDespachador").val();
    CodigoOficinaAduana = $("#CodigoOficinaAduana").val();
    IndicaDocumentoParcialDus = "NO";
    numerointernodepacho = $("#numerointernodepacho").val();

    dustipoespecie = $("#dustipoespecie").val();
    dusbroker = $("#dusbroker").val();

    matriz = new Array(1);
    matriz[0] = "crearRegEncabezado";
    matriz[1] = "instructivo";
    matriz[2] = instructivo;
    matriz[3] = "numeroDus";
    matriz[4] = numeroDus;
    matriz[5] = "TipoEnvio";
    matriz[6] = TipoEnvio;
    matriz[7] = "CodigoDespachador";
    matriz[8] = CodigoDespachador;
    matriz[9] = "CodigoOficinaAduana";
    matriz[10] = CodigoOficinaAduana;
    matriz[11] = "CodigoTipoOperacion";
    matriz[12] = CodigoTipoOperacion;
    matriz[13] = "IndicaDocumentoParcialDus";
    matriz[14] = IndicaDocumentoParcialDus;
    matriz[15] = "numerointernodepacho";
    matriz[16] = numerointernodepacho;
    matriz[17] = "tipoespecie";
    matriz[18] = dustipoespecie;
    matriz[19] = "broker";
    matriz[20] = dusbroker;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");

    return respuesta["detalle"][0].id;
}

function nuevaTemperatura(instructivo) {
    // debugLog("=> creacion de temperatura " + instructivo);
    // crearRegEncabezado
    matriz = new Array(1);
    matriz[0] = "crearRegTemperaturas";
    matriz[1] = "instructivo";
    matriz[2] = instructivo;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");

    // return respuesta["detalle"][0].id;
}


function obtNroInst() {
    ot = $("#ot").val();
    // debugLog("ot =>" + ot);
    interno = "0";

    matriz = new Array(1);
    matriz[0] = "crearRegDus";
    matriz[1] = "ot";
    matriz[2] = ot;
    matriz[3] = "interno";
    matriz[4] = interno;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
    if (respuesta && respuesta["status"] === 403) {
        return respuesta;
    }
    return respuesta["detalle"][0].id;
}

function obtNroInstForzado() {
    ot = $("#ot").val();
    interno = "0";

    matriz = new Array(1);
    matriz[0] = "crearRegDus";
    matriz[1] = "ot";
    matriz[2] = ot;
    matriz[3] = "interno";
    matriz[4] = interno;
    matriz.push("admin_override", "1");

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
    if (respuesta && respuesta["status"] === 403) {
        return respuesta;
    }
    return respuesta["detalle"][0].id;
}

function actalmacenista() {
    dspalma = $("#dspalma").val();
    $("#valor1").val(dspalma);
    texto = $("#dspalma option:selected").text();
    $("#glosa1").val(texto);
}

/*************************************/
/******FIN CREAR NUEVO INSTRUCTIVO ***/
/*************************************/

$("#modInstructivoEmbarqueBloque").ready(function () {
    instructivo = $("#instructivo").val();
});

/**
 * Pre-valida el estado general de los campos del DUS.
 * @returns {string} Retorna "ok" o "no".
 */
function validaDus() {
    let respuesta = "no";

    // ENCABEZADO - Extrayendo variables sin fugar al scope global
    const TipoEnvio = $("#TipoEnvio").val();
    const CodigoOficinaAduana = $("#CodigoOficinaAduana").val();
    const CodigoTipoOperacion = $("#CodigoTipoOperacion").val();
    const numerointernodepacho = $("#numerointernodepacho").val();
    const numeroparcial = $("#numeroparcial").val();
    const totalparcial = $("#totalparcial").val();
    const porcentaje = $("#porcentaje").val();
    const CodigoDespachador = $("#CodigoDespachador").val();

    // Nota: La validación real ocurre en backend o se expandirá aquí.
    debugInfo(`[DUS] Validación previa de campos. Envío: ${TipoEnvio}, Operación: ${CodigoTipoOperacion}`);

    return respuesta;
}
/**
 * Inicia el proceso de creación y envío del DUS (Declaración Única de Salida) a Aduana.
 * 
 * @api
 * @return {void}
 * 
 * Hitos relevantes:
 * 1. Validación de número de despacho interno. Si no existe ("S/I"), lo genera y registra vía AJAX síncrono.
 * 2. Compilación de carga útil (interno, instructivo) vía FormData.
 * 3. Ejecución asíncrona de envío a Endpoint Aduanero (`ajax/dus.ajax.php`).
 * 4. Gestión de respuesta (Aceptación o rechazo), validando los nodos XML `head` y `glosa`.
 */
function grabarCreacionDusPrimer() {
    const $btnEnvio = $("#btnPrimerEnvio4");
    const $loadingScreen = $("#loadingScreen"); // js-cache-property-access

    $btnEnvio.prop("disabled", true);

    setTimeout(function () {
        $loadingScreen.show(); // jQuery equivalent to display: block

        const auxagente = $("#dusAgente option:selected").val();
        const interno = $("#interno").val();
        const instructivo = $("#instructivo").val();
        let numerointernodepacho = $("#numerointernodepacho").val();

        // Conservación de la variable ot por posible lógica legacy
        const ot = $("#ot").val();

        // Hito 1: Generación y registro síncrono del número de despacho
        if (numerointernodepacho === "S/I") {
            // ASIGNAR NUMERO DESPACHO - Uso de Array literal
            const matrizObtener = [
                "obtCodDespAg",
                "agente",
                auxagente
            ];

            const respuestaObtener = callAjax(matrizObtener, "app/ajax/dus2.ajax.php");
            const numero = respuestaObtener?.detalle?.[0]?.numero;

            if (!numero) {
                console.warn("[DUS] Error: Código de despacho no disponible en el agente seleccionado.");
                $loadingScreen.hide();
                mnsValidacionCampos("Codigo Despacho", "No existe Codigo disponible", "error");
                $btnEnvio.prop("disabled", false); // Habilitamos si falla
                return; // js-early-exit
            } else {
                // Registrar codigo de despacho
                $("#numerointernodepacho").val(numero);
                numerointernodepacho = numero;

                const matrizRegistrar = [
                    "regcoddesp",
                    "instructivo",
                    instructivo,
                    "numero",
                    numero
                ];

                callAjax(matrizRegistrar, "app/ajax/dus2.ajax.php");
            }
        }

        debugInfo(`[DUS] Iniciando envío de Declaración (Interno: ${interno}, Instructivo: ${instructivo})`);

        // Hito 2: Compilación de la carga útil (Payload)
        const datos = new FormData();
        datos.append("primerEnvio", "ok");
        datos.append("interno", interno);
        datos.append("instructivo", instructivo);

        // Hito 3: Petición de transmisión al WebService DUS
        $.ajax({
            url: "ajax/dus.ajax.php",
            method: "POST",
            data: datos,
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function (respuesta) {
                const resultadovali = detectaerrores(respuesta);

                if (resultadovali !== "ok") {
                    debugError("[DUS] Rechazo normativo en etapa de validación previa.", resultadovali);
                    const tituloError = "Respuesta Aduana Generar DUS";
                    mnsActOkDus(tituloError, resultadovali, "no");
                    $loadingScreen.hide();
                    return; // js-early-exit
                }

                // Hito 4: Extracción de nodos aduaneros de respuesta
                const { cd_error, respuesta: respuestaAduana } = respuesta;
                let txt_error = respuesta.txt_error || "";

                const codigo = respuestaAduana?.codigo || "";
                const emisor = respuestaAduana?.emisor || "";
                const fechaHora = respuestaAduana?.fechaHora || "";

                if (respuestaAduana?.head?.title) {
                    txt_error += ` ${respuestaAduana.head.title}`;
                }

                if (respuestaAduana?.glosa) {
                    txt_error += ` ${respuestaAduana.glosa}`;
                }

                $loadingScreen.hide();

                debugInfo(`[DUS] Transmisión finalizada. Código Aduana: ${codigo}`);
                if (cd_error == 0 && txt_error === "OK") {
                    // Éxito: Continuar automáticamente con la consulta de DUS
                    Swal.fire({
                        icon: 'success',
                        title: 'DUS Generado',
                        text: 'El documento fue recibido por Aduana. Consultando estado...',
                        timer: 2500,
                        showConfirmButton: false
                    }).then(() => {
                        consultaDus("1");
                    });
                } else {
                    // Error de validación o comunicación
                    let htmlError = `
                        <div style="text-align: left;">
                            <strong>Código de Error:</strong> ${cd_error}<br>
                            <strong>Texto:</strong> ${txt_error}<br>
                            <strong>Emisor:</strong> ${emisor}
                        </div>
                    `;
                    Swal.fire({
                        icon: 'error',
                        title: 'Error al Generar DUS',
                        html: htmlError,
                        confirmButtonText: 'Entendido'
                    });
                }

                if (resultadovali === "ok") {
                    $("#btnPrimerEnvio3").show();
                }
            },
            error: function () {
                debugError("[DUS] Falla crítica de comunicación con el endpoint aduanero interno.");
                $loadingScreen.hide();
                mnsActOkDus("Error", "Error de comunicación con el servidor.", "no");
            },
            complete: function () {
                // Corrección Crítica: Rehabilitar el botón solo cuando el AJAX se completa
                $btnEnvio.prop("disabled", false);
            }
        });

    }, 200);
}

/**
 * Consulta el estado de un DUS ya enviado al WebService de Aduanas.
 * 
 * @api
 * @param {string} opc - Opción de consulta ("1": Consulta AT/Estado General, "2": Consulta LEG)
 * @return {void}
 * 
 * Hitos relevantes:
 * 1. Envío de identificador interno al endpoint integrador.
 * 2. Procesamiento de lista de errores normativos devueltos por Aduana (si aplica).
 * 3. Actualización y registro de Aceptación (registro de numeroIntDespacho y numeroIdent).
 */
function consultaDus(opc) {
    const $loadingScreen = $("#loadingScreen"); // js-cache-property-access

    $("#btnPrimerEnvio3").hide();
    $loadingScreen.show();

    // Hito 1: Consulta de estado DUS en etapa AT
    if (String(opc) === "1") {
        const internoIns = $("#instructivo").val();
        const interno = $("#numerointernodepacho").val();

        debugInfo(`[DUS] Consultando estado AT (Despacho Interno: ${interno})`);

        const datos = new FormData();
        datos.append("consultaDus", "ok");
        datos.append("id", interno);

        $.ajax({
            url: "ajax/dus.ajax.php",
            method: "POST",
            data: datos,
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function (respuestaServidor) {
                const resultadovali = detectaerrores(respuestaServidor);

                if (resultadovali !== "ok") {
                    debugError("[DUS] Error en validación de payload de consulta.", resultadovali);
                    const tituloError = "Respuesta Aduana Generar DUS";
                    mnsActOkDus(tituloError, resultadovali, "no");
                    $loadingScreen.hide();
                    return; // js-early-exit
                }

                try {
                    // Hito 2: Iteración segura de errores normativos
                    const errores = respuestaServidor?.respuesta?.errores?.error;

                    // Contar la cantidad de errores
                    const cantidadErrores = Array.isArray(errores) ? errores.length : 0;

                    if (cantidadErrores > 0) {
                        console.warn(`[DUS] Se detectaron ${cantidadErrores} rechazos normativos de Aduana.`);
                        let htmlString = '<div id="erroresContainer">';

                        errores.forEach((error) => {
                            htmlString += '<ul class="error small">';
                            htmlString += `<li><strong>Codigo Error:</strong> ${error.codigoError}</li>`;
                            htmlString += `<li><strong>Descripción del Error:</strong> ${error.glosaError}</li>`;
                            htmlString += "</ul>";
                        });

                        htmlString += "</div>";
                        $loadingScreen.hide();
                        mnsActOk(" ", htmlString, "no");
                        return; // js-early-exit
                    }
                } catch (error) {
                    console.warn("[DUS] Error interno al procesar array de errores.", error);
                }

                // Acceder a los valores
                const cd_error = respuestaServidor.cd_error;
                const txt_error = respuestaServidor.txt_error;
                const datosRespuesta = respuestaServidor.respuesta;

                if (txt_error === "OK - reintento") {
                    debugInfo("[DUS] Aduana solicita reintento de consulta.");
                    Swal.fire({
                        icon: 'info',
                        title: 'Procesando en Aduana',
                        text: 'El DUS aún está en procesamiento. Reintentando en breve...',
                        timer: 3000,
                        showConfirmButton: false
                    });
                    $loadingScreen.hide();
                    return; // js-early-exit
                }

                if (cd_error === "-1") {
                    debugError("[DUS] Error del integrador -1:", txt_error);
                    let htmlError = `
                        <div style="text-align: left;">
                            <strong>Código:</strong> ${cd_error}<br>
                            <strong>Detalle:</strong> ${txt_error}
                        </div>
                    `;
                    Swal.fire({
                        icon: 'error',
                        title: 'Aduana Rechazó el DUS',
                        html: htmlError,
                        confirmButtonText: 'Entendido'
                    });
                } else {
                    // Hito 3: Notificación de éxito y registro de nodos de aceptación
                    debugInfo(`[DUS] Aceptación exitosa. Identificador: ${datosRespuesta?.numeroIdent}`);
                    const instructivo = $("#instructivo").val();
                    regaceptadus(
                        interno,
                        datosRespuesta?.numeroIntDespacho,
                        datosRespuesta?.numeroIdent,
                        datosRespuesta?.dvNumeroIdent,
                        datosRespuesta?.fechaAcept,
                        datosRespuesta?.numeroEncriptado,
                        instructivo
                    );

                    $loadingScreen.hide();

                    let htmlSuccess = `
                        <div style="text-align: left;">
                            <strong>N° Despacho:</strong> ${datosRespuesta?.numeroIntDespacho}<br>
                            <strong>N° DUS:</strong> ${datosRespuesta?.numeroIdent}-${datosRespuesta?.dvNumeroIdent}<br>
                            <strong>Fecha Aceptación:</strong> ${datosRespuesta?.fechaAcept}
                        </div>
                    `;
                    Swal.fire({
                        icon: 'success',
                        title: 'DUS Aceptado por Aduana',
                        html: htmlSuccess,
                        confirmButtonText: 'Continuar'
                    }).then(() => {
                        window.location.reload();
                    });

                    const matriz = [
                        "avisosDus",
                        "interno",
                        internoIns,
                        "tipo",
                        "1"
                    ];
                    // debugLog("[DUS] Gatillando notificaciones por correo.");
                    // respuesta = callAjax(matriz, "app/ajax/dus2.ajax.php");
                    // return respuesta["detalle"][0].id;
                }

                if (respuestaServidor.txt_error === "OK" && respuestaServidor.respuesta?.errores) {
                    const aux3 = respuestaServidor.respuesta.errores;
                    const aux4 = Object.entries(aux3);

                    if (aux4.length > 0) {
                        const aux5 = aux4[0][1];
                        const largo = aux5.length;

                        let det = "";
                        for (let i = 0; i < largo; i++) {
                            det += `-${aux5[i].glosaError}\n`;
                        }

                        // debugLog(`[DUS] Detalle de glosas de error: \n${det}`);
                    }
                    $loadingScreen.hide();
                }
            },
            error: function () {
                debugError("[DUS] Fallo de conexión en consulta AT.");
                $loadingScreen.hide();
                mnsActOk("Error", "Error de comunicación con el servidor.", "no");
            },
            complete: function () {
                $loadingScreen.hide();
            }
        });
    }

    // Consulta de etapa Legalización (LEG)
    if (String(opc) === "2") {
        const interno = $("#numerointernodepacho").val();
        debugInfo(`[DUS] Consultando estado LEG (Legalización) para Despacho: ${interno}`);

        const datos = new FormData();
        datos.append("consultaDusleg", "ok");
        datos.append("id", interno);

        $.ajax({
            url: "ajax/dus.ajax.php",
            method: "POST",
            data: datos,
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function (respuesta) {
                debugInfo("[DUS] Respuesta obtenida de etapa LEG:", respuesta.txt_error);

                if (respuesta.txt_error === "OK" && respuesta.respuesta?.errores) {
                    const aux3 = respuesta.respuesta.errores;
                    const aux4 = Object.entries(aux3);

                    if (aux4.length > 0) {
                        const aux5 = aux4[0][1];
                        const largo = aux5.length;

                        let det = "";
                        for (let i = 0; i < largo; i++) {
                            det += `-${aux5[i].glosaError}\n`;
                        }

                        console.warn(`[DUS] Errores en consulta LEG: \n${det}`);
                        alert(det);
                    }
                }
            },
            error: function () {
                debugError("[DUS] Fallo de conexión en consulta LEG.");
                mnsActOk("Error", "Error de comunicación con el servidor.", "no");
            },
            complete: function () {
                $loadingScreen.hide();
            }
        });
    }
}

function pruebacorreo() {
    $("#loadingScreen").show();

    // debugLog("en pruebacorreo");

    internoIns = $("#instructivo").val();
    //aviso de creacion de 3
    aviso = "3";

    matriz = new Array(1);
    matriz[0] = "avisosDus";
    matriz[1] = "interno";
    matriz[2] = internoIns;
    matriz[3] = "aviso";
    matriz[4] = aviso;

    respuesta = callAjax(matriz, "app/ajax/dus2.ajax.php");

    if (respuesta["detalle"] == "SI") { mnsActOk("AVISOS", "Correo enviado correctamente.", ""); }

    if (respuesta["detalle"] == "NO") { mnsActOk("AVISOS", "Correo NO ha sido enviado, problemas en la generacion de la informacion.", ""); }

    if (respuesta["detalle"] == "NO2") { mnsActOk("AVISOS", "Correo NO ha sido enviado, problemas al enviar.", ""); }

    $("#loadingScreen").hide();
}


/**
 * Envía una notificación de prueba del DUS (Aviso 3) a los administradores.
 * Utiliza el código '3_test' para que el backend reconozca el modo prueba.
 */
function pruebacorreoTest() {
    $("#loadingScreen").show();
    // debugLog("Iniciando envío de correo de PRUEBA (DUS)");

    const internoIns = $("#instructivo").val();
    const aviso = "3_test"; // Modo Test

    const matriz = new Array(1);
    matriz[0] = "avisosDus";
    matriz[1] = "interno";
    matriz[2] = internoIns;
    matriz[3] = "aviso";
    matriz[4] = aviso;

    const respuesta = callAjax(matriz, "app/ajax/dus2.ajax.php");

    if (respuesta["detalle"] == "SI") {
        mnsActOk("AVISOS (TEST)", "Correo de PRUEBA enviado correctamente a administración.", "");
    } else if (respuesta["detalle"] == "NO") {
        mnsActOk("AVISOS (TEST)", "Error: No se encontró información del exportador para la prueba.", "");
    } else if (respuesta["detalle"] == "NO2") {
        mnsActOk("AVISOS (TEST)", "Error crítico al procesar el envío de prueba vía GraphAPI.", "");
    }

    $("#loadingScreen").hide();
}

function regaceptadus(
    interno,
    numerointdespacho,
    numeroident,
    dvnumeroident,
    fechaacept,
    numeroencriptado,
    instructivo
) {
    const datos = new FormData();
    datos.append("primerEnvioR", "ok");
    datos.append("interno", interno);
    datos.append("ident", numeroident);
    datos.append("dvd", dvnumeroident);
    datos.append("encriptado", numeroencriptado);
    datos.append("fecha", fechaacept);
    datos.append("instructivo", instructivo);
    $.ajax({
        url: "ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            // debugLog("=>" + respuesta);
            //  window.location = "ordentrabajo-read-" + ot;
        },
    });
}

function grabarNI2() {
    interno = $("#interno").val();
    instructivo = $("#instructivo").val();

    ot = $("#ot").val();

    // debugLog(ot);

    var datos = new FormData();
    datos.append("primerObtEnvio", "ok");
    datos.append("id", interno);
    $.ajax({
        url: "ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            // debugLog("respuesta obtener envio");

            // debugLog(respuesta["cd_error"]);

            // debugLog(respuesta["txt_error"]);

            // debugLog(respuesta["respuesta"].numeroIntDespacho);

            // debugLog(respuesta["respuesta"].numeroIdent);

            // debugLog(respuesta["respuesta"].dvNumeroIdent);

            // debugLog(respuesta["respuesta"].estado);

            // debugLog(respuesta["respuesta"].numeroEncriptado);

            /// debugLog(respuesta["respuesta"]["errores"]["error"].codigoError);

            ident = respuesta["respuesta"].numeroIdent;
            dvd = respuesta["respuesta"].dvNumeroIdent;
            encriptado = respuesta["respuesta"].numeroEncriptado;

            var datos = new FormData();
            datos.append("primerEnvioR", "ok");
            datos.append("interno", interno);
            datos.append("ot", ot);
            datos.append("ident", ident);
            datos.append("dvd", dvd);
            datos.append("encriptado", encriptado);
            datos.append("instructivo", instructivo);
            $.ajax({
                url: "ajax/dus.ajax.php",
                method: "POST",
                data: datos,
                cache: false,
                contentType: false,
                processData: false,
                dataType: "json",
                success: function (respuesta) {
                    // debugLog("=>" + respuesta);
                    window.location = "ordentrabajo-read-" + ot;
                },
            });
        },
    });
}

function obtObsItem(instructivo, variedad, indice, iditem) {
    // debugLog("en obs item");
    var datos = new FormData();
    datos.append("obtenerObsItems", "ok");
    datos.append("id", instructivo);
    $.ajax({
        url: "ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            // debugLog(respuesta);
            swcont = 1;
            for (var i in respuesta) {

                //DETERMINO QUE SE HA REGISTRADO IDITEM
                // debugLog("voy  con " + respuesta[i].iditem);
                if (respuesta[i].iditem == null) {
                    // debugLog("entro a null " + respuesta[i].variedad + "-" + variedad);
                    if (respuesta[i].variedad == variedad) {
                        // debugLog("cargo");
                        if (swcont == 3) {
                            itemObs3[indice] = respuesta[i].codigoobservacion;
                            itemVal3[indice] = respuesta[i].valorobservacion;
                            itemGlosa3[indice] = respuesta[i].glosaobservacion;
                            swcont = 4;
                        }

                        if (swcont == 2) {
                            itemObs2[indice] = respuesta[i].codigoobservacion;
                            itemVal2[indice] = respuesta[i].valorobservacion;
                            itemGlosa2[indice] = respuesta[i].glosaobservacion;
                            swcont = 3;
                        }

                        if (swcont == 1) {
                            itemObs1[indice] = respuesta[i].codigoobservacion;
                            itemVal1[indice] = respuesta[i].valorobservacion;
                            itemGlosa1[indice] = respuesta[i].glosaobservacion;
                            swcont = 2;
                        }

                    }

                } else {

                    // CONTINUAMOS CON SOLUCION VARIEDADES REPETIDAS
                    // debugLog("item no es nulo");
                    if (respuesta[i].iditem == iditem) {

                        if (swcont == 3) {
                            itemObs3[indice] = respuesta[i].codigoobservacion;
                            itemVal3[indice] = respuesta[i].valorobservacion;
                            itemGlosa3[indice] = respuesta[i].glosaobservacion;
                            swcont = 4;
                        }

                        if (swcont == 2) {
                            itemObs2[indice] = respuesta[i].codigoobservacion;
                            itemVal2[indice] = respuesta[i].valorobservacion;
                            itemGlosa2[indice] = respuesta[i].glosaobservacion;
                            swcont = 3;
                        }

                        if (swcont == 1) {
                            itemObs1[indice] = respuesta[i].codigoobservacion;
                            itemVal1[indice] = respuesta[i].valorobservacion;
                            itemGlosa1[indice] = respuesta[i].glosaobservacion;
                            swcont = 2;
                        }




                    }
                }


            }
        },
    });
}

//Carga Arreglos para despliegue /item bultos vb
function detArchivo() {


    instructivo = $("#instructivo").val();
    status_proceso = $("#status_proceso").val();
    numerointernodepacho = $("#numerointernodepacho").val();

    if (numerointernodepacho == '0') { $("#numerointernodepacho").val("S/I"); }

    if (status_proceso == "0") {
        $("#btnPrimerEnvio3").prop("disabled", true);
        $("#btnPrimerEnvio4").prop("disabled", true);
    }

    //  buscar estado
    estado = $("#estadoinstructivo").val();
    if (estado == "2") {
        const dsppesta = document.getElementById("p9");
        if (dsppesta) dsppesta.style.display = "block";

        if ($("#btnPrimerEnvio2").length > 0) {
            $("#btnPrimerEnvio2").prop("disabled", true);
        }

        $("#btnPrimerEnvio3").prop("disabled", true);
        $("#btnPrimerEnvio4").prop("disabled", true);
    }
    //cargaespecies
    // respuesta = callAjaxSelect( "obtespeciesselect","app/ajax/especies.ajax.php" );
    // $("#codigoespecie").prepend(respuesta);

    // debugLog("1-carga");

    matriz = new Array(1);
    matriz[0] = "obtTipooperacionselect";
    respuesta = callAjaxSelect(matriz, "app/ajax/tipooperacion.ajax.php");
    $("#tipooperacion").html(respuesta);
    auxtipooperacion = ($("#auxtipooperacion").val() || "").trim();
    $("#tipooperacion").val(auxtipooperacion || "200");

    // Si Instructivo tiene DUS, estado = 2 se bloquean los campos que no se pueden modificar
    if (parseInt(estado) >= 2) {
        $("#tipooperacion").prop("disabled", true);
        $("#CodigoOficinaAduana").prop("disabled", true);
        // $("#booking").prop("disabled", true); // Solicitado: habilitar la posibilidad de editar Booking
        $("#dusTipoCarga").prop("disabled", true);
        $("#dusCompaniaTrans").prop("disabled", true);
        $("#EmisorDocumentoTransporte").prop("disabled", true);
        $("#dusRegion").prop("disabled", true);
        // $("#dusPuerto").prop("disabled", true); // Solicitado: mantener habilitado el puerto de embarque
        $("#dusMoneda").prop("disabled", true);
        $("#ModalidadVenta").prop("disabled", true);
        $("#ClausulaVentaTransaccion51").prop("disabled", true);
        $("#CodigoFormaPago").prop("disabled", true);
    }

    if (auxtipooperacion == "220") {
        $("#obs1, #obs2, #obs3").each(function () {
            if ($(this).find("option[value='95-CR']").length === 0) {
                $(this).append('<option value="95-CR">95 (CR)</option>');
                $(this).append('<option value="95-CP">95 (CP)</option>');
            }
        });
    }
    /*********************** */

    rut = $("#RutExportador").val();
    rutf = rut.split("-")[0];

    matriz = new Array(1);
    matriz[0] = "obtespeciesselectcliente2";
    matriz[1] = "id";
    matriz[2] = rutf;

    respuesta = callAjaxSelectID(matriz, "app/ajax/especies.ajax.php");
    $("#codigoespecie").prepend(respuesta);
    /*********************** */

    matriz = new Array(1);
    matriz[0] = "obtAtmosferaselect";
    respuesta = callAjaxSelect(matriz, "app/ajax/tipoatmosfera.ajax.php");
    $("#atmosfera").html(respuesta);

    /*********************** */
    let auxidcliente = $("#auxidcliente").val();

    if (auxidcliente && auxidcliente > 0) {
        var datosBroker = new FormData();
        datosBroker.append("obtbrokersporcliente", "ok");
        datosBroker.append("cliente", auxidcliente);

        $.ajax({
            url: "app/ajax/clientes.ajax.php",
            method: "POST",
            data: datosBroker,
            cache: false,
            contentType: false,
            processData: false,
            success: function (respuesta) {
                $("#dusbroker").html(respuesta);
                let auxbroken = $("#auxbroken").val();
                $("#dusbroker").val(auxbroken);
            },
            error: function (xhr, status, error) {
                debugError("[Brokers] Error al obtener brokers para cliente:", error);
            }
        });
    } else {
        matriz = new Array(1);
        matriz[0] = "obtbrokerselect";
        respuesta = callAjaxSelect(matriz, "app/ajax/broker.ajax.php");
        $("#dusbroker").html(respuesta);

        let auxbroken = $("#auxbroken").val();
        $("#dusbroker").val(auxbroken);
    }
    /*********************** */

    // carga declarados
    matriz = new Array(1);
    matriz[0] = "obtdeclarados";
    matriz[1] = "instructivo";
    matriz[2] = instructivo;
    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
    // debugLog(respuesta);
    $("#tipo-declarado").val(respuesta.tipo);
    $("#cantidad-declarado").val(respuesta.cantidad);
    /****************************************************** */
    // carga tipoespecie
    // debugLog("carga tipoespecie");
    matriz = new Array(1);
    matriz[0] = "obttipoespecieselect";
    respuesta = callAjaxSelect(matriz, "app/ajax/tipoespecie.ajax.php");
    $("#dustipoespecie").html(respuesta);

    auxtipoespecie = $("#auxtipoespecie").val();

    $("#dustipoespecie").val(auxtipoespecie);

    //****foma pago******************************** */

    matriz = new Array(1);
    matriz[0] = "obtformapagoselect";
    respuesta = callAjaxSelect(matriz, "app/ajax/formapago.ajax.php");
    $("#CodigoFormaPago").html(respuesta);

    //de Dus
    matriz = new Array(1);
    matriz[0] = "obtenerAntecedentesFinancieros";
    matriz[1] = "id";
    matriz[2] = instructivo;
    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
    $("#CodigoFormaPago").val(respuesta.codigoformapago);

    /****************************************************** */

    var datos = new FormData();
    datos.append("obtenerItems", "ok");
    datos.append("id", instructivo);
    $.ajax({
        url: "ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            // debugLog(respuesta);
            // debugLog("item => " + respuesta.pesonetoitem);
            if (respuesta["status"] != "404") {
                opcArr1 = 0;
                for (var i in respuesta) {
                    // debugLog("item => " + respuesta[i].pesonetoitem);
                    itemArr0[opcArr1] = respuesta[i].pesonetoitem;
                    itemArr1[opcArr1] = respuesta[i].codigoarancel;
                    itemArr2[opcArr1] = respuesta[i].codigoaranceludm;
                    itemArr3[opcArr1] = respuesta[i].cantidaddemercancias;
                    itemArr4[opcArr1] = respuesta[i].fobunitario;
                    itemArr5[opcArr1] = respuesta[i].fobus;
                    itemArr0[opcArr1] = respuesta[i].pesonetoitem;
                    itemArr6[opcArr1] = respuesta[i].pesobrutoitem;
                    itemArr7[opcArr1] = respuesta[i].nombreespecie;
                    itemArr8[opcArr1] = respuesta[i].nombrevariedad;
                    itemArr9[opcArr1] = respuesta[i].descriptor;
                    itemArr10[opcArr1] = respuesta[i].fobcaja;
                    itemArr11[opcArr1] = respuesta[i].kiloneto;
                    itemArr12[opcArr1] = respuesta[i].kilobruto;
                    itemArr13[opcArr1] = respuesta[i].bultoitem;

                    itemArrE[opcArr1] = respuesta[i].estado;

                    //obtener obs del item
                    obtObsItem(instructivo, respuesta[i].nombrevariedad, i, respuesta[i].id);

                    opcArr1++;
                }

                // debugLog();
                dspItem();
            }
        },
    });

    var datos = new FormData();
    datos.append("obtenerBultos", "ok");
    datos.append("id", instructivo);
    $.ajax({
        url: "ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            // debugLog(respuesta);
            // debugLog(respuesta.status);
            opcArr2 = 0;
            if (respuesta.status != "404") {
                for (var i in respuesta) {
                    itemArr21[opcArr2] = respuesta[i].codigobulto51;
                    itemArr24[opcArr2] = respuesta[i].cantidadbultos;
                    itemArr23[opcArr2] = respuesta[i].subcontinente;
                    itemArr22[opcArr2] = respuesta[i].nombre;
                    itemArr25[opcArr2] = respuesta[i].bultoembalaje;
                    itemArr26[opcArr2] = respuesta[i].bultoembalajecod;
                    itemArr27[opcArr2] = respuesta[i].bultocantidad;
                    itemArr28[opcArr2] = respuesta[i].bultodsc;

                    opcArr2++;
                }

                dspBulto();
            }
        },
    });

    // debugLog("validar carga inicial de vb");

    var datos = new FormData();
    datos.append("obtenerVB", "ok");
    datos.append("id", instructivo);
    $.ajax({
        url: "ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            // debugLog(respuesta);
            // debugLog(respuesta.status);
            opcArr3 = 0;
            if (respuesta.status != "404") {
                for (var i in respuesta) {
                    itemArr31[opcArr3] = respuesta[i].secuencia;
                    itemArr32[opcArr3] = respuesta[i].codigo;
                    itemArr33[opcArr3] = respuesta[i].resolucion;
                    itemArr34[opcArr3] = respuesta[i].glosa;
                    itemArr35[opcArr3] = respuesta[i].serie;
                    itemArr36[opcArr3] = respuesta[i].fechavb;

                    opcArr3++;
                }

                dspVB();
            }
        },
    });

    desplegarMensajes();

    desplegarTemperatura(instructivo);

    // sin dus oculto boton imprimir caratula
    auxdusaduana = $("#auxdusaduana").val();
    if (auxdusaduana == "") { $('#btnImprimirDatosInstructivo').prop('disabled', true); }


}

function desplegarTemperatura(instructivo) {

    // obtdeclarados
    matriz = new Array(1);
    matriz[0] = "obttemperatura";
    matriz[1] = "instructivo";
    matriz[2] = instructivo;
    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
    // debugLog(respuesta);
    $("#humedad").val(respuesta.humedad);
    $("#co2").val(respuesta.co2);
    $("#o2").val(respuesta.o2);

    $("#atmosfera").val(respuesta.tipoatmosfera);

    if (respuesta.frio == "1") {
        $("#inlineRadio1").prop("checked", true);
    }
    if (respuesta.frio == "0") {
        $("#inlineRadio2").prop("checked", true);
    }

    $("#gcelsius").val(respuesta.gcelsius);
    $("#ventilacion").val(respuesta.ventilacion);
    $("#opcventilacion").val(respuesta.opcventilacion);
}
function anularinstructivo() {

    /* CAMBIO DE ESTADOS*/
    id = $("#instructivo").val();
    matriz = new Array(1);
    matriz[0] = "actstatus";
    matriz[1] = "id";
    matriz[2] = id;
    matriz[3] = "tipo";
    matriz[4] = "1";
    matriz[5] = "status";
    matriz[6] = "4";
    respuesta = callAjax(matriz, "app/ajax/status.ajax.php");
    window.location = "ordentrabajo";

}

function acttemperatura() {

    instructivo = $("#instructivo").val() || 0;
    humedad = $("#humedad").val() || 0;
    co2 = $("#co2").val() || 0;
    o2 = $("#o2").val() || 0;
    atmosfera = $("#atmosfera").val() || 0;
    estado = $("#inlineRadio1").prop("checked") ? "1" : "0";
    gcelsius = $("#gcelsius").val() || 0;
    ventilacion = $("#ventilacion").val() || 0;
    opcventilacion = $("#opcventilacion").val() || 0;

    let matriz = new Array(1);
    matriz[0] = "actRegTempreratura";
    matriz[1] = "instructivo";
    matriz[2] = instructivo;
    matriz[3] = "humedad";
    matriz[4] = humedad;
    matriz[5] = "co2";
    matriz[6] = co2;
    matriz[7] = "o2";
    matriz[8] = o2;
    matriz[9] = "atmosfera";
    matriz[10] = atmosfera;
    matriz[11] = "frio";
    matriz[12] = estado;
    matriz[13] = "gcelsius";
    matriz[14] = gcelsius;
    matriz[15] = "ventilacion";
    matriz[16] = ventilacion;
    matriz[17] = "opcventilacion";
    matriz[18] = opcventilacion;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");


}

function nuevoInstructivoEmbarque() {
    $("#modalNuevoVistoBueno").modal("show");
}

function actIntructivoConDus() { }

function grabarNuevoInstMerca() {
    id = $("#idauxot").val();

    nuevoEspecie = $("#nuevoEspecie").val();
    nuevoMarcaM = $("#nuevoMarcaM").val();
    nuevoUM = $("#nuevoUM").val();
    nuevoKilosNetos = $("#nuevoKilosNetos").val();

    auxValidacion = "";

    auxValidacion =
        auxValidacion +
        validar_select(nuevoEspecie, "nuevoEspecie", "nuevoEspecie");
    auxValidacion =
        auxValidacion +
        validar_espacio(nuevoMarcaM, "nuevoMarcaM", "nuevoMarcaM");
    auxValidacion =
        auxValidacion + validar_select(nuevoUM, "nuevoUM", "nuevoUM");
    auxValidacion =
        auxValidacion +
        validar_espacio(nuevoKilosNetos, "nuevoKilosNetos", "nuevoKilosNetosa");

    auxespecie = $("#nuevoEspecie option:selected").text();

    // $("#tablaDetalle").html("<td>....."+auxespecie+"</td><td>1</td><td>2</td><td>3</td>");

    if (auxespecie != "Seleccione") {
        //  $("#tablaDetalle").append('<tr border="1"><td width="80%" border="1">'+auxespecie+'</td><td width="20%" border="1"><button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick=""> <i data-feather="edit">Eliminar</i></button></td><tr>');
    }

    if (auxValidacion != "") {
        //   mnsValidacionCampos("Error", auxValidacion);
        //  exit;
    }

    codigorepuesto = 1;
    descripcion = "1";
    codoc = "1";
    $(".detProductos").append(
        '<div class="row">' +
        '<div class="col-7 ingresoDescripcion">' +
        '<div class="form-group">' +
        '<div class="input-group">' +
        '<span class="input-group-text"><button type="button" class="btn btn-danger btn-xs quitarRepuesto"><i class="fa fa-times"></i></button></span>' +
        '<input type="text" class="form-control nprodnom" name="agregarProducto" id="prod' +
        codigorepuesto +
        '" value="' +
        auxespecie +
        '" required>' +
        "</div>" +
        "</div>" +
        "</div>" +
        '<div class="col-2 ingresoCantidad">' +
        '<div class="form-group">' +
        '<div class="input-group">' +
        '<input type="text" class="form-control nuevaCantidadRepuesto" idrep="' +
        codigorepuesto +
        '" idoc="' +
        codoc +
        '" name="nuevaCantidadProducto" min="1" value="1" stock="" nuevoStock="" required>' +
        "</div>" +
        "</div>" +
        "</div>" +
        '<div class="col-2 ingresoPrecio">' +
        '<div class="form-group">' +
        '<div class="input-group">' +
        '<input type="text" class="form-control nuevaCantidadRepuesto" idrep="' +
        codigorepuesto +
        '" idoc="' +
        codoc +
        '" name="nuevaCantidadProducto" min="1" value="1" stock="" nuevoStock="" required>' +
        "</div>" +
        "</div>" +
        "</div>"
    );
}

// nuevo instructivo de embarque
function nuevoInstructivoEmbarque() {
    $("#verOrdenTrabajoBloque").hide();
    $("#nuevoOrdenTrabajoBloque").hide();
    $("#inicioOrdenTrabajo").hide();
    $("#modificarOrdenTrabajoBloque").hide();
    $("#nuevoInstructivoEmbarqueBloque").show();

    id = $("#idauxot").val();
}

//obtener agente para instructivo de embarque a partir de puerto y exprtador
function obtAgenteInstructivo(puerto, exportador) {
    // debugLog(
    //        "obtener agente para instructivo de embarque a partir de puerto y exprtador: " +
    //        puerto +
    //        "-" +
    //        exportador
    //    );

    var datos = new FormData();
    datos.append("obtAgentsInst", "ok");
    datos.append("puerto", puerto);
    datos.append("exportador", exportador);
    $.ajax({
        url: "ajax/agents.ajax.php",
        async: false,
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            if (respuesta["status"] == "404") {
                // debugLog("respuesta = > " + respuesta["status"]);
                alert("No existe agente asociado a puerto");
                resp = "no";
                $("#codigoAgente").val("0");
                $("#dusAgente").val("0");
                // debugLog("El valor  :" + resp);
                return resp;
            } else {
                //   alert( respuesta["detalle"][0].agente);
                resp = respuesta["detalle"][0].agente;
                // debugLog("El valor  :" + resp);
                $("#codigoAgente").val(resp);
                $("#dusAgente").val(resp);
                return resp;
            }
        },
    });
}

// NAVEGACION INSTRUCTIVO DE EMBARQUE
$("#dusPuerto").on("change", function (event) {
    // debugLog("puerto inst");

    const select = $(event.target);
    const puerto = select.val();
    const exportador = $("#dusExportador").val();

    // debugLog("El valor seleccionado es:" + puerto + "-" + exportador);

    if (exportador != "0") {
        recDusPuerto();

        //obtener agente
        auxagente = obtAgenteInstructivo(puerto, exportador);
        // debugLog("El valor respuesta :" + auxagente);

        //actualizar agente
        // if (auxagente != "no"){ $("#codigoAgente").val(auxagente);}
    } else {
        select.val("0");
        alert("debe selecionar exportador antes de seleccionar puerto");
    }
});
function recDusExportadorNuevo() {

    $("#dsp1").show();

    cliente = $("#dusExportador").val();
    
    if (!cliente || cliente === "0" || cliente === "") {
        return;
    }
    
    //obtener info exportador

    //OBTENER  CABECERA
    var datos = new FormData();
    datos.append("obtenerCliente", "ok");
    datos.append("id", cliente);
    $.ajax({
        url: "ajax/clientes.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            if (respuesta && respuesta.status === 200 && respuesta.detalle && respuesta.detalle.length > 0) {
                // debugLog("Comuna Exportador =>" + respuesta["detalle"][0].comuna + "<=");

                $("#CodigoTipoDocumentoIdentificacion").val("3");
                $("#RutExportador").val(respuesta["detalle"][0].rut);
                $("#NombreExportador").val(respuesta["detalle"][0].razon);
                $("#ApellidoExportador").val(".");
                $("#dusComunaExportador").val(respuesta["detalle"][0].codigocomuna);
                $("#nombrecorto").val(respuesta["detalle"][0].nombre);
                $("#direccion").val(respuesta["detalle"][0].direccion);
            } else {
                console.warn("Exportador no encontrado", respuesta);
            }
        },
    });

    // OBTENER CONSIGNATARIOS FILTRADOS POR CLIENTE
    var datosConsig = new FormData();
    datosConsig.append("obtconsignatarios", "ok");
    datosConsig.append("cliente", cliente);

    $.ajax({
        url: "ajax/clientes.ajax.php",
        method: "POST",
        data: datosConsig,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            $("#dusConsignatario").empty();
            $("#dusConsignatario").append('<option value="0">Seleccione</option>');

            if (Array.isArray(respuesta) && respuesta.length > 0) {
                respuesta.forEach(function (consig) {
                    // Mantenemos el formato value="id_consignatario" text="nombre_consignatario"
                    $("#dusConsignatario").append('<option value="' + consig.idconsignatario + '">' + consig.nombreconsig + '</option>');
                });
            } else if (respuesta.status === 404) {
                console.warn("[Consignatarios] No se encontraron consignatarios para este cliente.");
            } else {
                console.warn("[Consignatarios] Formato de respuesta no esperado o error.");
            }
        },
        error: function (xhr, status, error) {
            $("#dusConsignatario").empty();
            $("#dusConsignatario").append('<option value="0">Seleccione</option>');
            debugError("[Consignatarios] Error al obtener consignatarios:", error);
        }
    });

    // OBTENER BROKERS ASIGNADOS AL CLIENTE
    var datosBroker = new FormData();
    datosBroker.append("obtbrokersporcliente", "ok");
    datosBroker.append("cliente", cliente);

    $.ajax({
        url: "app/ajax/clientes.ajax.php",
        method: "POST",
        data: datosBroker,
        cache: false,
        contentType: false,
        processData: false,
        success: function (respuesta) {
            $("#dusbroker").html(respuesta);
        },
        error: function (xhr, status, error) {
            debugError("[Brokers] Error al obtener brokers para cliente:", error);
        }
    });
}
function recDusExportador() {

    cliente = $("#dusExportador").val();

    if (!cliente || cliente === "0" || cliente === "") {
        return;
    }

    //obtener info exportador

    //OBTENER  CABECERA
    var datos = new FormData();
    datos.append("obtenerCliente", "ok");
    datos.append("id", cliente);
    $.ajax({
        url: "ajax/clientes.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            if (respuesta && respuesta.status === 200 && respuesta.detalle && respuesta.detalle.length > 0) {
                // debugLog(
                //                    "Comuna Exportador =>" + respuesta["detalle"][0].comuna + "<="
                //                );
                $("#CodigoTipoDocumentoIdentificacion").val("3");
                $("#RutExportador").val(respuesta["detalle"][0].rut);
                $("#NombreExportador").val(respuesta["detalle"][0].razon);
                $("#ApellidoExportador").val(".");
                $("#dusComunaExportador").val(respuesta["detalle"][0].codigocomuna);
                $("#nombrecorto").val(respuesta["detalle"][0].nombre);
                $("#direccion").val(respuesta["detalle"][0].direccion);
            } else {
                console.warn("Exportador no encontrado", respuesta);
            }
        },
    });
}

function recDusConsignatario() {
    aux = $("#dusConsignatario option:selected").text();

    $("#NombreConsignatario").val(aux);
}

function recDusPuerto() {
    puerto = $("#dusPuerto").val();

    if (!puerto || puerto === "0" || puerto === "") {
        $("#CodigoPuertoEmbarque51").val("");
        return;
    }

    $("#CodigoPuertoEmbarque51").val(puerto);

    var datos = new FormData();
    datos.append("obtenerPuertocodigo", "ok");
    datos.append("id", puerto);
    $.ajax({
        url: "ajax/puertos.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            if (respuesta && respuesta.status === 200 && respuesta.detalle && respuesta.detalle.length > 0) {
                $("#CodigoPuertoEmbarque51").val(respuesta["detalle"][0].codigo);
                $("#GlosaPuertoEmbarque51").val(respuesta["detalle"][0].nombre);
            } else {
                console.warn("Puerto no encontrado", respuesta);
            }
        },
    });
}

function recDusRegion() {
    region = $("#dusRegion").val();
    $("#RegionOrigen").val("");

    var datos = new FormData();
    datos.append("obtenerRegion", "ok");
    datos.append("id", region);
    $.ajax({
        url: "ajax/regiones.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            $("#RegionOrigen").val(respuesta["detalle"][0].codigo);
        },
    });
}

function recDusTipoCarga() {
    tipo = $("#dusTipoCarga").val();

    if (!tipo || tipo === "0" || tipo === "") {
        $("#TipoCarga").val("");
        return;
    }

    $("#TipoCarga").val("");

    var datos = new FormData();
    datos.append("obtenerTipoCarga", "ok");
    datos.append("id", tipo);
    $.ajax({
        url: "ajax/tipocarga.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            $("#TipoCarga").val(respuesta["detalle"][0].codigo);
        },
    });
}

function recDusViaTransporte() {
    tipo = $("#dusViaTransporte").val();

    $("#ViaTransporte").val(tipo);
}

function recDusPuertoDestino() {

    puerto = $("#dusPuertoDestino").val();

    if (!puerto || puerto === "0" || puerto === "") {
        $("#CodigoPuertoDeDesembarque51").val("");
        return;
    }

    var datos = new FormData();
    datos.append("obtenerPuertocodigo", "ok");
    datos.append("id", puerto);
    $.ajax({
        url: "ajax/puertos.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            if (respuesta && respuesta.status === 200 && respuesta.detalle && respuesta.detalle.length > 0) {
                $("#CodigoPuertoDeDesembarque51").val(respuesta["detalle"][0].codigo);
                $("#GlosaPuertoDesembarque51").val(respuesta["detalle"][0].nombre);
            } else {
                console.warn("Puerto de desembarque no encontrado", respuesta);
            }
        },
    });
}

function recDusPaisDestino() {
    pais = $("#dusPaisDestino").val();

    var datos = new FormData();
    datos.append("obtenerPais", "ok");
    datos.append("id", pais);
    $.ajax({
        url: "ajax/paises.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            $("#CodigoPaisDestino51").val(respuesta["detalle"][0].codigo);
            $("#GlosaPaisDestino51").val(respuesta["detalle"][0].nombre);

            $("#dusPaisAdquisicion").val(respuesta["detalle"][0].codigo);
            $("#CodigoPaisAdquisicion51").val(respuesta["detalle"][0].codigo);
        },
    });
}

function recDusAdquisicion() {
    pais = $("#dusPaisAdquisicion").val();

    var datos = new FormData();
    datos.append("obtenerPais", "ok");
    datos.append("id", pais);
    $.ajax({
        url: "ajax/paises.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            $("#CodigoPaisAdquisicion51").val(respuesta["detalle"][0].codigo);
            //   $("#GlosaPaisDestino51").val(respuesta["detalle"][0].nombre );
        },
    });
}

function recDusMoneda() {
    moneda = $("#dusMoneda").val();

    $("#CodigoMoneda51").val(moneda);
}

function recDusEmiCompaniaTrans3() {
    var cod = $("#EmisorDocumentoTransporte").val();
    $("#CodigoEmisorDocumentoTransporte").val(cod);
}

function recDusCompaniaTrans2() {
    id = $("#dusCompaniaTrans").val();
    $("#EmisorDocumentoTransporte").val(id);

    //OBTENER  CABECERA
    var datos = new FormData();
    datos.append("obtCompaniastransportadoras", "ok");
    datos.append("id", id);
    $.ajax({
        url: "ajax/companiatransportadora.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            if (respuesta && respuesta.detalle && respuesta.detalle.length > 0) {
                $("#NombreCompaniaTransportadora").val(
                    respuesta["detalle"][0].nombre
                );
                //  $("#CodigoPaisCompaniaTransportadora51").val(respuesta["detalle"][0].codigo);
                $("#RUTCompaniaTransportadora").val(respuesta["detalle"][0].rut);
                //  $("#EmisorDocumentoTransporte").val(respuesta["detalle"][0].nombre);
                $("#RUTEmisorDocumentoTransporte").val(respuesta["detalle"][0].rut);

                $("#CodigoPaisCompaniaTransportadora51").val(
                    respuesta["detalle"][0].pais
                );
                $("#CodigoEmisorDocumentoTransporte").val(
                    respuesta["detalle"][0].pais
                );
            } else {
                console.warn("Compania Transportadora no encontrada", respuesta);
            }
        },
    });
}


function recDusOficinaAduana() {
    cod = $("#CodigoOficinaAduana").val();
    $("#CodigoOficinaAduana2").val(cod);
}

function recDusEmiCompaniaTrans() {
    auxrut = $("#EmisorDocumentoTransporte option:selected").attr("rut");

    $("#RUTEmisorDocumentoTransporte").val(auxrut);
}

function recDusBultos() {
    bulto = $("#dusBulto").val();

    //OBTENER  CABECERA
    var datos = new FormData();
    datos.append("obtenerTipoBulto", "ok");
    datos.append("id", bulto);
    $.ajax({
        url: "ajax/tipobulto.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            $("#CodigoBulto51").val(respuesta["detalle"][0].codigo);
        },
    });
}

function cargaP() {
    codigoid = "1";

    //OBTENER  CABECERA
    var datos = new FormData();
    datos.append("obtenerEncabezado", "ok");
    datos.append("id", codigoid);
    $.ajax({
        url: "ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            $("#TipoEnvio").val(respuesta["detalle"].tipoenvio);
            $("#CodigoDespachador").val(respuesta["detalle"].codigodespachador);
            $("#CodigoOficinaAduana").val(
                respuesta["detalle"].codigooficinaaduana
            );
            $("#CodigoTipoOperacion").val(
                respuesta["detalle"].codigotipooperacion
            );
            $("#IndicaDocumentoParcialDus").val(
                respuesta["detalle"].indicadocumentoparcialdus
            );
        },
    });

    //OBTENER EXPORTADOR
    var datos = new FormData();
    datos.append("obtenerExportador", "ok");
    datos.append("id", codigoid);
    $.ajax({
        url: "ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            $("#CodigoTipoDocumentoIdentificacion").val(
                respuesta["detalle"].codigotipodocumentoidentificacion
            );
            $("#RutExportador").val(respuesta["detalle"].rutexportador);
            $("#NombreExportador").val(respuesta["detalle"].nombreexportador);
            $("#ApellidoExportador").val(
                respuesta["detalle"].apellidoexportador
            );
        },
    });

    //OBTENER CONSIGNATARIO
    var datos = new FormData();
    datos.append("obtenerConsignatario", "ok");
    datos.append("id", codigoid);
    $.ajax({
        url: "ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            $("#NombreConsignatario").val(
                respuesta["detalle"].nombreconsignatario
            );
        },
    });

    //OBTENER DESTINO Y TRANSPORTE
    var datos = new FormData();
    datos.append("obtenerDestinoTransporte", "ok");
    datos.append("id", codigoid);
    $.ajax({
        url: "ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            $("#CodigoPuertoEmbarque51").val(
                respuesta["detalle"].codigopuertoembarque51
            );
            $("#GlosaPuertoEmbarque51").val(
                respuesta["detalle"].glosapuertoembarque51
            );
            $("#RegionOrigen").val(respuesta["detalle"].regionorigen);
            $("#TipoCarga").val(respuesta["detalle"].tipocarga);
            $("#ViaTransporte").val(respuesta["detalle"].viatransporte);
            $("#CodigoPuertoDeDesembarque51").val(
                respuesta["detalle"].codigopuertodedesembarque51
            );
            $("#GlosaPuertoDesembarque51").val(
                respuesta["detalle"].glosapuertodesembarque51
            );
            $("#CodigoPaisDestino51").val(
                respuesta["detalle"].codigopaisdestino51
            );
            $("#GlosaPaisDestino51").val(
                respuesta["detalle"].glosapaisdestino51
            );
            $("#CodigoPaisAdquisicion51").val(
                respuesta["detalle"].codigopaisadquisicion51
            );
            $("#NombreCompaniaTransportadora").val(
                respuesta["detalle"].nombrecompaniatransportadora
            );
            $("#CodigoPaisCompaniaTransportadora51").val(
                respuesta["detalle"].codigopaiscompaniatransportadora51
            );
            $("#RUTCompaniaTransportadora").val(
                respuesta["detalle"].rutcompaniatransportadora
            );
            $("#EmisorDocumentoTransporte").val(
                respuesta["detalle"].emisordocumentotransporte
            );
            $("#RUTEmisorDocumentoTransporte").val(
                respuesta["detalle"].rutcompaniatransportadora
            );
        },
    });

    //OBTENER BULTOS
    var datos = new FormData();
    datos.append("obtenerBultos", "ok");
    datos.append("id", codigoid);
    $.ajax({
        url: "ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            $("#SecuencialBulto").val(respuesta["detalle"].secuencialbulto);
            $("#CodigoBulto51").val(respuesta["detalle"].codigobulto51);
            $("#CantidadBultos").val(respuesta["detalle"].cantidadbultos);
            $("#Subcontinente").val(respuesta["detalle"].subcontinente);
        },
    });

    //OBTENER documentos_de_transporte
    var datos = new FormData();
    datos.append("obtenerDocumentosTransporte", "ok");
    datos.append("id", codigoid);
    $.ajax({
        url: "ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            $("#NombreNave").val(respuesta["detalle"].nombrenave);
            $("#RutaNumeroDeNave").val(respuesta["detalle"].rutanumerodenave);
        },
    });

    //OBTENER antecedentes_financieros
    var datos = new FormData();
    datos.append("obtenerAntecedentesFinancieros", "ok");
    datos.append("id", codigoid);
    $.ajax({
        url: "ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            $("#CodigoMoneda51").val(respuesta["detalle"].codigomoneda51);
            $("#ModalidadVenta").val(respuesta["detalle"].modalidadventa);
            $("#ClausulaVentaTransaccion51").val(
                respuesta["detalle"].clausulaventatransaccion51
            );
            $("#CodigoFormaPago").val(respuesta["detalle"].codigoformapago);
            $("#ValorClausulaVenta").val(
                respuesta["detalle"].valorclausulaventa
            );
            $("#ComisionesEnElExterior").val(
                respuesta["detalle"].comisionesenelexterior
            );
            $("#ValorTotalFOB").val(respuesta["detalle"].valortotalfob);
        },
    });

    //OBTENER antecedentes_financieros
    var datos = new FormData();
    datos.append("obtenerItems", "ok");
    datos.append("id", codigoid);
    $.ajax({
        url: "ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            // debugLog(respuesta);

            for (i = 0; i < respuesta.length; i++) {
                // debugLog(respuesta[i].id);

                $(".detProductos").append(
                    '<div class="row">' +
                    '<div class="col-12 ingresoDescripcion">' +
                    '<div class="form-group">' +
                    '<div class="input-group">' +
                    '<span class="input-group-text"><button type="button" class="btn btn-danger btn-sm quitarRepuesto"><i class="fa fa-times"></i></button></span>' +
                    '<input type="text" class="form-control nprodnom" name="agregarProducto" id="prod' +
                    respuesta[i].id +
                    '" value="' +
                    respuesta[i].secuencialitem +
                    '" disabled>' +
                    '<input type="text" class="form-control nprodnom" name="agregarProducto" id="prod' +
                    respuesta[i].id +
                    '" value="' +
                    respuesta[i].codigoarancel +
                    '" disabled>' +
                    '<input type="text" class="form-control nprodnom" name="agregarProducto" id="prod' +
                    respuesta[i].id +
                    '" value="' +
                    respuesta[i].codigoaranceludm +
                    '" disabled>' +
                    '<input type="text" class="form-control nprodnom" name="agregarProducto" id="prod' +
                    respuesta[i].id +
                    '" value="' +
                    respuesta[i].cantidaddemercancias +
                    '" disabled>' +
                    '<input type="text" class="form-control nprodnom" name="agregarProducto" id="prod' +
                    respuesta[i].id +
                    '" value="' +
                    respuesta[i].fobunitario +
                    '" disabled>' +
                    '<input type="text" class="form-control nprodnom" name="agregarProducto" id="prod' +
                    respuesta[i].id +
                    '" value="' +
                    respuesta[i].fobus +
                    '" disabled>' +
                    '<input type="text" class="form-control nprodnom" name="agregarProducto" id="prod' +
                    respuesta[i].id +
                    '" value="' +
                    respuesta[i].pesobrutoitem +
                    '" disabled>' +
                    "</div>" +
                    "</div>" +
                    "</div>" +
                    "</div>"
                );
            }
        },
    });
}

function btnEncabezado() {
    $("#p0").addClass("active");
    $("#p1").removeClass("active");
    $("#p2").removeClass("active");
    $("#p3").removeClass("active");

    $("#nav11").show();
    $("#nav22").hide();
    $("#nav33").hide();
}

function btnIdentificacion() {
    $("#p1").addClass("active");
    $("#p2").removeClass("active");
    $("#p3").removeClass("active");

    $("#nav11").show();
    $("#nav22").hide();
    $("#nav33").hide();
}

function btnItems() { }

function btnCondiciones() {
    $("#p2").addClass("active");
    $("#p1").removeClass("active");
    $("#p3").removeClass("active");

    $("#nav22").show();
    $("#nav11").hide();
    $("#nav33").hide();
}

function btnMercaderia() {
    $("#p3").addClass("active");
    $("#p2").removeClass("active");
    $("#p1").removeClass("active");

    $("#nav33").show();
    $("#nav22").hide();
    $("#nav11").hide();
}

function testAvisoAnulacion(id) {
    const rapi = $("#rapi").val();
    $.ajax({
        url: rapi + "/testanulacion/" + id,
        type: "GET",
        success: function (respuesta) {
            if (respuesta == "SI") {
                alert("Email de prueba enviado exitosamente a mpereira@mih.cl");
            } else {
                alert("No se pudo enviar: " + respuesta);
            }
        },
        error: function (xhr) {
            alert("Error en la conexión: " + xhr.status);
        }
    });
}

// Funciones para Documentos de Transporte (Portadas desde Legalizacion)
function toggleDocumentosState() {
    var tipoOp = $("#CodigoTipoOperacion").val();
    if (tipoOp == "202") {
        $("#nav8 input, #nav8 select, #nav8 button").prop("disabled", false);
    } else {
        $("#nav8 input, #nav8 select, #nav8 button").prop("disabled", true);
    }
}

$(document).ready(function () {
    // Si la operación es 202 (Servicios), habilitamos el descriptor en carga
    let tipoOperacion = $("#CodigoTipoOperacion").val() || $("#tipooperacion").val();
    if (tipoOperacion === "202") {
        $("#descriptor").prop("disabled", false);
    }

    $("#CodigoTipoOperacion").change(function () {
        toggleDocumentosState();
    });

    // Al cargar, evaluamos el estado y cargamos documentos si estamos en update
    var instructivo = $("#instructivo").val();
    if (instructivo && instructivo != "") {
        if (typeof recDusTipoCarga === "function") {
            recDusTipoCarga();
        }
        toggleDocumentosState();
        obtenerDocumentosTransporteDet(instructivo);
    }
});

// ==========================================
// DOCUMENTOS DE TRANSPORTE (EDICION INLINE Y SRP)
// ==========================================

let docTransporteIndex = 0;

function obtenerDocumentosTransporteDet(instructivo) {
    var datos = new FormData();
    datos.append("obtenerDocumentosTransporteDet", "ok");
    datos.append("instructivo", instructivo);
    $.ajax({
        url: "app/ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            var registros = respuesta.detalle ? respuesta.detalle : (Array.isArray(respuesta) ? respuesta : null);
            $("#tablaDocumentosTransporte tbody").empty();
            docTransporteIndex = 0;

            if (respuesta["status"] != "404" && registros) {
                for (var i in registros) {
                    let sec = registros[i].secuencia;
                    let nave = registros[i].nombrenave || "";
                    let ruta = registros[i].rutanumerodenave || "";
                    let nro = registros[i].numerodocumento || "";
                    let fecha = registros[i].fecha || "";

                    agregarFilaDocumentoHTML(sec, nave, ruta, nro, fecha, true);
                }
            }
        }
    });
}

function agregarFilaDocumentoHTML(secuencia, nave, ruta, nro, fecha, guardado = false) {
    docTransporteIndex++;

    let row = `
        <tr id="filaDocTrans_${docTransporteIndex}" data-secuencia="${secuencia || 0}">
            <td class="text-center align-middle">${secuencia || '<span class="badge bg-secondary">Nuevo</span>'}</td>
            <td><input type="text" class="form-control form-control-sm input-nave" value="${nave}" disabled></td>
            <td><input type="text" class="form-control form-control-sm input-ruta" value="${ruta}" onblur="guardarDocumentoTransporteInline(${docTransporteIndex})"></td>
            <td><input type="text" class="form-control form-control-sm input-nro" value="${nro}" onblur="guardarDocumentoTransporteInline(${docTransporteIndex})"></td>
            <td><input type="date" class="form-control form-control-sm input-fecha" value="${fecha}" onblur="guardarDocumentoTransporteInline(${docTransporteIndex})"></td>
            <td class="text-center align-middle">
                <div class="d-flex justify-content-center gap-1">
                    <button type="button" class="btn btn-sm btn-danger" onclick="eliminarDocumentoTransporte(${docTransporteIndex}, ${secuencia || 0})"><i data-feather="trash-2" class="me-2"></i>ELIMINAR</button>
                </div>
            </td>
        </tr>
    `;
    $("#tablaDocumentosTransporte tbody").append(row);
    if (typeof feather !== 'undefined') feather.replace();
}

function agregarFilaDocumentoTransporte() {
    let nombrenave = $("#nave option:selected").text() || "";
    if (nombrenave === "Seleccione") nombrenave = "";

    let rutanave = $("#auxmanifiesto").val() || "";
    if (!rutanave) rutanave = $("#rutamanifiesto").html() ? $("#rutamanifiesto").html().replace("Manifiesto : ", "") : "";

    agregarFilaDocumentoHTML(0, nombrenave, rutanave, "", "", false);
}

function guardarDocumentoTransporteInline(idx) {
    let $fila = $("#filaDocTrans_" + idx);
    let instructivo = $("#instructivo").val();
    let nave = $fila.find(".input-nave").val();
    let ruta = $fila.find(".input-ruta").val();
    let nro = $fila.find(".input-nro").val();
    let fecha = $fila.find(".input-fecha").val();

    if (!nave || !ruta || !nro || !fecha) {
        return;
    }

    let hasDuplicate = false;
    $("#tablaDocumentosTransporte tbody tr").each(function () {
        if ($(this).attr("id") !== "filaDocTrans_" + idx) {
            let otherNro = $(this).find(".input-nro").val();
            if (otherNro === nro) {
                hasDuplicate = true;
            }
        }
    });

    if (hasDuplicate) {
        Swal.fire("Atención", "El número de documento ya está registrado.", "warning");
        return;
    }

    let secuenciaActual = parseInt($fila.attr("data-secuencia")) || 0;
    let secuenciaNueva = secuenciaActual;

    if (secuenciaNueva === 0) {
        let maxSecuencia = 0;
        $("#tablaDocumentosTransporte tbody tr").each(function () {
            let sec = parseInt($(this).attr("data-secuencia")) || 0;
            if (sec > maxSecuencia) maxSecuencia = sec;
        });
        secuenciaNueva = maxSecuencia + 1;
    }

    let datos = new FormData();
    datos.append("actualizarDocumentoInline", "ok");
    datos.append("instructivo", instructivo);
    datos.append("secuencia", secuenciaNueva);
    datos.append("nombrenave", nave);
    datos.append("rutanave", ruta);
    datos.append("numerodocumento", nro);
    datos.append("fecha", fecha);

    $.ajax({
        url: "app/ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            if (respuesta.status == 200) {
                $fila.attr("data-secuencia", secuenciaNueva);
                $fila.find("td:first").text(secuenciaNueva);

                if (typeof Swal !== "undefined") {
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 1500,
                        timerProgressBar: false,
                    });
                    Toast.fire({
                        icon: 'success',
                        title: 'Guardado exitoso'
                    });
                }
            }
        }
    });
}

function eliminarDocumentoTransporte(idx, secuencia) {
    let totalFilas = $("#tablaDocumentosTransporte tbody tr").length;
    if (totalFilas <= 1) {
        Swal.fire("Acción Denegada", "El sistema requiere al menos un registro de Documento de Transporte.", "error");
        return;
    }
    $("#filaDocTrans_" + idx).remove();
}
