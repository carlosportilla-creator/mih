 <?php
    require 'includes/detacceso.php';
    require 'includes/header.php';
    require "includes/fecha_espanol.php";
    ?>
 <main>
     <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
         <div class="container-xxl px-4">
             <div class="page-header-content pt-4 pb-2">
                 <div class="row align-items-center justify-content-between">
                     <div class="col-xl-8 mt-4">
                         <h1 class="page-header-title">
                             <div class="page-header-icon">
                                 <i data-feather="dollar-sign"></i>
                             </div>
                             Control de Solicitudes de Pago
                         </h1>
                         <div class="page-header-subtitle">
                             <div class="small">
                                 <span class="fw-500 text-white"> <?php echo diaEspanol(); ?></span> <?php echo fechaSolo(); ?>
                             </div>
                         </div>
                     </div>
                     <div class="col-xl-4 mt-4 text-end">
                         <div class="row gx-2 justify-content-end">
                             <div class="col-auto">
                                 <input type="date" class="form-control form-control-sm" id="fechaInicio" placeholder="Fecha Inicio">
                             </div>
                             <div class="col-auto text-white mt-1">al</div>
                             <div class="col-auto">
                                 <input type="date" class="form-control form-control-sm" id="fechaFin" placeholder="Fecha Fin">
                             </div>
                             <div class="col-auto">
                                 <button type="button" class="btn btn-yellow btn-sm text-black" onclick="ControlSolicitudesPagoImpoModule.cargarSolicitudes()">
                                     <i data-feather="refresh-cw"></i>
                                 </button>
                             </div>

                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </header>

     <div class="container-xxl px-4 mt-n10">
         <!-- Panel de filtros -->
         <div class="card mb-4 d-none">
             <div class="card-body">
                 <div class="row align-items-center">
                     <div class="col-12 col-md-6">
                         <div class="input-group input-group-sm">
                             <span class="input-group-text"><i data-feather="search"></i></span>
                             <input type="text" class="form-control" id="busquedaGlobal" placeholder="Buscar en todas las columnas...">
                             <button class="btn btn-outline-secondary" type="button" onclick="ControlSolicitudesPagoImpoModule.limpiarBusquedaGlobal()">
                                 <i data-feather="x"></i>
                             </button>
                         </div>
                     </div>
                     <div class="col-12 col-md-6 mt-3 mt-md-0">
                         <div class="alert alert-info alert-sm mb-0 py-2" role="alert">
                             <i data-feather="info" class="me-1" style="width: 14px; height: 14px;"></i>
                             <strong>Registros:</strong>
                             <span id="registrosFiltrados">0</span> de <span id="registrosTotales">0</span> visibles
                         </div>
                     </div>
                 </div>
             </div>
         </div>

         <div class="card mb-4">
             <div class="card-header d-flex justify-content-between align-items-center">
                 <span>Solicitudes de Pago</span>
                 <span>
                     <button type="button" class="btn btn-blue btn-sm text-white" onclick="ControlSolicitudesPagoImpoModule.exportarExcel()" title="Descargar Reporte Excel">
                         <i data-feather="file-text" class="me-2"></i>Reporte Solicitudes de Pago
                     </button>

                     <?php if (isset($_SESSION["rol"]) && $_SESSION["rol"] == "1"): ?>

                     <?php endif; ?>
                 </span>
             </div>
             <div class="card-body">
                 <div class="table-responsive">
                     <div class="table-responsive">
                         <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaControlSolicitudesPagoImpo">
                             <thead>
                                 <tr>
                                     <th scope="col">ID</th>
                                     <th scope="col">BOOKING</th>
                                     <th scope="col">CLIENTE</th>
                                     <th scope="col">RUT</th>
                                     <th scope="col">NAVE</th>
                                     <th scope="col">SERVICIO</th>
                                     <th scope="col">CANTIDAD</th>
                                     <th scope="col">MONTO</th>
                                     <th scope="col">ESTADO</th>
                                     <th scope="col">FECHA</th>
                                     <th scope="col" class="no-sort">Actions</th>
                                 </tr>
                             </thead>

                             <tbody></tbody>
                         </table>
                     </div>
                 </div>
             </div>
         </div>
 </main>

 <?php require 'includes/footer.php'; ?>
 <script src="assets/js/xlsx.full.min.js"></script>