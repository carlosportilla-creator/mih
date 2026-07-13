const ControlDocumentalModule = (() => {
    let tablaControlDocumental = null;

    const inicializarTabla = () => {
        tablaControlDocumental = $("#tablaControlDocumental").DataTable({
            language: {
                url: "//cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json"
            },
            pageLength: 25,
            responsive: true,
            processing: true,
            data: [],
            columns: [
                { data: "documento" },
                { data: "tipo" },
                { data: "estado" },
                { data: "fecha_emision" },
                { data: "referencia" },
                { 
                    data: null, 
                    orderable: false,
                    className: "text-center",
                    render: function(data, type, row) {
                        return `<button class="btn btn-sm btn-light btn-icon"><i data-feather="eye"></i></button>`;
                    }
                }
            ],
            drawCallback: function() {
                if (typeof feather !== 'undefined') {
                    feather.replace();
                }
            }
        });
    };

    const cargarDatos = () => {
        const ot = $("#reporte_ot").val();
        if (!ot) return;

        Swal.fire({
            title: 'Cargando Documentos...',
            text: 'Obteniendo información del servidor',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        fetch(`${window.API_BASE}/controldocumental?ot=${ot}`, {
            headers: { 'Authorization': `Bearer ${window.API_TOKEN}` }
        })
        .then(res => res.json())
        .then(respuesta => {
            Swal.close();
            if (respuesta.status === 200 && respuesta.detalle) {
                    tablaControlDocumental.clear().rows.add(respuesta.detalle).draw();
                } else {
                    console.warn("Sin resultados o formato incorrecto:", respuesta);
                    tablaControlDocumental.clear().draw();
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
    ControlDocumentalModule.init();
});
