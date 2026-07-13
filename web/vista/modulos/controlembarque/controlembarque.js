function agregarVariadad() {
    $("#modalNuevoDetalle").modal("show");
}

function agregarVariedad() {
    indice = $("#indice").val();
    codigo = $("#variedades").val();
    cajasdet = $("#cajasdet").val();
    totalkndet = $("#totalkndet").val();
    totalkbdet = $("#totalkbdet").val();

    aleatorio = $("#aleatorio").val();

    especie = $("#especies option:selected").text();
    variedad = $("#variedades option:selected").text();

    matriz = new Array(1);
    matriz[0] = "nuevoDetallevariedad";
    matriz[1] = "indice";
    matriz[2] = indice;
    matriz[3] = "variedad";
    matriz[4] = variedad;
    matriz[5] = "cajasdet";
    matriz[6] = cajasdet;
    matriz[7] = "totalkndet";
    matriz[8] = totalkndet;
    matriz[9] = "totalkbdet";
    matriz[10] = totalkbdet;
    matriz[11] = "especie";
    matriz[12] = especie;
    matriz[13] = "codigo";
    matriz[14] = codigo;
    matriz[15] = "cabecera";
    matriz[16] = aleatorio;

    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");
    $("#modalNuevoDetalle").modal("hide");
    cargadetallevariedad();


}

function cargadetallevariedad() {
    indice = $("#indice").val();
    aleatorio = $("#aleatorio").val();

    // Crea la matriz de datos para la llamada AJAX
    matriz = new Array(1);
    matriz[0] = "obtdetallevariedad";
    matriz[1] = "id";
    matriz[2] = aleatorio;

    // Realiza la llamada AJAX para obtener los datos de control de embarque
    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    // Verificar si hay datos válidos
    if ("status" in respuesta || !respuesta || Object.keys(respuesta).length === 0) {
        // Inicializar tabla vacía
        const headers = [
            "Especie",
            "Variedad",
            "Codigo",
            "Cajas",
            "K. Netos",
            "K. Brutos",
        ];
        const tabladsp = initTableHTML("#tablaDetalleVariedades", headers, []);

        // Limpiar totales
        $("#cajas").val(0);
        $("#totalkn").val(0);
        $("#totalkb").val(0);
        return;
    }

    // Preparar datos para la tabla
    const headers = [
        "Especie",
        "Variedad",
        "Codigo",
        "Cajas",
        "K. Netos",
        "K. Brutos",
    ];
    const datos = [];
    let cajas = 0;
    let totalkn = 0;
    let totalkb = 0;

    // Procesar datos de respuesta
    Object.keys(respuesta).forEach((clave) => {
        const fila = respuesta[clave];

        // Crear botones de acción
        const detDepBorrar = `<button class="btn btn-datatable btn-icon bg-danger text-white" type="button" onclick="btnEliVariedad(${fila.id})"><i data-feather="trash-2"></i></button>`;
        const detDepActualizar = `<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActdet(${fila.id})"><i data-feather="edit"></i></button>`;

        // Agregar fila de datos
        datos.push([
            truncarTexto(fila.especie, 25),
            truncarTexto(fila.variedad, 35),
            fila.codigo,
            fila.cajas,
            parseFloat(fila.kilosn || 0).toFixed(2), // Kilos Netos
            parseFloat(fila.kilosb || 0).toFixed(2), // Kilos Brutos
            detDepActualizar + " " + detDepBorrar,
        ]);

        // Calcular totales
        cajas += parseInt(fila.cajas) || 0;
        totalkn += parseFloat(fila.kilosn) || 0;
        totalkb += parseFloat(fila.kilosb) || 0;
    });

    // Inicializar tabla HTML con datos
    const tabladsp = initTableHTML("#tablaDetalleVariedades", headers, datos);

    // Actualizar totales en el formulario
    $("#cajas").val(cajas);
    $("#totalkn").val(totalkn.toFixed(2));
    $("#totalkb").val(totalkb.toFixed(2));
}

function btnActdet(id) {
    $("#modalActDetalle").modal("show");

    matriz = new Array(1);
    matriz[0] = "obtControldetalledet";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    $("#variedadmod").val(respuesta["detalle"][0].variedad);
    $("#cajasdetmod").val(respuesta["detalle"][0].cajas);
    $("#totalkndetmod").val(parseFloat(respuesta["detalle"][0].kilosn || 0).toFixed(2));
    $("#totalkbdetmod").val(parseFloat(respuesta["detalle"][0].kilosb || 0).toFixed(2));

    $("#iddetallemod").val(respuesta["detalle"][0].id);

    $("#variedadesmod option:contains('" + respuesta["detalle"][0].variedad + "')").prop("selected", true);
}

function actualizarVariedad() {
    indice = $("#iddetallemod").val();
    codigo = $("#variedadesmod").val();
    cajasdet = $("#cajasdetmod").val();
    totalkndet = $("#totalkndetmod").val();
    totalkbdet = $("#totalkbdetmod").val();

    variedad = $("#variedadesmod option:selected").text();

    matriz = new Array(1);
    matriz[0] = "actDetallevariedad";
    matriz[1] = "id";
    matriz[2] = indice;
    matriz[3] = "variedad";
    matriz[4] = variedad;
    matriz[5] = "cajasdet";
    matriz[6] = cajasdet;
    matriz[7] = "totalkndet";
    matriz[8] = totalkndet;
    matriz[9] = "totalkbdet";
    matriz[10] = totalkbdet;
    matriz[11] = "codigo";
    matriz[12] = codigo;

    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");
    $("#modalActDetalle").modal("hide");
    cargadetallevariedad();

    // ACT VALORES
    /*
     cajas   = parseInt($("#cajas").val());
     totalkn = parseInt($("#totalkn").val());
     totalkb = parseInt($("#totalkb").val());

     cajas = parseInt(cajasdet) + parseInt($("#cajas").val());

     totalkn = parseInt(totalkndet) + parseInt($("#totalkn").val());

     totalkb  = parseInt(totalkbdet)  + parseInt($("#totalkb").val());

     $("#cajas").val(cajas);
     $("#totalkn").val(totalkn);
     $("#totalkb").val(totalkb);

      */
}

function btnEliVariedad(id) {
    $("#modalNuevoDetalle").modal("hide");
    matriz = new Array(1);
    matriz[0] = "eliminarcontroldetalle";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    cargadetallevariedad();
}

function btnactcuadrar() {
    $("#modalCuadrar").modal("show");

}

function btndesactcuadrar() {
    $("#modalDesCuadrar").modal("show");

}

function actCuadraturades() {

    id = $("#indice").val();

    matriz = new Array(1);
    matriz[0] = "actCuadrar";
    matriz[1] = "id";
    matriz[2] = id;
    matriz[3] = "estado";
    matriz[4] = "1";
    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    window.location = "controlembarque-guias-" + id;


}
function actCuadratura() {
    id = $("#indice").val();
    $("#modalCuadrar").modal("hide");

    cantidadposible = parseInt($("#cantidadposible").val()) || 0;
    cantidadusada = parseInt($("#cantidadusada").val()) || 0;

    // Lógica estricta: Si la cantidad es inferior, se bloquea la cuadratura.
    if (cantidadusada < cantidadposible) {
        let msgError = "La cantidad detectada (" + cantidadusada + ") es inferior a la asignada en el instructivo (" + cantidadposible + ").<br><br><b>No se puede cuadrar el embarque hasta cumplir la carga declarada.</b>";
        mnsValidacionCampos("Error de Cuadratura", msgError, "");
        return;
    } else {
        ejecutarCuadratura(id);
    }
}

/**
 * Encapsula la llamada AJAX para cuadrar el embarque y redireccionar.
 */
function ejecutarCuadratura(id) {
    let matriz = new Array(1);
    matriz[0] = "actCuadrar";
    matriz[1] = "id";
    matriz[2] = id;
    matriz[3] = "estado";
    matriz[4] = "2";
    let respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    window.location = "controlembarque-guias-" + id;
}



function toggleNavPanelControlGuias(opc) {
    const navs = ["#nav1", "#nav2"];
    const ps = ["#p1", "#p2"];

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

    // Ajustar tablas DataTable en el panel activo
    ajustarTablasEnPanel(`#nav${opc}`);
}

// Llama a la función al cargar la página
document.addEventListener("DOMContentLoaded", () => {
    toggleNavPanelControlGuias(null);
});

function dspVariedades() {
    indice = $("#indice").val();
    $("#variedades").empty();
    especies = $("#especies").val();

    matriz = new Array(1);
    matriz[0] = "obtcontrolembarqueespecies2";
    matriz[1] = "id";
    matriz[2] = indice;

    // respuesta = callAjaxSelectID(matriz, "app/ajax/controlembarque.ajax.php");

    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    // $("#variedades").append(respuesta);
    aux = '<option value="0">Seleccione</option>';
    for (let i = 0; i < respuesta.length; i++) {
        const objeto = respuesta[i];
        // console.log(objeto.id);
        // console.log(objeto.nombreespecie);
        if (especies == objeto.nombreespecie) {
            aux =
                aux +
                '<option value="' +
                objeto.codigoarancel +
                '">' +
                objeto.nombrevariedad +
                "</option>";
        }

        // Accede a otras propiedades del objeto como necesites
    }

    $("#variedades").append(aux);

    $("#variedadesmod").append(aux);
}

function dspVariedadesupd() {

    indice = $("#indice").val();
    $("#variedades").empty();
    especies = $("#especies").val();

    matriz = new Array(1);
    matriz[0] = "obtctrvariedadesupd";
    matriz[1] = "id";
    matriz[2] = indice;

    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");


    aux = '<option value="0">Seleccione</option>';
    for (let i = 0; i < respuesta.length; i++) {
        const objeto = respuesta[i];
        if (especies == objeto.nombreespecie) { aux = aux + '<option value="' + objeto.codigoarancel + '">' + objeto.nombrevariedad + "</option>"; }
    }

    $("#variedades").append(aux);
    $("#variedadesmod").append(aux);
}

function cargaControlembarque() {
    // 1. Obtener fechas de los inputs
    let fechaInicio = $("#fechaInicioCE").val();
    let fechaFin = $("#fechaFinCE").val();

    // 2. Si están vacías, establecer los últimos 3 meses por defecto
    if (!fechaInicio || !fechaFin) {
        const hoy = new Date();
        const haceTresMeses = new Date(hoy);
        haceTresMeses.setMonth(hoy.getMonth() - 3);

        const formatear = (d) => {
            const año = d.getFullYear();
            const mes = String(d.getMonth() + 1).padStart(2, "0");
            const dia = String(d.getDate()).padStart(2, "0");
            return `${año}-${mes}-${dia}`;
        };

        fechaInicio = formatear(haceTresMeses);
        fechaFin = formatear(hoy);

        $("#fechaInicioCE").val(fechaInicio);
        $("#fechaFinCE").val(fechaFin);
    }

    // Inicializa la tabla DataTable, destruyendo cualquier instancia existente
    let tabladsp = initDataTable("#tablaDetalle");
    tabladsp.clear().draw();

    // Crea la matriz de datos para la llamada AJAX
    matriz = new Array(1);
    matriz[0] = "obtcontrolembarque";
    matriz[1] = "fechaInicio";
    matriz[2] = fechaInicio;
    matriz[3] = "fechaFin";
    matriz[4] = fechaFin;

    // Realiza la llamada AJAX para obtener los datos de control de embarque
    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    // Obtiene las claves de los datos recibidos
    let claves = Object.keys(respuesta);

    // Limpia la tabla antes de agregar nuevos datos
    // tabladsp.clear().draw(); // Ya se hizo arriba
    auxstatus = "";

    // Itera sobre cada clave de la respuesta

    if ("status" in respuesta) {
    } else {
        for (let i = 0; i < claves.length; i++) {
            let clave = claves[i];

            detDepBorrar =
                '<button class="btn btn-datatable btn-icon text-danger ms-2" type="button" onclick="btnEliControlembarque(' +
                respuesta[clave].id +
                ')">ELIMINAR</button>';
            detDepLeer =
                '<button class="btn btn-outline-secondary btn-xs ms-2" type="button" onclick="btnVerControlembarque(' +
                respuesta[clave].id +
                ')">VER</button>';
            detDepActualizar =
                '<button class="btn btn-blue btn-xs" type="button" onclick="btnActControlembarque(' +
                respuesta[clave].id +
                ')">EDITAR</button>';

            // Verifica si se deben mostrar los botones de acción (puede personalizarse según las necesidades)
            auxDspBorrar = "1";
            auxDspActualizar = "1";
            auxDspLeer = "1";

            if (auxDspBorrar == "1") {
                detDepBorrar =
                    ' <button class="btn btn-datatable btn-icon text-danger ms-2" type="button" onclick="btnEliControlembarque(' +
                    respuesta[clave].id +
                    ')">ELIMINAR</button>';
            } else {
                detDepBorrar = "";
            }

            if (auxDspLeer == "1") {
                detDepLeer = '<button class="btn btn-outline-secondary btn-xs ms-2" type="button" onclick="btnVerBanco(' +
                    respuesta[clave].id + ')">VER</button>';
            } else {
                detDepLeer = "";
            }

            detDepActualizar =
                '<button class="btn btn-blue btn-xs" type="button" onclick="btnGuiaControlembarque(' +
                respuesta[clave].declaracion +
                ')">EDITAR</button>';
            detDepLeer = "";

            // Añade la fila a la tabla si el despacho aduanero es válido
            //  if ( respuesta[clave].aduanadespacho != "" &&  respuesta[clave].aduanadespacho != "undefined" ) {

            // Obtener estado de la carga según actCuadratura()
            // Estado "2" = CUADRADO, Estado "1" = POR LIQUIDAR
            let estado = respuesta[clave].estado;
            let estadoCarga =
                estado == "2"
                    ? "<span class='text-xs text-success'>CUADRADO</span>"
                    : "<span class='text-xs text-danger'>POR LIQUIDAR</span>";
            console.log("Estado carga:", estado, "→", estadoCarga);

            tabladsp.row
                .add([
                    respuesta[clave].id,
                    estadoCarga,
                    respuesta[clave].nombrecliente,
                    respuesta[clave].nombreconsignatario || "N/A",
                    respuesta[clave].manifiesto,
                    respuesta[clave].nombrenave,
                    respuesta[clave].nombrepuerto,
                    detDepActualizar,
                ])
                .draw(false);
        }

        // Reemplaza los íconos con Feather Icons después de que DataTables haya renderizado
        setTimeout(() => {
            feather.replace();
        }, 100);
    }
}

/**
 * Redirige a la vista de creación de Encabezado de Control de Embarque.
 * Valida previamente que la cantidad usada no exceda la cantidad declarada.
 */
function btnEncabezadoControlembarque() {
    let cantUsada = parseInt($("#cantidadusada").val()) || 0;
    let cantPosible = parseInt($("#cantidadposible").val()) || 0;

    // Lógica inteligente: Validamos si se alcanzó el límite de unidades declaradas.
    // Para contenedores (Tipo 2), permitimos múltiples guías libremente ya que una unidad física puede tener varios documentos.
    if (cantPosible > 0 && cantUsada >= cantPosible) {
        if (typeof auxtipo !== "undefined" && auxtipo == "2") {
            // Permitimos continuar sin bloqueos para contenedores.
        } else {
            // Para otros tipos, cambiamos el bloqueo por una confirmación para mayor flexibilidad.
            if (!confirm("Atención: Se ha alcanzado el límite de unidades declaradas (" + cantPosible + ").\n\n¿Deseas agregar una nueva guía de todas formas?")) {
                return;
            }
        }
    }

    id = $("#indice").val();
    window.location = "controlembarque-encabezado-" + id;
}



function btnDetControlembarque(id) {
    id2 = $("#indice").val();
    window.location = "controlembarque-encabezadoupdate-" + id + "-" + id2;
}

function btnDetControlembarqueVer(id) {
    id2 = $("#indice").val();
    window.location = "controlembarque-encabezadover-" + id + "-" + id2;
}

function btnGuiaControlembarque(id) {
    window.location = "controlembarque-guias-" + id;
}

function cargaControlembarqueDetalle() {
    id = $("#indice").val();

    // Evitar llamada AJAX si el ID es nulo o indefinido
    if (!id || id === "undefined") {
        $("#tablaDetalleDet").html('<div class="alert alert-warning">No hay ID válido para cargar el detalle.</div>');
        return;
    }

    // Destruir instancia DataTable si ya existe en la tabla interna
    if ($.fn.DataTable.isDataTable("#tablaDetalleDet table")) {
        $("#tablaDetalleDet table").DataTable().destroy();
    }

    matriz = new Array(1);
    matriz[0] = "obtcontrolembarquedet";
    matriz[1] = "id";
    matriz[2] = id;
    let respuesta2 = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    console.log("Respuesta AJAX en cargaControlembarqueDetalle:", respuesta2);

    var lista = respuesta2 ? respuesta2.detalle : null;
    datosCache = lista;

    // Validar si la respuesta falló o no es un arreglo
    if (!lista || !Array.isArray(lista) || lista.length === 0) {
        console.warn("No se pudo cargar la lista. Valor de lista:", lista);
        $("#tablaDetalleDet").html('<div class="alert alert-warning">No se encontraron registros.</div>');
        return;
    }

    // 1. Crear cabecera de la tabla dinámicamente basada en las llaves del primer objeto
    var html = '<table class="table table-bordered table-striped small text-truncate" style="width: 100%">';
    html += '<thead><tr>';

    // Obtenemos las llaves (nombres de campos) del primer registro para hacer los TH
    var columnas = Object.keys(lista[0]);

    columnas.forEach(function (col) {
        // Opcional: Convertir "kilos_netos_caja" a "Kilos Netos Caja" para que se vea mejor
        var titulo = col.replace(/_/g, " ").toUpperCase();
        html += '<th>' + titulo + '</th>';
    });

    html += '</tr></thead>';

    // 2. Crear el cuerpo de la tabla
    html += '<tbody>';

    lista.forEach(function (fila) {
        html += '<tr>';
        columnas.forEach(function (col) {
            html += '<td>' + (fila[col] !== null ? fila[col] : '') + '</td>';
        });
        html += '</tr>';
    });

    html += '</tbody></table>';

    // 3. Inyectar el HTML en el DIV
    $("#tablaDetalleDet").html(html);

    // 4. Inicializar DataTable en la tabla recién inyectada
    initDataTableSimple("#tablaDetalleDet table");
}

function btnActControlembarque(id) {
    window.location = "controlembarque-update-" + id;
}

function btnVerControlembarque(id) {
    window.location = "controlembarque-read-" + id;
}

function btnNuevoControlembarque() {
    window.location = "controlembarque-create";
}

function grabarNuevoControlembarque() {
    nombre = $("#nombre").val();

    auxValidacion = "";
    auxValidacion = auxValidacion + validar_espacio(nombre, "nombre", "nombre");

    if (auxValidacion != "") {
        return;
    }

    matriz = new Array(1);
    matriz[0] = "nuevoControlembarque";
    matriz[1] = "nombre";
    matriz[2] = nombre;

    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    console.log(respuesta);
    id = respuesta.detalle[0].id;
    if (respuesta["status"] == "200") {
        console.log("id => " + id);

        window.location = "controlembarque-update-" + id;
    } else {
        console.log("llegando desde crear banco, error");
    }
}

function grabarActControlembarque() {
    nombre = $("#nombre").val();
    id = $("#indice").val();

    val1 = $("#inlineRadio1").prop("checked");
    val2 = $("#inlineRadio2").prop("checked");

    if ($("#inlineRadio1").prop("checked")) {
        estado = "1";
    } else {
        estado = "0";
    }

    auxValidacion = "";
    auxValidacion = auxValidacion + validar_espacio(nombre, "nombre", "nombre");

    if (auxValidacion != "") {
        return;
    }

    matriz = new Array(1);
    matriz[0] = "actBanco";
    matriz[1] = "nombre";
    matriz[2] = nombre;
    matriz[3] = "estado";
    matriz[4] = estado;
    matriz[5] = "id";
    matriz[6] = id;

    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    titulo = "CONTROLEMBARQUE";
    mensaje = "Ha sido Actualizado Con Exito";
    carga = "base";

    mnsActOk(titulo, mensaje, carga);
}

function btnEliControlembarque(id) {
    titulo = "Eliminar Registro";
    mensaje = "¿Está seguro de eliminar este registro? <br><br><strong>Esta acción no se puede deshacer.</strong>";
    carga = "eliminarcontrolembarque";
    modalEliminar(titulo, mensaje, carga, id);
}

function eliminarcontrolembarque(id) {
    matriz = new Array(1);
    matriz[0] = "eliminarcontrolembarque";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    window.location.reload();
}

function grabarEncabezado() {
    id = $("#dus").val();
    dus = $("#dus").find("option:selected").text();

    declarado = $("#indice").val();

    //  referencia = $("#referencia").val();

    motonave = $("#motonave").val();
    codigopuertoembarque = $("#codigopuertoembarque").val();
    puertodeembarque = $("#puertodeembarque").val();
    codigopuertodestino = $("#codigopuertodestino").val();
    puertodestino = $("#puertodestino").val();

    // Datos Generales
    condicion = $("#condicion").val();
    tipocarga = $("#tipocarga").val();
    contenedor = $("#contenedor").val();
    sellocia = $("#sellocia").val();
    selloasdasag = $("#selloasdasag").val();
    if (selloasdasag == "") {
        selloasdasag = "S/I";
    }
    nroaocs = $("#nroaocs").val();
    if (nroaocs == "") {
        nroaocs = "S/I";
    }
    foliosag = $("#foliosag").val();
    vgm = $("#vgm").val();
    nombredeplanta = $("#nombredeplanta").val();
    especie = $("#especies").val();
    variedadcodigo = $("#variedades").val();
    variedadnombre = $("#variedades").find("option:selected").text();
    nombreconsignatario = $("#nombreconsignatario").val();
    codigoconsignatario = $("#codigoconsignatario").val();
    descripcioninspeccion = $("#descripcioninspeccion").val();
    codigodeinspeccion = $("#codigodeinspeccion").val();

    //Recepcion Guia / Stacking
    guia = $("#guia").val();
    fechaguia = $("#fechaguia").val();
    horaguia = $("#horaguia").val();
    pallets = $("#pallets").val();
    cajas = $("#cajas").val();
    totalkn = $("#totalkn").val();
    totalkb = $("#totalkb").val();
    //datos camion
    nombrechofer = $("#nombrechofer").val();
    rutchofer = $("#rutchofer").val();
    celularchofer = $("#celularchofer").val();
    patente = $("#patente").val();
    patentedecarro = $("#patentedecarro").val();

    if (patentedecarro == "") {
        patentedecarro = "S/I";
    }

    auxValidacion = "";

    auxValidacion = auxValidacion + validar_espacio(fechaguia, "fechaguia", "fechaguia");
    auxValidacion = auxValidacion + validar_espacio(guia, "guia", "guia");
    auxValidacion = auxValidacion + validar_espacio(patente, "patente", "patente");
    //  auxValidacion = auxValidacion + validar_espacio(descripcioninspeccion,"descripcioninspeccion","descripcioninspeccion");
    //  auxValidacion = auxValidacion + validar_espacio(codigodeinspeccion,"codigodeinspeccion","codigodeinspeccion");
    // auxValidacion = auxValidacion + validar_espacio(foliosag, "foliosag", "foliosag");
    // auxValidacion = auxValidacion + validar_espacio(nombredeplanta, "nombredeplanta", "nombredeplanta");
    auxValidacion = auxValidacion + validar_select(condicion, "condicion", "condicion");
    auxValidacion = auxValidacion + validar_espacio(referencia, "referencia", "referencia");

    auxValidacion = auxValidacion + validar_espacio(rutchofer, "rutchofer", "rutchofer");
    auxValidacion = auxValidacion + validar_espacio(nombrechofer, "nombrechofer", "nombrechofer");
    //  auxValidacion = auxValidacion + validar_espacio(celularchofer, "celularchofer", "celularchofer");
    //  auxValidacion = auxValidacion + validar_espacio(vgm, "vgm", "vgm");
    //  auxValidacion = auxValidacion + validar_espacio(patentedecarro, "patentedecarro", "patentedecarro");
    auxValidacion =
        auxValidacion + validar_espacio(pallets, "pallets", "pallets");
    auxValidacion = auxValidacion + validar_espacio(cajas, "cajas", "cajas");
    auxValidacion =
        auxValidacion + validar_espacio(totalkn, "totalkn", "totalkn");
    auxValidacion =
        auxValidacion + validar_espacio(totalkb, "totalkb", "totalkb");

    // Validación de DUS (Módulo 11) - ELIMINADA POR REQUERIMIENTO
    // auxValidacion = auxValidacion + validar_dus_gui(dus, "DUS", "dus");

    // Validación de número de contenedor ISO 6346 (Módulo 11)
    auxValidacion =
        auxValidacion + validar_contenedor_gui(contenedor, "Contenedor", "contenedor");

    if (auxValidacion != "") {
        console.warn("Se detectaron errores de validación antes de grabar encabezado.");
        mnsValidacionCampos("Error de Validación", auxValidacion, "");
        return;
    }

    matriz = new Array(1);
    matriz[0] = "nuevoControlembarque_cab";
    matriz[1] = "patentedecarro";
    matriz[2] = patentedecarro;
    matriz[3] = "patente";
    matriz[4] = patente;
    matriz[5] = "celularchofer";
    matriz[6] = celularchofer;
    matriz[7] = "rutchofer";
    matriz[8] = rutchofer;
    matriz[9] = "nombrechofer";
    matriz[10] = nombrechofer;
    matriz[11] = "totalkb";
    matriz[12] = totalkb;
    matriz[13] = "totalkn";
    matriz[14] = totalkn;
    matriz[15] = "cajas";
    matriz[16] = cajas;
    matriz[17] = "pallets";
    matriz[18] = pallets;
    matriz[19] = "horaguia";
    matriz[20] = horaguia;
    matriz[21] = "fechaguia";
    matriz[22] = fechaguia;
    matriz[23] = "guia";
    matriz[24] = guia;
    matriz[25] = "codigodeinspeccion";
    matriz[26] = codigodeinspeccion;
    matriz[27] = "descripcioninspeccion";
    matriz[28] = descripcioninspeccion;
    matriz[29] = "codigoconsignatario";
    matriz[30] = codigoconsignatario;
    matriz[31] = "nombreconsignatario";
    matriz[32] = nombreconsignatario;
    matriz[33] = "especie";
    matriz[34] = especie;
    matriz[35] = "nombredeplanta";
    matriz[36] = nombredeplanta;
    matriz[37] = "vgm";
    matriz[38] = vgm;
    matriz[39] = "foliosag";
    matriz[40] = foliosag;
    matriz[41] = "nroaocs";
    matriz[42] = nroaocs;
    matriz[43] = "selloasdasag";
    matriz[44] = selloasdasag;
    matriz[45] = "sellocia";
    matriz[46] = sellocia;
    matriz[47] = "contenedor";
    matriz[48] = contenedor;
    matriz[49] = "tipocarga";
    matriz[50] = tipocarga;
    matriz[51] = "condicion";
    matriz[52] = condicion;
    matriz[53] = "dus";
    matriz[54] = dus;
    matriz[55] = "variedadcodigo";
    matriz[56] = variedadcodigo;
    matriz[57] = "variedadnombre";
    matriz[58] = variedadnombre;
    matriz[59] = "declarado";
    matriz[60] = declarado;
    matriz[61] = "instructivo";
    matriz[62] = id; // id is $("#dus").val()

    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    if (respuesta["status"] != "200") {
        mnsValidacionCampos("Error al Crear", respuesta["detalle"] || "Hubo un problema al crear el encabezado.", "");
        return;
    }

    //CAPTURA ID DE CABECERA CREADA
    idresp = respuesta.detalle[0].id;

    //ACTUALIZA VALOR ALEATORIO
    aleatorio = $("#aleatorio").val();

    console.log(aleatorio + "-" + idresp);
    matrizact = new Array(1);
    matrizact[0] = "actControlembarque_cabdet";
    matrizact[1] = "id";
    matrizact[2] = idresp;
    matrizact[3] = "aleatorio";
    matrizact[4] = aleatorio;

    respuestaAct = callAjax(matrizact, "app/ajax/controlembarque.ajax.php");

    if (respuestaAct["status"] == "200") {
        window.location = "controlembarque-encabezadoupdate-" + idresp;
    } else {
        mnsValidacionCampos("Error", respuestaAct.detalle || "Hubo un problema al crear el encabezado.", "");
    }
}

function dspEncabezado() {
    instructivo = $("#dus").val();
    matriz = new Array(1);
    matriz[0] = "obtcontrolembarqueprecabecera";
    matriz[1] = "id";
    matriz[2] = instructivo;

    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    if (!respuesta || !respuesta["detalle"] || !Array.isArray(respuesta["detalle"]) || respuesta["detalle"].length === 0) {
        console.error("Error: respuesta del API inválida en dspEncabezado.", respuesta);
        return;
    }

    $("#motonave").val(respuesta["detalle"][0].nombrenave);
    $("#codigopuertoembarque").val(respuesta["detalle"][0].codigopuertoembarque51);
    $("#puertodeembarque").val(respuesta["detalle"][0].glosapuertoembarque51);
    $("#codigopuertodestino").val(respuesta["detalle"][0].codigopuertodedesembarque51);
    $("#puertodeembarque").val(respuesta["detalle"][0].glosapuertoembarque51);
    $("#puertodestino").val(respuesta["detalle"][0].glosapuertodesembarque51);
    $("#exportador").val(respuesta["detalle"][0].nombreexportador);
    $("#referencia").val(respuesta["detalle"][0].referencia);
    $("#nombreconsignatario").val(respuesta["detalle"][0].nombreconsignatario);
    $("#codigoconsignatario").val(respuesta["detalle"][0].codigoconsignatario);

    $("#tipocarga").val(respuesta["detalle"][0].tipocarga);

    matriz = new Array(1);
    matriz[0] = "obtcontrolembarqueespecies";
    matriz[1] = "id";
    matriz[2] = instructivo;
    $("#especies").empty();
    respuesta = callAjaxSelectID(matriz, "app/ajax/controlembarque.ajax.php");

    $("#especies").append(respuesta);
}

function cargaControlembarqueEncabezado() {
    indice = $("#indice").val();

    const min = 1;
    const max = 1000000;
    const numeroAleatorio = Math.floor(Math.random() * (max - min + 1)) + min;

    $("#aleatorio").val(numeroAleatorio);

    matriz = new Array(1);
    matriz[0] = "obtdusdeclaracionselect";
    matriz[1] = "id";
    matriz[2] = indice;

    respuesta = callAjaxSelectID(matriz, "app/ajax/controlembarque.ajax.php");

    $("#dus").append(respuesta);

    /*


   */

    /*
    matriz = new Array(1);
    matriz[0] = "obtcontrolembarquecabecera";
    matriz[1] = "id";
    matriz[2] = indice;

    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    $("#dus").val(respuesta["detalle"][0].dus);
    $("#motonave").val(respuesta["detalle"][0].motonave);
    $("#fechaguia").val(respuesta["detalle"][0].fechaemisionguia);
    $("#guia").val(respuesta["detalle"][0].numerodeguia);
    $("#pallets").val(respuesta["detalle"][0].pallets);
    $("#cajas").val(respuesta["detalle"][0].cajas);
    $("#totalkn").val(parseFloat(respuesta["detalle"][0].totalkn || 0).toFixed(2));
    $("#totalkb").val(parseFloat(respuesta["detalle"][0].totalkb || 0).toFixed(2));

    $("#rutchofer").val(respuesta["detalle"][0].rutchofer);
    $("#nombrechofer").val(respuesta["detalle"][0].nombrechofer);
    $("#celularchofer").val(respuesta["detalle"][0].celularchofer);
    $("#patentedecarro").val(respuesta["detalle"][0].patentedecarro);
    $("#patente").val(respuesta["detalle"][0].patente);

*/
    /*
    dus = $("#dus").val();
    guia = $("#guia").val();
    fechaguia = $("#fechaguia").val();
    referencia = $("#referencia").val();
    motonave = $("#motonave").val();
    codigopuertoembarque = $("#codigopuertoembarque").val();
    puertodeembarque = $("#puertodeembarque").val();
    codigopuertodestino = $("#codigopuertodestino").val();
    puertodestino = $("#puertodestino").val();
    patente = $("#patente").val();
    codigodeinspeccion = $("#codigodeinspeccion").val();
    descripcioninspeccion = $("#descripcioninspeccion").val();
    foliosag = $("#foliosag").val();
    nombredeplanta = $("#nombredeplanta").val();
    codigoconsignatario = $("#codigoconsignatario").val();
    nombreconsignatario = $("#nombreconsignatario").val();
    rutchofer = $("#rutchofer").val();
    nombrechofer = $("#nombrechofer").val();
    celularchofer = $("#celularchofer").val();
    vgm = $("#vgm").val();
    patentedecarro = $("#patentedecarro").val();

    especies = document.getElementById("especies").value;

    */

    // a.aduanadespacho, a.aduanadv
    /*



    */
}

function cargaControlembarqueEncabezadoUpd() {
    indice = $("#indice").val();

    $("#aleatorio").val(indice);

    matriz = new Array(1);
    matriz[0] = "obtcontrolembarquecabecera";
    matriz[1] = "id";
    matriz[2] = indice;

    respuesta2 = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    if (!respuesta2 || !respuesta2["detalle"] || respuesta2["detalle"].length === 0) {
        console.error("No se pudo cargar la cabecera del control de embarque. Respuesta:", respuesta2);
        return;
    }


    indice = respuesta2["detalle"][0].idinstructivo;
    $("#idinstructivo").val(indice);

    if (indice && !isNaN(indice)) {

        desplegarTemperatura(indice);

        matriz = new Array(1);
        matriz[0] = "obtcontrolembarqueprecabecera";
        matriz[1] = "id";
        matriz[2] = indice;

        respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

        if (respuesta && respuesta["detalle"] && Array.isArray(respuesta["detalle"]) && respuesta["detalle"].length > 0) {
            $("#dus").val((respuesta["detalle"][0].aduanadespacho || "") + "-" + (respuesta["detalle"][0].aduanadv || ""));
            $("#motonave").val(respuesta["detalle"][0].nombrenave);
            $("#codigopuertoembarque").val(respuesta["detalle"][0].codigopuertoembarque51);
            $("#puertodeembarque").val(respuesta["detalle"][0].glosapuertoembarque51);
            $("#codigopuertodestino").val(respuesta["detalle"][0].codigopuertodedesembarque51);
            $("#puertodeembarque").val(respuesta["detalle"][0].glosapuertoembarque51);
            $("#puertodestino").val(respuesta["detalle"][0].glosapuertodesembarque51);
            $("#exportador").val(respuesta["detalle"][0].nombreexportador);
            $("#referencia").val(respuesta["detalle"][0].referencia);
            $("#nombreconsignatario").val(respuesta["detalle"][0].nombreconsignatario);
            $("#codigoconsignatario").val(respuesta["detalle"][0].codigoconsignatario);
            $("#variedades").val(respuesta["detalle"][0].variedad);
        }
    } else {
        // Silenciado: console.warn("ID Instructivo no válido o ausente para precabecera:", indice);
    }

    // CARGAR ESPECIES
    // Si no hay idinstructivo, intentamos usar el dus del registro
    let idParaEspecies = (indice && !isNaN(indice)) ? indice : (respuesta2["detalle"][0].declarado || respuesta2["detalle"][0].dus);

    matriz = new Array(1);
    matriz[0] = "obtcontrolembarqueespecies";
    matriz[1] = "id";
    matriz[2] = idParaEspecies;

    respuestaEspecies = callAjaxSelectID(matriz, "app/ajax/controlembarque.ajax.php");

    $("#especies").empty().append(respuestaEspecies);

    // POBLAR ATMOSFERA
    let matrizAtmosfera = new Array(1);
    matrizAtmosfera[0] = "obtAtmosferaselect";
    let respuestaAtmosfera = callAjaxSelect(matrizAtmosfera, "app/ajax/tipoatmosfera.ajax.php");
    $("#atmosfera").html(respuestaAtmosfera);

    $("#especies option:contains('" + respuesta2["detalle"][0].especie + "')").prop("selected", true);

    $("#patente").val(respuesta2["detalle"][0].patente);

    $("#dus").val(respuesta2["detalle"][0].dus);

    $("#fechaguia").val(respuesta2["detalle"][0].fechaguia);
    $("#horaguia").val(respuesta2["detalle"][0].horaguia);
    $("#guia").val(respuesta2["detalle"][0].guia);
    $("#pallets").val(respuesta2["detalle"][0].pallets);
    $("#cajas").val(respuesta2["detalle"][0].cajas);
    $("#totalkn").val(parseFloat(respuesta2["detalle"][0].totalkn || 0).toFixed(2));
    $("#totalkb").val(parseFloat(respuesta2["detalle"][0].totalkb || 0).toFixed(2));

    $("#rutchofer").val(respuesta2["detalle"][0].rutchofer);
    $("#nombrechofer").val(respuesta2["detalle"][0].nombrechofer);
    $("#celularchofer").val(respuesta2["detalle"][0].celularchofer);
    $("#patentedecarro").val(respuesta2["detalle"][0].patentedecarro);
    $("#patente").val(respuesta2["detalle"][0].patente);

    let condVal = respuesta2["detalle"][0].condicion;
    if (condVal !== undefined && condVal !== null) {
        let condStr = String(condVal).trim();
        if (condStr === "FCL") {
            $("#condicion").val("1");
        } else if (condStr === "LCL") {
            $("#condicion").val("2");
        } else {
            $("#condicion").val(condStr);
        }
    }
    $("#tipocarga").val(respuesta2["detalle"][0].tipocarga);

    $("#nombredeplanta").val(respuesta2["detalle"][0].nombredeplanta);
    $("#vgm").val(respuesta2["detalle"][0].vgm);
    $("#foliosag").val(respuesta2["detalle"][0].foliosag);
    $("#nroaocs").val(respuesta2["detalle"][0].nroaocs);
    $("#selloasdasag").val(respuesta2["detalle"][0].selloasdasag);
    $("#sellocia").val(respuesta2["detalle"][0].sellocia);
    $("#contenedor").val(respuesta2["detalle"][0].contenedor);

    $("#descripcioninspeccion").val(respuesta2["detalle"][0].descripcioninspeccion);
    $("#codigodeinspeccion").val(respuesta2["detalle"][0].codigodeinspeccion);

    auxvariedad = respuesta2["detalle"][0].variedad;

    // alert("variedad =>" + auxvariedad);

    if (respuesta2["detalle"][0].pallet1 == "-") {
        $("#pallet1").val("");
    } else {
        $("#pallet1").val(respuesta2["detalle"][0].pallet1);
    }
    if (respuesta2["detalle"][0].pallet2 == "-") {
        $("#pallet2").val("");
    } else {
        $("#pallet2").val(respuesta2["detalle"][0].pallet2);
    }
    if (respuesta2["detalle"][0].pallet3 == "-") {
        $("#pallet3").val("");
    } else {
        $("#pallet3").val(respuesta2["detalle"][0].pallet3);
    }

    if (respuesta2["detalle"][0].termografo1 == "-") {
        $("#termografo1").val("");
    } else {
        $("#termografo1").val(respuesta2["detalle"][0].termografo1);
    }
    if (respuesta2["detalle"][0].termografo2 == "-") {
        $("#termografo2").val("");
    } else {
        $("#termografo2").val(respuesta2["detalle"][0].termografo2);
    }
    if (respuesta2["detalle"][0].termografo3 == "-") {
        $("#termografo3").val("");
    } else {
        $("#termografo3").val(respuesta2["detalle"][0].termografo3);
    }

    cargadetallevariedad();

    dspVariedadesupd();

    cargaControlembarqueDetalle();

    $("#variedades").find("option:contains('" + auxvariedad + "')").prop("selected", true);
}

function cargaEncabezadodet() {
    indice = $("#indice").val();

    matriz = new Array(1);
    matriz[0] = "obtcontrolembarquecabecera";
    matriz[1] = "id";
    matriz[2] = indice;

    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    $("#dus").val(respuesta["detalle"][0].dus);
    $("#guia").val(respuesta["detalle"][0].numerodeguia);
    $("#fechaguia").val(respuesta["detalle"][0].fechaemisionguia);
    $("#referencia").val(respuesta["detalle"][0].referenciaexportador);
    $("#motonave").val(respuesta["detalle"][0].motonave);
    $("#codigopuertoembarque").val(
        respuesta["detalle"][0].codigopuertoembarque
    );
    $("#puertodeembarque").val(respuesta["detalle"][0].puertodeembarque);
    $("#codigopuertodestino").val(respuesta["detalle"][0].codigopuertodestino);
    $("#puertodestino").val(respuesta["detalle"][0].puertodestino);
    $("#patente").val(respuesta["detalle"][0].patente);
    $("#codigodeinspeccion").val(respuesta["detalle"][0].codigodeinspeccion);
    $("#descripcioninspeccion").val(
        respuesta["detalle"][0].descripcioninspeccion
    );
    $("#foliosag").val(respuesta["detalle"][0].foliosag);
    $("#nombredeplanta").val(respuesta["detalle"][0].nombredeplanta);
    $("#codigoconsignatario").val(respuesta["detalle"][0].codigoconsignatario);
    $("#nombreconsignatario").val(respuesta["detalle"][0].nombreconsignatario);
    $("#rutchofer").val(respuesta["detalle"][0].rutchofer);
    $("#nombrechofer").val(respuesta["detalle"][0].nombrechofer);
    $("#celularchofer").val(respuesta["detalle"][0].celularchofer);
    $("#vgm").val(respuesta["detalle"][0].vgm);
    $("#patentedecarro").val(respuesta["detalle"][0].patentedecarro);

    $("#pallets").val(respuesta["detalle"][0].pallets);
    $("#cajas").val(respuesta["detalle"][0].cajas);
    $("#totalkn").val(parseFloat(respuesta["detalle"][0].totalkn || 0).toFixed(2));
    $("#totalkb").val(parseFloat(respuesta["detalle"][0].totalkb || 0).toFixed(2));

    matriz2 = new Array(1);
    matriz2[0] = "obtcontrolembarqueespecies";
    matriz2[1] = "id";
    matriz2[2] = respuesta["detalle"][0].idinstructivo;

    respuesta2 = callAjaxSelectID(matriz2, "app/ajax/controlembarque.ajax.php");

    $("#especies").append(respuesta2);

    $("#especies").val(respuesta["detalle"][0].especie);
}

function actEncabezado() {
    id = $("#indice").val();

    referencia = $("#referencia").val();
    motonave = $("#motonave").val();
    puertodeembarque = $("#puertodeembarque").val();
    codigopuertoembarque = $("#codigopuertoembarque").val();

    patentedecarro = $("#patentedecarro").val();

    patente = $("#patente").val();
    celularchofer = $("#celularchofer").val();
    rutchofer = $("#rutchofer").val();
    nombrechofer = $("#nombrechofer").val();
    totalkb = $("#totalkb").val();
    totalkn = $("#totalkn").val();
    cajas = $("#cajas").val();
    pallets = $("#pallets").val();
    horaguia = $("#horaguia").val();
    fechaguia = $("#fechaguia").val();
    guia = $("#guia").val();
    let origCodInspeccion = "S/I";
    if (typeof respuesta2 !== "undefined" && respuesta2 && respuesta2["detalle"] && respuesta2["detalle"][0]) {
        origCodInspeccion = respuesta2["detalle"][0].codigodeinspeccion;
    } else if (typeof respuesta !== "undefined" && respuesta && respuesta["detalle"] && respuesta["detalle"][0]) {
        origCodInspeccion = respuesta["detalle"][0].codigodeinspeccion;
    }

    let origDescInspeccion = "S/I";
    if (typeof respuesta2 !== "undefined" && respuesta2 && respuesta2["detalle"] && respuesta2["detalle"][0]) {
        origDescInspeccion = respuesta2["detalle"][0].descripcioninspeccion;
    } else if (typeof respuesta !== "undefined" && respuesta && respuesta["detalle"] && respuesta["detalle"][0]) {
        origDescInspeccion = respuesta["detalle"][0].descripcioninspeccion;
    }

    codigodeinspeccion = $("#codigodeinspeccion").length > 0 ? $("#codigodeinspeccion").val() : origCodInspeccion;
    descripcioninspeccion = $("#descripcioninspeccion").length > 0 ? $("#descripcioninspeccion").val() : origDescInspeccion;
    codigoconsignatario = $("#codigoconsignatario").val();
    nombreconsignatario = $("#nombreconsignatario").val();
    //especie = $("#especie").val();

    especie = $("#especies").find("option:selected").text();
    variedad = $("#variedades").find("option:selected").text();
    nombredeplanta = $("#nombredeplanta").val();
    vgm = $("#vgm").val();
    foliosag = $("#foliosag").val();
    nroaocs = $("#nroaocs").val();
    selloasdasag = $("#selloasdasag").val();
    sellocia = $("#sellocia").val();
    contenedor = $("#contenedor").val();
    tipocarga = $("#tipocarga").val();
    condicion = $("#condicion").val();
    dus = $("#dus").val();
    id = $("#indice").val();

    pallet1 = $("#pallet1").val();
    if (pallet1 == "") {
        pallet1 = "-";
    }
    pallet2 = $("#pallet2").val();
    if (pallet2 == "") {
        pallet2 = "-";
    }
    pallet3 = $("#pallet3").val();
    if (pallet3 == "") {
        pallet3 = "-";
    }

    termografo1 = $("#termografo1").val();
    if (termografo1 == "") {
        termografo1 = "-";
    }
    termografo2 = $("#termografo2").val();
    if (termografo2 == "") {
        termografo2 = "-";
    }
    termografo3 = $("#termografo3").val();
    if (termografo3 == "") {
        termografo3 = "-";
    }

    auxValidacion = "";
    auxValidacion = auxValidacion + validar_espacio(guia, "guia", "guia");
    auxValidacion =
        auxValidacion + validar_espacio(fechaguia, "fechaguia", "fechaguia");
    auxValidacion =
        auxValidacion + validar_espacio(patente, "patente", "patente");

    // Validaciones de DUS y Contenedor
    auxValidacion = auxValidacion + validar_dus_gui(dus, "DUS", "dus");
    auxValidacion = auxValidacion + validar_contenedor_gui(contenedor, "número de contenedor", "contenedor");

    if ($("#descripcioninspeccion").length > 0) {
        auxValidacion =
            auxValidacion +
            validar_espacio(
                descripcioninspeccion,
                "descripcioninspeccion",
                "descripcioninspeccion"
            );
    }
    if ($("#codigodeinspeccion").length > 0) {
        auxValidacion =
            auxValidacion +
            validar_espacio(
                codigodeinspeccion,
                "codigodeinspeccion",
                "codigodeinspeccion"
            );
    }
    if (tipocarga == "2") {
        auxValidacion = auxValidacion + validar_espacio(foliosag, "foliosag", "foliosag");
    }
    auxValidacion =
        auxValidacion +
        validar_espacio(nombredeplanta, "nombredeplanta", "nombredeplanta");
    auxValidacion =
        auxValidacion + validar_select(condicion, "condicion", "condicion");
    // auxValidacion =  auxValidacion + validar_espacio(referencia, "referencia", "referencia");
    auxValidacion =
        auxValidacion + validar_espacio(motonave, "motonave", "motonave");
    auxValidacion =
        auxValidacion +
        validar_espacio(
            codigopuertoembarque,
            "codigopuertoembarque",
            "codigopuertoembarque"
        );
    auxValidacion =
        auxValidacion + validar_espacio(rutchofer, "rutchofer", "rutchofer");
    auxValidacion =
        auxValidacion +
        validar_espacio(nombrechofer, "nombrechofer", "nombrechofer");
    auxValidacion =
        auxValidacion +
        validar_espacio(celularchofer, "celularchofer", "celularchofer");
    if (tipocarga == "2") {
        auxValidacion = auxValidacion + validar_espacio(vgm, "vgm", "vgm");
    }
    auxValidacion =
        auxValidacion +
        validar_espacio(patentedecarro, "patentedecarro", "patentedecarro");
    auxValidacion =
        auxValidacion + validar_espacio(pallets, "pallets", "pallets");
    auxValidacion = auxValidacion + validar_espacio(cajas, "cajas", "cajas");
    auxValidacion =
        auxValidacion + validar_espacio(totalkn, "totalkn", "totalkn");
    auxValidacion =
        auxValidacion + validar_espacio(totalkb, "totalkb", "totalkb");
    // auxValidacion =   auxValidacion + validar_select(especies, "especies", "especies");

    if (auxValidacion != "") {
        mnsValidacionCampos("Error de Validación", auxValidacion, "");
        return;
    }
    estado = "1";
    matriz = new Array(1);
    matriz[0] = "actControlembarqueEncabezado";
    matriz[1] = "patentedecarro";
    matriz[2] = patentedecarro;
    matriz[3] = "patente";
    matriz[4] = patente;
    matriz[5] = "celularchofer";
    matriz[6] = celularchofer;
    matriz[7] = "rutchofer";
    matriz[8] = rutchofer;
    matriz[9] = "nombrechofer";
    matriz[10] = nombrechofer;
    matriz[11] = "totalkb";
    matriz[12] = totalkb;
    matriz[13] = "totalkn";
    matriz[14] = totalkn;
    matriz[15] = "cajas";
    matriz[16] = cajas;
    matriz[17] = "pallets";
    matriz[18] = pallets;
    matriz[19] = "horaguia";
    matriz[20] = horaguia;
    matriz[21] = "fechaguia";
    matriz[22] = fechaguia;
    matriz[23] = "guia";
    matriz[24] = guia;
    matriz[25] = "codigodeinspeccion";
    matriz[26] = codigodeinspeccion;
    matriz[27] = "descripcioninspeccion";
    matriz[28] = descripcioninspeccion;
    matriz[29] = "codigoconsignatario";
    matriz[30] = codigoconsignatario;
    matriz[31] = "nombreconsignatario";
    matriz[32] = nombreconsignatario;
    matriz[33] = "especie";
    matriz[34] = especie;
    matriz[35] = "nombredeplanta";
    matriz[36] = nombredeplanta;
    matriz[37] = "vgm";
    matriz[38] = vgm;
    matriz[39] = "foliosag";
    matriz[40] = foliosag;
    matriz[41] = "nroaocs";
    matriz[42] = nroaocs;
    matriz[43] = "selloasdasag";
    matriz[44] = selloasdasag;
    matriz[45] = "sellocia";
    matriz[46] = sellocia;
    matriz[47] = "contenedor";
    matriz[48] = contenedor;
    matriz[49] = "tipocarga";
    matriz[50] = tipocarga;
    matriz[51] = "condicion";
    matriz[52] = condicion;
    matriz[53] = "dus";
    matriz[54] = dus;
    matriz[55] = "estado";
    matriz[56] = estado;
    matriz[57] = "id";
    matriz[58] = id;
    matriz[59] = "variedad";
    matriz[60] = variedad;
    matriz[61] = "pallet1";
    matriz[62] = pallet1;
    matriz[63] = "pallet2";
    matriz[64] = pallet2;
    matriz[65] = "pallet3";
    matriz[66] = pallet3;
    matriz[67] = "termografo1";
    matriz[68] = termografo1;
    matriz[69] = "termografo2";
    matriz[70] = termografo2;
    matriz[71] = "termografo3";
    matriz[72] = termografo3;
    matriz[73] = "referencia";
    matriz[74] = referencia;
    matriz[75] = "puertodeembarque";
    matriz[76] = puertodeembarque;
    matriz[77] = "codigopuertoembarque";
    matriz[78] = codigopuertoembarque;

    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    if (respuesta["status"] == "200") {
        acttemperatura();
        idresp = respuesta.detalle[0].id;
        console.log("id => " + id);
        mnsActOk("Grabación OK", "El encabezado ha sido actualizado correctamente.", "");
    } else {
        mnsValidacionCampos("Error", respuesta.detalle || "Hubo un problema al actualizar el encabezado.", "");
    }
}

function desplegarTemperatura(instructivo) {
    if (!instructivo || isNaN(instructivo) || instructivo == 0) return;

    let matriz = new Array(1);
    matriz[0] = "obttemperatura";
    matriz[1] = "instructivo";
    matriz[2] = instructivo;
    let respuesta = callAjax(matriz, "app/ajax/dus.ajax.php");

    if (respuesta && respuesta.status != "404") {
        $("#humedad").val(respuesta.humedad);
        $("#co2").val(respuesta.co2);
        $("#o2").val(respuesta.o2);

        $("#atmosfera").val(respuesta.tipoatmosfera);

        // Modo edición: radio buttons
        if ($("#inlineRadio1").length) {
            if (respuesta.frio == "1") { $("#inlineRadio1").prop("checked", true); }
            if (respuesta.frio == "0") { $("#inlineRadio2").prop("checked", true); }
        }
        // Modo solo lectura: input de texto
        if ($("#frio").is("input[type=text]")) {
            $("#frio").val(respuesta.frio == "1" ? "Si" : "No");
        }

        $("#gcelsius").val(respuesta.gcelsius);
        $("#ventilacion").val(respuesta.ventilacion);
        $("#opcventilacion").val(respuesta.opcventilacion);
    }
}

function acttemperatura() {
    let instructivo = $("#idinstructivo").val() || 0;
    if (instructivo == 0) return;

    let humedad = $("#humedad").val() || 0;
    let co2 = $("#co2").val() || 0;
    let o2 = $("#o2").val() || 0;
    let atmosfera = $("#atmosfera").val() || 0;
    let estado = $("#inlineRadio1").prop("checked") ? "1" : "0";
    let gcelsius = $("#gcelsius").val() || 0;
    let ventilacion = $("#ventilacion").val() || 0;
    let opcventilacion = $("#opcventilacion").val() || 0;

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

    callAjax(matriz, "app/ajax/dus.ajax.php");
}

//const input = document.getElementById("myFile");
/*
input.addEventListener("change", () => {
    const file = input.files[0];
    const reader = new FileReader();

    reader.onload = () => {
        const text = reader.result;
        const lines = text.split("\n");
        swguias = 0;
        swanexo = 0;
        idcarga = 0;
        lines.forEach((line) => {
            // console.log(line); // Aquí puedes procesar cada línea
            subcadena1 = line.substring(0, 7);
            subcadena2 = line.substring(0, 5);
            if (swguias == 1) {
                swguias = 0;
                //     console.log(line);
                idcarga = cargaCabeceraArchivo(line);
            }
            if (subcadena1 == "[GUIAS]") {
                swguias = 1;
            }

            if (swanexo == 1) {
                if (subcadena2 == "[SAG]") {
                    swanexo = 0;
                } else {
                    cargaDetalleArchivo(line, idcarga);
                }
            }
            if (subcadena1 == "[ANEXO]") {
                swanexo = 1;
            }
        });
    };

    reader.readAsText(file);
});
*/
function cargaDetalleArchivo(cadena, id) {
    console.log("...:llego detalle:...");
    console.log(cadena);
    console.log(id);
    auxdet =
        "numerodeguia;numerodepallet;secuenciapallet;codigodeespecie;nombreespecie;codigovariedad;nombrevariedad;codigobasepallet;descripcionbasepallet;productor;etiquetas;unidades;calibre;categoria;kilosnetoscaja;kilosbrutoscaja;fechaembalaje;contenedor;sellocia;termografo;palletchep";

    const campos = cadena.split(";");
    const resultado = [];
    campos.forEach((campo) => {
        resultado.push(campo.trim() || " ");
    });

    const campos2 = auxdet.split(";");
    const resultado2 = [];
    campos2.forEach((campo) => {
        resultado2.push(campo.trim() || " ");
    });

    matriz = new Array(1);
    matriz[0] = "nuevodetalle";

    cantidadRegistros = resultado.length;
    auxindice = 1;
    for (let i = 0; i < resultado.length; i++) {
        matriz[auxindice] = resultado2[i];
        auxindice++;
        matriz[auxindice] = eliminarAcentosYEspeciales(resultado[i]);
        auxindice++;
    }
    matriz[auxindice] = "id";
    auxindice++;
    matriz[auxindice] = id;
    console.log(matriz);

    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    console.log(respuesta);
    id = respuesta.detalle[0].id;
    if (respuesta["status"] == "200") {
        console.log("detalle id => " + id);

        // window.location = "controlembarque-detalle-" + id;
    } else {
        console.log("llegando desde crear, error");
    }

    /*



    id = $("#indice").val();
    matriz = new Array(1);
    matriz[0] = "nuevodetalle";
    matriz[1] = "numerodeguia";
    matriz[2] = numerodeguia;
    matriz[3] = "numerodepallet";
    matriz[4] = numerodepallet;
    matriz[5] = "secuenciapallet";
    matriz[6] = secuenciapallet;
    matriz[7] = "codigodeespecie";
    matriz[8] = codigodeespecie;
    matriz[9] = "nombreespecie";
    matriz[10] = nombreespecie;
    matriz[11] = "codigovariedad";
    matriz[12] = codigovariedad;
    matriz[13] = "nombrevariedad";
    matriz[14] = nombrevariedad;
    matriz[15] = "codigobasepallet";
    matriz[16] = codigobasepallet;
    matriz[17] = "descripcionbasepallet";
    matriz[18] = descripcionbasepallet;
    matriz[19] = "productor";
    matriz[20] = productor;
    matriz[21] = "etiquetas";
    matriz[22] = etiquetas;
    matriz[23] = "unidades";
    matriz[24] = unidades;
    matriz[25] = "calibre";
    matriz[26] = calibre;
    matriz[27] = "categoria";
    matriz[28] = categoria;
    matriz[29] = "kilosnetoscaja";
    matriz[30] = kilosnetoscaja;
    matriz[31] = "kilosbrutoscaja";
    matriz[32] = kilosbrutoscaja;
    matriz[33] = "fechaembalaje";
    matriz[34] = fechaembalaje;
    matriz[35] = "contenedor";
    matriz[36] = contenedor;
    matriz[37] = "sellocia";
    matriz[38] = sellocia;
    matriz[39] = "termografo";
    matriz[40] = termografo;
    matriz[41] = "id";
    matriz[42] = id;


      */
}
function cargaCabeceraArchivo(cadena) {
    const auxCab =
        "dus;guiadespacho;fechaguia;referencia;motonave;codigopuertoembarque;puertodeembarque;codigopuertodestino;puertodestino;patente;codigodeinspeccion;descripcioninspeccion;foliosag;nombredeplanta;aux;codigoconsignatario;nombreconsignatario;rutchofer;nombrechofer;celularchofer;vgm;patentedecarro";

    const campos = cadena.split(";");
    const resultado = [];

    campos.forEach((campo) => {
        resultado.push(campo.trim() || " ");
    });

    const campos2 = auxCab.split(";");
    const resultado2 = [];
    campos2.forEach((campo) => {
        resultado2.push(campo.trim() || " ");
    });

    matriz = new Array(1);
    matriz[0] = "nuevoControlembarqueEncabezado";

    cantidadRegistros = resultado.length;
    auxindice = 1;
    for (let i = 0; i < resultado.length; i++) {
        matriz[auxindice] = resultado2[i];
        auxindice++;
        if (i > 0) {
            matriz[auxindice] = eliminarAcentosYEspeciales(resultado[i]);
        } else {
            matriz[auxindice] = resultado[i];
        }

        auxindice++;
    }

    //obtener id  a partir de dus
    auxdus = resultado[0];

    iddus = obtenerIdDus(auxdus);

    matriz[auxindice] = "tipocarga";
    auxindice++;
    matriz[auxindice] = "2";
    auxindice++;
    matriz[auxindice] = "id";
    auxindice++;
    matriz[auxindice] = iddus;
    auxindice++;
    matriz[auxindice] = "pallets";
    auxindice++;
    matriz[auxindice] = "0";
    auxindice++;
    matriz[auxindice] = "cajas";
    auxindice++;
    matriz[auxindice] = "0";
    auxindice++;
    matriz[auxindice] = "totalkn";
    auxindice++;
    matriz[auxindice] = "0";
    auxindice++;
    matriz[auxindice] = "totalkb";
    auxindice++;
    matriz[auxindice] = "0";
    auxindice++;
    matriz[auxindice] = "especie";
    auxindice++;
    matriz[auxindice] = "0";
    console.log(matriz);

    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    idresp = respuesta.detalle[0].id;
    if (respuesta["status"] == "200") {
        console.log("id => " + idresp);
        return idresp;
        // window.location = "controlembarque-encabezadoupdate-" + id;
    } else {
        console.log("llegando desde crear banco, error");
    }
}

function obtenerIdDus(dus) {
    const auxdus = dus.split("-");

    matrizd = new Array(1);
    matrizd[0] = "obtIdDus";
    matrizd[1] = "dus";
    matrizd[2] = auxdus[0];

    respuesta = callAjax(matrizd, "app/ajax/controlembarque.ajax.php");

    if (respuesta["status"] == "404") {
        respuestdus = "0";
    } else {
        respuestdus = respuesta["detalle"][0].instructivo;
    }

    return respuestdus;
}

function eliminarAcentosYEspeciales(texto) {
    // Normalizamos la cadena para descomponer los acentos en caracteres base y diacríticos
    const textoNormalizado = texto.normalize("NFD");

    // Eliminamos los diacríticos (acentos) usando una expresión regular
    const textoSinAcentos = textoNormalizado.replace(/[\u0300-\u036f]/g, "");

    // Eliminamos otros caracteres especiales (puedes ajustar la expresión regular según tus necesidades)
    const textoFinal = textoSinAcentos.replace(/[^\w\s]/gi, "");

    return textoFinal;
}

function cargaGuiasControlembarque() {

    id = $("#indice").val();
    auxtipo = "0";
    matriz = new Array(1);
    matriz[0] = "controlembarquedeclaracion";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    console.log(respuesta);

    $("#ot-declarado").val(respuesta[0].id);
    $("#cliente-declarado").val(respuesta[0].nombrecliente);
    $("#manifiesto-declarado").val(respuesta[0].manifiesto);
    $("#tipo-declarado").val(respuesta[0].tipocarga);
    auxtipo = respuesta[0].tipocarga;

    $("#btnDesCuadrar").removeAttr("onclick").off("click");

    if (respuesta[0].estadodeclaracion == "3") {
        $("#btnCuadrar").prop("disabled", true);
        $("#btnDesCuadrar").prop("disabled", false).on("click", function (e) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Embarque Liquidado',
                text: 'Para descuadrar este embarque, debe contactarse con un Ejecutivo Comercial para que Desliquide la declaración desde la Orden de Trabajo.',
                confirmButtonText: 'Entendido'
            });
        });
    } else {
        $("#btnDesCuadrar").on("click", function () {
            $("#modalDesCuadrar").modal("show");
        });

        if (respuesta[0].estadodeclaracion == "2") {
            $("#btnCuadrar").prop("disabled", true);
            $("#btnDesCuadrar").prop("disabled", false);
        }

        if (respuesta[0].estadodeclaracion == "1") {
            $("#btnDesCuadrar").prop("disabled", true);
        }
    }

    cantidadposible = respuesta[0].unidades;
    $("#cantidadposible").val(cantidadposible);

    let tabladsp = initDataTableSimple("#tablaDetalle");
    matriz = new Array(1);
    matriz[0] = "obtcontrolembarqueguias";
    matriz[1] = "id";
    matriz[2] = id;
    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");
    console.log(respuesta);

    $("#cantidad-declarado").val("0 de " + cantidadposible);

    // Fetch AT files and populate Opción A and Opción B (Responsabilidad Única)
    cargarArchivosAT(id);

    if (respuesta.status) {
        if (respuesta.status == "404") {
            $("#cantidadusada").val("0");
            return;
        }
    }

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    totalkn = 0;
    totalkb = 0;
    totalpallets = 0;
    cantidadaux = 0;
    let registrosProcesados = new Set(); // Para evitar duplicados reales

    // Contenedor de frecuencias (se llenará durante el loop para respetar la deduplicación)
    let containerCounts = {};

    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        // Crear una clave única que combine ID + especie + variedad para evitar duplicados reales
        let claveUnica = respuesta[clave].id + "_" + (respuesta[clave].especie || "") + "_" + (respuesta[clave].variedad || "") + "_" + (respuesta[clave].guia || "");

        // Verificar si ya procesamos esta combinación específica
        if (registrosProcesados.has(claveUnica)) {
            console.warn("Registro duplicado encontrado:", claveUnica);
            continue;
        }
        registrosProcesados.add(claveUnica);

        // Contar el contenedor solo si pasó el filtro de duplicados
        let cont = respuesta[clave].contenedor;
        if (cont) {
            let cleanCont = cont.replace(/-/g, '').trim();
            if (cleanCont) {
                containerCounts[cleanCont] = (containerCounts[cleanCont] || 0) + 1;
            }
        }

        $("#dus-declarado").val(respuesta[clave].dus);
        cantidadaux++;

        detDepActualizar = "";
        if (respuesta[clave].estadocarga == "1") {
            auxstatus = "<span class='badge bg-success'>Ingresado</span>";
            detDepActualizar = '<button class="btn btn-blue btn-xs me-2" type="button" onclick="btnDetControlembarque(' + respuesta[clave].id + ')">EDITAR</button>';
            detDepActualizar += '<button class="btn btn-danger btn-xs" type="button" onclick="btnEliControlembarque(' + respuesta[clave].id + ')">ELIMINAR</button>';
        }
        if (respuesta[clave].estadocarga == "2") {
            auxstatus = "<span class='badge bg-success'>Ingresado</span>";
            detDepActualizar = '<button class="btn btn-outline-secondary btn-xs me-2" type="button" onclick="btnDetControlembarqueVer(' + respuesta[clave].id + ')">VER</button>';
            detDepActualizar += '<button class="btn btn-danger btn-xs" type="button" onclick="btnEliControlembarque(' + respuesta[clave].id + ')">ELIMINAR</button>';
        }

        if (respuesta[clave].estadocarga == "3") {
            auxstatus = "<span class='badge bg-success'>Ingresado</span>";
            detDepActualizar = '<button class="btn btn-outline-secondary btn-xs" type="button" onclick="btnDetControlembarqueVer(' + respuesta[clave].id + ')">VER</button>';
            detDepActualizar += '<button class="btn btn-danger btn-xs" type="button" onclick="btnEliControlembarque(' + respuesta[clave].id + ')">ELIMINAR</button>';
        }
        if (respuesta[clave].estado == "0") {
            auxstatus = "<span class='badge bg-danger'>Inactivo</span>";
        }

        auxDspBorrar = "1";
        auxDspActualizar = "1";
        auxDspLeer = "1";

        detDepLeer = "";

        tipocarga = "S/I";

        if (respuesta[clave].tipocarga == "2") {
            tipocarga = "Manual";
        }
        if (respuesta[clave].tipocarga == "1") {
            tipocarga = "Transmision";
        }

        if (
            respuesta[clave].aduanadespacho != "" &&
            respuesta[clave].aduanadespacho != "undefined"
        ) {
            totalkn = totalkn + parseFloat(respuesta[clave].totalkn);
            totalkb = totalkb + parseFloat(respuesta[clave].totalkb);
            totalpallets = totalpallets + (parseInt(respuesta[clave].pallets) || 0);
            tabladsp.row
                .add([
                    respuesta[clave].id,
                    respuesta[clave].guia,
                    respuesta[clave].contenedor,
                    respuesta[clave].dus,
                    truncarTexto(respuesta[clave].variedad, 35),
                    tipocarga,
                    respuesta[clave].cajas,
                    respuesta[clave].pallets,
                    parseFloat(respuesta[clave].totalkn || 0).toFixed(2),
                    parseFloat(respuesta[clave].totalkb || 0).toFixed(2),
                    detDepActualizar,
                ])
                .draw(false);
        }
    }

    // Dibujar el resumen de contenedores fuera de la tabla
    let resumenHtml = "";
    for (let key in containerCounts) {
        if (containerCounts[key] > 0) {
            resumenHtml += '<span class="badge bg-primary me-2 mb-2 p-2">' + key + ' (' + containerCounts[key] + ')</span>';
        }
    }
    $("#resumen-contenedores-badge").html(resumenHtml);

    $("#totalkn-declarado").val(totalkn.toFixed(2));
    $("#totalkb-declarado").val(totalkb.toFixed(2));

    // Reemplaza los íconos con Feather Icons después de que DataTables haya renderizado
    setTimeout(() => {
        feather.replace();
    }, 100);

    let auxresp = 0;

    //pallets sumamos la cantidad de pallets
    if (auxtipo == "1") {
        auxresp = totalpallets;
    }
    // contenedor, contamos contenedores
    if (auxtipo == "2") {
        auxresp = contarContenedores();

    }

    $("#cantidad-declarado").val(auxresp + " de " + cantidadposible);

    $("#cantidadusada").val(auxresp);
}

/*
function contarContenedores() {
     // Suponiendo que la tabla tiene id "miTabla" y los nombres están en la columna 1
     const tabla = document.getElementById("tablaDetalle");
     const filas = tabla.getElementsByTagName("tr");
     const nombresUnicos = new Set();

     // Empezamos desde 1 para saltar el encabezado (si existe)
     for (let i = 1; i < filas.length; i++) {
         const celdas = filas[i].getElementsByTagName("td");
         if (celdas.length > 0) {
            // Asegurarse que la fila tiene celdas
            const nombre = celdas[2].textContent.trim(); // Cambia el índice según tu columna
            if (nombre) {
                // Ignorar celdas vacías
                nombresUnicos.add(nombre);
            }
         }
     }

    return nombresUnicos.size;
}
*/

function contarContenedores() {
    // 1. Obtener la instancia de la tabla de DataTables
    const table = $('#tablaDetalle').DataTable();

    // 2. Usar un Set para los nombres únicos
    const nombresUnicos = new Set();

    // 3. Acceder a los datos de la columna 2 (índice 2) de TODAS las filas
    // .column(2) selecciona la columna
    // { search: 'applied' } es opcional: úsalo si quieres contar solo los filtrados por el buscador
    table.column(2).data().each(function (valor) {
        // El valor puede venir con HTML si tienes links o spans dentro
        // Usamos un div temporal para extraer solo el texto si es necesario
        const nombre = valor ? valor.toString().trim() : "";

        if (nombre) {
            nombresUnicos.add(nombre);
        }
    });

    return nombresUnicos.size;
}


function cargaGuiasSDControlembarque() {
    let tabladsp = initDataTable("#tablaDetalle");
    matriz = new Array(1);
    matriz[0] = "obtcontrolembarqueguiassd";

    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepBorrar =
            '<button class="btn btn-datatable btn-icon" type="button" onclick="btnEliControlembarque(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-delete"></i></button>';
        detDepLeer =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerControlembarque(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-eye"></i></i></button>';
        detDepActualizar =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActControlembarque(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-grease-pencil"></i></button>';
        if (respuesta[clave].estado == "1") {
            auxstatus = "<span class='badge bg-success'>Ingresado</span>";
        }
        if (respuesta[clave].estado == "0") {
            auxstatus = "<span class='badge bg-danger'>Inactivo</span>";
        }

        auxDspBorrar = "1";
        auxDspActualizar = "1";
        auxDspLeer = "1";

        if (auxDspBorrar == "1") {
            detDepBorrar =
                ' <button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliControlembarque(' +
                respuesta[clave].id +
                ')"><i data-feather="trash-2"></i></button>';
        } else {
            detDepBorrar = "";
        }

        if (auxDspLeer == "1") {
            detDepLeer =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerBanco(' +
                respuesta[clave].id +
                ')"><i data-feather="clipboard"></i> </button>';
        } else {
            detDepLeer = "";
        }

        detDepActualizar =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnDetControlembarque(' +
            respuesta[clave].id +
            ')"><i data-feather="edit"></i> </button><button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnControlembarqueUPD(' +
            respuesta[clave].id +
            ')"><i data-feather="edit"></i> </button>';
        detDepLeer = "";

        tipocarga = "S/I";

        if (respuesta[clave].tipocarga == "1") {
            tipocarga = "Manual";
        }
        if (respuesta[clave].tipocarga == "2") {
            tipocarga = "Transmision";
        }

        if (
            respuesta[clave].aduanadespacho != "" &&
            respuesta[clave].aduanadespacho != "undefined"
        ) {
            tabladsp.row
                .add([
                    respuesta[clave].id,
                    respuesta[clave].numerodeguia,
                    respuesta[clave].dus,
                    tipocarga,
                    "-",
                    "-",
                    detDepActualizar,
                ])
                .draw(false);
        }
    }
    // Reemplaza los íconos con Feather Icons después de que DataTables haya renderizado
    setTimeout(() => {
        feather.replace();
    }, 100);
}
function btnControlembarqueUPD(id) {
    window.location = "controlembarque-encabezadoupdate-" + id;
}

function grabarDetalle(id) {
    numerodeguia = $("#numerodeguia").val();
    numerodepallet = $("#numerodepallet").val();
    secuenciapallet = $("#secuenciapallet").val();
    codigodeespecie = $("#codigodeespecie").val();
    nombreespecie = $("#nombreespecie").val();
    codigovariedad = $("#codigovariedad").val();
    nombrevariedad = $("#nombrevariedad").val();
    codigobasepallet = $("#codigobasepallet").val();
    descripcionbasepallet = $("#descripcionbasepallet").val();
    productor = $("#productor").val();
    etiquetas = $("#etiquetas").val();
    unidades = $("#unidades").val();
    calibre = $("#calibre").val();
    categoria = $("#categoria").val();
    kilosnetoscaja = $("#kilosnetoscaja").val();
    kilosbrutoscaja = $("#kilosbrutoscaja").val();
    fechaembalaje = $("#fechaembalaje").val();
    contenedor = $("#contenedor").val();
    sellocia = $("#sellocia").val();
    termografo = $("#termografo").val();

    let auxValidacion = "";
    auxValidacion =
        auxValidacion + validar_contenedor_gui(contenedor, "Contenedor", "contenedor");

    if (auxValidacion != "") {
        mnsValidacionCampos("Error de Validación", auxValidacion, "");
        return;
    }

    id = $("#indice").val();
    matriz = new Array(1);
    matriz[0] = "nuevodetalle";
    matriz[1] = "numerodeguia";
    matriz[2] = numerodeguia;
    matriz[3] = "numerodepallet";
    matriz[4] = numerodepallet;
    matriz[5] = "secuenciapallet";
    matriz[6] = secuenciapallet;
    matriz[7] = "codigodeespecie";
    matriz[8] = codigodeespecie;
    matriz[9] = "nombreespecie";
    matriz[10] = nombreespecie;
    matriz[11] = "codigovariedad";
    matriz[12] = codigovariedad;
    matriz[13] = "nombrevariedad";
    matriz[14] = nombrevariedad;
    matriz[15] = "codigobasepallet";
    matriz[16] = codigobasepallet;
    matriz[17] = "descripcionbasepallet";
    matriz[18] = descripcionbasepallet;
    matriz[19] = "productor";
    matriz[20] = productor;
    matriz[21] = "etiquetas";
    matriz[22] = etiquetas;
    matriz[23] = "unidades";
    matriz[24] = unidades;
    matriz[25] = "calibre";
    matriz[26] = calibre;
    matriz[27] = "categoria";
    matriz[28] = categoria;
    matriz[29] = "kilosnetoscaja";
    matriz[30] = kilosnetoscaja;
    matriz[31] = "kilosbrutoscaja";
    matriz[32] = kilosbrutoscaja;
    matriz[33] = "fechaembalaje";
    matriz[34] = fechaembalaje;
    matriz[35] = "contenedor";
    matriz[36] = contenedor;
    matriz[37] = "sellocia";
    matriz[38] = sellocia;
    matriz[39] = "termografo";
    matriz[40] = termografo;
    matriz[41] = "id";
    matriz[42] = id;

    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    console.log(respuesta);

    // id = respuesta.detalle[0].id;
    if (respuesta["status"] == "200") {
        console.log("id => " + id);

        cargaControlembarqueDetalle();
    } else {
        console.log("llegando desde crear, error");
    }
}
function validarTermografo() {
    console.log("entre a validar termografo");
    termografo = $("#termografo").val();
    auxValidacion = "";
    auxValidacion =
        auxValidacion + validar_espacio("-", "termografo", "termografo");
    if (termografo != "") {
        if (termografo.length === 10) {
            return true;
        } else {
            auxValidacion = "";
            auxValidacion =
                auxValidacion + validar_espacio("", "termografo", "termografo");
            if (auxValidacion != "") {
                return;
            }
        }
    }
}
function btnActControlembarqueDetalleUPD(id) {
    $("#mdlactualizar").show();
    $("#mdlnuevo").hide();
    $("#modalPaleaPale").modal("show");

    indice = id;
    matriz = new Array(1);
    matriz[0] = "obtcontrolembarquedetupd";
    matriz[1] = "id";
    matriz[2] = indice;

    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    cabecera = respuesta["detalle"][0].cabecera;
    $("#indicepale").val(id);
    guia = $("#guia").val();
    $("#numerodeguia").val(guia);
    $("#numerodepallet").val(respuesta["detalle"][0].numerodepallet);
    $("#secuenciapallet").val(respuesta["detalle"][0].secuenciapallet);
    $("#codigodeespecie").val(respuesta["detalle"][0].codigodeespecie);
    $("#nombreespecie").val(respuesta["detalle"][0].nombreespecie);
    $("#codigovariedad").val(respuesta["detalle"][0].codigovariedad);
    $("#nombrevariedad").val(respuesta["detalle"][0].nombrevariedad);
    $("#codigobasepallet").val(respuesta["detalle"][0].codigobasepallet);
    $("#descripcionbasepallet").val(
        respuesta["detalle"][0].descripcionbasepallet
    );
    $("#productor").val(respuesta["detalle"][0].productor);
    $("#etiquetas").val(respuesta["detalle"][0].etiquetas);
    $("#unidades").val(respuesta["detalle"][0].unidades);
    $("#calibre").val(respuesta["detalle"][0].calibre);
    $("#categoria").val(respuesta["detalle"][0].categoria);
    $("#kilosnetoscaja").val(respuesta["detalle"][0].kilosnetoscaja);
    $("#kilosbrutoscaja").val(respuesta["detalle"][0].kilosbrutoscaja);
    $("#fechaembalaje").val(respuesta["detalle"][0].fechaembalaje);
    $("#contenedor").val(respuesta["detalle"][0].contenedor);
    $("#sellocia").val(respuesta["detalle"][0].sellocia);
    $("#termografo").val(respuesta["detalle"][0].termografo);
}

function actualizarDetallePaleaPale() {
    id = $("#indicepale").val();
    $("#modalPaleaPale").modal("hide");
    grabarActControlembarqueDetalle(id);
}
function cargaControlembarqueDetalleUPD(indice) {
    // indice = $("#indice").val();

    matriz = new Array(1);
    matriz[0] = "obtcontrolembarquedetupd";
    matriz[1] = "id";
    matriz[2] = indice;

    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    cabecera = respuesta["detalle"][0].cabecera;

    $("#numerodeguia").val(respuesta["detalle"][0].numerodeguia);
    $("#numerodepallet").val(respuesta["detalle"][0].numerodepallet);
    $("#secuenciapallet").val(respuesta["detalle"][0].secuenciapallet);
    $("#codigodeespecie").val(respuesta["detalle"][0].codigodeespecie);
    $("#nombreespecie").val(respuesta["detalle"][0].nombreespecie);
    $("#codigovariedad").val(respuesta["detalle"][0].codigovariedad);
    $("#nombrevariedad").val(respuesta["detalle"][0].nombrevariedad);
    $("#codigobasepallet").val(respuesta["detalle"][0].codigobasepallet);
    $("#descripcionbasepallet").val(
        respuesta["detalle"][0].descripcionbasepallet
    );
    $("#productor").val(respuesta["detalle"][0].productor);
    $("#etiquetas").val(respuesta["detalle"][0].etiquetas);
    $("#unidades").val(respuesta["detalle"][0].unidades);
    $("#calibre").val(respuesta["detalle"][0].calibre);
    $("#categoria").val(respuesta["detalle"][0].categoria);
    $("#kilosnetoscaja").val(respuesta["detalle"][0].kilosnetoscaja);
    $("#kilosbrutoscaja").val(respuesta["detalle"][0].kilosbrutoscaja);
    $("#fechaembalaje").val(respuesta["detalle"][0].fechaembalaje);
    $("#contenedor").val(respuesta["detalle"][0].contenedor);
    $("#sellocia").val(respuesta["detalle"][0].sellocia);
    $("#termografo").val(respuesta["detalle"][0].termografo);

    //  $("#btnact").html('<a class="btn btn-outline-dark" href="controlembarque-detalle-' +  cabecera + '">Return Back</a>' );
}

function grabarActControlembarqueDetalle(id) {
    numerodeguia = $("#numerodeguia").val();
    numerodepallet = $("#numerodepallet").val();
    secuenciapallet = $("#secuenciapallet").val();
    codigodeespecie = $("#codigodeespecie").val();
    nombreespecie = $("#nombreespecie").val();
    codigovariedad = $("#codigovariedad").val();
    nombrevariedad = $("#nombrevariedad").val();
    codigobasepallet = $("#codigobasepallet").val();
    descripcionbasepallet = $("#descripcionbasepallet").val();
    productor = $("#productor").val();
    etiquetas = $("#etiquetas").val();
    unidades = $("#unidades").val();
    calibre = $("#calibre").val();
    categoria = $("#categoria").val();
    kilosnetoscaja = $("#kilosnetoscaja").val();
    kilosbrutoscaja = $("#kilosbrutoscaja").val();
    fechaembalaje = $("#fechaembalaje").val();
    contenedor = $("#contenedor").val();
    sellocia = $("#sellocia").val();
    termografo = $("#termografo").val();

    let auxValidacion = "";
    auxValidacion =
        auxValidacion + validar_contenedor_gui(contenedor, "Contenedor", "contenedor");

    if (auxValidacion != "") {
        mnsValidacionCampos("Error de Validación", auxValidacion, "");
        return;
    }

    matriz = new Array(1);
    matriz[0] = "actDetalle";
    matriz[1] = "numerodeguia";
    matriz[2] = numerodeguia;
    matriz[3] = "numerodepallet";
    matriz[4] = numerodepallet;
    matriz[5] = "secuenciapallet";
    matriz[6] = secuenciapallet;
    matriz[7] = "codigodeespecie";
    matriz[8] = codigodeespecie;
    matriz[9] = "nombreespecie";
    matriz[10] = nombreespecie;
    matriz[11] = "codigovariedad";
    matriz[12] = codigovariedad;
    matriz[13] = "nombrevariedad";
    matriz[14] = nombrevariedad;
    matriz[15] = "codigobasepallet";
    matriz[16] = codigobasepallet;
    matriz[17] = "descripcionbasepallet";
    matriz[18] = descripcionbasepallet;
    matriz[19] = "productor";
    matriz[20] = productor;
    matriz[21] = "etiquetas";
    matriz[22] = etiquetas;
    matriz[23] = "unidades";
    matriz[24] = unidades;
    matriz[25] = "calibre";
    matriz[26] = calibre;
    matriz[27] = "categoria";
    matriz[28] = categoria;
    matriz[29] = "kilosnetoscaja";
    matriz[30] = kilosnetoscaja;
    matriz[31] = "kilosbrutoscaja";
    matriz[32] = kilosbrutoscaja;
    matriz[33] = "fechaembalaje";
    matriz[34] = fechaembalaje;
    matriz[35] = "contenedor";
    matriz[36] = contenedor;
    matriz[37] = "sellocia";
    matriz[38] = sellocia;
    matriz[39] = "termografo";
    matriz[40] = termografo;
    matriz[41] = "id";
    matriz[42] = id;

    respuesta = callAjax(matriz, "app/ajax/controlembarque.ajax.php");

    titulo = "Pale a Pale";
    mensaje = "Ha sido Actualizado Con Exito";
    carga = "base";

    mnsActOk(titulo, mensaje, carga);
    cargaControlembarqueDetalle();
}

function btnDetalleControlembarque(id) {
    window.location = "controlembarque-detallenew-" + id;
}

function cargaControlembarqueDetalleNEW() {
    indice = $("#indice").val();
    $("#btnact").html(
        '<a class="btn btn-outline-dark" href="controlembarque-detalle-' +
        indice +
        '">Return Back</a>'
    );
}

function agregarPaleaPale() {
    $("#numerodeguia").val($("#guia").val());
    $("#numerodepallet").val("");
    $("#secuenciapallet").val("");
    $("#codigodeespecie").val("");
    $("#nombreespecie").val("");
    $("#codigovariedad").val("");
    $("#nombrevariedad").val("");
    $("#codigobasepallet").val("");
    $("#descripcionbasepallet").val("");
    $("#productor").val("");
    $("#etiquetas").val("");
    $("#unidades").val("");
    $("#calibre").val("");
    $("#categoria").val("");
    $("#kilosnetoscaja").val("");
    $("#kilosbrutoscaja").val("");
    $("#fechaembalaje").val("");
    $("#contenedor").val("");
    $("#sellocia").val("");
    $("#termografo").val("");
    $("#modalPaleaPale").modal("show");

    $("#mdlnuevo").show();
    $("#mdlactualizar").hide();
}

// Normalización automática del contenedor (mayúsculas y eliminación de caracteres no alfanuméricos)
$(document).on("blur", "#contenedor", function () {
    var raw = $(this).val();
    if (raw && raw !== "") {
        // MAEU 205122 = MAEU205122, MAEU-205122 = MAEU205122, MAEU20512-2 = MAEU205122
        var clean = raw.toString().toUpperCase().replace(/[^A-Z0-9]/g, '');
        $(this).val(clean);

        // Disparar validación visual si está disponible
        if (typeof validar_contenedor_gui === "function") {
            validar_contenedor_gui(clean, "Contenedor", "contenedor");
        }
    }
});

// Función independiente para obtener y renderizar Archivos AT (Responsabilidad Única)
function cargarArchivosAT(id_declaracion) {
    let datos = new FormData();
    datos.append("atPorDeclaracion", "ok");
    datos.append("id_declaracion", id_declaracion);

    fetch("app/ajax/dusarchivo.ajax.php", {
        method: "POST",
        body: datos
    })
        .then(response => response.json())
        .then(respuestaAT => {
            console.log("Respuesta obtenida de la API (Archivos AT):", respuestaAT);
            let selectAT = $("#tipoDocumento");
            if (selectAT.length > 0) selectAT.html('<option value="">Seleccione DUS</option>');

            if (respuestaAT && respuestaAT.status == 200 && respuestaAT.detalle && respuestaAT.detalle.length > 0) {
                respuestaAT.detalle.forEach(file => {
                    if (selectAT.length > 0) selectAT.append('<option value="' + file.ruta_absoluta + '">' + file.dus + '</option>');
                });
            }
        })
        .catch(e => {
            console.error("Error asíncrono obteniendo archivos AT:", e);
        });
}

// Función para el botón de descargar de Opción A
function descargarDUSAT() {
    let url = $("#tipoDocumento").val();
    if (url) {
        window.open(url, '_blank');
    } else {
        alert("Seleccione un DUS que tenga archivo AT.");
    }
}
