/**
 * Módulo de Javascript para la Vista Dedicada "Reporte Contable"
 */
var ReporteContableModule = (() => {
    'use strict';

    const state = {
        apiURL: "app/ajax/reportescontables.ajax.php",
    };

    /**
     * Helper centralizado para AJAX Proxy
     */
    const _ajax = async (data) => {
        try {
            return await $.ajax({
                url: state.apiURL,
                method: "POST",
                data: data,
                dataType: "json"
            });
        } catch (xhr) {
            console.error("Error AJAX:", xhr.statusText);
            console.error("Detalle XHR:", xhr);
            return null;
        }
    };

    /**
     * Helper para Notificaciones SweetAlert
     */
    const _notificar = (icon, title, text) => {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: icon,
                title: title,
                text: text,
                confirmButtonColor: '#3085d6'
            });
        } else {
            alert(`${title}: ${text}`);
        }
    };

    /**
     * Llama al servidor y genera el archivo Excel
     */
    let cacheData = null; // Guardar datos cargados para no volver a consultar al exportar

    /**
     * Cargar y Renderizar DataTable
     */
    const cargarTabla = async () => {
        const respuesta = await _ajax({ obtenerReporteContable: true });
        
        if (respuesta && respuesta.status == "200" && respuesta.detalle) {
            cacheData = respuesta.detalle; // Se cachea para Excel
            
            if ($.fn.DataTable.isDataTable('#tablaReportesContables')) {
                $('#tablaReportesContables').DataTable().destroy();
            }

            initDataTable('#tablaReportesContables', {
                data: cacheData,
                pageLength: 50,
                scrollX: true,
                columns: [
                    // A. Identificación y Estados
                    { data: 'ID_NUM_SP', render: function(data, type, row) {
                        if (!data || data == '0') return data;
                        if (row.Prefijo_SP && (type === 'display' || type === 'filter')) {
                            return `${row.Prefijo_SP}-${data}`;
                        }
                        return data;
                    }},
                    { data: 'ID_OT' },
                    { data: 'Fecha_Corta' },
                    { data: 'Tipo_Viaje' },
                    { data: 'Estado_Pago', render: function(data) {
                        let color = data == 'PAGADO' ? 'success' : 'warning';
                        return `<span class="badge bg-${color}">${data}</span>`;
                    }},
                    { data: 'Estado_SP' },
                    
                    // B. Datos de Cliente y Pagador
                    { data: 'Razon_Social_Cliente', render: function(data) { return truncarTexto(data, 20); } },
                    { data: 'RUT_Cliente' },
                    { data: 'Identificacion_Cliente' },
                    { data: 'Razon_Social_Pagador', render: function(data) { return truncarTexto(data, 20); } },
                    { data: 'RUT_Pagador' },
                    
                    // C. Datos de Proveedor y Servicio
                    { data: 'Proveedor_Nombre_Largo', render: function(data) { return truncarTexto(data, 20); } },
                    { data: 'Proveedor_RUT' },
                    { data: 'Email_Proveedor' },
                    { data: 'Cuenta_Corriente' },
                    { data: 'Servicio_Estandarizado' },
                    { data: 'Num_Doc_Compra' },
                    { data: 'Tipo_Doc_Compra' },
                    
                    // D. Montos Operativos (SP)
                    { data: 'Cantidad_SP' },
                    { data: 'Monto_Total_SP', render: $.fn.dataTable.render.number('.', ',', 0, '$ ') },
                    { data: 'Categorizacion' },
                    
                    // E. Relación con Nota de Cobro
                    { data: 'Num_NC_Folio', render: function(data, type, row) {
                        if (!data || data == '0') return '';
                        if (row.Prefijo_NC && (type === 'display' || type === 'filter')) {
                            return `${row.Prefijo_NC}-${data}`;
                        }
                        return data;
                    }},
                    { data: 'Cantidad_NC_por_Linea' },
                    { data: 'Monto_NC_por_Linea', render: $.fn.dataTable.render.number('.', ',', 0, '$ ') },
                    { data: 'Fecha_Pago_Finanzas' },
                    
                    // F. Auditoría
                    { data: 'Usuario' },
                    { data: 'Nota_Individual', render: function(data) { return truncarTexto(data, 30); } }
                ]
            });
        } else {
            console.error("API Error Response:", respuesta);
            let msgError = respuesta && respuesta.detalles ? respuesta.detalles : 'No se pudieron cargar los registros contables.';
            _notificar('error', 'Sin datos', msgError);
        }
    };

    /**
     * Exportar los datos desde el cache o consultar de nuevo
     */
    const exportarReporteContable = () => {
        if (!cacheData || cacheData.length === 0) {
            _notificar('warning', 'Sin datos', 'No hay datos en la tabla para exportar.');
            return;
        }

        let loadingScreen = { close: function(){} };
        if (typeof Swal !== 'undefined') {
            loadingScreen = Swal.fire({
                title: 'Generando Reporte Contable',
                text: 'Procesando el archivo Excel...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });
        }
        
        setTimeout(() => {
            // Generar payload de exportación transformando prefijos sin guión
            const dataToExport = cacheData.map(row => {
                let newRow = { ...row };
                
                // Formatear ID SP
                if (newRow.ID_NUM_SP && newRow.Prefijo_SP) {
                    newRow.ID_NUM_SP = `${newRow.Prefijo_SP}${newRow.ID_NUM_SP}`;
                }
                
                // Formatear Num NC
                if (newRow.Num_NC_Folio && newRow.Num_NC_Folio != '0' && newRow.Prefijo_NC) {
                    newRow.Num_NC_Folio = `${newRow.Prefijo_NC}${newRow.Num_NC_Folio}`;
                } else if (newRow.Num_NC_Folio == '0') {
                    newRow.Num_NC_Folio = ''; // Limpiar visualmente para Excel
                }

                // Borrar columnas auxiliares
                delete newRow.Prefijo_SP;
                delete newRow.Prefijo_NC;
                delete newRow.raw_fecha_creacion;

                return newRow;
            });

            const ws = XLSX.utils.json_to_sheet(dataToExport);
            const wb = XLSX.utils.book_new();
            
            const wscols = Object.keys(dataToExport[0]).map(() => ({ wch: 22 }));
            ws['!cols'] = wscols;

            XLSX.utils.book_append_sheet(wb, ws, "Reporte Contable");
            
            const dateStr = new Date().toISOString().slice(0,19).replace(/[:T]/g, '_');
            const filename = `Reporte_Contable_SP_${dateStr}.xlsx`;
            
            XLSX.writeFile(wb, filename);
            loadingScreen.close();
            _notificar('success', 'Exportación exitosa', 'El reporte contable se ha generado correctamente.');
        }, 500);
    };

    // Inicializar módulo al cargar el DOM
    $(document).ready(() => {
        cargarTabla();
    });

    // ==========================================
    // API PÚBLICA
    // ==========================================
    return {
        exportarReporteContable,
        cargarTabla
    };
})();
