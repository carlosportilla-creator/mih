function erroringreso() {
  $("#mnserroru").html(
    ' <div class="alert alert-danger" role="alert">Error en Ingreso de Datos. </div>'
  );
}

function actprovagente() {
  idregion = $("#modDetRegion").val();

  var datos = new FormData();
  datos.append("obtProvinciasRegion", "ok");
  datos.append("region", idregion);

  $.ajax({
    url: "ajax/comunas.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    success: function (respuesta) {
      $("#modDetProvincia").html(respuesta);
    },
  });
}

function actcomunaagente() {
  idprovincia = $("#modDetProvincia").val();

  var datos = new FormData();
  datos.append("obtComunasProvincia", "ok");
  datos.append("provincia", idprovincia);

  $.ajax({
    url: "ajax/comunas.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    success: function (respuesta) {
      $("#modDetComuna").html(respuesta);
    },
  });
}

function actprovusu() {
  idregion = $("#modDetRegionEmp").val();

  var datos = new FormData();
  datos.append("obtProvinciasRegion", "ok");
  datos.append("region", idregion);

  $.ajax({
    url: "ajax/comunas.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    success: function (respuesta) {
      console.log(respuesta);
      $("#modDetProvinciaEmp").html(respuesta);
    },
  });
}

function actcomunausu() {
  idprovincia = $("#modDetProvinciaEmp").val();

  var datos = new FormData();
  datos.append("obtComunasProvincia", "ok");
  datos.append("provincia", idprovincia);

  $.ajax({
    url: "ajax/comunas.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    success: function (respuesta) {
      console.log(respuesta);
      $("#modDetComunaEmp").html(respuesta);
    },
  });
}

function btnNuevoUsuario() {
  // $("#nuevoRol").modal("show");
  $("#inicioUsuarios").hide();

  $("#nuevoUsuarioBloque").show();
}

function grabarNuevoUsuario() {
  nombre = $("#nuevoNombre").val();
  correo = $("#nuevoCorreo").val();
  pass1 = $("#nuevoPass1").val();
  pass2 = $("#nuevoPass2").val();
  rol = $("#nuevoRol").val();
  tipo = $("#nuevoTipo").val();

  auxValidacion = "";

  auxValidacion =
    auxValidacion + validar_espacio(nombre, "Nombre", "nuevoNombre");
  auxValidacion =
    auxValidacion + validar_espacio(correo, "Correo", "nuevoCorreo");
  auxValidacion = auxValidacion + validar_espacio(pass1, "pass1", "nuevoPass1");
  auxValidacion = auxValidacion + validar_espacio(pass2, "pass2", "nuevoPass2");

  if (auxValidacion != "") {
    exit;
  }

  // REGISTRAR USUARIO

  var datos = new FormData();
  datos.append("registrarUsuario", "ok");
  datos.append("nombre", nombre);
  datos.append("correo", correo);
  datos.append("pass1", pass1);
  datos.append("rol", rol);
  datos.append("tipo", tipo);

  $.ajax({
    url: "ajax/usuarios.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      swal("¡OK!", "Usuario ha sido Creado", "success").then(function (result) {
        window.location = "usuarios";
      });
    },
  });
}

function btnVerUsuario(id) {
  $("#inicioUsuarios").hide();

  $("#nuevoUsuarioBloque").hide();

  $("#modUsuarioBloque").show();

  $("#idDsp").html(" ID " + id);
  var datos = new FormData();
  datos.append("obtUsuario", "ok");
  datos.append("id", id);

  $.ajax({
    url: "ajax/usuarios.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      $("#auxmodrol").val(respuesta["detalle"][0].rol);

      $("#auxmodtipo").val(respuesta["detalle"][0].tipo);

      $("#modNombre").val(respuesta["detalle"][0].nombre);
      $("#modCorreo").val(respuesta["detalle"][0].usuario);
      $("#modRol").val(respuesta["detalle"][0].rol);
      $("#modTipo").val(respuesta["detalle"][0].tipo);
      $("#auxmodid").val(id);

      $("#modNombre").prop("disabled", true);
      $("#modCorreo").prop("disabled", true);
      $("#modRol").prop("disabled", true);
      $("#modTipo").prop("disabled", true);
      $("#p4").empty();

      $("#btnTBr1").hide();
      $("#btnTBr2").hide();
      $("#btnTBr3").hide();
      $("#btnTBr4").hide();
    },
  });

  $("#btnGrabUsr").hide();
}
function btnActUsuario(id) {
  $("#inicioUsuarios").hide();

  $("#nuevoUsuarioBloque").hide();

  $("#modUsuarioBloque").show();

  $("#idDsp").html(" ID " + id);
  var datos = new FormData();
  datos.append("obtUsuario", "ok");
  datos.append("id", id);

  $.ajax({
    url: "ajax/usuarios.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      $("#auxmodrol").val(respuesta["detalle"][0].rol);
      $("#auxmodtipo").val(respuesta["detalle"][0].tipo);

      $("#modNombre").val(respuesta["detalle"][0].nombre);
      $("#modCorreo").val(respuesta["detalle"][0].usuario);
      $("#modRol").val(respuesta["detalle"][0].rol);
      $("#modTipo").val(respuesta["detalle"][0].tipo);
      $("#auxmodid").val(id);
    },
  });
}

function btnNav1() {
  $("#p1").addClass("active");
  $("#p2").removeClass("active");
  $("#p3").removeClass("active");
  $("#p4").removeClass("active");

  $("#nav1").show();
  $("#nav2").hide();
  $("#nav3").hide();
  $("#nav4").hide();
}

// DETALLE TIPO USUARIO
function btnNav2() {
  $("#p2").addClass("active");
  $("#p1").removeClass("active");
  $("#p3").removeClass("active");
  $("#p4").removeClass("active");

  $("#nav2").show();
  $("#nav1").hide();
  $("#nav3").hide();
  $("#nav4").hide();

  auxtipo = $("#auxmodtipo").val();
  auxId = $("#auxmodid").val();
  // OBTENER DETALLE AGENTE
  if (auxtipo == "2") {
    $("#seccionAgente").show();
    $("#seccionEmpleados").hide();
    $("#seccionClientes").hide();
    $("#seccionConsignatarios").hide();

    var datos = new FormData();
    datos.append("obtAgente", "ok");
    datos.append("id", auxId);
    $.ajax({
      url: "ajax/usuarios.ajax.php",
      method: "POST",
      data: datos,
      cache: false,
      contentType: false,
      processData: false,
      dataType: "json",
      success: function (respuesta) {
        $("#modDetCod").val(respuesta["detalle"][0].codigo);
        $("#modDetRut").val(respuesta["detalle"][0].rut);
        $("#modDetRazon").val(respuesta["detalle"][0].razonsocial);
        $("#modDetDireccion").val(respuesta["detalle"][0].direccion);
        $("#modDetRepresentante").val(respuesta["detalle"][0].representante);
        $("#modDetRegion").val(respuesta["detalle"][0].region);
        $("#modDetProvincia").val(respuesta["detalle"][0].provincia);
        $("#modDetComuna").val(respuesta["detalle"][0].comuna);
        $("#modDetFono1").val(respuesta["detalle"][0].fono1);
        $("#modDetFono2").val(respuesta["detalle"][0].fono2);
        $("#modDetFax").val(respuesta["detalle"][0].fax);
        $("#modDetCorreo").val(respuesta["detalle"][0].correo);
        $("#modDetCarnet").val(respuesta["detalle"][0].carnet);
        $("#modDetDespacho").val(respuesta["detalle"][0].despacho);

        var datos2 = new FormData();
        datos2.append("obtProvinciasRegion", "ok");
        datos2.append("region", respuesta["detalle"][0].region);

        $.ajax({
          url: "ajax/comunas.ajax.php",
          method: "POST",
          data: datos2,
          cache: false,
          contentType: false,
          processData: false,
          success: function (respuesta2) {
            $("#modDetProvincia").html(respuesta2);
            $("#modDetProvincia").val(respuesta["detalle"][0].provincia);
          },
        });

        var datos3 = new FormData();
        datos3.append("obtComunasProvincia", "ok");
        datos3.append("provincia", respuesta["detalle"][0].provincia);

        $.ajax({
          url: "ajax/comunas.ajax.php",
          method: "POST",
          data: datos3,
          cache: false,
          contentType: false,
          processData: false,
          success: function (respuesta3) {
            $("#modDetComuna").html(respuesta3);
            $("#modDetComuna").val(respuesta["detalle"][0].comuna);
          },
        });
      },
    });
  }
  // OBTENER DETALLE EMPLEADO
  if (auxtipo == "1") {
    $("#seccionAgente").hide();
    $("#seccionClientes").hide();
    $("#seccionEmpleados").show();
    $("#seccionConsignatarios").hide();

    var datos = new FormData();
    datos.append("obtEmpleado", "ok");
    datos.append("id", auxId);
    $.ajax({
      url: "ajax/usuarios.ajax.php",
      method: "POST",
      data: datos,
      cache: false,
      contentType: false,
      processData: false,
      dataType: "json",
      success: function (respuesta) {
        $("#modDetRutEmp").val(respuesta["detalle"][0].rut);
        $("#modDetFechaIngEmp").val(respuesta["detalle"][0].fechaingreso);
        $("#modDetFechaNacEmp").val(respuesta["detalle"][0].fechanacimiento);
        $("#modDetApePatEmp").val(respuesta["detalle"][0].apellidopaterno);
        $("#modDetApeMatEmp").val(respuesta["detalle"][0].apellidomaterno);
        $("#modDetNombresEmp").val(respuesta["detalle"][0].nombres);
        $("#modDetDireccionEmp").val(respuesta["detalle"][0].direccion);
        $("#modDetRegionEmp").val(respuesta["detalle"][0].region);

        $("#modDetFono1Emp").val(respuesta["detalle"][0].fono1);
        $("#modDetFono2Emp").val(respuesta["detalle"][0].fono2);
        $("#modDetAreaEmp").val(respuesta["detalle"][0].area);
        $("#modDetCargoEmp").val(respuesta["detalle"][0].cargo);
        $("#modDetCorreoEmp").val(respuesta["detalle"][0].email);
        $("#modDetSeccionEmp").val(respuesta["detalle"][0].seccion);

        var datos2 = new FormData();
        datos2.append("obtProvinciasRegion", "ok");
        datos2.append("region", respuesta["detalle"][0].region);

        $.ajax({
          url: "ajax/comunas.ajax.php",
          method: "POST",
          data: datos2,
          cache: false,
          contentType: false,
          processData: false,
          success: function (respuesta2) {
            $("#modDetProvinciaEmp").html(respuesta2);
            $("#modDetProvinciaEmp").val(respuesta["detalle"][0].provincia);
          },
        });

        var datos3 = new FormData();
        datos3.append("obtComunasProvincia", "ok");
        datos3.append("provincia", respuesta["detalle"][0].provincia);

        $.ajax({
          url: "ajax/comunas.ajax.php",
          method: "POST",
          data: datos3,
          cache: false,
          contentType: false,
          processData: false,
          success: function (respuesta3) {
            $("#modDetComunaEmp").html(respuesta3);
            $("#modDetComunaEmp").val(respuesta["detalle"][0].comuna);
          },
        });
      },
    });
  }
  // OBTENER DETALLE CLIENTES
  if (auxtipo == "3") {
    $("#seccionClientes").show();
    $("#seccionConsignatarios").hide();
    $("#seccionEmpleados").hide();
    $("#seccionAgente").hide();

    var datos = new FormData();
    datos.append("obtCliente", "ok");
    datos.append("id", auxId);

    $.ajax({
      url: "ajax/usuarios.ajax.php",
      method: "POST",
      data: datos,
      cache: false,
      contentType: false,
      processData: false,
      dataType: "json",
      success: function (respuesta) {
        $("#modDetRutCli").val(respuesta["detalle"][0].rut);
        $("#modDetRutInterCli").val(respuesta["detalle"][0].rutinter);
        $("#modDetComercialCli").val(respuesta["detalle"][0].comercial);
        $("#modDetRazonCli").val(respuesta["detalle"][0].razon);
        $("#modDetNombresCli").val(respuesta["detalle"][0].nombres);
        $("#modDetIdCli").val(respuesta["detalle"][0].idcliente);
        $("#modDetBrokerCli").val(respuesta["detalle"][0].brokerc);
      },
    });
  }

  // OBTENER DETALLE CONSIGNATARIOS
  if (auxtipo == "4") {
    $("#seccionConsignatarios").show();
    $("#seccionClientes").hide();
    $("#seccionEmpleados").hide();
    $("#seccionAgente").hide();

    var datos = new FormData();
    datos.append("obtConsignatario", "ok");
    datos.append("id", auxId);

    $.ajax({
      url: "ajax/usuarios.ajax.php",
      method: "POST",
      data: datos,
      cache: false,
      contentType: false,
      processData: false,
      dataType: "json",
      success: function (respuesta) {
        $("#modDetNombreConsig").val(respuesta["detalle"][0].nombre);
        $("#modDetPaisConsig").val(respuesta["detalle"][0].paisdestino);
        $("#modDetDireccionConsig").val(respuesta["detalle"][0].direccion);
      },
    });
  }
}

function btnNav3() {
  $("#p3").addClass("active");
  $("#p1").removeClass("active");
  $("#p2").removeClass("active");
  $("#p4").removeClass("active");

  $("#nav3").show();
  $("#nav1").hide();
  $("#nav2").hide();
  $("#nav4").hide();

  $("#detUsrRolMod").empty();

  auxmodrol = $("#rol").val();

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

  $("#detUsrRolMod").append(aux);

  var datos = new FormData();
  datos.append("obtenerPaginasRol", "ok");
  datos.append("id", auxmodrol);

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
  datos.append("id", auxmodrol);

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
}

function btnNav4() {
  $("#p4").addClass("active");
  $("#p1").removeClass("active");
  $("#p2").removeClass("active");
  $("#p3").removeClass("active");

  $("#nav4").show();
  $("#nav3").hide();
  $("#nav1").hide();
  $("#nav2").hide();

  $("#detUsrRolMod").empty();

  auxmodrol = $("#auxmodrol").val();
}

// GRABAR TIPO USUARIO
function grabaTipoUsuario() {
  auxtipo = $("#auxmodtipo").val();
  auxId = $("#auxmodid").val();
  // AGENTE
  if (auxtipo == "2") {
    modDetCod = $("#modDetCod").val();
    modDetRut = $("#modDetRut").val();
    modDetRazon = $("#modDetRazon").val();
    modDetDireccion = $("#modDetDireccion").val();
    modDetRepresentante = $("#modDetRepresentante").val();
    modDetRegion = $("#modDetRegion").val();
    modDetProvincia = $("#modDetProvincia").val();
    modDetComuna = $("#modDetComuna").val();
    modFono1 = $("#modDetFono1").val();
    modFono2 = $("#modDetFono2").val();
    modDetFax = $("#modDetFax").val();
    modDetCorreo = $("#modDetCorreo").val();
    modDetCarnet = $("#modDetCarnet").val();
    modDetDespacho = $("#modDetDespacho").val();

    var datos = new FormData();
    datos.append("modDetUsuarioAgente", "ok");
    datos.append("id", auxId);
    datos.append("codigo", modDetCod);
    datos.append("rut", modDetRut);
    datos.append("razon", modDetRazon);
    datos.append("direccion", modDetDireccion);
    datos.append("representante", modDetRepresentante);
    datos.append("region", modDetRegion);
    datos.append("provincia", modDetProvincia);
    datos.append("comuna", modDetComuna);
    datos.append("fono1", modFono1);
    datos.append("fono2", modFono2);
    datos.append("fax", modDetFax);
    datos.append("correo", modDetCorreo);
    datos.append("carnet", modDetCarnet);
    datos.append("despacho", modDetDespacho);

    $.ajax({
      url: "ajax/usuarios.ajax.php",
      method: "POST",
      data: datos,
      cache: false,
      contentType: false,
      processData: false,
      dataType: "json",
      success: function (respuesta) {
        //   swal("¡OK!", "Detalle de Usuario ha sido Actualizado", "success").then(function (result) {    window.location = "usuarios";  });
        swal("¡OK!", "Detalle de Usuario ha sido Actualizado", "success");
      },
    });
  }
  // EMPLEADO
  if (auxtipo == "1") {
    rutEmp = $("#modDetRutEmp").val();
    fechaIngEmp = $("#modDetFechaIngEmp").val();
    fechaNacEmp = $("#modDetFechaNacEmp").val();
    apePatEmp = $("#modDetApePatEmp").val();
    apeMatEmp = $("#modDetApeMatEmp").val();
    nombresEmp = $("#modDetNombresEmp").val();
    direccionEmp = $("#modDetDireccionEmp").val();
    regionEmp = $("#modDetRegionEmp").val();
    provinciaEmp = $("#modDetProvinciaEmp").val();
    comunaEmp = $("#modDetComunaEmp").val();
    fono1Emp = $("#modDetFono1Emp").val();
    fono2Emp = $("#modDetFono2Emp").val();
    areaEmp = $("#modDetAreaEmp").val();
    cargoEmp = $("#modDetCargoEmp").val();
    correoEmp = $("#modDetCorreoEmp").val();
    seccionEmp = $("#modDetSeccionEmp").val();

    var datos = new FormData();
    datos.append("modDetUsuarioEmpleado", "ok");
    datos.append("id", auxId);
    datos.append("rut", rutEmp);
    datos.append("fechaIng", fechaIngEmp);
    datos.append("fechaNac", fechaNacEmp);
    datos.append("apePat", apePatEmp);
    datos.append("apeMat", apeMatEmp);
    datos.append("nombres", nombresEmp);
    datos.append("direccion", direccionEmp);
    datos.append("region", regionEmp);
    datos.append("provincia", provinciaEmp);
    datos.append("comuna", comunaEmp);
    datos.append("fono1", fono1Emp);
    datos.append("fono2", fono2Emp);
    datos.append("area", areaEmp);
    datos.append("cargo", cargoEmp);
    datos.append("correo", correoEmp);
    datos.append("seccion", seccionEmp);

    $.ajax({
      url: "ajax/usuarios.ajax.php",
      method: "POST",
      data: datos,
      cache: false,
      contentType: false,
      processData: false,
      dataType: "json",
      success: function (respuesta) {
        //   swal("¡OK!", "Detalle de Usuario ha sido Actualizado", "success").then(function (result) {    window.location = "usuarios";     });
        swal("¡OK!", "Detalle de Usuario ha sido Actualizado", "success");
      },
    });
  }
  // CLIENTE
  if (auxtipo == "3") {
    rutCli = $("#modDetRutCli").val();
    rutInterCli = $("#modDetRutInterCli").val();
    comercialCli = $("#modDetComercialCli").val();
    razonCli = $("#modDetRazonCli").val();
    nombresCli = $("#modDetNombresCli").val();
    idCli = $("#modDetIdCli").val();
    brokerCli = $("#modDetBrokerCli").val();

    var datos = new FormData();
    datos.append("modDetUsuarioCliente", "ok");
    datos.append("id", auxId);
    datos.append("rut", rutCli);
    datos.append("rutInter", rutInterCli);
    datos.append("comercial", comercialCli);
    datos.append("razon", razonCli);
    datos.append("nombres", nombresCli);
    datos.append("idCli", idCli);
    datos.append("broker", brokerCli);

    $.ajax({
      url: "ajax/usuarios.ajax.php",
      method: "POST",
      data: datos,
      cache: false,
      contentType: false,
      processData: false,
      dataType: "json",
      success: function (respuesta) {
        //  swal("¡OK!", "Detalle de Usuario ha sido Actualizado", "success").then(function (result) { window.location = "usuarios";  });
        swal(
          "¡OK!",
          "Detalle de Usuario Cliente ha sido Actualizado",
          "success"
        );
      },
    });
  }
  // CONSIGANATRIOS
  if (auxtipo == "4") {
    // seccionConsignatarios
    nombre = $("#modDetNombreConsig").val();
    pais = $("#modDetPaisConsig").val();
    direccion = $("#modDetDireccionConsig").val();

    var datos = new FormData();
    datos.append("modDetUsuarioConsignatario", "ok");
    datos.append("id", auxId);
    datos.append("nombre", nombre);
    datos.append("pais", pais);
    datos.append("direccion", direccion);

    $.ajax({
      url: "ajax/usuarios.ajax.php",
      method: "POST",
      data: datos,
      cache: false,
      contentType: false,
      processData: false,
      dataType: "json",
      success: function (respuesta) {
        //  swal("¡OK!", "Detalle de Usuario ha sido Actualizado", "success").then(function (result) { window.location = "usuarios";  });
        swal("¡OK!", "Detalle de Usuario ha sido Actualizado", "success");
      },
    });
  }
}

//MODIFICAR USUARIO
function grabarModUsuario() {
  auxId = $("#auxmodid").val();
  auxModNombre = $("#modNombre").val();
  auxModCorreo = $("#modCorreo").val();
  auxModRol = $("#modRol").val();
  auxModTipo = $("#modTipo").val();

  var datos = new FormData();
  datos.append("modUsuario", "ok");
  datos.append("id", auxId);
  datos.append("nombre", auxModNombre);
  datos.append("correo", auxModCorreo);
  datos.append("rol", auxModRol);
  datos.append("tipo", auxModTipo);

  $.ajax({
    url: "ajax/usuarios.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      swal("¡OK!", "Usuario ha sido Actualizado", "success").then(function (
        result
      ) {
        window.location = "usuarios";
      });
    },
  });
}
//MODIFICAR CONTRASEÑA USUARIO
function grabarNuevoPassUsuario() {
  auxId = $("#auxmodid").val();
  modPass1 = $("#modPass1").val();
  modPass2 = $("#modPass2").val();

  if (modPass1 != modPass2) {
    swal({
      title: "Error ",
      text: " password no coinciden ",
      type: "error",
      confirmButtonText: "¡Cerrar!",
    });
  } else {
    var datos = new FormData();
    datos.append("modPassUsuario", "ok");
    datos.append("id", auxId);
    datos.append("pass", modPass1);

    $.ajax({
      url: "ajax/usuarios.ajax.php",
      method: "POST",
      data: datos,
      cache: false,
      contentType: false,
      processData: false,
      dataType: "json",
      success: function (respuesta) {
        swal(
          "¡OK!",
          "Contraseña de Usuario ha sido Actualizada",
          "success"
        ).then(function (result) {
          window.location = "usuarios";
        });
      },
    });
  }
}

// ELIMINAR USUARIO
function btnEliUsuario(id) {
  swal({
    title: "¿Está seguro de eliminar Usuario?",
    text: "¡Si no lo está puede cancelar la accíón!",
    type: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    cancelButtonText: "Cancelar",
    confirmButtonText: "Si, Eliminar Usuario!",
  }).then(function (result) {
    if (result.value) {
      eliminarUsuario(id);
    }
  });
}

function eliminarUsuario(id) {
  var datos = new FormData();
  datos.append("eliminarUsuario", "ok");
  datos.append("id", id);

  $.ajax({
    url: "ajax/usuarios.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      console.log(respuesta["status"]);

      if (respuesta["status"] == "200") {
        swal("¡OK!", "Usuario ha sido Eliminado", "success").then(function (
          result
        ) {
          window.location = "usuarios";
        });
      } else {
        swal({
          title: "Error ",
          text: "¡Error al Eliminar Usuario!",
          type: "error",
          confirmButtonText: "¡Cerrar!",
        });
      }
    },
  });
}

//RECUPERAR CONTRASEÑA

function btnRecuperarPass() {
  $("#ingUsr").hide();
  $("#recPass").show();
}

function btnVolverLogin() {
  $("#ingUsr").show();
  $("#recPass").hide();
}

function btnEnviarNuevoPass() {
  correo = $("#enviarCorreo").val();

  var datos = new FormData();
  datos.append("enviarPass", "ok");
  datos.append("correo", correo);

  $.ajax({
    url: "ajax/usuarios.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function (respuesta) {
      swal("¡OK!", "Contraseña de Usuario ha sido Actualizada", "success").then(
        function (result) {
          window.location = "usuarios";
        }
      );
    },
  });
}
