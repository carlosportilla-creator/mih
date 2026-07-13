<?php
require 'includes/detacceso.php';
require 'includes/header.php';
?>
<div id="inicioRegiones">
    <main>
        <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
            <div class="container-xxl px-4">
                <div class="page-header-content pt-4">
                    <div class="row align-items-center justify-content-between">
                        <div class="col-xl-8 mt-4">
                            <h1 class="page-header-title">
                                <div class="page-header-icon"><i data-feather="globe"></i></div>Panel Agentes
                            </h1>
                            <div class="page-header-subtitle">
                                <div class="small">
                                    <span class="fw-500 text-white"> <?php echo date("l", time()); ?></span> <?php echo date("j F Y", time()); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 mt-4 text-end">
                            <a class="btn btn-sm btn-info" href="#" target="_blank">
                                <i data-feather="link" class="me-1"></i>Anexo 51
                            </a>
                            <?php
                            if ($auxDspCrear == "1") {
                                echo "<a class='btn btn-sm btn-light text-primary' href='agents-create'><i data-feather='plus' class='me-1'></i>Create Agente</a>";
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <div class="container-xxl px-4 mt-n10">
            <div class="card mb-4">
                <div class="card-header">Table Agentes</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaAgentes">
                            <thead>
                                <tr>
                                    <th scope="col" id="id">Id</th>
                                    <th scope="col" style="width: 30px;">Codigo Agente</th>
                                    <th scope="col">Razon Social</th>
                                    <th scope="col" style="width: 100px;">RUT</th>
                                    <th scope="col" style="width: 10px;">Estado</th>
                                    <th scope="col" style="width: 30px;">Updated At</th>
                                    <th scope="col" class="no-sort" id="action">Actions</th>
                                </tr>
                            </thead>

                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
    window.addEventListener("load", function() {
        cargaAgentes();
    });
</script>
<?php
require 'includes/footer.php'; ?>