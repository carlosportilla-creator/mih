/**
 * Redirige al formulario de creación de un nuevo banco.
 */
function btnNuevoBancos() {
    window.location = "bancos-create";
} 

/**
 * Redirige al formulario de actualización de un banco específico.
 * @param {number} id - ID del banco a actualizar.
 */
function btnActBancos(id) {
    window.location = "bancos-update-" + id;
}

/**
 * Redirige a la vista de detalles de un banco específico.
 * @param {number} id - ID del banco a visualizar.
 */
function btnVerBancos(id) {
    window.location = "bancos-read-" + id;
}

/**
 * Carga la lista de bancos y los muestra en una tabla dinámica.
 * Realiza una solicitud AJAX para obtener todos los bancos y los inserta en la tabla.
 */
function cargaBancos() {
    let tabladsp = initDataTable("#tablaDetalle");

    // Crear la matriz de parámetros para la solicitud AJAX.
    let matriz = new Array(1);
    matriz[0] = "obtbancos";

    // Llamar a la función AJAX y almacenar la respuesta.
    let respuesta = callAjax(matriz, "app/ajax/bancos.ajax.php");

    let datos = respuesta;
    // Si la respuesta viene envuelta en formato V2 (ej. ApiClient o BaseController)
    if (respuesta && respuesta.status === 200 && respuesta.detalle) {
        datos = respuesta.detalle;
    }

    let claves = Object.keys(datos);
    tabladsp.clear().draw();

    let auxstatus = ""; // Variable para el estado del banco.
    for (let i = 0; i < claves.length; i++) {
        let clave = claves[i];

        // Definir los botones de acción para cada banco.
        let detDepBorrar =
            '<button class="btn btn-datatable btn-icon " type="button" onclick="btnEliBancos(' +
            datos[clave].id +
            ')"><i data-feather="trash-2"></i></button>';
        let detDepLeer =
            '<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerBancos(' +
            datos[clave].id +
            ')"><i data-feather="eye"></i></button>';
        let detDepActualizar ='<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnActBancos(' +datos[clave].id +')"><i data-feather="edit"></i></button>';

        // Determinar el estado del banco.
        if (datos[clave].estado == "1") {
            auxstatus = "<span class='badge bg-success'>Activo</span>";
        }
        if (datos[clave].estado == "0") {
            auxstatus = "<span class='badge bg-danger'>Inactivo</span>";
        }

        // Añadir la fila a la tabla.
        tabladsp.row
            .add([
                datos[clave].id,
                datos[clave].nombre,
                auxstatus,
                datos[clave].fecha || "",
                detDepLeer + detDepActualizar + detDepBorrar,
            ])
            .draw(false);
    }

    // Actualizar íconos u otros elementos dinámicos.
    feather.replace();
}

/**
 * Carga los detalles de un banco específico para actualizar el formulario.
 * Obtiene la información de un banco por su ID y la muestra en el formulario de edición.
 */
function cargaBancosUpd() {
   
    
    
    // Obtener el ID del banco desde el formulario.
    let indice = $("#indice").val();

    // Crear la matriz de parámetros para la solicitud AJAX.
    let matriz = new Array(1);
    matriz[0] = "obtAgente";
    matriz[1] = "id";
    matriz[2] = indice;

    // Llamar a la función AJAX y almacenar la respuesta.
    let respuesta = callAjax(matriz, "app/ajax/bancos.ajax.php");

    // Rellenar el formulario con los datos del banco.
    $("#nombre").val(respuesta["detalle"][0].nombre);
    $("#fec1").html("Created At: " + respuesta["detalle"][0].fecha);
    $("#fec2").html("Updated At: " + respuesta["detalle"][0].fechamodificacion);

    // Establecer el estado del banco en el formulario.
    if (respuesta["detalle"][0].estado == "1") {
        $("#inlineRadio1").prop("checked", true);
    }
    if (respuesta["detalle"][0].estado == "0") {
        $("#inlineRadio2").prop("checked", true);
    }
}

/**
 * Graba un nuevo banco en la base de datos.
 * Valida los campos del formulario y realiza la solicitud AJAX para crear el banco.
 */
function grabarNuevoBancos() {
    let nombre = $("#nombre").val();
    let auxValidacion = "";

    // Validar el campo "nombre" del formulario.
    auxValidacion = auxValidacion + validar_espacio(nombre, "nombre", "nombre");

    // Si hay errores de validación, salir de la función.
    if (auxValidacion != "") {
        return;
    }

    // Crear la matriz de parámetros para la solicitud AJAX.
    let matriz = new Array(1);
    matriz[0] = "nuevoBancos";
    matriz[1] = "nombre";
    matriz[2] = nombre;

    // Llamar a la función AJAX y almacenar la respuesta.
    let respuesta = callAjax(matriz, "app/ajax/bancos.ajax.php");

    // Redirigir a la página de edición del nuevo banco si se creó correctamente.
    let id = respuesta.detalle[0].id;
    if (respuesta["status"] == "200") {
        window.location = "bancos-update-" + id;
    } else {
        console.log("Error al crear el banco");
    }
}

/**
 * Actualiza un banco existente en la base de datos.
 * Valida los campos del formulario y realiza la solicitud AJAX para actualizar el banco.
 */
function grabarActBancos() {
    let nombre = $("#nombre").val();
    let id = $("#indice").val();
    let estado = $("#inlineRadio1").prop("checked") ? "1" : "0";

    let auxValidacion = "";
    auxValidacion = auxValidacion + validar_espacio(nombre, "nombre", "nombre");

    // Si hay errores de validación, salir de la función.
    if (auxValidacion != "") {
        return; 
    }

    // Crear la matriz de parámetros para la solicitud AJAX.
    let matriz = new Array(1);
    matriz[0] = "actBanco";
    matriz[1] = "nombre";
    matriz[2] = nombre;
    matriz[3] = "estado";
    matriz[4] = estado;
    matriz[5] = "id";
    matriz[6] = id;

    // Llamar a la función AJAX y mostrar el mensaje de éxito.
    let respuesta = callAjax(matriz, "app/ajax/bancos.ajax.php");
    mnsActOk("BANCOS", "Ha sido Actualizado Con Exito", "base");
}

/**
 * Muestra el modal de confirmación para eliminar un banco.
 * @param {number} id - ID del banco a eliminar.
 */
function btnEliBancos(id) {
    modalEliminar("Eliminar", "¿Eliminar este banco?", "eliminarbancos", id);
}

/**
 * Elimina un banco de la base de datos.
 * @param {number} id - ID del banco a eliminar.
 */
function eliminarbancos(id) {
    let matriz = new Array(1);
    matriz[0] = "eliminarbancos";
    matriz[1] = "id";
    matriz[2] = id;

    // Llamar a la función AJAX para eliminar el banco.
    let respuesta = callAjax(matriz, "app/ajax/bancos.ajax.php");

    // Redirigir a la lista de bancos después de eliminar.
    window.location = "bancos";
}
