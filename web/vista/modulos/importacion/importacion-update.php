<?php
require "includes/detacceso.php";
require "includes/header.php";

$url = $_SERVER["REQUEST_URI"];
$array = explode("-", $url);
$idExpediente = $array[2] ?? 0;
?>

<div id="editarExpedienteImportacionBloque">
    <main>
        <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-0">
            <div class="container-xxl px-4">
                <div class="page-header-content">
                    <div class="row align-items-center justify-content-between pt-3">
                        <div class="col-auto mb-3">
                            <h1 class="page-header-title">
                                <div class="page-header-icon"><i data-feather="edit"></i></div>
                                Editar Expediente de Importación
                            </h1>
                        </div>
                        <div class="col-12 col-xl-auto mb-3">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb bg-transparent small m-0">
                                    <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                    <li class="breadcrumb-item"><a href="importacion">Panel Importaciones</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Editar Expediente</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="container-xxl px-4 mt-4">


            <nav class="nav nav-borders">
                <a class="nav-link ms-0 active" id="p1" onclick="toggleNavPanelImportacion('1')" style="cursor: pointer;">Identificación</a>
                <a class="nav-link" id="p2" onclick="toggleNavPanelImportacion('2')" style="cursor: pointer;">Aduana y Comercial</a>
                <a class="nav-link" id="p3" onclick="toggleNavPanelImportacion('3')" style="cursor: pointer;">Logística</a>
                <a class="nav-link" id="p4" onclick="toggleNavPanelImportacion('4')" style="cursor: pointer;">Financiero</a>
                <a class="nav-link" id="p5" onclick="toggleNavPanelImportacion('5')" style="cursor: pointer;">Regulatorio y Seguro</a>
                <a class="nav-link" id="p6" onclick="toggleNavPanelImportacion('6')" style="cursor: pointer;">Solicitudes de Pago</a>
            </nav>
            <hr class="mt-0 mb-4">

            <form id="formImportacion" onsubmit="event.preventDefault(); actualizarImportacion();">
                <input type="hidden" id="impoId" value="<?php echo $idExpediente; ?>">

                <!-- TAB 1: Identificación Principal -->
                <div id="nav1">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row gx-3">
                                <div class="col-md-6 mb-3">
                                    <label class="small mb-1">Proforma (Solicitud de Fondo)</label>
                                    <input type="number" class="form-control" id="impoProforma" placeholder="ID de la Proforma asociada">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="small mb-1 is-required">Importador (Cliente)</label>
                                    <select class="form-select" id="impoRut" required>
                                        <?php
                                        $opcCli = "";
                                        require "includes/clientes/importacion_clientes_select.php";
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="small mb-1 is-required">ETA</label>
                                    <input type="date" class="form-control" id="impoEta" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="small mb-1 is-required">Semana Planificación</label>
                                    <input type="number" class="form-control" id="impoSemana" required>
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
                                        $opcCli = "";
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
                                    <label class="small mb-1">Valor Total</label>
                                    <input type="number" step="0.01" class="form-control" id="impoValorTotal">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="small mb-1">Moneda</label>
                                    <select class="form-select" id="impoMoneda">
                                        <?php
                                        $opcMoneda = "";
                                        require "includes/monedas/monedasselect_impo.php";
                                        ?>
                                    </select>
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
                                        <option value="">Seleccione Tipo de Documento de Transporte</option>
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

                <!-- TAB 4: Financiero -->
                <div id="nav4" style="display: none;">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="mb-3 text-primary">Detalle Financiero</h5>
                            <div class="row gx-3 mb-4">
                                <div class="col-md-3 mb-3">
                                    <label class="small mb-1">Valor CIF (USD)</label>
                                    <input type="number" step="0.01" class="form-control" id="impoValorCif">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="small mb-1">Tributos IVA</label>
                                    <input type="number" step="0.01" class="form-control" id="impoTribIva">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="small mb-1">Tributos Derechos</label>
                                    <input type="number" step="0.01" class="form-control" id="impoTribDerechos">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="small mb-1">Estado de Pago</label>
                                    <select class="form-select" id="impoEstadoPago">
                                        <option value="">Seleccione Estado de Pago</option>
                                        <option value="Pendiente">Pendiente</option>
                                        <option value="Pagado">Pagado</option>
                                        <option value="Anulado">Anulado</option>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="small mb-1">Fecha de Pago</label>
                                    <input type="date" class="form-control" id="impoFechaPago">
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
                                <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaCdas">
                                    <thead>
                                        <tr>
                                            <th>Tipo</th>
                                            <th>Número</th>
                                            <th>Estado</th>
                                            <th>Observaciones</th>
                                            <th class="text-center"><button type="button" class="btn btn-sm btn-primary" onclick="agregarCdaRow()"><i data-feather="plus"></i></button></th>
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


                <!-- NUEVA SECCIÓN: Provisión de Fondos (Remesas) -->
                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-primary"><i data-feather="dollar-sign" class="me-2"></i>Fondos Ingresados (Tesorería)</h5>
                        <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modalProvisionFondos">
                            <i data-feather="plus"></i> Registrar Fondo
                        </button>
                    </div>
                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="table_provision_fondos">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Fecha</th>
                                        <th>Monto (USD/CLP)</th>
                                        <th>Comprobante</th>
                                        <th>Observaciones</th>
                                        <th class="text-center no-sort" style="width: 30px !important;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Carga dinámica por JS -->
                                </tbody>
                            </table>
                        </div>

                        <!-- Resumen Financiero -->
                        <div class="d-flex justify-content-end mt-3">
                            <div class="text-end" style="min-width: 200px;">
                                <h6 class="text-success mb-1 d-flex justify-content-between"><span>Ingresos:</span> <span class="totalFondosIngresados fw-bold">$0.00</span></h6>
                                <h6 class="text-danger mb-1 d-flex justify-content-between"><span>Egresos:</span> <span class="totalFondosPagados fw-bold">$0.00</span></h6>
                                <h5 class="text-primary fw-bold mt-2 border-top pt-2 d-flex justify-content-between"><span>Saldo:</span> <span class="saldoFondosRestante">$0.00</span></h5>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Acciones Globales -->
                <div class="d-flex justify-content-between mb-5 mt-3">
                    <a href="importacion" class="btn btn-outline-dark">Cancelar</a>
                    <button type="submit" class="btn btn-primary" id="btnGuardar">
                        <i data-feather="save" class="me-1"></i> Actualizar Expediente
                    </button>
                </div>

            </form>

            <!-- Pestaña 6: Solicitudes de Pago (Independiente del form global) -->
            <div id="nav6" style="display: none;">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Listado de Pagos del Expediente</span>
                        <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modalNuevaSolicitudPago">
                            <i data-feather="plus" class="me-1"></i> Nueva Solicitud
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tablaPagosImpo" class="table table-bordered table-striped small text-truncate" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th style="width: 30px;">ID</th>
                                        <th>Proveedor</th>
                                        <th>Servicio</th>
                                        <th style="width: 30px;">Monto</th>
                                        <th style="width: 30px;">Moneda</th>
                                        <th style="width: 30px;">Estado</th>
                                        <th style="width: 30px;">Fecha</th>
                                        <th class="no-sort" style="width: 30px;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Cargado por AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>
</div>

<!-- Modal Nueva Solicitud de Pago -->
<div class="modal fade" id="modalNuevaSolicitudPago" tabindex="-1" aria-labelledby="modalNuevaSolicitudPagoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalNuevaSolicitudPagoLabel">Nueva Solicitud de Pago</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formNuevaSolicitudPagoImpo">
                <div class="modal-body">
                    <div class="row gx-3">
                        <div class="col-md-12 mb-3">
                            <label class="small mb-1">Proveedor del Servicio</label>
                            <select class="form-select" id="pagoImpoProveedor" required>
                                <option value="">Seleccione Proveedor</option>
                                <?php require "includes/proveedores/importacion_proveedores_select.php"; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row gx-3 mb-3">
                        <div class="col-md-4">
                            <label class="small mb-1">Banco</label>
                            <select class="form-select" id="pagoImpoBanco" required disabled>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="small mb-1">Tipo de Cuenta</label>
                            <select class="form-select" id="pagoImpoTipoCuenta" required disabled>
                                <option value="">Seleccione Tipo</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="small mb-1">N° de Cuenta</label>
                            <select class="form-select" id="pagoImpoCuenta" required disabled>
                                <option value="">Seleccione Cuenta</option>
                            </select>
                        </div>
                    </div>
                    <div class="row gx-3 mb-3">
                        <div class="col-md-4">
                            <label class="small mb-1">Servicio</label>
                            <select class="form-select" id="pagoImpoServicio" required>
                                <option value="">Seleccione Servicio</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="small mb-1">Tipo Servicio</label>
                            <select class="form-select" id="pagoImpoTiposervicio" required>
                                <option value="">Seleccione Tipo</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="small mb-1">Cantidad</label>
                            <input type="number" step="0.01" class="form-control" id="pagoImpoCantidad" required>
                        </div>
                    </div>
                    <div class="row gx-3 mb-3">
                        <div class="col-md-12">
                            <label class="small mb-1">Monto</label>
                            <input type="number" step="0.01" class="form-control" id="pagoImpoMonto" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="small mb-1">Observaciones</label>
                        <textarea class="form-control" id="pagoImpoObservaciones" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary" id="btnGuardarPagoImpo">Guardar Pago</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Provisión de Fondos -->
<div class="modal fade" id="modalProvisionFondos" tabindex="-1" aria-labelledby="modalProvisionFondosLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalProvisionFondosLabel">Registrar Ingreso de Fondos</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formProvisionFondos">
                    <div class="mb-3">
                        <label for="fondoMonto" class="form-label is-required">Monto</label>
                        <input type="number" step="0.01" class="form-control" id="fondoMonto" required>
                    </div>
                    <div class="mb-3">
                        <label for="fondoComprobante" class="form-label">Comprobante (Archivo adjunto)</label>
                        <input type="file" class="form-control" id="fondoComprobante" accept=".pdf,.png,.jpg,.jpeg">
                    </div>
                    <div class="mb-3">
                        <label for="fondoObservaciones" class="form-label">Observaciones</label>
                        <textarea class="form-control" id="fondoObservaciones" rows="2"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="guardarProvisionFondo()">Guardar Registro</button>
            </div>
        </div>
    </div>
</div>

<script>
    window.addEventListener("load", function() {
        let id = document.getElementById("impoId").value;
        if (id > 0) {
            cargarDatosImportacion(id, false);
        }
    });
</script>
<?php require "includes/footer.php"; ?>