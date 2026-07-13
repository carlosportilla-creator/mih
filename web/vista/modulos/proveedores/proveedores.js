var globalOpcionesBancos = "";
var cuentaIndex = 0;

function agregarFilaCuenta(banco = "", tipo = "0", numero = "") {
    cuentaIndex++;
    let isReadMode = window.location.href.indexOf("read") !== -1;
    let disabledAttr = isReadMode ? "disabled" : "";
    let btnEliminar = isReadMode ? "" : `<td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger" onclick="$('#filaCuenta_${cuentaIndex}').remove()"><i data-feather="trash-2"></i></button></td>`;

    let row = `
        <tr id="filaCuenta_${cuentaIndex}">
            <td><select class="form-select select-banco" ${disabledAttr}>${globalOpcionesBancos}</select></td>
            <td>
                <select class="form-select select-tipo" ${disabledAttr}>
                    <option value="0">Seleccione</option>
                    <option value="1">Cuenta Corriente</option>
                    <option value="2">Cuenta Vista</option>
                </select>
            </td>
            <td><input type="number" class="form-control input-numero" value="${numero}" required ${disabledAttr}></td>
            ${btnEliminar}
        </tr>
    `;
    $("#tablaCuentas tbody").append(row);
    if(banco !== "") {
        $(`#filaCuenta_${cuentaIndex} .select-banco`).val(banco);
    }
    $(`#filaCuenta_${cuentaIndex} .select-tipo`).val(tipo);
    if(typeof feather !== 'undefined') feather.replace();
}

function recolectarCuentas() {
    let cuentas = [];
    $("#tablaCuentas tbody tr").each(function() {
        let banco = $(this).find(".select-banco").val();
        let tipo = $(this).find(".select-tipo").val();
        let numero = $(this).find(".input-numero").val();
        if(banco && tipo && numero) {
            cuentas.push({
                "banco": banco,
                "tipo": tipo,
                "numero": numero
            });
        }
    });
    return JSON.stringify(cuentas);
}

function cargaDetProveedores() {
    var datos = new FormData();
    datos.append("obtbancosselect", "ok");

    $.ajax({
        url: "app/ajax/bancos.ajax.php",
        method: "POST",
        async: false,
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        success: function (respuesta) {
            globalOpcionesBancos = respuesta;
        },
    });

    var datos = new FormData();
    datos.append("obtinstitucionesselect", "ok");

    $.ajax({
        url: "app/ajax/instituciones.ajax.php",
        method: "POST",
        async: false,
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        success: function (respuesta) {
            $("#instituciones").prepend(respuesta);
        },
    });

    // Si estamos en modo crear, agregar una fila vacia por defecto
    if(window.location.href.indexOf("create") !== -1) {
        agregarFilaCuenta();
    }
}

function cargaProveedoresUpd() {
    indice = $("#indice").val();

    matriz = new Array(1);
    matriz[0] = "obtproveedor";
    matriz[1] = "id";
    matriz[2] = indice;

    respuesta = callAjax(matriz, "app/ajax/proveedores.ajax.php");

    $("#nombre").val(respuesta["detalle"][0].nombre);
    $("#rut").val(respuesta["detalle"][0].rut);
    $("#email").val(respuesta["detalle"][0].email);
    $("#instituciones").val(respuesta["detalle"][0].instituciones);

    // Llenar cuentas bancarias
    let cuentasRenderizadas = false;
    for(let i=0; i<respuesta["detalle"].length; i++) {
        if(respuesta["detalle"][i].bancos) {
            agregarFilaCuenta(respuesta["detalle"][i].bancos, respuesta["detalle"][i].tipocuenta, respuesta["detalle"][i].cuenta);
            cuentasRenderizadas = true;
        }
    }
    
    // Si no tenia cuentas, agregar una vacia
    if(!cuentasRenderizadas) {
        agregarFilaCuenta();
    }

    $("#fec1").html("Created At: " + respuesta["detalle"][0].fecha);
    $("#fec2").html("Updated At: " + respuesta["detalle"][0].fechamodificacion);

    if (respuesta["detalle"][0].estado == "1") {
        $("#inlineRadio1").prop("checked", true);
    }
    if (respuesta["detalle"][0].estado == "0") {
        $("#inlineRadio2").prop("checked", true);
    }
}

function cargaProveedores() {
    let tabladsp = initDataTable("#tablaDetalle");
    matriz = new Array(1);
    matriz[0] = "obtproveedores";
    respuesta = callAjax(matriz, "app/ajax/proveedores.ajax.php");

    console.log("Respuesta de proveedores:", respuesta);

    if (!respuesta || typeof respuesta !== "object") {
        console.error("Error: respuesta no es un objeto válido");
        return;
    }

    let claves = Object.keys(respuesta);
    console.log("Claves encontradas:", claves);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepBorrar =
            '<button class="btn btn-datatable btn-icon " type="button" onclick="btnEliProveedores(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-delete"></i></button>';
        detDepLeer =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerProveedores(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-eye"></i></i></button>';
        detDepActualizar =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActProveedores(' +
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
                ' <button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliProveedores(' +
                respuesta[clave].id +
                ')"><i data-feather="trash-2"></i></button>';
        } else {
            detDepBorrar = "";
        }

        if (auxDspLeer == "1") {
            detDepLeer =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerProveedores(' +
                respuesta[clave].id +
                ')"><i data-feather="clipboard"></i> </button>';
        } else {
            detDepLeer = "";
        }

        if (auxDspActualizar == "1") {
            detDepActualizar =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActProveedores(' +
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
                respuesta[clave].rut,
                auxstatus,
                respuesta[clave].fecha,
                detDepLeer + detDepActualizar + detDepBorrar,
            ])
            .draw(false);
    }
    feather.replace();
}

function btnActProveedores(id) {
    window.location = "proveedores-update-" + id;
}

function btnVerProveedores(id) {
    window.location = "proveedores-read-" + id;
}

function btnNuevoProveedores() {
    window.location = "proveedores-create";
}

function grabarNuevoProveedores() {
    nombre = $("#nombre").val();
    rut = $("#rut").val();
    email = $("#email").val();
    instituciones = $("#instituciones").val();
    let cuentasStr = recolectarCuentas();

    /*

  auxValidacion = "";
  auxValidacion = auxValidacion + validar_espacio(nombre, "nombre", "nombre");
  auxValidacion = auxValidacion + validar_rut(rut, "rut", "rut");
  auxValidacion = auxValidacion + validar_select(bancos, "bancos", "bancos");
  auxValidacion =
    auxValidacion + validar_select(tipocuenta, "tipocuenta", "tipocuenta");
  auxValidacion = auxValidacion + validar_numero(cuenta, "cuenta", "cuenta");
  auxValidacion = auxValidacion + validar_espacio(cuenta, "cuenta", "cuenta");

  auxValidacion = auxValidacion + validar_correo(email, "email", "email");
  auxValidacion =
    auxValidacion +
    validar_select(instituciones, "instituciones", "instituciones");

  alert("=>" + auxValidacion);

  if (auxValidacion != "") {
    return;
  }

  */

    matriz = new Array(1);
    matriz[0] = "nuevoproveedores";
    matriz[1] = "nombre";
    matriz[2] = nombre;
    matriz[3] = "rut";
    matriz[4] = rut;
    matriz[5] = "cuentas";
    matriz[6] = cuentasStr;
    matriz[7] = "email";
    matriz[8] = email;
    matriz[9] = "instituciones";
    matriz[10] = instituciones;

    console.log("Matriz Nueva:", matriz);
    respuesta = callAjax(matriz, "app/ajax/proveedores.ajax.php");
    console.log("Respuesta de API (Nueva):", respuesta);
    
    if (respuesta && respuesta.status == 200 && respuesta.detalle && respuesta.detalle[0]) {
        id = respuesta.detalle[0].id;
        window.location = "proveedores-update-" + id;
    } else {
        let errorMsg = (respuesta && respuesta.detalle) ? JSON.stringify(respuesta.detalle) : "Error desconocido al crear";
        mnsValidacionCampos("Error", "No se pudo crear el proveedor: " + errorMsg, "");
    }
}

function grabarActProveedores() {
    nombre = $("#nombre").val();
    id = $("#indice").val();

    rut = $("#rut").val();
    email = $("#email").val();
    instituciones = $("#instituciones").val();
    let cuentasStr = recolectarCuentas();
    val1 = $("#inlineRadio1").prop("checked");
    val2 = $("#inlineRadio2").prop("checked");

    if ($("#inlineRadio1").prop("checked")) {
        estado = "1";
    } else {
        estado = "0";
    }

    // console.log("=>" + estado + "<=");
    /*
  auxValidacion = '';
  auxValidacion = auxValidacion + validar_espacio(codigo, 'nombre', 'nombre');
  auxValidacion = auxValidacion + validar_espacio(codigo, 'rut', 'rut');
  auxValidacion = auxValidacion + validar_espacio(codigo, 'direccion', 'direccion');
  if (auxValidacion != '') { exit; }
  */

    matriz = new Array(1);
    matriz[0] = "actproveedor";
    matriz[1] = "nombre";
    matriz[2] = nombre;
    matriz[3] = "rut";
    matriz[4] = rut;
    matriz[5] = "cuentas";
    matriz[6] = cuentasStr;
    matriz[7] = "email";
    matriz[8] = email;
    matriz[9] = "instituciones";
    matriz[10] = instituciones;
    matriz[11] = "estado";
    matriz[12] = estado;
    matriz[13] = "id";
    matriz[14] = id;
 
    console.log("Matriz Actualizar:", matriz);
    respuesta = callAjax(matriz, "app/ajax/proveedores.ajax.php");
    console.log("Respuesta de API (Actualizar):", respuesta);

    if (respuesta && respuesta.status == 200) {
        titulo = "PROVEEDORES";
        mensaje = "Ha sido Actualizado Con Exito";
        carga = "base";
        mnsActOk(titulo, mensaje, carga);
    } else {
        let errorMsg = (respuesta && respuesta.detalle) ? JSON.stringify(respuesta.detalle) : "Error desconocido al actualizar";
        mnsValidacionCampos("Error", "No se pudo actualizar el proveedor: " + errorMsg, "");
    }
}

function btnEliProveedores(id) {
    titulo = "Eliminar";
    mensaje = "¿Eliminar ?";
    carga = "eliminarproveedores";
    modalEliminar(titulo, mensaje, carga, id);
}

function eliminarproveedores(id) {
    matriz = new Array(1);
    matriz[0] = "eliminarproveedores";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/proveedores.ajax.php");

    window.location = "proveedores";
}
