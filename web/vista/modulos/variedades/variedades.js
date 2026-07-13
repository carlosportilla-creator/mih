function cargaCrtVariedades(){
     matriz = new Array(1);
     matriz[0] = "obtespeciesselect";
     $("#especie").empty();
     respuesta = callAjaxSelect(matriz, "app/ajax/especies.ajax.php");
     $("#especie").append(respuesta);
}
function cargaUpdVariedades() {
    
     matriz = new Array(1);
     matriz[0] = "obtespeciesselect";
     $("#especie").empty();
     respuesta = callAjaxSelect(matriz, "app/ajax/especies.ajax.php");
     $("#especie").append(respuesta);
     
     

    indice = $("#indice").val();

    matriz = new Array(1);
    matriz[0] = "obtVariedadesdet";
    matriz[1] = "id";
    matriz[2] = indice;
 
    respuesta = callAjax(matriz, "app/ajax/variedades.ajax.php");

    $("#arancel").val(respuesta["detalle"][0].arancel);
    $("#descripcion").val(respuesta["detalle"][0].descripcion);
    $("#especie").val(respuesta["detalle"][0].especie);
    $("#fec1").html("Created At: " + respuesta["detalle"][0].fecha);
    $("#fec2").html("Updated At: " + respuesta["detalle"][0].fechamodificacion);

    if (respuesta["detalle"][0].estado == "1") {
        $("#inlineRadio1").prop("checked", true);
    }
    if (respuesta["detalle"][0].estado == "0") {
        $("#inlineRadio2").prop("checked", true);
    }
}

/**
 * Carga y muestra los datos de variedades en una tabla DataTable con opciones de acciones.
 * Utiliza una llamada AJAX para obtener los datos de variedades y configurar las columnas y acciones de la tabla.
 *
 * @function cargaVariedades
 */
function cargaVariedades() {
    // Definición de los parámetros para la llamada AJAX
    const matriz = ["obtvariedades"]; // Parámetro enviado al servidor para indicar el tipo de datos a obtener

    // Definición de las columnas que se mostrarán en la tabla
    let columnas = [
        "id", // ID de la variedad
        "descripcion", // Descripción de la variedad (Nombre de la variedad)
        "nombreespecie", // Especie asociada a la variedad
        "arancel", // Código arancelario de la variedad
        "estado", // Estado (activo o inactivo)
        "fecha", // Fecha de creación o modificación
    ];

    // Configuración de las acciones disponibles para cada registro en la tabla (ver, actualizar, eliminar)
    const acciones = obtenerAcciones(
        ["leer", "actualizar", "borrar"], // Acciones permitidas para la entidad Variedades
        "Variedades" // Entidad (prefijo) utilizada en los callbacks de las acciones
    );

    // Llama a la función para cargar los datos en la tabla especificada
    cargarTablaConAcciones(
        "#tablaDetalle", // Selector de la tabla en el DOM
        initDataTable, // Función de inicialización de DataTable
        "app/ajax/variedades.ajax.php", // URL para la llamada AJAX
        matriz, // Parámetros enviados en la llamada AJAX
        columnas, // Columnas de la tabla
        acciones // Configuración de acciones (ver, actualizar, eliminar)
    );
}

function btnActVariedades(id) {
    window.location = "variedades-update-" + id;
}
function btnverVariedades(id) {
    window.location = "variedades-read-" + id;
}
function btnNuevoVariedades() {
    window.location = "variedades-create";
}

function grabarNuevoVariedades() {
    arancel = $("#arancel").val();
    descripcion = $("#descripcion").val().toUpperCase();
    especie = $("#especie").val();

    auxValidacion = "";
    auxValidacion = auxValidacion + validar_espacio(descripcion, "Nombre", "descripcion");
    auxValidacion = auxValidacion + validar_espacio(arancel, "Código Arancel", "arancel");
    auxValidacion = auxValidacion + validar_select(especie, "Especie", "especie");

    if (auxValidacion != "") {
        mnsValidacionCampos("Error de Validación", auxValidacion, "");
        return;
    }

    matriz = new Array(1);
    matriz[0] = "nuevoVariedades";
    matriz[1] = "arancel";
    matriz[2] = arancel;
    matriz[3] = "descripcion";
    matriz[4] = descripcion;
    matriz[5] = "especie";
    matriz[6] = especie;

    respuesta = callAjax(matriz, "app/ajax/variedades.ajax.php");

    console.log(respuesta);

    if (respuesta && respuesta["status"] == "200" && respuesta.detalle && respuesta.detalle.length > 0) {
        id = respuesta.detalle[0].id;
        console.log("id => " + id);
        window.location = "variedades-update-" + id;
    } else {
        console.log("llegando desde crear, error", respuesta);
        alert("Error al crear: " + (respuesta.detalle || "Verifique los datos o si el código ya existe."));
    }
}

function grabarActVariedades() {
    
    arancel = $("#arancel").val();
    descripcion = $("#descripcion").val().toUpperCase();
    especie = $("#especie").val();
    id = $("#indice").val();

    val1 = $("#inlineRadio1").prop("checked");
    val2 = $("#inlineRadio2").prop("checked");

    if ($("#inlineRadio1").prop("checked")) {
        estado = "1";
    } else {
        estado = "0";
    }
/*
    auxValidacion = "";
    auxValidacion = auxValidacion + validar_espacio(descripcion, "descripcion", "nombre");

    if (auxValidacion != "") {
        return;
    }
*/
    matriz = new Array(1);
    matriz[0] = "actVariedades";
    matriz[1] = "arancel";
    matriz[2] = arancel;
    matriz[3] = "descripcion";
    matriz[4] = descripcion;
    matriz[5] = "especie";
    matriz[6] = especie;
    matriz[7] = "estado";
    matriz[8] = estado;
    matriz[9] = "id";
    matriz[10] = id;

    respuesta = callAjax(matriz, "app/ajax/variedades.ajax.php");

    titulo = "variedades";
    mensaje = "Ha sido Actualizado Con Exito";
    carga = "base";

    mnsActOk(titulo, mensaje, carga);
}

function btnEliVariedades(id) {
    titulo = "Eliminar";
    mensaje = "¿Eliminar ?";
    carga = "eliminarvariedades";
    modalEliminar(titulo, mensaje, carga, id);
}

function eliminarvariedades(id) {
    matriz = new Array(1);
    matriz[0] = "eliminarvariedades";
    matriz[1] = "id";
    matriz[2] = id;

    respuesta = callAjax(matriz, "app/ajax/variedades.ajax.php");

    window.location = "variedades";
}
