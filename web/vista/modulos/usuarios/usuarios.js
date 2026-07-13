/**
 * Alterna la visibilidad de los paneles de navegación de usuario.
 * Recupera la última opción del localStorage para mantener el estado.
 * @param {string|null} opc - Identificador de la opción de navegación a mostrar (1 al 5).
 */
function toggleNavPanelUser(opc) {
    const navs = ["#nav1", "#nav2", "#nav3", "#nav4", "#nav5"];
    const ps = ["#p1", "#p2", "#p3", "#p4", "#p5"];

    // Obtén la opción seleccionada desde el almacenamiento local (si existe).
    const storedOpc = localStorage.getItem("selectedOpc");

    // Si no se pasa una opción o no existe ninguna en localStorage, usa "1" por defecto.
    opc = opc || storedOpc || "1";

    // Si opc no es un valor numérico válido o está fuera de los límites, se asigna "1" por defecto.
    if (isNaN(opc) || parseInt(opc, 10) < 1 || parseInt(opc, 10) > navs.length) {
        opc = "1";
    }

    // JS-Batch-DOM: Iterar y aplicar visibilidad
    for (let i = 0; i < navs.length; i++) {
        const $nav = $(navs[i]);
        const $p = $(ps[i]);
        if ((i + 1).toString() === opc) {
            $nav.show();
            $p.addClass("active");
        } else {
            $nav.hide();
            $p.removeClass("active");
        }
    }

    // Guarda la opción seleccionada en el almacenamiento local
    localStorage.setItem("selectedOpc", opc);

    // Ajustar tablas DataTable en el panel activo
    ajustarTablasEnPanel(`#nav${opc}`);
}

// Llama a la función al cargar la página
document.addEventListener("DOMContentLoaded", () => {
    toggleNavPanelUser(null);
});

/**
 * Carga la lista de roles en el formulario de detalle de usuarios.
 */
function cargaDetUsuarios() {
    const loadingScreen = document.getElementById("loadingScreen");
    if (loadingScreen) loadingScreen.style.display = "block";

    const matriz = new Array(1);
    matriz[0] = "obtrolesselect";
    const respuesta = callAjaxSelect(matriz, "app/ajax/roles.ajax.php");
    $("#rol").html(respuesta);

    if (loadingScreen) loadingScreen.style.display = "none";
}

/**
 * Carga los datos de un usuario específico para su actualización,
 * incluyendo sus asignaciones de clientes y configuración de roles.
 */
function cargaUpdUsuarios() {
    const loadingScreen = document.getElementById("loadingScreen");
    if (loadingScreen) loadingScreen.style.display = "block";

    let matriz = new Array(1);
    matriz[0] = "obtrolesselect";
    let respuesta = callAjaxSelect(matriz, "app/ajax/roles.ajax.php");
    $("#rol").html(respuesta);

    const indice = $("#indice").val();

    matriz = new Array(1);
    matriz[0] = "obtUsuariosdet";
    matriz[1] = "id";
    matriz[2] = indice;

    respuesta = callAjax(matriz, "app/ajax/usuarios.ajax.php");

    if (respuesta && respuesta["detalle"] && respuesta["detalle"].length > 0) {
        const detalle = respuesta["detalle"][0];
        $("#tipo").val(detalle.tipo);
        $("#rol").val(detalle.rol);
        $("#usuario").val(detalle.usuario);
        $("#nombre").val(detalle.nombre);
        $("#fec1").html("Created At: " + detalle.fecha);
        $("#fec2").html("Updated At: " + detalle.fechamodificacion);

        if (detalle.estado == "1") $("#inlineRadio1").prop("checked", true);
        if (detalle.estado == "0") $("#inlineRadio2").prop("checked", true);
    }

    // Cargar lista de clientes en el select
    matriz = new Array(1);
    matriz[0] = "obtclientesselect";
    const clientesHtml = callAjaxSelect(matriz, "app/ajax/clientes.ajax.php");

    $("#selectClientesAsignar").html('<option value="">Seleccione un cliente...</option>' +
        '<option value="todos_los_clientes">--- Seleccionar Todos ---</option>' +
        clientesHtml);

    if ($.fn.select2) {
        $("#selectClientesAsignar").select2({ width: '100%' });
    }

    // Cargar asignaciones actuales
    const asignaciones = callAjax(["listar_clientes_usuario", "usuario_id", indice], "app/ajax/usuarioclientereporte.ajax.php");
    $("#tablaClientesAsignados tbody").empty();

    if (asignaciones && asignaciones.status === 200 && asignaciones.detalle) {
        const asignadosArray = Array.isArray(asignaciones.detalle) ? asignaciones.detalle : asignaciones.detalle.toString().split(',');
        asignadosArray.forEach(id => {
            if (id && id !== "") {
                const nombre = $(`#selectClientesAsignar option[value='${id}']`).text();
                if (nombre) {
                    agregarFilaTablaCliente(id, nombre);
                }
            }
        });
    }
    verificarTablaClientesVacia();

    if (loadingScreen) loadingScreen.style.display = "none";
}

/**
 * Evalúa y agrega un cliente (o todos) a la tabla de clientes asignados en memoria.
 */
function agregarClienteAsignar() {
    const select = $("#selectClientesAsignar");
    const val = select.val();

    if (!val || val === "0") {
        alert("Por favor, seleccione un cliente.");
        return;
    }

    if (val === "todos_los_clientes") {
        select.find("option").each(function () {
            const optionVal = $(this).val();
            const optionText = $(this).text();

            if (optionVal && optionVal !== "0" && optionVal !== "todos_los_clientes") {
                if ($(`#tr_cliente_${optionVal}`).length === 0) {
                    agregarFilaTablaCliente(optionVal, optionText);
                }
            }
        });

        select.val("").trigger("change");
        return;
    }

    const text = select.find("option:selected").text();

    if ($(`#tr_cliente_${val}`).length > 0) {
        alert("Este cliente ya ha sido asignado.");
        return;
    }

    agregarFilaTablaCliente(val, text);
    select.val("").trigger("change");
}

/**
 * Agrega visualmente una fila a la tabla de clientes asignados.
 * @param {string|number} id - ID del cliente
 * @param {string} nombre - Razón social o nombre del cliente
 */
function agregarFilaTablaCliente(id, nombre) {
    const tr = `
        <tr id="tr_cliente_${id}" class="fila-cliente-asignado" data-id="${id}">
            <td class="text-center align-middle">${id}</td>
            <td class="align-middle">${nombre}</td>
            <td class="text-center align-middle">
                <button type="button" class="btn btn-outline-danger btn-xs" onclick="removerClienteAsignar(this)">
                    <i data-feather="trash-2"></i> Eliminar
                </button>
            </td>
        </tr>
    `;
    $("#tablaClientesAsignados tbody").append(tr);
    verificarTablaClientesVacia();
    if (typeof feather !== 'undefined') feather.replace();
}

/**
 * Remueve visualmente un cliente de la tabla de asignados.
 * @param {HTMLElement} btn - Botón presionado para eliminar la fila.
 */
function removerClienteAsignar(btn) {
    $(btn).closest('tr').remove();
    verificarTablaClientesVacia();
}

/**
 * Verifica si la tabla de clientes asignados está vacía para mostrar u ocultar mensajes.
 */
function verificarTablaClientesVacia() {
    const $noClientes = $("#noClientesMensaje");
    const $tablaClientes = $("#tablaClientesAsignados");
    if ($("#tablaClientesAsignados tbody tr").length === 0) {
        $noClientes.show();
        $tablaClientes.hide();
    } else {
        $noClientes.hide();
        $tablaClientes.show();
    }
}

/**
 * Recopila y guarda mediante AJAX los clientes asignados al usuario actual.
 */
function guardarAsignacionClientes() {
    const loadingScreen = document.getElementById("loadingScreen");
    if (loadingScreen) loadingScreen.style.display = "block";

    const usuario_id = $("#indice").val();
    const clientes = [];
    
    $(".fila-cliente-asignado").each(function () {
        clientes.push($(this).data("id"));
    });

    const matriz = new Array(5);
    matriz[0] = "guardar_clientes_usuario";
    matriz[1] = "usuario_id";
    matriz[2] = usuario_id;
    matriz[3] = "clientes";
    matriz[4] = clientes ? clientes.join(',') : "";

    const respuesta = callAjax(matriz, "app/ajax/usuarioclientereporte.ajax.php");

    if (respuesta && respuesta.status === 200) {
        mnsActOk("Asignación Exitosa", "Los clientes fueron asignados correctamente.", "base");
    } else {
        alert("Error al guardar: " + (respuesta ? respuesta.detalle : "Error desconocido"));
    }

    if (loadingScreen) loadingScreen.style.display = "none";
}

/**
 * Carga el listado completo de usuarios y alimenta la tabla DataTable principal.
 * Utiliza Batch DOM Updates para optimización de rendimiento.
 */
function cargaUsuarios() {
    const loadingScreen = document.getElementById("loadingScreen");
    if (loadingScreen) loadingScreen.style.display = "block";

    const tabladsp = initDataTable("#tablaDetalle");
    const matriz = new Array(1);
    matriz[0] = "obtusuarios";
    const respuesta = callAjax(matriz, "app/ajax/usuarios.ajax.php");

    if (!respuesta) {
        if (loadingScreen) loadingScreen.style.display = "none";
        return;
    }

    tabladsp.clear();
    
    const claves = Object.keys(respuesta);
    const filasDataTable = [];

    // HITO: Preparar los datos en memoria antes de inyectar
    for (let i = 0; i < claves.length; i++) {
        const item = respuesta[claves[i]];
        
        let auxstatus = item.estado == "1" 
            ? "<span class='badge bg-success'>Activo</span>" 
            : "<span class='badge bg-danger'>Inactivo</span>";

        const auxDspBorrar = "1";
        const auxDspActualizar = "1";
        const auxDspLeer = "1";

        let detDepBorrar = auxDspBorrar == "1"
            ? `<button class="btn btn-danger btn-xs" type="button" onclick="btnEliUsuarios(${item.id})">ELIMINAR</button>`
            : "";

        let detDepLeer = auxDspLeer == "1"
            ? `<button class="btn btn-outline-success btn-xs" type="button" onclick="btnVerUsuarios(${item.id})">VER</button>`
            : "";

        let detDepActualizar = auxDspActualizar == "1"
            ? `<button class="btn btn-blue btn-xs" type="button" onclick="btnActUsuarios(${item.id})">EDITAR</button>`
            : "-";

        if (auxDspActualizar == "1") {
            detDepLeer = "";
        }

        let nombreTipo = "";
        switch (parseInt(item.tipo)) {
            case 1: nombreTipo = "Empleado"; break;
            case 2: nombreTipo = "Agente"; break;
            case 3: nombreTipo = "Cliente"; break;
            case 4: nombreTipo = "Consignatario"; break;
            case 5: nombreTipo = "Backoffice"; break;
            default: nombreTipo = "Desconocido";
        }

        let nombreRolFinal = item.nombrerol ? item.nombrerol : item.rol;
        let badgeRol = `<span class="badge bg-secondary text-white">${nombreRolFinal}</span>`;
        let fechaSolo = item.fecha ? item.fecha.split(' ')[0] : "";

        filasDataTable.push([
            item.id,
            item.nombre,
            `<span style="text-transform: lowercase !important;">${item.usuario.toLowerCase()}</span>`,
            nombreTipo,
            badgeRol,
            auxstatus,
            fechaSolo,
            detDepLeer + detDepActualizar
        ]);
    }

    // JS-Batch-DOM-CSS: Actualizar DOM una sola vez al final
    tabladsp.rows.add(filasDataTable).draw();
    if (typeof feather !== 'undefined') feather.replace();

    if (loadingScreen) loadingScreen.style.display = "none";
}

/**
 * Redirecciona a la vista de actualización de usuario.
 * @param {string|number} id - Identificador del usuario.
 */
function btnActUsuarios(id) {
    window.location = "usuarios-update-" + id;
}

/**
 * Redirecciona a la vista de lectura detallada del usuario.
 * @param {string|number} id - Identificador del usuario.
 */
function btnverUsuarios(id) {
    window.location = "usuarios-read-" + id;
}

/**
 * Redirecciona a la vista de creación de usuario.
 */
function btnNuevoUsuarios() {
    window.location = "usuarios-create";
}

/**
 * Valida y registra un nuevo usuario en la base de datos vía AJAX.
 */
function grabarNuevoUsuarios() {
    const tipo = $("#tipo").val();
    const rol = $("#rol").val();
    const usuario = $("#usuario").val();
    const nombre = $("#nombre").val();

    let auxValidacion = "";
    auxValidacion += validar_espacio(nombre, "nombre", "nombre");
    auxValidacion += validar_espacio(usuario, "usuario", "usuario");
    auxValidacion += validar_select(tipo, "tipo", "tipo");
    auxValidacion += validar_select(rol, "rol", "rol");

    if (auxValidacion != "") {
        return; // Early Exit si faltan campos
    }

    const loadingScreen = document.getElementById("loadingScreen");
    if (loadingScreen) loadingScreen.style.display = "block";

    const matriz = new Array(9);
    matriz[0] = "nuevoUsuarios";
    matriz[1] = "tipo";
    matriz[2] = tipo;
    matriz[3] = "rol";
    matriz[4] = rol;
    matriz[5] = "usuario";
    matriz[6] = usuario;
    matriz[7] = "nombre";
    matriz[8] = nombre;

    const respuesta = callAjax(matriz, "app/ajax/usuarios.ajax.php");
    
    if (loadingScreen) loadingScreen.style.display = "none";

    if (respuesta && (respuesta["status"] == "200" || respuesta["status"] == 200)) {
        const id = respuesta.detalle[0].id;
        window.location = "usuarios-update-" + id;
    } else {
        alert(respuesta && respuesta.detalle ? respuesta.detalle : "El código o usuario ya existe en la BD");
    }
}

/**
 * Actualiza los datos base y el estado de un usuario existente.
 */
function grabarActUsuarios() {
    const nombre = $("#nombre").val();
    const usuario = $("#usuario").val();
    const rol = $("#rol").val();
    const tipo = $("#tipo").val();
    const id = $("#indice").val();

    let estado = $("#inlineRadio1").prop("checked") ? "1" : "0";

    let auxValidacion = "";
    auxValidacion += validar_espacio(nombre, "nombre", "nombre");
    auxValidacion += validar_espacio(usuario, "usuario", "usuario");
    auxValidacion += validar_select(rol, "rol", "rol");
    auxValidacion += validar_select(tipo, "tipo", "tipo");
    
    if (auxValidacion != "") {
        return; // Early Exit si faltan campos
    }

    const loadingScreen = document.getElementById("loadingScreen");
    if (loadingScreen) loadingScreen.style.display = "block";

    const matriz = new Array(13);
    matriz[0] = "actUsuarios";
    matriz[1] = "tipo";
    matriz[2] = tipo;
    matriz[3] = "rol";
    matriz[4] = rol;
    matriz[5] = "correo";
    matriz[6] = usuario;
    matriz[7] = "nombre";
    matriz[8] = nombre;
    matriz[9] = "estado";
    matriz[10] = estado;
    matriz[11] = "id";
    matriz[12] = id;

    callAjax(matriz, "app/ajax/usuarios.ajax.php");

    if (loadingScreen) loadingScreen.style.display = "none";

    mnsActOk("usuarios", "Ha sido Actualizado Con Exito", "base");
}

/**
 * Despliega el modal de confirmación antes de eliminar un usuario lógicamente.
 * @param {string|number} id - ID del usuario.
 */
function btnEliUsuarios(id) {
    modalEliminar("Eliminar", "¿Eliminar ?", "eliminarusuarios", id);
}

/**
 * Petición AJAX para ejecutar la eliminación del usuario.
 * @param {string|number} id - ID del usuario a eliminar.
 */
function eliminarusuarios(id) {
    const loadingScreen = document.getElementById("loadingScreen");
    if (loadingScreen) loadingScreen.style.display = "block";

    const matriz = new Array(3);
    matriz[0] = "eliminarusuarios";
    matriz[1] = "id";
    matriz[2] = id;

    callAjax(matriz, "app/ajax/usuarios.ajax.php");

    window.location = "usuarios";
}

/**
 * Actualiza la contraseña de un usuario validando la coincidencia de campos.
 */
function grabarActPass() {
    const id = $("#indice").val();
    const pass1 = $("#pass1").val();
    const pass2 = $("#pass2").val();

    let auxValidacion = "";
    auxValidacion += validar_espacio(pass1, "pass1", "pass1");
    auxValidacion += validar_espacio(pass2, "pass2", "pass2");

    if (pass1 != pass2) {
        auxValidacion += validar_espacio("", "pass1", "pass1");
        auxValidacion += validar_espacio("", "pass2", "pass2");
    }

    if (auxValidacion != "") {
        return; // Early Exit
    }

    const loadingScreen = document.getElementById("loadingScreen");
    if (loadingScreen) loadingScreen.style.display = "block";

    const matriz = new Array(5);
    matriz[0] = "actPass";
    matriz[1] = "id";
    matriz[2] = id;
    matriz[3] = "pass";
    matriz[4] = pass1;

    callAjax(matriz, "app/ajax/usuarios.ajax.php");

    if (loadingScreen) loadingScreen.style.display = "none";
}
