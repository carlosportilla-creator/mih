<?php
require "includes/detacceso.php";
require "includes/header.php";
?>

<main>
    <div class="container-xl px-4 mt-5">
        <div class="card">
            <div class="card-header">Prueba de Descarga Softland</div>
            <div class="card-body text-center">
                <p>Usa este botón para verificar si tu navegador permite disparar la descarga programática de un archivo CSV.</p>
                <button class="btn btn-primary" id="btnTestDownload">Probar Descarga Local (DUMMY)</button>
                <hr>
                <div id="testStatus" class="mt-3"></div>
            </div>
        </div>
    </div>
</main>

<script>
    document.getElementById('btnTestDownload').addEventListener('click', function() {
        const dummyCSV = "Col1;Col2;Col3\nRow1Val1;Row1Val2;Row1Val3\nRow2Val1;Row2Val2;Row2Val3";
        const filename = "test_softland_download.csv";

        try {
            // Include BOM for UTF-8 compatibility
            const BOM = "\uFEFF";
            const blob = new Blob([BOM + dummyCSV], {
                type: 'text/csv;charset=utf-8;'
            });

            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = filename;
            document.body.appendChild(link);
            link.click();

            document.getElementById('testStatus').innerHTML = '<span class="text-success">Evento de descarga disparado con éxito. Verifica tus descargas.</span>';

            setTimeout(() => {
                document.body.removeChild(link);
                URL.revokeObjectURL(link.href);
            }, 100);
        } catch (e) {
            document.getElementById('testStatus').innerHTML = '<span class="text-danger">Error al disparar descarga: ' + e.message + '</span>';
        }
    });
</script>

<?php require "includes/footer.php"; ?>