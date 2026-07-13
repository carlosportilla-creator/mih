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
                                <i data-feather="briefcase"></i>
                            </div>
                            Panel Especies
                        </h1>
                        <div class="page-header-subtitle">
                            <div class="small">
                                <span class="fw-500 text-white"> <?php echo date('l', time()); ?></span> <?php echo date('j F Y', time()); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 mt-4 text-end">

                        <?php
                        $auxDspCrear = "1";
                        if ($auxDspCrear == "1") : ?>
                            <a class="btn btn-sm btn-light" onclick="btnNuevoEspecies()">
                                <i data-feather="plus" class="me-1"></i>Crear Especie
                            </a>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="container-xxl px-4 mt-n10">
        <div class="card mb-4">
            <div class="card-header">Tabla Especies</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaDetalle">
                        <thead>
                            <tr>
                                <th scope="col" style="width: 30px;">ID</th>
                                <th scope="col">Nombre</th>
                                <th scope="col" style="width: 50px;">
                                    <span data-bs-toggle="tooltip" data-bs-placement="top" title="Codigo Arancelario - Anexo 35">
                                        Codigo Arancelario
                                    </span>
                                </th>
                                <th scope="col" style="width: 50px;">
                                    <span data-bs-toggle="tooltip" data-bs-placement="top" title="Unidad Medida - Anexo 51">
                                        Unidad Medida
                                    </span>
                                </th>
                                <th scope="col" class="text-truncate" style="width: 50px;">Tipo Especie</th>
                                <th scope="col" class="text-truncate" style="width: 30px;">Status</th>
                                <th scope="col" class="text-truncate" style="width: 30px;">Updated At</th>
                                <th scope="col" class="no-sort" style="width: 30px;">Actions</th>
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

<script>
    window.addEventListener("load", function() {
        cargaEspecies();
    });
</script>
<?php require "includes/footer.php"; ?>