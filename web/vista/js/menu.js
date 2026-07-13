// BOTON NUEVA MENU
function btnNuevoMenu() {
  $("#nuevoMenuBloque").show();
  $("#inicioMenu").hide();
}

// VALIDAR  PADRE
function validarPadre() { 
  nuevoPadre = $("#nuevoPadre").val();

  if (nuevoPadre == "1") {
    $("#dspTitulo").show();
    $("#nuevoTitulo").val("");
  } else {
    $("#dspTitulo").hide();
    $("#nuevoTitulo").val("");
  }
}

// GRABAR NUEVO MENU
function grabarNuevoMenu() {
  nombre = $("#nuevoNombre").val();
  padre = $("#nuevoPadre").val();
  icono = $("#nuevoIcono").val();
  titulo = $("#nuevoTitulo").val();

  auxValidacion = "";

  auxValidacion =
    auxValidacion + validar_espacio(nombre, "Nombre", "nuevoNombre");
  auxValidacion = auxValidacion + validar_espacio(icono, "icono", "nuevoIcono");

  if (auxValidacion != "") {
    exit;
  }

  var datos = new FormData();
  datos.append("nuevoMenu", "ok");
  datos.append("nombre", nombre);
  datos.append("padre", padre);
  datos.append("icono", icono);
  datos.append("titulo", titulo);

  $.ajax({
    url: "ajax/menu.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      if (respuesta["status"] == "200") {
        titulo = "Menu";
        mensaje = "Ha sido Creado Con Exito";
        carga = "menu";

        mnsNuevoRegistro(titulo, mensaje, carga);

        btnActMenu(respuesta["detalle"][0].id);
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

// BOTON VER MENU
function btnVerMenu(id) {
  $("#verMenuBloque").show();
  $("#nuevoMenuBloque").hide();
  $("#inicioMenu").hide();

  var datos = new FormData();
  datos.append("obtenerMenu", "ok");
  datos.append("id", id);

  $.ajax({
    url: "ajax/menu.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      console.log(respuesta["detalle"][0].codigo);

      $("#verNombre").val(respuesta["detalle"][0].nombre);
      $("#verPadre").val(respuesta["detalle"][0].padre);
      $("#verIcono").val(respuesta["detalle"][0].icono);
      $("#verTitulo").val(respuesta["detalle"][0].titulo);
    },
  });
}

// BOTON ACTUALIZAR MENU
function btnActMenu(id) {
  $("#inicioMenu").hide();
  $("#nuevoMenuBloque").hide();
  $("#verMenuBloque").hide();
  $("#modificarMenuBloque").show();

  $("#modId").val(id);

  var datos = new FormData();
  datos.append("obtenerMenu", "ok");
  datos.append("id", id);

  $.ajax({
    url: "ajax/menu.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      $("#modNombre").val(respuesta["detalle"][0].nombre);
      $("#modPadre").val(respuesta["detalle"][0].padre);
      $("#modIcono").val(respuesta["detalle"][0].icono);
      $("#modTitulo").val(respuesta["detalle"][0].titulo);
      $("#modOrden").val(respuesta["detalle"][0].orden);
      $("#modId").val(respuesta["detalle"][0].id);
    },
  });
}

// GRABAR ACTUALIZACION MENU
function grabarActMenu() {
  nombre = $("#modNombre").val();
  padre = $("#modPadre").val();
  icono = $("#modIcono").val();
  titulo = $("#modTitulo").val();
  orden = $("#modOrden").val();
  id = $("#modId").val();

  auxValidacion = "";

  auxValidacion =
    auxValidacion + validar_espacio(nombre, "Nombre", "modNombre");
  auxValidacion = auxValidacion + validar_espacio(icono, "icono", "modIcono");
  auxValidacion = auxValidacion + validar_espacio(orden, "orden", "modOrden");

  if (auxValidacion != "") {
    exit;
  }

  var datos = new FormData();
  datos.append("actMenu", "ok");
  datos.append("nombre", nombre);
  datos.append("padre", padre);
  datos.append("icono", icono);
  datos.append("titulo", titulo);
  datos.append("orden", orden);
  datos.append("id", id);

  $.ajax({
    url: "ajax/menu.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      if (respuesta["status"] == "200") {
        titulo = "Menu";
        mensaje = "Ha sido Actualizado Con Exito";
        carga = "menu";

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
function btnEliMenu(id) {
  titulo = "Menu";
  mensaje = "¿ Eliminar ?";
  carga = "eliminarMenu";

  modalEliminar(titulo, mensaje, carga, id);
}

//  ELIMINAR REGION
function eliminarMenu(id) {
  var datos = new FormData();
  datos.append("eliminarMenu", "ok");
  datos.append("id", id);

  $.ajax({
    url: "ajax/menu.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      console.log(respuesta["status"]);

      if (respuesta["status"] == "200") {
        window.location = "menu";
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
