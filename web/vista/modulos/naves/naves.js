 function cargaNavesInicio(){

    matriz = new Array(1);
    matriz[0] = "obtviatransporteselect";
    $("#via").empty;
    respuesta = callAjaxSelect(matriz, "app/ajax/viatransporte.ajax.php");
    $("#via").append(respuesta);
 
 }

function cargaNavesUpd() {
   
    matriz = new Array(1);
    matriz[0] = "obtviatransporteselect";
    $("#via").empty;
    respuesta = callAjaxSelect(matriz, "app/ajax/viatransporte.ajax.php");
    $("#via").append(respuesta);
   
   
    indice = $("#indice").val(); 

    console.log("llega al update " + indice);

    matriz = new Array(1);
    matriz[0] = "obtnave";
    matriz[1] = "id";
    matriz[2] = indice;

    respuesta = callAjax(matriz, "app/ajax/naves.ajax.php");

    $("#nombre").val(respuesta["detalle"][0].nombre);
    $("#codigo").val(respuesta["detalle"][0].codigo);
    $("#via").val(respuesta["detalle"][0].tipo);
    $("#fec1").html("Created At: " + respuesta["detalle"][0].fecha);
    $("#fec2").html("Updated At: " + respuesta["detalle"][0].fechamodificacion);

    if (respuesta["detalle"][0].estado == "1") {
        $("#inlineRadio1").prop("checked", true);
    }
    if (respuesta["detalle"][0].estado == "0") {
        $("#inlineRadio2").prop("checked", true);
    }
}
 
function cargaNaves() {
    //   let tabladsp = $("#tablaDetalle").DataTable({ bDestroy: true });
    let tabladsp = initDataTable("#tablaDetalle");
    matriz = new Array(1);
    matriz[0] = "obtnaves";
    respuesta = callAjax(matriz, "app/ajax/naves.ajax.php");

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        detDepBorrar =
            '<button class="btn btn-datatable btn-icon " type="button" onclick="btnElinaves(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-delete"></i></button>';
        detDepLeer =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVernaves(' +
            respuesta[clave].id +
            ')"><i class="mdi mdi-eye"></i></i></button>';
        detDepActualizar =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActnaves(' +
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
                ' <button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnElinaves(' +
                respuesta[clave].id +
                ')"><i data-feather="trash-2"></i></button>';
        } else {
            detDepBorrar = "";
        }

        if (auxDspLeer == "1") {
            detDepLeer =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVernaves(' +
                respuesta[clave].id +
                ')"><i data-feather="clipboard"></i> </button>';
        } else {
            detDepLeer = "";
        }

        if (auxDspActualizar == "1") {
            detDepActualizar =
                '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActnaves(' +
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
                respuesta[clave].codigo,
                auxstatus,
                respuesta[clave].fecha,
                detDepLeer + detDepActualizar + detDepBorrar,
            ])
            .draw(false);
    }
    feather.replace();
}

function btnActnaves(id) {
    window.location = "naves-update-" + id;
}
function btnVernaves(id) {
    window.location = "naves-read-" + id;
}
function btnNuevonaves() {
    window.location = "naves-create";
}

function grabarNuevonaves() {
    nombre = $("#nombre").val();
    codigo = $("#codigo").val();
    tipo = $("#via").val();

    auxValidacion = "";
    auxValidacion = auxValidacion + validar_espacio(nombre, "nombre", "nombre");

    if (auxValidacion != "") {
        return;
    }

    matriz = new Array(1);
    matriz[0] = "nuevonaves";
    matriz[1] = "nombre";
    matriz[2] = nombre;
    matriz[3] = "codigo";
    matriz[4] = codigo;
    matriz[5] = "tipo";
    matriz[6] = tipo;

    respuesta = callAjax(matriz, "app/ajax/naves.ajax.php");

    console.log(respuesta);
    id = respuesta.detalle[0].id;
    if (respuesta["status"] == "200") {
        console.log("id => " + id);
        resp = mnsNuevoRegistroURL(
            "Nave",
            "Nave " + nombre + " Id " + id + " Creada correctamente",
            "naves-update-" + id
        );
    } else {
        console.log("llegando desde crear, error");
    }
}

function grabarActNaves() {
  
    bloquearBoton("btnAct");
    setTimeout(function() {
    // Todo lo que pongas aquí se ejecutará después de 5 segundos
            nombre = $("#nombre").val();
                    codigo = $("#codigo").val();
                    tipo = $("#via").val();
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
                    matriz[0] = "actnaves";
                    matriz[1] = "nombre";
                    matriz[2] = nombre;
                    matriz[3] = "codigo";
                    matriz[4] = codigo;
                    matriz[5] = "tipo";
                    matriz[6] = tipo;
                    matriz[7] = "estado";
                    matriz[8] = estado;
                    matriz[9] = "id";
                    matriz[10] = id;

                    respuesta = callAjax(matriz, "app/ajax/naves.ajax.php");

                    titulo = "naves";
                    mensaje = "Ha sido Actualizado Con Exito...";
                    carga = "base";

                    mnsActOk(titulo, mensaje, carga);
                    desbloquearBoton("btnAct");
    }, 200);
    
}

function btnElinaves(id) {
    titulo = "Eliminar";
    mensaje = "¿Eliminar ?";
    carga = "eliminarnaves";
    modalEliminar(titulo, mensaje, carga, id);
}

function eliminarnaves(id) {
    matriz = new Array(1);
    matriz[0] = "eliminarnaves";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/naves.ajax.php");

    window.location = "naves";
}
