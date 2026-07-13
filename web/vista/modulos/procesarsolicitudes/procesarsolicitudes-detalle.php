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
                             Panel Solicitudes de Pago Detalle
                         </h1>
                         <div class="page-header-subtitle">
                             <div class="small">
                                 <span class="fw-500 text-white"> <?php echo date('l', time()); ?></span> <?php echo date('j F Y', time()); ?>
                             </div>
                         </div>
                     </div>
                     <div class="col-xl-4 mt-4 text-end">

                         <?php
                            $auxDspCrear = "1";
                            if ($auxDspCrear == "1") : ?>
                             <a class="btn btn-sm btn-light" onclick="btnNuevoSolicitudpago(<?php echo $indice; ?>)">
                                 <i data-feather="plus" class="me-1"></i>Crear Solicitud de Pago
                             </a>
                         <?php endif; ?>

                     </div>
                 </div>
             </div>
         </div>
     </header>

 
     <input type="hidden" id="indice" value="<?php echo $indice; ?>">
     <div class="container-xxl px-4 mt-n10">
         <div class="card mb-4">
             <div class="card-header">Tabla Ordenes de Trabajo - Solicitudes de Pago</div>
             <div class="card-body">
                 <div class="table-responsive">
                     <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaSolPagoDetalle">
                         <thead>
                             <tr>
                                 <th scope="col" style="width: 30px;">#</th>
                                 <th scope="col" style="width: 30px;">ID</th>
                                 <th scope="col" style="width: 30px;">OT</th>
                                 <th scope="col">Cliente</th>
                                 <th scope="col" style="width: 30px;">Booking</th>
                                 <th scope="col" style="width: 30px;">Cantidad</th>
                                 <th scope="col" style="width: 30px;">Monto</th>

                             </tr>
                         </thead>

                         <tbody>

                         </tbody>
                     </table>

                 </div>
             </div>
             <div class="card-footer d-flex justify-content-end">
                 <button class="btn btn-success" type="button" onclick="procesar()" id="btnprocesar">Procesar Solicitudes</button>
             </div>
         </div>
     </div>
 </main>

 <script>
     window.addEventListener("load", function() {
         cargasolicitudesdepagodetalle();
     });
 </script>
 <?php require "includes/footer.php"; ?>