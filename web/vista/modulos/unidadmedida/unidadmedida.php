<?php
require "includes/detacceso.php";
require "includes/header.php";
?>

<main>
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xxl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-xl-8 mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon">
                                <i data-feather="circle"></i>
                            </div>
                            Panel Unidades de Medida
                        </h1>
                        <div class="page-header-subtitle">
                            <div class="small">
                                <span class="fw-500 text-white"> <?php echo date('l', time()); ?></span> <?php echo date('j F Y', time()); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 mt-4 text-end">
                        <a class="btn btn-sm btn-info" href="https://www.aduana.cl/compendio-de-normas-anexo-51/aduana/2009-11-19/163937.html#vtxt_cuerpo_T23" target="_blank">
                            <i data-feather="link" class="me-1"></i>Anexo 51
                        </a>
                        <?php
                        $auxDspCrear = "1";
                        if ($auxDspCrear == "1") : ?>
                            <a class="btn btn-sm btn-light" href="unidadmedida-create">
                                <i data-feather="plus" class="me-1"></i>Crear Unidad de Medida
                            </a>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
    </header>


    <!-- Main page content-->
    <div class="container-xxl px-4 mt-n10">
        <!-- Example DataTable for Dashboard Demo-->
        <div class="card mb-4">
            <div class="card-header">Tabla Unidades de Medida</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaUnidadmedida">
                        <thead>
                            <tr>
                                <th scope="col" style="width: 10px;">ID</th>
                                <th scope="col">Nombre</th>
                                <th scope="col" style="width: 50px;">Código</th>
                                <th scope="col">Descripción</th>
                                <th scope="col" style="width: 10px;">Estado</th>
                                <th scope="col" class="no-sort" style="width: 60px;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="tbUnidadmedida">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<input type="hidden" id="modId">


<script>
    window.addEventListener("load", function() {
        cargaUnidadmedida();
    });
</script>



<?php require "includes/footer.php"; ?>