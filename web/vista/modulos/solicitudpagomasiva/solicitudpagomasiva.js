function btnNuevoSolicitudmasiva(){

     window.location = "solicitudpagomasiva-create";
}


function cargaSolicitudespagocreate(){

     respuesta1 = callAjaxSelect("obtproveedoresselect", "app/ajax/solicitudesdepago.ajax.php" );
     $("#proveedor").prepend(respuesta1);

     respuesta2 = callAjaxSelect("obtserviciosselect", "app/ajax/solicitudesdepago.ajax.php" );
     $("#servicio").prepend(respuesta2);

     respuesta3 = callAjaxSelect("obttiposerviciosselect", "app/ajax/solicitudesdepago.ajax.php" );
     $("#tiposervicio").prepend(respuesta3);

     $("#banco").empty();

}

function actbanco(){
    
     var  correo = $("#proveedor").find('option:selected').data('correo');
     
     $("#correo").val(correo);

     var  rut = $("#proveedor").find('option:selected').data('rut');
     $("#rut").val(rut);

     $("#banco").empty();
     $("#tipocuenta").empty();
     $("#cuenta").empty();

     id = $("#proveedor").val();
     matriz = new Array(1);
     matriz[0] = "obtbancosproveedor";
     matriz[1] = "id";
     matriz[2] = id;
     respuesta = callAjaxSelectID(matriz,"app/ajax/solicitudesdepago.ajax.php");
     $("#banco").prepend(respuesta);

 }

  function acttipocuenta(){
     proveedor = $("#proveedor").val();
     banco = $("#banco").val();

     $("#cuenta").empty();
     $("#tipocuenta").empty();
   
     matriz[0] = "obttipocuentaproveedor";
     matriz[1] = "proveedor";
     matriz[2] =  proveedor;
     matriz[3] = "banco";
     matriz[4] =  banco;
     respuesta = callAjaxSelectID(matriz,"app/ajax/solicitudesdepago.ajax.php");
     $("#tipocuenta").prepend(respuesta);
    
 } 

  function actcuenta(){
     proveedor = $("#proveedor").val();
     banco = $("#banco").val();
     tipocuenta = $("#tipocuenta").val();

     $("#cuenta").empty();

     matriz[0] = "obtcuentaproveedor";
     matriz[1] = "proveedor";
     matriz[2] =  proveedor;
     matriz[3] = "banco";
     matriz[4] =  banco;
     matriz[5] = "tipocuenta";
     matriz[6] =  tipocuenta;
     respuesta = callAjaxSelectID(matriz,"app/ajax/solicitudesdepago.ajax.php");
     $("#cuenta").prepend(respuesta);

 } 

  function grabarSolicitudDetalle() {

     
      bloquearBoton("btncrear_spm");
      setTimeout(function() {
 
                proveedor = $('#proveedor').val(); 
                rut = $('#rut').val(); 
                tipoembarque = $('#tipoembarque').val(); 
                banco = $('#banco').val(); 
                tipocuenta = $('#tipocuenta').val(); 
                cuenta = $('#cuenta').val();
                correo = $('#correo').val(); 
                servicio = $('#servicio').val(); 
                tiposervicio = $('#tiposervicio').val();
                cantidad = $('#cantidad').val(); 
                monto = $('#monto').val(); 
                notas = $('#notas').val();
                auxValidacion = "";

                auxValidacion = auxValidacion + validar_espacio(cantidad, "cantidad", "cantidad");
                auxValidacion = auxValidacion + validar_numero(cantidad, "cantidad", "cantidad");
                auxValidacion = auxValidacion + validar_espacio(monto, "monto", "monto");
                auxValidacion = auxValidacion + validar_select(servicio, "servicio", "servicio");
                auxValidacion = auxValidacion + validar_select(proveedor, "proveedor", "proveedor");
                auxValidacion = auxValidacion + validar_select(banco, "banco", "banco");
                auxValidacion = auxValidacion + validar_select(tipocuenta, "tipocuenta", "tipocuenta");
                auxValidacion = auxValidacion + validar_select(cuenta, "cuenta", "cuenta");
                auxValidacion = auxValidacion + validar_select(tiposervicio, "tiposervicio", "tiposervicio");
                if (auxValidacion != "") {
                     desbloquearBoton("btncrear_spm");  
                     return;   
                }

                matriz = new Array(1);
                matriz[0] = "nuevoSPM";
                matriz[1] = "tipoembarque";
                matriz[2] = tipoembarque;
                matriz[3] = "servicio";
                matriz[4] = servicio;
                matriz[5] = "cantidad";
                matriz[6] = cantidad;
                matriz[7] = "monto";
                matriz[8] = monto;
                matriz[9] = "proveedor";
                matriz[10] = proveedor;
                matriz[11] = "correo";
                matriz[12] = correo;
                matriz[13] = "rut";
                matriz[14] = rut;
                matriz[15] = "banco";
                matriz[16] = banco;
                matriz[17] = "tipocuenta";
                matriz[18] = tipocuenta;
                matriz[19] = "cuenta";
                matriz[19] = cuenta;
                matriz[21] = "tiposervicio";
                matriz[22] = tiposervicio;
                matriz[23] = "notas";
                matriz[24] = notas;
                   

                respuesta = callAjax(matriz, "app/ajax/solicitudesdepago.ajax.php");
    
                console.log(respuesta);
                id = respuesta.detalle[0].id;
                if (respuesta["status"] == "200") {
                               
                   window.location = "solicitudespago-update-" + id;
                 } else {
                    console.log("llegando desde crear, error");
                    alert("ERROR al llevar de grabar " + respuesta);
                }


	           desbloquearBoton("btncrear_spm");
      }, 200);
 
      

    
     

      
    
      
    
      
    }