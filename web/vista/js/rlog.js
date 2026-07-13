// BOTON NUEVP RESPALDO LOG
function btnNuevoRespaldoLog() {
  var datos = new FormData();
  datos.append("nuevoRLog", "ok");

  $.ajax({
    url: "ajax/rlog.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      if (respuesta["status"] == "200") {
        swal("¡OK!", "ha sido Creada", "success").then(function (result) {
          window.location = "rlog";
          window.open(
            "http://rutas2-mih.sistemasruedaweb.com/log/prueba.txt",
            "_blank"
          );
        });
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

  //   $("#nuevaRegionBloque").show();
  //   $("#inicioRegiones").hide();
}

// GRABAR NUEVA REGION
function grabarNuevaRegion() {
  codigo = $("#nuevoCodigoRegion").val();
  nombre = $("#nuevoNombreRegion").val();

  var datos = new FormData();
  datos.append("nuevaRegion", "ok");
  datos.append("codigo", codigo);
  datos.append("nombre", nombre);

  $.ajax({
    url: "ajax/regiones.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      if (respuesta["status"] == "200") {
        swal("¡OK!", "Region ha sido Creada", "success").then(function (
          result
        ) {
          window.location = "regiones";
        });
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

// BOTON VER REGION
function btnVerRegion(id) {
  $("#verRegionBloque").show();
  $("#nuevaRegionBloque").hide();
  $("#inicioRegiones").hide();

  var datos = new FormData();
  datos.append("obtenerRegion", "ok");
  datos.append("id", id);

  $.ajax({
    url: "ajax/regiones.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      console.log(respuesta["detalle"][0].codigo);

      $("#verCodigoRegion").val(respuesta["detalle"][0].codigo);
      $("#verNombreRegion").val(respuesta["detalle"][0].nombre);

      //  $("#vernave").modal("show");
    },
  });
}

// BOTON ACTUALIZAR REGION
function btnActRegion(id) {
  $("#inicioRegiones").hide();
  $("#nuevaRegionBloque").hide();
  $("#verRegionBloque").hide();
  $("#modificarRegionBloque").show();

  $("#modId").val(id);

  var datos = new FormData();
  datos.append("obtenerRegion", "ok");
  datos.append("id", id);

  $.ajax({
    url: "ajax/regiones.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      $("#modCodigoRegion").val(respuesta["detalle"][0].codigo);
      $("#modNombreRegion").val(respuesta["detalle"][0].nombre);
      $("#modId").val(respuesta["detalle"][0].id);
    },
  });
}

// GRABAR ACTUALIZACION REGION
function grabarActRegion() {
  codigo = $("#modCodigoRegion").val();
  nombre = $("#modNombreRegion").val();
  id = $("#modId").val();

  var datos = new FormData();
  datos.append("actRegion", "ok");
  datos.append("codigo", codigo);
  datos.append("nombre", nombre);
  datos.append("id", id);

  $.ajax({
    url: "ajax/regiones.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      swal("¡OK!", "Region ha sido Actualizada", "success").then(function (
        result
      ) {});

      if (respuesta["status"] == "200") {
        swal("¡OK!", "Region ha sido Actualizada", "success").then(function (
          result
        ) {});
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
function btnEliRegion(id) {
  swal({
    title: "¿Está seguro de eliminar Region?",
    text: "¡Si no lo está puede cancelar la accíón!",
    type: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    cancelButtonText: "Cancelar",
    confirmButtonText: "Si, Eliminar Region!",
  }).then(function (result) {
    if (result.value) {
      eliminarRegion(id);
    }
  });
}

//  ELIMINAR REGION
function eliminarRegion(id) {
  var datos = new FormData();
  datos.append("eliminarRegion", "ok");
  datos.append("id", id);

  $.ajax({
    url: "ajax/regiones.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      console.log(respuesta["status"]);

      if (respuesta["status"] == "200") {
        swal("¡OK!", "ha sido Eliminado", "success").then(function (result) {
          window.location = "regiones";
        });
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
