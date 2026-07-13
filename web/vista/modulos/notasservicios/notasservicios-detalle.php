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
                        <h1 class="page-header-title"><div class="page-header-icon"><i data-feather="briefcase"></i></div>Panel Nota Servicios</h1>
                        <div class="page-header-subtitle"><div class="small"><span class="fw-500 text-white"> <?php echo date('l', time()); ?></span> <?php echo date('j F Y', time()); ?></div></div>
                    </div>
                    <div class="col-xl-4 mt-4 text-end"> 
                    <a class="btn btn-sm btn-light text-primary" onclick="btnprocesarnota()"><i data-feather="plus" class="me-1"></i>Procesar Nota de Cobro </a>
                    </div>
                </div>
            </div>
        </div>
    </header> 
 
    <div class="container-xxl px-4 mt-n10">
        <div class="card mb-4">
            <div class="card-header">
            <div class="d-flex justify-content-between">
                    <span>Detalle Nota Servicios</span>
                    <div class="text-dark small" id="dspinfo"></div>
                </div>
             </div>   
         
            <input type="hidden" id="indice" value="<?php echo $indice; ?>" >
            <input type="hidden" id="auxtotal">
            <div class="card-body">
              <div class="table-fluid">
                  <table class="table table-bordered small " style="width: 100%" id="table_servicios">
                    <thead>
                      <tr>
                         <th scope="col" class="no-sort" id="action">#</th>
                         <th scope="col" class="no-sort" id="action">#</th>
                         <th scope="col" id="id">ITEM</th>
                         <th scope="col">CATEGORIA</th>
                         <th scope="col">SUBCATEGORIA</th>
                         <th scope="col">PRECIO</th>
                      </tr>
                    </thead>

                    <tbody id="tb">

                    </tbody>

                  </table>

                </div>
                
            </div>

             <div class="row">
                      <div class="col-6"></div>
                      <div class="col-2">Total </div>
                      <div class="col-2"><input type="text"  class="form-control" id="dsp-total" value="0" disabled></div>
                      <div class="col-2"></div>
                      <div class="col-12"><br><br><br></div>
             </div>

           
        </div>
    </div>

  
</main>

<?php require "includes/footer.php"; ?>

<script>
    window.addEventListener("load", function() { cargaServiciosDetalle(); });
</script>