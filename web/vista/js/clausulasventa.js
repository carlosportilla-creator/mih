// BOTON NUEVO
function btnNuevoClausulasV() {
  $("#nuevoClausulasVBloque").show();
  $("#inicioClausulasV").hide();
}

// GRABAR NUEVO
function grabarNuevoClausulasV() {
  codigo = $("#nuevoCodigoClausulasV").val();
  nombre = $("#nuevoNombreClausulasV").val();

  auxValidacion = "";
  auxValidacion =
    auxValidacion + validar_espacio(codigo, "Codigo", "nuevoCodigoClausulasV");
  auxValidacion =
    auxValidacion + validar_espacio(nombre, "Nombre", "nuevoNombreClausulasV");

  auxValidacion =
    auxValidacion + validar_numero(codigo, "Codigo", "nuevoCodigoClausulasV");

  if (auxValidacion != "") {
    exit;
  }

  var datos = new FormData();
  datos.append("nuevoClausulasV", "ok");
  datos.append("codigo", codigo);
  datos.append("nombre", nombre);

  $.ajax({
    url: "ajax/clausulasventa.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      if (respuesta["status"] == "200") {
        /*
                              swal("¡OK!", "Cargo ha sido Creado", "success").then(function (result) {
                                    window.location = "cargos";
                              });

                */

        titulo = "Clausulas de Venta";
        mensaje = "Ha sido Creado Con Exito";
        carga = "clausulasventa";

        mnsNuevoRegistro(titulo, mensaje, carga);

        btnActClausulasV(respuesta["detalle"][0].id);
      } else {
        swal({
          title: "Error ",
          text: "¡ " + respuesta["detalle"] + " !",
          type: "error",
          confirmButtonText: "¡Cerrar!",
        }).then(function (result) {});
      }
    },
  });
}

// BOTON VER
function btnVerClausulasV(id) {
  $("#verClausulasVBloque").show();
  $("#nuevoClausulasVBloque").hide();
  $("#inicioClausulasV").hide();

  var datos = new FormData();
  datos.append("obtenerClausulasV", "ok");
  datos.append("id", id);

  $.ajax({
    url: "ajax/clausulasventa.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      $("#verCodigoClausulasV").val(respuesta["detalle"][0].codigo);
      $("#verNombreClausulasV").val(respuesta["detalle"][0].nombre);
    },
  });
}

// BOTON ACTUALIZAR
function btnActClausulasV(id) {
  $("#inicioClausulasV").hide();
  $("#nuevoClausulasVBloque").hide();
  $("#verClausulasVBloque").hide();
  $("#modificarClausulasVBloque").show();

  $("#modId").val(id);

  var datos = new FormData();
  datos.append("obtenerClausulasV", "ok");
  datos.append("id", id);

  $.ajax({
    url: "ajax/clausulasventa.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      $("#modCodigoClausulasV").val(respuesta["detalle"][0].codigo);
      $("#modNombreClausulasV").val(respuesta["detalle"][0].nombre);
      $("#modId").val(respuesta["detalle"][0].id);
    },
  });
}

// GRABAR ACTUALIZACION
function grabarActClausulasV() {
  codigo = $("#modCodigoClausulasV").val();
  nombre = $("#modNombreClausulasV").val();
  id = $("#modId").val();

  auxValidacion = "";
  auxValidacion =
    auxValidacion + validar_espacio(codigo, "Codigo", "modCodigoClausulasV");
  auxValidacion =
    auxValidacion + validar_espacio(nombre, "Nombre", "modNombreClausulasV");

  auxValidacion =
    auxValidacion + validar_numero(codigo, "Codigo", "modCodigoClausulasV");

  if (auxValidacion != "") {
    exit;
  }

  var datos = new FormData();
  datos.append("actClausulasV", "ok");
  datos.append("codigo", codigo);
  datos.append("nombre", nombre);
  datos.append("id", id);

  $.ajax({
    url: "ajax/clausulasventa.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      if (respuesta["status"] == "200") {
        titulo = "Clausulas Venta";
        mensaje = "Ha sido Actualizado Con Exito";
        carga = "clausulasventa";

        mnsActOk(titulo, mensaje, carga);
      } else {
        swal({
          title: "Error ",
          text: "¡ " + respuesta["detalle"] + " !",
          type: "error",
          confirmButtonText: "¡Cerrar!",
        }).then(function (result) {});

        // $("#nuevanave").modal("hide");
      }
    },
  });
}

// BOTON ELIMINAR REGION
function btnEliClausulasV(id) {
  titulo = "Clausulas Venta";
  mensaje = "¿ Eliminar ?";
  carga = "eliminarClausulasV";

  modalEliminar(titulo, mensaje, carga, id);
}

//  ELIMINAR REGION
function eliminarClausulasV(id) {
  var datos = new FormData();
  datos.append("eliminarClausulasV", "ok");
  datos.append("id", id);

  $.ajax({
    url: "ajax/clausulasventa.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      console.log(respuesta["status"]);

      if (respuesta["status"] == "200") {
        window.location = "clausulasventa";
      } else {
        swal({
          title: "Error ",
          text: "¡Error al Eliminar!",
          type: "error",
          confirmButtonText: "¡Cerrar!",
        });
      }
    },
  });
}
