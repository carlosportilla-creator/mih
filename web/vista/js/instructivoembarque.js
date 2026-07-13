/**
 * Función para gestionar la navegación entre diferentes paneles en la interfaz.
 *
 * @param {string} opc - El número del panel para mostrar como un string.
 */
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
    ];

    // Los ID de los elementos que representan los enlaces de navegación.
    var ps = ["#p1", "#p2", "#p3", "#p4", "#p5", "#p6", "#p7", "#p8"];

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

    if (opc == "8") {
        actTotalesCal();
    }
}

// Carga Detalle instructivo de embarque nuevo GL
function cargaDetInstructivoNuevo() {
    ot = $("#ot").val();

    matriz = new Array(1);
    matriz[0] = "obtOT";
    matriz[1] = "id";
    matriz[2] = ot;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");

    $("#dusNave").val(respuesta[0].nave);
    $("#CodigoNave51").val(respuesta[0].nave);

    $("#dusCompaniaTrans").val(respuesta[0].compania);
    $("#EmisorDocumentoTransporte").val(respuesta[0].compania);
    recDusCompaniaTrans2();
    recDusEmiCompaniaTrans3();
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

// FIN VALIDACION

function generarXML() {
    ot = $("#ot").val();
    interno = $("#interno").val();
    instructivo = $("#instructivo").val();

    var datos = new FormData();
    datos.append("generarXML", "ok");
    datos.append("interno", interno);
    datos.append("instructivo", instructivo);
    $.ajax({
        url: "ajax/dus.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        success: function (respuesta) {
            alert(respuesta);
        },
    });
}

function dspDetItem(i, tipo) {
    $("#modalActDetItem").modal("show");

    $("#kilonetoModal").val(itemArr11[i]);
    $("#kilobrutoModal").val(itemArr12[i]);

    $("#cantidadcajasModal").val(itemArr3[i]);

    $("#codigoespecieModal").val(itemArr7[i]);

    //$("#").val(itemArr7[i]);

    $("#pesonetomodal").val(itemArr0[i]);
    $("#pesobrutomodal").val(itemArr6[i]);
    $("#fobusmodal").val(itemArr5[i]);
    $("#fobunitarimodal").val(itemArr4[i]);
    $("#fobcajamodal").val(itemArr10[i]);
    $("#codigoarancelmodal").val(itemArr1[i]);
    $("#codigoespecieModal").val(itemArr7[i]);
    $("#codigovariedadModal").val(itemArr8[i]);

    $("#detobsmodal").val(itemArr9[i]);
}

function dspItem() {
    $("#detItem").empty();

    auxvartotalpesobruto = 0;
    auxvaltotal = 0;
    for (var i = 0; i < opcArr1; i++) {
        auxvartotalpesobruto = auxvartotalpesobruto + parseInt(itemArr6[i]);

        auxvaltotal = auxvaltotal + parseInt(itemArr5[i]);

        if (itemArrE[i] == "2") {
            auxclase = 'class="p-3 mb-2 bg-success text-white"';
        } else {
            auxclase = 'class="p-3 mb-2 bg-light text-dark"';
        }

        naux = i + 1;
        $("#detItem").append(
            "<tr " +
                auxclase +
                " >" +
                "<td>" +
                naux +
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
                '<td class="p-0"><button type="button" class="btn btn-text text-danger" onclick="dspDetItem(' +
                i +
                ',0)"><strong>Ver</strong></button><button type="button" class="btn btn-text text-danger" onclick="quitarCArr(' +
                i +
                ',0)"><strong>Eliminar</strong></button></td>' +
                "</tr>"
        );
    }

    $("#pesototal").val(auxvartotalpesobruto);
    $("#totalitems").val(naux);
    $("#valorfobtotal").val(auxvaltotal);
}

function dspBulto() {
    $("#detBulto").empty();

    auxvarcantidadbultos = 0;

    for (var i = 0; i < opcArr2; i++) {
        auxvarcantidadbultos = auxvarcantidadbultos + parseInt(itemArr22[i]);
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
                itemArr24[i] +
                "</td>" +
                "<td>" +
                itemArr22[i] +
                "</td>" +
                "<td>" +
                itemArr23[i] +
                "</td>" +
                '<td class="p-0"><button type="button" class="btn btn-text text-danger" onclick="quitarCArr(' +
                i +
                ',1)">Eliminar</button></td>' +
                "</tr>"
        );
    }
    $("#totalbultos").val(auxvarcantidadbultos);
}

function dspVB() {
    $("#detVB").empty();

    for (var i = 0; i < opcArr3; i++) {
        naux = i + 1;
        $("#detVB").append(
            "<tr>" +
                "<td>" +
                itemArr32[i] +
                "</td>" +
                "<td>" +
                itemArr33[i] +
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
                '<td class="p-0"><button type="button" class="btn btn-text text-danger" onclick="quitarCArr(' +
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

function agregarItemInsctructivo() {
    console.log("agregar item instructivo");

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

    /*
      kiloneto
      kilobruto
      cantidadcajas
      cantidadmercancias
      pesobruto
      fobus
      fobunitario
      fobcaja
      */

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

function agregarBultoInsctructivo() {
    codigobulto = $("#dusBulto :selected").attr("value2");
    cantidadbultos = $("#cantidadbultos").val();
    subcontinente = $("#subcontinente").val();
    nombrebulto = $("#nombrebulto").val();

    itemArr21[opcArr2] = codigobulto;
    itemArr22[opcArr2] = cantidadbultos;
    itemArr23[opcArr2] = subcontinente;
    itemArr24[opcArr2] = nombrebulto;

    opcArr2++;

    dspBulto();
}

function agregarVB() {
    secuencia = $("#secuenciavistobueno").val();
    codigo = $("#codigovistobueno").val();
    resolucion = $("#resolucionvistobueno").val();
    glosa = $("#glosavistobueno").val();
    serie = $("#serievistobueno").val();
    fecha = $("#fechavistobueno").val();

    itemArr31[opcArr3] = secuencia;
    itemArr32[opcArr3] = codigo;
    itemArr33[opcArr3] = resolucion;
    itemArr34[opcArr3] = glosa;
    itemArr35[opcArr3] = serie;
    itemArr36[opcArr3] = fecha;

    opcArr3++;

    dspVB();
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
            console.log("llego de vuelta DE ELIMINAR");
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
    window.location = "instructivoembarque-update-" + id;
}

function recDusAgente() {
    codigo = $("#dusAgente").val();
    descripcion = $("#dusAgente option:selected").html();

    id = $("#dusAgente :selected").attr("value2");

    console.log(" obtener cod " + codigo);

    $("#CodigoDespachador").val(codigo);
}

function actvalfob() {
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
    //  fob = fob.toFixed(2);

    $("#fobus").val(fob2);

    actCantMerca();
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
//ACTUALIZA INSTRUCTIVO DE EMBARQUE
function actInstructivo() {
    console.log("Actualizar Intructivo de embarque");

    numeroDus = 0;

    instructivo = $("#instructivo").val();

    respuesta = eliminarRegistrosItem(instructivo, numeroDus);

    respuestaEncabezado = actEncabezado(instructivo, numeroDus);

    respuestaExportador = actExportador(instructivo, numeroDus);

    respuestaConsignatario = actConsignatario(instructivo, numeroDus);

    respuestaDYT = actDestinoTransporte(instructivo, numeroDus);

    respuestavb = actVB(instructivo, numeroDus);

    respuestaDYT = actAntecedenteFinancieros(instructivo, numeroDus);

    respobs = actItem(numeroDus, instructivo);

    booking = $("#booking").val();
    nombre = $("#nombrecorto").val();

    // REGISTRAR  ITEM

    // REGISTRAR BULTOS

    respubultos = regBultos(instructivo, numeroDus);

    //*** ACTUALIZA TOTALES ***//
    respuestatotales = actTotales(instructivo, numeroDus);

    // ACTUALIZA DOC DE TRANSPORTE
    respuestaDocTrans = actDocTrans(instructivo, numeroDus);

    titulo = "Instructivo";
    mensaje = "Ha sido Actualizado Con Exito";
    carga = "base";
    mnsActOk(titulo, mensaje, carga);

    console.log("fin actualizar registro");
}

function eliminarRegistrosItem(instructivo, numeroDus) {
    console.log("=> eliminar item / bultos / vb / obs item");

    matriz = new Array(1);
    matriz[0] = "eliminarItemBultos";
    matriz[1] = "instructivo";
    matriz[2] = instructivo;
    matriz[3] = "numeroDus";
    matriz[4] = numeroDus;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
}

function actEncabezado(instructivo, numeroDus) {
    console.log("Actualizando Encabezado " + instructivo);

    TipoEnvio = $("#TipoEnvio").val();
    CodigoOficinaAduana = $("#CodigoOficinaAduana").val();
    CodigoTipoOperacion = $("#CodigoTipoOperacion").val();
    numerointernodepacho = $("#numerointernodepacho").val();
    numeroparcial = $("#numeroparcial").val();
    totalparcial = $("#totalparcial").val();
    porcentaje = $("#porcentaje").val();
    CodigoDespachador = $("#CodigoDespachador").val();

    /*
  respuestaEstado = 0;

  respuestaValidacion = validar_select(
    numeroparcial,
    "numeroparcial",
    "numeroparcial"
  );
  if (respuestaValidacion != "ok") {
    respuestaEstado++;
  }

  respuestaValidacion = validar_select(
    totalparcial,
    "totalparcial",
    "totalparcial"
  );
  if (respuestaValidacion != "ok") {
    respuestaEstado++;
  }

  respuestaValidacion = validar_select(
    CodigoOficinaAduana,
    "CodigoOficinaAduana",
    "CodigoOficinaAduana"
  );
  if (respuestaValidacion != "ok") {
    respuestaEstado++;
  }

  respuestaValidacion = validarLongitud(
    numerointernodepacho,
    5,
    7,
    "numerointernodepacho"
  );
  if (respuestaValidacion != "ok") {
    respuestaEstado++;
  }

  console.log(respuestaEstado);

  if (respuestaEstado > 0) {
    return respuestaEstado;
  }
*/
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

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
}

// ACTUALIZACION EXPORTADOR PARA DUS
function actExportador(instructivo, numeroDus) {
    // EXPORTADOR
    console.log("Actualizando Exportador " + instructivo);

    dusExportador = $("#dusExportador").val();
    CodigoTipoDocumentoIdentificacion = $(
        "#CodigoTipoDocumentoIdentificacion"
    ).val();
    RutExportador = $("#RutExportador").val();
    NombreExportador = $("#NombreExportador").val();

    ApellidoExportador = $("#ApellidoExportador").val();
    ApellidoExportador = $("#ApellidoExportador").val();
    comuna = $("#dusComunaExportador").val();
    nombrecorto = $("#nombrecorto").val();
    booking = $("#booking").val();

    codigoAgente = $("#dusAgente").val();
    descripcionAgente = $("#dusAgente option:selected").html();
    idAgente = $("#dusAgente :selected").attr("value2");
    Referencia = $("#Referencia").val();

    console.log("codigo agente " + codigoAgente);

    respuestaEstado = 0;

    respuestaValidacion = validar_select(
        dusExportador,
        "dusExportador",
        "dusExportador"
    );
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
    matriz[27] = "Referencia";
    matriz[28] = Referencia;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
}

// ACTUALIZACION CONSIGNATARIO PARA DUS
function actConsignatario(instructivo, numeroDus) {
    console.log("Actualizando consigantario " + instructivo);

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
    /*
  respuestaValidacion =  validar_select(dusViaTransporte,"dusViaTransporte","dusViaTransporte");
  if (respuestaValidacion != "ok"){respuestaEstado++;}

  respuestaValidacion =  validar_select(dusPuerto,"dusPuerto","dusPuerto");
  if (respuestaValidacion != "ok"){respuestaEstado++;}

  respuestaValidacion =  validar_select(dusRegion,"dusRegiono","dusRegion");
  if (respuestaValidacion != "ok"){respuestaEstado++;}

  respuestaValidacion =  validar_select(dusTipoCarga,"TipoCarga","dusTipoCarga");
  if (respuestaValidacion != "ok"){respuestaEstado++;}

  respuestaValidacion =  validar_select(dusPuertoDestino,"dusPuertoDestino","dusPuertoDestino");
  if (respuestaValidacion != "ok"){respuestaEstado++;}

  respuestaValidacion =  validar_select(dusPaisDestino2,"dusPaisDestino","dusPaisDestino");
  if (respuestaValidacion != "ok"){respuestaEstado++;}


  respuestaValidacion =  validar_select(dusPaisAdquisicion2,"dusPaisAdquisicion2","dusPaisAdquisicion");
  if (respuestaValidacion != "ok"){respuestaEstado++;}

  respuestaValidacion =  validar_select(dusCompaniaTrans,"dusCompaniaTrans","dusCompaniaTrans");
  if (respuestaValidacion != "ok"){respuestaEstado++;}

  respuestaValidacion =  validar_select(EmisorDocumentoTransporte,"EmisorDocumentoTransporte","EmisorDocumentoTransporte");
  if (respuestaValidacion != "ok"){respuestaEstado++;}




  if (respuestaEstado  > 0){ return respuestaEstado; }
  */

    //   return respuestaEstado;

    //alert(GlosaPuertoEmbarque51);

    matriz = new Array(1);
    matriz[0] = "actRegDestinoTranporte";
    matriz[1] = "numeroDus";
    matriz[2] = numeroDus;
    matriz[3] = "instructivo";
    matriz[4] = instructivo;
    matriz[5] = "puertoembarque";
    matriz[6] = dusPuerto;
    matriz[7] = "GlosaPuertoEmbarque51";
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

function actAntecedenteFinancieros(instructivo, numeroDus) {
    console.log("Antecedentes Financieros " + instructivo);
    // antecedentes finiancieros

    dusMoneda = $("#dusMoneda").val();
    ModalidadVenta = $("#ModalidadVenta").val();
    ClausulaVentaTransaccion51 = $("#ClausulaVentaTransaccion51").val();
    CodigoFormaPago = $("#CodigoFormaPago").val();
    ValorClausulaVenta = $("#ValorClausulaVenta").val();
    ComisionesEnElExterior = $("#ComisionesEnElExterior").val();
    otrosgastosdeducibles = "0"; //$("#otrosgastosdeducibles").val();
    ValorTotalFOB = "0"; // $("#ValorTotalFOB").val();
    fechapago = ""; //$("#fechapago").val();
    valorliquidoretorno = "0"; // $("#valorliquidoretorno").val();

    otros = $("#ValorTotalFOB").val();

    respuestaEstado = 0;
    /*
  respuestaValidacion = validar_select(dusMoneda, "dusMoneda", "dusMoneda");
  if (respuestaValidacion != "ok") {
    respuestaEstado++;
  }

  respuestaValidacion = validar_select(
    ModalidadVenta,
    "ModalidadVenta",
    "ModalidadVenta"
  );
  if (respuestaValidacion != "ok") {
    respuestaEstado++;
  }

  respuestaValidacion = validar_select(
    ClausulaVentaTransaccion51,
    "ClausulaVentaTransaccion51",
    "ClausulaVentaTransaccion51"
  );
  if (respuestaValidacion != "ok") {
    respuestaEstado++;
  }

  respuestaValidacion = validar_select(
    CodigoFormaPago,
    "CodigoFormaPago",
    "CodigoFormaPago"
  );
  if (respuestaValidacion != "ok") {
    respuestaEstado++;
  }

  respuestaValidacion = validar_select(
    otrosgastosdeducibles,
    "otrosgastosdeducibles",
    "otrosgastosdeducibles"
  );
  */
    /*
  if (respuestaValidacion != "ok") {
    respuestaEstado++;
  }
  */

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

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");

    return respuesta;

    // if (respuestaEstado  > 0){ return respuestaEstado; }

    // return respuestaEstado;

    var datos = new FormData();
    datos.append("actAntecedentesFinancieros", "ok");
    datos.append("numeroDus", numeroDus);
    datos.append("instructivo", instructivo);
    datos.append("dusMoneda", dusMoneda);
    datos.append("ModalidadVenta");
    datos.append("ClausulaVentaTransaccion51");
    datos.append("CodigoFormaPago");
    datos.append("ValorClausulaVenta");
    datos.append("ComisionesEnElExterior");
    datos.append("otrosgastosdeducibles");
    datos.append("ValorTotalFOB");
    datos.append("fechapago");
    datos.append("valorliquidoretorno");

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

// fn act instructivo
//******************************** */
// FUNCIONES ACTUALIZAR INSTRUCTIVO
//******************************** */

function actVB(instructivo, numeroDus) {
    // ACTUALIZAR VISTOS BUENOS

    let largo = itemArr31.length;
    respuestaEstado = 0;
    /*
  respuestaValidacion = validar_select(largo, "vistobueno", "vistobueno");
  if (respuestaValidacion != "ok") {
    respuestaEstado++;
  }
  */

    /*
  if (respuestaEstado > 0) {
    console.log("uno");
    return respuestaEstado;
  }
  */

    contadorvb = 0;
    console.log("Actualizando Vistos Buenos " + instructivo);

    for (var i = 0; i < opcArr3; i++) {
        secuenciavistobueno = itemArr31[i];
        codigovistobueno = itemArr32[i];
        resolucionvistobueno = itemArr33[i];
        glosavistobueno = itemArr34[i];
        serievistobueno = itemArr35[i];
        fechavistobueno = itemArr36[i];

        contadorvb++;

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

        respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
        /*
          var datos = new FormData();
          datos.append("crearVistosBuenos", "ok");
          datos.append("numeroDus", numeroDus);
          datos.append("instructivo", instructivo);
          datos.append("secuenciavistobueno", secuenciavistobueno);
          datos.append("codigovistobueno", codigovistobueno);
          datos.append("resolucionvistobueno", resolucionvistobueno);
          datos.append("glosavistobueno", glosavistobueno);
          datos.append("serievistobueno", serievistobueno);
          datos.append("fechavistobueno", fechavistobueno);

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

          */
    }
}

function actItem(numeroDus, instructivo) {
    // REGISTRAR ITEMS  cajas bruto unodad * cantidad
    console.log("REGISTRAR ITEM");

    let largo = itemArr1.length;
    respuestaEstado = 0;
    /*
  respuestaValidacion = validar_select(largo, "codigoespecie", "codigoespecie");
  if (respuestaValidacion != "ok") {
    respuestaEstado++;
  }
  */
    /*
  if (respuestaEstado > 0) {
    console.log("uno");
    return respuestaEstado;
  }
*/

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

        respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");

        console.log(respuesta);

        regObsItem(numeroDus, instructivo, i, variedad);
        console.log("fin item ver");
    }
}

function actDocTrans(instructivo, numeroDus) {}

function actTotales(instructivo, numeroDus) {
    console.log("Actualizar Totales");

    totalitems = $("#totalitems").val();
    totalbultos = $("#totalbultos").val();
    pesototal = $("#pesototal").val();
    valorfobtotal = $("#valorfobtotal").val();
    segurototal = $("#segurototal").val();
    fletetotal = $("#fletetotal").val();
    valorciftotal = $("#valorciftotal").val();
    obsgenerales = $("#obsgenerales").val();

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

    /*

    var datos = new FormData();
    datos.append("actRegTotales", "ok");
    datos.append("numerodus", numeroDus);
    datos.append("instructivo", instructivo);
    datos.append("totalitems", totalitems);
    datos.append("totalbultos", totalbultos);
    datos.append("pesototal", pesototal);
    datos.append("valorfobtotal", valorfobtotal);
    datos.append("segurototal", segurototal);
    datos.append("fletetotal", fletetotal);
    datos.append("valorciftotal", valorciftotal);
    datos.append("obsgenerales", obsgenerales);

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
        },
    });

    return "ok";

    */
}
//Calculos valores input
function actTotalesCal() {
    suma = 0;

    console.log("largo arreglo " + itemArr5.length);

    for (let i = 0; i < itemArr5.length; i++) {
        console.log("entro a sumar ");
        suma += parseFloat(itemArr5[i]);
        console.log(itemArr5[i]);
    }

    $("#valorfobtotal").val(suma);

    console.log("calculando valores entrada totales " + suma);
}

// REGISTRO BULTOS  PARA DUS
function regBultos(instructivo, numeroDus) {
    console.log("REGISTRAR BULTOS");

    for (var i = 0; i < opcArr2; i++) {
        auxsecuencia = i + 1;
        codigobulto51 = itemArr21[i];
        cantidadbultos = itemArr22[i];
        subcontinente = itemArr23[i];
        nombre = itemArr24[i];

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

        respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
    }

    return "ok";
}
// REGISTRO ITEM PARA DUS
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

//************************************ */
// FIN  FUNCIONES ACTUALIZAR INSTRUCTIVO
//************************************ */

//******************************** */
// LEGALIZACION
//******************************** */
function grabarLegalizacion() {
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
        success: function (respuesta) {},
    });

    return "ok";
}

//******************************** */
// FIN LEGALIZACION
//******************************** */

function grabarSinAduana() {
    console.log("entrando a  grabar sin aduana");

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
            console.log("llego de vuelta");
            //numeroDus = respuesta["detalle"][0].id;
            //console.log(numeroDus);
        },
    });
}

// ACTUALIZAR ESPECIE - VARIEDAD  ---NO MIGRADO GUZZLE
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
// ACTUALIZAR ESPECIE - VARIEDAD
function actCodVariedad() {
    codigo = $("#codigovariedad").val();

    $("#codigoarancel").val(codigo);

    console.log("condigo => " + codigo);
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
/*

$("#IndicaDocumentoParcialDus").change(function(){
  console.log("ingrese ");
});
*/
// BOTON NUEVA INSTRUCTIVOEMBARQUE
function nuevoInstructivoEmbarque22(id) {
    window.location = "instructivoembarque-create-" + id;
}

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
    nuevoBooking = $("#nuevoBooking").val();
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
            console.log(numeroDus);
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
            console.log(respuesta);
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
            console.log(respuesta);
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
            console.log(respuesta);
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
            console.log(respuesta);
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
            console.log(respuesta);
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
    $("#resolucionvistobueno").val(vistobueno);
    $("#glosavistobueno").val(vistobueno);

    // alert(vistobueno +" "+ idvistobueno);
}

/********************************************/
/*** CREACION INSTRUCTIVO DE EMBARQUE GZ ****/
/********************************************/
function grabarCrearInstructivo() {
    console.log("=> inicio proceso grabar nuevo instructivo ");
    numeroDus = 0;
    ot = $("#ot").val();
    interno = "0";

    // Obtener nuevo numero intructivo de embarque

    cantidad = 0;
    cantidad = validarNuevoIns();

    if (cantidad > 0) {
        return;
    }

    nroInstructivo = obtNroInst();

    if(typeof nroInstructivo === 'object' && nroInstructivo.status === 403) {
        Swal.fire({
            icon: 'error',
            title: 'Acción Bloqueada',
            text: nroInstructivo.detalle
        });
        return;
    }

    console.log("Nuevo numero de instructivo " + nroInstructivo);
    resp1 = nuevaCabecera(nroInstructivo);
    console.log("Respuesta Cabecera " + resp1);

    resp2 = nuevoExportador(nroInstructivo);

    resp3 = nuevoConsignatario(nroInstructivo);

    resp5 = nuevoDocTransporte(nroInstructivo);

    resp6 = nuevoDestinoTranporte(nroInstructivo);

    resp7 = nuevoAntecedentesFinancieros(nroInstructivo);

    resp8 = nuevoTotales(nroInstructivo);

    window.location = "instructivoembarque-update-" + nroInstructivo;

    return;

    booking = $("#booking").val();
    nombre = $("#nombrecorto").val();
    // REGISTRAR ITEMS
    console.log("REGISTRAR ITEM");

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
                console.log(respuesta);
            },
        });
    }

    // REGISTRAR BULTOS

    console.log("REGISTRAR BULTOS");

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

    // GRABAR VISTOS BUENOS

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
            console.log(respuesta);
        },
    });

    console.log("fin  Crear Instructivo de Embarque");

    //CARGA
    window.location = "instructivoembarque-update-" + instructivo;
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

    respuestaValidacion = validar_select(
        dusReferencia,
        "Referencia",
        "Referencia"
    );
    if (respuestaValidacion != "") {
        respuestaEstado++;
    }

    respuestaValidacion = validar_select(
        CodigoDespachador,
        "dusAgente",
        "dusAgente"
    );
    if (respuestaValidacion != "") {
        respuestaEstado++;
    }

    respuestaValidacion = validar_select(
        numerointernodepacho,
        "numerointernodepacho",
        "numerointernodepacho"
    );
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

function nuevoTotales(nroInstructivo) {
    console.log("REGISTRAR TOTALES");
    numeroDus = "0";
    totalitems = "0"; //$("#totalitems").val();
    totalbultos = "0"; // $("#totalbultos").val();
    pesototal = "0"; //$("#pesototal").val();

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

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");

    /*
    var datos = new FormData();
    datos.append("crearRegTotales", "ok");
    datos.append("numeroDus", numeroDus);
    datos.append("instructivo", nroInstructivo);
    datos.append("totalitems", totalitems);
    datos.append("totalbultos", totalbultos);
    datos.append("pesototal", pesototal);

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
    */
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

    console.log("genero antecedentes financieros ");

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
    CodigoPaisCompaniaTransportadora51 = $(
        "#dusCompaniaTrans  option:selected"
    ).attr("pais");

    NombreCompaniaTransportadora = $("#NombreCompaniaTransportadora").val();
    RUTCompaniaTransportadora = $("#dusCompaniaTrans  option:selected").attr(
        "rut"
    );
    EmisorDocumentoTransporte = $(
        "#EmisorDocumentoTransporte option:selected"
    ).text();
    RUTEmisorDocumentoTransporte = $(
        "#EmisorDocumentoTransporte  option:selected"
    ).attr("rut");

    matriz = new Array(1);
    matriz[0] = "crearRegDestinoTranporte";
    matriz[1] = "numeroDus";
    matriz[2] = numeroDus;
    matriz[3] = "instructivo";
    matriz[4] = nroInstructivo;
    matriz[5] = "puertoembarque";
    matriz[6] = dusPuerto;
    matriz[7] = "GlosaPuertoEmbarque51";
    matriz[8] = GlosaPuertoEmbarque51;
    matriz[9] = "dusRegion";
    matriz[10] = dusRegion;
    matriz[11] = "dusTipoCarga";
    matriz[12] = dusTipoCarga;
    matriz[13] = "dusViaTransporte";
    matriz[14] = dusViaTransporte;
    matriz[15] = "dusPuertoDestino";
    matriz[16] = dusPuerto;
    matriz[17] = "CodigoPuertoDeDesembarque51";
    matriz[18] = CodigoPuertoDeDesembarque51;
    matriz[19] = "GlosaPuertoDesembarque51";
    matriz[20] = GlosaPuertoDesembarque51;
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
}

function nuevoDocTransporte(nroInstructivo) {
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

    console.log("Documento de Transporte");
}

function nuevoConsignatario(nroInstructivo) {
    //CONSIGNATARIO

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

    console.log("genero consignatario ");
}

function nuevoExportador(instructivo) {
    // EXPORTADOR
    console.log("genero exportador ");

    idagente = $("#dusAgente  option:selected").attr("value2");
    dusAgentenombre = $("#dusAgente option:selected").text();
    CodigoDespachador = $("#CodigoDespachador").val();

    dusExportador = $("#dusExportador").val();
    dusReferencia = $("#Referencia").val();

    CodigoTipoDocumentoIdentificacion = "3";
    RutExportador = $("#RutExportador").val();
    NombreExportador = $("#dusExportador option:selected").text();
    ApellidoExportador = ".";
    //comuna = $("#dusComunaExportador").val();
    comuna = $("#dusExportador  option:selected").attr("value-comuna");
    direccion = $("#dusExportador  option:selected").attr("value-direccion");
    booking = $("#booking").val();
    porcentaje = $("#porcentaje").val();
    nombre = "no";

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
    matriz[14] = NombreExportador;
    matriz[15] = "ApellidoExportador";
    matriz[16] = ApellidoExportador;
    matriz[17] = "comuna";
    matriz[18] = comuna;
    matriz[19] = "booking";
    matriz[20] = booking;
    matriz[21] = "nombre";
    matriz[22] = nombre;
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

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");

    return respuesta["detalle"][0].id;
}

function nuevaCabecera(instructivo) {
    console.log("=> creacion de cabecera " + instructivo);
    numeroDus = "0";
    TipoEnvio = "AT";
    CodigoDespachador = $("#CodigoDespachador").val();
    CodigoOficinaAduana = $("#CodigoOficinaAduana").val();
    CodigoTipoOperacion = "200";
    IndicaDocumentoParcialDus = "NO";
    numerointernodepacho = $("#numerointernodepacho").val();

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

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");

    return respuesta["detalle"][0].id;
}

function obtNroInst() {
    ot = $("#ot").val();
    interno = "0";

    matriz = new Array(1);
    matriz[0] = "crearRegDus";
    matriz[1] = "ot";
    matriz[2] = ot;
    matriz[3] = "interno";
    matriz[4] = interno;

    respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");
    if(respuesta && respuesta["status"] === 403) {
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

/*************************************/
/******FIN CREAR NUEVO INSTRUCTIVO ***/
/*************************************/

$("#modInstructivoEmbarqueBloque").ready(function () {
    instructivo = $("#instructivo").val();
});

function validaDus() {
    respuesta = "no";

    //ENCABEZDO
    TipoEnvio = $("#TipoEnvio").val();
    CodigoOficinaAduana = $("#CodigoOficinaAduana").val();
    CodigoTipoOperacion = $("#CodigoTipoOperacion").val();
    numerointernodepacho = $("#numerointernodepacho").val();
    numeroparcial = $("#numeroparcial").val();
    totalparcial = $("#totalparcial").val();
    porcentaje = $("#porcentaje").val();
    CodigoDespachador = $("#CodigoDespachador").val();

    return respuesta;
}
//CREAR DUS
//CREAR DUS
function grabarCreacionDusPrimer() {
    ot = $("#ot").val();
    interno = $("#interno").val();
    instructivo = $("#instructivo").val();
    codigoTipoOperacion = $("#CodigoTipoOperacion").val();

    // Si es Exportación de Servicios (202), pedimos datos de Factura
    if (codigoTipoOperacion == "202") {
        Swal.fire({
            title: 'Datos de Factura de Exportación',
            html: `
                <div class="text-left" style="text-align: left;">
                    <label class="form-label">Número de Factura</label>
                    <input id="swal-factura-numero" class="form-control" placeholder="Ej: 39" style="margin-bottom: 10px;">
                    <label class="form-label">Fecha de Factura</label>
                    <input id="swal-factura-fecha" type="date" class="form-control" value="${new Date().toISOString().split('T')[0]}">
                </div>
            `,
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Enviar DUS',
            cancelButtonText: 'Cancelar',
            preConfirm: () => {
                const numero = document.getElementById('swal-factura-numero').value;
                const fecha = document.getElementById('swal-factura-fecha').value;
                if (!numero || !fecha) {
                    Swal.showValidationMessage('Por favor ingrese número y fecha');
                }
                return { numero: numero, fecha: fecha };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                ejecutarEnvioDUS(interno, instructivo, result.value.numero, result.value.fecha);
            }
        });
    } else {
        ejecutarEnvioDUS(interno, instructivo, "", "");
    }
}

function ejecutarEnvioDUS(interno, instructivo, factura_numero, factura_fecha) {
    var datos = new FormData();
    datos.append("primerEnvio", "ok");
    datos.append("interno", interno);
    datos.append("instructivo", instructivo);
    datos.append("factura_numero", factura_numero);
    datos.append("factura_fecha", factura_fecha);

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
            const cd_error = data.cd_error;
            const txt_error = data.txt_error;
            const codigo = (data.respuesta && data.respuesta.codigo) ? data.respuesta.codigo : "";
            const emisor = (data.respuesta && data.respuesta.emisor) ? data.respuesta.emisor : "";
            const fechaHora = (data.respuesta && data.respuesta.fechaHora) ? data.respuesta.fechaHora : "";

            titulo = "Respuesta Aduana Generar DUS";
            mns = "Codigo error =>" + cd_error + "<br> Texto =>" + txt_error + "<br> codigo =>" + codigo + "<br> emisor =>" + emisor + "<br> fechaHora =>" + fechaHora;
            mnsActOk(titulo, mns, "no");
        }
    });
}

            /*
      console.log("1- vuelvo del primer envio ");
      console.log(respuesta);
      console.log(respuesta["txt_error"]);
      if (respuesta["txt_error"] == "OK") {
        auxerror = respuesta["respuesta"];
        if (auxerror["glosa"] != "undefined") {
          alert(auxerror["glosa"]);
        }
      }
        */
            // console.log("1 =>" + respuesta["txt_error"]);
            // console.log("2 =>" + respuesta);
            // grabarNI2();
        },
    });
}

/** CONSULTA DU ADUANA */
function consultaDus(opc) {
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

                    try {
                        const errores = data.respuesta.errores.error;

                        // Contar la cantidad de errores
                        let cantidadErrores;
                        if (Array.isArray(errores)) {
                            cantidadErrores = errores.length;
                        } else {
                            cantidadErrores = 0; // Asumiendo que siempre hay al menos un error
                        }

                        alert("Cantidad errores " + cantidadErrores);

                        if (cantidadErrores > 0) {
                            const errores = data.respuesta.errores.error;

                            // Generar la cadena HTML para los errores
                            let htmlString = '<div id="erroresContainer">';

                            errores.forEach((error) => {
                                htmlString += '<ul class="error">';
                                htmlString += `<li>Código de Error: ${error.codigoError}</li>`;
                                htmlString += `<li>Descripción del Error: ${error.glosaError}</li>`;
                                htmlString += "</ul>";
                            });

                            htmlString += "</div>";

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
                    alert("=>" + txt_error + "<=");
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
                        instructivo = $("#instructivo").val();
                        regaceptadus(
                            interno,
                            data.respuesta.numeroIntDespacho,
                            data.respuesta.numeroIdent,
                            data.respuesta.dvNumeroIdent,
                            data.respuesta.fechaAcept,
                            data.respuesta.numeroEncriptado,
                            instructivo
                        );

                        titulo = "Respuesta Aduana Consulta Dus DUS";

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

                    alert(det);
                }
            },
        });
    }

    if (opc == "2") {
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
            success: function (respuesta) {
                if (opc == "2") {
                    console.log("respuesta obtener envio");
                    console.log(respuesta["cd_error"]);
                    console.log(respuesta["txt_error"]);
                    console.log(respuesta["respuesta"].numeroIntDespacho);
                    console.log(respuesta["respuesta"].numeroIdent);
                    console.log(respuesta["respuesta"].dvNumeroIdent);
                    console.log(respuesta["respuesta"].fechaAcept);
                    console.log(respuesta["respuesta"].estado);
                    console.log(respuesta["respuesta"].numeroEncriptado);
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

                    alert(det);
                }
            },
        });
    }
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
    var datos = new FormData();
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
            // console.log("=>" + respuesta);
            //  window.location = "ordentrabajo-read-" + ot;
        },
    });
}

function grabarNI2() {
    interno = $("#interno").val();
    instructivo = $("#instructivo").val();

    ot = $("#ot").val();

    console.log(ot);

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
            console.log("respuesta obtener envio");

            console.log(respuesta["cd_error"]);

            console.log(respuesta["txt_error"]);

            console.log(respuesta["respuesta"].numeroIntDespacho);

            console.log(respuesta["respuesta"].numeroIdent);

            console.log(respuesta["respuesta"].dvNumeroIdent);

            console.log(respuesta["respuesta"].estado);

            console.log(respuesta["respuesta"].numeroEncriptado);

            /// console.log(respuesta["respuesta"]["errores"]["error"].codigoError);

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
                    // console.log("=>" + respuesta);
                    window.location = "ordentrabajo-read-" + ot;
                },
            });
        },
    });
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
                    console.log(
                        respuesta[i].variedad +
                            "-" +
                            respuesta[i].item +
                            "-" +
                            respuesta[i].codigoobservacion +
                            "-" +
                            respuesta[i].glosaobservacion +
                            "-" +
                            respuesta[i].valorobservacion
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

//Carga Arreglos para despliegue /item bultos vb
function detArchivo() {
    instructivo = $("#instructivo").val();

    // obtener consignatarios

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

                    itemArrE[opcArr1] = respuesta[i].estado;

                    //obtener obs del item
                    //   obtObsItem(instructivo, respuesta[i].nombrevariedad, i);

                    opcArr1++;
                }

                console.log();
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
            console.log(respuesta);
            console.log(respuesta.status);
            opcArr2 = 0;
            if (respuesta.status != "404") {
                for (var i in respuesta) {
                    itemArr21[opcArr2] = respuesta[i].codigobulto51;
                    itemArr22[opcArr2] = respuesta[i].cantidadbultos;
                    itemArr23[opcArr2] = respuesta[i].subcontinente;
                    itemArr24[opcArr2] = respuesta[i].nombre;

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
}

function actIntructivoConDus() {}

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
    console.log(
        "obtener agente para instructivo de embarque a partir de puerto y exprtador: " +
            puerto +
            "-" +
            exportador
    );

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
                console.log("respuesta = > " + respuesta["status"]);
                alert("No existe agente asociado a puerto");
                resp = "no";
                $("#codigoAgente").val("0");
                $("#dusAgente").val("0");
                console.log("El valor  :" + resp);
                return resp;
            } else {
                //   alert( respuesta["detalle"][0].agente);
                resp = respuesta["detalle"][0].agente;
                console.log("El valor  :" + resp);
                $("#codigoAgente").val(resp);
                $("#dusAgente").val(resp);
                return resp;
            }
        },
    });
}
// NAVEGACION INSTRUCTIVO DE EMBARQUE
$("#dusPuerto").on("change", function (event) {
    console.log(" puerto inst");

    const select = $(event.target);
    const puerto = select.val();
    const exportador = $("#dusExportador").val();

    console.log("El valor seleccionado es:" + puerto + "-" + exportador);

    if (exportador != "0") {
        recDusPuerto();

        //obtener agente
        auxagente = obtAgenteInstructivo(puerto, exportador);
        console.log("El valor respuesta :" + auxagente);

        //actualizar agente
        // if (auxagente != "no"){ $("#codigoAgente").val(auxagente);}
    } else {
        select.val("0");
        alert("debe selecionar exportador antes de seleccionar puerto");
    }
});

function recDusExportador() {
    cliente = $("#dusExportador").val();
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
            console.log(
                "Comuna Exportador =>" + respuesta["detalle"][0].comuna + "<="
            );
            $("#CodigoTipoDocumentoIdentificacion").val("3");
            $("#RutExportador").val(respuesta["detalle"][0].rut); //+ "-" + respuesta["detalle"][0].dv
            $("#NombreExportador").val(respuesta["detalle"][0].razon);
            $("#ApellidoExportador").val(".");
            $("#dusComunaExportador").val(respuesta["detalle"][0].codigocomuna);
            $("#nombrecorto").val(respuesta["detalle"][0].nombre);
            $("#direccion").val(respuesta["detalle"][0].direccion);
        },
    });
}

function recDusConsignatario() {
    aux = $("#dusConsignatario option:selected").text();

    $("#NombreConsignatario").val(aux);
}

function recDusPuerto() {
    puerto = $("#dusPuerto").val();

    var datos = new FormData();
    datos.append("obtenerPuerto", "ok");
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
            $("#CodigoPuertoEmbarque51").val(respuesta["detalle"][0].codigo);
            $("#GlosaPuertoEmbarque51").val(respuesta["detalle"][0].nombre);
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

    var datos = new FormData();
    datos.append("obtenerPuerto", "ok");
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
            $("#CodigoPuertoDeDesembarque51").val(
                respuesta["detalle"][0].codigo
            );
            $("#GlosaPuertoDesembarque51").val(respuesta["detalle"][0].nombre);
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
            $("#NombreCompaniaTransportadora").val(
                respuesta["detalle"][0].nombre
            );
            //  $("#CodigoPaisCompaniaTransportadora51").val(respuesta["detalle"][0].codigo);
            $("#RUTCompaniaTransportadora").val(respuesta["detalle"][0].rut);
            //  $("#EmisorDocumentoTransporte").val(respuesta["detalle"][0].nombre);
            // $("#RUTEmisorDocumentoTransporte").val(respuesta["detalle"][0].rut);
            $("#CodigoPaisCompaniaTransportadora51").val(
                respuesta["detalle"][0].pais
            );
            $("#CodigoEmisorDocumentoTransporte").val(
                respuesta["detalle"][0].pais
            );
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

    /*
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
      $("#NombreCompaniaTransportadora").val(respuesta["detalle"][0].nombre);
      //  $("#CodigoPaisCompaniaTransportadora51").val(respuesta["detalle"][0].codigo);
      $("#RUTCompaniaTransportadora").val(respuesta["detalle"][0].rut);
      //  $("#EmisorDocumentoTransporte").val(respuesta["detalle"][0].nombre);
      // $("#RUTEmisorDocumentoTransporte").val(respuesta["detalle"][0].rut);
      $("#CodigoPaisCompaniaTransportadora51").val(
        respuesta["detalle"][0].pais
      );
      $("#CodigoEmisorDocumentoTransporte").val(respuesta["detalle"][0].pais);
    },
  });
  */
    /*
  id = $("#EmisorDocumentoTransporte").val();

  //OBTENER  CABECERA
  var datos = new FormData();
  datos.append("obtCompaniastransportadoras", "ok");
  datos.append("id", id);
  $.ajax({
    url: "ajax/companiastransportadoras.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      //   $("#NombreCompaniaTransportadora").val(respuesta["detalle"][0].nombre);
      //  $("#CodigoPaisCompaniaTransportadora51").val(respuesta["detalle"][0].codigo);
      //  $("#RUTCompaniaTransportadora").val(respuesta["detalle"][0].rut);
      //   $("#EmisorDocumentoTransporte").val(respuesta["detalle"][0].nombre);
      $("#RUTEmisorDocumentoTransporte").val(respuesta["detalle"][0].rut);
      $("#CodigoPaisCompaniaTransportadora51").val(
        respuesta["detalle"][0].pais
      );
    },
  });
  */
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

            /*

           $("#TipoEnvio").val(respuesta["detalle"][0].tipoenvio);
           $("#CodigoDespachador").val(respuesta["detalle"][0].codigodespachador);
           $("#CodigoOficinaAduana").val(respuesta["detalle"][0].codigooficinaaduana);
           $("#CodigoTipoOperacion").val(respuesta["detalle"][0].codigotipooperacion);
           $("#IndicaDocumentoParcialDus").val(respuesta["detalle"][0].indicadocumentoparcialdus);
   */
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

            /*
           $("#TipoEnvio").val(respuesta["detalle"][0].tipoenvio);
           $("#CodigoDespachador").val(respuesta["detalle"][0].codigodespachador);
           $("#CodigoOficinaAduana").val(respuesta["detalle"][0].codigooficinaaduana);
           $("#CodigoTipoOperacion").val(respuesta["detalle"][0].codigotipooperacion);
           $("#IndicaDocumentoParcialDus").val(respuesta["detalle"][0].indicadocumentoparcialdus);
         */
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
            console.log(respuesta);

            for (i = 0; i < respuesta.length; i++) {
                console.log(respuesta[i].id);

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

function btnItems() {}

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
