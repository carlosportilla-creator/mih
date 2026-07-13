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
                            Panel Facturación
                        </h1>
                        <div class="page-header-subtitle">
                            <div class="small">
                                <span class="fw-500 text-white"> <?php echo date('l', time()); ?></span> <?php echo date('j F Y', time()); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 mt-4 text-end"> 

                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="container-xxl px-4 mt-n10">
        <div class="card mb-4">
            <div class="card-header">Detalle Honorarios</div>
            <div class="card-body">
                <div class="table-fluid">
                    <table class="table table-bordered small text-truncate" style="width: 100%" id="tablaDetalle1">
                        <thead>
                            <tr>
                                <th scope="col" style="width: 30px;">Puerto Embarque</th>
                                <th scope="col" style="width: 50px;">Ref. Exportador</th>
                                <th scope="col" style="width: 50px;">Especie</th>
                                <th scope="col" style="width: 50px;">Tarifa</th>
                                <th scope="col" style="width: 50px;">Cajas</th>
                                <th scope="col" style="width: 50px;">Pallets</th>
                                <th scope="col" style="width: 50px;">Agente</th>
                                <th scope="col" style="width: 50px;">Honorarios</th>
                                
                        </thead>

                        <tbody>
                           

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="container-xxl px-4 mt-n10">
        <div class="card mb-4">
            <div class="card-header">Detalle Servicios

            <div class="col-xl-4 mt-4 text-end"><a class="btn btn-sm btn-light text-primary" onclick="btnNuevoDetalleServicio()"><i data-feather="plus" class="me-1"></i>Agregar</a></div>
            </div>
            
            <div class="card-body">
                <div class="table-fluid">
                    <table class="table table-bordered small text-truncate" style="width: 100%" id="tablaDetalle2">
                        <thead>
                             <tr>
                                <th scope="col" style="width: 30px;">Ref. Exportador</th>
                                <th scope="col" style="width: 50px;">Servicio</th>
                                <th scope="col" style="width: 50px;">Documento (Nro DUS)</th>
                                <th scope="col" style="width: 50px;">OT</th>
                                <th scope="col" style="width: 50px;">Cantidad</th>
                                <th scope="col" style="width: 50px;">Valor</th>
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
<script> window.addEventListener('load', function() { cargafacturaciondetalle(); });</script>
<?php require "includes/footer.php"; ?>