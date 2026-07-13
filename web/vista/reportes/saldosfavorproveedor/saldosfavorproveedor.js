/**
 * Módulo de Reporte de Saldos a Favor de Proveedores
 */
var SaldosFavorModule = (() => {
    'use strict';

    const state = {
        tabla: null,
        apiURL: "app/ajax/saldosfavorproveedor.ajax.php"
    };

    /**
     * Realiza llamadas AJAX síncronas siguiendo el estándar del proyecto
     */
    const _ajax = (data) => {
        let respuesta = null;
        $.ajax({
            url: state.apiURL,
            method: "POST",
            data: data,
            async: false,
            dataType: "json",
            success: (res) => { 
                console.log("Saldos AJAX Success:", res);
                respuesta = res; 
            },
            error: (xhr, status, error) => {
                console.error("Saldos AJAX Error:", {status, error, response: xhr.responseText});
            }
        });
        return respuesta;
    };

    /**
     * Carga y renderiza los datos en la tabla
     */
    const cargarDatos = () => {
        if (state.tabla === null) {
            state.tabla = initDataTable("#tablaSaldosFavorGlobal");
        }

        $("#loadingScreen").show();
        
        const respuesta = _ajax({
            obttodossaldosfavor: "ok"
        });

        $("#loadingScreen").hide();
        state.tabla.clear();

        if (respuesta && (respuesta.status == 200 || respuesta.status == "200") && respuesta.detalle) {
            respuesta.detalle.forEach((item) => {
                
                
                const colMonto = `
                    <div class="text-end fw-bold text-success">
                        $${parseFloat(item.total_saldo).toLocaleString('es-CL')}
                    </div>
                `;
                
                const colAcciones = `
                    <div class="text-center">
                        <button class="btn btn-datatable btn-icon btn-transparent-dark" title="Ver detalles" onclick="SaldosFavorModule.verDetalleSaldo(${item.id_proveedor}, '${item.nombre_proveedor}')">
                            <i data-feather="eye"></i>
                        </button>
                    </div>
                `;

                state.tabla.row.add([
                    item.id_proveedor,
                    item.nombre_proveedor,
                    colMonto,
                    colAcciones
                ]);
            });
        }

        state.tabla.draw();
        if (typeof feather !== "undefined") feather.replace();
    };

    /**
     * Abre el modal y carga los detalles de un proveedor específico
     */
    const verDetalleSaldo = (id_proveedor, nombre) => {
        $("#nombreProveedorDetalle").text(nombre);
        $("#bodyDetalleSaldos").html('<tr><td colspan="4" class="text-center py-4"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Cargando detalles...</td></tr>');
        $("#modalDetalleSaldo").modal("show");

        const respuesta = _ajax({
            obtsaldosfavorproveedor: id_proveedor
        });

        if (respuesta && (respuesta.status == 200 || respuesta.status == "200") && respuesta.detalle) {
            let html = "";
            respuesta.detalle.forEach(item => {
                const badgeClass = item.tipo === 'REVERSA' ? 'bg-primary-soft text-primary' : 'bg-warning-soft text-warning';
                html += `
                    <tr>
                        <td class="small fw-bold">#${item.id_solicitud_pago}</td>
                        <td class="small">${item.fechacreacion}</td>
                        <td><span class="badge ${badgeClass}">${item.tipo}</span></td>
                        <td class="small text-muted">${item.motivo || 'Sin motivo especificado'}</td>
                        <td class="text-end fw-bold text-dark">$${parseFloat(item.monto).toLocaleString('es-CL')}</td>
                    </tr>
                `;
            });
            
            if(respuesta.detalle.length === 0) {
                html = '<tr><td colspan="4" class="text-center py-4 text-muted">No se encontraron detalles activos.</td></tr>';
            }
            
            $("#bodyDetalleSaldos").html(html);
        } else {
            $("#bodyDetalleSaldos").html('<tr><td colspan="4" class="text-center py-4 text-danger">Error al cargar los detalles.</td></tr>');
        }
    };

    return {
        init: () => {
            cargarDatos();
        },
        cargarDatos,
        verDetalleSaldo
    };

})();

// Inicialización automática al cargar el DOM
$(document).ready(() => {
    SaldosFavorModule.init();
});

// Función global para compatibilidad con el botón Actualizar del HTML
function cargarTodosSaldos() {
    SaldosFavorModule.cargarDatos();
}
