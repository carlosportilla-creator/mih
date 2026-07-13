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
var itemArr14 = new Array();
var itemArr15 = new Array();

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

var itemArr41 = new Array();
var itemArr42 = new Array();
var itemArr43 = new Array();
var itemArr44 = new Array();
var itemArr45 = new Array();

var itemArr51 = new Array();
var itemArr52 = new Array();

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
    if (opc === "8") {
        actTotalesCal();
    }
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

    // Si tiene permiso de leer
    if (auxDspLeer == "1") {
        // Si también tiene permiso de actualizar, mostrar botón de editar
        if (auxDspActualizar == "1") {
            detDepActualizar =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActLegalizacion(' +
                id +
                ')"><i data-feather="edit"></i></button>';
        } else {
            // Solo tiene permiso de leer, mostrar botón de ver
            detDepLeer =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerLegalizacion(' +
                id +
                ')"><i data-feather="clipboard"></i></button>';
        }
    }

    // Si tiene permiso de eliminar
    if (auxDspBorrar == "1") {
        detDepBorrar =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliLegalizacion(' +
            id +
            ')"><i data-feather="trash-2"></i></button>';
    }

    return detDepLeer + detDepActualizar;
}

/**
 * Carga y muestra los datos de legalización en la tabla DataTable
 * Obtiene los datos desde la API y los procesa para mostrar en la interfaz
 * Ordena por ID descendente y proximidad al vencimiento (días transcurridos)
 */
function cargaLegalizacion() {
    let tabladsp = initDataTable("#tablaDetalle");
    matriz = new Array(1);
    matriz[0] = "obtLegalizaciones";

    respuesta = callAjax(matriz, "app/ajax/legalizacion.ajax.php");
    console.log(respuesta);
    if (respuesta.total_registros == "0") {
        return;
    }

    let claves = Object.keys(respuesta);

    // Ordenar por ID descendente y proximidad al vencimiento
    claves.sort((a, b) => {
        // Primero por ID descendente
        const idA = parseInt(respuesta[a].id);
        const idB = parseInt(respuesta[b].id);

        if (idA !== idB) {
            return idB - idA; // ID descendente
        }

        // Si los IDs son iguales, ordenar por proximidad al vencimiento
        const diasTranscurridosA = calcularDiasTranscurridos(
            respuesta[a].aduanafecha
        );
        const diasTranscurridosB = calcularDiasTranscurridos(
            respuesta[b].aduanafecha
        );

        return diasTranscurridosB - diasTranscurridosA; // Más días transcurridos primero (más cerca del vencimiento)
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

        $("#puertosalida").html("Puerto Salida : " + respuesta[clave].puerto);
        $("#nombrenave").html("Nave : " + respuesta[clave].nombrenave);

        // Generar botones de acción según permisos
        let botonesAccion = generarBotonesPermisos(respuesta[clave].id);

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
                    respuesta[clave].aduanafecha, // Aceptación
                    aplicarSemaforoFecha(respuesta[clave].aduanafecha), // Vencimiento con semáforo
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

function actConsignatario() {
    instructivo = $("#instructivo").val();
    numeroDus = $("#numeroDus").val();
    NombreConsignatario = $("#NombreConsignatario").val();

    matriz = new Array(1);
    matriz[0] = "actRegConsignatario";
    matriz[1] = "numeroDus";
    matriz[2] = numeroDus;
    matriz[3] = "instructivo";
    matriz[4] = instructivo;
    matriz[5] = "NombreConsignatario";
    matriz[6] = NombreConsignatario;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
    console.log(respuesta);
}

/**
 * Elimina una legalización específica mediante AJAX
 * Se ejecuta después de confirmar la eliminación en el modal
 * @param {number} id - ID de la legalización a eliminar
 */
function eliminarLegalizacion(id) {
    var datos = new FormData();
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
            console.log(respuesta["status"]);

            if (respuesta["status"] == "200") {
                // Recargar la tabla
                cargaLegalizacion();
                mnsActOk("Legalización", "Eliminada exitosamente", "");
            } else {
                alert("Error al eliminar la legalización");
            }
        },
        error: function () {
            alert("Error al eliminar la legalización");
        },
    });
}

function detArchivo() {
    auxdus = $("#auxdus").val();
    console.log("carga legalizacion");
    // document.getElementById("loadingScreen").style.display = "none";
    instructivo = $("#instructivo").val();

    // obtener variedades desde control de embarque
    auxdus = $("#auxdus").val();
    console.log(itemControlEmbarque);

    /*** obtene variedades incluidas en el control de embarque  */
    console.log("dsp variedades dus " + auxdus);
    matriz = new Array(1);
    matriz[0] = "obtvariedadesdus";
    matriz[1] = "id";
    matriz[2] = auxdus;
    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");
    console.log(respuesta);
    for (var i in respuesta) {
        // console.log("item Control Embarque => " + respuesta[i].arancelvariedad);
        itemControlEmbarque.push(respuesta[i].variedad);
    }
    console.log("ITEM CONTROL EMBARQUE");
    console.log(itemControlEmbarque);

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
    auxtipooperacion = $("#CodigoTipoOperacion").val();
    $("#tipooperacion").val(auxtipooperacion);

    // carga declarados
    matriz = new Array(1);
    matriz[0] = "obtdeclarados";
    matriz[1] = "instructivo";
    matriz[2] = instructivo;
    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
    console.log(respuesta);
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
    console.log(respuesta);
    $("#dusMoneda").val(respuesta.codigomoneda51);
    $("#ModalidadVenta").val(respuesta.modalidadventa);
    $("#ClausulaVentaTransaccion51").val(respuesta.clausulaventatransaccion51);
    $("#CodigoFormaPago").val(respuesta.codigoformapago);
    $("#ValorClausulaVenta").val(respuesta.valorclausulaventa);
    $("#ComisionesEnElExterior").val(respuesta.comisionesenelexterior);
    $("#otrosgastosdeducibles").val(respuesta.OtrosGastosDeducibles);
    $("#valorliquidoretorno").val(respuesta.ValorLiquidoRetorno);
    $("#fechaoperacion").val(respuesta.fechapago);
    $("#regsusp").val(respuesta.regsusp);
    $("#flete").val(respuesta.ValorFlete);
    $("#seguro").val(respuesta.valorseguro);
    $("#totalcif").val(respuesta.MontoTotalCif);

    if (auxtipooperacion == "215") { $("#dspregsusp").show(); }

    /*********************************************************** */
    // documentos de transporte

    console.log("documentos de transporte");
    matriz = new Array(1);
    matriz[0] = "obtenerDocumentosTransporte";
    matriz[1] = "instructivo";
    matriz[2] = instructivo;
    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");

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
            if (respuesta["status"] != "404") {
                opcArr4 = 0;
                for (var i in respuesta) {
                    console.log("item => " + respuesta[i].pesonetoitem);
                    itemArr41[opcArr4] = respuesta[i].secuencia;
                    itemArr42[opcArr4] = respuesta[i].nombrenave;
                    itemArr43[opcArr4] = respuesta[i].rutanumerodenave;
                    itemArr44[opcArr4] = respuesta[i].numerodocumento;
                    itemArr45[opcArr4] = respuesta[i].fecha;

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
            if (respuesta["status"] != "404") {
                opcArr5 = 0;
                for (var i in respuesta) {
                    itemArr51[opcArr5] = respuesta[i].secuencia;
                    itemArr52[opcArr5] = respuesta[i].sigla;

                    opcArr5++;
                }

                dspContenedor();
            }
        },
    });
    /*******************************************************/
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
            console.log(respuesta);
            console.log("item => " + respuesta.pesonetoitem);
            if (respuesta["status"] != "404") {
                opcArr1 = 0;
                for (var i in respuesta) {
                    console.log("item => " + respuesta[i].pesonetoitem);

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
                    itemArr15[opcArr1] = respuesta[i].nombreudm +"-" + respuesta[i].descripcionudm;

                    itemArrE[opcArr1] = respuesta[i].estado;
                    auxsum = auxsum + respuesta[i].pesobrutoitem;
                    //obtener obs del item
                    obtObsItem(instructivo, respuesta[i].nombrevariedad, i);

                    opcArr1++;
                }

                console.log();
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
            console.log(respuesta);
            console.log(respuesta.status);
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

    console.log("validar carga inicial de vb");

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
            console.log(respuesta.status);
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
            $("#flete").val("0");
            $("#seguro").val("0");
            $("#totalcif").val("0");
            $("#valorciftotal").val("0");

            break;
        case "CIF":
            $("#flete").prop("disabled", false);
            $("#seguro").prop("disabled", false);

            break;
        case "CFR":
            $("#flete").prop("disabled", false);
            $("#seguro").prop("disabled", true);
            $("#totalcif").val("0");
            $("#valorciftotal").val("0");
            break;
        case "OTRA":
            $("#flete").prop("disabled", true);
            $("#seguro").prop("disabled", false);

            break;
        default:
            $("#flete").prop("disabled", true);
            $("#seguro").prop("disabled", true);
    }
}

function actclausula() {
    console.log("en act clausula");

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
}

function agregarMercaderia() {
    $("#modalAgragarItem").modal("show");
}

function modVB(id, tipo) {
    $("#modalActVB").modal("show");
    $("#resolucionmodal").val(itemArr34[id]);
    $("#seriemodal").val(itemArr35[id]);
    $("#fechamodal").val(itemArr36[id]);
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

    dspVB();
}

function generarXML() {
    ot = $("#ot").val();
    interno = $("#interno").val();
    instructivo = $("#instructivo").val();

    var datos = new FormData();
    datos.append("generarXML", "ok");
    datos.append("interno", interno);
    datos.append("instructivo", instructivo);
    $.ajax({
        url: "app/ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        success: function (respuesta) {
            alert(respuesta);
            titulo = "XML";
            mensaje = respuesta;
            carga = " ";
            mnsActOk(titulo, mensaje, carga);
        },
    });
}
function actItemLeg() {
    auxiditem = $("#auxiditem").val();

    alert("actualizando item " + auxiditem);
}
//******************************** */
// LEGALIZACION
//******************************** */
function grabarLegalizacion() {
    $("#loadingScreen").show();

    setTimeout(() => {
        instructivo = $("#instructivo").val();

        // LEGALIZACION
        console.log("Inicio Legalizacion " + instructivo);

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
            success: function (respuesta) {
                $("#loadingScreen").hide();
                const data = respuesta;

                // Acceder a los valores
                const cd_error = data.cd_error;
                var txt_error = data.txt_error;
                const codigo = data.respuesta.codigo;
                const emisor = data.respuesta.emisor;
                const fechaHora = data.respuesta.fechaHora;

                if (
                    data.respuesta &&
                    data.respuesta.head &&
                    data.respuesta.head.title
                ) {
                    console.log(
                        "El título del encabezado existe y es:",
                        data.respuesta.head.title
                    );
                    txt_error = txt_error + " " + data.respuesta.head.title;
                }

                if (data.respuesta && data.respuesta.glosa) {
                    txt_error = txt_error + " " + data.respuesta.glosa;
                }

                titulo = "Respuesta Aduana ";
                mns =
                    "Codigo error =>" +
                    cd_error +
                    "<br> codigo =>" +
                    codigo +
                    "<br> emisor =>" +
                    emisor +
                    "<br> fechaHora =>" +
                    fechaHora +
                    "<br> Texto =>" +
                    txt_error;
                mnsActOk(titulo, mns, "no");
            },
        });

        return "ok";
    }, 500);
}

/** CONSULTA DU ADUANA */
/**
 * Consulta el estado de un DUS en la aduana
 * Permite verificar el estado de procesamiento y obtener información de respuesta
 * @param {string} opc - Opción de consulta ("1" para consulta inicial, "2" para obtener envío)
 */
function consultaDus(opc) {
    // document.getElementById("loadingScreen").style.display = "block";
    interno = $("#numerointernodepacho").val();

    if (opc == "1") {
        console.log(interno);
        var datos = new FormData();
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
                if (opc == "1") {
                    const data = respuesta2;
                    console.log(respuesta2);
                    try {
                        const errores = data.respuesta.errores.error;

                        // Contar la cantidad de errores
                        let cantidadErrores;
                        if (Array.isArray(errores)) {
                            cantidadErrores = errores.length;
                        } else {
                            cantidadErrores = 0; // Asumiendo que siempre hay al menos un error
                        }

                        //  alert("Cantidad errores " + cantidadErrores);

                        if (cantidadErrores > 0) {
                            const errores = data.respuesta.errores.error;

                            // Generar la cadena HTML para los errores
                            let htmlString = '<div id="erroresContainer">';

                            errores.forEach((error) => {
                                htmlString += '<div class="error">';
                                htmlString += `<p>Código de Error: ${error.codigoError}</p>`;
                                htmlString += `<p>Descripción del Error: ${error.glosaError}</p>`;
                                htmlString += "</div>";
                            });

                            htmlString += "</div>";
                            //  document.getElementById("loadingScreen").style.display = "none";
                            mnsActOk("Error", htmlString, "no");
                            return;
                        }
                    } catch (error) {
                        // Manejar el error
                        console.log("sin Error ");
                    }

                    // Acceder a los valores
                    const cd_error = data.cd_error;
                    const txt_error = data.txt_error;
                    const respuesta = data.respuesta;
                    //   alert("=>" + txt_error + "<=");
                    if (txt_error == "OK - reintento") {
                        mnsActOk("Aduana", "OK  reintento", "no");
                        return;
                    }
                    if (cd_error == "-1") {
                        titulo = "Respuesta Aduana Consulta Dus DUS";

                        mns =
                            "Codigo error =>" +
                            cd_error +
                            "<br> Texto =>" +
                            txt_error +
                            "<br> Respuesta =>" +
                            respuesta;
                        mnsActOk(titulo, mns, "no");
                    } else {
                        regaceptadus(
                            interno,
                            data.respuesta.numeroIntDespacho,
                            data.respuesta.numeroIdent,
                            data.respuesta.dvNumeroIdent,
                            data.respuesta.fechaAcept,
                            data.respuesta.numeroEncriptado
                        );

                        titulo = "Respuesta Aduana Consulta Dus DUS";
                        //      document.getElementById("loadingScreen").style.display =                "none";
                        mns =
                            "numeroIntDespacho =>" +
                            data.respuesta.numeroIntDespacho +
                            "<br> numeroIdent =>" +
                            data.respuesta.numeroIdent +
                            "-" +
                            data.respuesta.dvNumeroIdent +
                            "<br> Fecha Aceptacion =>" +
                            data.respuesta.fechaAcept;
                        mnsActOk(titulo, mns, "no");

                        matriz = new Array(1);
                        matriz[0] = "avisosDus";
                        matriz[1] = "interno";
                        matriz[2] = interno;
                        matriz[3] = "tipo";
                        matriz[4] = "1";

                        respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
                        return respuesta["detalle"][0].id;
                    }
                }

                if (respuesta["txt_error"] == "OK") {
                    aux2 = respuesta["respuesta"];

                    aux3 = aux2["errores"];

                    let aux4 = Object.entries(aux3);
                    console.log(aux4);
                    aux5 = aux4[0][1];

                    largo = aux5.length;
                    console.log("largo aux " + largo);
                    det = "";
                    for (let i = 0; i < largo; i++) {
                        det = det + "-" + aux5[i].glosaError + "\n";
                    }
                    //let aux5 = Object.entries(aux5);
                    console.log(det);
                    //   document.getElementById("loadingScreen").style.display =    "none";
                    alert(det);
                }
            },
        });
    }

    if (opc == "2") {
        $("#loadingScreen").show();
        instructivo = $("#instructivo").val();
        setTimeout(() => {
            console.log(interno);
            var datos = new FormData();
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
                    $("#loadingScreen").hide();

                    if (datos.respuesta.estado === "Aceptado") {
                        // REGISTRO DATOS LEGALIZACION
                        fechaleg = datos.respuesta.fechaAcept;
                        textoleg = datos.respuesta.legalizacion;
                        textoleg2 = JSON.stringify(textoleg);
                        matriz = new Array(1);
                        matriz[0] = "registraLegalizacion";
                        matriz[1] = "interno";
                        matriz[2] = instructivo;
                        matriz[3] = "fechaleg";
                        matriz[4] = fechaleg;
                        matriz[5] = "textoleg";
                        matriz[6] = textoleg2;

                        respuesta = callAjax(matriz, "app/ajax/dus2.ajax.php");

                        mns = "Fecha Legalizacion:" + fechaleg;

                        mnsActOk("Legalizado", mns, "no");
                    } else {
                        const mns = JSON.stringify(datos);
                        mnsActOk("ERROR", mns, "no");
                    }
                },
            });
        }, 500);
    }
}

function obtObsItem(instructivo, variedad, indice) {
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
            console.log(respuesta);
            swcont = 1;
            for (var i in respuesta) {
                if (respuesta[i].variedad == variedad) {
                    console.log(respuesta[i].variedad +"-" + respuesta[i].item +"-" +  respuesta[i].codigoobservacion +"-" +   respuesta[i].glosaobservacion +"-" +   respuesta[i].valorobservacion
                    );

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
        },
    });
}

function dspBulto() {
    console.log("en dsp bultos");
    $("#detBulto").empty();

    auxvarcantidadbultos = 0;
    console.log("cantidad bultos => " + opcArr2 );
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
    console.log("proceso");
    // act brutos y neto
    kilonetoMod = $("#kilonetoMod").val();
    kilobrutoMod = $("#kilobrutoMod").val();
    cantidadcajasMod = $("#cantidadcajasMod").val();

    // let resultado1 = kilonetoMod * cantidadcajasMod;
    resultado1 = parseFloat((kilonetoMod * cantidadcajasMod).toFixed(2));
    console.log("proceso =>" + kilonetoMod + "-" + cantidadcajasMod + "-" + resultado1 );

    resultado2 = parseFloat((kilobrutoMod * cantidadcajasMod).toFixed(2));

    // redondeado1 = Math.round(resultado1);
    // redondeado2 = Math.round(resultado2);

    redondeado1 = parseFloat(resultado1.toFixed(2));
    console.log("proceso =>" + redondeado1);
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

    variedad = $('#variedadselMod option:selected').text(); // $("#codigovariedadMod").val();

    nombrecorto = $("#nombrecorto").val();

    embalaje = $("#dusBultoitem :selected").html();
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


   

    $("#detobsMod").val(baseaux);
}
function generarDescriptorLegMod() {

    baseaux = "SIN-CODIGO      ; ";

    especie = $("#codigoespecieMod").val();

    variedad = $('#variedadselMod option:selected').text(); // $("#codigovariedadMod").val();

    nombrecorto = $("#nombrecorto").val();

    embalaje = $("#dusBultoitem :selected").html();
    embalajecod = $("#dusBultoitem :selected").attr("value2");

    auxsub = $("#auxsubcontinente").val();

    cantidad = $("#cantidadcajasMod").val();

    auxkn = $("#kilonetoMod").val();

    dspkn = parseFloat(auxkn).toFixed(2);

    let str = auxsub;
    let index = str.indexOf(' ');
    if (index !== -1) {
   
         str = str.substring(index); 

         auxsub = cantidad +" "+ str;
    }

   // alert(auxsub);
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


   

    $("#detobsMod").val(baseaux);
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

function dspVB() {
    // repaldo boton eliminar visto bueno
    //<button type="button" class="btn btn-sm btn-danger" onclick="quitarCArr(' + i + ',3)">Eliminar</button>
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
                "<td>" +
                itemArr36[i] +
                "</td>" +
                '<td class="text-truncate"><div class="d-grid gap-2 d-md-flex justify-content-md-end"><button type="button" class="btn btn-sm btn-blue" onclick="modVB(' +
                i +
                ',3)">Editar</button></div></td>' +
                "</tr>"
        );
    }
}

function grabaractdetdoc() {
    i = $("#auxiddoc").val();
    itemArr44[i] = $("#numerodocumeotdet").val();
    itemArr45[i] = $("#fechadocumentodet").val();
    $("#modalActDetDoc").modal("hide");
    dspDoc();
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
 * @returns {string} HTML con la fecha de vencimiento y color correspondiente
 */
function aplicarSemaforoFecha(fechaAceptacion) {
    // Calcular días transcurridos desde la aceptación
    const diasTranscurridos = calcularDiasTranscurridos(fechaAceptacion);

    // Fecha de vencimiento (aceptación + 25 días)
    const fechaVencimiento = sumarDiasAFecha(fechaAceptacion, 25);

    if (diasTranscurridos >= 20) {
        // Rojo: ya pasaron 20 días o más (faltan 5 días o menos para vencer)
        return `<span class="text-danger fw-bold">${fechaVencimiento}</span>`;
    } else {
        // Verde: menos de 20 días transcurridos (más de 5 días restantes)
        return `<span class="text-success">${fechaVencimiento}</span>`;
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

function agregarDoc() {
    console.log(itemArr41);
    console.log(itemArr42);
    console.log(itemArr43);
    console.log(itemArr44);
    console.log(itemArr45);
    console.log("agregar documento");

    nombrenave = $("#nombrenave").val();
    rutanave = $("#rutanave").val();
    numerodocumeot = $("#numerodocumeot").val();
    fechadocumento = $("#fechadocumento").val();

    //   alert(opcArr4 +"-"+ nombrenave +"-"+ rutanave +"-"+ numerodocumeot +"-"+ fechadocumento);
    //FECHA PAGO OPERACIÓN:
    if (opcArr4 == 0) {
        CodigoFormaPago = $("#CodigoFormaPago").val();

        if (CodigoFormaPago == "01") {
            const nuevaFecha = new Date(fechadocumento);

            // Obtenemos el día actual de la fecha
            const diaActual = nuevaFecha.getDate();
            diasASumar = 210;
            // Sumamos los días y establecemos la nueva fecha
            nuevaFecha.setDate(diaActual + diasASumar);
            const fechaFormateada = formatearFecha(nuevaFecha);

            $("#fechaoperacion").val(fechaFormateada);
        }
    }
    itemArr41[opcArr4] = opcArr4 + 1;
    itemArr42[opcArr4] = nombrenave;
    itemArr43[opcArr4] = rutanave;
    itemArr44[opcArr4] = numerodocumeot;
    itemArr45[opcArr4] = fechadocumento;

    opcArr4++;
    console.log(itemArr41);
    console.log(itemArr42);
    console.log(itemArr43);
    console.log(itemArr44);
    console.log(itemArr45);
    dspDoc();
}

function modDoc(i, tipo) {
    $("#auxiddoc").val(i);
    $("#modalActDetDoc").modal("show");

    $("#nombrenavedsp").val(itemArr42[i]);
    $("#rutanavedsp").val(itemArr43[i]);
    $("#numerodocumeotdet").val(itemArr44[i]);
    $("#fechadocumentodet").val(itemArr45[i]);
}

function dspDoc() {
    console.log("desplegar doc");
    $("#detDoc").empty();

    for (var i = 0; i < opcArr4; i++) {
        naux = i + 1;
        itemArr41[i] = naux;
        $("#detDoc").append(
            "<tr>" +
                "<td>" +
                itemArr41[i] +
                "</td>" +
                "<td>" +
                itemArr42[i] +
                "</td>" +
                "<td>" +
                itemArr43[i] +
                "</td>" +
                "<td>" +
                itemArr44[i] +
                "</td>" +
                "<td>" +
                itemArr45[i] +
                "</td>" +
                '<td class="text-truncate"><div class="d-grid gap-2 d-md-flex justify-content-md-end"><button type="button" class="btn btn-sm btn-blue" onclick="modDoc(' +
                i +
                ',3)">Editar</button><button type="button" class="btn btn-sm btn-danger" onclick="quitarCArr(' +
                i +
                ',4)">Eliminar</button></div></td>' +
                "</tr>"
        );
    }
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
    console.log("desplegar Contenedor");
    $("#detContenedor").empty();

    for (var i = 0; i < opcArr5; i++) {
        naux = i + 1;
        itemArr51[i] = naux;
        $("#detContenedor").append(
            "<tr>" +
                "<td>" +
                itemArr51[i] +
                "</td>" +
                "<td>" +
                itemArr52[i] +
                "</td>" +
                '<td class="text-truncate"><div class="d-grid gap-2 d-md-flex justify-content-md-end"><button type="button" class="btn btn-sm btn-blue" onclick="modContenedor(' +
                i +
                ',3)">Editar</button><button type="button" class="btn btn-sm btn-danger" onclick="quitarCArr(' +
                i +
                ',5)">Eliminar</button></div></td>' +
                "</tr>"
        );
    }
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
            auxvaltotal = parseFloat(  (auxvaltotal + (parseFloat(itemArr5[i]) || 0)).toFixed(2)   );

            auxvarcantidadcajas = auxvarcantidadcajas + parseInt(itemArr3[i]);

            if (itemArrE[i] == "2") {
                auxclase = 'class="text-truncate"';
            } else {
                auxclase = 'class="text-truncate"';
            }
            auxdspce = "";
            if (itemControlEmbarque.includes(itemArr8[i])) {
                auxdspce = "CON Control Embarque";
            } else {
                auxdspce = "SIN Control Embarque";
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
                    "<td>" +
                    itemArr7[i] +
                    "</td>" +
                    "<td>" +
                    itemArr8[i] +
                    "</td>" +
                    "<td>" +
                    auxdspce +
                    "</td>" +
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
                    "<td>" +
                    itemArr7[i] +
                    "</td>" +
                    "<td>" +
                    itemArr8[i] +
                    "</td>" +
                    "</td>" +
                    '<td class="text-truncate"><div class="d-grid gap-2 d-md-flex justify-content-md-end"><button type="button" class="btn btn-sm btn-blue" onclick="dspDetItem(' +
                    i +
                    ',0)">Ver</button>' +
                    "<td>" +
                    '<button type="button" class="btn btn-text text-danger" onclick="agregarItem2(' +
                    i +
                    ',0)"><strong>Agregar</strong></button></td></div>' +
                    "</td>" +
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
         agregarBultoInsctructivoleg(itemArr3[i],i);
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

    $("#loadingScreen").show();

    setTimeout(() => {
        numeroDus = 0;

        instructivo = $("#instructivo").val();

        respuesta    = eliminarRegistrosItem(instructivo, numeroDus);
        respubultos  = regBultos(instructivo, numeroDus);
        respuestavb  = actVB(instructivo, numeroDus);
        respuestaDoc = actDoc(instructivo, numeroDus);
        respobs      = actItem(numeroDus, instructivo);

        respuestaAnt = actAntecedenteFinancieros(instructivo, numeroDus);

        respuestaContenedor = actContenedor(instructivo, numeroDus);

        respuestatotales = actTotales(instructivo, numeroDus);

        respuestaEncabezado = actEncabezado(instructivo, numeroDus);

        respuestaDYT = actDestinoTransporte(instructivo, numeroDus);

        $("#loadingScreen").hide();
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
            fobunitario = truncarDecimales(fobunitario, 7);
           
            //    fobunitario = truncarDecimales(fobunitario, 6);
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
    
    if (auxclausula == "FOB") {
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
    valorliquidoretorno = $("#valorliquidoretorno").val();

    totalcif = $("#totalcif").val();

    flete = $("#flete").val();
    seguro = $("#seguro").val();

    regsusp = $("#regsusp").val();

    if (regsusp == "") {
        regsusp = "0";
    }

    otros = $("#ValorTotalFOB").val();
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

    console.log(matriz);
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
        matriz[10] = "1";
        matriz[11] = "glosavistobueno";
        matriz[12] = glosavistobueno;
        matriz[13] = "serievistobueno";
        matriz[14] = serievistobueno;
        matriz[15] = "fechavistobueno";
        matriz[16] = fechavistobueno;
        console.log("=>" + fechavistobueno + "<=");
        console.log(matriz);
        respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
    }
}

function actDoc(instructivo, numeroDus) {
    // ACTUALIZAR VISTOS BUENOS

    let largo = itemArr41.length;

    console.log("Actualizando Documentos " + instructivo);
    console.log(itemArr41);
    console.log(itemArr42);
    console.log(itemArr43);
    console.log(itemArr44);
    console.log(itemArr45);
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

        console.log(respuesta);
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

            console.log(respuesta);

            regObsItem(numeroDus, instructivo, i, variedad);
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

function regObsItem(numeroDus, instructivo, i, variedad) {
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

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
}
function obtAcuerdoComercial() {
    dusPaisDestino = $("#dusPaisDestino").val();

    matriz = new Array(1);
    matriz[0] = "obtacuerdoscomercialespais";
    matriz[1] = "id";
    matriz[2] = dusPaisDestino;

    respuesta = callAjax(matriz, "app/ajax/acuerdoscomerciales.ajax.php");

    console.log(respuesta);

    if (respuesta["status"] == "404") {
        return "  ;SIN ACUERDO";
    } else {
        return (
            respuesta["detalle"][0].codigo + ";" + respuesta["detalle"][0].sigla
        );
    }
}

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

        if ((obs1Mod == obs2Mod || obs1Mod == obs3Mod) && obs1Mod != "0") {
            validar_select("0", "2", "obs1Mod");
            $("#obs1Mod").val(0);
            $("#valor1Mod").val(" ");
            $("#glosa1mod").val(" ");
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
        if (val == "99") {
            aux1 = $("#cantidadcajasMod").val();

            let numero_str = aux1.toString().padStart(10, "0");
            $("#valor1Mod").val(numero_str);
            $("#glosa1Mod").val("CAJAS");
        }
    }

    if (ops == "2") {
        obs1Mod = $("#obs1Mod").val();
        obs2Mod = $("#obs2Mod").val();
        obs3Mod = $("#obs3Mod").val();

        if ((obs2Mod == obs1Mod || obs2Mod == obs3Mod) && obs2Mod != "0") {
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
        if (val == "99") {
            aux1 = $("#cantidadcajasMod").val();

            let numero_str = aux1.toString().padStart(10, "0");
            $("#valor2Mod").val(numero_str);
            $("#glosa2Mod").val("CAJAS");
        }
    }

    if (ops == "3") {
        obs1Mod = $("#obs1Mod").val();
        obs2Mod = $("#obs2Mod").val();
        obs3Mod = $("#obs3Mod").val();

        if ((obs3Mod == obs1Mod || obs3Mod == obs2Mod) && obs1Mod != "0") {
            validar_select("0", "2", "obs3Mod");
            $("#obs3Mod").val(0);
            $("#valor3Mod").val(" ");
            $("#glosa3Mod").val(" ");
            return;
        } else {
            validar_select("1", "2", "obs3Mod");
        }

        if (obs2Mod == "0") {
            $("#valor3Mod").val("");
            $("#glosa3Mod").val("");
        }
        if (obs2Mod == "61") {
            aux1 = $("#booking").val();
            $("#valor3Mod").val("");
            $("#glosa3Mod").val(aux1);
        }
        if (obs2Mod == "64") {
            $("#valor3Mod").val(" ");
            $("#glosa3Mod").val("VARIACION P/U");
        }
        if (obs2Mod == "68") {
            acuerdo = obtAcuerdoComercial();

            let miString = acuerdo;
            let partes = miString.split(";");

            $("#valor3Mod").val(partes[0]);
            $("#glosa3Mod").val(partes[1]);
        }

        if (obs2Mod == "72") {
            aux1 = $("#fobunitariMod").val();

            $("#valor3Mod").val(aux1);
            $("#glosa3Mod").val("PRECIO PROMEDIO");
        }
        if (val == "99") {
            aux1 = $("#cantidadcajasMod").val();

            let numero_str = aux1.toString().padStart(10, "0");
            $("#valor3Mod").val(numero_str);
            $("#glosa3Mod").val("CAJAS");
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

    $("#codigoudmMod").val(itemArr15[i]);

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

    $("#obs1Mod").val(itemObs1[i]);
    $("#valor1Mod").val(itemVal1[i]);
    $("#glosa1Mod").val(itemGlosa1[i]);

    $("#obs2Mod").val(itemObs2[i]);
    $("#valor2Mod").val(itemVal2[i]);
    $("#glosa2Mod").val(itemGlosa2[i]);

    $("#obs3Mod").val(itemObs3[i]);
    $("#valor3Mod").val(itemVal3[i]);
    $("#glosa3Mod").val(itemGlosa3[i]);
    
     /* MOD SELECCION VARIEDAD CLIENTE */ 
     RutExportador = $("#RutExportador").val();
     //   alert("codigo especie => " + itemArr8[i]  +"-"+ RutExportador);
     RutExportador = RutExportador.split("-")[0];
     matriz = new Array(1);
     matriz[0] = "obtvaridadselectclienteLEG";
     matriz[1] = "rut";
     matriz[2] =  RutExportador;
     matriz[3] = "especie";
     matriz[4] = itemArr1[i];

     respuesta = callAjaxSelectID(matriz, "app/ajax/variedades.ajax.php");
     $("#variedadselMod").empty();
     $("#variedadselMod").prepend(respuesta);
     $('#variedadselMod option:contains(' + itemArr8[i]  +')').prop('selected', true);
}

function actCodVariedadlega(){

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
    itemArr8[auxiditem] = $('#variedadselMod option:selected').text(); //$("#variedadselMod").val();

    itemArr9[auxiditem] = $("#detobsMod").val();

    itemObs1[auxiditem] = $("#obs1Mod").val();
    itemVal1[auxiditem] = $("#valor1Mod").val();
    itemGlosa1[auxiditem] = $("#glosa1Mod").val();

    itemObs2[auxiditem] = $("#obs2Mod").val();
    itemVal2[auxiditem] = $("#valor2Mod").val();
    itemGlosa2[auxiditem] = $("#glosa2Mod").val();

    itemObs3[auxiditem] = $("#obs3Mod").val();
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

    // verificar  especies
    var datos = new FormData();
    datos.append("obtenerVariedadesEspecie", "ok");
    datos.append("codigo", codigo);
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
    console.log("act otros grastos");

    let seguro = parseFloat($("#seguro").val()) || 0;
    let flete = parseFloat($("#flete").val()) || 0;
    let resultado = (seguro + flete).toFixed(2);
    $("#otrosgastosdeducibles").val(resultado);

    actvalfob();
}

function actvalfob() {
    // PARA FOB Y CIF MISMA FUNCION
    otrosClausulaVenta = $("#otrosClausulaVenta").val();
    ValorClausulaVenta = $("#ValorClausulaVenta").val();
    ComisionesEnElExterior = $("#ComisionesEnElExterior").val();

    fob = otrosClausulaVenta - ValorClausulaVenta - ComisionesEnElExterior;

    $("#ValorTotalFOB").val(fob.toFixed(2));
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

    embalaje = $("#dusBultoitem :selected").html();
    embalajecod = $("#dusBultoitem :selected").attr("value2");

    cantidad = $("#cantidadcajas").val();

    baseaux = baseaux + especie + "; " + nombrecorto + "-F; " + variedad + "; ";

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
    valor1 = $("#valor1").val();
    glosa1 = $("#glosa1").val();
    obs2 = $("#obs2").val();
    valor2 = $("#valor2").val();
    glosa2 = $("#glosa2").val();
    obs3 = $("#obs3").val();
    valor3 = $("#valor3").val();
    glosa3 = $("#glosa3").val();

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

        if (val == val2 || val == val3) {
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

        
        if (val == "95") {
            $("#valor1").val("CR");
            $("#valor1").hide();
            $("#valorSelect1").show();
            $("#glosa1").val("REPARACION O PROCESAMIENTO");
            $("#glosa1").prop("disabled", true);
        } else {
            $("#valorSelect1").hide();
            $("#valor1").show();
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
            $("#glosa1").val("CAJAS");
        }
    }
    if (tipo == "2") {
        val = $("#obs2").val();
        val2 = $("#obs1").val();
        val3 = $("#obs3").val();

        if (val == val2 || val == val3) {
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

        
        if (val == "95") {
            $("#valor2").val("CR");
            $("#valor2").hide();
            $("#valorSelect2").show();
            $("#glosa2").val("REPARACION O PROCESAMIENTO");
            $("#glosa2").prop("disabled", true);
        } else {
            $("#valorSelect2").hide();
            $("#valor2").show();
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
            $("#glosa2").val("CAJAS");
        }
    }
    if (tipo == "3") {
        val = $("#obs3").val();
        val2 = $("#obs2").val();
        val3 = $("#obs1").val();

        if (val == val2 || val == val3) {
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

        
        if (val == "95") {
            $("#valor3").val("CR");
            $("#valor3").hide();
            $("#valorSelect3").show();
            $("#glosa3").val("REPARACION O PROCESAMIENTO");
            $("#glosa3").prop("disabled", true);
        } else {
            $("#valorSelect3").hide();
            $("#valor3").show();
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
            $("#glosa3").val("CAJAS");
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

    opcArr3++;

    dspVB();
}

function agregarContenedor() {
    sigla = $("#sigla").val();

    // Validar formato de contenedor marítimo ISO 6346 (Módulo 11)
    let errorValidacion = validar_contenedor(sigla, "Contenedor", "sigla");
    
    if (errorValidacion != "") {
        console.warn("Intento de agregar contenedor inválido: " + sigla);
        // Opcional: puedes descomentar la siguiente línea si quieres mostrar un popup de error
        // validar_error("Contenedor Inválido", errorValidacion.replace(/<br>/g, ''), "error");
        return; // Detiene la ejecución y evita limpiar el input
    }

    $("#sigla").val("");
    itemArr51[opcArr5] = opcArr5 + 1;
    // Guardamos la sigla limpia y en mayúsculas
    itemArr52[opcArr5] = sigla.toUpperCase().replace(/[\s-]/g, '');

    opcArr5++;

    dspContenedor();
}

function agregarBultoInsctructivo() {
    
    console.log("en agregar bulto leg");
    embalaje = $("#bultoembalaje").val();
    embalajecod = $("#bultocodembalaje").val();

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

function agregarBultoInsctructivoleg(cantidad,indice) {
    

    console.log("en agregar bulto leg");
    embalaje = $("#bultoembalaje").val();
    embalajecod = $("#bultocodembalaje").val();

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

             embalaje =textoMedio;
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
function actEncabezado(instructivo, numeroDus) {
    console.log("Actualizando Encabezado " + instructivo);

    dustipoespecie = $("#dustipoespecie").val();

    TipoEnvio = $("#TipoEnvio").val();
    CodigoOficinaAduana = $("#CodigoOficinaAduana").val();
    CodigoTipoOperacion = $("#tipooperacion").val();
    numerointernodepacho = $("#numerointernodepacho").val();
    numeroparcial = $("#numeroparcial").val();
    totalparcial = $("#totalparcial").val();
    porcentaje = $("#porcentaje").val();
    CodigoDespachador = $("#CodigoDespachador").val();
    sps = $("#sps").val();
    // status_proceso = $("#status_proceso").val();

    status_proceso = "3";
    // return respuestaEstado;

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
    matriz[21] = "dustipoespecie";
    matriz[22] = dustipoespecie;
    matriz[23] = "sps";
    matriz[24] = sps;
    matriz[25] = "status_proceso";
    matriz[26] = status_proceso;
    //  dustipoespecie;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
}

function actDestinoTransporte(instructivo, numeroDus) {
    //DESTINO Y TRANSPORTE

    console.log("Actualizando Destino y Transporte " + instructivo);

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
    CodigoPaisCompaniaTransportadora51 = $(
        "#dusCompaniaTrans  option:selected"
    ).attr("pais");
    NombreCompaniaTransportadora = $(
        "#dusCompaniaTrans option:selected"
    ).text();
    RUTCompaniaTransportadora = $("#RUTCompaniaTransportadora").val();
    EmisorDocumentoTransporte = $(
        "#EmisorDocumentoTransporte option:selected"
    ).text();
    RUTEmisorDocumentoTransporte = $("#RUTEmisorDocumentoTransporte").val();

    matriz = new Array(1);
    matriz[0] = "actRegDestinoTranporte";
    matriz[1] = "numeroDus";
    matriz[2] = numeroDus;
    matriz[3] = "instructivo";
    matriz[4] = instructivo;
    matriz[5] = "puertoembarque";
    matriz[6] = dusPuerto;
    matriz[7] = "GlosaPuertoEmbarque51";
    GlosaPuertoEmbarque51 = GlosaPuertoEmbarque51.slice(0, 19);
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

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");

    return respuesta;

    var datos = new FormData();
    datos.append("actRegDestinoTranporte", "ok");
    datos.append("numeroDus", numeroDus);
    datos.append("instructivo", instructivo);
    datos.append("puertoembarque", dusPuerto);
    datos.append("GlosaPuertoEmbarque51", GlosaPuertoEmbarque51);
    datos.append("dusRegion", dusRegion);
    datos.append("dusTipoCarga", dusTipoCarga);
    datos.append("dusViaTransporte", dusViaTransporte);
    datos.append("dusPuertoDestino", dusPuertoDestino);
    datos.append("CodigoPuertoDeDesembarque51", CodigoPuertoDeDesembarque51);
    datos.append("GlosaPuertoDesembarque51", GlosaPuertoDesembarque51);
    datos.append("dusPaisDestino", dusPaisDestino);
    datos.append("CodigoPaisDestino51", CodigoPaisDestino51);
    datos.append("GlosaPaisDestino51", GlosaPaisDestino51);
    datos.append("dusPaisAdquisicion", dusPaisAdquisicion);
    datos.append("CodigoPaisAdquisicion51", CodigoPaisAdquisicion51);
    datos.append("dusCompaniaTrans", dusCompaniaTrans);
    datos.append(
        "CodigoPaisCompaniaTransportadora51",
        CodigoPaisCompaniaTransportadora51
    );
    datos.append("NombreCompaniaTransportadora", NombreCompaniaTransportadora);
    datos.append("RUTCompaniaTransportadora", RUTCompaniaTransportadora);
    datos.append("EmisorDocumentoTransporte", EmisorDocumentoTransporte);
    datos.append("RUTEmisorDocumentoTransporte", RUTEmisorDocumentoTransporte);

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
            console.log(respuesta);
        },
    });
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
