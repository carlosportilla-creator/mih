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
            </div>
        </div>
    </header> 

    <div class="container-xxl px-4 mt-n10">
        <div class="card mb-4">
            <div class="card-header">Detalle Honorarios</div>
            <input type="hidden" id="indice" value="<?php echo $indice; ?>" >
            <div class="card-body">
                <div class="table-fluid">
                    <table class="table table-bordered small text-truncate" style="width: 100%" id="tablaDetalleHonorarios">
                        <thead>
                            <tr>
                                <th scope="col" style="width: 30px;">#</th>
                                <th scope="col" style="width: 30px;">DUS</th>
                                <th scope="col" style="width: 30px;">Puerto Embarque</th>
                                <th scope="col" style="width: 50px;">Ref. Exportador</th>
                                <th scope="col" style="width: 50px;">Especie</th>
                                <th scope="col" style="width: 50px;">Tarifa</th>
                                <th scope="col" style="width: 50px;">Cajas</th>
                                <th scope="col" style="width: 50px;">Pallets</th>
                                <th scope="col" style="width: 50px;">Agente</th>
                                <th scope="col" style="width: 50px;">Honorarios</th>
                                <th scope="col" style="width: 30px;"><center><input type="checkbox" id="checkAllHonorarios" onchange="toggleSelectAllHonorarios(this)"></center></th>
                                
                        </thead>

                        <tbody>
                           

                        </tbody>
                    </table>
                </div>
               
            </div>

            <div class="row">
            <div class="col-8"></div>
                      <!--div class="col-2">Tarifa</div>
                      <div class="col-2"><input type="text"  class="form-control" id="dsp-tarifa" value="0" disabled></div>
                      <div class="col-8"></div-->
                      <div class="col-2">Total Cajas</div>
                      <div class="col-2"><input type="text"  class="form-control" id="dsp-totalcajas" value="0" disabled></div>
                      <div class="col-8"></div>
                      <div class="col-2">Total Pallets</div>
                      <div class="col-2"><input type="text"  class="form-control" id="dsp-totalpallets" value="0" disabled></div>
                      <div class="col-8"></div>
                      <div class="col-2">Total Agente</div>
                      <div class="col-2"><input type="text"  class="form-control" id="dsp-totalagente" value="0" disabled></div>

                      <div class="col-8"></div>
                      <div class="col-2">Total Honorarios</div>
                      <div class="col-2"><input type="text"  class="form-control" id="dsp-totalhonorarios" value="0" disabled></div>

                      <div class="col-8"></div>
                      <div class="col-2">IVA</div>
                      <div class="col-2"><input type="text"  class="form-control" id="dsp-iva" value="0" disabled></div>

                      <div class="col-8"></div>
                      <div class="col-2">TOTAL</div>
                      <div class="col-2"><input type="text"  class="form-control" id="dsp-total" value="0" disabled></div>
                     

                </div>
        </div>
    </div>

  
</main>

<?php require "includes/footer.php"; ?>

<script>
    window.addEventListener("load", function() { dspdetalle(); });
</script>