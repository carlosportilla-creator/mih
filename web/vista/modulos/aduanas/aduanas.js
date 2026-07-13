function cargaAduanasUpd() {

   const loadingScreen = document.getElementById("loadingScreen");
   if (loadingScreen) loadingScreen.style.display = "block";
   setTimeout(() => {
            indice = $("#indice").val();

            matriz = new Array(1);
            matriz[0] = "obtAduanasdet";
            matriz[1] = "id";
            matriz[2] = indice;

            respuesta = callAjax(matriz, "app/ajax/aduanas.ajax.php");

            $("#nombre").val(respuesta["detalle"][0].nombre);
            $("#codigo").val(respuesta["detalle"][0].codigo);
            $("#fec1").html("Created At: " + respuesta["detalle"][0].fecha);
            $("#fec2").html("Updated At: " + respuesta["detalle"][0].fechamodificacion);

            if (respuesta["detalle"][0].estado == "1") {
              $("#inlineRadio1").prop("checked", true);
            }
            if (respuesta["detalle"][0].estado == "0") {
              $("#inlineRadio2").prop("checked", true);
            }
              if (loadingScreen) loadingScreen.style.display = "none";
     }, 500); 

}

function cargaAduanas() {

   const loadingScreen = document.getElementById("loadingScreen");
   if (loadingScreen) loadingScreen.style.display = "block";
   setTimeout(() => {
              let tabladsp = initDataTable("#tablaDetalle");
              matriz = new Array(1);
              matriz[0] = "obtaduanas";
              respuesta = callAjax(matriz, "app/ajax/aduanas.ajax.php");

              let claves = Object.keys(respuesta);
              tabladsp.clear().draw();
              auxstatus = "";
              for (let i = 0; i < claves.length; i++) {
                let clave = claves[i];

                detDepBorrar =
                  '<button class="btn btn-datatable btn-icon " type="button" onclick="btnEliAduanas(' +
                  respuesta[clave].id +
                  ')"><i class="mdi mdi-delete"></i></button>';
                detDepLeer =
                  '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerAduanas(' +
                  respuesta[clave].id +
                  ')"><i class="mdi mdi-eye"></i></i></button>';
                detDepActualizar =
                  '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActAduanas(' +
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
                    ' <button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliAduanas(' +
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
                    '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActAduanas(' +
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

               if (loadingScreen) loadingScreen.style.display = "none";
     }, 500); 
}

function btnActAduanas(id) {
  window.location = "aduanas-update-" + id;
}
function btnVerAduanas(id) {
  window.location = "aduanas-read-" + id;
}
function btnNuevoAduanas() {
  window.location = "aduanas-create";
}

function grabarNuevoAduanas() {
  codigo = $("#codigo").val();
  nombre = $("#nombre").val();

  auxValidacion = "";
  auxValidacion = auxValidacion + validar_espacio(nombre, "nombre", "nombre");
  auxValidacion = auxValidacion + validar_espacio(codigo, "codigo", "codigo");

  if (auxValidacion != "") {
    return;
  }

  matriz = new Array(1);
  matriz[0] = "nuevoAduanas";
  matriz[1] = "nombre";
  matriz[2] = nombre;
  matriz[3] = "codigo";
  matriz[4] = codigo;

  respuesta = callAjax(matriz, "app/ajax/aduanas.ajax.php");

  console.log(respuesta);
  id = respuesta.detalle[0].id;
  if (respuesta["status"] == "200") {
    console.log("id => " + id);

    window.location = "aduanas-update-" + id;
  } else {
    console.log("llegando desde crear banco, error");
  }
}

function grabarActAduanas() {
   const loadingScreen = document.getElementById("loadingScreen");
   if (loadingScreen) loadingScreen.style.display = "block";
   setTimeout(() => {
          nombre = $("#nombre").val();
          codigo = $("#codigo").val();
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
          matriz[0] = "actAduanas";
          matriz[1] = "nombre";
          matriz[2] = nombre;
          matriz[3] = "codigo";
          matriz[4] = codigo;
          matriz[5] = "estado";
          matriz[6] = estado;
          matriz[7] = "id";
          matriz[8] = id;

          respuesta = callAjax(matriz, "app/ajax/aduanas.ajax.php");

          titulo = "ADUANAS";
          mensaje = "Ha sido Actualizado Con Exito";
          carga = "base";

          mnsActOk(titulo, mensaje, carga);
          if (loadingScreen) loadingScreen.style.display = "none";
     }, 500);     
}

function btnEliAduanas(id) {
  titulo = "Eliminar";
  mensaje = "¿Eliminar ?";
  carga = "eliminaraduanas";
  modalEliminar(titulo, mensaje, carga, id);
}

function eliminaraduanas(id) {
  matriz = new Array(1);
  matriz[0] = "eliminaraduanas";
  matriz[1] = "id";
  matriz[2] = id;

  respuesta = callAjax(matriz, "app/ajax/aduanas.ajax.php");

  window.location = "aduanas";
}
