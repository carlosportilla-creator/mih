<?php
// Validar acceso
include 'includes/detacceso.php';
require "includes/header.php";

$url = $_SERVER["REQUEST_URI"];
$largo = strlen($url);
$pos = strripos($url, "-");
$aux = $largo - $pos;
$rest = substr($url, $pos + 1, $aux);
$indice =  $rest;
?>

<section>

    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-0">
        <div class="container-xxl px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="plus-circle"></i></div>
                            Editar Proforma (Solicitud de Fondo)
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="proformas">Panel Proformas</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Editar Proforma</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <main>
        <div class="container-xxl px-4 mt-4">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-plus me-1"></i>
                    Editar Proforma (Solicitud de Fondo)
                </div>
                <div class="card-body">
                    <form id="formProformaUpdate" novalidate>
                        <input type="hidden" id="idProformaEdit" value="<?php echo $indice; ?>">
                        <div class="row gx-3">
                            <div class="col-md-6 mb-3">
                                <label class="small mb-1 is-required">Importador (Cliente)</label>
                                <select class="form-select" id="profCliente" required>
                                    <?php
                                    $opcCli = "";
                                    require "includes/clientes/importacion_clientes_select.php";
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="small mb-1 is-required">Consignante</label>
                                <input type="text" class="form-control" id="profConsignante" placeholder="Nombre del consignante" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="small mb-1 is-required">Moneda</label>
                                <select class="form-select" id="profMoneda" required>
                                    <?php
                                    require "includes/monedas/monedasselect_impo.php";
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="small mb-1 is-required">Valor Total</label>
                                <input type="number" step="0.01" class="form-control" id="profValorTotal" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="small mb-1 is-required">Fecha Emisión</label>
                                <input type="date" class="form-control" id="profFechaEmision" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="small mb-1">Observaciones</label>
                                <textarea class="form-control" id="profObservaciones" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <div>
                                <button type="button" class="btn btn-info d-none" id="btnEmitir" onclick="cambiarEstadoDesdeUpdate('Emitida')">Emitir Proforma</button>
                                <button type="button" class="btn btn-success d-none" id="btnAceptar" onclick="cambiarEstadoDesdeUpdate('Aceptada')">Aceptar Proforma</button>
                                <button type="button" class="btn btn-danger d-none" id="btnRechazar" onclick="cambiarEstadoDesdeUpdate('Rechazada')">Rechazar Proforma</button>
                            </div>
                            <div class="text-end">
                                <a href="proformas" class="btn btn-secondary me-2">Cancelar</a>
                                <button type="button" class="btn btn-primary" id="btnActualizar" onclick="actualizarProformaSubmit()">Actualizar Proforma</button>
                                <a href="#" class="btn btn-success d-none ms-2" id="btnCrearImportacion"><i data-feather="external-link" class="me-2"></i> Crear Importación</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

</section>
<script src="vista/modulos/proformas/proformas.js?v=<?php echo time(); ?>"></script>
<?php require "includes/footer.php"; ?>