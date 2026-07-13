<?php
require "includes/detacceso.php";
require "includes/header.php";
require "includes/fecha_espanol.php";
?>

<section id="inicioImportaciones">
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xxl px-4">
            <div class="page-header-content pt-4 pb-2">
                <div class="row align-items-center justify-content-between">
                    <div class="col-xl-8 mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="globe"></i></div>Expediente Maestro de Importación
                        </h1>
                        <div class="page-header-subtitle">
                            <div class="small">
                                <span class="fw-500 text-white"> <?php echo diaEspanol(); ?></span> <?php echo fechaSolo(); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 mt-4 text-end">
                        <div class="row gx-2 justify-content-end">
                            <div class="col-auto">
                                <button type="button" class="btn btn-yellow btn-sm text-black" onclick="cargaImportaciones()">
                                    <i data-feather="refresh-cw"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main>
        <div class="container-xxl px-4 mt-n10">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    Listado de Expedientes de Importación
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaImportaciones">
                            <thead class="bg-light">
                                <tr>
                                    <th scope="col" style="width: 100px;">Código</th>
                                    <th scope="col">Importador</th>
                                    <th scope="col" style="width: 100px;">ETA</th>
                                    <th scope="col" style="width: 80px;">Semana</th>
                                    <th scope="col" style="width: 120px;">Estado Operativo</th>
                                    <th scope="col" style="width: 150px;">Doc. Transporte</th>
                                    <th scope="col" style="width: 120px;">DI Aduana</th>
                                    <th scope="col" style="width: 100px;">Estado Pago</th>
                                    <th scope="col" class="no-sort" style="width: 80px;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

</section>

<script src="vista/modulos/importacion/importacion.js"></script>
<script>
    window.addEventListener("load", function() {
        cargaImportaciones();
    });
</script>
<?php require "includes/footer.php"; ?>