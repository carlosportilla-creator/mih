function cargafacturaciondetalle(){

   // id = $("#indice").val();
    let tabladsp = initDataTableSimple("#tablaDetalle");
    matriz = new Array(1);
    matriz[0] = "obtitemfactura";
 //   matriz[1] = "id";
  //  matriz[2] = id;
    respuesta = callAjax(matriz, "app/ajax/facturacion.ajax.php");

    let claves = Object.keys(respuesta);
    tabladsp.clear().draw();
    auxstatus = "";
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];
        tabladsp.row
        .add([
            respuesta[clave].id,
            respuesta[clave].dus,
            respuesta[clave].item,
            respuesta[clave].fecha,
            
        ])
        .draw(false);
    }
    feather.replace();
}