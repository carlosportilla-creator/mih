<?php
require "includes/detacceso.php";
require "includes/header.php";
$dos = "";
$url = $_SERVER["REQUEST_URI"];
$largo = strlen($url);
$pos = strripos($url, "-");
$aux = $largo - $pos;
$rest = substr($url, $pos + 1, $aux);
$indice =  $rest;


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
                            Panel Liquidacion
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

    <div class="container-xxl px-4 mt-n10" id="contenido-a-exportar">
        <div class="card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between">
                    <span>Tabla Detalle Honorarios:</span>
                    <div class="text-dark small">
                        <span>Manifiesto: <?php echo $dos; ?></span> | <span id="nombrepuerto">Puerto Embarque: </span> | <span id="nombrenave">Nave: </span>
                    </div>
                </div>
            </div>
            <input type="hidden" id="indice" value="<?php echo $indice; ?>">
            <input type="hidden" id="estadodolar">
            <div class="card-body">
                <div class="table-responsive" id="tablaItemsHonorariosDspX1">
                    <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaItemsHonorarios">
                        <thead>
                            <tr>
                                <th scope="col" style="width: 10px;">ID</th>
                                <th scope="col" style="width: 30px;">TIPO</th>
                                <th scope="col">Puerto Embarque</th>
                                <th scope="col" style="width: 10px;">Referencia</th>
                                <th scope="col" style="width: 30px;">DUS</th>
                                <th scope="col">Especie</th>
                                <th scope="col" style="width: 10px;">Tarifa</th>
                                <th scope="col" style="width: 10px;">Cajas</th>
                                <th scope="col" style="width: 10px;">Pallets</th>
                                <th scope="col" style="width: 10px;">Total Agente</th>
                                <th scope="col" style="width: 10px;">Honorarios</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                <div class="table-responsive" id="tablaItemsHonorariosDspX2">
                    <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaItemsServicios">
                        <thead>
                            <tr>
                                <th scope="col" style="width: 10px;">ID</th>
                                <th scope="col" style="width: 10px;">Ref. Exportador</th>
                                <th scope="col" style="width: 30px;">Servicio</th>
                                <th scope="col">Documento</th>

                                <th scope="col" style="width: 30px;">CANTIDAD</th>
                                <th scope="col">VALOR</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

                <div class="col-12">
                    <div class="row justify-content-end">

                        <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4" style="display: none;" id="dsptot01">
                            <ul class="list-group">
                                <li class="list-group-item d-flex justify-content-between align-items-center py-0">
                                    <label for="totalcajas" class="form-label w-50 mt-2">Total Cajas:</label>
                                    <input type="text" readonly class="form-control-plaintext text-end w-50" id="dsp-totalcajas" value="0">
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-0">
                                    <label for="totalpallets" class="form-label w-50 mt-2">Total Pallets:</label>
                                    <input type="text" readonly class="form-control-plaintext text-end w-50" id="dsp-totalpallets" value="0">
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-0">
                                    <label for="totalagente" class="form-label w-50 mt-2">Total Agente:</label>
                                    <input type="text" readonly class="form-control-plaintext text-end w-50" id="dsp-totalagente" value="0">
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-0">
                                    <label for="totalhonorarios" class="form-label w-50 mt-2">Total Honorarios:</label>
                                    <input type="text" readonly class="form-control-plaintext text-end w-50" id="dsp-totalhonorarios" value="0">
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-0">
                                    <label for="iva" class="form-label w-50 mt-2">IVA (19%):</label>
                                    <input type="text" readonly class="form-control-plaintext text-end w-50" id="dsp-iva" value="0">
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-0">
                                    <label for="total" class="form-label w-50 mt-2">Total:</label>
                                    <input type="text" readonly class="form-control-plaintext text-end w-50" id="dsp-total" value="0">
                                </li>
                            </ul>
                        </div>

                        <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4" style="display: none;" id="dsptot02">
                            <ul class="list-group">
                                <li class="list-group-item d-flex justify-content-between align-items-center py-0">
                                    <label for="totalcajas" class="form-label w-50 mt-2">Total Afecto:</label>
                                    <input type="text" readonly class="form-control-plaintext text-end w-50" id="dsp-totalserv" value="0">
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-0">
                                    <label for="totalpallets" class="form-label w-50 mt-2">Total Exento:</label>
                                    <input type="text" readonly class="form-control-plaintext text-end w-50" id="dsp-" value="0">
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-0">
                                    <label for="totalagente" class="form-label w-50 mt-2">I.V.A.:</label>
                                    <input type="text" readonly class="form-control-plaintext text-end w-50" id="dsp-ivaserv" value="0">
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-0">
                                    <label for="totalhonorarios" class="form-label w-50 mt-2">Desembolsos:</label>
                                    <input type="text" readonly class="form-control-plaintext text-end w-50" id="dsp-totalhonorarios" value="0">
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-0">
                                    <label for="iva" class="form-label w-50 mt-2">Total Factura:</label>
                                    <input type="text" readonly class="form-control-plaintext text-end w-50" id="dsp-totserv" value="0">
                                </li>

                            </ul>
                        </div>
                    </div>
                </div>
            </div>


            <div class="card-footer d-flex justify-content-between">
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-dark" onclick="window.location.href='liquidacion'">
                        <i data-feather="arrow-left" class="me-2"></i> Return Back
                    </button>
                    <button onclick="btnReversarLiquidacion(<?php echo $indice; ?>);" class="btn btn-danger me-2">
                        <i data-feather="rotate-ccw" class="me-2"></i> Reversar Liquidación
                    </button>
                </div>
                <div class="d-flex gap-2">
                    <button id="btnImprimirDatosInstructivo" onclick="imprimirLiq();" class="btn btn-blue">
                        <i data-feather="download" class="me-2"></i> Descargar PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Detalle Contenedor Modal -->
    <div class="modal fade" id="detalleModalContainer" tabindex="-1" aria-labelledby="detalleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="observacionModalLabel">DETALLE CONTAINER</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-bordered small text-truncate" style="width: 100%">
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">DUS</th>
                                    <th scope="col">Puerto Embarque</th>
                                    <th scope="col">Referencia</th>
                                    <th scope="col">Especie</th>
                                    <th scope="col">Tarifa</th>
                                    <th scope="col">Cajas</th>
                                    <th scope="col">Pallets</th>
                                </tr>
                            </thead>



                            <tbody id="tablaDetalleContainer">

                            </tbody>
                        </table>
                    </div>
                </div>
                <footer class="modal-footer d-block">
                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <!--button class="btn btn-dark" type="button" onclick="">IMPRIMIR</button -->
                    </div>
                </footer>
            </div>
        </div>
    </div>

    <div class="invoice" id="base" style="display: none;">
        <div class="container p-4" style="max-width: 1200px; background-color: #ffffff; box-shadow: 0 0 10px rgba(0,0,0,0.08); margin: 15px auto;">

            <!-- Company / Broker Owner Header Block -->
            <div class="row mb-3 border-bottom pb-3" id="liquidacion-header-block">
                <div class="col-12 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-3">
                        <img src="<?php echo htmlspecialchars(($base_url ?? '') . ($emisorLogo ?? '/assets/images/logo-mih.png'), ENT_QUOTES, 'UTF-8'); ?>" crossorigin="anonymous" alt="Logo" style="width: 80px; height: auto;" id="liq-header-logo">
                        <div class="liq-header-company-info" style="font-size: 11px; line-height: 1.4;">
                            <strong style="font-size: 16px; color: #000;" id="liq-header-title"><?php echo htmlspecialchars($emisorTitle ?? '', ENT_QUOTES, 'UTF-8'); ?></strong><br>
                            <span id="liq-header-rut"><?php echo htmlspecialchars($emisorRut ?? '', ENT_QUOTES, 'UTF-8'); ?></span><br>
                            <span id="liq-header-address"><?php echo htmlspecialchars($emisorAddress ?? '', ENT_QUOTES, 'UTF-8'); ?></span><br>
                            <span id="liq-header-phone"><?php echo htmlspecialchars($emisorPhone ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                    </div>
                    <div class="liq-header-doc-box text-center border p-2" style="min-width: 180px; border-color: #000 !important; border-radius: 4px; background: #fff;">
                        <h5 class="fw-bold mb-0 text-uppercase" style="font-size: 13px; color: #000;" id="liq-header-doc-type">LIQUIDACIÓN DE FACTURA</h5>
                        <div class="fw-bold" style="font-size: 20px; color: #000;" id="liq-header-doc-num">N° --</div>
                    </div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-12 text-center border-bottom pb-2 mb-3">
                    <h4 class="fw-bold text-uppercase mb-0" style="display: none;" id="tit01">Detalle de Honorarios</h4>
                    <h4 class="fw-bold text-uppercase mb-0" style="display: none;" id="tit02">Detalle de Servicios</h4>
                </div>
            </div>

            <div class="row mb-3 g-2">
                <div class="col-md-8">
                    <div class="card border h-100" style="border-color: #ddd !important;">
                        <div class="card-body p-3">
                            <div class="row g-2">
                                <div class="col-4">
                                    <span class="fw-bold" style="font-size: 10px;">Exportador:</span>
                                </div>
                                <div class="col-8">
                                    <span style="font-size: 10px;" id="dspexportador"></span>
                                </div>
                                <div class="col-4">
                                    <span class="fw-bold" style="font-size: 10px;">Nave:</span>
                                </div>
                                <div class="col-8">
                                    <span style="font-size: 10px;" id="dspnave"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border h-100" style="border-color: #ddd !important;">
                        <div class="card-body p-3">
                            <div class="row g-2">
                                <div class="col-4">
                                    <span class="fw-bold" style="font-size: 10px;">Fecha Zarpe:</span>
                                </div>
                                <div class="col-8">
                                    <span style="font-size: 10px;" id="dspfecha"></span>
                                </div>
                                <div class="col-4">
                                    <span class="fw-bold" style="font-size: 10px;">Factura Nº:</span>
                                </div>
                                <div class="col-8">
                                    <span style="font-size: 10px;" id="dspfactura"></span>
                                </div>
                                <div class="col-4">
                                    <span class="fw-bold" style="font-size: 10px;">T/C:</span>
                                </div>
                                <div class="col-8">
                                    <span style="font-size: 10px;" id="dspdolar"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-12">
                    <div class="card border" style="border-color: #ddd !important;">
                        <div class="card-header bg-white py-2 border-bottom">
                            <h6 class="mb-0 fw-bold" style="font-size: 11px;">DETALLE DE SERVICIOS</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered align-middle mb-0" style="font-size: 10px;" id="tablaDetalleHonorariosimp">
                                    <thead class="bg-light" style="display: none;" id="tab01">
                                        <tr class="text-center" style="font-size: 9px;">
                                            <th class="fw-bold py-2">DUS</th>
                                            <th class="fw-bold py-2">Puerto Embarque</th>
                                            <th class="fw-bold py-2">Ref.</th>
                                            <th class="fw-bold py-2">Especie</th>
                                            <th class="fw-bold py-2">Tarifa</th>
                                            <th class="fw-bold py-2">Cajas</th>
                                            <th class="fw-bold py-2">Pallets</th>
                                            <th class="fw-bold py-2">Agente</th>
                                            <th class="fw-bold py-2">H.O.</th>
                                        </tr>
                                    </thead>
                                    <tbody id="impdet2"></tbody>
                                    <thead style="display: none;" id="tab02">
                                        <tr style="font-size: 9px;">
                                            <th scope="col">ID</th>
                                            <th scope="col">Ref. Exportador</th>
                                            <th scope="col">Servicio</th>
                                            <th scope="col">Documento</th>
                                            <th scope="col">CANTIDAD</th>
                                            <th scope="col">VALOR</th>

                                        </tr>
                                    </thead>
                                    <tbody id="impdet"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-2">
                <div class="col-md-7 col-lg-8">
                    <div class="card border h-100" style="border-color: #ddd !important;">
                        <div class="card-body p-3">
                            <h6 class="fw-bold mb-2" style="font-size: 11px;">OBSERVACIONES</h6>
                            <table class="table table-sm table-bordered mb-0" style="font-size: 12px;">
                                <thead>
                                    <tr class="bg-light">
                                        <th class="fw-bold" style="width: 50%;">Referencia</th>
                                        <th class="fw-bold" style="width: 50%;">Despacho</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td id="dspreferencia"></td>
                                        <td id="dspdespacho"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-5 col-lg-4">
                    <div class="card border" style="border-color: #ddd !important;">
                        <div class="card-header bg-white py-2 border-bottom">
                            <h6 class="mb-0 fw-bold" style="font-size: 11px;">RESUMEN DE TOTALES</h6>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-sm table-bordered mb-0" style="font-size: 10px;display: none;" id="tot01">
                                <tbody>
                                    <tr>
                                        <td class="fw-bold py-2 ps-3">Total Cajas:</td>
                                        <td class="text-end py-2 pe-3" id="dsp-totalcajas2"></td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold py-2 ps-3">Total Pallets:</td>
                                        <td class="text-end py-2 pe-3" id="dsp-totalpallets2"></td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold py-2 ps-3">Agente:</td>
                                        <td class="text-end py-2 pe-3" id="dsp-totalagente2"></td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold py-2 ps-3">Honorarios:</td>
                                        <td class="text-end py-2 pe-3" id="dsp-totalhonorarios2"></td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold py-2 ps-3">IVA (19%):</td>
                                        <td class="text-end py-2 pe-3" id="dsp-iva2"></td>
                                    </tr>
                                    <tr class="border-top-2">
                                        <td class="fw-bold py-2 ps-3">TOTAL:</td>
                                        <td class="text-end fw-bold py-2 pe-3" id="dsp-total2"></td>
                                    </tr>
                                </tbody>
                            </table>

                            <table class="table table-sm table-bordered mb-0" style="font-size: 10px; display: none;" id="tot02">
                                <tbody>
                                    <tr>
                                        <td class="fw-bold py-2 ps-3">Total :</td>
                                        <td class="text-end py-2 pe-3" id="dsp-totalserv2"></td>
                                    </tr>
                                    <!--tr>
                                        <td class="fw-bold py-2 ps-3">Total Exento:</td>
                                        <td class="text-end py-2 pe-3" id="dsp-totalpallets2"></td>
                                    </tr-->
                                    <tr>
                                        <td class="fw-bold py-2 ps-3">I.V.A.:</td>
                                        <td class="text-end py-2 pe-3" id="dsp-ivaserv2"></td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold py-2 ps-3">Desembolsos:</td>
                                        <td class="text-end py-2 pe-3" id="dsp-totalhonorarios2"></td>
                                    </tr>
                                    <tr class="border-top-2">
                                        <td class="fw-bold py-2 ps-3">TOTAL:</td>
                                        <td class="text-end fw-bold py-2 pe-3" id="dsp-totserv2"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</main>

<script>
    window.addEventListener("load", function() {
        dspdetalle();
    });
</script>

<?php require "includes/footer.php"; ?>