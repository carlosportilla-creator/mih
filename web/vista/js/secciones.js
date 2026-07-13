// BOTON NUEVA SECCION
function btnNuevaSeccion() {
  $("#nuevaSeccionBloque").show();
  $("#inicioSecciones").hide();
}

// GRABAR NUEVA SECCION
function grabarNuevaSeccion() {
  codigo = $("#nuevoCodigoSeccion").val();
  nombre = $("#nuevoNombreSeccion").val();

  auxValidacion = "";
  auxValidacion =
    auxValidacion + validar_espacio(codigo, "Codigo", "nuevoCodigoSeccion");
  auxValidacion =
    auxValidacion + validar_espacio(nombre, "Nombre", "nuevoNombreSeccion");

  auxValidacion =
    auxValidacion + validar_numero(codigo, "Codigo", "nuevoCodigoSeccion");

  if (auxValidacion != "") {
    //   mnsValidacionCampos("Error", auxValidacion);
    exit;
  }

  var datos = new FormData();
  datos.append("nuevaSeccion", "ok");
  datos.append("codigo", codigo);
  datos.append("nombre", nombre);

  $.ajax({
    url: "ajax/secciones.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      if (respuesta["status"] == "200") {
        titulo = "Cargos";
        mensaje = "Ha sido Creado Con Exito";
        carga = "cargos";

        mnsNuevoRegistro(titulo, mensaje, carga);

        btnActSeccion(respuesta["detalle"][0].id);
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

// BOTON VER SECCION
function btnVerSeccion(id) {
  $("#verSeccionBloque").show();
  $("#nuevaSeccionBloque").hide();
  $("#inicioSecciones").hide();

  var datos = new FormData();
  datos.append("obtenerSeccion", "ok");
  datos.append("id", id);

  $.ajax({
    url: "ajax/secciones.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      $("#verCodigoSeccion").val(respuesta["detalle"][0].codigo);
      $("#verNombreSeccion").val(respuesta["detalle"][0].nombre);
    },
  });
}

// BOTON ACTUALIZAR SECCION
function btnActSeccion(id) {
  $("#inicioSecciones").hide();
  $("#nuevaSeccionBloque").hide();
  $("#verSeccionBloque").hide();
  $("#modificarSeccionBloque").show();

  $("#modId").val(id);

  var datos = new FormData();
  datos.append("obtenerSeccion", "ok");
  datos.append("id", id);

  $.ajax({
    url: "ajax/secciones.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      $("#modCodigoSeccion").val(respuesta["detalle"][0].codigo);
      $("#modNombreSeccion").val(respuesta["detalle"][0].nombre);
      $("#modId").val(respuesta["detalle"][0].id);
    },
  });
}

// GRABAR ACTUALIZACION AREA
function grabarActSeccion() {
  codigo = $("#modCodigoSeccion").val();
  nombre = $("#modNombreSeccion").val();
  id = $("#modId").val();

  auxValidacion = "";
  auxValidacion =
    auxValidacion + validar_espacio(codigo, "Codigo", "modCodigoSeccion");
  auxValidacion =
    auxValidacion + validar_espacio(nombre, "Nombre", "modNombreSeccion");

  auxValidacion =
    auxValidacion + validar_numero(codigo, "Codigo", "modCodigoSeccion");

  if (auxValidacion != "") {
    //   mnsValidacionCampos("Error", auxValidacion);
    exit;
  }

  var datos = new FormData();
  datos.append("actSeccion", "ok");
  datos.append("codigo", codigo);
  datos.append("nombre", nombre);
  datos.append("id", id);

  $.ajax({
    url: "ajax/secciones.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      if (respuesta["status"] == "200") {
        titulo = "Secciones";
        mensaje = "Ha sido Actualizado Con Exito";
        carga = "secciones";

        mnsActOk(titulo, mensaje, carga);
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

// BOTON ELIMINAR AREA
function btnEliSeccion(id) {
  titulo = "Secciones";
  mensaje = "¿ Eliminar ?";
  carga = "eliminarSeccion";

  modalEliminar(titulo, mensaje, carga, id);
}

//  ELIMINAR AREA
function eliminarSeccion(id) {
  var datos = new FormData();
  datos.append("eliminarSeccion", "ok");
  datos.append("id", id);

  $.ajax({
    url: "ajax/secciones.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      console.log(respuesta["status"]);

      if (respuesta["status"] == "200") {
        titulo = "Secciones";
        mensaje = "ha sido Eliminado";
        carga = "secciones";

        mnsNuevoRegistro(titulo, mensaje, carga);
        window.location = "secciones";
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
