<?php
require "includes/detacceso.php";
require "includes/header.php";

$url = $_SERVER["REQUEST_URI"];
$array = explode("-", $url);
$idExpediente = $array[2] ?? 0;
?>

<div id="verExpedienteImportacionBloque">
    <main>
        <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-0">
            <div class="container-xxl px-4">
                <div class="page-header-content">
                    <div class="row align-items-center justify-content-between pt-3">
                        <div class="col-auto mb-3">
                            <h1 class="page-header-title">
                                <div class="page-header-icon"><i data-feather="eye"></i></div>
                                Ver Expediente de Importación
                            </h1>
                        </div>
                        <div class="col-12 col-xl-auto mb-3">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb bg-transparent small m-0">
                                    <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                    <li class="breadcrumb-item"><a href="importacion">Panel Importaciones</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Ver Expediente</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="container-xxl px-4 mt-4">


            <nav class="nav nav-borders">
                <a class="nav-link ms-0 active" id="p1" onclick="toggleNavPanelImportacion('1')" style="cursor: pointer;">Identificación Principal</a>
                <a class="nav-link" id="p2" onclick="toggleNavPanelImportacion('2')" style="cursor: pointer;">Aduana y Comercial</a>
                <a class="nav-link" id="p3" onclick="toggleNavPanelImportacion('3')" style="cursor: pointer;">Logística</a>
                <a class="nav-link" id="p4" onclick="toggleNavPanelImportacion('4')" style="cursor: pointer;">Financiero</a>
                <a class="nav-link" id="p5" onclick="toggleNavPanelImportacion('5')" style="cursor: pointer;">Regulatorio y Seguro</a>
            </nav>
            <hr class="mt-0 mb-4">

            <form id="formImportacion" onsubmit="event.preventDefault();">
                <input type="hidden" id="impoId" value="<?php echo $idExpediente; ?>">

                <!-- TAB 1: Identificación Principal -->
                <div id="nav1">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row gx-3">
                                <div class="col-md-6 mb-3">
                                    <label class="small mb-1">Importador (Cliente)</label>
                                    <select class="form-select" id="impoRut" disabled>
                                        <?php
                                        $opcCli = "";
                                        require "includes/clientes/importacion_clientes_select.php";
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="small mb-1">ETA</label>
                                    <input type="date" class="form-control" id="impoEta" readonly>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="small mb-1">Semana Planificación</label>
                                    <input type="number" class="form-control" id="impoSemana" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: Aduana y Comercial -->
                <div id="nav2" style="display: none;">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="mb-3 text-primary">Información Aduanera</h5>
                            <div class="row gx-3 mb-4">
                                <div class="col-md-4 mb-3">
                                    <label class="small mb-1">Número DI</label>
                                    <input type="text" class="form-control" id="impoDI" readonly>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="small mb-1">Agente de Aduana</label>
                                    <select class="form-select" id="impoAgenteAduana" disabled>
                                        <?php
                                        $opcCli = "";
                                        require "includes/agents/agentsselect_impo.php";
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="small mb-1">Fecha Aceptación DIN</label>
                                    <input type="date" class="form-control" id="impoFechaDin" readonly>
                                </div>
                            </div>

                            <h5 class="mb-3 text-primary">Información Comercial</h5>
                            <div class="row gx-3">
                                <div class="col-md-4 mb-3">
                                    <label class="small mb-1">Invoice</label>
                                    <input type="text" class="form-control" id="impoInvoice" readonly>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="small mb-1">Valor Total</label>
                                    <input type="number" class="form-control" id="impoValorTotal" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="small mb-1">Consignante</label>
                                    <input type="text" class="form-control" id="impoConsignante" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="small mb-1">Incoterm (Cláusula Venta)</label>
                                    <select class="form-select" id="impoIntercom" disabled>
                                        <?php
                                        $opcClausulaVentaTran = 0;
                                        require "includes/clausulasventa/clausulasventaselect_impo.php";
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 3: Logística -->
                <div id="nav3" style="display: none;">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row gx-3">
                                <div class="col-md-3 mb-3">
                                    <label class="small mb-1">Tipo Doc.</label>
                                    <input type="text" class="form-control" id="impoTipoDoc" readonly>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="small mb-1">Número Doc. Transporte</label>
                                    <input type="text" class="form-control" id="impoNumDocTrans" readonly>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="small mb-1">Nave</label>
                                    <input type="text" class="form-control" id="impoNave" readonly>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="small mb-1">Tipo Bulto</label>
                                    <select class="form-select" id="impoTipoCarga" disabled>
                                        <?php
                                        require "includes/tipobulto/tipobultoselect_impo.php";
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 4: Financiero -->
                    <div id="nav4" style="display: none;">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="mb-3 text-primary">Detalle Financiero</h5>
                                <div class="row gx-3 mb-4">
                                    <div class="col-md-3 mb-3">
                                        <label class="small mb-1">Valor CIF (USD)</label>
                                        <input type="number" step="0.01" class="form-control" id="impoValorCif" readonly>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="small mb-1">Tributos IVA</label>
                                        <input type="number" step="0.01" class="form-control" id="impoTribIva" readonly>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="small mb-1">Tributos Derechos</label>
                                        <input type="number" step="0.01" class="form-control" id="impoTribDerechos" readonly>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="small mb-1">Estado de Pago</label>
                                        <select class="form-select" id="impoEstadoPago" disabled>
                                            <option value="Pendiente">Pendiente</option>
                                            <option value="Pagado">Pagado</option>
                                            <option value="Anulado">Anulado</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="small mb-1">Fecha de Pago</label>
                                        <input type="date" class="form-control" id="impoFechaPago" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 5: Regulatorio y Seguro -->
                    <div id="nav5" style="display: none;">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="mb-3 text-primary">Información Regulatoria (CDA)</h5>
                                <div class="table-responsive mb-4">
                                    <table class="table table-bordered table-sm" id="tablaCdas">
                                        <thead>
                                            <tr>
                                                <th>Tipo</th>
                                                <th>Número</th>
                                                <th>Estado</th>
                                                <th>Observaciones</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbodyCdas">
                                            <!-- Filas dinámicas -->
                                        </tbody>
                                    </table>
                                </div>

                                <h5 class="mb-3 text-primary mt-4">Póliza de Seguro</h5>
                                <div class="row gx-3">
                                    <div class="col-md-3 mb-3">
                                        <label class="small mb-1">¿Tiene Póliza?</label>
                                        <select class="form-select" id="impoTienePoliza" disabled>
                                            <option value="1">Sí</option>
                                            <option value="0">No (Teórico)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3" id="bloqueValorPoliza" style="display: none;">
                                        <label class="small mb-1" id="lblValorPoliza">Valor Póliza</label>
                                        <input type="number" step="0.01" class="form-control" id="impoValorPoliza" readonly>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="small mb-1">Número Póliza</label>
                                        <input type="text" class="form-control" id="impoNumPoliza" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Acciones Globales -->
                    <div class="d-flex justify-content-between mb-5 mt-3">
                        <a href="importacion" class="btn btn-outline-dark">Volver al Listado</a>
                        <a href="importacion-update-<?php echo $idExpediente; ?>" class="btn btn-primary">
                            <i data-feather="edit" class="me-1"></i> Editar
                        </a>
                    </div>

            </form>
        </div>
    </main>
</div>

<script>
    window.addEventListener("load", function() {
        let id = document.getElementById("impoId").value;
        if (id > 0) {
            cargarDatosImportacion(id, true);
        }
    });
</script>
<?php require "includes/footer.php"; ?>