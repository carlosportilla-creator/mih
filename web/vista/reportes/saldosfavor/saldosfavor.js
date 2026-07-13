/**
 * Lógica para el Reporte de Saldos a Favor de Proveedores
 */
$(document).ready(function() {
    cargarTodosSaldos();
});

function cargarTodosSaldos() {
    let matriz = new Array();
    matriz[0] = "obttodossaldosfavor";

    // Llamamos al bridge AJAX de solicitudesdepago que ya tiene el método obttodossaldosfavor
    callAjax(matriz, "solicitudesdepago", function(respuesta) {
        let html = "";
        if (respuesta.status == 200 && respuesta.detalle.length > 0) {
            respuesta.detalle.forEach(item => {
                html += `
                    <tr>
                        <td>
                            <div class="fw-bold text-dark">${item.nombre_proveedor}</div>
                            <small class="text-muted">ID: ${item.id_proveedor}</small>
                        </td>
                        <td class="text-end fw-bold text-success">
                            $${parseFloat(item.total_saldo).toLocaleString('es-CL')}
                        </td>
                        <td class="text-center">
                            <button class="btn btn-datatable btn-icon btn-transparent-dark" title="Ver detalles" onclick="window.location='solicitudespago-update?id_proveedor=${item.id_proveedor}'">
                                <i data-feather="eye"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
        } else {
            html = '<tr><td colspan="3" class="text-center py-4 text-muted">No hay saldos a favor pendientes de aplicar.</td></tr>';
        }
        $("#bodySaldosFavor").html(html);
        if (typeof feather !== "undefined") feather.replace();
    });
}
