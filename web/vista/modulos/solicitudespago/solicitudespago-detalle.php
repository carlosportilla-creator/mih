 <?php
    require "includes/detacceso.php";
    require "includes/header.php";
    require "includes/fecha_espanol.php";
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
                             Panel Solicitudes de Pago OT <?php echo $indice; ?>
                         </h1>
                         <div class="page-header-subtitle">
                             <div class="small">
                                 <span class="fw-500 text-white"> <?php echo diaEspanol(); ?></span> <?php echo fechaSolo(); ?>
                             </div>
                         </div>
                     </div>
                     <div class="col-xl-4 mt-4 text-end">
                         <!-- Boton regresar -->
                         <a class="btn btn-outline-light btn-sm" href="solicitudespago"><i data-feather="arrow-left" class="me-1"></i>Regresar</a>

                         <?php
                            $auxDspCrear = "1";
                            if ($auxDspCrear == "1") : ?>
                             <a class="btn btn-sm btn-light" onclick="btnNuevoSolicitudpago(<?php echo $indice; ?>)">
                                 <i data-feather="plus" class="me-1"></i>Crear Solicitud de Pago
                             </a>
                         <?php endif; ?>

                     </div>
                 </div>
                 <nav class="mt-3 rounded" aria-label="breadcrumb">
                     <ol class="breadcrumb px-3 py-2 rounded mb-0">
                         <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                         <li class="breadcrumb-item"><a href="ordentrabajo">Panel OTs</a></li>
                         <li class="breadcrumb-item"><a href="ordentrabajo-update-<?php echo $indice; ?>">OT: <?php echo $indice; ?></a></li>
                         <li class="breadcrumb-item"><a href="solicitudespago">Generar Solicitudes de Pago</a></li>
                         <li class="breadcrumb-item active" aria-current="page">Panel SPs OT: <?php echo $indice; ?></li>
                     </ol>
                 </nav>
             </div>
         </div>
     </header>


     <input type="hidden" id="indice" value="<?php echo $indice; ?>">
     <div class="container-xxl px-4 mt-n10">
         <div class="card mb-4">
             <div class="card-header">Panel Solicitudes de Pago por Orden de Trabajo: <?php echo $indice; ?> | Nave: <?php echo $cliente ?? ''; ?></div>
             <div class="card-body">
                 <div class="table-responsive">
                     <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaSolicitudesPagoDetalle">
                         <thead class="bg-light">
                             <tr>
                                 <th scope="col" style="width: 10px;">ID SP</th>
                                 <th scope="col">Cliente</th>
                                 <th scope="col" style="width: 50px;">Broker</th>
                                 <th scope="col" style="width: 30px;">Booking</th>
                                 <th scope="col" style="width: 10px;">Cantidad</th>
                                 <th scope="col" style="width: 10px;">Monto</th>
                                 <th scope="col" style="width: 10px;">Estado</th>
                                 <th scope="col" class="no-sort" style="width: 30px;">Actions</th>
                             </tr>
                         </thead>

                         <tbody>

                         </tbody>
                     </table>
                 </div>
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