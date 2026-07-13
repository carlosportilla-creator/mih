<?php
require "includes/detacceso.php";
require "includes/header.php";
require "includes/fecha_espanol.php";

// Recuperar parámetros amigablemente
$ot = isset($_GET["ot"]) ? $_GET["ot"] : '';
$cliente = isset($_GET["cliente"]) ? $_GET["cliente"] : '';
$inicio = isset($_GET["inicio"]) ? $_GET["inicio"] : '';
$fin = isset($_GET["fin"]) ? $_GET["fin"] : '';
?>

<header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
    <div class="container-xxl px-4">
        <div class="page-header-content pt-4 pb-2">
            <div class="row align-items-center justify-content-between">
                <div class="col-xl-8 mt-4">
                    <h1 class="page-header-title" id="page-header-title">
                        <div class="page-header-icon">
                            <i data-feather="dollar-sign"></i>
                        </div>
                        Control de Gastos
                    </h1>
                    <div class="page-header-subtitle">
                        <div class="small mt-1">
                            <span class="fw-500 text-white"> <?php echo diaEspanol(); ?></span> <?php echo fechaSolo(); ?>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 mt-4 text-end">
                    <button type="button" class="btn btn-yellow btn-sm text-black" onclick="ControlGastosModule.cargarDatos()">
                        <i data-feather="refresh-cw" class="me-1"></i> Actualizar
                    </button>
                    <button type="button" class="btn btn-success btn-sm ms-2" data-export="excel">
                        <i data-feather="download" class="me-1"></i> Excel
                    </button>
                </div>
            </div>
        </div>
    </div>
</header>

<main>
    <div class="container-xxl px-4 mt-n10">
        <!-- Dashboard Informativo -->
        <div class="card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-primary fw-bold text-uppercase small">Resumen de Gastos Operativos</span>
                    <div class="text-dark small text-uppercase">
                        <span>OT: <b id="header_ot"><?php echo htmlspecialchars($ot); ?></b></span>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaControlGastos">
                        <thead>
                            <tr class="bg-light">
                                <th scope="col">ESTADO</th>
                                <th scope="col">DUS</th>
                                <th scope="col">OT</th>
                                <th scope="col">CONCEPTO</th>
                                <th scope="col" class="text-end">CANTIDAD</th>
                                <th scope="col" class="text-end">VALOR</th>
                                <th scope="col">MONEDA</th>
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

<!-- Elementos Ocultos de Contexto (Dashboard -> Cliente) -->
<input type="hidden" id="reporte_cliente" value="<?php echo htmlspecialchars($cliente); ?>">
<input type="hidden" id="reporte_ot" value="<?php echo htmlspecialchars($ot); ?>">
<input type="hidden" id="reporte_inicio" value="<?php echo htmlspecialchars($inicio); ?>">
<input type="hidden" id="reporte_fin" value="<?php echo htmlspecialchars($fin); ?>">

<?php require "includes/footer.php"; ?>
