// Definición de variables globales para el control de permisos
let permisoEliminarMenu = "1"; // Permiso para el botón de eliminar
let permisoActualizarMenu = "1"; // Permiso para el botón de actualizar
let permisoVerMenu = "1"; // Permiso para el botón de ver

/**
 * Función principal para cargar los menús desde el servidor y mostrarlos en la tabla.
 */
function cargarTablaDeMenus() {
    let tablaMenus = initDataTable("#tablaDetalle");

    try {
        // Definir la matriz de parámetros para la solicitud AJAX
        const parametrosSolicitud = ["obtMenus"];

        // Realizar la llamada AJAX para obtener los menús
        const respuesta = callAjax(
            parametrosSolicitud,
            "app/ajax/menu.ajax.php"
        );

        // Validar la respuesta de la llamada AJAX
        if (!respuesta || typeof respuesta !== "object") {
            throw new Error("Respuesta no válida o datos no encontrados.");
        }

        // Limpiar la tabla antes de llenarla
        tablaMenus.clear().draw();

        // Procesar y llenar la tabla con los menús recibidos
        Object.keys(respuesta).forEach((clave) => {
            const menu = respuesta[clave];
            agregarFilaEnTablaDeMenus(
                tablaMenus,
                menu,
                permisoEliminarMenu,
                permisoActualizarMenu,
                permisoVerMenu
            );
        });

        // Actualizar los íconos de Feather
        feather.replace();
    } catch (error) {
        console.error("Error al cargar los menús: ", error);
        mostrarMensajeError("Error al cargar los menús. Intenta nuevamente.");
    }
}

/**
 * Función para agregar una fila en la tabla de menús.
 *
 * @param {object} tablaMenus - Instancia de la tabla DataTable.
 * @param {object} menu - Objeto con los datos del menú.
 * @param {string} permisoEliminarMenu - Permiso para el botón de eliminar.
 * @param {string} permisoActualizarMenu - Permiso para el botón de actualizar.
 * @param {string} permisoVerMenu - Permiso para el botón de ver.
 */
function agregarFilaEnTablaDeMenus(
    tablaMenus,
    menu,
    permisoEliminarMenu,
    permisoActualizarMenu,
    permisoVerMenu
) {
    try {
        const estadoMenu = obtenerEstadoMenuComoHTML(menu.estado);

        // Generar los botones de acción según permisos
        const botonEliminar = crearBotonDeAccion(
            permisoEliminarMenu,
            "trash-2",
            "eliminarMenu",
            menu.id
        );
        const botonVer = crearBotonDeAccion(
            permisoVerMenu,
            "eye",
            "verMenu",
            menu.id
        );
        const botonActualizar = crearBotonDeAccion(
            permisoActualizarMenu,
            "edit",
            "actualizarMenu",
            menu.id
        );

        // Agregar la fila a la tabla con los datos correspondientes
        tablaMenus.row
            .add([
                menu.id,
                menu.nombre,
                menu.nombrepadre || "-", // Si no hay nombre padre, se muestra un guion
                menu.orden || "-", // Si no hay orden, se muestra un guion
                estadoMenu,
                menu.fechamodificacion || "-",
                botonVer + botonActualizar + botonEliminar,
            ])
            .draw(false);
    } catch (error) {
        console.error("Error al agregar la fila del menú: ", error);
        mostrarMensajeError("Error al agregar una fila en la tabla de menús.");
    }
}

/**
 * Función para obtener el estado del menú y devolverlo con formato HTML.
 *
 * @param {string} estado - Estado del menú ("1" o "0").
 * @returns {string} - Código HTML para el estado del menú.
 */
function obtenerEstadoMenuComoHTML(estado) {
    return estado == "1"
        ? "<span class='badge bg-success'>Activo</span>"
        : "<span class='badge bg-danger'>Inactivo</span>";
}

/**
 * Función auxiliar para crear los botones de acción basados en permisos.
 *
 * @param {string} permiso - Permiso para habilitar o no el botón.
 * @param {string} icono - Nombre del ícono a usar de Feather.
 * @param {string} funcion - Nombre de la función a llamar en el botón.
 * @param {string} id - ID del elemento para pasar a la función.
 * @returns {string} - Cadena HTML del botón.
 */
function crearBotonDeAccion(permiso, icono, funcion, id) {
    try {
        return permiso == "1"
            ? `<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="${funcion}(${id})">
                <i data-feather="${icono}"></i>
              </button>`
            : "-";
    } catch (error) {
        console.error("Error al crear el botón de acción: ", error);
        return "-";
    }
}

/**
 * Función para redirigir a la página de creación de un nuevo menú.
 * Redirige a la URL de creación.
 *
 * @returns {void}
 */
function crearMenu() {
    try {
        console.log("Redirigiendo a la vista de creación de un nuevo menú.");
        window.location = "menu-create"; // Redirigir a la URL de creación de menú
    } catch (error) {
        console.error(
            "Error al redirigir a la vista de creación del menú: ",
            error
        );
        mostrarMensajeError(
            "No se pudo redirigir a la vista de creación del menú."
        );
    }
}

/**
 * Función para redirigir a la vista de detalles del menú.
 * Redirige a la URL de la vista de lectura.
 *
 * @param {number} idMenu - ID del menú que se va a ver.
 */
function verMenu(idMenu) {
    try {
        console.log(
            `Redirigir a la vista de detalles del menú con ID: ${idMenu}`
        );
        // Redirigir a la URL correspondiente para ver detalles del menú
        window.location = "menu-read-" + idMenu;
    } catch (error) {
        console.error("Error al redirigir a la vista del menú: ", error);
        mostrarMensajeError("No se pudo redirigir a la vista del menú.");
    }
}

/**
 * Función para redirigir a la vista de actualización del menú.
 * Redirige a la URL de edición.
 *
 * @param {number} idMenu - ID del menú que se va a editar.
 */
function actualizarMenu(idMenu) {
    try {
        console.log(
            `Redirigir a la vista de actualización del menú con ID: ${idMenu}`
        );
        // Redirigir a la URL correspondiente para actualizar el menú
        window.location = "menu-update-" + idMenu;
    } catch (error) {
        console.error(
            "Error al redirigir a la vista de actualización del menú: ",
            error
        );
        mostrarMensajeError(
            "No se pudo redirigir a la vista de actualización del menú."
        );
    }
}

/**
 * Función para eliminar un menú.
 * Solicita confirmación, elimina el menú y muestra el estado.
 *
 * @param {number} idMenu - ID del menú que se va a eliminar.
 */
function eliminarMenu(idMenu) {
    try {
        // Confirmación antes de proceder con la eliminación
        if (
            confirm(
                `¿Estás seguro de que deseas eliminar el menú con ID: ${idMenu}? Esta acción no se puede deshacer.`
            )
        ) {
            console.log(`Procediendo a eliminar el menú con ID: ${idMenu}`);

            // Matriz de datos para la solicitud de eliminación
            const datos = ["eliminarMenu", "id", idMenu];
            const respuesta = callAjax(datos, "app/ajax/menu.ajax.php");

            // Validar la respuesta de la API
            if (respuesta && respuesta.status === "200") {
                mostrarMensajeExito("El menú ha sido eliminado exitosamente.");
                window.location.reload(); // Recargar la página actual para reflejar la eliminación
            } else {
                console.error("Error en la eliminación del menú: ", respuesta);
                mostrarMensajeError(
                    "Error al eliminar el menú: " +
                        (respuesta.message || "Error no especificado.")
                );
            }
        } else {
            console.log("Eliminación cancelada por el usuario.");
        }
    } catch (error) {
        console.error("Error al eliminar el menú: ", error);
        mostrarMensajeError("Error al eliminar el menú. Intenta nuevamente.");
    }
}

/**
 * Función para almacenar un nuevo menú utilizando Ajax.
 */
function storeMenu() {
    const nombre = $("#nuevoNombre").val();
    const padre = $("#nuevoPadre").val();
    const icono = $("#nuevoIcono").val();
    const titulo = $("#nuevoTitulo").val() || null;

    if (!nombre || !padre || padre === "0" || !icono) {
        mostrarMensajeError(
            "Por favor, completa todos los campos obligatorios (nombre, padre, icono)."
        );
        return;
    }

    const datos = [
        "nuevoMenu",
        "nombre",
        nombre,
        "padre",
        padre,
        "icono",
        icono,
    ];

    if (titulo && titulo.trim() !== "") {
        datos.push("titulo", titulo);
    }

    console.log("Datos enviados al backend:", datos);

    try {
        const respuesta = callAjax(datos, "app/ajax/menu.ajax.php");
        console.log("Respuesta de la API:", respuesta);

        // Validar si la API indica que el menú fue creado correctamente
        if (
            respuesta &&
            respuesta.status === 200 &&
            respuesta.message.includes("creado exitosamente")
        ) {
            mostrarMensajeExito("El menú ha sido creado exitosamente.");
            window.location = "menu";
        } else {
            console.error("Error en la creación del menú: ", respuesta);
            mostrarMensajeError(
                "Error al crear el menú: " +
                    (respuesta.message || "Error no especificado.")
            );
        }
    } catch (error) {
        console.error("Error al crear el menú: ", error);
        mostrarMensajeError("Error al crear el menú. Intenta nuevamente.");
    }
}

/**
 * Función para cargar los datos del menú y mostrarlos en el formulario de edición.
 */
function editMenu() {
    // Obtener el ID del menú desde el campo oculto en el HTML
    const id = $("#indice").val();

    // Matriz de parámetros para la solicitud Ajax
    const matriz = ["obtMenu", "id", id];

    try {
        // Llamada Ajax para obtener los datos del menú
        const respuesta = callAjax(matriz, "app/ajax/menu.ajax.php");

        // Validar la respuesta antes de utilizarla
        if (!respuesta || typeof respuesta !== "object" || !respuesta.detalle) {
            throw new Error(
                "Error: Respuesta no válida. Datos no encontrados."
            );
        }

        // Asignar los datos a los campos correspondientes en el formulario
        $("#modNombre").val(respuesta["detalle"][0].nombre);
        $("#modPadre").val(respuesta["detalle"][0].padre);
        $("#modIcono").val(respuesta["detalle"][0].icono);
        $("#modTitulo").val(respuesta["detalle"][0].titulo);
        $("#modOrden").val(respuesta["detalle"][0].orden);

        // Manejo visual para mostrar/ocultar campos según la opción de "Padre"
        if (respuesta["detalle"][0].padre === "1") {
            $("#dspTitulo").show();
        } else {
            $("#dspTitulo").hide();
        }
    } catch (error) {
        console.error("Error al cargar los datos del menú: ", error);
        mostrarMensajeError(
            "Error al cargar los datos del menú. Intenta nuevamente."
        );
    }
}

/**
 * Función para actualizar un menú existente.
 */
function updateMenu() {
    const id = $("#indice").val(); // ID correcto del menú a actualizar
    const nombre = $("#modNombre").val();
    const padre = $("#modPadre").val();
    const icono = $("#modIcono").val();
    const titulo = $("#modTitulo").val() || null; // Valor opcional
    const orden = $("#modOrden").val();
    const estado = "1"; // Definir un estado por defecto para la actualización

    // Validación de campos obligatorios
    if (!id || !nombre || !padre || padre === "0" || !icono || !orden) {
        mostrarMensajeError(
            "Por favor, completa todos los campos obligatorios (nombre, padre, icono, orden)."
        );
        return;
    }

    // Construir el objeto de datos para enviar
    const datos = {
        actMenu: "ok",
        id: id,
        nombre: nombre,
        padre: padre,
        icono: icono,
        estado: estado,
        orden: orden,
    };

    // Agregar `titulo` solo si tiene un valor (no agregar `null` o vacío)
    if (titulo && titulo.trim() !== "") {
        datos.titulo = titulo;
    }

    console.log("Datos enviados al backend para actualización:", datos);

    try {
        // Llamada Ajax para actualizar el menú
        const respuesta = callAjax(datos, "app/ajax/menu.ajax.php");
        console.log("Respuesta de la API:", respuesta);

        // Validar si la API indica que el menú fue actualizado correctamente
        if (respuesta && respuesta.status === 200) {
            mostrarMensajeExito("El menú ha sido actualizado exitosamente.");
            window.location = "menu"; // Redirigir a la lista de menús
        } else {
            console.error("Error en la actualización del menú: ", respuesta);
            mostrarMensajeError(
                "Error al actualizar el menú: " +
                    (respuesta.message || "Error no especificado.")
            );
        }
    } catch (error) {
        console.error("Error al actualizar el menú: ", error);
        mostrarMensajeError("Error al actualizar el menú. Intenta nuevamente.");
    }
}

/**
 * Validar la selección del campo "Padre" y mostrar/ocultar el campo "Título".
 */
function validarPadre() {
    let nuevoPadre = $("#nuevoPadre").val();

    // Si el valor de "Padre" es "1", muestra el campo "Título"
    if (nuevoPadre == "1") {
        $("#dspTitulo").show();
    } else {
        $("#dspTitulo").hide();
    }
}

/**
 * Muestra un mensaje de éxito en la interfaz.
 *
 * @param {string} mensaje - Mensaje de éxito a mostrar.
 */
function mostrarMensajeExito(mensaje) {
    // Asegurarse de que SweetAlert esté definido antes de usarlo
    if (typeof swal === "undefined") {
        console.log(mensaje);
        alert(mensaje); // Fallback a alert si SweetAlert no está disponible
    } else {
        swal({
            title: "Éxito",
            text: mensaje,
            type: "success",
            confirmButtonText: "Cerrar",
        }).then(() => {
            // Redireccionar a la página principal de menús después de la actualización
            window.location = "menu";
        });
    }
}

/**
 * Función para mostrar mensajes de error en la interfaz.
 *
 * @param {string} mensaje - Mensaje de error a mostrar.
 */
function mostrarMensajeError(mensaje) {
    if (typeof swal === "undefined") {
        alert(mensaje); // Fallback a alert si SweetAlert no está disponible
    } else {
        swal({
            title: "Error",
            text: mensaje,
            type: "error",
            confirmButtonText: "Cerrar",
        });
    }
}
