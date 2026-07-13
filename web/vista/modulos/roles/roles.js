// BOTON VER ROL
function cargaRoles(id) {
   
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
          aux + '<div class="col-4 border">' + x.nombre + "</div>";
        aux =
          aux +
          '<div class="col-2 border"><input class="form-check-input" type="checkbox" id="' +
          indice +
          '" >&nbsp;Crear</div>';
        contador++;
        indice = "aa" + x.id + contador;
        aux =
          aux +
          '<div class="col-2 border"><input class="form-check-input" type="checkbox" id="' +
          indice +
          '" >&nbsp;Leer</div>';
        contador++;
        indice = "aa" + x.id + contador;
        aux =
          aux +
          '<div class="col-2 border"><input class="form-check-input" type="checkbox" id="' +
          indice +
          '" >&nbsp;Actualizar</div>';
        contador++;
        indice = "aa" + x.id + contador;
        aux =
          aux +
          '<div class="col-2 border"><input class="form-check-input" type="checkbox" id="' +
          indice +
          '" >&nbsp;Eliminar</div>';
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
  

// BOTON VER ROL
function cargaRolesRead(id) {
   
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
          aux + '<div class="col-4">' + x.nombre + "/div>";
        aux =
          aux +
          '<div class="col-2"><input disabled class="form-check-input" type="checkbox" id="' +
          indice +
          '" >&nbsp;Crear</div>';
        contador++;
        indice = "aa" + x.id + contador;
        aux =
          aux +
          '<div class="col-2"><input disabled class="form-check-input" type="checkbox" id="' +
          indice +
          '" >&nbsp;Leer</div>';
        contador++;
        indice = "aa" + x.id + contador;
        aux =
          aux +
          '<div class="col-2"><input disabled class="form-check-input" type="checkbox" id="' +
          indice +
          '" >&nbsp;Actualizar</div>';
        contador++;
        indice = "aa" + x.id + contador;
        aux =
          aux +
          '<div class="col-2"><input disabled class="form-check-input" type="checkbox" id="' +
          indice +
          '" >&nbsp;Eliminar</div>';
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
  

/*************************************************************/ 
/*************************************************************/ 
/*INICIO FUNCION BOTON NUEVO Roles */ 
/*************************************************************/ 
function btnNewRoles(){ 
    $('#newRolesBlock').show(); 
    $('#beginRoles').hide(); 
} 
/*************************************************************/ 
/*FIN FUNCION*/ 
/*************************************************************/ 

/*************************************************************/ 
/*INICIO FUNCION CLONAR Roles */ 
/*************************************************************/ 
function btnClonarRol(id) {
    Swal.fire({
        title: "Clonar Rol",
        text: "Ingrese el nombre para el nuevo Rol clonado:",
        input: "text",
        showCancelButton: true,
        confirmButtonText: "Clonar",
        cancelButtonText: "Cancelar",
        inputValidator: (value) => {
            if (!value || value.trim() === "") {
                return 'El nombre no puede estar vacío';
            }
        }
    }).then((result) => {
        if (result.isConfirmed) {
            let nuevoNombre = result.value.trim();
            
            var datos = new FormData();
            datos.append('clonarRoles', 'ok');
            datos.append('id', id);
            datos.append('nombre', nuevoNombre);
            
            $.ajax({
                url: 'ajax/roles.ajax.php',
                method: 'POST',
                data: datos,
                cache: false,
                contentType: false,
                processData: false,
                dataType: 'json',
                success: function(respuesta) {
                    if (respuesta['status'] == '200') {
                        Swal.fire("¡Clonado!", "Rol clonado con éxito.", "success").then(() => {
                            window.location = 'roles';
                        });
                    } else {
                        Swal.fire("Error", respuesta['detalle'], "error");
                    }
                }
            });
        }
    });
}
/*************************************************************/ 
/*FIN FUNCION*/ 
/*************************************************************/ 
 
 
/*************************************************************/ 
/*INICIO FUNCION NUEVO Roles */ 
/*************************************************************/ 
function grabarNewRoles(){ 
    nombre = $('#nombre').val(); 

    auxValidacion = ''; 
    auxValidacion = auxValidacion + validar_espacio(nombre, 'nombre', 'nombre'); 
     
    if (auxValidacion != '') { exit; } 
     
    var datos = new FormData(); 
    datos.append('newRoles','ok');
    datos.append('nombre',nombre); 
    $.ajax({ 
        url:'ajax/roles.ajax.php', 
        method: 'POST', 
        data: datos, 
        cache: false, 
        contentType: false, 
        processData: false, 
        dataType:'json', 
        success:function(respuesta){  
            if(respuesta['status']=='200'){ 
                 
                titulo = 'roles'; 
                mensaje = 'Ha sido Creado Con Exito'; 
                carga = 'roles'; 
                 
                mnsNuevoRegistro(titulo, mensaje, carga); 
                btnActRoles(respuesta['detalle'][0].id); 
            }else{ 
                alert('error=>' + respuesta['detalle']); 
            } 
        } 
    }); 
} 
/*************************************************************/ 
/*FIN FUNCION*/ 
/*************************************************************/ 
 
 
/*************************************************************/ 
/*INICIO FUNCION VER Roles */ 
/*************************************************************/ 
function verRoles(id){ 


    window.location='roles-read-'+id;
} 
/*************************************************************/ 
/*FIN FUNCION*/ 
/*************************************************************/ 
 
 
/*************************************************************/ 
/*INICIO FUNCION BTN.... ACT Roles */ 
/*************************************************************/ 
function btnActRoles(id){ 

    window.location='roles-update-'+id;
 
} 
/*************************************************************/ 
/*FIN FUNCION*/ 
/*************************************************************/ 
 
 
/*************************************************************/ 
/*INICIO FUNCION ACTUALIZAR Roles */ 
/*************************************************************/ 
function grabarActRoles(){ 

    nombre =  $('#nombre').val(); 
    
    cantidad = $("#cantidadPaginas").val();

    if($("#inlineRadio1").is(":checked")) { auxestado = "1"; }
    if($("#inlineRadio2").is(":checked")) { auxestado = "2"; } 
    id = $('#modId').val(); 

    auxValidacion = ''; 
    auxValidacion = auxValidacion + validar_espacio(nombre, 'nombre', 'nombre'); 
    if (auxValidacion != '') { exit; } 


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
 
  
      resp = regmodificacionPR(
        id,
        idPagina,
        auxcreate,
        auxread,
        auxupdate,
        auxdelete
      );
  
    }



     
    var datos = new FormData(); 
    datos.append('actRoles','ok');
    datos.append('nombre',nombre); 
    datos.append('id',id); 
    datos.append('estado',auxestado); 
    $.ajax({ 
        url:'ajax/roles.ajax.php', 
        method: 'POST', 
        data: datos, 
        cache: false, 
        contentType: false, 
        processData: false, 
        dataType:'json', 
        success:function(respuesta){  
            if(respuesta['status']=='200'){ 
                 
                titulo = 'roles'; 
                mensaje = 'Ha sido Actualizado Con Exito'; 
                carga = 'roles'; 
                 
                mnsActOk(titulo, mensaje, carga); 
            }else{ 
                alert(respuesta['detalle']); 
            } 
        } 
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

/*************************************************************/ 
/*FIN FUNCION*/ 
/*************************************************************/ 
 
  
/*************************************************************/ 
/*INICIO FUNCION BOTON ELI Roles */ 
/*************************************************************/ 
function btnEliRoles(id){ 

    titulo = 'Roles'; 
    mensaje ='¿Eliminar ?'; 
    carga = 'eliminarroles'; 
    modalEliminar(titulo, mensaje, carga, id); 

} 
/*************************************************************/ 
/*FIN FUNCION*/ 
/*************************************************************/ 
 
 
/*************************************************************/ 
/*INICIO FUNCION ELIMINAR Roles */ 
/*************************************************************/ 
function eliminarroles(id){ 

    var datos = new FormData(); 
    datos.append('eliminarRoles','ok'); 
    datos.append('id',id); 
    $.ajax({ 
        url:'ajax/roles.ajax.php', 
        method: 'POST', 
        data: datos, 
        cache: false, 
        contentType: false, 
        processData: false, 
        dataType:'json', 
        success:function(respuesta){  
            window.location = 'roles'; 
        } 
    }); 
} 
/*************************************************************/ 
/*FIN FUNCION*/ 
/*************************************************************/ 
 
 
