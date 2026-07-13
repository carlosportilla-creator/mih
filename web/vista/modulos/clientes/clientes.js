/**
 * Función para gestionar la navegación entre diferentes paneles en la interfaz.
 *
 * @param {string} opc - El número del panel para mostrar como un string.
 */
function toggleNavPanelCliente2(opc) {
    const navs = [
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
    const ps = ["#p1", "#p2", "#p3", "#p4", "#p5", "#p6", "#p7", "#p8", "#p9"];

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
    toggleNavPanelCliente2(null);
});

function agregarUsuarioAvisos() {
    cliente = $("#indice").val();
    nombre = $("#nombreAvisos").val();
    nombre = nombre.toUpperCase();
    correo = $("#correoAvisos").val();
    correo = correo.toLowerCase();
    tipo = $("#tipoaviso").val();

    res = validar_espacio(nombre, nombre, "nombreAvisos");
    res = res + validar_select(tipo, "tipoaviso", "tipoaviso");
    res = res + validar_correo(correo, correo, "correoAvisos");

    if (res != "") {
        mnsValidacionCampos("ERROR", res, res);
        return;
    }

    matriz = new Array(1);
    matriz[0] = "nuevoAviso";
    matriz[1] = "cliente";
    matriz[2] = cliente;
    matriz[3] = "nombre";
    matriz[4] = nombre;
    matriz[5] = "correo";
    matriz[6] = correo;
    matriz[7] = "tipo";
    matriz[8] = tipo;
    respuesta = callAjax(matriz, "app/ajax/clientes.ajax.php");

    cargaavisoscliente(cliente);
}
function cargaavisoscliente(id) {
    // Destruir instancia anterior si existe
    if ($.fn.DataTable.isDataTable("#table_avisos")) {
        $("#table_avisos").DataTable().destroy();
    }

    let tabladsp = initDataTableSimple("#table_avisos");

    matriz = new Array(1);
    matriz[0] = "obtavisos";
    matriz[1] = "id";
    matriz[2] = id;
    respuesta = callAjax(matriz, "app/ajax/clientes.ajax.php");
    if (respuesta["status"] == "404") {
        return;
    }
    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepBorrar =
            ' <button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliAviso(' +
            respuesta[clave].id +
            ')"><i data-feather="trash-2"></i></button>';

        tabladsp.row
            .add([
                respuesta[clave].nombre,
                respuesta[clave].correo,
                respuesta[clave].nombreaviso,
                detDepBorrar,
            ])
            .draw(false);
    }
    feather.replace();
}

function agregarConsignatarioCliente() {
    cliente = $("#indice").val();
    consignatario = $("#consignatario").val();
    let codigo = $("#homologacion_consignatario").val();

    matriz = new Array(1);
    matriz[0] = "nuevoConsignatario";
    matriz[1] = "cliente";
    matriz[2] = cliente;
    matriz[3] = "consignatario";
    matriz[4] = consignatario;
    matriz[5] = "codigo";
    matriz[6] = codigo;
    respuesta = callAjax(matriz, "app/ajax/clientes.ajax.php");

    cargaconsignatarioscliente(cliente);
}
function cargaconsignatarioscliente(id) {
    // Destruir instancia anterior si existe
    if ($.fn.DataTable.isDataTable("#table_consig")) {
        $("#table_consig").DataTable().destroy();
    }

    let tabladsp = initDataTableSimple("#table_consig");

    matriz = new Array(1);
    matriz[0] = "obtconsignatarios";
    matriz[1] = "id";
    matriz[2] = id;
    respuesta = callAjax(matriz, "app/ajax/clientes.ajax.php");
    if (respuesta["status"] == "404") {
        return;
    }
    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepBorrar =
            ' <button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliConsignatario(' +
            respuesta[clave].id +
            ')"><i data-feather="trash-2"></i></button>';

        let codigoHomo = respuesta[clave].codigo ? respuesta[clave].codigo : "";
        let inputHomo = `<input type="text" class="form-control form-control-sm" id="consig_homo_${respuesta[clave].id}" value="${codigoHomo}" placeholder="Homologación">`;
        let btnActualizar = `<button class="btn btn-datatable btn-icon btn-transparent-dark me-2" type="button" onclick="actConsignatarioHomologacion(${respuesta[clave].id})"><i data-feather="save"></i></button>`;
        
        tabladsp.row
            .add([
                respuesta[clave].id,
                respuesta[clave].nombreconsig,
                inputHomo,
                btnActualizar + detDepBorrar,
            ])
            .draw(false);
    }
    feather.replace();
}
function agregarAgentePuerto() {
    console.log("en agentes-puerto");
    cliente = $("#indice").val();
    agente = $("#agente").val();

    puertoEmbarque = $("#puertoEmbarque").val();

    console.log(cliente + "-" + agente + "-" + puertoEmbarque);

    matriz = new Array(1);
    matriz[0] = "nuevoAgentePuerto";
    matriz[1] = "cliente";
    matriz[2] = cliente;
    matriz[3] = "agente";
    matriz[4] = agente;
    matriz[5] = "puerto";
    matriz[6] = puertoEmbarque;

    respuesta = callAjax(matriz, "app/ajax/clientes.ajax.php");

    cargaagentespuertocliente(cliente);
}

function cargaagentespuertocliente(id) {
    // Destruir instancia anterior si existe
    if ($.fn.DataTable.isDataTable("#detAgentePuerto")) {
        $("#detAgentePuerto").DataTable().destroy();
    }

    let tabladsp = initDataTableSimple("#detAgentePuerto");

    matriz = new Array(1);
    matriz[0] = "obtagentepuerto";
    matriz[1] = "id";
    matriz[2] = id;
    respuesta = callAjax(matriz, "app/ajax/clientes.ajax.php");
    if (respuesta["status"] == "404") {
        return;
    }
    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepBorrar =
            ' <button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliAgentepuerto(' +
            respuesta[clave].id +
            ')"><i data-feather="trash-2"></i></button>';

        tabladsp.row
            .add([
                respuesta[clave].agente + "-" + respuesta[clave].razonsocial,
                respuesta[clave].puerto + "-" + respuesta[clave].nombre,
                detDepBorrar,
            ])
            .draw(false);
    }
    feather.replace();
}

function btnEliAviso(id) {
    titulo = "Eliminar";
    mensaje = "¿Eliminar Aviso ?";
    carga = "eliminaraviso";
    modalEliminar(titulo, mensaje, carga, id);
}
function eliminaraviso(id) {
    matriz = new Array(1);
    matriz[0] = "eliminaraviso";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/clientes.ajax.php");

    console.log(respuesta);
    indice = $("#indice").val();
    cargaavisoscliente(indice);
}
function btnEliConsignatario(id) {
    titulo = "Eliminar";
    mensaje = "¿Eliminar Consignatario ?";
    carga = "eliminarconsignatario";
    modalEliminar(titulo, mensaje, carga, id);
}

function eliminarconsignatario(id) {
    matriz = new Array(1);
    matriz[0] = "eliminaraconsignatario";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/clientes.ajax.php");

    console.log(respuesta);
    indice = $("#indice").val();
    cargaconsignatarioscliente(indice);
}

function btnEliAgentepuerto(id) {
    titulo = "Eliminar";
    mensaje = "¿Eliminar Agente - Puerto ?";
    carga = "eliminaragentepuerto";
    modalEliminar(titulo, mensaje, carga, id);
}

function eliminaragentepuerto(id) {
    matriz = new Array(1);
    matriz[0] = "eliminaragentepuerto";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/clientes.ajax.php");

    console.log(respuesta);
    indice = $("#indice").val();
    cargaagentespuertocliente(indice);
}
function agregardetallefactura() {
    // item = 5 cliente = 20  dus = 200

    console.log("aca en js");
    item = "5";
    cliente = "20";
    dus = "200";
    ot = "0";

    matriz = new Array(1);
    matriz[0] = "nuevoitemfactura";
    matriz[1] = "item";
    matriz[2] = item;
    matriz[3] = "cliente";
    matriz[4] = cliente;
    matriz[5] = "ot";
    matriz[6] = ot;
    matriz[7] = "dus";
    matriz[8] = dus;
    respuesta = callAjax(matriz, "app/ajax/facturacion.ajax.php");
}
function cargaClientesCreate() {
    matrizRegiones = new Array(1);
    matrizRegiones[0] = "obtregionesselect";
    respuestaRegiones = callAjaxSelect(
        matrizRegiones,
        "app/ajax/regiones.ajax.php"
    );
    $("#region").html(respuestaRegiones);
}
function cargaClientes() {
    let tabladsp = initDataTable("#tablaDetalle");

    matriz = new Array(1);
    matriz[0] = "obtclientes";
    respuesta = callAjax(matriz, "app/ajax/clientes.ajax.php");

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepBorrar =
            '<button class="btn btn-datatable btn-icon " type="button" onclick="btnEliCategoria(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-delete"></i></button>';
        detDepLeer =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerServicios(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-eye"></i></i></button>';
        detDepActualizar =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActItem(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-grease-pencil"></i></button>';
        if (respuesta[clave].estado == "1") {
            auxstatus = "<span class='badge bg-success'>Activo</span>";
        }
        if (respuesta[clave].estado == "0") {
            auxstatus = "<span class='badge bg-danger'>Inactivo</span>";
        }

        auxDspBorrar = "1";
        auxDspActualizar = "1";
        auxDspLeer = "1";

        if (auxDspBorrar == "1") {
            detDepBorrar =
                ' <button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliItem(' +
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

        if (auxDspActualizar == "1") {
            detDepActualizar =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActClientes(' +
                respuesta[clave].id +
                ')"><i data-feather="edit"></i> </button>';
            detDepLeer = "";
        } else {
            detDepActualizar = "-";
        }

        tabladsp.row
            .add([
                respuesta[clave].id,
                respuesta[clave].razon,
                respuesta[clave].nombre,
                respuesta[clave].rut,
                auxstatus,
                respuesta[clave].fechamodificacion,
                detDepLeer + detDepActualizar + detDepBorrar,
            ])
            .draw(false);
    }
    feather.replace();
}

function btnNuevoClientes() {
    window.location = "clientes-create";
}

function cargaClientesUpd() {


     matriz = new Array(1);
     matriz[0] = "obtbrokerselect";
     respuesta = callAjaxSelect(matriz, "app/ajax/broker.ajax.php");
     $("#broker").html(respuesta);
     $('#broker option[value="0"]').remove();
     const select = document.getElementById('broker');
     const contenedor = document.getElementById('contenedorCheckboxes');
        
        // Limpiar contenedor previo
        contenedor.innerHTML = '';
        
        // Recorrer cada opción del select
        Array.from(select.options).forEach(opcion => {
             if (opcion.value == 0 || opcion.value == 1) return; // Omitir Seleccione y MIH (broker directo)

             // Crear wrapper div con clases de Bootstrap
             const wrapper = document.createElement('div');
             wrapper.className = 'form-check form-check-inline mb-2'; // Ajusta clases según necesites

             // Crear checkbox
             const checkbox = document.createElement('input');
             checkbox.type = 'checkbox';
             checkbox.className = 'form-check-input';
             checkbox.value = opcion.value;
             checkbox.id = 'check_' + opcion.value;
            
             // Crear label
             const label = document.createElement('label');
             label.className = 'form-check-label';
             label.htmlFor = checkbox.id;
             label.textContent = opcion.text;
            
             // Agregar al wrapper y luego al contenedor
             wrapper.appendChild(checkbox);
             wrapper.appendChild(label);
             contenedor.appendChild(wrapper);
        });

        // Load saved brokers
        let matrizBrokers = new Array(1);
        matrizBrokers[0] = "obtenerBrokersCliente";
        matrizBrokers[1] = "cliente";
        matrizBrokers[2] = $("#indice").val();
        let respBrokers = callAjax(matrizBrokers, "app/ajax/clientes.ajax.php");
        
        if (respBrokers && respBrokers.status == 200 && Array.isArray(respBrokers.detalle)) {
            let hasDefault = false;
            respBrokers.detalle.forEach(b => {
                if (b.is_default == "1") {
                    $("#broker").val(b.broker);
                    hasDefault = true;
                } else {
                    $("#check_" + b.broker).prop("checked", true);
                }
            });
            if (!hasDefault) {
                $("#broker").val(1);
            }
        }

     id = $("#indice").val();

     respuesta = callAjaxSelect( "obtregionesselect","app/ajax/regiones.ajax.php");
     $("#region").prepend(respuesta);

     respuesta = callAjaxSelect("obtespeciesselect","app/ajax/especies.ajax.php" );
     $("#codigoespecie").prepend(respuesta);

    cargaVariedadesCliente(id);

    cargaagentespuertocliente(id);

    cargaconsignatarioscliente(id);

    cargaavisoscliente(id);

    id = $("#indice").val();
    matriz = new Array(1);
    matriz[0] = "obtCliente";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/clientes.ajax.php");

    $("#region").val(respuesta["detalle"][0].region);

    actComunaRegion();

    $("#razon").val(respuesta["detalle"][0].razon);
    $("#rut").val(respuesta["detalle"][0].rut);
    $("#nombre").val(respuesta["detalle"][0].nombre);
    $("#giro").val(respuesta["detalle"][0].giro);
    $("#correo").val(respuesta["detalle"][0].correo);
    $("#fono").val(respuesta["detalle"][0].fono);
    $("#direccion").val(respuesta["detalle"][0].direccion);
    $("#comuna").val(respuesta["detalle"][0].comuna);
    $("#credito").val(respuesta["detalle"][0].credito);
    $("#fecha").val(respuesta["detalle"][0].fecha);
    $("#fechamod").val(respuesta["detalle"][0].fechamodificacion);
    if (respuesta["detalle"][0].estado == "1") {$("#inlineRadio1").prop("checked", true); }
    if (respuesta["detalle"][0].estado == "0") {  $("#inlineRadio2").prop("checked", true); }
    $("#tipo_embalaje").val(respuesta["detalle"][0].tipoembalaje);
    dspItemsclientes();
    /*razon rut nombre giro correo fono region comuna direccion fecha fechamod*/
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
function actComunaRegion() {
    id = $("#region").val();

    $("#comuna").empty();
    matriz = new Array(1);
    matriz[0] = "obtcomunasselect";
    matriz[1] = "id";
    matriz[2] = id;
    respuestaC = callAjaxSelectID(matriz, "app/ajax/comunas.ajax.php");
    $("#comuna").prepend(respuestaC);
}

function btnActClientes(id) {
    window.location = "clientes-update-" + id;
}
function grabarNuevoCliente() {
    razon = $("#razon").val();
    rut = $("#rut").val();
    nombre = $("#nombre").val();
    giro = $("#giro").val();
    correo = $("#correo").val();
    fono = $("#fono").val();
    pais = $("#pais").val();
    region = $("#region").val();
    provincia = "0";
    comuna = $("#comuna").val();
    direccion = $("#direccion").val();

    auxValidacion = "";
    auxValidacion =
        auxValidacion + validar_espacio(razon, "razonsocial", "razonsocial");
    auxValidacion = auxValidacion + validar_espacio(rut, "rut", "rut");
    auxValidacion = auxValidacion + validar_espacio(nombre, "nombre", "nombre");
    auxValidacion = auxValidacion + validar_espacio(giro, "giro", "giro");
    auxValidacion = auxValidacion + validar_espacio(correo, "correo", "correo");
    auxValidacion = auxValidacion + validar_espacio(fono, "fono", "fono");

    if (auxValidacion != "") {
        exit;
    }

    let matriz = new Array(1);
    matriz[0] = "nuevoCliente";
    matriz[1] = "razon";
    matriz[2] = razon;
    matriz[3] = "rut";
    matriz[4] = rut;
    matriz[5] = "nombre";
    matriz[6] = nombre;
    matriz[7] = "giro";
    matriz[8] = giro;
    matriz[9] = "correo";
    matriz[10] = correo;
    matriz[11] = "fono";
    matriz[12] = fono;
    matriz[13] = "pais";
    matriz[14] = pais;
    matriz[15] = "region";
    matriz[16] = region;
    matriz[17] = "comuna";
    matriz[18] = comuna;
    matriz[19] = "direccion";
    matriz[20] = direccion;

    // Llamar a la función AJAX y almacenar la respuesta.
    let respuesta = callAjax(matriz, "app/ajax/clientes.ajax.php");

    // Redirigir a la página de edición del nuevo banco si se creó correctamente.
    let id = respuesta.detalle[0].id;
    if (respuesta["status"] == "200") {
        window.location = "clientes-update-" + id;
    } else {
        console.log("Error al crear el banco");
    }
}

// Función para validar RUT único
function validarRutUnico(rut, idExcluir = null) {
    return new Promise((resolve) => {
        matriz = new Array(1);
        matriz[0] = "validarRutUnico";
        matriz[1] = "rut";
        matriz[2] = rut;
        if (idExcluir) {
            matriz[3] = "idExcluir";
            matriz[4] = idExcluir;
        }

        respuesta = callAjax(matriz, "app/ajax/clientes.ajax.php");

        if (respuesta["status"] == "200") {
            resolve(true); // RUT único
        } else {
            resolve(false); // RUT duplicado
        }
    });
}

function grabarActClientes() {
    var id = $("#indice").val();
    var razon = $("#razon").val();
    var rut = $("#rut").val();
    var nombre = $("#nombre").val();
    var giro = $("#giro").val();
    var correo = $("#correo").val();
    var fono = $("#fono").val();
    var pais = $("#pais").val();
    var region = $("#region").val();
    var comuna = $("#comuna").val();
    var direccion = $("#direccion").val();
    var credito = $("#credito").val();
    var estado = $("#inlineRadio1").prop("checked") ? "1" : "0";

    if (!razon || !rut || !nombre) {
        mnsValidacionCampos("CLIENTES", "Los campos Razón Social, RUT e Identificador (Nombre) son obligatorios", "base");
        return;
    }

    var matriz = [
        "actCliente",
        "id", id,
        "razon", razon,
        "rut", rut,
        "nombre", nombre,
        "giro", giro,
        "correo", correo,
        "fono", fono,
        "pais", pais,
        "region", region,
        "comuna", comuna,
        "direccion", direccion,
        "credito", credito,
        "estado", estado
    ];

    var respuesta = callAjax(matriz, "app/ajax/clientes.ajax.php");

    if (respuesta && (respuesta["status"] == "200" || respuesta == "ok")) {
        mnsActOk("CLIENTES", "El cliente ha sido actualizado con éxito", "base");
    } else {
        var detalle = (respuesta && respuesta["detalle"]) ? respuesta["detalle"] : "Error desconocido";
        mnsValidacionCampos("CLIENTES", "Error al actualizar: " + detalle, "base");
    }
}

function grabarBrokersCierre() {
    let cliente = $("#indice").val();
    let brokerDefault = $("#broker").val();
    let brokersOpcionales = [];

    $("#contenedorCheckboxes input:checked").each(function() {
        brokersOpcionales.push($(this).val());
    });

    let matriz = [
        "guardarBrokersCliente",
        "cliente", cliente,
        "broker_default", brokerDefault,
        "brokers", JSON.stringify(brokersOpcionales)
    ];

    let respuesta = callAjax(matriz, "app/ajax/clientes.ajax.php");
    
    // Also save the credit info by triggering main client save
    grabarActClientes();

    if (respuesta && (respuesta["status"] == "200" || respuesta == "ok")) {
        mnsActOk("CLIENTES", "Los brokers han sido actualizados con éxito", "base");
    } else {
        var detalle = (respuesta && respuesta["detalle"]) ? respuesta["detalle"] : "Error desconocido";
        mnsValidacionCampos("CLIENTES", "Error al actualizar brokers: " + detalle, "base");
    }
}
function dspItemsclientes() {
    id = $("#indice").val();

    // Destruir instancia anterior si existe
    if ($.fn.DataTable.isDataTable("#table_itemscliente")) {
        $("#table_itemscliente").DataTable().destroy();
    }

    let tabladsp = initDataTableSimple("#table_itemscliente");
    matriz = new Array(1);
    matriz[0] = "obtitemsprecio";
    matriz[1] = "id";
    matriz[2] = id;
    respuesta = callAjax(matriz, "app/ajax/clientes.ajax.php");
    console.log(respuesta);
    let claves = Object.keys(respuesta);
 
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];
        if (respuesta[clave].estado == "1") {
             
            //  if (respuesta[clave].estado == "1") {  auxstatus = "<span class='badge bg-success'>Activo</span>"; }
             // if (respuesta[clave].estado == "0") {  auxstatus = "<span class='badge bg-danger'>Inactivo</span>";  }

             auxDspBorrar = "1";
             auxDspActualizar = "1";
             auxDspLeer = "1";
             auxdetitem = "'" + respuesta[clave].item + "'";

              // proceso actualizacion cierre negocios  
              // resaux =     grabarActCierreFinal(respuesta[clave].id, id, auxdetitem, respuesta[clave].precio );

             if (auxDspActualizar == "1") {
                 detDepActualizar = '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActCierre(' + respuesta[clave].id +", " + id +", " + auxdetitem +  ", " + respuesta[clave].precio +  ')"><i data-feather="edit"></i> </button>';
                 detDepLeer = "";
             } else {
                detDepActualizar = "-";
             }

             $auxpreciocliente = respuesta[clave].preciocliente;

            if ($auxpreciocliente == null) {
                $auxpreciocliente = respuesta[clave].precio;
            } else {
                $auxpreciocliente = respuesta[clave].preciocliente;
            }

            tabladsp.row
                .add([
                    respuesta[clave].id,
                    respuesta[clave].nombrecategoria,
                    respuesta[clave].nombresubcategoria,
                    respuesta[clave].item,
                    respuesta[clave].precio,
                    $auxpreciocliente,
                    auxstatus,
                    detDepActualizar,
                ])
                .draw(false);

              
        }
    }
    feather.replace();
}
function agregarCierre() {
    $("#modalCierreNegoocio").modal("show");
}
function btnActCierre(item, cliente, nombreitem, precio) {

     $("#modalCierreNegoocio").modal("show");

     $("#idcierre").val(item);

    $("#nombreitem").val(nombreitem);
    $("#preciolista").val(precio);
    $("#preciocierre").val("");

    matriz = new Array(1);
    matriz[0] = "obtitemcierre";
    matriz[1] = "item";
    matriz[2] = item;
    matriz[3] = "cliente";
    matriz[4] = cliente;
    respuesta = callAjax(matriz, "app/ajax/clientes.ajax.php");

    if (respuesta?.[0]?.precio) {
        $("#preciocierre").val(respuesta[0].precio);
    } else {
        console.log("respuesta[0].precio no existe");
    }
}

function acttipoembalaje() {
    indice = $("#indice").val();
    tipo = $("#tipo_embalaje").val();

    if (tipo != "0") {
        matriz = new Array(1);
        matriz[0] = "actTipoembalaje";
        matriz[1] = "id";
        matriz[2] = indice;
        matriz[3] = "tipo";
        matriz[4] = tipo;

        respuesta = callAjax(matriz, "app/ajax/clientes.ajax.php");
    }
}
function grabarActCierre22() {

     $("#btngrabcierre").prop("disabled", true);
     $("#modalCierreNegoocio").modal("hide");
     document.getElementById("loadingScreen").style.display = "block";
     respuest = grabarActCierre();
     document.getElementById("loadingScreen").style.display = "none";
}

async function grabarActCierre2() {

            const $btn = $("#btngrabcierre"); 
            const $modal = $("#modalCierreNegoocio");
            const loadingScreen = document.getElementById("loadingScreen");

            // 1. Bloquear botón y mostrar loading
            $btn.prop("disabled", true);
            loadingScreen.style.display = "block";

            // 2. Cerrar modal y esperar a que termine la animación
            await new Promise((resolve) => {
                $modal.on("hidden.bs.modal", resolve); // Callback al cerrar
                $modal.modal("hide");
            });

            try {
                // 3. Ejecutar la función asíncrona (ajusta si usa callbacks)
                const respuest = await grabarActCierre(); // Asume que devuelve una Promise

                // 4. Manejar respuesta aquí si es necesario
                console.log("Respuesta:", respuest);
            } catch (error) {
                console.error("Error al grabar:", error);
            } finally {
                // 5. Restaurar UI (siempre se ejecuta, haya éxito o error)
                loadingScreen.style.display = "none";
                $btn.prop("disabled", false);
            }

}
function grabarActCierreFinal(item, cliente, nombreitem, precio) {
  
        console.log("detalle a procesar =>" + item +"-"+ cliente +"-"+ nombreitem +"-"+ precio + "/" ); 

/*
        matriz = new Array(1);
        matriz[0] = "actPrecioItem";
        matriz[1] = "item";
        matriz[2] = item;
        matriz[3] = "precio";
        matriz[4] = precio;
        matriz[5] = "cliente";
        matriz[6] = cliente;
        respuestaD = callAjax(matriz, "app/ajax/clientes.ajax.php");
       */
        return "ok";
       /*
        matriz = new Array(1);
        matriz[0] = "nuevoPrecioItem";
        matriz[1] = "item";
        matriz[2] = id;
        matriz[3] = "precio";
        matriz[4] = precio;
        matriz[5] = "cliente";
        matriz[6] = cliente;
        respuesta = callAjax(matriz, "app/ajax/clientes.ajax.php");
        */


}
function grabarActCierre() {

    id = $("#idcierre").val();
    precio = $("#preciocierre").val();
    cliente = $("#indice").val();

    matriz = new Array(1);
    matriz[0] = "nuevoPrecioItem";
    matriz[1] = "item";
    matriz[2] = id;
    matriz[3] = "precio";
    matriz[4] = precio;
    matriz[5] = "cliente";
    matriz[6] = cliente;
    respuesta = callAjax(matriz, "app/ajax/clientes.ajax.php");

    dspItemsclientes();
    $("#btngrabcierre").prop("disabled", false);

    return "ok";
}

function actCodEspecie() {
    $("#codigovariedad").empty();

    codigo = $("#codigoespecie").val();
    matriz = new Array(1);
    matriz[0] = "obtvariedadesselect";
    matriz[1] = "id";
    matriz[2] = codigo;

    respuesta = callAjaxSelectID(matriz, "app/ajax/variedades.ajax.php");
    $("#codigovariedad").append(respuesta);
}

function actCodVariedad() {
    //codigo = $("#codigovariedad").val();
    arancel = $("#codigovariedad option:selected").attr("value-arancel");
    $("#codigoarancel").val(arancel);

    //   console.log("condigo => " + codigo);
}

function agregarEspecieVariedad() {

    especie = $("#codigoespecie option:selected").html();
    variedad = $("#codigovariedad option:selected").html();

    arancel = $("#codigovariedad option:selected").attr("value-arancel");

    idvariedad = $("#codigovariedad option:selected").attr("value-id");

    codigoespecie = $("#codigoespecie").val();
    codigovariedad = $("#codigovariedad").val();
    codigoarancel = $("#codigoarancel").val();

    homologacion = $("#homologacion").val();
    let homologacion_especie = $("#homologacion_especie").val();

    if (homologacion ==""){ homologacion ="S/I";}
    if (homologacion_especie ==""){ homologacion_especie ="S/I";}

    id = $("#indice").val();

    matriz = new Array(1);
    matriz[0] = "nuevoEspecieVariedad";
    matriz[1] = "cliente";
    matriz[2] = id;
    matriz[3] = "variedad";
    matriz[4] = idvariedad;
    matriz[5] = "homologacion";
    matriz[6] = homologacion;
    matriz[7] = "homologacion_especie";
    matriz[8] = homologacion_especie;
    respuesta = callAjax(matriz, "app/ajax/clientes.ajax.php");

    console.log(respuesta);
    // id = respuesta.detalle[0].id;
    if (respuesta["status"] == "200") {
        cargaVariedadesCliente(id);
    } else {
        console.log("llegando desde crear, error");
    }
}

function cargaVariedadesCliente(id) {
    if ($.fn.DataTable.isDataTable("#detVariedad")) {
        $("#detVariedad").DataTable().destroy();
    }
    let tabladsp = initDataTableSimple("#detVariedad");

    matriz = new Array(1);
    matriz[0] = "obtvariedades";
    matriz[1] = "id";
    matriz[2] = id;
    respuesta = callAjax(matriz, "app/ajax/clientes.ajax.php");
    if (respuesta["status"] == "404") {
        return;
    }
    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepBorrar =
            '<button class="btn btn-datatable btn-icon " type="button" onclick="btnEliCategoria(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-delete"></i></button>';
        detDepLeer =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerServicios(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-eye"></i></i></button>';
        detDepActualizar =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActServicios(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-grease-pencil"></i></button>';
        if (respuesta[clave].estado == "1") {
            auxstatus =
                "<span class='badge bg-success'><strong>Activo</strong></span>";
        }
        if (respuesta[clave].estado == "0") {
            auxstatus =
                "<span class='badge bg-danger'><strong>Inactivo</strong></span>";
        }

        auxDspBorrar = "1";
        auxDspActualizar = "1";
        auxDspLeer = "1";

        detDepBorrar =
            ' <button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliVariedad(' +
            respuesta[clave].id +
            ')"><i data-feather="trash-2"></i></button>';

        let homo_esp = respuesta[clave].homologacion_especie ? respuesta[clave].homologacion_especie : "";
        let homo_var = respuesta[clave].homologacion ? respuesta[clave].homologacion : "";
        let inputHomoEsp = `<input type="text" class="form-control form-control-sm" id="var_homo_esp_${respuesta[clave].id}" value="${homo_esp}" placeholder="Esp">`;
        let inputHomoVar = `<input type="text" class="form-control form-control-sm" id="var_homo_${respuesta[clave].id}" value="${homo_var}" placeholder="Var">`;
        let btnActualizarVar = `<button class="btn btn-datatable btn-icon btn-transparent-dark me-2" type="button" onclick="actEspecieVariedadHomologacion(${respuesta[clave].id})"><i data-feather="save"></i></button>`;
        
        tabladsp.row
            .add([
                respuesta[clave].id,
                respuesta[clave].especie,
                respuesta[clave].variedad,
                inputHomoEsp,
                inputHomoVar,
                respuesta[clave].arancel,
                btnActualizarVar + detDepBorrar,
            ])
            .draw(false);
    }
    feather.replace();
}

function btnEliVariedad(id) {
    titulo = "Eliminar";
    mensaje = "¿Eliminar Variedad ?";
    carga = "eliminarvariedad";
    modalEliminar(titulo, mensaje, carga, id);
}

function eliminarvariedad(id) {
    indice = $("#indice").val();

    matriz = new Array(1);
    matriz[0] = "eliminarvariedad";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/clientes.ajax.php");

    console.log(respuesta);

    cargaVariedadesCliente(indice);
}

/*** */
function cargaServicios() {
    dspCategorias();
    dspSubcategorias();
    dspItems();

    respuesta = callAjaxSelect(
        "obtcategoriasselect",
        "app/ajax/servicios.ajax.php"
    );
    $("#categoriasub").prepend(respuesta);
    $("#categoriaitem").prepend(respuesta);
}

function cargaSubcategoriaselect() {
    id = $("#categoriaitem").val();
    $("#subcategoriaitem").empty();
    matriz = new Array(1);
    matriz[0] = "obtsubcatsel";
    matriz[1] = "id";
    matriz[2] = id;
    respuesta = callAjaxSelectID(matriz, "app/ajax/servicios.ajax.php");
    $("#subcategoriaitem").prepend(respuesta);
}

function nuevoItem() {
    item = $("#item").val();
    precio = $("#precio").val();
    categoriaitem = $("#categoriaitem").val();
    subcategoriaitem = $("#subcategoriaitem").val();

    matriz = new Array(1);
    matriz[0] = "nuevoItem";
    matriz[1] = "item";
    matriz[2] = item;
    matriz[3] = "precio";
    matriz[4] = precio;
    matriz[5] = "categoriaitem";
    matriz[6] = categoriaitem;
    matriz[7] = "subcategoriaitem";
    matriz[8] = subcategoriaitem;
    respuesta = callAjax(matriz, "app/ajax/servicios.ajax.php");

    console.log(respuesta);
    id = respuesta.detalle[0].id;
    if (respuesta["status"] == "200") {
        console.log("id => " + id);
        //dspItems();
        // window.location = "servicios-update-" + id;
    } else {
        console.log("llegando desde crear, error");
    }

    dspItems();
}

function dspCategorias() {
    let tabladsp = initDataTableSimple("#table_categoria");
    matriz = new Array(1);
    matriz[0] = "obtcategorias";
    respuesta = callAjax(matriz, "app/ajax/servicios.ajax.php");

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepBorrar =
            '<button class="btn btn-datatable btn-icon " type="button" onclick="btnEliCategoria(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-delete"></i></button>';
        detDepLeer =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerServicios(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-eye"></i></i></button>';
        detDepActualizar =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActServicios(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-grease-pencil"></i></button>';
        if (respuesta[clave].estado == "1") {
            auxstatus =
                "<span class='badge bg-success'><strong>Activo</strong></span>";
        }
        if (respuesta[clave].estado == "0") {
            auxstatus =
                "<span class='badge bg-danger'><strong>Inactivo</strong></span>";
        }

        auxDspBorrar = "1";
        auxDspActualizar = "1";
        auxDspLeer = "1";

        if (auxDspBorrar == "1") {
            detDepBorrar =
                ' <button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliServicios(' +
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

        if (auxDspActualizar == "1") {
            detDepActualizar =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActServicios(' +
                respuesta[clave].id +
                ')"><i data-feather="edit"></i> </button>';
            detDepLeer = "";
        } else {
            detDepActualizar = "-";
        }

        tabladsp.row
            .add([
                respuesta[clave].id,
                respuesta[clave].nombre,
                auxstatus,
                respuesta[clave].fecha,
                detDepLeer + detDepActualizar + detDepBorrar,
            ])
            .draw(false);
    }
    feather.replace();
}

function dspSubcategorias() {
    let tabladsp = initDataTableSimple("#table_subcategoria");
    matriz = new Array(1);
    matriz[0] = "obtsubcategorias";
    respuesta = callAjax(matriz, "app/ajax/servicios.ajax.php");

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepBorrar =
            '<button class="btn btn-datatable btn-icon " type="button" onclick="btnEliServicios(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-delete"></i></button>';
        detDepLeer =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerServicios(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-eye"></i></i></button>';
        detDepActualizar =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActServicios(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-grease-pencil"></i></button>';
        if (respuesta[clave].estado == "1") {
            auxstatus =
                "<span class='badge bg-success'><strong>Ingresado</strong></span>";
        }
        if (respuesta[clave].estado == "0") {
            auxstatus =
                "<span class='badge bg-danger'><strong>Inactivo</strong></span>";
        }

        auxDspBorrar = "1";
        auxDspActualizar = "1";
        auxDspLeer = "1";

        if (auxDspBorrar == "1") {
            detDepBorrar =
                ' <button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliServicios(' +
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

        if (auxDspActualizar == "1") {
            detDepActualizar =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActServicios(' +
                respuesta[clave].id +
                ')"><i data-feather="edit"></i> </button>';
            detDepLeer = "";
        } else {
            detDepActualizar = "-";
        }

        tabladsp.row
            .add([
                respuesta[clave].id,
                respuesta[clave].nombre,
                respuesta[clave].nombrecategoria,
                auxstatus,
                respuesta[clave].fecha,
                detDepLeer + detDepActualizar + detDepBorrar,
            ])
            .draw(false);
    }
    feather.replace();
}

function nuevoCategoria() {
    categoria = $("#categoria").val();

    auxValidacion = "";
    auxValidacion =
        auxValidacion + validar_espacio(categoria, "categoria", "categoria");

    if (auxValidacion != "") {
        return;
    }

    matriz = new Array(1);
    matriz[0] = "nuevocategoria";
    matriz[1] = "nombre";
    matriz[2] = categoria;

    respuesta = callAjax(matriz, "app/ajax/servicios.ajax.php");

    console.log(respuesta);
    id = respuesta.detalle[0].id;
    if (respuesta["status"] == "200") {
        console.log("id => " + id);
        dspCategorias();
        // window.location = "servicios-update-" + id;
    } else {
        console.log("llegando desde crear categoria, error");
    }
}

function nuevoSubcategoria() {
    subcategoria = $("#subcategoria").val();
    categoriasub = $("#categoriasub").val();

    auxValidacion = "";
    auxValidacion =
        auxValidacion +
        validar_espacio(subcategoria, "subcategoria", "subcategoria");
    auxValidacion =
        auxValidacion +
        validar_espacio(categoriasub, "categoriasub", "categoriasub");

    if (auxValidacion != "") {
        return;
    }

    matriz = new Array(1);
    matriz[0] = "nuevosubcategoria";
    matriz[1] = "categoria";
    matriz[2] = categoriasub;
    matriz[3] = "subcateria";
    matriz[4] = subcategoria;
    respuesta = callAjax(matriz, "app/ajax/servicios.ajax.php");

    console.log(respuesta);
    id = respuesta.detalle[0].id;
    if (respuesta["status"] == "200") {
        console.log("id => " + id);
        dspCategorias();
        // window.location = "servicios-update-" + id;
    } else {
        console.log("llegando desde crear, error");
    }
}
function btnActItem(id) {}

function btnEliItem(id) {
    titulo = "Eliminar";
    mensaje = "¿Eliminar Item?";
    carga = "eliminaritem";
    modalEliminar(titulo, mensaje, carga, id);
}
function eliminaritem(id) {
    matriz = new Array(1);
    matriz[0] = "eliminaritem";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/servicios.ajax.php");

    dspItems();
}

/**  asi va la cosa  */
function cargaServiciosUpd() {
    indice = $("#indice").val();

    matriz = new Array(1);
    matriz[0] = "obtBanco";
    matriz[1] = "id";
    matriz[2] = indice;

    respuesta = callAjax(matriz, "app/ajax/servicios.ajax.php");

    $("#nombre").val(respuesta["detalle"][0].nombre);
    $("#fec1").html("Created At: " + respuesta["detalle"][0].fecha);
    $("#fec2").html("Updated At: " + respuesta["detalle"][0].fechamodificacion);

    if (respuesta["detalle"][0].estado == "1") {
        $("#inlineRadio1").prop("checked", true);
    }
    if (respuesta["detalle"][0].estado == "0") {
        $("#inlineRadio2").prop("checked", true);
    }
}

function btnVerServicios(id) {
    window.location = "servicios-read-" + id;
}
function btnNuevoServicios() {
    window.location = "servicios-create";
}

function grabarNuevoServicios() {}

function grabarActServicios() {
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

    respuesta = callAjax(matriz, "app/ajax/servicios.ajax.php");

    titulo = "SERVICIOS";
    mensaje = "Ha sido Actualizado Con Exito";
    carga = "base";

    mnsActOk(titulo, mensaje, carga);
}

function btnEliServicios(id) {
    titulo = "Eliminar";
    mensaje = "¿Eliminar ?";
    carga = "eliminarservicios";
    modalEliminar(titulo, mensaje, carga, id);
}
function btnEliCategoria(id) {
    titulo = "Eliminar";
    mensaje = "¿Eliminar Categoria ?";
    carga = "eliminarcategoria";
    modalEliminar(titulo, mensaje, carga, id);
}

function eliminarcategoria(id) {
    matriz = new Array(1);
    matriz[0] = "eliminarcategoria";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/servicios.ajax.php");

    // window.location = "servicios";
}

function eliminarservicios(id) {
    matriz = new Array(1);
    matriz[0] = "eliminarservicios";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/servicios.ajax.php");

    window.location = "servicios";
}


function actConsignatarioHomologacion(id) {
    let codigo = $("#consig_homo_" + id).val();
    
    let matriz = new Array(1);
    matriz[0] = "actConsignatarioHomologacion";
    matriz[1] = "id";
    matriz[2] = id;
    matriz[3] = "codigo";
    matriz[4] = codigo;

    let respuesta = callAjax(matriz, "app/ajax/clientes.ajax.php");
    console.log("Update consig response:", respuesta);
    
    // Refresh table
    let cliente_id = $("#indice").val();
    cargaconsignatarioscliente(cliente_id);
}

function actEspecieVariedadHomologacion(id) {
    let hom_esp = $("#var_homo_esp_" + id).val();
    let hom_var = $("#var_homo_" + id).val();
    
    let matriz = new Array(1);
    matriz[0] = "actEspecieVariedadHomologacion";
    matriz[1] = "id";
    matriz[2] = id;
    matriz[3] = "homologacion_especie";
    matriz[4] = hom_esp;
    matriz[5] = "homologacion";
    matriz[6] = hom_var;

    let respuesta = callAjax(matriz, "app/ajax/clientes.ajax.php");
    console.log("Update var response:", respuesta);
    
    // Refresh table
    let cliente_id = $("#indice").val();
    cargaVariedadesCliente(cliente_id);
}
