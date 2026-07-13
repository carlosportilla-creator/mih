<?php
require "includes/detacceso.php";
require "includes/header.php";
?>



<main>
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xxl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-xl-4 mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon">
                                <i data-feather="briefcase"></i>
                            </div>
                            Panel Liquidacion
                        </h1>
                        <div class="page-header-subtitle">
                            <div class="small">
                                <span class="fw-500 text-white"> <?php echo date('l', time()); ?></span> <?php echo date('j F Y', time()); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-8 mt-4 text-end">
                        <div class="d-flex justify-content-end align-items-center gap-2">
                            <div class="row gx-2 align-items-center me-2">
                                <div class="col-auto">
                                    <input type="date" class="form-control form-control-sm" id="fechaInicio" placeholder="Fecha Inicio">
                                </div>
                                <div class="col-auto text-white small">al</div>
                                <div class="col-auto">
                                    <input type="date" class="form-control form-control-sm" id="fechaFin" placeholder="Fecha Fin">
                                </div>
                                <div class="col-auto">
                                    <button type="button" class="btn btn-yellow btn-sm text-black" onclick="cargaLiquidacion()" title="Recargar">
                                        <i data-feather="refresh-cw"></i>
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main page content-->
    <div class="container-xxl px-4 mt-n10">
        <!-- Example DataTable for Dashboard Demo-->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>Tabla Liquidacion</div>
                <div>
                    <div class="button-group">
                        <button class="btn btn-outline-secondary btn-sm shadow-sm" type="button" id="btnExportStructure" title="Ver estructura de 170 columnas">
                            <i class="me-1" data-feather="layout"></i> Estructura
                        </button>
                        <button class="btn btn-warning btn-sm shadow-sm" type="button" id="btnExportSoftland">
                            <i class="me-1" data-feather="download"></i> Exportar Softland
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaDetalleLiquidacion">
                        <thead>
                            <tr>
                                <th scope="col" class="no-sort" style="width: 40px;"><input type="checkbox" id="checkAllExport"></th>
                                <th scope="col" style="width: 30px;">OT</th>
                                <th scope="col" style="width: 30px;">FACTURA</th>
                                <th scope="col" style="width: 30px;">TIPO</th>
                                <th scope="col" style="width: 50px;">Nave</th>
                                <th scope="col">Exportador</th>
                                <th scope="col" style="width: 50px;">FECHA ZARPE</th>
                                <th scope="col" class="no-sort" style="width: 50px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
             <footer class="card-footer d-flex justify-content-end">
                <button class="btn btn-success" type="button" onclick="procesarMemo()"></button>
            </footer>
        </div>
    </div>
</main>
 
<input type="hidden" id="modId">

<script src="vista/modulos/liquidacion/softland_export.js?v=<?php echo time(); ?>"></script>
<script>
    window.addEventListener("load", function() {  cargaLiquidacion();  });
</script>

 
<?php require "includes/footer.php"; ?>