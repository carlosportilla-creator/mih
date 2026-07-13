<?php
require "includes/detacceso.php";
require "includes/header.php";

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
                            Panel Honorarios
                        </h1>
                        <div class="page-header-subtitle">
                            <div class="small">
                                <span class="fw-500 text-white"> <?php echo date('l', time()); ?></span> <?php echo date('j F Y', time()); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 mt-4 text-end">
                        <a class="btn btn-sm btn-light text-primary" onclick="btnprocesarliquidacion()"><i data-feather="plus" class="me-1"></i>Procesar Liquidacion </a>
                    </div>
                </div>
                <nav class="mt-3 rounded" aria-label="breadcrumb">
                    <ol class="breadcrumb px-3 py-2 rounded mb-0">
                        <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="ordentrabajo">Panel OTs</a></li>
                        <li class="breadcrumb-item"><a href="ordentrabajo-update-<?php echo $uno; ?>">OT: <?php echo $uno; ?></a></li>
                        <li class="breadcrumb-item"><a href="liquidacion-honorarios">Panel Honorarios</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Detalle Honorarios</li>
                    </ol>
                </nav>
            </div>
        </div>
    </header>

    <div class="container-xxl px-4 mt-n10">
        <div class="card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between">
                    <span>Tables Detalle Honorarios</span>
                    <div class="text-dark small">
                        <span>OT: <?php echo $uno; ?></span> | <span>Manifiesto: <?php echo $dos; ?></span> | <span id="puertosalida">Puerto Salida: </span> | <span id="nombrenave">Nave: </span>
                    </div>
                </div>
            </div>
            <input type="hidden" id="indice" value="<?php echo $indice; ?>">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered small text-truncate" style="width: 100%" id="tablaDetalleHonorarios">
                        <thead>
                            <tr>
                                <th scope="col" style="width: 30px;">ID</th>
                                <th scope="col" style="width: 30px;">DUS</th>
                                <th scope="col" style="width: 30px;">TIPO</th>
                                <th scope="col">Puerto Embarque</th>
                                <th scope="col" style="width: 50px;">Referencia</th>
                                <th scope="col">Especie</th>
                                <th scope="col" style="width: 50px;">Tarifa</th>
                                <th scope="col" style="width: 50px;">Cajas</th>
                                <th scope="col" style="width: 50px;">Pallets</th>
                                <th scope="col" style="width: 50px;">Agente</th>
                                <th scope="col" style="width: 50px;">Honorarios</th>
                                <th scope="col" class="no-sort"><center><input type="checkbox" id="checkAllHonorarios" onchange="toggleSelectAllHonorarios(this)"></center></th>
                            </tr>

                        </thead>

                        <tbody>


                        </tbody>
                    </table>
                </div>

            </div>

            <div class="row">

                <div class="col-12">

                </div>
                <!--div class="col-2">Tarifa</div>
                      <div class="col-2"><input type="text"  class="form-control" id="dsp-tarifa" value="0" disabled></div>
                      <div class="col-8"></div-->
                <!-- <div class="col-2">Total Cajas</div>
                <div class="col-2"><input type="text" class="form-control" id="dsp-totalcajas" value="0" disabled></div>
                <div class="col-8"></div>
                <div class="col-2">Total Pallets</div>
                <div class="col-2"><input type="text" class="form-control" id="dsp-totalpallets" value="0" disabled></div>
                <div class="col-8"></div>
                <div class="col-2">Total Agente</div>
                <div class="col-2"><input type="text" class="form-control" id="dsp-totalagente" value="0" disabled></div>

                <div class="col-8"></div>
                <div class="col-2">Total Honorarios</div>
                <div class="col-2"><input type="text" class="form-control" id="dsp-totalhonorarios" value="0" disabled></div>

                <div class="col-8"></div>
                <div class="col-2">IVA</div>
                <div class="col-2"><input type="text" class="form-control" id="dsp-iva" value="0" disabled></div>

                <div class="col-8"></div>
                <div class="col-2">TOTAL</div>
                <div class="col-2"><input type="text" class="form-control" id="dsp-total" value="0" disabled></div> -->

                <div class="col-12">

                </div>
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-header">Total Liquidacion Honorario</div>
            <div class="card-body">
                <div class="table-responsive">
                    <!--table class="table table-bordered small text-truncate" style="width: 100%">
                        <thead>
                            <tr>

                                <th scope="col">Total Cajas</th>
                                <th scope="col">Total Pallets</th>
                                <th scope="col">Total Agente</th>
                                <th scope="col">Total Honorarios</th>
                                <th scope="col">IVA</th>
                                <th scope="col">TOTAL</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>


                                <td>
                                    <input type="text" class="form-control-plaintext" id="dsp-totalcajas" value="0" disabled>
                                </td>
                                <td>
                                    <input type="text" class="form-control-plaintext" id="dsp-totalpallets" value="0" disabled>
                                </td>
                                <td>
                                    <input type="text" class="form-control-plaintext" id="dsp-totalagente" value="0" disabled>
                                </td>
                                <td>
                                    <input type="text" class="form-control-plaintext" id="dsp-totalhonorarios" value="0" disabled>
                                </td>
                                <td>
                                    <input type="text" class="form-control-plaintext" id="dsp-iva" value="0" disabled>
                                </td>
                                <td>
                                    <input type="text" class="form-control-plaintext" id="dsp-total" value="0" disabled>
                                </td>
                            </tr>
                        </tbody>
                    </table -->
                </div>
            </div>
            <div class="card-footer d-flex justify-content-end"><button class="btn btn-success" type="button" onclick="procesarhonorarios()">Procesar</button></div>
        </div>
    </div>


</main>

<?php require "includes/footer.php"; ?>
<script>
    window.addEventListener("load", function() { btnprocesarhonorarios(); });
</script>