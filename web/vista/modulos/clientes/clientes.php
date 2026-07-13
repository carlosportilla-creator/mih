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
                            Panel Clientes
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
                            <a class="btn btn-sm btn-light" onclick="btnNuevoClientes()">
                                <i data-feather="plus" class="me-1"></i>Crear Cliente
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
            <div class="card-header">Panel Clientes</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tablaDetalle" class="table table-bordered table-hover table-striped small text-uppercase w-100 m-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" style="width: 10px;">ID</th>
                                <th scope="col">Nombre</th>
                                <th scope="col" style="width: 150px;">Nombre Fantasia</th>
                                <th scope="col" style="width: 50px;">Rut</th>
                                <th scope="col" style="width: 30px;">Status</th>
                                <th scope="col" style="width: 30px;">Updated At</th>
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

<input type="hidden" id="modId">


<script>
    window.addEventListener("load", function() {
        cargaClientes();
    });
</script>



<?php require "includes/footer.php"; ?>