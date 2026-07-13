const ControlGastosModule = (() => {
    let tablaControlGastos = null;

    const inicializarTabla = () => {
        tablaControlGastos = $("#tablaControlGastos").DataTable({
            language: {
                url: "//cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json"
            },
            pageLength: 25,
            responsive: true,
            processing: true,
            data: [],
            order: [[1, 'asc']], // Ordenar por DUS
            columns: [
                { data: "estado" },
                { data: "dus" },
                { data: "ot" },
                { data: "concepto" },
                { data: "cantidad", className: "text-end" },
                { data: "valor", className: "text-end", render: $.fn.dataTable.render.number('.', ',', 0, '') },
                { data: "moneda" }
            ],
            drawCallback: function (settings) {
                if (typeof feather !== 'undefined') {
                    feather.replace();
                }

                // Eliminada la lógica de subtotales (TOTAL) según requerimiento.
            }
        });
    };

    const cargarDatos = () => {
        const cliente = $("#reporte_cliente").val();
        const ot = $("#reporte_ot").val();
        const inicio = $("#reporte_inicio").val();
        const fin = $("#reporte_fin").val();
        if (!cliente) return;

        Swal.fire({
            title: 'Cargando Gastos...',
            text: 'Obteniendo información del servidor',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Construir URL con parámetros opcionales
        let url = `${window.API_BASE}/controlgastos?cliente=${cliente}`;
        if (inicio) url += `&inicio=${inicio}`;
        if (fin) url += `&fin=${fin}`;
        // Para que la API pueda filtrar por OT si se desea:
        if (ot) url += `&ot=${ot}`;

        fetch(url, {
            headers: { 'Authorization': `Bearer ${window.API_TOKEN}` }
        })
        .then(res => res.json())
        .then(respuesta => {
            Swal.close();
            if (respuesta.status === 200 && respuesta.detalle && respuesta.detalle.length > 0) {
                // Actualizar título del reporte si hay OT y se encontró la nave
                if (ot && respuesta.detalle[0]) {
                    const nav = respuesta.detalle[0].nave || 'S/N';
                    const pue = respuesta.detalle[0].puerto || 'S/P';
                    $("#page-header-title").html(`
                        <div class="page-header-icon">
                            <i data-feather="dollar-sign"></i>
                        </div>
                        Control de Gastos - ${nav} - ${pue}
                    `);
                    feather.replace();
                }

                tablaControlGastos.clear().rows.add(respuesta.detalle).draw();
                } else {
                    console.warn("Sin resultados o formato incorrecto:", respuesta);
                    tablaControlGastos.clear().draw();
                }
            })
            .catch(error => {
                Swal.close();
                console.error("Error al cargar control de gastos:", error);
                Swal.fire('Error', 'No se pudieron cargar los datos.', 'error');
            });
    };

    const init = () => {
        inicializarTabla();
        cargarDatos();
    };

    return {
        init,
        cargarDatos
    };
})();

$(document).ready(() => {
    ControlGastosModule.init();
});
