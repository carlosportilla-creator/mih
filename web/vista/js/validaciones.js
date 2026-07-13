// --- REGEX & CONSTANTS HOISTED FOR PERFORMANCE ---
const CONTENEDOR_REGEX = /^[A-Z]{4}\d{7}$/;
const CORREO_REGEX = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const DUS_CLEAN_REGEX = /[^0-9Kk-]/g;
const CONTENEDOR_CLEAN_REGEX = /[^A-Z0-9]/g;
const CONTENEDOR_DIGITO_CLEAN_REGEX = /[^A-Z0-9]/g;

const CONTENEDOR_CHAR_MAP = {
    'A': 10, 'B': 12, 'C': 13, 'D': 14, 'E': 15, 'F': 16, 'G': 17, 'H': 18, 'I': 19,
    'J': 20, 'K': 21, 'L': 23, 'M': 24, 'N': 25, 'O': 26, 'P': 27, 'Q': 28, 'R': 29,
    'S': 30, 'T': 31, 'U': 32, 'V': 34, 'W': 35, 'X': 36, 'Y': 37, 'Z': 38
};

const CONTENEDOR_DIGITO_MAP = {
    'A': 10, 'B': 12, 'C': 13, 'D': 14, 'E': 15, 'F': 16, 'G': 17, 'H': 18, 'I': 19, 'J': 20,
    'K': 21, 'L': 23, 'M': 24, 'N': 25, 'O' : 26, 'P': 27, 'Q': 28, 'R': 29, 'S': 30, 'T': 31,
    'U': 32, 'V': 34, 'W': 35, 'X': 36, 'Y': 37, 'Z': 38,
    '0': 0, '1': 1, '2': 2, '3': 3, '4': 4, '5': 5, '6': 6, '7': 7, '8': 8, '9': 9
};

const ERRORES_LEG_REGEX = /error|fail|failed|failure|exception|invalid|unauthorized|forbidden|not found|rejected|denied|timeout|err|undefined|null|incorrect|missing|required/i;

// Función para BLOQUEAR
function bloquearBoton(idBoton) {
    const btn = document.getElementById(idBoton);
    if (btn) {
        btn.disabled = true;
        // Opcional: Cambiar el cursor para indicar que no se puede clicar
        btn.style.cursor = 'not-allowed'; 
    }
}

// Función para DESBLOQUEAR
function desbloquearBoton(idBoton) {
    const btn = document.getElementById(idBoton);
    if (btn) {
        btn.disabled = false;
        btn.style.cursor = 'pointer'; // Volver al cursor normal
    }
}

function detectaerrores(respuestaJson) {
  // NUEVA CONDICIÓN: Verifica la ruta correcta del error en tu JSON
  // Se comprueba cada nivel para evitar errores si la estructura cambia.
  if (respuestaJson &&
      respuestaJson.respuesta &&
      respuestaJson.respuesta.errores &&
      respuestaJson.respuesta.errores.error &&
      respuestaJson.respuesta.errores.error.glosaError) {
    return respuestaJson.respuesta.errores.error.glosaError;
  }

  // --- Tus condiciones originales ---
  if (respuestaJson && respuestaJson.respuesta && respuestaJson.respuesta.glosa) {
    return respuestaJson.respuesta.glosa;
  }

  if (respuestaJson && respuestaJson.respuesta && respuestaJson.respuesta.head && respuestaJson.respuesta.head.title) {
    return respuestaJson.respuesta.head.title;
  }
  
  // Modificación sugerida: Es mejor comprobar si cd_error es diferente de 0.
  if (respuestaJson && respuestaJson.cd_error != 0) {
    return respuestaJson.txt_error;
  }

  return "ok";
}

function detectaerroresLEG(input) {
    console.log("en detecto errores leg");
    // Si el input es un string, intentamos parsearlo como JSON
    let objeto;
    if (typeof input === 'string') {
        try {
            objeto = JSON.parse(input);
        } catch (e) {
            // Si no es JSON válido, lo tratamos como string plano
            objeto = { message: input };
        }
    } else if (typeof input === 'object' && input !== null) {
        // Si ya es un objeto, lo usamos directamente
        objeto = input;
    } else {
        // Tipo no soportado
        return false;
    }

    // Convertimos el objeto a string para buscar coincidencias usando la expresión regular optimizada
    const textoBusqueda = JSON.stringify(objeto);

    // Buscamos alguna palabra de error
    return ERRORES_LEG_REGEX.test(textoBusqueda);
}

function callAjax(parametros, archivo) {
    const datos = new FormData();
    if (parametros.length > 0) {
        datos.append(parametros[0], "ok");
    }
    for (let i = 1; i < parametros.length; i += 2) {
        datos.append(parametros[i], parametros[i + 1]);
    }
   
    let inf = "SN";

    $.ajax({
        async: false,
        url: archivo,
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (respuesta) {
            inf = respuesta;
        },
        error: function(xhr) {
            console.error("AJAX Error Response:", xhr.responseText);
        }
    });

    return inf;
}

function callAjaxSelectID(parametros, archivo) {
    const datos = new FormData();
    if (parametros.length > 0) {
        datos.append(parametros[0], "ok");
    }
    for (let i = 1; i < parametros.length; i += 2) {
        datos.append(parametros[i], parametros[i + 1]);
    }

    let inf = "SN";

    $.ajax({
        async: false,
        url: archivo,
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        success: function (respuesta) {
            inf = respuesta;
        },
    });

    return inf;
}

function callAjaxSelect(parametros, archivo) {
    const datos = new FormData();
    datos.append(parametros, "ok");

    let inf = "SN";

    $.ajax({
        async: false,
        url: archivo,
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        success: function (respuesta) {
            inf = respuesta;
        },
    });

    return inf;
}

function registrolocal(reg, apireg) {
    localStorage.setItem("registro", reg);
    localStorage.setItem("api", apireg);
}

function obtReg() {
    return localStorage.getItem("registro");
}

function obtApi() {
    return localStorage.getItem("api");
}

function validar_select(texto, nombre, nCampo) {
    const $el = $("#" + nCampo);
    $el.removeClass("is-valid is-invalid").addClass("is-valid");

    let respuesta = "";
    if (texto == 0) {
        respuesta = "- Debe seleccionar " + nombre + ".<br>";
        $el.addClass("is-invalid");
    }
    return respuesta;
}

function validar_numero(texto, nombre, nCampo) {
    const $el = $("#" + nCampo);
    $el.removeClass("is-valid is-invalid").addClass("is-valid");

    const trimmed = (texto !== undefined && texto !== null) ? String(texto).trim() : "";
    let respuesta = "";

    if (isNaN(trimmed)) {
        respuesta = "- Debe ingresar solo numero en " + nombre + ".<br>";
        $el.addClass("is-invalid");
    }

    if (trimmed === "") {
        respuesta = "- Debe ingresar solo numero en " + nombre + ".<br>";
        $el.addClass("is-invalid");
    } else {
        respuesta = "";
    }
    return respuesta;
}

function validar_numeromayorcero(texto, nombre, nCampo) {
    const $el = $("#" + nCampo);
    $el.removeClass("is-valid is-invalid").addClass("is-valid");

    const trimmed = (texto !== undefined && texto !== null) ? String(texto).trim() : "";
    let respuesta = "";

    if (isNaN(trimmed)) {
        respuesta = "- Debe ingresar solo numero en " + nombre + ".<br>";
        $el.addClass("is-invalid");
    }

    if (trimmed === "0") {
        respuesta = "- Debe ingresar solo numero en " + nombre + ".<br>";
        $el.addClass("is-invalid");
    } else {
        respuesta = "";
    }
    return respuesta;
}

function validar_espacio(texto, nombre, nCampo) {
    const $el = $("#" + nCampo);
    $el.removeClass("is-valid is-invalid").addClass("is-valid");

    const textoStr = (texto !== undefined && texto !== null) ? String(texto) : "";
    let respuesta = "";

    if (textoStr.trim() === "") {
        respuesta = "- Debe ingresar " + nombre + ".<br>";
        $el.addClass("is-invalid");
    }

    return respuesta;
}

/**
 * Valida un número de contenedor marítimo según estándar internacional ISO 6346.
 * El cálculo se basa en módulo 11 tomando los valores de letras y números
 * con pesos exponenciales base 2.
 * 
 * @param {string} texto - Número de contenedor (ej: HLXU1234567)
 * @param {string} nombre - Nombre del campo a reportar
 * @param {string} nCampo - ID del input DOM
 */
function validar_contenedor(texto, nombre, nCampo) {
    const $el = $("#" + nCampo);
    $el.removeClass("is-valid is-invalid").addClass("is-valid");

    const num = texto ? texto.toUpperCase().replace(/[\s-]/g, '') : "";

    // Si está vacío, permitimos pasar o marcamos inválido, según requerimiento.
    // Usualmente si se exige validar contenedor y está en uso, no debería estar vacío
    if (num === "" || num === "S/I") {
        return ""; // Lo dejamos pasar si es devuelto así, y que valide_espacio atrape si es requerido
    }

    if (!CONTENEDOR_REGEX.test(num)) {
        $el.removeClass("is-valid").addClass("is-invalid");
        return "- El formato del " + nombre + " no es válido (Debe ser formato 4 letras seguidas de 7 números, ej: HLXU1234567).<br>";
    }

    let sum = 0;
    for (let i = 0; i < 10; i++) {
        const char = num.charAt(i);
        const val = i < 4 ? CONTENEDOR_CHAR_MAP[char] : parseInt(char, 10);
        sum += val * (1 << i);
    }

    const checkDigit = (sum % 11) % 10;
    const givenCheckDigit = parseInt(num.charAt(10), 10);

    if (checkDigit !== givenCheckDigit) {
        $el.removeClass("is-valid").addClass("is-invalid");
        return "- Dígito verificador del " + nombre + " inválido según norma ISO 6346.<br>";
    }

    return "";
}

function validar_errorsinact(texto, nombre, nCampo) {
    const $el = $("#" + nCampo);
    $el.addClass("is-invalid");

    $("#tituloID3").html(texto);
    $("#mnsID3").html(nombre);
    $("#modalUnicoSincierre").modal("show");

    return "error";
}

function validar_rut(rut, nombre, nCampo) {
    const $el = $("#" + nCampo);
    $el.removeClass("is-valid is-invalid");

    let respuesta = "";
    if (!rut) {
        $el.addClass("is-invalid");
        return "4";
    }

    const arrRut = rut.split("-");
    let rutSolo = parseInt(arrRut[0], 10);
    const verif = arrRut[1];
    
    if (isNaN(rutSolo) || !verif) {
        $el.addClass("is-invalid");
        return "4";
    }

    let suma = 0;
    let continuar = true;
    for (let i = 2; continuar; i++) {
        suma += (rutSolo % 10) * i;
        rutSolo = Math.floor(rutSolo / 10);
        i = i === 7 ? 1 : i;
        continuar = rutSolo !== 0;
    }
    const resto = suma % 11;
    const dv = 11 - resto;
    if (dv === 10) {
        if (verif.toUpperCase() === "K") respuesta = "1";
    } else if (dv === 11 && verif == 0) {
        respuesta = "2";
    } else if (dv == verif) {
        respuesta = "3";
    } else {
        respuesta = "4";
    }

    if (respuesta === "1") {
        $el.addClass("is-valid");
        respuesta = "";
    } else {
        $el.addClass("is-invalid");
    }

    return respuesta;
}

function ingresoOK() {
    // alert(" ingreso ok");
}

/**
 * Función para manejar la eliminación de un registro.
 * @param {string} titulo - Título del modal.
 * @param {string} mns - Mensaje de confirmación.
 * @param {string} carga - Función a ejecutar tras la eliminación.
 * @param {number} id - ID del elemento a eliminar.
 */
function modalEliminar(titulo, mns, carga, id) {
    $("#tituloIDEli").html(titulo);
    $("#mnsIDEli").html(mns);
    $("#eliid").val(id);
    $("#elicarga").val(carga);
    $("#modalEliminar").modal("show");
}

function eliOK() {
    $("#modalEliminar").modal("hide");
    const auxid = $("#eliid").val();
    const auxcarga = $("#elicarga").val();

    if (typeof window[auxcarga] === "function") {
        window[auxcarga](auxid);
    } else {
        const ejecutar = auxcarga + "(" + auxid + ")";
        eval(ejecutar);
    }
}

function mnsValidacionCampos(titulo, mns, redireccion) {
    $("#tituloIDE").html(titulo);
    $("#mnsIDE").html(mns);
    $("#modalError").modal("show");
}

function mnsActOk(titulo, mns, redireccion) {
    $("#tituloID2").html(titulo);
    $("#mnsID2").html(mns);
    $("#modalUnico2").modal("show");
}

function mnsActOkDus(titulo, mns, redireccion) {
     $("#tituloID2").html(titulo);
     $("#mnsID2").html(mns);
     $("#modalUnico2").modal("show");
}

function mnsActOk2(titulo, mns, redireccion) {
    alert(titulo + "-" + mns);
    $("#tituloID2").html(titulo);
    $("#mnsID2").html(mns);
    $("#modalUnico22").modal("show");
}
function mnsNuevoRegistro(titulo, mns, redireccion) {
    $("#tituloID").html(titulo);
    $("#mnsID").html(mns);
    $("#modalUnico").modal("show");
}

function mnsNuevoRegistroURL(titulo, mns, redireccion) {
    $("#tituloID").html(titulo);
    $("#mnsID").html(mns);
    $("#modalUnico").modal("show");
    $("#urlfinal").val(redireccion);
    return "ok";
}
function actVentupd() {
    const red = $("#urlfinal").val();
    window.location = red;
}

function validar_correo(texto, nombre, nCampo) {
    const $el = $("#" + nCampo);
    $el.removeClass("is-valid is-invalid").addClass("is-valid");

    let respuesta = "";
    if (CORREO_REGEX.test(texto)) {
        respuesta = "";
    } else {
        respuesta = "La direccion de email es incorrecta!.";
        $el.addClass("is-invalid");
    }

    return respuesta;
}

function validarLongitud(cadena, inicio, longitud, nCampo) {
    const cantidad = cadena ? cadena.length : 0;
    const $el = $("#" + nCampo);
    $el.removeClass("is-invalid");

    let respuesta = "";
    console.log(cantidad + "-" + inicio + "-" + longitud);

    if (cantidad >= inicio && cantidad <= longitud) {
        respuesta = "ok";
    } else {
        respuesta = "- Largo incorrecto  " + nCampo + ".<br>";
        console.log("no");
        $el.addClass("is-invalid");
    }

    return respuesta;
}

/*************************************************************/
/* INICIO FUNCIONES DE VALIDACIÓN GLOBAL (DUS Y CONTENEDOR) */
/*************************************************************/

/**
 * Valida un DUS bajo el algoritmo Módulo 11 (estilo RUT chileno)
 * El guion es opcional.
 */
function validarDigitoDUS(dus) {
    if (!dus) return false;
    const cleanDus = dus.toString().replace(DUS_CLEAN_REGEX, '');
    if (cleanDus.length < 2) return false;

    let numero, dv;
    const hyphenIndex = cleanDus.indexOf('-');
    if (hyphenIndex !== -1) {
        const partes = cleanDus.split('-');
        numero = partes[0];
        dv = partes[1].toUpperCase();
    } else {
        dv = cleanDus.slice(-1).toUpperCase();
        numero = cleanDus.slice(0, -1);
    }

    if (!numero || dv === "") return false;

    let suma = 0;
    let factor = 2;
    for (let i = numero.length - 1; i >= 0; i--) {
        suma += (+numero[i]) * factor;
        factor = factor === 7 ? 2 : factor + 1;
    }

    const res = 11 - (suma % 11);
    const dvEsperado = (res === 11) ? "0" : ((res === 10) ? "K" : res.toString());

    return dv === dvEsperado;
}

/**
 * Valida un contenedor bajo la norma internacional ISO 6346
 */
function validarDigitoContenedor(contenedor) {
    if (!contenedor) return false;
    const cleanContenedor = contenedor.toString().replace(CONTENEDOR_DIGITO_CLEAN_REGEX, '').toUpperCase();
    if (cleanContenedor.length !== 11) return false;

    let suma = 0;
    for (let i = 0; i < 10; i++) {
        const char = cleanContenedor[i];
        const val = CONTENEDOR_DIGITO_MAP[char];
        if (val === undefined) return false;
        suma += val * (1 << i);
    }

    let checksum = suma % 11;
    if (checksum === 10) checksum = 0;

    return checksum === parseInt(cleanContenedor[10], 10);
}
 
/**
 * Wrapper de UI para validar DUS. Agrega clases CSS y retorna mensaje de error.
 */
function validar_dus_gui(dus, nombre, nCampo) {
    const $el = $("#" + nCampo);
    $el.removeClass("is-valid is-invalid").addClass("is-valid");

    if (!dus || dus === "" || dus === "S/I") return "";

    if (!validarDigitoDUS(dus)) {
        $el.removeClass("is-valid").addClass("is-invalid");
        return "- El DUS ingresado no es válido. Por favor, verifíquelo.<br>";
    }
    return "";
}

/**
 * Wrapper de UI para validar Contenedor. Agrega clases CSS y retorna mensaje de error.
 */
function validar_contenedor_gui(contenedor, nombre, nCampo) {
    const $el = $("#" + nCampo);
    
    // REQUERIMIENTO: Si el tipo de carga (tipocarga) existe en el DOM y NO es '2' (Contenedor), 
    // omitimos la validación por completo (ej: Cámara, Pallet).
    if ($("#tipocarga").length > 0 && $("#tipocarga").val() != '2') {
        $el.removeClass("is-invalid").addClass("is-valid");
        return "";
    }

    $el.removeClass("is-valid is-invalid").addClass("is-valid");

    if (!contenedor || contenedor === "" || contenedor === "S/I") return "";

    const clean = contenedor.toString().toUpperCase().replace(CONTENEDOR_CLEAN_REGEX, '');
    
    if (clean.length > 0 && clean.length < 11) {
        $el.removeClass("is-valid").addClass("is-invalid");
        return "- El número de contenedor está incompleto (debe tener 11 caracteres).<br>";
    }

    if (!validarDigitoContenedor(contenedor)) {
        $el.removeClass("is-valid").addClass("is-invalid");
        return "- El número de contenedor no es válido (error en el dígito de control). Revise las siglas y números.<br>";
    }
    return "";
}

/*************************************************************/
/* UTILIDADES DE PERMISOS Y BOTONES DE ACCIÓN               */
/*************************************************************/

/**
 * Construye el HTML de los botones de acción para una fila de tabla
 * según los permisos del rol activo (definidos por detacceso.php en la vista).
 *
 * Las variables auxPermLeer y auxPermActualizar deben estar definidas
 * en la vista PHP correspondiente (expuestas como variables JS desde $_SESSION).
 *
 * @param {number} id             - ID del registro
 * @param {string} fnVer          - Nombre de la función JS para "Ver" (ej: "btnVerOrdenTrabajo")
 * @param {string} fnEditar       - Nombre de la función JS para "Editar" (ej: "btnActOrdenTrabajo")
 * @param {string} fnEliminar     - Nombre de la función JS para "Eliminar" o null para ocultar
 * @returns {string} HTML con los botones correspondientes al permiso
 */
function construirAcciones(id, fnVer, fnEditar, fnEliminar = null) {
    let html = "";

    if (typeof auxPermLeer !== "undefined" && auxPermLeer == 1 && fnVer) {
        html += `<button class="btn btn-outline-success btn-xs" type="button" onclick="${fnVer}(${id})">VER</button>`;
    }

    if (typeof auxPermActualizar !== "undefined" && auxPermActualizar == 1 && fnEditar) {
        html += `<button class="btn btn-blue btn-xs ms-1" type="button" onclick="${fnEditar}(${id})">EDITAR</button>`;
    }

    if (typeof auxPermBorrar !== "undefined" && auxPermBorrar == 1 && fnEliminar) {
        html += `<button class="btn btn-danger btn-xs ms-1" type="button" onclick="${fnEliminar}(${id})">ELIMINAR</button>`;
    }

    return html;
}

/*************************************************************/
/* FIN FUNCIONES */
/*************************************************************/

/**
 * Función simple para testear el envío de correos de anulación (estilo pruebacorreo).
 */
function testAvisoAnulacion(id) {
    const rapi = $("#rapi").val();
    $.ajax({
        url: rapi + "/testanulacion/" + id,
        type: "GET",
        success: function(respuesta) {
            if (respuesta == "SI") {
                alert("Email de prueba enviado exitosamente a mpereira@mih.cl");
            } else {
                alert("No se pudo enviar: " + respuesta);
            }
        },
        error: function(xhr) {
            alert("Error en la conexión: " + xhr.status);
        }
    });
}

/**
 * Muestra un modal de confirmación SweetAlert reutilizable.
 * @param {Object} opciones - Configuración del SweetAlert (title, text, confirmButtonText, icon, etc.)
 * @param {Function} callback - Función a ejecutar si el usuario confirma la acción
 */
function confirmarAccion(opciones, callback) {
    Swal.fire({
        title: opciones.title || "¿Está seguro?",
        text: opciones.text || "Esta acción no se puede deshacer.",
        icon: opciones.icon || "warning",
        showCancelButton: true,
        confirmButtonColor: opciones.confirmButtonColor || "#3085d6",
        cancelButtonColor: opciones.cancelButtonColor || "#d33",
        confirmButtonText: opciones.confirmButtonText || "Sí, continuar",
        cancelButtonText: opciones.cancelButtonText || "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            if (typeof callback === "function") {
                callback();
            }
        }
    });
}

/**
 * Muestra una alerta temporal de notificación (desaparece sola).
 * Ideal para mensajes de éxito seguidos de una redirección.
 * @param {Object} opciones - Configuración (title, text, icon, timer)
 * @param {Function} callback - Función a ejecutar al cerrarse la alerta
 */
function alertaNotificacion(opciones, callback) {
    Swal.fire({
        icon: opciones.icon || 'success',
        title: opciones.title || '',
        text: opciones.text || '',
        timer: opciones.timer || 2000,
        showConfirmButton: false
    }).then(() => {
        if (typeof callback === "function") {
            callback();
        }
    });
}

/**
 * Auto-guardado de formulario local (sessionStorage)
 * Útil para mantener temporalmente los datos ingresados ante recargas accidentales.
 * @param {string} selector Contenedor principal o formulario
 * @param {string} storageKey Llave única para sessionStorage
 */
function habilitarAutoGuardadoLocal(selector, storageKey) {
    const $container = $(selector);
    if ($container.length === 0) return;

    // Restaurar datos guardados al cargar
    const savedData = sessionStorage.getItem(storageKey);
    if (savedData) {
        try {
            const data = JSON.parse(savedData);
            $.each(data, function(name, val) {
                // Seleccionar por name o id
                let $el = $container.find('[name="' + name + '"]');
                if ($el.length === 0) {
                    $el = $container.find('#' + name);
                }
                
                if ($el.length > 0) {
                    // No sobreescribir si ya tiene valor precargado del backend, a menos que el autoguardado tenga precedencia.
                    // Para evitar conflictos con select2 o disabled, verificamos
                    if ($el.is(':checkbox, :radio')) {
                        $el.filter('[value="' + val + '"]').prop('checked', true);
                    } else if (!$el.prop('disabled')) {
                        $el.val(val).trigger('change.select2'); // por si usa select2
                    }
                }
            });
        } catch (e) {
            console.warn("Error restaurando autoguardado local", e);
        }
    }

    // Escuchar cambios y guardar en memoria
    $container.on('change input', 'input:not([type="hidden"]), select, textarea', function() {
        const formData = {};
        $container.find('input:not([type="hidden"]), select, textarea').each(function() {
            const name = $(this).attr('name') || $(this).attr('id');
            if (name && !$(this).prop('disabled')) {
                if ($(this).is(':checkbox, :radio')) {
                    if ($(this).is(':checked')) formData[name] = $(this).val();
                } else {
                    formData[name] = $(this).val();
                }
            }
        });
        sessionStorage.setItem(storageKey, JSON.stringify(formData));
    });
}

function limpiarAutoGuardadoLocal(storageKey) {
    sessionStorage.removeItem(storageKey);
}

/**
 * @type {Object} Logger envuelto para administradores (Rol 1).
 * Disponible globalmente para todos los módulos V2.
 */
window.logger = {
    info: (...args) => { if (window.USER_ROLE === "1") console.log(...args); },
    error: (...args) => { if (window.USER_ROLE === "1") console.error(...args); },
    warn: (...args) => { if (window.USER_ROLE === "1") console.warn(...args); }
};
