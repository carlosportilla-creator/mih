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
                                <i data-feather="code"></i>
                            </div>
                            Panel Regiones de Origen
                        </h1>
                        <div class="page-header-subtitle">
                            <div class="small">
                                <span class="fw-500 text-white"> <?php echo date('l', time()); ?></span> <?php echo date('j F Y', time()); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 mt-4 text-end">
                        <a class="btn btn-sm btn-info" href="https://www.aduana.cl/compendio-de-normas-anexo-51/aduana/2009-11-19/163937.html#vtxt_cuerpo_T43" target="_blank">
                            <i data-feather="link" class="me-1"></i>Anexo 51
                        </a>
                        <?php
                        $auxDspCrear = "1";
                        if ($auxDspCrear == "1") : ?>
                            <a class="btn btn-sm btn-light text-primary" onclick="btnNuevoRegiones()">
                                <i data-feather="plus" class="me-1"></i>Crear Region de Origen
                            </a>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="container-xxl px-4 mt-n10">
        <div class="card mb-4">
            <div class="card-header">Tabla Regiones de Origen</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped small" style="width: 100%" id="tablaDetalle">
                        <thead>
                            <tr>
                                <th scope="col" style="width: 10px;">ID</th>
                                <th scope="col">Nombre</th>
                                <th scope="col" style="width: 50px;">
                                    <span data-bs-toggle="tooltip" data-bs-placement="top" title="Codigo Aduana - Anexo 51">
                                        Codigo
                                    </span>
                                </th>
                                <th scope="col" class="text-truncate" style="width: 10px;">Status</th>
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
        if (typeof window.cargaRegiones === "function") {
            window.cargaRegiones();
        }
    });
</script>
<?php require "includes/footer.php"; ?>