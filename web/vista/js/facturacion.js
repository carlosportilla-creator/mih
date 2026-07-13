/*************************************************************/ 
/*INICIO FUNCION BOTON NUEVO Facturacion */ 
/*************************************************************/ 
function btnNewFacturacion(){ 
    $('#newFacturacionBlock').show(); 
    $('#beginFacturacion').hide(); 
} 
/*************************************************************/ 
/*FIN FUNCION*/ 
/*************************************************************/ 
 
 
/*************************************************************/ 
/*INICIO FUNCION NUEVO Facturacion */ 
/*************************************************************/ 
function grabarNewFacturacion(){ 
    ot = $('#ot').val(); 
    cliente = $('#cliente').val(); 
    agente = $('#agente').val(); 

    auxValidacion = ''; 
    auxValidacion = auxValidacion + validar_espacio(ot, 'ot', 'ot'); 
    auxValidacion = auxValidacion + validar_espacio(cliente, 'cliente', 'cliente'); 
    auxValidacion = auxValidacion + validar_espacio(agente, 'agente', 'agente'); 
     
    if (auxValidacion != '') { exit; } 
     
    var datos = new FormData(); 
    datos.append('newFacturacion','ok');
    datos.append('ot',ot); 
    datos.append('cliente',cliente); 
    datos.append('agente',agente); 
    $.ajax({ 
        url:'ajax/facturacion.ajax.php', 
        method: 'POST', 
        data: datos, 
        cache: false, 
        contentType: false, 
        processData: false, 
        dataType:'json', 
        success:function(respuesta){  
            if(respuesta['status']=='200'){ 
                 
                titulo = 'facturacion'; 
                mensaje = 'Ha sido Creado Con Exito'; 
                carga = 'facturacion'; 
                 
                mnsNuevoRegistro(titulo, mensaje, carga); 
                btnActFacturacion(respuesta['detalle'][0].id); 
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
/*INICIO FUNCION VER Facturacion */ 
/*************************************************************/ 
function verFacturacion(id){ 

    $('verRegionBloque').show(); 
    $('nuevaRegionBloque').hide(); 
    $('inicioRegiones').hide(); 
 
    var datos = new FormData(); 
    datos.append('obtfacturacion','ok'); 
    datos.append('id',id); 
    $.ajax({ 
        url:'ajax/facturacion.ajax.php', 
        method: 'POST', 
        data: datos, 
        cache: false, 
        contentType: false, 
        processData: false, 
        dataType:'json', 
        success:function(respuesta){  
            $('#verOt').val(respuesta['detalle'][0].ot); 
            $('#verCliente').val(respuesta['detalle'][0].cliente); 
            $('#verAgente').val(respuesta['detalle'][0].agente); 
        } 
    }); 
} 
/*************************************************************/ 
/*FIN FUNCION*/ 
/*************************************************************/ 
 
 
/*************************************************************/ 
/*INICIO FUNCION BTN ACT Facturacion */ 
/*************************************************************/ 
function btnActFacturacion(id){ 

    window.location='facturacion-update-'+id;
 
} 
/*************************************************************/ 
/*FIN FUNCION*/ 
/*************************************************************/ 
 
 
/*************************************************************/ 
/*INICIO FUNCION ACTUALIZAR Facturacion */ 
/*************************************************************/ 
function grabarActFacturacion(){ 

    ot =  $('#modOt').val(); 
    cliente =  $('#modCliente').val(); 
    agente =  $('#modAgente').val(); 
    id = $('#modId').val(); 

    auxValidacion = ''; 
    auxValidacion = auxValidacion + validar_espacio(codigo, 'ot', 'ot'); 
    auxValidacion = auxValidacion + validar_espacio(codigo, 'cliente', 'cliente'); 
    auxValidacion = auxValidacion + validar_espacio(codigo, 'agente', 'agente'); 
    if (auxValidacion != '') { exit; } 
     
    var datos = new FormData(); 
    datos.append('actFacturacion','ok');
    datos.append('ot',ot); 
    datos.append('cliente',cliente); 
    datos.append('agente',agente); 
    datos.append('id',id); 
    $.ajax({ 
        url:'ajax/facturacion.ajax.php', 
        method: 'POST', 
        data: datos, 
        cache: false, 
        contentType: false, 
        processData: false, 
        dataType:'json', 
        success:function(respuesta){  
            if(respuesta['status']=='200'){ 
                 
                titulo = 'facturacion'; 
                mensaje = 'Ha sido Actualizado Con Exito'; 
                carga = 'facturacion'; 
                 
                mnsActOk(titulo, mensaje, carga); 
            }else{ 
                alert(respuesta['detalle']); 
            } 
        } 
    }); 
} 
/*************************************************************/ 
/*FIN FUNCION*/ 
/*************************************************************/ 
 
 
/*************************************************************/ 
/*INICIO FUNCION BOTON ELI Facturacion */ 
/*************************************************************/ 
function btnEliFacturacion(id){ 

    titulo = 'Facturacion'; 
    mensaje ='¿Eliminar ?'; 
    carga = 'eliminarfacturacion'; 
    modalEliminar(titulo, mensaje, carga, id); 

} 
/*************************************************************/ 
/*FIN FUNCION*/ 
/*************************************************************/ 
 
 
/*************************************************************/ 
/*INICIO FUNCION ELIMINAR Facturacion */ 
/*************************************************************/ 
function eliminarfacturacion(id){ 

    var datos = new FormData(); 
    datos.append('eliminarFacturacion','ok'); 
    datos.append('id',id); 
    $.ajax({ 
        url:'ajax/facturacion.ajax.php', 
        method: 'POST', 
        data: datos, 
        cache: false, 
        contentType: false, 
        processData: false, 
        dataType:'json', 
        success:function(respuesta){  
            window.location = 'facturacion'; 
        } 
    }); 
} 
/*************************************************************/ 
/*FIN FUNCION*/ 
/*************************************************************/ 
 
 
