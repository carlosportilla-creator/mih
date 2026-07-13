<?php
require "includes/detacceso.php";
require "includes/header.php";
require "includes/fecha_espanol.php";

// Recuperar parámetros amigablemente
$ot = isset($_GET["ot"]) ? $_GET["ot"] : '';
$cliente = isset($_GET["cliente"]) ? $_GET["cliente"] : '';
?>

<header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
    <div class="container-xxl px-4">
        <div class="page-header-content pt-4 pb-2">
            <div class="row align-items-center justify-content-between">
                <div class="col-xl-8 mt-4">
                    <h1 class="page-header-title">
                        <div class="page-header-icon">
                            <i data-feather="truck"></i>
                        </div>
                        Control Operativo de Carga
                    </h1>
                    <div class="page-header-subtitle">
                        <div class="small mt-1">
                            <span class="fw-500 text-white"> <?php echo diaEspanol(); ?></span> <?php echo fechaSolo(); ?>
                        </div>
                    </div>
                </div>
                <!-- Botón de refresco opcional -->
                <div class="col-xl-4 mt-4 text-end">
                    <button type="button" class="btn btn-yellow btn-sm text-black" onclick="ControlOperativoClienteModule.cargarDatos()">
                        <i data-feather="refresh-cw" class="me-1"></i> Actualizar
                    </button>
                </div>
            </div>
        </div>
    </div>
</header>

<main>
    <div class="container-xxl px-4 mt-n10">
        <!-- Semaforo Operativo -->
        <div class="row gx-4 mb-4">
            <div class="col-xl-2 col-md-4 mb-4" style="width: 20%;">
                <div class="card bg-primary text-white h-100 shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="display-4 fw-bold mb-0" id="card_declarados">0</div>
                                <div class="text-white-75 small text-uppercase fw-500">Contenedores Declarados</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-4" style="width: 20%;">
                <div class="card bg-success text-white h-100 shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="display-4 fw-bold mb-0" id="card_despachados">0</div>
                                <div class="text-white-75 small text-uppercase fw-500">Contenedores Despachados</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-4" style="width: 20%;">
                <div class="card bg-warning text-white h-100 shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="display-4 fw-bold mb-0" id="card_zona_primaria">0</div>
                                <div class="text-white-75 small text-uppercase fw-500">Contenedores Zona Primaria</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-4" style="width: 20%;">
                <div class="card bg-orange text-white h-100 shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="display-4 fw-bold mb-0" id="card_entregados">0</div>
                                <div class="text-white-75 small text-uppercase fw-500">Contenedores Entregados</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-4" style="width: 20%;">
                <div class="card bg-danger text-white h-100 shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="display-4 fw-bold mb-0" id="card_saldo">0</div>
                                <div class="text-white-75 small text-uppercase fw-500">Contenedores Saldo</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dashboard Informativo Superior -->
        <div class="card mb-4">
            <div class="card-header border-bottom-0 bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-primary fw-bold text-uppercase small">Seguimiento Operativo</span>
                    <div class="text-dark small text-uppercase">
                        <span>OT: <b id="header_ot"><?php echo $ot; ?></b></span> |
                        <span>Nave: <b id="header_nave">---</b></span> |
                        <span>Puerto: <b id="header_puerto">---</b></span> |
                        <span>Cliente: <b id="header_cliente">---</b></span>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaControlOperativo">
                        <thead>
                            <tr>
                                <th scope="col">DUS</th>
                                <th scope="col">CONSIGNATARIO</th>
                                <th scope="col">PUERTO DESTINO</th>
                                <th scope="col">ESPECIE</th>
                                <th scope="col">BOOKING</th>
                                <th scope="col">ESPACIO</th>
                                <th scope="col">REFERENCIA</th>
                                <th scope="col">SIGLA (CONT/PAT)</th>
                                <th scope="col">FEC. DESPACHO</th>
                                <th scope="col">ZONA PRIMARIA</th>
                                <th scope="col">FEC. DISPONIBLE</th>
                                <th scope="col">MATRIZ</th>
                                <th scope="col">LATE ARRIVAL</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Datos AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require "includes/footer.php"; ?>