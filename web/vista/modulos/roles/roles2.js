// BOTON NUEVO ROL
function btnNuevoRol() {
  // $("#nuevoRol").modal("show");
  $("#inicioRoles").hide();

  $("#nuevoRolBloque").show(); 

  // OBTENER PAGINAS ACTIVAS

  var datos = new FormData();
  datos.append("obtPaginas", "ok");

  $.ajax({
    url: "ajax/roles.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      aux = "";
      //hidden
      cantidad = respuesta.length;
      $("#cantidadPaginas").val(cantidad);
      contador = 1;
      contadorPaginas = 1;
      for (x of respuesta) {
        indice = "a" + x.id + contador;
        indiceOculto = "b" + contadorPaginas;
        aux =
          aux +
          '<input type="hidden" id="' +
          indiceOculto +
          '" value="' +
          x.id +
          '">';
        aux =
          aux + '<div class="col-4"><strong>' + x.nombre + "</strong></div>";
        aux =
          aux +
          '<div class="col-2"><input class="form-check-input" type="checkbox" id="' +
          indice +
          '" >-Create</div>';
        contador++;
        indice = "a" + x.id + contador;
        aux =
          aux +
          '<div class="col-2"><input class="form-check-input" type="checkbox" id="' +
          indice +
          '" >-Read</div>';
        contador++;
        indice = "a" + x.id + contador;
        aux =
          aux +
          '<div class="col-2"><input class="form-check-input" type="checkbox" id="' +
          indice +
          '" >-Update</div>';
        contador++;
        indice = "a" + x.id + contador;
        aux =
          aux +
          '<div class="col-2"><input class="form-check-input" type="checkbox" id="' +
          indice +
          '" >-Delete</div>';
        contador = 1;
        contadorPaginas++;
      }

      $("#detPaginas").append(aux);
    },
  });
}

// REGISTRAR OPCIONES PERMISOS PAGINAS ROL
function regOpcPagRol(
  nuevoRol,
  idPagina,
  auxcreate,
  auxread,
  auxwrite,
  auxdelete
) {
  var datos = new FormData();
  datos.append("registrarOpPagRol", "ok");
  datos.append("rol", nuevoRol);
  datos.append("pagina", idPagina);
  datos.append("auxcreate", auxcreate);
  datos.append("auxread", auxread);
  datos.append("auxwrite", auxwrite);
  datos.append("auxdelete", auxdelete);

  $.ajax({
    url: "ajax/roles.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {},
  });
}

// BOTON NUEVO ROL
function grabarNuevoRol() {
  $("#nuevoRol").modal("hide");

  nombre = $("#nuevoNombreRol").val();

  cantidadPaginas = $("#cantidadPaginas").val();

  auxValidacion = "";
  auxValidacion =
    auxValidacion + validar_espacio(nombre, "Nombre", "nuevoNombreRol");
  if (auxValidacion != "") {
    //   mnsValidacionCampos("Error", auxValidacion);
    exit;
  }

  var datos = new FormData();
  datos.append("nuevoRol", "ok");
  datos.append("nombre", nombre);

  $.ajax({
    url: "ajax/roles.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      //alert (respuesta[0].id);

      nuevoRol = respuesta[0].id;

      var i;
      for (i = 1; i <= cantidadPaginas; i++) {
        indiceOculto = "#b" + i;

        idPagina = $(indiceOculto).val();

        indice = "#a" + idPagina + "1";
        if ($(indice).prop("checked")) {
          auxcreate = "1";
        } else {
          auxcreate = "0";
        }

        indice = "#a" + idPagina + "2";
        if ($(indice).prop("checked")) {
          auxread = "1";
        } else {
          auxread = "0";
        }

        indice = "#a" + idPagina + "3";
        if ($(indice).prop("checked")) {
          auxupdate = "1";
        } else {
          auxupdate = "0";
        }

        indice = "#a" + idPagina + "4";
        if ($(indice).prop("checked")) {
          auxdelete = "1";
        } else {
          auxdelete = "0";
        }

        // alert("voy a guardar pagina indice "+ idPagina + "  con "+auxcreate+"-" +auxread +"-" + auxupdate +"-" + auxdelete );

        // guardar  pagina-rol-accesos

        respPR = regOpcPagRol(
          nuevoRol,
          idPagina,
          auxcreate,
          auxread,
          auxupdate,
          auxdelete
        );
      }

      titulo = "Roles";
      mensaje = "Ha sido Creado Con Exito";
      carga = "roles";

      mnsNuevoRegistro(titulo, mensaje, carga);

      btnActRol(nuevoRol);

      /*   swal("¡OK!", "Rol sido Creado", "success").then(function (result) {
                            window.location = "roles";
                        });
                    */
    },
  });
}

// BOTON ACTUALIZAR ROL
function btnActRol(id) {
  $("#inicioRoles").hide();
  $("#nuevoRolBloque").hide();

  $("#modRolBloque").show();

  // OBTENER PAGINAS ACTIVAS

  var datos = new FormData();
  datos.append("obtPaginas", "ok");

  $.ajax({
    async: false,
    url: "ajax/roles.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      aux = "";
      //hidden
      cantidad = respuesta.length;
      $("#cantidadPaginas").val(cantidad);
      contador = 1;
      contadorPaginas = 1;
      for (x of respuesta) {
        indice = "aa" + x.id + contador;
        indiceOculto = "bb" + contadorPaginas;
        aux =
          aux +
          '<input type="hidden" id="' +
          indiceOculto +
          '" value="' +
          x.id +
          '">';
        aux =
          aux + '<div class="col-4"><strong>' + x.nombre + "</strong></div>";
        aux =
          aux +
          '<div class="col-2"><input class="form-check-input" type="checkbox" id="' +
          indice +
          '" >-Create</div>';
        contador++;
        indice = "aa" + x.id + contador;
        aux =
          aux +
          '<div class="col-2"><input class="form-check-input" type="checkbox" id="' +
          indice +
          '" >-Read</div>';
        contador++;
        indice = "aa" + x.id + contador;
        aux =
          aux +
          '<div class="col-2"><input class="form-check-input" type="checkbox" id="' +
          indice +
          '" >-Update</div>';
        contador++;
        indice = "aa" + x.id + contador;
        aux =
          aux +
          '<div class="col-2"><input class="form-check-input" type="checkbox" id="' +
          indice +
          '" >-Delete</div>';
        contador = 1;
        contadorPaginas++;
      }

      $("#detPaginasMod").append(aux);
    },
  });

  //OBTENER NOMBRE DEL ROL
  var datos = new FormData();
  datos.append("obtenerRol", "ok");
  datos.append("id", id);

  $.ajax({
    async: false,
    url: "ajax/roles.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      $("#modNombreRol").val(respuesta["detalle"][0].nombre);
      $("#modRolId").val(respuesta["detalle"][0].id);

      //  $("#modRol").modal("show");
    },
  });

  // OBTENER PAGINAS ASIGNADAS AL ROL

  var datos = new FormData();
  datos.append("obtenerPaginasRol", "ok");
  datos.append("id", id);

  $.ajax({
    async: false,
    url: "ajax/roles.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      contador = 1;

      for (x of respuesta) {
        indice = "#aa" + x.pagina + "1";
        if (x.crear == "1") {
          $(indice).prop("checked", true);
        }

        indice = "#aa" + x.pagina + "2";
        if (x.leer == "1") {
          $(indice).prop("checked", true);
        }

        indice = "#aa" + x.pagina + "3";
        if (x.actualizar == "1") {
          $(indice).prop("checked", true);
        }

        indice = "#aa" + x.pagina + "4";
        if (x.borrar == "1") {
          $(indice).prop("checked", true);
        }
      }
    },
  });
}

// GRABAR ACTUALIZACION ROL
function grabarActRol() {
  id = $("#modRolId").val();

  cantidad = $("#cantidadPaginas").val();

  nombre = $("#modNombreRol").val();

  auxValidacion = "";

  auxValidacion =
    auxValidacion + validar_espacio(nombre, "Nombre", "modNombreRol");

  if (auxValidacion != "") {
    //   mnsValidacionCampos("Error", auxValidacion);
    exit;
  }

  //  alert("=> " + id +" "+ cantidad);

  var i;
  for (i = 1; i <= cantidad; i++) {
    indiceOculto = "#bb" + i;

    idPagina = $(indiceOculto).val();

    indice = "#aa" + idPagina + "1";
    if ($(indice).prop("checked")) {
      auxcreate = "1";
    } else {
      auxcreate = "0";
    }

    indice = "#aa" + idPagina + "2";
    if ($(indice).prop("checked")) {
      auxread = "1";
    } else {
      auxread = "0";
    }

    indice = "#aa" + idPagina + "3";
    if ($(indice).prop("checked")) {
      auxupdate = "1";
    } else {
      auxupdate = "0";
    }

    indice = "#aa" + idPagina + "4";
    if ($(indice).prop("checked")) {
      auxdelete = "1";
    } else {
      auxdelete = "0";
    }

    //  alert("pagina =>"+ id + "-"+ idPagina + "-" + auxcreate + "-" + auxread + "-" + auxupdate + "-" +auxdelete );

    resp = regmodificacionPR(
      id,
      idPagina,
      auxcreate,
      auxread,
      auxupdate,
      auxdelete
    );

    // alert( "=>" + resp);
  }
 
  // swal("¡OK!", "Rol sido Actualizado", "success").then(function (result) {
  //  window.location = "roles";
  // });

  // $("#modRol").modal("hide");

  nombre = $("#modNombreRol").val();
  id = $("#modRolId").val();

  var datos = new FormData();
  datos.append("actRol", "ok");
  datos.append("nombre", nombre);
  datos.append("id", id);

  $.ajax({
    url: "ajax/roles.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      if (respuesta["status"] == "200") {
        titulo = "Roles";
        mensaje = "Ha sido Actualizado Con Exito";
        carga = "roles";

        mnsActOk(titulo, mensaje, carga);
      } else {
        swal({
          title: "Error ",
          text: "¡ " + respuesta["detalle"] + " !",
          type: "error",
          confirmButtonText: "¡Cerrar!",
        }).then(function (result) {
          $("#modRol").modal("show");
        });

        $("#modRol").modal("hide");
      }
    },
  });
}

// ajax ACTUALIZACION ROL
function regmodificacionPR(
  id,
  idPagina,
  auxcreate,
  auxread,
  auxupdate,
  auxdelete
) {
  // alert("=>"+id+"-"+idPagina+"-"+auxcreate+"-"+auxread+"-"+auxupdate+"-"+auxdelete);

  var datos = new FormData();
  datos.append("modDetPaginasRol", "ok");
  datos.append("rol", id);
  datos.append("pagina", idPagina);
  datos.append("auxcreate", auxcreate);
  datos.append("auxread", auxread);
  datos.append("auxupdate", auxupdate);
  datos.append("auxdelete", auxdelete);

  $.ajax({
    async: false,
    url: "ajax/roles.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {},
  });

  return "ok";
}

// BOTON VER ROL
function btnVerRol(id) {
  $("#inicioRoles").hide();

  $("#modRolBloque").hide();

  $("#verRolBloque").show();

  var datos = new FormData();
  datos.append("obtPaginas", "ok");

  $.ajax({
    async: false,
    url: "ajax/roles.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      aux = "";
      //hidden
      cantidad = respuesta.length;
      $("#cantidadPaginas").val(cantidad);
      contador = 1;
      contadorPaginas = 1;
      for (x of respuesta) {
        indice = "aa" + x.id + contador;
        indiceOculto = "bb" + contadorPaginas;
        aux =
          aux +
          '<input type="hidden" id="' +
          indiceOculto +
          '" value="' +
          x.id +
          '">';
        aux =
          aux + '<div class="col-4"><strong>' + x.nombre + "</strong></div>";
        aux =
          aux +
          '<div class="col-2"><input class="form-check-input" type="checkbox" id="' +
          indice +
          '" disabled >-Create</div>';
        contador++;
        indice = "aa" + x.id + contador;
        aux =
          aux +
          '<div class="col-2"><input class="form-check-input" type="checkbox" id="' +
          indice +
          '" disabled >-Read</div>';
        contador++;
        indice = "aa" + x.id + contador;
        aux =
          aux +
          '<div class="col-2"><input class="form-check-input" type="checkbox" id="' +
          indice +
          '" disabled>-Update</div>';
        contador++;
        indice = "aa" + x.id + contador;
        aux =
          aux +
          '<div class="col-2"><input class="form-check-input" type="checkbox" id="' +
          indice +
          '" disabled>-Delete</div>';
        contador = 1;
        contadorPaginas++;
      }
    },
  });

  $("#detPaginasVer").append(aux);

  var datos = new FormData();
  datos.append("obtenerPaginasRol", "ok");
  datos.append("id", id);

  $.ajax({
    async: false,
    url: "ajax/roles.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      contador = 1;

      for (x of respuesta) {
        indice = "#aa" + x.pagina + "1";
        if (x.crear == "1") {
          $(indice).prop("checked", true);
        }

        indice = "#aa" + x.pagina + "2";
        if (x.leer == "1") {
          $(indice).prop("checked", true);
        }

        indice = "#aa" + x.pagina + "3";
        if (x.actualizar == "1") {
          $(indice).prop("checked", true);
        }

        indice = "#aa" + x.pagina + "4";
        if (x.borrar == "1") {
          $(indice).prop("checked", true);
        }
      }
    },
  });

  //OBTENER NOMBRE DEL ROL
  var datos = new FormData();
  datos.append("obtenerRol", "ok");
  datos.append("id", id);

  $.ajax({
    async: false,
    url: "ajax/roles.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      $("#verNombreRol").val(respuesta["detalle"][0].nombre);
    },
  });

  /*
    var datos = new FormData();
    datos.append("obtenerRol","ok");
    datos.append("id",id);


 $.ajax({

    url:"ajax/roles.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType:"json",
    success:function(respuesta){



          $("#verNombreRol").val(respuesta["detalle"][0].nombre);



          $("#verRol").modal("show");

    }

    });

    */
}

// BOTON ELIMINAR ROL
function btnEliRol(id) {
  titulo = "Roles";
  mensaje = "¿ Eliminar ?";
  carga = "eliminarRol";

  modalEliminar(titulo, mensaje, carga, id);

  /*
    swal({

      title: '¿Está seguro de eliminar Rol?',
      text: "¡Si no lo está puede cancelar la accíón!",
      type: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      cancelButtonText: 'Cancelar',
      confirmButtonText: 'Si, Eliminar Rol!'
      }).then(function(result){
      if (result.value) {

          eliminarRol(id);

      }


  })
  */
}

//  ELIMINAR TIPO NAVE
function eliminarRol(id) {
  var datos = new FormData();
  datos.append("eliminarRol", "ok");
  datos.append("id", id);

  $.ajax({
    url: "ajax/roles.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      console.log(respuesta["status"]);

      if (respuesta["status"] == "200") {
        swal("¡OK!", "Rol ha sido Eliminado", "success").then(function (
          result
        ) {
          window.location = "roles";
        });
      } else {
        swal({
          title: "Error ",
          text: "¡Error al Eliminar Rol!",
          type: "error",
          confirmButtonText: "¡Cerrar!",
        });
      }
    },
  });
}

// pagina

// ASIGNAR PAGINA ROL ***
function selPagina() {}

// ELIMINAR PAGINA ROL ****
function eliminarPaginaRol(pagina, rol) {
  var datos = new FormData();
  datos.append("eliminarPaginaRol", "ok");
  datos.append("rol", rol);
  datos.append("pagina", pagina);
  $.ajax({
    url: "ajax/roles.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      //   $("#verNombreRol").val(respuesta["detalle"][0].nombre);
      // $("#verRol").modal("show");
    },
  });
}

// DESPLEGAR PAGINAS ROL ****

function desplegarPaginasRol(rol) {
  var datos = new FormData();
  datos.append("desplegarPaginasRol", "ok");
  datos.append("rol", rol);

  $.ajax({
    url: "ajax/roles.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {},
  });
}
