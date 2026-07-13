/**
 * Muestra un modal de error y actualiza el contenido del mismo.
 *
 * @param {string} texto - El título del error a mostrar.
 * @param {string} nombre - El mensaje del error.
 * @param {string} nCampo - El campo que se marcará como inválido.
 * @returns {string} - Siempre retorna "error" para indicar un error.
 */
function validar_error(texto, nombre, nCampo) {
    var auxId = "#" + nCampo; // Selecciona el campo basado en el ID
    $(auxId).addClass("is-invalid"); // Marca el campo como inválido

    if ($("#tituloID").length && $("#mnsID").length) {
        $("#tituloID").html(texto); // Actualiza el título del modal
        $("#mnsID").html(nombre); // Actualiza el mensaje del modal
        $("#modalUnico").modal("show"); // Muestra el modal
    } else {
        console.error(
            "Error: No se encontró el modal o los elementos de contenido."
        );
    }

    return "error";
}

/**
 * Muestra un modal de error sin cierre automático y actualiza su contenido.
 *
 * @param {string} texto - El título del error a mostrar.
 * @param {string} nombre - El mensaje del error.
 * @param {string} nCampo - El campo que se marcará como inválido.
 * @returns {string} - Siempre retorna "error" para indicar un error.
 */
function validar_errorsinact(texto, nombre, nCampo) {
    var auxId = "#" + nCampo;
    $(auxId).addClass("is-invalid");

    if ($("#tituloIDSC").length && $("#mnsIDSC").length) {
        $("#tituloIDSC").html(texto);
        $("#mnsIDSC").html(nombre);
        $("#modalUnicoSincierre")
            .modal({
                backdrop: "static", // Evita que se cierre al hacer clic fuera del modal
                keyboard: false, // Deshabilita el cierre con la tecla "Esc"
            })
            .modal("show");
    } else {
        console.error(
            "Error: No se encontró el modal o los elementos de contenido."
        );
    }

    return "error";
}

/**
 * Prepara y muestra un modal de confirmación para eliminar un registro.
 *
 * @param {string} titulo - El título del modal de eliminación.
 * @param {string} mns - El mensaje a mostrar en el modal.
 * @param {string} carga - La acción a ejecutar cuando se confirme.
 * @param {number|string} id - El ID del elemento a eliminar.
 */
function modalEliminar(titulo, mns, carga, id) {
    $("#tituloIDEli").html(titulo);
    $("#mnsIDEli").html(mns);
    $("#eliid").val(id);
    $("#elicarga").val(carga);
    $("#modalEliminar").modal("show");
}

/**
 * Ejecuta la acción de eliminación cuando se confirma en el modal.
 */
function eliOK() {
    $("#modalEliminar").modal("hide");
    var auxid = $("#eliid").val();
    var auxcarga = $("#elicarga").val();
    var ejecutar = auxcarga + "(" + auxid + ")";
    eval(ejecutar); // Ejecuta la acción de eliminación
}

/**
 * Muestra un modal con un mensaje de validación.
 *
 * @param {string} titulo - El título del mensaje de validación.
 * @param {string} mns - El mensaje de validación a mostrar.
 */
function mnsValidacionCampos(titulo, mns) {
    $("#tituloIDE").html(titulo);
    $("#mnsIDE").html(mns);
    $("#modalError").modal("show");
}

/**
 * Muestra un modal de éxito después de realizar una acción (como actualización).
 *
 * @param {string} titulo - El título del modal de éxito.
 * @param {string} mns - El mensaje de éxito a mostrar.
 */
function mnsActOk(titulo, mns) {
    $("#tituloID2").html(titulo);
    $("#mnsID2").html(mns);
    $("#modalUnico2").modal("show");
}

/**
 * Muestra un modal de éxito con una alerta.
 *
 * @param {string} titulo - El título del mensaje de éxito.
 * @param {string} mns - El mensaje de éxito a mostrar.
 */
function mnsActOk2(titulo, mns) {
    alert(titulo + " - " + mns);
    $("#tituloID2").html(titulo);
    $("#mnsID2").html(mns);
    $("#modalUnico22").modal("show");
}

/**
 * Muestra un modal después de registrar un nuevo elemento.
 *
 * @param {string} titulo - El título del modal de éxito.
 * @param {string} mns - El mensaje del modal.
 */
function mnsNuevoRegistro(titulo, mns) {
    $("#tituloID").html(titulo);
    $("#mnsID").html(mns);
    $("#modalUnico").modal("show");
}

/**
 * Muestra un modal y redirige después de crear un nuevo registro.
 *
 * @param {string} titulo - El título del modal de éxito.
 * @param {string} mns - El mensaje del modal.
 * @param {string} redireccion - La URL a la que redirigir.
 * @returns {string} - Retorna "ok" para indicar éxito.
 */
function mnsNuevoRegistroURL(titulo, mns, redireccion) {
    $("#tituloID").html(titulo);
    $("#mnsID").html(mns);
    $("#modalUnico").modal("show");
    $("#urlfinal").val(redireccion);
    return "ok";
}

/**
 * Redirige la ventana actual a la URL especificada en el modal.
 */
function actVentupd() {
    var red = $("#urlfinal").val();
    window.location = red;
}
