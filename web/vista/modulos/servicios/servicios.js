function cargaServicios(){
   
        let tabladsp = initDataTable("#table_servicios");
        matriz = new Array(1);
        matriz[0] = "obtservicios";
        respuesta = callAjax(matriz, "app/ajax/servicios.ajax.php");
    
        let claves = Object.keys(respuesta);
        tabladsp.clear().draw();
        auxstatus = "";
        for (let i = 0; i < claves.length; i++) {
            let clave = claves[i];
        
             detDepActualizar ='<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btndet('+respuesta[clave].instructivo+')"><i data-feather="edit"></i></button>';
            tabladsp.row
                .add([
                    respuesta[clave].ot,
                    respuesta[clave].instructivo,
                    respuesta[clave].booking,
                    respuesta[clave].nombreexportador,
                    detDepActualizar,
                ])
                .draw(false);
        }
        feather.replace();
    
 }
 
 function btndet(id){

     window.location = "servicios-detalle-" + id;

 }

 function cargaServiciosDetalle(){

     indice = $("#indice").val();
     
     respuesta = callAjaxSelect("obtservicioscategoriaselect", "app/ajax/servicioscategoria.ajax.php" );
     $("#categoria").prepend(respuesta);

     const select = document.getElementById("categoria");
     select.remove(1);

     matriz = new Array(1);
     matriz[0] = "obtDetalle";
     matriz[1] = "indice";
     matriz[2] = indice;
    
     respuesta = callAjax(matriz, "app/ajax/servicios.ajax.php");
     
      let tabladsp = initDataTable("#table_servicios");
      let claves = Object.keys(respuesta);
        tabladsp.clear().draw();
        auxstatus = "";
        for (let i = 0; i < claves.length; i++) {
            let clave = claves[i];
             // en caso de despliegue de precio => respuesta[clave].precioitem
             let detDepBorrar = '<button class="btn btn-datatable btn-icon " type="button" onclick="btnEliServicio(' +respuesta[clave].id +  ')"><i data-feather="trash-2"></i></button>';
             tabladsp.row
                .add([
                    respuesta[clave].nombreitem ,
                    respuesta[clave].nombrecategoria,
                    respuesta[clave].nombresubcategoria,
                    detDepBorrar,
                ])
                .draw(false);
        }
        feather.replace();


 }
  function btnEliServicio(id){
     modalEliminar("Eliminar", "¿Eliminar este servicio?", "eliminarservicio", id);
  }

  function eliminarservicio(id){
       indice = $("#indice").val();
       let matriz = new Array(1);
        matriz[0] = "eliminarservicio";
        matriz[1] = "id";
        matriz[2] = id;

        // Llamar a la función AJAX para eliminar el banco.
        let respuesta = callAjax(matriz, "app/ajax/servicios.ajax.php");

        // Redirigir a la lista de bancos después de eliminar.
        window.location = "servicios-detalle-"+indice;
  }
 function actsubcategoria() {
     $("#subcategoria").empty();
     id = $("#categoria").val();

     matriz = new Array(1);
     matriz[0] = "obtsubcatsel";
     matriz[1] = "id";
     matriz[2] = id;
     respuesta = callAjaxSelectID(matriz,"app/ajax/serviciossubcategoria.ajax.php");
     $("#subcategoria").prepend(respuesta);
 }
 
 function actitem(){

     $("#item").empty();
     id = $("#subcategoria").val();

     matriz = new Array(1);
     matriz[0] = "obtserviciositemdetselect";
     matriz[1] = "id";
     matriz[2] = id;
     respuesta = callAjaxSelectID(matriz,"app/ajax/serviciositem.ajax.php");
     $("#item").prepend(respuesta);
    
 }

 function agregaritem(){

     indice = $("#indice").val();
     categoria = $("#categoria").val();
     subcategoria = $("#subcategoria").val();
     item = $("#item").val();
     valor = $('#item option:selected').data('valor');

     matriz = new Array(1);
     matriz[0] = "nuevoServicio";
     matriz[1] = "indice";
     matriz[2] = indice;
     matriz[3] = "categoria";
     matriz[4] = categoria;
     matriz[5] = "subcategoria";
     matriz[6] = subcategoria;
     matriz[7] = "item";
     matriz[8] = item;
     matriz[9] = "valor";
     matriz[10] = valor;

     respuesta = callAjax(matriz, "app/ajax/servicios.ajax.php");
  
    
     id = respuesta.detalle[0].id;
     if (respuesta["status"] == "200") {
        console.log("id => " + id);

        window.location = "servicios-detalle-"+indice;  
     } else {
        console.log("llegando desde crear, error");
        alert("Codigo ya existe en la BD");
     }
       

 }
