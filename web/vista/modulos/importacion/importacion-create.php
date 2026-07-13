<?php
require "includes/detacceso.php";
require "includes/header.php";

$url = $_SERVER["REQUEST_URI"];
$largo = strlen($url);
$pos = strripos($url, "-");
$aux = $largo - $pos;
$rest = substr($url, $pos + 1, $aux);
$indice =  $rest;
if ($indice === "create") {
    $indice = ""; // Si no hay ID en la URL
}
?>

<div id="nuevoExpedienteImportacionBloque">
    <main>
        <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-0">
            <div class="container-xxl px-4">
                <div class="page-header-content">
                    <div class="row align-items-center justify-content-between pt-3">
                        <div class="col-auto mb-3">
                            <h1 class="page-header-title">
                                <div class="page-header-icon"><i data-feather="plus-circle"></i></div>
                                Crear Expediente de Importación
                            </h1>
                        </div>
                        <div class="col-12 col-xl-auto mb-3">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb bg-transparent small m-0">
                                    <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                    <li class="breadcrumb-item"><a href="importacion">Panel Importaciones</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Crear Expediente</li>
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
                <a class="nav-link" id="p4" onclick="toggleNavPanelImportacion('4')" style="cursor: pointer;">Regulatorio y Seguro</a>
            </nav>
            <hr class="mt-0 mb-4">

            <form id="formImportacion" onsubmit="event.preventDefault(); guardarImportacion();">
                <input type="hidden" id="idProformaPre" value="<?php echo $indice; ?>">

                <!-- TAB 1: Identificación Principal -->
                <div id="nav1">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row gx-3">
                                <div class="col-md-6 mb-3">
                                    <label class="small mb-1 is-required">Proforma Aprobada (Origen)</label>
                                    <select class="form-select" id="impoProforma" required onchange="cargarDatosDeProforma(this.value)">
                                        <option value="">Cargando proformas...</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="small mb-1 is-required">Importador (Cliente)</label>
                                    <select class="form-select" id="impoRut" required disabled>
                                        <option value="">Seleccione a través de la Proforma...</option>
                                        <?php
                                        $opcCli = "";
                                        require "includes/clientes/importacion_clientes_select.php";
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="small mb-1 is-required">ETA</label>
                                    <input type="date" class="form-control" id="impoEta" min="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="small mb-1 is-required">Semana Planificación</label>
                                    <input type="number" class="form-control" id="impoSemana" value="<?php echo intval(date('W')); ?>" min="1" max="53" required>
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
                                    <input type="text" class="form-control" id="impoDI">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="small mb-1">Agente de Aduana</label>
                                    <select class="form-select" id="impoAgenteAduana" disabled>
                                        <?php
                                        $opcAgente = 1;
                                        require "includes/agents/agentsselect_impo.php";
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="small mb-1">Fecha Aceptación DIN</label>
                                    <input type="date" class="form-control" id="impoFechaDin">
                                </div>
                            </div>

                            <h5 class="mb-3 text-primary">Información Comercial</h5>
                            <div class="row gx-3">
                                <div class="col-md-4 mb-3">
                                    <label class="small mb-1">Invoice</label>
                                    <input type="text" class="form-control" id="impoInvoice">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="small mb-1">Valor FOB</label>
                                    <input type="number" step="0.01" class="form-control" id="impoValorFob" onkeyup="calcularSeguroTeorico()">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="small mb-1">Valor Total (De Proforma)</label>
                                    <input type="number" step="0.01" class="form-control" id="impoValorTotal" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="small mb-1">Consignante</label>
                                    <input type="text" class="form-control" id="impoConsignante" placeholder="Nombre del consignante">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="small mb-1">Incoterm (Cláusula Venta)</label>
                                    <select class="form-select" id="impoIntercom">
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
                                    <select class="form-select" id="impoTipoDoc">
                                        <option value="BL">BL</option>
                                        <option value="CRT">CRT</option>
                                        <option value="AWB">AWB</option>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="small mb-1">Número Doc. Transporte</label>
                                    <input type="text" class="form-control" id="impoNumDocTrans">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="small mb-1">Nave</label>
                                    <input type="text" class="form-control" id="impoNave">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="small mb-1">Tipo Bulto</label>
                                    <select class="form-select" id="impoTipoCarga">
                                        <?php
                                        require "includes/tipobulto/tipobultoselect_impo.php";
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 4: Regulatorio y Seguro -->
                <div id="nav4" style="display: none;">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="mb-3 text-primary">Información Regulatoria (CDA)</h5>
                            <div class="table-responsive mb-4">
                                <table class="table table-bordered table-striped small text-truncate" style="width: 100%;" id="tablaCdas">
                                    <thead>
                                        <tr>
                                            <th>Tipo</th>
                                            <th>Número</th>
                                            <th>Estado</th>
                                            <th>Observaciones</th>
                                            <th class="text-center"><button type="button" class="btn btn-sm btn-primary" onclick="agregarCdaRow()"><i data-feather="plus"></i> AGREGAR</button></th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodyCdas">
                                        <!-- Filas dinámicas -->
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="mb-3 text-primary">Información Seguro</h5>
                            <div class="row gx-3">
                                <div class="col-md-3 mb-3">
                                    <label class="small mb-1">¿Tiene Póliza?</label>
                                    <select class="form-select" id="impoTienePoliza" onchange="togglePolizaInput()">
                                        <option value="1">Sí</option>
                                        <option value="0" selected>No (Teórico)</option>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3" id="bloqueValorPoliza" style="display: none;">
                                    <label class="small mb-1" id="lblValorPoliza">Valor Póliza</label>
                                    <input type="number" step="0.01" class="form-control" id="impoValorPoliza" readonly>
                                </div>
                                <div class="col-md-3 mb-3" id="bloquePorcentajeTeorico">
                                    <label class="small mb-1">% Seguro Teórico</label>
                                    <input type="number" step="0.01" class="form-control" id="impoPorcentajeTeorico" value="2.00" onchange="calcularSeguroTeorico()">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="small mb-1">Número Póliza</label>
                                    <input type="text" class="form-control" id="impoNumPoliza">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="small mb-1">Detalle</label>
                                    <input type="text" class="form-control" id="impoDetallePoliza">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Acciones Globales -->
                <div class="d-flex justify-content-between mb-5 mt-3">
                    <a href="importacion" class="btn btn-outline-dark">Cancelar</a>
                    <button type="submit" class="btn btn-primary" id="btnGuardar">
                        <i data-feather="save" class="me-1"></i> Guardar Expediente
                    </button>
                </div>

            </form>
        </div>
    </main>
</div>

<?php require "includes/footer.php"; ?>