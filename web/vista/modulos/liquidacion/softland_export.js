console.log("softland_export.js cargado correctamente");
// alert("Debug: softland_export.js cargado");

$(document).on('change', '#checkAllExport', function() {
    const isChecked = $(this).prop('checked');
    const table = $('#tablaDetalleLiquidacion').DataTable();
    
    // Aplicar a todas las filas filtradas (en todas las páginas)
    table.rows({ search: 'applied' }).every(function() {
        const rowNode = this.node();
        if (rowNode) {
            $(rowNode).find('.checkExport').prop('checked', isChecked);
        }
    });
});

/**
 * Descargar solo la estructura (Headers)
 */
$(document).on('click', '#btnExportStructure', function() {
    $("#loadingScreen").show();
    $.ajax({
        url: "app/ajax/softland.ajax.php",
        method: "POST",
        data: { "softlandExportStructure": "" },
        dataType: "json",
        success: function(response) {
            $("#loadingScreen").hide();
            if (response.csv) {
                triggerDownload(response.csv, response.filename);
                alert("Estructura Descargada: Se ha descargado el archivo con las 170 columnas para su revisión.");
            }
        },
        error: function(err) {
            $("#loadingScreen").hide();
            console.error("Softland structure download failed:", err);
            alert("Error: No se pudo descargar la estructura. Revisa la consola para más detalles.");
        }
    });
});

/**
 * Evento principal para el botón de la cabecera
 */
$(document).on('click', '#btnExportSoftland', function() {
    let selectedIds = [];
    const table = $('#tablaDetalleLiquidacion').DataTable();
    
    // table.$() busca en todos los nodos de la tabla, incluso los no visibles en el DOM
    table.$('.checkExport:checked').each(function() {
        selectedIds.push($(this).val());
    });
    
    if (selectedIds.length === 0) {
        alert("Atención: Por favor, selecciona al menos una fila en la tabla para exportar a Softland.");
        return;
    }

    if (confirm("¿Exportar Selección?\nSe procesarán " + selectedIds.length + " liquidaciones para Softland.")) {
        procesarExportacion(selectedIds);
    }
});

function procesarExportacion(selectedIds) {
    $("#loadingScreen").show();

    $.ajax({
        url: "app/ajax/softland.ajax.php",
        method: "POST",
        data: { "ids": selectedIds.join(','), "softlandExportIds": "" },
        dataType: "json",
        success: function(response) {
            $("#loadingScreen").hide();
            console.log("SoftlandExport Response:", response);
            if (response.excel_library_detected !== undefined) {
                console.info("Excel Native Library Detected on Server:", response.excel_library_detected ? "YES (No warnings expected)" : "NO (Using XML Fallback - Warning expected)");
            }
            
            if (!response || response.status === 'ERROR') {
                const errorMsg = (response && response.message) ? response.message : "Ocurrió un error desconocido en el servidor.";
                alert("Error: " + errorMsg);
                return;
            }

            // Descargar el archivo inmediatamente si existe en la respuesta
            if (response.csv) {
                triggerDownload(response.csv, response.filename);
            }
            
            const displayMsg = response.message || "Operación completada correctamente.";

            if (response.status === 'WARNING') {
                if (response.errors && response.errors.length > 0) {
                    console.warn("Validation Errors Found:", response.errors);
                    let errorSummary = response.errors.slice(0, 5).map(e => `Fila ${e.fila}, Col ${e.columna} (${e.campo}): ${e.motivo}`).join('\n');
                    if (response.errors.length > 5) errorSummary += `\n... y ${response.errors.length - 5} errores más.`;
                    alert("Exportación con Observaciones\n" + displayMsg + "\n\nResumen de Errores:\n" + errorSummary);
                } else {
                    alert("Exportación con Observaciones\n" + displayMsg + "\nEl archivo se ha descargado. Revisa los datos faltantes.");
                }
            } else {
                alert("Éxito: " + displayMsg);
            }
        },
        error: function(err) {
            $("#loadingScreen").hide();
            alert("Error: Ocurrió un error al procesar la exportación.");
            console.error(err);
        }
    });
}

/**
 * Disparador de descarga forzado vía PHP para evitar restricciones de navegador
 */
function triggerDownload(base64Data, filename) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'app/ajax/softland.ajax.php';
    form.style.display = 'none';

    const inputData = document.createElement('input');
    inputData.name = 'csv_data';
    inputData.value = base64Data;
    form.appendChild(inputData);

    const inputFilename = document.createElement('input');
    inputFilename.name = 'filename';
    inputFilename.value = filename;
    form.appendChild(inputFilename);

    const inputAction = document.createElement('input');
    inputAction.name = 'download';
    inputAction.value = '';
    form.appendChild(inputAction);

    document.body.appendChild(form);
    form.submit();
    
    setTimeout(() => {
        document.body.removeChild(form);
    }, 500);
}
