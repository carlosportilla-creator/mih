/**
 * Función para gestionar la navegación entre diferentes paneles en la interfaz.
 *
 * @param {string} opc - El número del panel para mostrar como un string.
 */

$(document).ready(function () {
    // Obtiene la opción seleccionada guardada del almacenamiento local.
    var savedOpc = localStorage.getItem("selectedOpc");

    // Si hay una opción guardada, selecciona esa opción.
    if (savedOpc) {
        toggleNavPanelAgent(savedOpc);
    }
});

let tabCodigosCargados = false;
let tabPreciosCargados = false;

function toggleNavPanelAgent(opc) {
    var navs = ["#nav1", "#nav2", "#nav3", "#nav4"];
    var ps = ["#p1", "#p2", "#p3", "#p4"];

    let fetching = false;

    for (var i = 0; i < navs.length; i++) {
        if ((i + 1).toString() === opc) {
            $(navs[i]).show();
            $(ps[i]).addClass("active");

            if (opc === "3" && !tabCodigosCargados) {
                carga_detalle_codigos();
                tabCodigosCargados = true;
                fetching = true;
            }
            if (opc === "4" && !tabPreciosCargados) {
                carga_precios();
                tabPreciosCargados = true;
                fetching = true;
            }
        } else {
            $(navs[i]).hide();
            $(ps[i]).removeClass("active");
        }
    }

    localStorage.setItem("selectedOpc", opc);
    if (!fetching) {
        ajustarTablasEnPanel(`#nav${opc}`);
    }
}

// Lógica para el cálculo automático de códigos de despacho
$(document).on("input", "#inicio, #total", function () {
    let inicio = parseInt($("#inicio").val()) || 0;
    let total = parseInt($("#total").val()) || 0;
    let limite = 200;

    if (total > limite) {
        Swal.fire({
            title: "Límite Excedido",
            text: "El máximo de códigos permitidos es " + limite,
            icon: "warning",
            confirmButtonText: "Entendido",
        });
        total = limite;
        $("#total").val(limite);
    }

    if (inicio > 0 && total > 0) {
        $("#fin").val(inicio + total - 1);
    } else {
        $("#fin").val("");
    }
});

function cargaAgentes() {
    let t0 = performance.now();
    let tabladsp;
    if ($.fn.dataTable.isDataTable("#tablaAgentes")) {
        tabladsp = $("#tablaAgentes").DataTable();
    } else {
        tabladsp = initDataTable("#tablaAgentes");
    }
    
    tabladsp.clear().draw();
    
    let datos = new FormData();
    datos.append("obtagentes", "ok");

    $.ajax({
        url: "app/ajax/agentes.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            let claves = Object.keys(respuesta);
            tabladsp.clear();

            let filas = [];
            for (let i = 0; i < claves.length; i++) {
                let clave = claves[i];
                let item = respuesta[clave];

                let detDepBorrar =
                    '<button class="btn btn-datatable btn-icon " type="button" onclick="btnEliAgentes(' +
                    item.id +
                    ')"><i data-feather="trash-2"></i></button>';
                let detDepLeer =
                    '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerAgentes(' +
                    item.id +
                    ')"><i data-feather="eye"></i></button>';
                let detDepActualizar =
                    '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActAgentes(' +
                    item.id +
                    ')"><i data-feather="edit"></i></button>';

                let auxstatus = ""; 
                if (item.estado == "1") {
                    auxstatus = "<span class='badge bg-success'>Activo</span>";
                }
                if (item.estado == "0") {
                    auxstatus = "<span class='badge bg-danger'>Inactivo</span>";
                }

                filas.push([
                    item.id,
                    item.codigoagente,
                    item.razonsocial,
                    item.rut,
                    "<CENTER>" + auxstatus + "</CENTER>",
                    item.fecha,
                    "<CENTER>" + detDepLeer + detDepActualizar + detDepBorrar + "</CENTER>",
                ]);
            }
            
            tabladsp.rows.add(filas).draw(false);
            feather.replace();

            let t1 = performance.now();
            let tiempoCarga = (t1 - t0).toFixed(2);
            console.log(`⏱ [TEST RENDIMIENTO] Tiempo de carga y renderizado de Agentes: ${tiempoCarga} ms`);
            
            const Toast = Swal.mixin({
                toast: true,
                position: 'bottom-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
            Toast.fire({
                icon: 'info',
                title: `Agentes cargados en ${tiempoCarga}ms`
            });
        },
        error: function(err) {
            console.error("Error al cargar agentes:", err);
            tabladsp.draw(false);
        }
    });
}

function ingresarCodigosDespacho(agente) {
    let inicio = $("#inicio").val();
    let fin = $("#fin").val();
    let total = $("#total").val();

    auxValidacion = "";
    auxValidacion = auxValidacion + validar_espacio(inicio, "inicio", "inicio");
    auxValidacion = auxValidacion + validar_espacio(total, "total", "total");

    if (auxValidacion != "") {
        return; // Changed from exit to return to avoid JS error
    }

    // Bloqueo de botón para prevenir doble clic (60 segundos)
    let btn = $("#btnPrimerEnvioNo");
    btn.prop("disabled", true).html('<i class="fas fa-spinner fa-spin"></i> Procesando...');
    
    setTimeout(() => {
        btn.prop("disabled", false).html('Ingresar Codigos');
    }, 60000);

    // Crear la matriz de parámetros para la solicitud AJAX.
    let matriz = new Array(1);
    matriz[0] = "nuevoCodigosDespacho";
    matriz[1] = "inicio";
    matriz[2] = inicio;
    matriz[3] = "fin";
    matriz[4] = fin;
    matriz[5] = "total";
    matriz[6] = total;
    matriz[7] = "agente";
    matriz[8] = agente;

    // Llamar a la función AJAX y almacenar la respuesta.
    let respuesta = callAjax(matriz, "app/ajax/agentes.ajax.php");

    if (respuesta["status"] == "200") {
        carga_detalle_codigos();
        Swal.fire("Éxito", "Códigos generados correctamente", "success");
    } else {
        Swal.fire("Atención", respuesta.detalle || "Error al crear códigos", "error");
        // Desbloquear inmediatamente si hay error
        btn.prop("disabled", false).html('Ingresar Codigos');
    }
}

/**
 * Elimina lógicamente un código de despacho individual
 */
function eliminarCodigoDespacho(id) {
    Swal.fire({
        title: '¿Eliminar código?',
        text: "Este código libre será eliminado de forma segura.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            let matriz = new Array();
            matriz[0] = "eliminarCodigoDespacho";
            matriz[1] = "id";
            matriz[2] = id;

            let respuesta = callAjax(matriz, "app/ajax/agentes.ajax.php");
            
            if (respuesta && respuesta.status == 200) {
                carga_detalle_codigos();
                Swal.fire('Eliminado!', 'El código ha sido eliminado.', 'success');
            } else {
                Swal.fire('Error', respuesta.detalle || "No se pudo eliminar", 'error');
            }
        }
    });
}

function cargaAgentesUpd() {
    let indice = $("#indice").val();

    matrizTipoespecie = new Array(1);
    matrizTipoespecie[0] = "obttipoespecieselect";
    respuestaTipoespecie = callAjaxSelect(
        matrizTipoespecie,
        "app/ajax/tipoespecie.ajax.php"
    );

    $("#tipoespecie").html(respuestaTipoespecie);

    matrizRegiones = new Array(1);
    matrizRegiones[0] = "obtregionesselect";
    respuestaRegiones = callAjaxSelect(
        matrizRegiones,
        "app/ajax/regiones.ajax.php"
    );
    $("#region").html(respuestaRegiones);

    let matriza = new Array(1);
    matriza[0] = "obtAgente";
    matriza[1] = "id";
    matriza[2] = indice;

    let respuesta2 = callAjax(matriza, "app/ajax/agentes.ajax.php");

    let detalle = respuesta2["detalle"][0];

    $("#region").val(detalle.region);

    actComuna();
 
    $("#razonsocial").val(detalle.razonsocial);
    $("#rut").val(detalle.rut);
    $("#direccion").val(detalle.direccion);
    $("#fono1").val(detalle.fono1);
    $("#correo").val(detalle.correo);

    $("#comuna").val(detalle.comuna);

    $("#codigoagente").val(detalle.codigoagente);

    $("#useragente").val(detalle.user);
    $("#passagente").val(detalle.pass);

    if (detalle.estadodespacho == "0") {
        $("#inlineRadio1").prop("checked", true);
    }

    if (detalle.estadodespacho == "1") {
        $("#inlineRadio2").prop("checked", true);
        $("#btnPrimerEnvio").prop("disabled", true);
    }

    matriz = new Array(1);
    matriz[0] = "obtviatransporteselect";
    respuestatipoo = callAjaxSelect(matriz, "app/ajax/viatransporte.ajax.php");
    $("#viatransporte").html(respuestatipoo);

    matriz = new Array(1);
    matriz[0] = "obtTipooperacionselect";
    respuestatipoo = callAjaxSelect(matriz, "app/ajax/tipooperacion.ajax.php");
    $("#tipooperacion").html(respuestatipoo);
    $("#tipooperacion").val("200");

    matriz = new Array(1);
    matriz[0] = "obtclientesselect";
    respuestacli = callAjaxSelect(matriz, "app/ajax/clientes.ajax.php");
    $("#cliente").html(respuestacli);

    /*********************** */

    /// CARGA DE TABS MEDIANTE LAZY LOAD EN toggleNavPanelAgent
}
function actactivo() {
    $("#inlineRadio1").prop("checked", true);
    $("#btnPrimerEnvio").prop("disabled", false);
}
function actinactivo() {
    $("#inlineRadio2").prop("checked", true);
    $("#btnPrimerEnvio").prop("disabled", true);
}
function ingresarPrecio(agente) {
    let tipoespecie = $("#tipoespecie").val();
    let tipoembarque = $("#tipoembarque").val();
    let precio = $("#precio").val();
    let viatransporte = $("#viatransporte").val();
    let cliente = $("#cliente").val();
    let tipooperacion = $("#tipooperacion").val();

    //  estadoprecio = validarprecio(tipoespecie, tipoembarque);

    // if (estadoprecio == 1) {
    //   mnsActOk("PRECIO AGENTE", "Este precio ya ha sido ingresado.", "base");
    //  return;
    // }

    if (precio == "") {
        precio = "a";
    }

    auxValidacion = "";
    auxValidacion = auxValidacion + validar_numero(precio, "precio", "precio");
    auxValidacion =
        auxValidacion +
        validar_select(tipoespecie, "tipoespecie", "tipoespecie");
    auxValidacion =
        auxValidacion +
        validar_select(tipoembarque, "tipoembarque", "tipoembarque");
    auxValidacion =
        auxValidacion +
        validar_select(viatransporte, "viatransporte", "viatransporte");
    auxValidacion =
        auxValidacion +
        validar_select(tipooperacion, "tipooperacion", "tipooperacion");

    if (auxValidacion != "") {
        exit;
    }

    let matriz = new Array(1);
    matriz[0] = "nuevoPrecio";
    matriz[1] = "tipoespecie";
    matriz[2] = tipoespecie;
    matriz[3] = "tipoembarque";
    matriz[4] = tipoembarque;
    matriz[5] = "precio";
    matriz[6] = precio;
    matriz[7] = "agente";
    matriz[8] = agente;
    matriz[9] = "viatransporte";
    matriz[10] = viatransporte;
    matriz[11] = "cliente";
    matriz[12] = cliente;
    matriz[13] = "tipooperacion";
    matriz[14] = tipooperacion;

    let respuesta = callAjax(matriz, "app/ajax/agentes.ajax.php");

    // Redirigir a la página de edición del nuevo banco si se creó correctamente.
    let id = respuesta.detalle[0].id;
    if (respuesta["status"] == "200") {
        carga_precios();
    } else {
        console.log("Error al crear");
    }
}
function validarprecio(auxtipoespecie, auxtipoembarque) {
    indice = $("#indice").val();

    let tabladsp = initDataTableSimple("#tablaPrecios");

    let matriz = new Array(1);
    matriz[0] = "obtprecioagente";
    matriz[1] = "id";
    matriz[2] = indice;

    let respuesta = callAjax(matriz, "app/ajax/agentes.ajax.php");

    let claves = Object.keys(respuesta);

    let auxstatus = "0"; // Variable para el estado del banco.
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];
        let item = respuesta[clave];

        if (
            item.tipoespecie == auxtipoespecie &&
            item.tipoembarque == auxtipoembarque
        ) {
            auxstatus = "1";
        }
    }

    return auxstatus;
}

function carga_precios() {
    let t0 = performance.now();
    let indice = $("#indice").val();
    let tabladsp;
    if ($.fn.dataTable.isDataTable("#tablaPrecios")) {
        tabladsp = $("#tablaPrecios").DataTable();
    } else {
        tabladsp = initDataTableSimple("#tablaPrecios");
    }
    
    tabladsp.clear().draw();

    let datos = new FormData();
    datos.append("obtprecioagente", "ok");
    datos.append("id", indice);

    $.ajax({
        url: "app/ajax/agentes.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            if (respuesta["status"] == "404") {
                tabladsp.draw(false);
                return;
            }
            
            let claves = Object.keys(respuesta);
            tabladsp.clear();

            let filas = []; 
            for (let i = 0; i < claves.length; i++) {
                let clave = claves[i];
                let item = respuesta[clave];
                let tipoembarque = "";
                
                if (item.tipoembarque == "1") tipoembarque = "Camara";
                else if (item.tipoembarque == "2") tipoembarque = "Contenedor";
                else if (item.tipoembarque > "3") tipoembarque = "Otro";

                let detDepBorrar =
                    '<center><button class="btn btn-datatable btn-icon " type="button" onclick="btnEliPrecio(' +
                    item.id +
                    ')"><i data-feather="trash-2"></i></button></center>';

                filas.push([
                    item.id,
                    item.nombretipoespecie,
                    tipoembarque,
                    item.nombrevia,
                    item.nombrecliente,
                    item.nombretipo,
                    item.precio,
                    detDepBorrar,
                ]);
            }
            
            tabladsp.rows.add(filas).draw(false);
            feather.replace();
            ajustarTablasEnPanel("#nav4");
            
            let t1 = performance.now();
            console.log(`⏱ [TEST RENDIMIENTO] carga_precios: ${(t1 - t0).toFixed(2)} ms`);
        },
        error: function(err) {
            console.error("Error al cargar precios:", err);
            tabladsp.draw(false);
        }
    });
}

function btnEliPrecio(id) {
    titulo = "Eliminar";
    mensaje = "¿Eliminar?";
    carga = "eliminarprecio";
    modalEliminar(titulo, mensaje, carga, id);
}

function eliminarprecio(id) {
    var datos = new FormData();
    let matriz = new Array(1);
    matriz[0] = "eliminarprecios";
    matriz[1] = "id";
    matriz[2] = id;

    let respuesta = callAjax(matriz, "app/ajax/agentes.ajax.php");

    // Redirigir

    carga_precios();
}
function carga_detalle_codigos() {
    let t0 = performance.now();
    let indice = $("#indice").val();
    let tabladsp;
    if ($.fn.dataTable.isDataTable("#tablaCodigosDespacho")) {
        tabladsp = $("#tablaCodigosDespacho").DataTable();
    } else {
        tabladsp = initDataTableSimple("#tablaCodigosDespacho");
    }

    tabladsp.clear().draw();

    let datos = new FormData();
    datos.append("obtcodigosagentedetalle", "ok");
    datos.append("id", indice);

    $.ajax({
        url: "app/ajax/agentes.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            let claves = Object.keys(respuesta);
            tabladsp.clear();

            let items = claves.map(k => respuesta[k]);
            items.sort((a, b) => {
                if (a.estado === "1" && b.estado !== "1") return -1;
                if (a.estado !== "1" && b.estado === "1") return 1;
                return 0;
            });

            let filas = [];
            for (let i = 0; i < items.length; i++) {
                let item = items[i];
                let btnEliminar = "";
                let auxstatus = ""; 

                if (item.estado == "2") {
                    auxstatus = "<span class='badge bg-danger'>Asignado</span>";
                }
                if (item.estado == "1") {
                    auxstatus = "<span class='badge bg-success'>Libre</span>";
                    if ($("#idrol").val() == "1") {
                        btnEliminar = ` <button type="button" class="btn btn-sm btn-outline-danger ms-2" onclick="eliminarCodigoDespacho(${item.id})" title="Eliminar Código"><i class="fas fa-trash"></i></button>`;
                    }
                }
                if (item.estado == "0") {
                    auxstatus = "<span class='badge bg-danger'>Utilizado</span>";
                }

                filas.push([
                    item.numero,
                    item.instructivo,
                    "<CENTER>" + auxstatus + btnEliminar + "</CENTER>",
                ]);
            }

            tabladsp.rows.add(filas).draw(false);
            feather.replace();
            ajustarTablasEnPanel("#nav3");
            
            let t1 = performance.now();
            console.log(`⏱ [TEST RENDIMIENTO] carga_detalle_codigos: ${(t1 - t0).toFixed(2)} ms`);
        },
        error: function(err) {
            console.error("Error al cargar códigos:", err);
            tabladsp.draw(false);
        }
    });
}

function actComuna() {
    id = $("#region").val();

    $("#comuna").empty();
    matriz = new Array(1);
    matriz[0] = "obtcomunasselect";
    matriz[1] = "id";
    matriz[2] = id;
    respuestaC = callAjaxSelectID(matriz, "app/ajax/comunas.ajax.php");
    $("#comuna").prepend(respuestaC);
}

function grabarActAgentes() {
    razonsocial = $("#razonsocial").val();
    rut = $("#rut").val();
    direccion = $("#direccion").val();
    representante = $("#representante").val();
    fono1 = $("#fono1").val();
    correo = $("#correo").val();
    region = $("#region").val();
    comuna = $("#comuna").val();
    id = $("#idagent").val();

    auxValidacion = "";
    auxValidacion =
        auxValidacion +
        validar_espacio(razonsocial, "razonsocial", "razonsocial");
    auxValidacion = auxValidacion + validar_espacio(rut, "rut", "rut");
    auxValidacion =
        auxValidacion + validar_espacio(direccion, "direccion", "direccion");
    auxValidacion =
        auxValidacion +
        validar_espacio(representante, "representante", "representante");
    auxValidacion = auxValidacion + validar_espacio(fono1, "fono1", "fono1");
    auxValidacion = auxValidacion + validar_espacio(correo, "correo", "correo");
    auxValidacion = auxValidacion + validar_espacio(region, "region", "region");
    auxValidacion = auxValidacion + validar_espacio(comuna, "comuna", "comuna");
    if (auxValidacion != "") {
        exit;
    }

    matriz[0] = "actAgentes";
    matriz[1] = "razonsocial";
    matriz[2] = razonsocial;
    matriz[3] = "rut";
    matriz[4] = rut;
    matriz[5] = "direccion";
    matriz[6] = direccion;
    matriz[7] = "fono1";
    matriz[8] = fono1;
    matriz[9] = "correo";
    matriz[10] = correo;
    matriz[11] = "region";
    matriz[12] = region;
    matriz[13] = "comuna";
    matriz[14] = comuna;
    matriz[15] = "id";
    matriz[16] = id;

    // Llamar a la función AJAX y mostrar el mensaje de éxito.
    let respuesta = callAjax(matriz, "app/ajax/agentes.ajax.php");
    mnsActOk("Agente", "Ha sido Actualizado Con Exito", "base");
}

/*************************************************************/
/*INICIO FUNCION BOTON NUEVO Agents */
/*************************************************************/
function btnNewAgents() {
    $("#newAgentsBlock").show();
    $("#beginAgents").hide();
}
/*************************************************************/
/*FIN FUNCION*/
/*************************************************************/

/*************************************************************/
/*INICIO FUNCION NUEVO Agents */
/*************************************************************/
function grabarNewAgents() {
    razonsocial = $("#razonsocial").val();
    rut = $("#rut").val();
    direccion = $("#direccion").val();
    representante = $("#representante").val();
    fono1 = $("#fono1").val();
    correo = $("#correo").val();
    region = $("#region").val();
    comuna = $("#comuna").val();

    auxValidacion = "";
    auxValidacion =
        auxValidacion +
        validar_espacio(razonsocial, "razonsocial", "razonsocial");
    auxValidacion = auxValidacion + validar_espacio(rut, "rut", "rut");
    auxValidacion =
        auxValidacion + validar_espacio(direccion, "direccion", "direccion");
    auxValidacion =
        auxValidacion +
        validar_espacio(representante, "representante", "representante");
    auxValidacion = auxValidacion + validar_espacio(fono1, "fono1", "fono1");
    auxValidacion = auxValidacion + validar_espacio(correo, "correo", "correo");
    auxValidacion = auxValidacion + validar_espacio(region, "region", "region");
    auxValidacion = auxValidacion + validar_espacio(comuna, "comuna", "comuna");

    if (auxValidacion != "") {
        exit;
    }

    var datos = new FormData();
    datos.append("newAgents", "ok");
    datos.append("razonsocial", razonsocial);
    datos.append("rut", rut);
    datos.append("direccion", direccion);
    datos.append("representante", representante);
    datos.append("fono1", fono1);
    datos.append("correo", correo);
    datos.append("region", region);
    datos.append("comuna", comuna);
    $.ajax({
        url: "ajax/agents.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            if (respuesta["status"] == "200") {
                titulo = "Base";
                mensaje = "Ha sido Creado Con Exito";
                carga = "base";

                mnsNuevoRegistro(titulo, mensaje, carga);
                btnActAgents(respuesta["detalle"][0].id);
            } else {
                alert("error=>" + respuesta["detalle"]);
            }
        },
    });
}
/*************************************************************/
/*FIN FUNCION*/
/*************************************************************/

/*************************************************************/
/*INICIO FUNCION VER Agents */
/*************************************************************/
function verAgents(id) {
    $("verRegionBloque").show();
    $("nuevaRegionBloque").hide();
    $("inicioRegiones").hide();

    var datos = new FormData();
    datos.append("obtagents", "ok");
    datos.append("id", id);
    $.ajax({
        url: "ajax/agents.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            let detalle = respuesta["detalle"][0];
            $("#verId").val(detalle.id);
            $("#verCodigoagente").val(detalle.codigoagente);
            $("#verRazonsocial").val(detalle.razonsocial);
            $("#verDireccion").val(detalle.direccion);
            $("#verRepresentante").val(detalle.representante);
            $("#verRegion").val(detalle.region);
            $("#verProvincia").val(detalle.provincia);
            $("#verComuna").val(detalle.comuna);
            $("#verFono1").val(detalle.fono1);
            $("#verFono2").val(detalle.fono2);
            $("#verFax").val(detalle.fax);
            $("#verCorreo").val(detalle.correo);
            $("#verCarnetaduana").val(detalle.carnetaduana);
        },
    });
}
/*************************************************************/
/*FIN FUNCION*/
/*************************************************************/

/*************************************************************/
/*INICIO FUNCION BTN ACT Agents */
/*************************************************************/
function btnActAgentes(id) {
    window.location = "agentes-update-" + id;
    $("veragentsBloque").hide();
    $("nuevaagentsBloque").hide();
    $("inicioagents").hide();
    $("modificaragents").show();

    var datos = new FormData();
    datos.append("obteneragents", "ok");
    datos.append("id", id);
    $.ajax({
        url: "ajax/agents.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            let detalle = respuesta["detalle"][0];
            $("#modId").val(detalle.id);
            $("#modCodigoagente").val(detalle.codigoagente);
            $("#modRazonsocial").val(detalle.razonsocial);
            $("#modDireccion").val(detalle.direccion);
            $("#modRepresentante").val(detalle.representante);
            $("#modRegion").val(detalle.region);
            $("#modProvincia").val(detalle.provincia);
            $("#modComuna").val(detalle.comuna);
            $("#modFono1").val(detalle.fono1);
            $("#modFono2").val(detalle.fono2);
            $("#modFax").val(detalle.fax);
            $("#modCorreo").val(detalle.correo);
            $("#modCarnetaduana").val(detalle.carnetaduana);
            $("#modId").val(id);
        },
    });
}
/*************************************************************/
/*FIN FUNCION*/
/*************************************************************/

/*************************************************************/
/*INICIO FUNCION ACTUALIZAR Agents */
/*************************************************************/

function grabarActAgentsPass() {
    id = $("#idagent").val();
    useragente = $("#useragente").val();
    passagente = $("#passagente").val();
    codigoagente = $("#codigoagente").val();

    // Console log removido por seguridad

    auxValidacion = "";
    auxValidacion =
        auxValidacion + validar_espacio(useragente, "Usuario", "Usuario");
    auxValidacion =
        auxValidacion + validar_espacio(passagente, "Password", "Password");
    auxValidacion =
        auxValidacion + validar_espacio(codigoagente, "codigo", "Codigo");

    if (auxValidacion != "") {
        exit;
    }

    var datos = new FormData();
    datos.append("actAgentsPass", "ok");
    datos.append("id", id);
    datos.append("user", useragente);
    datos.append("pass", passagente);
    datos.append("codigo", codigoagente);

    $.ajax({
        url: "app/ajax/agentes.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            if (respuesta["status"] == "200") {
                titulo = "agents";
                mensaje = "Ha sido Actualizado Con Exito";
                carga = "agents";

                mnsActOk(titulo, mensaje, carga);
            } else {
                alert(respuesta["detalle"]);
            }
        },
    });
}
/*************************************************************/
/*FIN FUNCION*/
/*************************************************************/

/*************************************************************/
/*INICIO FUNCION BOTON ELI Agents */
/*************************************************************/
function btnEliAgents(id) {
    titulo = "Agents";
    mensaje = "¿Eliminar ?";
    carga = "eliminaragents";
    modalEliminar(titulo, mensaje, carga, id);
}
/*************************************************************/
/*FIN FUNCION*/
/*************************************************************/

/*************************************************************/
/*INICIO FUNCION ELIMINAR Agents */
/*************************************************************/
function eliminaragents(id) {
    var datos = new FormData();
    datos.append("eliminarAgents", "ok");
    datos.append("id", id);
    $.ajax({
        url: "ajax/agents.ajax.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            window.location = "agents";
        },
    });
}
/*************************************************************/
/*FIN FUNCION*/
/*************************************************************/
