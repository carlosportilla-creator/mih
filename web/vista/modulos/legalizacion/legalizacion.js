var itemArr0 = new Array();
var globalNombreNave = "";
var globalRutaNave = "";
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
var itemArr14 = new Array();
var itemArr15 = new Array();
var itemArr16 = new Array();

var itemArrE = new Array();
var itemObs1 = new Array();
var itemObs2 = new Array();
var itemObs3 = new Array();
var itemObs4 = new Array();
var itemObs5 = new Array();
var itemObs = new Array();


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
var itemArr37 = new Array();

var itemArr41 = new Array();
var itemArr42 = new Array();
var itemArr43 = new Array();
var itemArr44 = new Array();
var itemArr45 = new Array();

var itemArr51 = new Array();
var itemArr52 = new Array();
var itemArr53 = new Array();

var itemArrEstado = new Array();

var itemControlEmbarque = new Array();

var opcArr1 = 0;
var opcArr2 = 0;
var opcArr3 = 0;
var opcArr4 = 0;
var opcArr5 = 0;
var opccontrolembarque = 0;

let auxvartotalpesobruto = 0;
let auxvarcantidadbultos = 0;


function toggleNavPanelInstructivo(opc) {
    // Los ID de los elementos que representan los paneles.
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
    if (isNaN(opc) || parseInt(opc) < 1 || parseInt(opc) > navs.length) {
        opc = "1";
    }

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
    // Eliminado actTotalesCal(); ya que no está definido en este módulo.
}

// Llama a la función al cargar la página con la opción almacenada o por defecto.
document.addEventListener("DOMContentLoaded", function () {
    toggleNavPanelInstructivo(null);
});

/**
 * Genera botones de acción según los permisos del usuario
 * @param {number} id - ID del registro para generar los botones
 * @returns {string} HTML con los botones generados según permisos
 */
function generarBotonesPermisos(id) {
    // Configurar permisos (aquí deberías obtener los permisos reales del usuario)
    const auxDspBorrar = "1"; // Permiso para eliminar
    const auxDspActualizar = "1"; // Permiso para actualizar
    const auxDspLeer = "1"; // Permiso para leer

    let detDepBorrar = "";
    let detDepLeer = "";
    let detDepActualizar = "";

    // Obtener SVG inline para evitar conflictos con feather.replace() en elementos dinámicos
    const icoEdit = feather.icons["edit"].toSvg({ width: 16, height: 16 });
    const icoClipboard = feather.icons["clipboard"].toSvg({ width: 16, height: 16 });
    const icoTrash = feather.icons["trash-2"].toSvg({ width: 16, height: 16 });

    // Si tiene permiso de leer
    if (auxDspLeer == "1") {
        // Si también tiene permiso de actualizar, mostrar botón de editar
        if (auxDspActualizar == "1") {
            detDepActualizar =
                '<button class="btn btn-blue btn-xs" type="button" onclick="btnActLegalizacion(' +
                id +
                ')">EDITAR</button>';
        } else {
            // Solo tiene permiso de leer, mostrar botón de ver
            detDepLeer =
                '<button class="btn btn-outline-secondary btn-xs" type="button" onclick="btnVerLegalizacion(' +
                id +
                ')">VER</button>';
        }
    }

    // Si tiene permiso de eliminar
    if (auxDspBorrar == "1") {
        detDepBorrar =
            '<button class="btn btn-danger btn-xs" type="button" onclick="btnEliLegalizacion(' +
            id +
            ')">ELIMINAR</button>';
    }

    return detDepLeer + detDepActualizar;
}

/**
 * Carga y muestra los datos de legalización en la tabla DataTable
 * Obtiene los datos desde la API y los procesa para mostrar en la interfaz
 * Ordena por ID descendente y proximidad al vencimiento (días transcurridos)
 */
function cargaLegalizacion() {
    let tabladsp = initDataTable("#tablaLegalizaciones", { order: [] });
    matriz = new Array(1);
    matriz[0] = "obtLegalizaciones";

    respuesta = callAjax(matriz, "app/ajax/legalizacion.ajax.php");
    if (respuesta.total_registros == "0") {
        return;
    }

    let claves = Object.keys(respuesta);

    // Ordenar por proximidad al vencimiento (más cercano a vencer primero) y luego por ID
    claves.sort((a, b) => {
        let diasTranscurridosA = calcularDiasTranscurridos(respuesta[a].aduanafecha);
        let diasTranscurridosB = calcularDiasTranscurridos(respuesta[b].aduanafecha);

        // Ajustar días si está prorrogado
        if (respuesta[a].prorroga_activa == 1) diasTranscurridosA -= 25;
        if (respuesta[b].prorroga_activa == 1) diasTranscurridosB -= 25;

        // Primero ordenar por días transcurridos ajustados (mayor a menor, es decir, más cerca de vencer primero)
        if (diasTranscurridosA !== diasTranscurridosB) {
            return diasTranscurridosB - diasTranscurridosA;
        }

        // Si los días son iguales, ordenar por ID descendente (más nuevo primero)
        const idA = parseInt(respuesta[a].id);
        const idB = parseInt(respuesta[b].id);
        return idB - idA;
    });

    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        if (respuesta[clave].aduanadespacho == null) {
            auxNro = respuesta[clave].numerointernodedespacho;
            dusaux = "";
        } else {
            auxNro = respuesta[clave].numerointernodedespacho;
            dusaux =
                respuesta[clave].aduanadespacho +
                "-" +
                respuesta[clave].aduanadv;
        }

        auxTexto = "";

        auxexiste = 0;
        if (respuesta[clave].aduanadespacho == null) {
            //   auxTexto = '<a href="#!" onclick="btnActInst('+respuesta[clave].id +')">Primer Envio</a>';
        } else {
            auxTexto =
                '<a href="#!" onclick="btnActLeg(' +
                respuesta[clave].id +
                ')">LEG</a>';
            auxexiste = 1;
        }

        // Generar botones de acción según permisos
        let botonesAccion = generarBotonesPermisos(respuesta[clave].id);

        // Generar badge de status
        let statusBadge = "";
        if (respuesta[clave].status == "2") {
            statusBadge = '<span class="badge bg-success">Activo</span>';
        } else if (respuesta[clave].status == "4") {
            statusBadge = '<span class="badge bg-danger">Anulado</span>';
        } else {
            statusBadge = '<span class="badge bg-secondary">' + (respuesta[clave].status || "N/A") + '</span>';
        }

        if (auxexiste == 1) {
            fechaleg = respuesta[clave].fechaleg;
            if (fechaleg == null) {
                fechaleg = "S/I";
            }
            tabladsp.row
                .add([
                    respuesta[clave].id,
                    respuesta[clave].nombre,
                    respuesta[clave].codigodespachador || "N/A", // codigo Agente de Aduana
                    auxNro,
                    dusaux,
                    statusBadge,
                    respuesta[clave].aduanafecha, // Aceptación
                    aplicarSemaforoFecha(respuesta[clave].aduanafecha, respuesta[clave].prorroga_activa), // Vencimiento con semáforo
                    fechaleg, // Updated At respuesta[clave].fechamodificacion +'-'+ respuesta[clave].fechaleg
                    botonesAccion,
                ])
                .draw(false);
        }
    }
    feather.replace();
}
function btnActLeg(id) {
    window.location = "legalizacion-update-" + id;
}

/**
 * Navega a la vista de solo lectura de una legalización específica
 * @param {number} id - ID de la legalización a visualizar
 */
function btnVerLegalizacion(id) {
    window.location = "legalizacion-read-" + id;
}

/**
 * Navega a la vista de edición de una legalización específica
 * @param {number} id - ID de la legalización a editar
 */
function btnActLegalizacion(id) {
    window.location = "legalizacion-update-" + id;
}

/**
 * Muestra el modal de confirmación para eliminar una legalización
 * @param {number} id - ID de la legalización a eliminar
 */
function btnEliLegalizacion(id) {
    titulo = "Legalización";
    mensaje = "¿Eliminar esta legalización?";
    carga = "eliminarLegalizacion";
    modalEliminar(titulo, mensaje, carga, id);
}

function recDusConsignatario() {
    var combo = document.getElementById("dusConsignatario");
    var selected = combo.options[combo.selectedIndex].text;
    $("#NombreConsignatario").val(selected);
    actConsignatario();
}

function actConsignatario(p_instructivo, p_numeroDus) {
    var instructivo = p_instructivo || $("#instructivo").val();
    var numeroDus = p_numeroDus || 0;
    var NombreConsignatario = $("#NombreConsignatario").val();

    var matriz = new Array(1);
    matriz[0] = "actRegConsignatario";
    matriz[1] = "numeroDus";
    matriz[2] = numeroDus;
    matriz[3] = "instructivo";
    matriz[4] = instructivo;
    matriz[5] = "NombreConsignatario";
    matriz[6] = NombreConsignatario;

    var respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
    return respuesta;
}

/**
 * Elimina una legalización específica mediante AJAX
 * Se ejecuta después de confirmar la eliminación en el modal
 * @param {number} id - ID de la legalización a eliminar
 */
function eliminarLegalizacion(id) {
    console.info(`[LEG] Eliminando legalización ID: ${id}...`);
    const datos = new FormData();
    datos.append("eliminarLegalizacion", "ok");
    datos.append("id", id);

    $.ajax({
        url: "ajax/legalizacion.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            if (respuesta["status"] == "200") {
                console.info("[LEG] Legalización eliminada exitosamente.");
                // Recargar la tabla
                cargaLegalizacion();
                mnsActOk("Legalización", "Eliminada exitosamente", "");
            } else {
                console.warn("[LEG] Error al eliminar la legalización.");
                alert("Error al eliminar la legalización");
            }
        },
        error: function (xhr, status, error) {
            console.error("[LEG] Error de red al eliminar la legalización:", status, error);
            alert("Error al eliminar la legalización");
        },
    });
}

function detArchivo() {
    auxdus = $("#auxdus").val();
    console.log("[Leg] Módulo inicializado");

    instructivo = $("#instructivo").val();

    // obtener variedades desde control de embarque
    auxdus = $("#auxdus").val();

    /*** obtene variedades incluidas en el control de embarque  */
    console.log("[Leg] Cargando variedades del DUS: " + auxdus);
    matriz = new Array(1);
    matriz[0] = "obtvariedadesdus";
    matriz[1] = "id";
    matriz[2] = auxdus;
    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");
    for (var i in respuesta) {
        // console.log("item Control Embarque => " + respuesta[i].arancelvariedad);
        itemControlEmbarque.push(respuesta[i].variedad);
    }

    /*********************** */
    matriz = new Array(1);
    matriz[0] = "obtbrokerselect";
    respuesta = callAjaxSelect(matriz, "app/ajax/broker.ajax.php");
    $("#dusbroker").html(respuesta);

    auxbroken = $("#auxbroken").val();

    $("#dusbroker").val(auxbroken);

    /*********************** */

    //**************************** */
    matriz = new Array(1);
    matriz[0] = "obtTipooperacionselect";
    respuesta = callAjaxSelect(matriz, "app/ajax/tipooperacion.ajax.php");
    $("#tipooperacion").html(respuesta);
    auxtipooperacion = ($("#CodigoTipoOperacion").val() || "").trim();
    $("#tipooperacion").val(auxtipooperacion);

    if (auxtipooperacion == "220") {
        $("#obs1, #obs2, #obs3, #obs1Mod, #obs2Mod, #obs3Mod").each(function () {
            if ($(this).find("option[value='95-CR']").length === 0) {
                $(this).append('<option value="95-CR">95 (CR)</option>');
                $(this).append('<option value="95-CP">95 (CP)</option>');
            }
        });
    }

    // carga declarados
    matriz = new Array(1);
    matriz[0] = "obtdeclarados";
    matriz[1] = "instructivo";
    matriz[2] = instructivo;
    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
    $("#tipo-declarado").val(respuesta.tipo);
    $("#cantidad-declarado").val(respuesta.cantidad);
    /****************************************************** */
    // carga tipoespecie

    matriz = new Array(1);
    matriz[0] = "obttipoespecieselect";
    respuesta = callAjaxSelect(matriz, "app/ajax/tipoespecie.ajax.php");
    $("#dustipoespecie").html(respuesta);

    auxtipoespecie = $("#auxtipoespecie").val();
    $("#dustipoespecie").val(auxtipoespecie);
    /*******************************************************/
    //obtener antecedentes financieros

    matriz = new Array(1);
    matriz[0] = "obtantecedentesfinancieros";
    matriz[1] = "instructivo";
    matriz[2] = instructivo;
    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
    $("#dusMoneda").val(respuesta.codigomoneda51);
    $("#ModalidadVenta").val(respuesta.modalidadventa);
    $("#ClausulaVentaTransaccion51").val(respuesta.clausulaventatransaccion51);
    $("#CodigoFormaPago").val(respuesta.codigoformapago);
    $("#ValorClausulaVenta").val(respuesta.valorclausulaventa);
    $("#ComisionesEnElExterior").val(respuesta.comisionesenelexterior);
    $("#otrosgastosdeducibles").val(respuesta.OtrosGastosDeducibles);
    $("#valorliquidoretorno").val(respuesta.ValorLiquidoRetorno);
    $("#fechaoperacion").val(respuesta.fechapago);
    let regVal = (respuesta.regsusp !== null && respuesta.regsusp !== undefined) ? (respuesta.regsusp + "").trim() : "";
    if (auxtipooperacion == "220") {
        if (regVal === "" || regVal === "0") {
            regVal = "0";
        }
    } else {
        if (regVal === "" || regVal === "0") {
            regVal = "210";
        }
    }
    $("#regsusp").val(regVal);
    $("#flete").val(respuesta.ValorFlete);
    $("#seguro").val(respuesta.valorseguro);
    $("#totalcif").val(respuesta.MontoTotalCif);
    actvalfob();

    if (auxtipooperacion == "215" || auxtipooperacion == "220") { $("#dspregsusp").show(); }

    /*********************************************************** */
    // documentos de transporte

    console.log("[Leg] Documentos de transporte cargados");
    matriz = new Array(1);
    matriz[0] = "obtenerDocumentosTransporte";
    matriz[1] = "instructivo";
    matriz[2] = instructivo;
    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");

    globalNombreNave = respuesta.nombrenave || "";
    globalRutaNave = respuesta.manifiesto || "";
    $("#nombrenave").val(respuesta.nombrenave);
    $("#rutanave").val(respuesta.manifiesto);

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
            console.log("== RESPUESTA DOCUMENTOS DE TRANSPORTE ==");
            console.log("Respuesta completa:", respuesta);

            var registros = respuesta.detalle ? respuesta.detalle : (Array.isArray(respuesta) ? respuesta : null);

            if (respuesta["status"] != "404" && registros) {
                opcArr4 = 0;
                for (var i in registros) {
                    itemArr41[opcArr4] = registros[i].secuencia;
                    itemArr42[opcArr4] = registros[i].nombrenave;
                    itemArr43[opcArr4] = registros[i].rutanumerodenave;
                    itemArr44[opcArr4] = registros[i].numerodocumento;
                    itemArr45[opcArr4] = registros[i].fecha;

                    opcArr4++;
                }

                dspDoc();
            }
        },
    });
    /*******************************************************/

    var datos = new FormData();
    datos.append("obtenerContenedores", "ok");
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
            console.log("== RESPUESTA CONTENEDORES ==");
            console.log(respuesta);
            if (respuesta["status"] != "404") {
                opcArr5 = 0;
                for (var i in respuesta) {
                    itemArr51[opcArr5] = respuesta[i].secuencia;
                    itemArr52[opcArr5] = respuesta[i].sigla;
                    itemArr53[opcArr5] = respuesta[i].nroguia || "S/I";

                    opcArr5++;
                }

                dspContenedor();
            }
        },
    });
    /*******************************************************/

    console.log("[Leg] Consultando ítems del instructivo...");
    var datos = new FormData();
    datos.append("obtenerItems", "ok");
    datos.append("id", instructivo);
    auxsum = 0;
    $.ajax({
        url: "ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            if (respuesta["status"] != "404") {
                opcArr1 = 0;
                for (var i in respuesta) {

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
                    itemArr14[opcArr1] = respuesta[i].leg;
                    itemArr15[opcArr1] = respuesta[i].nombreudm + "-" + respuesta[i].descripcionudm;
                    itemArr16[opcArr1] = respuesta[i].id;

                    itemArrE[opcArr1] = respuesta[i].estado;
                    auxsum = auxsum + respuesta[i].pesobrutoitem;
                    //obtener obs del item
                    obtObsItem(instructivo, respuesta[i].nombrevariedad, i, respuesta[i].id);

                    opcArr1++;
                }

                dspItem();
            }
        },
    });


    $("#pesototal").val(auxsum);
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

    console.log("[Leg] Validando carga inicial de VB");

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
            // console.log(respuesta);
            opcArr3 = 0;
            if (respuesta.status != "404") {
                for (var i in respuesta) {
                    itemArr31[opcArr3] = respuesta[i].secuencia;
                    itemArr32[opcArr3] = respuesta[i].codigo;
                    itemArr33[opcArr3] = respuesta[i].resolucion;
                    itemArr34[opcArr3] = respuesta[i].glosa;
                    itemArr35[opcArr3] = respuesta[i].serie;
                    itemArr36[opcArr3] = respuesta[i].fechavb;
                    itemArr37[opcArr3] = (respuesta[i].seleccionado != null) ? respuesta[i].seleccionado : 1;

                    opcArr3++;
                }

                dspVB();
            }
        },
    });

    /**** ACTUALIZACION VISUALIZACION CLAUSULA DE VENTA *****/
    actclausulaini();

    fechaleg = $("#fechaleg").val();

    if (fechaleg == "") {
        //NO LEGALIZADO
        $("#dspfechaleg").hide();
    } else {
        //LEGALIZADO
        $("#dspfechaleg").show();
        $("#btnLegalizacion").prop("disabled", true);
        $("#btnPrimerEnvio").prop("disabled", true);
        $("#btnPrimerEnvio11").prop("disabled", true);
        $("#fechaoperacion").prop("disabled", true);
    }
}

function actclausulaini() {

    /*************************************** */
    // cif => seguro y flete
    // cfr => flete
    // cis / otra => solo seguro
    // ddp =>
    // fob =>  sin seguro y sin flete
    // VISUALIZACION CLAUSULA DE VENTA
    /********************************************** */

    auxclausula = $("#ClausulaVentaTransaccion51 option:selected").text();

    switch (auxclausula) {
        case "FOB":
            $("#flete").prop("disabled", true);
            $("#seguro").prop("disabled", true);
            $("#otros").prop("disabled", true);
            $("#flete").val("0");
            $("#seguro").val("0");
            $("#otros").val("0");
            $("#totalcif").val("0");
            $("#valorciftotal").val("0");
            break;

        case "CIF":
            $("#flete").prop("disabled", false);
            $("#seguro").prop("disabled", false);
            $("#otros").prop("disabled", true);
            $("#otros").val("0");
            break;

        case "DDP":
            $("#flete").prop("disabled", false);
            $("#seguro").prop("disabled", false);
            $("#otros").prop("disabled", false);
            break;

        case "CFR":
            $("#flete").prop("disabled", false);
            $("#seguro").prop("disabled", true);
            $("#totalcif").val("0");
            $("#valorciftotal").val("0");
            $("#otros").prop("disabled", true);
            $("#otros").val("0");
            break;

        case "OTRA":
            $("#flete").prop("disabled", true);
            $("#seguro").prop("disabled", false);
            $("#otros").prop("disabled", true);
            $("#otros").val("0");
            break;

        default:
            $("#flete").prop("disabled", true);
            $("#seguro").prop("disabled", true);
            $("#otros").prop("disabled", true);
    }
}

function actclausula() {
    console.log("en act clausula");

    /*************************************** */
    // cif => seguro y flete
    // cfr => flete
    // cis / otra => solo seguro
    // ddp => seguro y flete y otros
    // fob =>  sin seguro y sin flete
    // VISUALIZACION CLAUSULA DE VENTA
    /********************************************** */

    auxclausula = $("#ClausulaVentaTransaccion51 option:selected").text();

    switch (auxclausula) {
        case "FOB":
            $("#flete").prop("disabled", true);
            $("#seguro").prop("disabled", true);
            $("#flete").val("0");
            $("#seguro").val("0");
            $("#totalcif").val("0");
            break;
        case "CIF":
            $("#flete").prop("disabled", false);
            $("#seguro").prop("disabled", false);

            break;
        case "CFR":
            $("#flete").prop("disabled", false);
            $("#seguro").prop("disabled", true);
            $("#flete").val("0");
            $("#seguro").val("0");
            $("#totalcif").val("0");
            break;
        case "OTRA":
            $("#flete").prop("disabled", true);
            $("#seguro").prop("disabled", false);
            $("#flete").val("0");
            $("#seguro").val("0");
            $("#totalcif").val("0");
            break;
        default:
            $("#flete").prop("disabled", true);
            $("#seguro").prop("disabled", true);
            $("#flete").val("0");
            $("#seguro").val("0");
            $("#totalcif").val("0");
    }
    actvalfob();
}

function agregarMercaderia() {
    $("#modalAgragarItem").modal("show");
}

function modVB(id, tipo) {
    $("#modalActVB").modal("show");
    $("#resolucionmodal").val(itemArr34[id]);
    $("#seriemodal").val(itemArr35[id]);
    $("#fechamodal").val(itemArr36[id]);
    $("#seleccionadomodal").prop("checked", itemArr37[id] == 1);
    $("#auxidvb").val(id);
}

function grabaractvb() {
    $("#modalActVB").modal("hide");
    id = $("#auxidvb").val();
    resolucion = $("#resolucionmodal").val();
    serie = $("#seriemodal").val();
    fecha = $("#fechamodal").val();

    itemArr34[id] = resolucion;
    itemArr35[id] = serie;
    itemArr36[id] = fecha;
    itemArr37[id] = $("#seleccionadomodal").is(":checked") ? 1 : 0;

    dspVB();
}

/**
 * Solicita al servidor la generación del archivo físico XML de la Legalización y procesa su descarga nativa.
 */
function generarXML() {
    console.info("[LEG] Solicitando generación de XML físico...");

    const ot = $("#ot").val();
    const interno = $("#interno").val();
    const instructivo = $("#instructivo").val();

    const datos = new FormData();
    datos.append("generarXML", "ok");
    datos.append("interno", interno);
    datos.append("instructivo", instructivo);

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
                    console.info("[LEG] El servidor retornó XML nativo. Iniciando descarga...");
                    const blob = new Blob([respuesta], { type: 'text/xml' });
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = `LEG_${interno || 'Documento'}.xml`;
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

                    console.info(`[LEG] XML generado exitosamente vía API. Descargando de: ${downloadUrl}`);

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
                            console.info("[LEG] XML descargado físicamente.");
                        })
                        .catch(err => {
                            console.error("[LEG] Error al descargar el archivo físico:", err);
                            mnsValidacionCampos("Error de Descarga", `No se pudo descargar el archivo físico. ${err.message}`);
                        });

                    mnsActOk("Éxito", "XML generado correctamente", " ");
                } else {
                    const errorMsg = json.mensaje || json.txt_error || "Error desconocido al generar XML";
                    console.warn("[LEG] Error de generación XML:", errorMsg);
                    mnsValidacionCampos("Error", errorMsg);
                }
            } catch (e) {
                console.error("[LEG] Error interpretando respuesta (generarXML):", e, respuesta);
                mnsValidacionCampos("Error Crítico", "La respuesta del servidor no es válida.");
            }
        },
        error: function (xhr, status, error) {
            console.error("[LEG] Error de red al solicitar generación de XML:", status, error);
            mnsValidacionCampos("Error de Red", "No se pudo contactar al servidor para generar el XML.");
        },
        complete: function () {
            if (loadingScreen) loadingScreen.style.display = "none";
        }
    });
}

function actItemLeg() {
    auxiditem = $("#auxiditem").val();

    alert("actualizando item " + auxiditem);
}
//******************************** */
// LEGALIZACION
//******************************** */
/**
 * Solicita la legalización (LEG) de un DUS en la aduana.
 */
window.isSavingLeg = false;

function grabarLegalizacion() {
    if (window.isSavingLeg) return;
    window.isSavingLeg = true;

    const loadingScreen = document.getElementById("loadingScreen");
    if (loadingScreen) loadingScreen.style.display = "block";

    setTimeout(() => {
        const instructivo = $("#instructivo").val();

        // LEGALIZACION
        console.log(`[LEG] Flujo de Legalización Iniciado | ID: ${instructivo}`);

        const datos = new FormData();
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
            success: function (respuesta) {
                const data = respuesta;

                // Acceder a los valores
                const cd_error = data.cd_error;
                let txt_error = data.txt_error || "";
                const codigo = data.respuesta?.codigo || "";
                const emisor = data.respuesta?.emisor || "";
                const fechaHora = data.respuesta?.fechaHora || "";

                if (
                    data.respuesta &&
                    data.respuesta.head &&
                    data.respuesta.head.title
                ) {
                    console.log("[LEG] El título del encabezado existe y es:", data.respuesta.head.title);
                    txt_error = txt_error + " " + data.respuesta.head.title;
                }

                if (data.respuesta && data.respuesta.glosa) {
                    txt_error = txt_error + " " + data.respuesta.glosa;
                }

                const isError = (cd_error != 0 || codigo != 0);
                const badgeClass = isError ? "badge badge-danger" : "badge badge-success";
                const estado = isError ? "Rechazado/Error" : "Aceptado";
                const mns = `
                    <div class="text-left" style="font-size:14px; margin-top:10px;">
                        <ul class="list-group">
                            <li class="list-group-item"><strong>Hito:</strong> Recepción DUS (AT/LEG)</li>
                            <li class="list-group-item"><strong>Estado:</strong> <span class="${badgeClass}">${estado}</span></li>
                            <li class="list-group-item"><strong>Folio/Código:</strong> ${codigo || cd_error}</li>
                            <li class="list-group-item"><strong>Detalle Técnico:</strong> ${txt_error || "N/A"}</li>
                        </ul>
                    </div>`;

                Swal.fire({ title: 'Respuesta Aduana', html: mns, icon: isError ? 'error' : 'success' });
            },
            error: function (xhr, status, error) {
                console.error("[LEG] Error de red en grabarLegalizacion:", status, error);
                mnsActOk("Error", "Error de comunicación con el servidor.", "no");
            },
            complete: function () {
                if (loadingScreen) loadingScreen.style.display = "none";
                window.isSavingLeg = false;
            }
        });
    }, 500);
}

/** CONSULTA DU ADUANA */
/**
 * Consulta el estado de un DUS en la aduana (Fase Legalización)
 * Permite verificar el estado de procesamiento y obtener información de respuesta
 * @param {string} opc - Opción de consulta ("1" para consulta inicial, "2" para obtener envío)
 */
function consultaDus(opc) {
    const interno = $("#numerointernodepacho").val();
    const loadingScreen = document.getElementById("loadingScreen");

    if (String(opc) === "1") {
        console.info(`[LEG] Consultando estado inicial DUS (Opción 1) | Interno: ${interno}`);
        if (loadingScreen) loadingScreen.style.display = "block";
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
            success: function (respuesta2) {
                const data = respuesta2;
                try {
                    const errores = data.respuesta?.errores?.error;

                    // Contar la cantidad de errores
                    let cantidadErrores = 0;
                    if (Array.isArray(errores)) {
                        cantidadErrores = errores.length;
                    } else if (errores) {
                        cantidadErrores = 1;
                    }

                    if (cantidadErrores > 0) {
                        console.warn(`[LEG] Se detectaron ${cantidadErrores} errores en la respuesta aduanera.`);
                        // Generar la cadena HTML para los errores
                        let htmlString = '<div id="erroresContainer">';

                        if (Array.isArray(errores)) {
                            errores.forEach((error) => {
                                htmlString += '<div class="error">';
                                htmlString += `<p>Código de Error: ${error.codigoError}</p>`;
                                htmlString += `<p>Descripción del Error: ${error.glosaError}</p>`;
                                htmlString += "</div>";
                            });
                        } else {
                            htmlString += '<div class="error">';
                            htmlString += `<p>Código de Error: ${errores.codigoError}</p>`;
                            htmlString += `<p>Descripción del Error: ${errores.glosaError}</p>`;
                            htmlString += "</div>";
                        }

                        htmlString += "</div>";
                        mnsActOk("Error", htmlString, "no");
                        return;
                    }
                } catch (error) {
                    console.log("[LEG] Validación sin errores detectables.", error);
                }

                // Acceder a los valores
                const cd_error = data.cd_error;
                const txt_error = data.txt_error;
                const respuesta = data.respuesta;

                if (txt_error === "OK - reintento") {
                    console.info("[LEG] Reintento autorizado por aduana.");
                    mnsActOk("Aduana", "OK  reintento", "no");
                    return;
                }

                if (cd_error == "-1") {
                    const mns = `
                    <div class="text-left" style="font-size:14px;">
                        <ul class="list-group">
                            <li class="list-group-item"><strong>Hito:</strong> Consulta DUS</li>
                            <li class="list-group-item"><strong>Estado:</strong> <span class="badge badge-danger">Error/Rechazo</span></li>
                            <li class="list-group-item"><strong>Código:</strong> ${cd_error}</li>
                            <li class="list-group-item"><strong>Detalle Técnico:</strong> ${txt_error}</li>
                        </ul>
                    </div>`;
                    Swal.fire({ title: 'Respuesta Aduana (Consulta)', html: mns, icon: 'error' });
                } else if (data.respuesta) {
                    regaceptadus(
                        interno,
                        data.respuesta.numeroIntDespacho,
                        data.respuesta.numeroIdent,
                        data.respuesta.dvNumeroIdent,
                        data.respuesta.fechaAcept,
                        data.respuesta.numeroEncriptado
                    );

                    const mns = `
                    <div class="text-left" style="font-size:14px;">
                        <ul class="list-group">
                            <li class="list-group-item"><strong>Hito:</strong> Consulta DUS</li>
                            <li class="list-group-item"><strong>Estado:</strong> <span class="badge badge-success">Aceptado</span></li>
                            <li class="list-group-item"><strong>Identificador:</strong> ${data.respuesta.numeroIdent}-${data.respuesta.dvNumeroIdent}</li>
                            <li class="list-group-item"><strong>Fecha Aceptación:</strong> ${data.respuesta.fechaAcept}</li>
                        </ul>
                    </div>`;
                    Swal.fire({ title: 'Respuesta Aduana (Consulta)', html: mns, icon: 'success' });

                    const reqData = ["avisosDus", "interno", interno, "tipo", "1"];
                    const resp = callAjax(reqData, "app/ajax/dus.ajax.php");
                    if (resp && resp["detalle"] && resp["detalle"][0]) {
                        return resp["detalle"][0].id;
                    }
                }

                if (respuesta2["txt_error"] === "OK" && respuesta2["respuesta"]?.errores) {
                    const aux3 = respuesta2["respuesta"]["errores"];
                    const aux4 = Object.entries(aux3);
                    if (aux4.length > 0) {
                        const aux5 = aux4[0][1];
                        let det = "";
                        for (let i = 0; i < aux5.length; i++) {
                            det += "-" + aux5[i].glosaError + "\n";
                        }
                        alert(det);
                    }
                }
            },
            error: function (xhr, status, error) {
                console.error("[LEG] Error de red en consultaDus (1):", status, error);
            },
            complete: function () {
                if (loadingScreen) loadingScreen.style.display = "none";
            }
        });
    }

    if (String(opc) === "2") {
        console.info(`[LEG] Obteniendo estado final DUS (Opción 2) | Interno: ${interno}`);
        if (loadingScreen) loadingScreen.style.display = "block";
        const instructivo = $("#instructivo").val();

        setTimeout(() => {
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
                success: function (datos) {
                    if (datos.respuesta?.estado === "Aceptado") {
                        console.info("[LEG] DUS aceptado. Registrando Legalización...");
                        // REGISTRO DATOS LEGALIZACION
                        const fechaleg = datos.respuesta.fechaAcept;
                        const textoleg = datos.respuesta.legalizacion;
                        const textoleg2 = JSON.stringify(textoleg);

                        const reqData = [
                            "registraLegalizacion",
                            "interno", instructivo,
                            "fechaleg", fechaleg,
                            "textoleg", textoleg2
                        ];

                        const respuesta = callAjax(reqData, "app/ajax/dus2.ajax.php");
                        const mns = "Fecha Legalizacion:" + fechaleg;
                        mnsActOk("Legalizado", mns, "no");
                    } else {
                        console.warn("[LEG] El estado del DUS no es Aceptado.");
                        const mns = JSON.stringify(datos);
                        mnsActOk("ERROR", mns, "no");
                    }
                },
                error: function (xhr, status, error) {
                    console.error("[LEG] Error de red en consultaDus (2):", status, error);
                },
                complete: function () {
                    if (loadingScreen) loadingScreen.style.display = "none";
                }
            });
        }, 500);
    }
}

function obtObsItem(instructivo, variedad, indice, iditem) {
    console.log("[Leg] Obs. Ítem obtenida para variedad: " + variedad);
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
            const cantidadDeRegistros = respuesta.length;
            let cantidad = Number(cantidadDeRegistros);
            valor = $("#auxcantidadvaridades").val();
            swcont = 1;
            //  swcont = 1;
            for (var i in respuesta) {

                //DETERMINO QUE SE HA REGISTRADO IDITEM
                if (respuesta[i].iditem == null) {
                    // CONTINUAMOS SIN CONSIDERAR VARIEDADES REPETIDAS
                    if (respuesta[i].variedad == variedad) {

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
                    console.log("item no es nulo");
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

function dspBulto() {
    console.log("[Leg] Renderizando matriz de bultos");
    $("#detBulto").empty();

    auxvarcantidadbultos = 0;
    for (var i = 0; i < opcArr2; i++) {

        auxvarcantidadbultos = auxvarcantidadbultos + parseInt(itemArr24[i]);

        $("#auxsubcontinente").val(itemArr23[i]);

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
            '<td class="text-truncate"><div class="d-grid gap-2 d-md-flex justify-content-md-end"><button type="button" class="btn btn-sm btn-blue" onclick="dspDetBulto(' +
            i +
            ',1)">Editar</button><button type="button" class="btn btn-sm btn-danger" onclick="quitarCArr(' +
            i +
            ',1)">Eliminar</button></div></td>' +
            "</tr>"
        );
    }

    $("#totalbultos").val(auxvarcantidadbultos);
}

function actvalmoditem() {
    // act brutos y neto
    kilonetoMod = $("#kilonetoMod").val();
    kilobrutoMod = $("#kilobrutoMod").val();
    cantidadcajasMod = $("#cantidadcajasMod").val();

    // let resultado1 = kilonetoMod * cantidadcajasMod;
    resultado1 = parseFloat((kilonetoMod * cantidadcajasMod).toFixed(2));

    resultado2 = parseFloat((kilobrutoMod * cantidadcajasMod).toFixed(2));

    // redondeado1 = Math.round(resultado1);
    // redondeado2 = Math.round(resultado2);

    redondeado1 = parseFloat(resultado1.toFixed(2));
    redondeado2 = parseFloat(resultado2.toFixed(2));

    $("#pesonetoMod").val(redondeado1);
    $("#pesobrutoMod").val(redondeado2);

    //act fob

    cantidad = $("#cantidadcajasMod").val();
    fobcaja = $("#fobcajaMod").val();
    fobusMod = $("#fobusMod").val();
    pesoneto = $("#pesonetoMod").val();
    auxfobcaja = fobusMod / cantidad;
    auxfobcaja = auxfobcaja.toFixed(2);
    $("#fobcajaMod").val(auxfobcaja);
    aux2 = cantidad * fobcaja;
    aux3 = fobusMod / pesoneto;
    //aux3 = aux3.toFixed(6);
    aux3 = truncarDecimales(aux3, 6);
    $("#fobunitariMod").val(aux3);

    // act descriptor

    baseaux = "SIN-CODIGO      ; ";

    especie = $("#codigoespecieMod").val();

    variedad = $('#codigovariedadMod option:selected').text(); //$("#codigovariedadMod").val();

    nombrecorto = $("#nombrecorto").val();

    embalaje = $("#dusBultoitem :selected").html();
    embalajecod = $("#dusBultoitem :selected").attr("value2");

    auxsub = $("#auxsubcontinente").val();

    cantidad = $("#cantidadcajasMod").val();

    auxsub2 = auxsub.replace(/^(\d+)/, cantidad);

    auxkn = $("#kilonetoMod").val();

    dspkn = parseFloat(auxkn).toFixed(2);

    baseaux =
        baseaux +
        especie +
        "; " +
        nombrecorto +
        "-F; " +
        variedad +
        "; " +
        " " +
        auxsub2 +
        "; " +
        dspkn +
        " KN";
    alert(baseaux);
    $("#detobsMod").val(baseaux);
}

function recalcularfob() {
    cantidad = $("#cantidadcajasMod").val();
    fobcaja = $("#fobcajaMod").val();
    fobusMod = $("#fobusMod").val();
    pesoneto = $("#pesonetoMod").val();
    auxfobcaja = fobusMod / cantidad;
    auxfobcaja = auxfobcaja.toFixed(2);
    $("#fobcajaMod").val(auxfobcaja);
    aux2 = cantidad * fobcaja;
    aux3 = fobusMod / pesoneto;
    //aux3 = aux3.toFixed(6);
    // aux3 = truncarDecimales(aux3, 6);
    $("#fobunitariMod").val(aux3);
}

function generarDescriptorLeg() {

    baseaux = "SIN-CODIGO      ; ";

    especie = $("#codigoespecieMod").val();

    let variedadRaw = $('#variedadselMod option:selected').html();
    // Limpieza de entidades HTML y espacios múltiples (común al copiar de PDF)
    variedad = variedadRaw.replace(/&nbsp;/g, ' ').replace(/\s+/g, ' ').trim();

    nombrecorto = $("#nombrecorto").val();

    embalaje = $("#dusBultoitem :selected").text().trim();
    embalajecod = $("#dusBultoitem :selected").attr("value2");

    auxsub = $("#auxsubcontinente").val();

    cantidad = $("#cantidadcajasMod").val();

    auxkn = $("#kilonetoMod").val();

    dspkn = parseFloat(auxkn).toFixed(2);

    baseaux =
        baseaux +
        especie +
        "; " +
        nombrecorto +
        "-F; " +
        variedad +
        "; " +
        " " +
        auxsub +
        "; " +
        dspkn +
        " KN";

    base2aux = cantidad + " " + embalaje + "(" + embalajecod + ")";

    $("#detobsMod").val(baseaux);
    $("#auxsubcontinente").val(base2aux);
}
function generarDescriptorLegMod() {

    baseaux = "SIN-CODIGO      ; ";

    especie = $("#codigoespecieMod").val();

    let variedadRaw = $('#variedadselMod option:selected').html();
    // Limpieza de entidades HTML y espacios múltiples (común al copiar de PDF)
    variedad = variedadRaw.replace(/&nbsp;/g, ' ').replace(/\s+/g, ' ').trim();

    nombrecorto = $("#nombrecorto").val();

    embalaje = $("#dusBultoitem :selected").text().trim();
    embalajecod = $("#dusBultoitem :selected").attr("value");

    auxsub = $("#auxsubcontinente").val();

    cantidad = $("#cantidadcajasMod").val();

    auxkn = $("#kilonetoMod").val();

    dspkn = parseFloat(auxkn).toFixed(2);

    base2aux = cantidad + " " + embalaje + "(" + embalajecod + ")";

    baseaux =
        baseaux +
        especie +
        "; " +
        nombrecorto +
        "-F; " +
        variedad +
        "; " +
        " " +
        base2aux +
        "; " +
        dspkn +
        " KN";

    $("#detobsMod").val(baseaux);
    $("#auxsubcontinente").val(base2aux);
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

function dspDetBulto(i, tipo) {
    // alert("desplegando => " + i);
    // alert(itemArr21[i] +"-"+ itemArr22[i] +"-"+ itemArr23[i] +"-"+ itemArr24[i] +"-"+ itemArr25[i] +"-"+ itemArr26[i] +"-"+ itemArr27[i]);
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

// Función para visualizar los Vistos Buenos en la tabla y gestionar su secuencia correlativa automáticamente
function dspVB() {
    // Vaciamos el detalle de la tabla para el re-renderizado
    $("#detVB").empty();

    // Variables para gestionar la secuencia (itemArr31)
    let countSel = 1; // Inicia la secuencia para los ítems seleccionados (SÍ)
    let totalSel = 0; // Cuenta total de seleccionados para determinar el inicio de los NO seleccionados

    // Primero contamos cuántos Vistos Buenos están habilitados (SÍ)
    // Esto garantiza que los ítems con SÍ siempre mantengan una numeración continua
    for (let j = 0; j < opcArr3; j++) {
        if (itemArr37[j] == 1) totalSel++;
    }

    // Los ítems deshabilitados (NO) tomarán los números que siguen después del último seleccionado
    let countUnsel = totalSel + 1;

    // Recalculamos todas las secuencias primero para tener los datos listos
    // Los ítems marcados como SÍ se numeran 1, 2, 3... correlativamente
    // Los ítems marcados como NO se desplazan al final de la numeración
    for (var i = 0; i < opcArr3; i++) {
        if (itemArr37[i] == 1) {
            itemArr31[i] = countSel;
            countSel++;
        } else {
            itemArr31[i] = countUnsel;
            countUnsel++;
        }
    }

    // Preparamos un arreglo de índices para poder ordenarlos sin afectar los arreglos de datos originales
    let indicesParaOrdenar = [];
    for (let k = 0; k < opcArr3; k++) {
        indicesParaOrdenar.push(k);
    }

    // Ordenamos los índices por el valor de secuencia (itemArr31) de forma ASCENDENTE
    indicesParaOrdenar.sort((a, b) => itemArr31[a] - itemArr31[b]);

    // Renderizamos la tabla recorriendo los índices en el orden establecido
    indicesParaOrdenar.forEach(function (i) {
        $("#detVB").append(
            "<tr>" +
            "<td>" + itemArr31[i] + "</td>" + // Columna de secuencia (Visual y Persistente)
            "<td>" + itemArr32[i] + "</td>" +
            "<td>" + itemArr34[i] + "</td>" +
            "<td>" + itemArr35[i] + "</td>" +
            "<td>" + itemArr36[i] + "</td>" +
            "<td>" + (itemArr37[i] == 1 ? '<span class="badge bg-green">SÍ</span>' : '<span class="badge bg-red">NO</span>') + "</td>" +
            '<td class="text-truncate"><div class="d-grid gap-2 d-md-flex justify-content-md-end">' +
            '<button type="button" class="btn btn-sm btn-blue" onclick="modVB(' + i + ',3)">Editar</button>' +
            '<button type="button" class="btn btn-sm btn-danger" onclick="quitarCArr(' + i + ',3)">Eliminar</button>' +
            '</div></td>' +
            "</tr>"
        );
    });
}



/**
 * Formatea un objeto Date a formato YYYY-MM-DD
 * @param {Date} fecha - Objeto Date a formatear
 * @returns {string} Fecha formateada como YYYY-MM-DD
 */
function formatearFecha(fecha) {
    const year = fecha.getFullYear();
    const month = String(fecha.getMonth() + 1).padStart(2, "0"); // Añadimos un 0 al inicio si el mes es menor a 10
    const day = String(fecha.getDate()).padStart(2, "0"); // Añadimos un 0 al inicio si el día es menor a 10

    return `${year}-${month}-${day}`;
}

/**
 * Suma una cantidad específica de días a una fecha en formato string
 * Maneja automáticamente cambios de mes y año, y valida la fecha de entrada
 * @param {string} fechaString - Fecha en formato string (cualquier formato válido)
 * @param {number} dias - Número de días a sumar (puede ser negativo para restar)
 * @returns {string} Fecha resultante formateada como YYYY-MM-DD
 */
function sumarDiasAFecha(fechaString, dias) {
    // Crear objeto Date desde el string de fecha
    const fecha = new Date(fechaString);

    // Verificar si la fecha es válida
    if (isNaN(fecha.getTime())) {
        console.error("Fecha inválida:", fechaString);
        return fechaString; // Retornar la fecha original si es inválida
    }

    // Sumar los días especificados
    fecha.setDate(fecha.getDate() + dias);

    // Formatear la fecha resultante como YYYY-MM-DD
    const year = fecha.getFullYear();
    const month = String(fecha.getMonth() + 1).padStart(2, "0");
    const day = String(fecha.getDate()).padStart(2, "0");

    return `${year}-${month}-${day}`;
}

/**
 * Aplica semáforo de colores a la fecha de vencimiento (aceptación + 25 días)
 * Rojo: faltan 5 días o menos para vencer, Verde: más de 5 días restantes
 * @param {string} fechaAceptacion - Fecha de aceptación en aduana (YYYY-MM-DD)
 * @param {number} prorrogaActiva - Flag indicando si tiene prórroga activa (1 = si)
 * @returns {string} HTML con la fecha de vencimiento y color correspondiente
 */
function aplicarSemaforoFecha(fechaAceptacion, prorrogaActiva = 0) {
    // Calcular días transcurridos desde la aceptación
    let diasTranscurridos = calcularDiasTranscurridos(fechaAceptacion);

    // Plazo total
    const plazo = prorrogaActiva == 1 ? 50 : 25;

    // Ajustar días para cálculo de semáforo si está prorrogado
    if (prorrogaActiva == 1) diasTranscurridos -= 25;

    // Fecha de vencimiento (aceptación + plazo)
    const fechaVencimiento = sumarDiasAFecha(fechaAceptacion, plazo);

    let badge = prorrogaActiva == 1 ? "<br><span class='badge bg-danger mt-1'>PRORROGADO</span>" : "";

    if (diasTranscurridos >= 20) {
        // Rojo: ya pasaron 20 días o más del plazo vigente (faltan 5 días o menos para vencer)
        return `<span class="text-danger fw-bold">${fechaVencimiento}</span>` + badge;
    } else {
        // Verde: menos de 20 días transcurridos del plazo vigente (más de 5 días restantes)
        return `<span class="text-success">${fechaVencimiento}</span>` + badge;
    }
}

/**
 * Calcula los días transcurridos desde la fecha de aceptación hasta hoy
 * @param {string} fechaAceptacion - Fecha de aceptación en formato YYYY-MM-DD
 * @returns {number} Días transcurridos desde la aceptación
 */
function calcularDiasTranscurridos(fechaAceptacion) {
    const hoy = new Date();
    const aceptacion = new Date(fechaAceptacion);
    return Math.floor(
        (hoy.getTime() - aceptacion.getTime()) / (1000 * 3600 * 24)
    );
}

function agregarFilaDocumentoTransporte() {
    let nombrenave = globalNombreNave;
    let rutanave = globalRutaNave;
    
    // Si ya hay documentos ingresados, heredar del último para mantener consistencia
    if (opcArr4 > 0) {
        nombrenave = itemArr42[opcArr4 - 1];
        rutanave = itemArr43[opcArr4 - 1];
    }
    
    let fecha = formatearFecha(new Date());

    // Añadimos una fila vacía al arreglo local
    itemArr41[opcArr4] = opcArr4 + 1;
    itemArr42[opcArr4] = nombrenave;
    itemArr43[opcArr4] = rutanave || "";
    itemArr44[opcArr4] = "";
    itemArr45[opcArr4] = fecha;
    opcArr4++;

    dspDoc();
}

function dspDoc() {
    console.log("[Leg] Desplegando visor de documentos (Virtual Inline)");
    $("#detDoc").empty();

    let disableAttr = ($("#CodigoTipoOperacion").val() != "202") ? "disabled" : "";

    for (var i = 0; i < opcArr4; i++) {
        let secuencia = itemArr41[i] || (i + 1);
        itemArr41[i] = secuencia;

        let row = `
            <tr id="filaDocTrans_${i}" data-idx="${i}">
                <td class="text-center align-middle">${secuencia}</td>
                <td><input type="text" class="form-control form-control-sm input-nave" value="${itemArr42[i]}" disabled></td>
                <td><input type="text" class="form-control form-control-sm input-ruta" value="${itemArr43[i]}" onblur="guardarDocumentoTransporteInline(${i})"></td>
                <td><input type="text" class="form-control form-control-sm input-nro" value="${itemArr44[i]}" onblur="guardarDocumentoTransporteInline(${i})"></td>
                <td><input type="date" class="form-control form-control-sm input-fecha" value="${itemArr45[i]}" onblur="guardarDocumentoTransporteInline(${i})"></td>
                <td class="text-center align-middle">
                    <div class="d-flex justify-content-center gap-1">
                        <button type="button" class="btn btn-sm btn-danger" onclick="eliminarDocumentoTransporte(${i})"><i data-feather="trash-2" class="me-2"></i>ELIMINAR</button>
                    </div>
                </td>
            </tr>
        `;
        $("#detDoc").append(row);
    }
    if (typeof feather !== 'undefined') feather.replace();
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

    // Validar duplicados
    for (let i = 0; i < opcArr4; i++) {
        if (i !== idx && itemArr44[i] === nro) {
            Swal.fire("Acción Denegada", "El número de documento ya se encuentra registrado. No se permiten duplicados.", "error");
            return;
        }
    }

    itemArr42[idx] = nave;
    itemArr43[idx] = ruta;
    itemArr44[idx] = nro;
    itemArr45[idx] = fecha;

    // Calcular fecha de operación si es el primer documento (lógica legacy)
    if (idx === 0) {
        let CodigoFormaPago = $("#CodigoFormaPago").val();
        if (CodigoFormaPago == "01") {
            const nuevaFecha = new Date(fecha);
            const diaActual = nuevaFecha.getDate();
            nuevaFecha.setDate(diaActual + 210);
            $("#fechaoperacion").val(formatearFecha(nuevaFecha));
        }
    }

    let secuenciaNueva = itemArr41[idx] || (idx + 1);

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

function eliminarDocumentoTransporte(idx) {
    if (opcArr4 <= 1) {
        Swal.fire("Acción Denegada", "Por seguridad, no se puede eliminar el único Documento de Transporte. El sistema requiere al menos un registro.", "error");
        return;
    }

    // Eliminar el elemento de los arreglos locales
    itemArr41.splice(idx, 1);
    itemArr42.splice(idx, 1);
    itemArr43.splice(idx, 1);
    itemArr44.splice(idx, 1);
    itemArr45.splice(idx, 1);
    opcArr4--;

    dspDoc();
}

function actualizarBultos(codigo, cantidad) {
    swexiste = 0;
    for (var i = 0; i < opcArr2; i++) {
        if (itemArr26[i] == codigo) {
            itemArr27[i] = parseInt(itemArr27[i]) - parseInt(cantidad);

            itemArr23[i] =
                itemArr27[i] + " " + itemArr25[i] + "(" + itemArr26[i] + ")";
            swexiste = 1;

            if (itemArr27[i] == "0") {
                quitarCArr(i, "1");
            }
        }
    }

    dspBulto();
}

function dspContenedor() {
    console.log("[Leg] Desplegando panel de contenedores");
    $("#detContenedor").empty();

    let isLegalizado = ($("#fechaleg").val() || "").trim() !== "";
    let disableInputAttr = isLegalizado ? "disabled" : "";
    let disableBtnAttr = ($("#CodigoTipoOperacion").val() != "202" || isLegalizado) ? "disabled" : "";

    if (isLegalizado) {
        $("#btnAgregarContenedor").prop("disabled", true);
    } else {
        $("#btnAgregarContenedor").prop("disabled", false);
    }

    for (var i = 0; i < opcArr5; i++) {
        naux = itemArr51[i] || (i + 1);
        itemArr51[i] = naux;
        
        let siglaAduana = (itemArr52[i] || "").toUpperCase().replace(/[^A-Z0-9-]/g, "");
        itemArr52[i] = siglaAduana; // Guardar versión limpia en memoria
        
        let nroGuia = itemArr53[i] || "S/I";
        
        let row = `
            <tr id="filaContenedor_${i}" data-idx="${i}">
                <td class="text-center align-middle">${naux}</td>
                <td><input type="text" class="form-control form-control-sm input-sigla" value="${siglaAduana}" data-old-sigla="${siglaAduana}" ${disableInputAttr} onblur="guardarContenedorInline(${i})"></td>
                <td class="text-center align-middle text-muted small">${nroGuia}</td>
                <td class="text-center align-middle">
                    <div class="d-flex justify-content-center gap-1">
                        <button type="button" class="btn btn-sm btn-danger" onclick="quitarCArr(${i},5)" ${disableBtnAttr}><i data-feather="trash-2" class="me-2"></i>ELIMINAR</button>
                    </div>
                </td>
            </tr>
        `;
        $("#detContenedor").append(row);
    }
    if (typeof feather !== 'undefined') feather.replace();
}

function guardarContenedorInline(idx) {
    let $fila = $("#filaContenedor_" + idx);
    let sigla = $fila.find(".input-sigla").val();
    let instructivo = $("#instructivo").val();
    let numeroDus = $("#numerodus").val() || 0;

    if (!sigla) return;

    // Formatear para Aduana: mayúsculas, sin espacios, pero MANTENIENDO el guión
    sigla = sigla.toUpperCase().replace(/[^A-Z0-9-]/g, "");
    $fila.find(".input-sigla").val(sigla); // Actualizar visualmente

    let oldSigla = $fila.find(".input-sigla").attr("data-old-sigla") || "";

    // Actualizar arreglo en memoria
    itemArr52[idx] = sigla;
    let secuenciaNueva = itemArr51[idx] || (idx + 1);

    // Enviar por AJAX (mismo backend que usa actContenedor)
    let matriz = new Array(1);
    matriz[0] = "crearRegContenedor";
    matriz[1] = "numeroDus";
    matriz[2] = numeroDus;
    matriz[3] = "instructivo";
    matriz[4] = instructivo;
    matriz[5] = "secuencia";
    matriz[6] = secuenciaNueva;
    matriz[7] = "sigla";
    matriz[8] = sigla;
    matriz[9] = "old_sigla";
    matriz[10] = oldSigla;

    $.ajax({
        url: "app/ajax/dus.ajax.php",
        method: "POST",
        data: {
            "crearRegContenedor": "ok",
            "datos": matriz
        },
        dataType: "json",
        success: function(respuesta) {
            console.log("[Leg] Contenedor guardado inline", respuesta);
        }
    });
}

function dspItem() {
    GlosaPuertoDesembarque51 = $("#GlosaPuertoDesembarque51").val();

    $('#dusPuertoDestino option:contains("' + GlosaPuertoDesembarque51 + '")').prop("selected", true);
    $("#detItem").empty();

    $("#detItem2").empty();

    auxvarcantidadcajas = 0;

    auxvartotalpesobruto = 0;
    auxvartotalpesoneto = 0;
    auxvaltotal = 0;
    naux1 = 1;
    naux2 = 1;
    for (var i = 0; i < opcArr1; i++) {


        if (itemArr14[i] == "1") {
            auxvartotalpesobruto = auxvartotalpesobruto + parseFloat(itemArr6[i]);

            auxvartotalpesoneto = auxvartotalpesoneto + parseFloat(itemArr0[i]);

            //  auxvaltotal = auxvaltotal + parseInt(itemArr5[i]);
            auxvaltotal = parseFloat((auxvaltotal + (parseFloat(itemArr5[i]) || 0)).toFixed(2));

            auxvarcantidadcajas = auxvarcantidadcajas + parseInt(itemArr3[i]);

            if (itemArrE[i] == "2") {
                auxclase = 'class="text-truncate"';
            } else {
                auxclase = 'class="text-truncate"';
            }
            auxdspce = "";
            if (itemControlEmbarque.includes(itemArr8[i])) {
                auxdspce = "SI";
            } else {
                auxdspce = "NO";
            }

            // naux = i + 1;
            $("#detItem").append(
                "<tr " +
                auxclase +
                " >" +
                "<td>" +
                naux1 +
                "</td>" +
                "<td>" +
                itemArr1[i] +
                "</td>" +
                "<td title=\"" + (itemArr7[i] || "") + "\">" +
                ((itemArr7[i] || "").length > 25 ? (itemArr7[i] || "").substring(0, 22) + "..." : (itemArr7[i] || "")) +
                "</td>" +
                "<td title=\"" + (itemArr8[i] || "") + "\">" +
                ((itemArr8[i] || "").length > 25 ? (itemArr8[i] || "").substring(0, 22) + "..." : (itemArr8[i] || "")) +
                "</td>" +
                "<td>" +
                auxdspce +
                "</td>" +
                "<td>" +
                itemArr3[i] +
                "</td>" +
                "<td>" +
                itemArr6[i] +
                "</td>" +
                "<td>" +
                itemArr0[i] +
                "</td>" +
                "<td>" +
                itemArr5[i] +
                "</td>" +
                '<td class="text-truncate"><div class="d-grid gap-2 d-md-flex justify-content-md-end"><button type="button" class="btn btn-sm btn-blue" onclick="dspDetItem(' +
                i +
                ',0)">Editar</button>' +
                '<button type="button" class="btn btn-sm btn-danger" onclick="quitarCArr(' +
                i +
                ',0)">Eliminar</button></div></td>' +
                "</tr>"
            );


            naux1++;
        }

        if (itemArr14[i] == "1" || itemArr14[i] == "2") {
            $("#detItem2").append(
                "<tr >" +
                "<td>" +
                naux2 +
                "</td>" +
                "<td>" +
                itemArr1[i] +
                "</td>" +
                "<td title=\"" + (itemArr7[i] || "") + "\">" +
                ((itemArr7[i] || "").length > 25 ? (itemArr7[i] || "").substring(0, 22) + "..." : (itemArr7[i] || "")) +
                "</td>" +
                "<td title=\"" + (itemArr8[i] || "") + "\">" +
                ((itemArr8[i] || "").length > 25 ? (itemArr8[i] || "").substring(0, 22) + "..." : (itemArr8[i] || "")) +
                "</td>" +
                '<td class="text-truncate"><div class="d-grid gap-2 d-md-flex justify-content-md-end"><button type="button" class="btn btn-sm btn-blue" onclick="dspDetItem(' +
                i +
                ',0)">Ver</button>' +
                '<button type="button" class="btn btn-text text-danger" onclick="agregarItem2(' +
                i +
                ',0)"><strong>Agregar</strong></button></div></td>' +
                "</tr>"
            );
            naux2++;
        }

    }

    // $("#detItem").append("<tr><td></td><td></td><td></td><td><strong>Peso Total</strong></td><td>"+auxvartotalpesobruto+"</td></tr>");
    // $("#detItem").append("<tr><td></td><td></td><td></td><td><strong>Valor Fob Total</strong></td><td>"+auxvaltotal+"</td></tr>");
    $("#dspCantidadCajas").val(auxvarcantidadcajas);
    $("#dspPesoTotalNeto").val(auxvartotalpesoneto);
    $("#dspPesoTotal").val(auxvartotalpesobruto);
    $("#dspFobTotal").val(auxvaltotal);
    $("#pesototal").val(auxvartotalpesobruto);
    $("#totalitems").val(naux1 - 1);
    //  $("#valorfobtotal").val(auxvaltotal);
}

function agregarItem2(i, tipo) {


    $("#modalActDetItem").modal("hide");
    itemArr14[i] = "1";

    dspItem();
    agregarBultoInsctructivoleg(itemArr3[i], i);
    //  dspBulto();
    /* 253445 */

}



function dspItemEliminado() {
    $("#detItemEliminado").empty();
    for (var i = 0; i < opcArr1; i++) {
        if (itemArr14[i] == "1") {
            auxvartotalpesobruto = auxvartotalpesobruto + parseInt(itemArr6[i]);

            auxvaltotal = auxvaltotal + parseInt(itemArr5[i]);

            if (itemArrE[i] == "2") {
                auxclase = 'class="p-3 mb-2 bg-success text-white"';
            } else {
                auxclase = 'class="p-3 mb-2 bg-light text-dark"';
            }

            naux = i + 1;
            $("#detItemEliminado").append(
                "<tr " +
                auxclase +
                " >" +
                "<td>" +
                naux +
                "</td>" +
                "<td>" +
                itemArr1[i] +
                "-" +
                itemArr14[i] +
                "</td>" +
                "<td>" +
                itemArr7[i] +
                "</td>" +
                "<td>" +
                itemArr8[i] +
                "</td>" +
                '<td class="p-0"><div class="d-grid gap-2 d-md-flex justify-content-md-end"><button type="button" class="btn btn-sm btn-danger" onclick="dspDetItem(' +
                i +
                ',0)">Editar</button><button type="button" class="btn btn-sm btn-danger" onclick="quitarCArr(' +
                i +
                ',0)">Eliminar</button></div></td>' +
                "</tr>"
            );
        }
    }
}

/**
 * Actualiza todos los registros relacionados con la legalización
 * Procesa items, bultos, vistos buenos, documentos y otros datos del DUS
 * Función principal para guardar todos los cambios de legalización
 */
function actLegalizado() {

    // console.log("Actualizar Legalizacion");
    //  alert("comienzo a guardar");
    //document.getElementById("loadingScreen").style.display = "block";

    if (!validarParcialidad()) return;

    if (window.isSavingLeg) return;
    window.isSavingLeg = true;

    $("#loadingScreen").show();

    setTimeout(() => {
        numeroDus = 0;

        instructivo = $("#instructivo").val();

        respuesta = eliminarRegistrosItem(instructivo, numeroDus);
        respubultos = regBultos(instructivo, numeroDus);
        respuestavb = actVB(instructivo, numeroDus);
        respuestaDoc = actDoc(instructivo, numeroDus);
        respobs = actItem(numeroDus, instructivo);

        respuestaAnt = actAntecedenteFinancieros(instructivo, numeroDus);

        respuestaContenedor = actContenedor(instructivo, numeroDus);

        respuestatotales = actTotales(instructivo, numeroDus);

        respuestaEncabezado = actEncabezado(instructivo, numeroDus);

        respuestaDYT = actDestinoTransporte(instructivo, numeroDus);

        respuestaConsignatario = actConsignatario(instructivo, numeroDus);


        $("#loadingScreen").hide();
        window.isSavingLeg = false;
        titulo = "Legalizado";
        mensaje = "Ha sido Actualizado Con Exito";
        carga = "base";
        mnsActOk(titulo, mensaje, carga);
        detArchivo();
        console.log("fin actualizar registro");
    }, 500);

    /*


     respuestaEncabezado = actEncabezado(instructivo, numeroDus);

     respuestaExportador = actExportador(instructivo, numeroDus);

     respuestaConsignatario = actConsignatario(instructivo, numeroDus);

     respuestaDYT = actDestinoTransporte(instructivo, numeroDus);




     booking = $("#booking").val();
     nombre = $("#nombrecorto").val();



       */

    // document.getElementById("loadingScreen").style.display = "none";
}

function truncarDecimales(numero, decimales) {
    /**253445*/
    const partes = numero.toString().split(".");
    if (partes.length === 1) return numero;

    const parteEntera = partes[0];
    const parteDecimal = partes[1].substring(0, decimales);

    return parseFloat(parteEntera + "." + parteDecimal);

    /*
    // Verificamos si es un número válido
    if (typeof numero !== 'number' && typeof numero !== 'string') return numero;
    
    // Usamos notación exponencial para mover el punto decimal y evitar
    // problemas de precisión de punto flotante típicos de Math.round(num * 100) / 100
    return Number(Math.round(numero + 'e' + decimales) + 'e-' + decimales);
    */
}

function procesarOtrosgastos() {
    // procesar gastos

    let auxt0 = $("#ValorClausulaVenta").val();
    let auxt = parseFloat(auxt0 || 0).toFixed(2);
    otrosgastosdeducibles = $("#otrosgastosdeducibles").val();
    sumvalor = 0;
    valorliquidoretorno = 0;
    auxvaltotal = 0;

    for (var i = 0; i < opcArr1; i++) {
        if (itemArr14[i] == "1") {
            console.log("otrosgastosdeducibles => " + otrosgastosdeducibles);
            aux = parseFloat(itemArr5[i] || 0).toFixed(2);
            console.log("valor => " + aux + "-" + auxt);
            porcentaje = aux / auxt;

            console.log("porcentaje => " + porcentaje);

            desc = otrosgastosdeducibles * porcentaje;
            console.log("desc => " + desc);
            sumvalor = sumvalor + aux - otrosgastosdeducibles * porcentaje;
            sumvalor = sumvalor.toFixed(2);
            nuevofobus = aux - desc;
            nuevofobus = nuevofobus.toFixed(2);
            console.log("nuevo fobus " + nuevofobus);
            // FOB ITEM

            itemArr5[i] = nuevofobus;

            //VALOR FOB CAJA
            cantidad = itemArr3[i];
            nuevofobcaja = nuevofobus / cantidad;
            nuevofobcaja = nuevofobcaja.toFixed(2);
            itemArr10[i] = nuevofobcaja;

            //FOB UNITARIO
            pesoneto = itemArr0[i];

            fobunitario = nuevofobus / pesoneto;
            // Usar toFixed(6) directamente para redondeo matemático correcto
            fobunitario = fobunitario.toFixed(6);
            itemArr4[i] = fobunitario;

            //   auxvaltotal = auxvaltotal + parseInt(itemArr5[i]);

            auxvaltotal = auxvaltotal + parseFloat(itemArr5[i]);
        }
    }
    //LA MAYO DIJO
    $("#dspFobTotal").val(auxvaltotal);
    $("#valorfobtotal").val(auxvaltotal);
    $("#valorliquidoretorno").val(auxvaltotal);

    //con decimales CIF
    /*
      $("#dspFobTotal").val(sumvalor);
      $("#valorfobtotal").val(sumvalor);
      $("#valorliquidoretorno").val(sumvalor);

     */
    /*

     flete = $("#flete").val();
     flete = parseInt(flete);
     flete = flete.toFixed(2);

     seguro = $("#seguro").val();
     seguro = parseInt(seguro);
     seguro = seguro.toFixed(2);

     sumvalor = parseInt(sumvalor);

     totalcif = flete + seguro + sumvalor;

     $("#totalcif").val(totalcif);
   */

    let flete = parseFloat($("#flete").val()) || 0;
    let seguro = parseFloat($("#seguro").val()) || 0;

    let sumvalor_num = parseFloat(sumvalor) || 0;
    let totalcif = flete + seguro + sumvalor_num;

    $("#totalcif").val(totalcif.toFixed(2));

    $("#segurototal").val(seguro);
    $("#fletetotal").val(flete);
    $("#valorciftotal").val(totalcif);

    auxclausula = $("#ClausulaVentaTransaccion51 option:selected").text();

    if (auxclausula == "FOB" || auxclausula == "CFR" || auxclausula == "OTROS") {
        $("#totalcif").val("0");
        $("#valorciftotal").val("0");
    }

}
function actTotales(instructivo, numeroDus) {
    console.log("Actualizar Totales");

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
        letetotal = "0";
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

function actDocumentos(instructivo, numeroDus) {
    numerodocumeot = $("#numerodocumeot").val();
    fechadocumento = $("#fechadocumento").val();

    matriz = new Array(1);
    matriz[0] = "actDocumento";
    matriz[1] = "numeroDus";
    matriz[2] = numeroDus;
    matriz[3] = "instructivo";
    matriz[4] = instructivo;
    matriz[5] = "numerodocumeot";
    matriz[6] = numerodocumeot;
    matriz[7] = "fechadocumento";
    matriz[8] = fechadocumento;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");

    return respuesta;
}

function actAntecedenteFinancieros(instructivo, numeroDus) {
    console.log("Antecedentes Financieros " + instructivo);
    // antecedentes finiancieros

    dusMoneda = $("#dusMoneda").val();
    ModalidadVenta = $("#ModalidadVenta").val();
    ClausulaVentaTransaccion51 = $("#ClausulaVentaTransaccion51").val();
    CodigoFormaPago = $("#CodigoFormaPago").val();
    ValorClausulaVenta = $("#ValorClausulaVenta").val();
    ComisionesEnElExterior = $("#ComisionesEnElExterior").val();
    otrosgastosdeducibles = $("#otrosgastosdeducibles").val();
    ValorTotalFOB = "0"; // $("#ValorTotalFOB").val();
    fechapago = $("#fechaoperacion").val();
    
    // Validación normativa DUS 202: 50 días máximo
    let tipoOperacion = $("#tipooperacion").val() || $("#CodigoTipoOperacion").val();
    if (tipoOperacion == "202" && fechapago) {
        let maxDays = 50;
        let selectedDate = new Date(fechapago);
        let today = new Date();
        let diffTime = Math.abs(today - selectedDate);
        let diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
        if (diffDays > maxDays) {
            Swal.fire("Atención Normativa", "Para DUS Tipo 202 (Servicios), la Fecha de Operación no debe exceder los 50 días. Aduana podría rechazar el documento por superar el plazo.", "warning");
        }
    }

    valorliquidoretorno = $("#valorliquidoretorno").val();

    totalcif = $("#totalcif").val();

    flete = $("#flete").val();
    seguro = $("#seguro").val();

    regsusp = $("#regsusp").val();

    if (regsusp == "") {
        regsusp = "0";
    }

    otros = $("#otros").val();
    const fechaActual = new Date();

    const dia = fechaActual.getDate();
    const mes = fechaActual.getMonth() + 1; // Los meses comienzan desde 0
    const anio = fechaActual.getFullYear();

    const fechaTexto2 = `${anio}/${mes}/${dia}`;
    respuestaEstado = 0;

    // fechapago = ""; //$("#fechapago").val();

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
    matriz[26] = regsusp;
    matriz[27] = "flete";
    matriz[28] = flete;
    matriz[29] = "seguro";
    matriz[30] = seguro;
    matriz[31] = "totalcif";
    matriz[32] = totalcif;
    matriz[33] = "otros";
    matriz[34] = otros;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");

    return respuesta;
}

function eliminarRegistrosItem(instructivo, numeroDus) {
    // console.log("=> eliminar item / bultos / vb / obs item / Doc");

    matriz = new Array(1);
    matriz[0] = "eliminarItemBultos";
    matriz[1] = "instructivo";
    matriz[2] = instructivo;
    matriz[3] = "numeroDus";
    matriz[4] = numeroDus;

    respuesta = callAjax(matriz, "app/ajax/dus2.ajax.php");
}

function actVB(instructivo, numeroDus) {
    // ACTUALIZAR VISTOS BUENOS

    let largo = itemArr31.length;
    respuestaEstado = 0;

    contadorvb = 0;
    console.log("Actualizando Vistos Buenos " + instructivo);
    const fechaActual = new Date();

    const dia = fechaActual.getDate();
    const mes = fechaActual.getMonth() + 1; // Los meses comienzan desde 0
    const anio = fechaActual.getFullYear();

    const fechaTexto2 = `${anio}/${mes}/${dia}`;
    for (var i = 0; i < largo; i++) {
        secuenciavistobueno = itemArr31[i];
        codigovistobueno = itemArr32[i];
        resolucionvistobueno = itemArr33[i];
        glosavistobueno = itemArr34[i];
        serievistobueno = itemArr35[i];
        fechavistobueno = itemArr36[i];

        contadorvb++;

        if (fechavistobueno == "") {
            fechavistobueno = fechaTexto2;
            console.log("entre a asignar fecha");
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
        matriz[10] = resolucionvistobueno;
        matriz[11] = "glosavistobueno";
        matriz[12] = glosavistobueno;
        matriz[13] = "serievistobueno";
        matriz[14] = serievistobueno;
        matriz[15] = "fechavistobueno";
        matriz[16] = fechavistobueno;
        matriz[17] = "seleccionado";
        matriz[18] = (itemArr37[i] != null) ? itemArr37[i] : 1;
        console.log("=>" + fechavistobueno + "<=");
        respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
    }
}

function actDoc(instructivo, numeroDus) {
    // ACTUALIZAR VISTOS BUENOS

    let largo = itemArr41.length;

    console.log("Actualizando Documentos " + instructivo);
    instructivo = $("#instructivo").val();
    console.log("1 en js");
    for (var i = 0; i < largo; i++) {
        secuencia = itemArr41[i];
        nombrenave = itemArr42[i];
        rutanave = itemArr43[i];
        numerodocumeot = itemArr44[i];
        fechadocumento = itemArr45[i];

        matriz = new Array(1);
        matriz[0] = "crearRegDocLeg";
        matriz[1] = "numeroDus";
        matriz[2] = "0";
        matriz[3] = "instructivo";
        matriz[4] = instructivo;
        matriz[5] = "secuencia";
        matriz[6] = secuencia;
        matriz[7] = "nombrenave";
        matriz[8] = nombrenave;
        matriz[9] = "rutanave";
        matriz[10] = rutanave;
        matriz[11] = "numerodocumeot";
        matriz[12] = numerodocumeot;
        matriz[13] = "fechadocumento";
        matriz[14] = fechadocumento;

        respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");

    }
}

function actContenedor(instructivo, numeroDus) {
    // ACTUALIZAR VISTOS BUENOS

    let largo = itemArr51.length;

    console.log("Actualizando Contenedores " + instructivo);

    for (var i = 0; i < largo; i++) {
        secuencia = itemArr51[i];
        sigla = itemArr52[i];

        matriz = new Array(1);
        matriz[0] = "crearRegContenedor";
        matriz[1] = "numeroDus";
        matriz[2] = numeroDus;
        matriz[3] = "instructivo";
        matriz[4] = instructivo;
        matriz[5] = "secuencia";
        matriz[6] = secuencia;
        matriz[7] = "sigla";
        matriz[8] = sigla;

        respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
    }
}

function actItem(numeroDus, instructivo) {
    // REGISTRAR ITEMS  cajas bruto unodad * cantidad
    console.log("REGISTRAR ITEM");

    let largo = itemArr1.length;
    respuestaEstado = 0;

    cantaux = 0;
    for (var i = 0; i < opcArr1; i++) {
        if (itemArr14[i] == "1") {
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
            leg = itemArr14[i];

            cantaux = cantaux + parseInt(cantidaddemercancias);

            matriz = new Array(1);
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
            matriz[36] = leg;

            respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");

            console.log("llega respuesta de guardar item");
            iditem = respuesta.detalle[0].id;
            console.log(respuesta.detalle[0].id);

            regObsItem(numeroDus, instructivo, i, variedad, iditem);
            console.log("fin item ver");
        }
    }

    $("#auxcant").val(cantaux);
}

function regBultos(instructivo, numeroDus) {
    console.log("REGISTRAR BULTOS");
    for (var i = 0; i < opcArr2; i++) {
        auxsecuencia = i + 1;
        codigobulto51 = itemArr21[i];
        cantidadbultos = itemArr24[i];
        subcontinente = itemArr23[i];

        let cadena = subcontinente;
        let palabras = cadena.split(" ");

        auxcant = $("#auxcant").val();

        //subcontinente =   auxcant + " " + palabras[1] + " " + palabras[2] + " " + palabras[3];
        // alert(itemArr21[i] +"-"+itemArr22[i] +"-"+itemArr23[i] +"-"+ itemArr24[i] +"-"+itemArr25[i] +"-"+ itemArr26[i] +"-"+ itemArr27[i] +"-" + itemArr28[i]);

        nombre = itemArr22[i];
        bultoembalaje = itemArr25[i];
        bultoembalajecod = itemArr26[i];
        bultocantidad = itemArr27[i];
        bultodsc = itemArr28[i];

        nombre = itemArr22[i];
        bultoembalaje = itemArr25[i];
        bultoembalajecod = itemArr26[i];
        bultocantidad = itemArr27[i];
        bultodsc = itemArr28[i];
        bultocantidad = $("#dspCantidadCajas").val();
        subcontinente =
            bultocantidad + " " + bultoembalaje + " (" + bultoembalajecod + ")";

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
    }

    return "ok";
}

function regObsItem(numeroDus, instructivo, i, variedad, iditem) {
    console.log("Comienzo a Registrar Obs Item");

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

function obtAcuerdoComercial() {
    dusPaisDestino = $("#dusPaisDestino").val();

    matriz = new Array(1);
    matriz[0] = "obtacuerdoscomercialespais";
    matriz[1] = "id";
    matriz[2] = dusPaisDestino;

    respuesta = callAjax(matriz, "app/ajax/acuerdoscomerciales.ajax.php");


    if (respuesta["status"] == "404") {
        return "  ;SIN ACUERDO";
    } else {
        return (
            respuesta["detalle"][0].codigo + ";" + respuesta["detalle"][0].sigla
        );
    }
}

/**
 * Actualiza los campos de observación de un ítem según la opción seleccionada.
 * Aplica reglas de negocio para autocompletar glosa y valor dependiendo del código de observación.
 *
 * @param {string|number} ops - Índice de la observación a actualizar (1, 2 o 3).
 */
function actObsItem(ops) {
    $("#obs1Mod").removeClass("is-valid");
    $("#obs1Mod").removeClass("is-invalid");
    $("#obs2Mod").removeClass("is-valid");
    $("#obs2Mod").removeClass("is-invalid");
    $("#obs3Mod").removeClass("is-valid");
    $("#obs3Mod").removeClass("is-invalid");

    if (ops == "1") {
        obs1Mod = $("#obs1Mod").val();
        obs2Mod = $("#obs2Mod").val();
        obs3Mod = $("#obs3Mod").val();

        let base1 = (obs1Mod && obs1Mod.startsWith("95-")) ? "95" : obs1Mod;
        let base2 = (obs2Mod && obs2Mod.startsWith("95-")) ? "95" : obs2Mod;
        let base3 = (obs3Mod && obs3Mod.startsWith("95-")) ? "95" : obs3Mod;

        if (base1 !== "0" && (base1 == base2 || base1 == base3)) {
            validar_select("0", "2", "obs1Mod");
            $("#obs1Mod").val(0);
            $("#valor1Mod").val(" ");
            $("#glosa1Mod").val(" ");
            return;
        }
        {
            validar_select("1", "2", "obs1Mod");
        }

        if (obs1Mod == "0") {
            $("#valor1Mod").val("");
            $("#glosa1Mod").val("");
        }
        if (obs1Mod == "61") {
            aux1 = $("#booking").val();
            $("#valor1Mod").val("");
            $("#glosa1Mod").val(aux1);
        }
        if (obs1Mod == "64") {
            $("#valor1Mod").val(" ");
            $("#glosa1Mod").val("VARIACION P/U");
        }
        if (obs1Mod == "68") {
            acuerdo = obtAcuerdoComercial();

            let miString = acuerdo;
            let partes = miString.split(";");

            $("#valor1Mod").val(partes[0]);
            $("#glosa1Mod").val(partes[1]);
        }

        if (obs1Mod == "72") {
            aux1 = $("#fobunitariMod").val();

            $("#valor1Mod").val(aux1);
            $("#glosa1Mod").val("PRECIO PROMEDIO");
        }
        if (obs1Mod == "99") {
            aux1 = $("#cantidadcajasMod").val();

            let numero_str = aux1.toString().padStart(10, "0");
            $("#valor1Mod").val(numero_str);
            let nombreEmbalaje = (typeof itemArr25 !== 'undefined' && itemArr25.length > 0 && itemArr25[0]) ? itemArr25[0].toUpperCase() : "EMBALAJE";
            $("#glosa1Mod").val(nombreEmbalaje);
        }
        if (obs1Mod == "95-CR") {
            $("#valor1Mod").val("CR");
            $("#glosa1Mod").val("REPARACION");
        }
        if (obs1Mod == "95-CP") {
            $("#valor1Mod").val("CP");
            $("#glosa1Mod").val("PROCESAMIENTO");
        }
    }

    if (ops == "2") {
        obs1Mod = $("#obs1Mod").val();
        obs2Mod = $("#obs2Mod").val();
        obs3Mod = $("#obs3Mod").val();

        let base1 = (obs1Mod && obs1Mod.startsWith("95-")) ? "95" : obs1Mod;
        let base2 = (obs2Mod && obs2Mod.startsWith("95-")) ? "95" : obs2Mod;
        let base3 = (obs3Mod && obs3Mod.startsWith("95-")) ? "95" : obs3Mod;

        if (base2 !== "0" && (base2 == base1 || base2 == base3)) {
            validar_select("0", "2", "obs2Mod");
            $("#obs2Mod").val(0);
            $("#valor2Mod").val(" ");
            $("#glosa2Mod").val(" ");
            return;
        }
        {
            validar_select("1", "2", "obs2Mod");
        }

        if (obs2Mod == "0") {
            $("#valor2Mod").val("");
            $("#glosa2Mod").val("");
        }
        if (obs2Mod == "61") {
            aux1 = $("#booking").val();
            $("#valor2Mod").val("");
            $("#glosa2Mod").val(aux1);
        }
        if (obs2Mod == "64") {
            $("#valor2Mod").val(" ");
            $("#glosa2Mod").val("VARIACION P/U");
        }
        if (obs2Mod == "68") {
            acuerdo = obtAcuerdoComercial();

            let miString = acuerdo;
            let partes = miString.split(";");

            $("#valor2Mod").val(partes[0]);
            $("#glosa2Mod").val(partes[1]);
        }

        if (obs2Mod == "72") {
            aux1 = $("#fobunitariMod").val();

            $("#valor2Mod").val(aux1);
            $("#glosa2Mod").val("PRECIO PROMEDIO");
        }
        if (obs2Mod == "99") {
            aux1 = $("#cantidadcajasMod").val();

            let numero_str = aux1.toString().padStart(10, "0");
            $("#valor2Mod").val(numero_str);
            let nombreEmbalaje = (typeof itemArr25 !== 'undefined' && itemArr25.length > 0 && itemArr25[0]) ? itemArr25[0].toUpperCase() : "CAJAS";
            $("#glosa2Mod").val(nombreEmbalaje);
        }
        if (obs2Mod == "95-CR") {
            $("#valor2Mod").val("CR");
            $("#glosa2Mod").val("REPARACION");
        }
        if (obs2Mod == "95-CP") {
            $("#valor2Mod").val("CP");
            $("#glosa2Mod").val("PROCESAMIENTO");
        }
    }

    if (ops == "3") {
        obs1Mod = $("#obs1Mod").val();
        obs2Mod = $("#obs2Mod").val();
        obs3Mod = $("#obs3Mod").val();

        let base1 = (obs1Mod && obs1Mod.startsWith("95-")) ? "95" : obs1Mod;
        let base2 = (obs2Mod && obs2Mod.startsWith("95-")) ? "95" : obs2Mod;
        let base3 = (obs3Mod && obs3Mod.startsWith("95-")) ? "95" : obs3Mod;

        if (base3 !== "0" && (base3 == base1 || base3 == base2)) {
            validar_select("0", "2", "obs3Mod");
            $("#obs3Mod").val(0);
            $("#valor3Mod").val(" ");
            $("#glosa3Mod").val(" ");
            return;
        } else {
            validar_select("1", "2", "obs3Mod");
        }

        if (obs3Mod == "0") {
            $("#valor3Mod").val("");
            $("#glosa3Mod").val("");
        }
        if (obs3Mod == "61") {
            aux1 = $("#booking").val();
            $("#valor3Mod").val("");
            $("#glosa3Mod").val(aux1);
        }
        if (obs3Mod == "64") {
            $("#valor3Mod").val(" ");
            $("#glosa3Mod").val("VARIACION P/U");
        }
        if (obs3Mod == "68") {
            acuerdo = obtAcuerdoComercial();

            let miString = acuerdo;
            let partes = miString.split(";");

            $("#valor3Mod").val(partes[0]);
            $("#glosa3Mod").val(partes[1]);
        }

        if (obs3Mod == "72") {
            aux1 = $("#fobunitariMod").val();

            $("#valor3Mod").val(aux1);
            $("#glosa3Mod").val("PRECIO PROMEDIO");
        }
        if (obs3Mod == "99") {
            aux1 = $("#cantidadcajasMod").val();

            let numero_str = aux1.toString().padStart(10, "0");
            $("#valor3Mod").val(numero_str);
            let nombreEmbalaje = (typeof itemArr25 !== 'undefined' && itemArr25.length > 0 && itemArr25[0]) ? itemArr25[0].toUpperCase() : "CAJAS";
            $("#glosa3Mod").val(nombreEmbalaje);
        }
        if (obs3Mod == "95-CR") {
            $("#valor3Mod").val("CR");
            $("#glosa3Mod").val("REPARACION");
        }
        if (obs3Mod == "95-CP") {
            $("#valor3Mod").val("CP");
            $("#glosa3Mod").val("PROCESAMIENTO");
        }
    }
}

function quitarCArr(codigo, opc) {
    if (opc == 0) {
        for (var i = 0; i < opcArr1; i++) {
            if (i == codigo) {
                itemArr14[i] = "2";
                actualizarBultos(itemArr13[i], itemArr3[i]);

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
                itemArr37.splice(i, 1);

                opcArr3--;
                dspVB();
            }
        }
    }
    //DOC
    if (opc == 4) {
        for (var i = 0; i < opcArr4; i++) {
            if (i == codigo) {
                itemArr41.splice(i, 1);
                itemArr42.splice(i, 1);
                itemArr43.splice(i, 1);
                itemArr44.splice(i, 1);
                itemArr45.splice(i, 1);
                opcArr4--;
                dspDoc();
            }
        }
    }
    if (opc == 5) {
        for (var i = 0; i < opcArr5; i++) {
            if (i == codigo) {
                itemArr51.splice(i, 1);
                itemArr52.splice(i, 1);

                opcArr5--;
                dspContenedor();
            }
        }
    }
}

function dspDetItem(i, tipo) {



    $("#auxiditem").val(i);
    $("#obs1Mod").removeClass("is-valid");
    $("#obs1Mod").removeClass("is-invalid");
    $("#obs2Mod").removeClass("is-valid");
    $("#obs2Mod").removeClass("is-invalid");
    $("#obs3Mod").removeClass("is-valid");
    $("#obs3Mod").removeClass("is-invalid");
    $("#modalActDetItem").modal("show");

    $("#codigoudmMod").val(itemArr2[i]);
    $("#dusBultoitem").val(itemArr13[i]);

    $("#kilonetoMod").val(itemArr11[i]);
    $("#kilobrutoMod").val(itemArr12[i]);
    $("#cantidadcajasMod").val(itemArr3[i]);
    $("#codigoespecieMod").val(itemArr7[i]);

    $("#pesonetoMod").val(itemArr0[i]);
    $("#pesobrutoMod").val(itemArr6[i]);
    $("#fobusMod").val(itemArr5[i]);
    $("#fobunitariMod").val(itemArr4[i]);
    $("#fobcajaMod").val(itemArr10[i]);
    $("#codigoarancelMod").val(itemArr1[i]);
    $("#codigoespecieMod").val(itemArr7[i]);
    $("#codigovariedadMod").val(itemArr8[i]);
    $("#detobsMod").val(itemArr9[i]);

    // Asegurar que las opciones 95 existan antes de asignar el valor en el modal
    let auxtipooperacionMod = ($("#CodigoTipoOperacion").val() || "").trim();
    if (auxtipooperacionMod == "220") {
        $("#obs1Mod, #obs2Mod, #obs3Mod").each(function () {
            if ($(this).find("option[value='95-CR']").length === 0) {
                $(this).append('<option value="95-CR">95 (CR)</option>');
                $(this).append('<option value="95-CP">95 (CP)</option>');
            }
        });
    }

    let o1 = itemObs1[i] ? (itemObs1[i] + "").trim() : "";
    let g1 = (itemGlosa1[i] || "").trim();

    if (auxtipooperacionMod == "202") {
        $("#obs1Mod, #obs2Mod, #obs3Mod").each(function () {
            if ($(this).find("option[value='82']").length === 0) {
                $(this).append('<option value="82">82</option>');
            }
        });
        if (o1 == "") {
            o1 = "82";
            g1 = "SERVICIO SIN SOPORTE MATERIAL";
        }
    }

    if (o1 == "95") {
        let v1 = (itemVal1[i] || "").trim();
        o1 = "95-" + v1;
    }
    $("#obs1Mod").val(o1).trigger('change');
    $("#valor1Mod").val(itemVal1[i]);
    $("#glosa1Mod").val(g1);

    let o2 = itemObs2[i] ? (itemObs2[i] + "").trim() : "";
    if (o2 == "95") {
        let v2 = (itemVal2[i] || "").trim();
        o2 = "95-" + v2;
    }
    $("#obs2Mod").val(o2).trigger('change');
    $("#valor2Mod").val(itemVal2[i]);
    $("#glosa2Mod").val(itemGlosa2[i]);

    let o3 = itemObs3[i] ? (itemObs3[i] + "").trim() : "";
    if (o3 == "95") {
        let v3 = (itemVal3[i] || "").trim();
        o3 = "95-" + v3;
    }
    $("#obs3Mod").val(o3).trigger('change');
    $("#valor3Mod").val(itemVal3[i]);
    $("#glosa3Mod").val(itemGlosa3[i]);

    /* MOD SELECCION VARIEDAD CLIENTE */
    RutExportador = $("#RutExportador").val();
    //   alert("codigo especie => " + itemArr8[i]  +"-"+ RutExportador);
    RutExportador = RutExportador.split("-")[0];
    // Buscar el ID correcto de la especie en el select principal
    var nombreEspecieBuscar = itemArr7[i];
    var idEspecieCorrecto = itemArr1[i]; // valor por defecto
    $("#codigoespecie option").each(function () {
        if ($(this).text().trim() === nombreEspecieBuscar.trim()) {
            idEspecieCorrecto = $(this).attr("data-id");
        }
    });

    console.log("Nombre especie a buscar:", nombreEspecieBuscar);
    console.log("ID Especie Correcto encontrado:", idEspecieCorrecto);

    var datos = new FormData();
    datos.append("obtvaridadselectclienteLEG", "ok");
    datos.append("rut", RutExportador);
    datos.append("especie", idEspecieCorrecto);

    $.ajax({
        url: "app/ajax/variedades.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "html",
        success: function (respuesta) {
            $("#variedadselMod").empty();
            $("#variedadselMod").append(respuesta);
            $('#variedadselMod option:contains(' + itemArr8[i] + ')').prop('selected', true);
        }
    });
}

function actCodVariedadlega() {

    codigo = $("#variedadselMod").val();
    $("#codigoarancelMod").val(codigo);
}

function grabaraactitem() {

    generarDescriptorLegMod();

    auxiditem = $("#auxiditem").val();

    detobsmodal = $("#detobsmodalMod").val();

    itemArr11[auxiditem] = $("#kilonetoMod").val();
    itemArr12[auxiditem] = $("#kilobrutoMod").val();
    itemArr3[auxiditem] = $("#cantidadcajasMod").val();
    itemArr7[auxiditem] = $("#codigoespecieMod").val();

    itemArr0[auxiditem] = $("#pesonetoMod").val();
    itemArr6[auxiditem] = $("#pesobrutoMod").val();
    itemArr5[auxiditem] = $("#fobusMod").val();
    itemArr4[auxiditem] = $("#fobunitariMod").val();
    itemArr10[auxiditem] = $("#fobcajaMod").val();
    //MODIFICACION ACTUALIZACION DE VARIEDAD EN ITEM LEGALIZACION
    itemArr1[auxiditem] = $("#codigoarancelMod").val();
    itemArr2[auxiditem] = $("#codigoudmMod").val();
    itemArr8[auxiditem] = $('#variedadselMod option:selected').text(); //$("#variedadselMod").val();

    itemArr9[auxiditem] = $("#detobsMod").val();

    let o1 = $("#obs1Mod").val();
    if (o1 && o1.startsWith("95-")) o1 = "95";
    itemObs1[auxiditem] = o1;
    itemVal1[auxiditem] = $("#valor1Mod").val();
    itemGlosa1[auxiditem] = $("#glosa1Mod").val();

    let o2 = $("#obs2Mod").val();
    if (o2 && o2.startsWith("95-")) o2 = "95";
    itemObs2[auxiditem] = o2;
    itemVal2[auxiditem] = $("#valor2Mod").val();
    itemGlosa2[auxiditem] = $("#glosa2Mod").val();

    let o3 = $("#obs3Mod").val();
    if (o3 && o3.startsWith("95-")) o3 = "95";
    itemObs3[auxiditem] = o3;
    itemVal3[auxiditem] = $("#valor3Mod").val();
    itemGlosa3[auxiditem] = $("#glosa3Mod").val();


    $("#modalActDetItem").modal("hide");



}

function actCantMercaLega() {
    cantidad = $("#cantidadcajasMod").val();
    kiloneto = $("#kilonetoMod").val();

    kilobruto = $("#kilobrutoMod").val();

    cantmerca = cantidad * kiloneto;

    $("#cantidadmercanciasMod").val(cantmerca);

    cantmerca2 = cantidad * kilobruto;

    cantmerca2 = Number(cantmerca2.toFixed(2));

    $("#pesobrutoMod").val(cantmerca2);

    fob = $("#fobusMod").val();

    fobunitario = fob / cantmerca;

    fobunitario = Number(fobunitario.toFixed(6));

    $("#fobunitarioMod").val(fobunitario);
}

function actCodEspecie() {
    codigo = $("#codigoespecie").val();
    var idEspecie = $("#codigoespecie option:selected").attr("data-id");

    // verificar  especies
    var datos = new FormData();
    datos.append("obtenerVariedadesEspecie", "ok");
    datos.append("codigo", idEspecie);
    $.ajax({
        url: "ajax/variedad.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            contador = 1;
            $("#codigovariedad").empty();
            $("#codigovariedad").append(
                '<option value="0">Seleccione</option>'
            );
            $("#codigovariedad").append('<option value="00">Todas</option>');
            for (var i in respuesta) {
                contador++;
                $("#codigovariedad").append(
                    '<option value="' +
                    respuesta[i].arancel +
                    '">' +
                    respuesta[i].descripcion +
                    "</option>"
                );
            }

            if (contador == 1) {
                $("#codigoarancel").val(codigo);
            } else {
                $("#codigoarancel").val("");
            }
        },
    });
}

function actCodVariedad() {
    codigo = $("#codigovariedad").val();
    $("#codigoarancel").val(codigo);
}

function actCantMerca() {
    cantidad = $("#cantidadcajas").val();
    kiloneto = $("#kiloneto").val();

    kilobruto = $("#kilobruto").val();

    cantmerca = cantidad * kiloneto;
    cantmerca = Number(cantmerca.toFixed(4));

    $("#cantidadmercancias").val(cantmerca);

    cantmerca2 = cantidad * kilobruto;

    cantmerca2 = Number(cantmerca2.toFixed(2));

    $("#pesobruto").val(cantmerca2);

    fob = $("#fobus").val();

    fobunitario = fob / cantmerca;

    fobunitario = Number(fobunitario.toFixed(6));

    $("#fobunitario").val(fobunitario);
}

function actotrosgastos() {
    console.log("act otros gastos");

    let seguro = parseFloat($("#seguro").val()) || 0;
    let flete = parseFloat($("#flete").val()) || 0;
    let internacion = parseFloat($("#otros").val()) || 0;

    let resultado = (seguro + flete + internacion).toFixed(2);
    $("#otrosgastosdeducibles").val(resultado);

    actvalfob();
}

function actvalfob() {
    // Cálculo del Valor Líquido / FOB: Valor Cláusula - Gastos Deducibles - Comisiones
    let OtrosGastosDeducibles = parseFloat($("#otrosgastosdeducibles").val()) || 0;
    let ValorClausulaVenta = parseFloat($("#ValorClausulaVenta").val()) || 0;
    let ComisionesEnElExterior = parseFloat($("#ComisionesEnElExterior").val()) || 0;

    let fob = ValorClausulaVenta - OtrosGastosDeducibles - ComisionesEnElExterior;

    $("#valorliquidoretorno").val(fob.toFixed(2));
    $("#ValorTotalFOB").val(fob.toFixed(2));

    // Sincronización del Total CIF para cláusulas CIF y DDP
    let auxclausula = $("#ClausulaVentaTransaccion51 option:selected").text();
    if (auxclausula === "CIF" || auxclausula === "DDP") {
        let flete = parseFloat($("#flete").val()) || 0;
        let seguro = parseFloat($("#seguro").val()) || 0;
        let totalcif = fob + flete + seguro;
        $("#totalcif").val(totalcif.toFixed(2));
        $("#valorciftotal").val(totalcif.toFixed(2));
    } else {
        $("#totalcif").val("0");
        $("#valorciftotal").val("0");
    }
}

function actValFobItemDet() {
    cantidad = $("#cantidadcajas").val();
    fobcaja = $("#fobcaja").val();

    fob = cantidad * fobcaja;

    fob2 = Number(fob.toFixed(2));

    $("#fobus").val(fob2);

    actCantMerca();
}

function generarDescriptor() {
    baseaux = "SIN-CODIGO      ; ";

    especie = $("#codigoespecie option:selected").html();

    variedad = $("#codigovariedad option:selected").html();

    nombrecorto = $("#nombrecorto").val();

    embalaje = $("#dusBultoitem :selected").text().trim();
    embalajecod = $("#dusBultoitem :selected").attr("value2");

    cantidad = $("#cantidadcajas").val();

    kiloneto = $("#kiloneto").val();

    baseaux = baseaux + especie + "; " + nombrecorto + "-F; " + variedad + "; " + cantidad + " " + embalaje + "; " + kiloneto + " KN";

    base2aux = cantidad + " " + embalaje + "(" + embalajecod + ")";
    $("#descriptor").val(baseaux);
    $("#subcontinente").val(base2aux);
}

function agregarItemLegalizacion() {
    console.log("agregar item ");

    codigoareancel = $("#codigoarancel").val();
    especie = $("#codigoespecie option:selected").html();
    variedad = $("#codigovariedad option:selected").html();
    codvariedad = $("#codigovariedad").val();
    codigoareanceldb = $("#codigoareanceldb").val();

    kilobruto = $("#kilobruto").val();
    kiloneto = $("#kiloneto").val();

    cantidadmercancias = $("#cantidadcajas").val();

    fobus = $("#fobus").val();
    fobunitario = $("#fobunitario").val();

    fobcaja = $("#fobcaja").val();

    pesoneto = $("#cantidadmercancias").val();
    pesobruto = $("#pesobruto").val();

    descriptor = $("#descriptor").val();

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
    if (respuestaValidacion != "ok") {
        respuestaEstado++;
    }

    respuestaValidacion = validar_espacio(obs2, "obs2", "obs2");
    if (respuestaValidacion != "ok") {
        respuestaEstado++;
    }

    respuestaValidacion = validar_espacio(obs3, "obs3", "obs3");
    if (respuestaValidacion != "ok") {
        respuestaEstado++;
    }

    respuestaValidacion = validar_espacio(valor1, "valor1", "valor1");
    if (respuestaValidacion != "ok") {
        respuestaEstado++;
    }

    respuestaValidacion = validar_espacio(valor2, "valor2", "valor2");
    if (respuestaValidacion != "ok") {
        respuestaEstado++;
    }

    respuestaValidacion = validar_espacio(valor3, "valor3", "valor3");
    if (respuestaValidacion != "ok") {
        respuestaEstado++;
    }

    respuestaValidacion = validar_espacio(glosa1, "glosa1", "glosa1");
    if (respuestaValidacion != "ok") {
        respuestaEstado++;
    }

    respuestaValidacion = validar_espacio(glosa2, "glosa2", "glosa2");
    if (respuestaValidacion != "ok") {
        respuestaEstado++;
    }

    respuestaValidacion = validar_espacio(glosa3, "glosa3", "glosa3");
    if (respuestaValidacion != "ok") {
        respuestaEstado++;
    }

    // if (respuestaEstado  > 0){ return respuestaEstado;   }

    descriptor = $("#descriptor").val();

    if (codvariedad == "00") {
        codigo = $("#codigoespecie").val();

        // verificar  especies
        var datos = new FormData();
        datos.append("obtenerVariedadesEspecie", "ok");
        datos.append("codigo", codigo);
        $.ajax({
            async: false,
            url: "ajax/variedad.ajax.php",
            method: "POST",
            data: datos,
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function (respuesta) {
                for (var i in respuesta) {
                    itemArr1[opcArr1] = respuesta[i].arancel;
                    itemArr2[opcArr1] = codigoareanceldb;
                    itemArr3[opcArr1] = cantidadmercancias;
                    itemArr4[opcArr1] = fobunitario;
                    itemArr5[opcArr1] = fobus;
                    itemArr0[opcArr1] = pesoneto;
                    itemArr6[opcArr1] = pesobruto;
                    itemArr7[opcArr1] = especie;
                    itemArr8[opcArr1] = respuesta[i].descripcion;
                    itemArr9[opcArr1] = descriptor;
                    itemArr10[opcArr1] = fobcaja; //fob caja
                    itemArr11[opcArr1] = kiloneto; //kilobruto
                    itemArr12[opcArr1] = kilobruto; //kilobruto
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

                    itemDescriptor[opcArr1] = descriptor;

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

        itemDescriptor[opcArr1] = descriptor;
        opcArr1++;
    }

    dspItem();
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
            validar_error(
                "Error",
                "Observacion ya ha sido ingresada.",
                "Error2"
            );

            $("#obs1").val(0);
            $("#valor1").val(" ");
            $("#glosa1").val(" ");
            return;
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
            let nombreEmbalaje = (typeof itemArr25 !== 'undefined' && itemArr25.length > 0 && itemArr25[0]) ? itemArr25[0].toUpperCase() : "CAJAS";
            $("#glosa1").val(nombreEmbalaje);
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
            validar_error(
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
            let nombreEmbalaje = (typeof itemArr25 !== 'undefined' && itemArr25.length > 0 && itemArr25[0]) ? itemArr25[0].toUpperCase() : "CAJAS";
            $("#glosa2").val(nombreEmbalaje);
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
            validar_error(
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
            let nombreEmbalaje = (typeof itemArr25 !== 'undefined' && itemArr25.length > 0 && itemArr25[0]) ? itemArr25[0].toUpperCase() : "EMBALAJE";
            $("#glosa3").val(nombreEmbalaje);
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
function agregarVB() {
    maxsecuencia = 1;
    for (let i = 0; i < opcArr3; i++) {
        if (parseInt(itemArr31[i]) <= maxsecuencia) {
            maxsecuencia = maxsecuencia + 1;
        }
    }

    secuencia = maxsecuencia;
    vistobueno = $("#vistobueno").val();
    codigo = $("#codigovistobueno").val();
    resolucion = $("#resolucionvistobueno").val();
    glosa = $("#glosavistobueno").val();
    serie = $("#serievistobueno").val();
    fecha = $("#fechavistobueno").val();

    let auxValidacion = "";
    auxValidacion =
        auxValidacion + validar_select(vistobueno, "vistobueno", "vistobueno");
    if (auxValidacion != "") {
        return;
    }

    itemArr31[opcArr3] = secuencia;
    itemArr32[opcArr3] = codigo;
    itemArr33[opcArr3] = resolucion;
    itemArr34[opcArr3] = glosa;
    itemArr35[opcArr3] = serie;
    itemArr36[opcArr3] = fecha;
    itemArr37[opcArr3] = 1; // Default to selected

    opcArr3++;

    dspVB();
}

function agregarContenedor() {
    itemArr51[opcArr5] = opcArr5 + 1;
    itemArr52[opcArr5] = ""; // Start with an empty string for inline editing
    opcArr5++;
    dspContenedor();
}

function agregarBultoInsctructivo() {

    console.log("en agregar bulto leg");
    embalaje = $("#bultoembalaje").val() || $("#dusBultoitem :selected").text().trim();
    embalajecod = $("#bultocodembalaje").val() || $("#dusBultoitem :selected").attr("value");

    // cantidad    = $("#bultocantidad").val();

    //VALIDAR QUE  NO EXISTE  EMBALAJE.. SI EXISTE  SUMAR A BULTOCANTIDAD
    auxvarcantidadbultos = 0;
    swexiste = 0;
    for (var i = 0; i < opcArr2; i++) {
        alert(itemArr9[i]);
        if (itemArr26[i] == embalajecod) {
            itemArr27[i] = parseInt(itemArr27[i]) + parseInt(cantidad);

            itemArr23[i] = itemArr27[i] + " " + itemArr25[i] + "(" + itemArr26[i] + ")";
            swexiste = 1;
        }
    }

    if (swexiste == 0) {
        subcontinente = cantidad + " " + embalaje + "(" + embalajecod + ")";
        codigobulto = "0";
        cantidadbultos = "0";
        nombrebulto = " ";

        itemArr21[opcArr2] = codigobulto;
        itemArr22[opcArr2] = cantidadbultos;
        itemArr23[opcArr2] = subcontinente;
        itemArr24[opcArr2] = nombrebulto;
        itemArr25[opcArr2] = embalaje;
        itemArr26[opcArr2] = embalajecod;
        itemArr27[opcArr2] = cantidad;

        opcArr2++;
    }

    dspBulto();
}

function agregarBultoInsctructivoleg(cantidad, indice) {


    console.log("en agregar bulto leg");
    embalaje = $("#bultoembalaje").val() || $("#dusBultoitem :selected").text().trim();
    embalajecod = $("#bultocodembalaje").val() || $("#dusBultoitem :selected").attr("value");

    //VALIDAR QUE  NO EXISTE  EMBALAJE.. SI EXISTE  SUMAR A BULTOCANTIDAD
    auxvarcantidadbultos = 0;
    swexiste = 0;
    //  alert("cantidad en arreglo es " + opcArr2);
    for (var i = 0; i < opcArr1; i++) {

        // alert(itemArr9[i]);
        cadenaEntrada = itemArr9[i];

        const partes = cadenaEntrada.split(';');

        const segmentoObjetivo = partes[4].trim();

        const regex = /^(\d+)\s+(.+?)\s*\((.+)\)$/;

        const coincidencias = segmentoObjetivo.match(regex);

        if (coincidencias) {

            const numeroInicial = coincidencias[1];
            const textoMedio = coincidencias[2];
            const valorParentesis = coincidencias[3];

            embalaje = textoMedio;
            embalajecod = valorParentesis;

            //   alert(embalaje +" "+ embalajecod);
        }
        swexiste = 0;
        for (var ii = 0; ii < opcArr2; ii++) {
            if (itemArr26[ii] == embalajecod) {
                //  alert("no agrego " + itemArr26[ii] +"-" + embalajecod );  
                swexiste = 1;
            }

        }
        if (swexiste == 0) {

            subcontinente = cantidad + " " + embalaje + "(" + embalajecod + ")";
            codigobulto = "0";
            cantidadbultos = "0";
            nombrebulto = " ";

            itemArr21[opcArr2] = codigobulto;
            itemArr22[opcArr2] = cantidadbultos;
            itemArr23[opcArr2] = subcontinente;
            itemArr24[opcArr2] = nombrebulto;
            itemArr25[opcArr2] = embalaje;
            itemArr26[opcArr2] = embalajecod;
            itemArr27[opcArr2] = cantidad;

            opcArr2++;
        }

        dspBulto();

        /*
         alert(itemArr26[i] +"-"+ embalajecod+"-");
         if (itemArr26[i] == embalajecod) {
            itemArr27[i] = parseInt(itemArr27[i]) + parseInt(cantidad);

            itemArr23[i] = itemArr27[i] + " " + itemArr25[i] + "(" + itemArr26[i] + ")";
            swexiste = 1;
         }
            */
    }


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

function actEncabezado(instructivo, numeroDus) {
    console.log("Actualizando Encabezado " + instructivo);

    dustipoespecie = $("#dustipoespecie").val();
    dusbroker = $("#dusbroker").val() || $("#auxbroken").val() || "";

    TipoEnvio = $("#TipoEnvio").val();
    CodigoOficinaAduana = $("#CodigoOficinaAduana").val();
    CodigoTipoOperacion = $("#tipooperacion").val();
    numerointernodepacho = $("#numerointernodepacho").val();
    numeroparcial = $("#numeroparcial").val();
    totalparcial = $("#totalparcial").val();
    IndicaDocumentoParcialDus = $("#IndicaDocumentoParcialDus").val() == 1 ? "SI" : "NO";
    porcentaje = $("#porcentaje").val();
    CodigoDespachador = $("#CodigoDespachador").val();
    sps = $("#sps").val();
    // status_proceso = $("#status_proceso").val();

    status_proceso = "3";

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

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
}

function actDestinoTransporte(instructivo, numeroDus) {
    //DESTINO Y TRANSPORTE

    console.log("Actualizando Destino y Transporte " + instructivo);

    dusPuerto = $("#dusPuerto").val();
    dusRegion = $("#RegionOrigen").val();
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
    GlosaPuertoEmbarque51 = GlosaPuertoEmbarque51.slice(0, 20);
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
        },
    });
}

function recDusEmiCompaniaTrans() {
    auxrut = $("#EmisorDocumentoTransporte option:selected").attr("rut");

    $("#RUTEmisorDocumentoTransporte").val(auxrut);
}

function dsplistaatributos() {
    obs1 = $("#detobsMod").val();
    obs2 = $("#detobsMod").val();
    obs3 = $("#detobsMod").val();
    obs4 = $("#detobsMod").val();
    obs5 = $("#detobsMod").val();
    obs6 = $("#detobsMod").val();

    $("#detobsMod1").val(obs1.substring(0, 70));
    $("#detobsMod2").val(obs2.substring(70, 70));
    $("#detobsMod3").val(obs3.substring(140, 70));
    $("#detobsMod4").val(obs4.substring(210, 70));
    $("#detobsMod5").val(obs5.substring(280, 70));
    $("#detobsMod6").val(obs6.substring(340, 70));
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
function recDusPuertoDestino() {

    puerto = $("#dusPuertoDestino").val();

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

function recDusRegion() {
    let region = $("#dusRegion").val();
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
            if (respuesta && respuesta.detalle && respuesta.detalle.length > 0) {
                $("#RegionOrigen").val(respuesta["detalle"][0].codigo);
            }
        },
    });
}
