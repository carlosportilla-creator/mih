 <?php

    require 'includes/detacceso.php';
    require 'includes/header.php';

    $url = $_SERVER["REQUEST_URI"];
    $largo = strlen($url);
    $pos = strripos($url, "-");
    $aux = $largo - $pos;
    $rest = substr($url, $pos + 1, $aux);
    $indice =  $rest;

    ?> 
 <main>
     <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
         <div class="container-xxl px-4">
             <div class="page-header-content">
                 <div class="row align-items-center justify-content-between pt-3">
                     <div class="col-auto mb-3">
                         <h1 class="page-header-title"> <div class="page-header-icon"><i data-feather="globe"></i></div>Crear Solicitud    </h1>
                     </div>
                     <div class="col-12 col-xl-auto mb-3">
                         <nav aria-label="breadcrumb">
                             <ol class="breadcrumb bg-transparent small m-0">
                                 <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                 <li class="breadcrumb-item"><a href=''>Panel Solicitudes  Detalle</a></li>
                                 <li class="breadcrumb-item active" aria-current="page">Crear Solicitud </li>
                             </ol>
                         </nav>
                     </div>
                 </div>
             </div>
         </div>
     </header>
     <input type="hidden" id="indice" value="<?php echo $indice; ?>">
      <input type="hidden" id="idcliente" >
     <div class="container-xxl px-4 mt-4">
         <div class="card mb-3">
             <div class="card-body">
                 <div class="row gx-3">
                     <!-- Instructivo -->
                      <input type="hidden" class="form-control" id="monto" value="0" disabled>
                     <div class="col-12 col-sm-6 col-md-2 col-xl-2">
                         <div class="form-group mb-3">
                             <label class="small mb-1 is-required">Instructivo</label>
                             <select class="form-select" id="instructivo" onchange="actconbooking()"></select>
                             <small class="invalid-feedback">Error en este Campo</small>
                         </div>
                     </div>
                     <!-- Booking -->
                     <div class="col-12 col-sm-6 col-md-2 col-xl-2">
                         <div class="form-group mb-3">
                             <label class="small mb-1 is-required">Booking</label>
                             <select class="form-select" id="booking" disabled></select>
                             <small class="invalid-feedback">Error en este Campo</small>
                         </div>
                     </div>
                     <!-- Nro OT -->
                     <div class="col-12 col-sm-12 col-md-2 col-xl-2">
                         <div class="form-group mb-3">
                             <label class="small mb-1 is-required">Nro OT</label>
                             <input type="text" class="form-control" id="ot" disabled>
                             <small class="invalid-feedback">Error en este Campo</small>
                         </div>
                     </div>
                                        
                     <!-- Nave -->
                     <div class="col-12 col-sm-12 col-md-6 col-xl-3">
                         <div class="form-group mb-3">
                             <label class="small mb-1 is-required">Nave</label>
                             <input type="text" class="form-control" id="motonave" aria-label="Motonave" aria-describedby="addon-wrapping" disabled>
                         </div>
                     </div>
                     <!-- Cliente -->
                     <div class="col-12 col-sm-12 col-md-6 col-xl-3">
                         <div class="form-group mb-3">
                             <label class="small mb-1 is-required">Cliente</label>
                             <input type="text" class="form-control" id="cliente" aria-label="Cliente" aria-describedby="addon-wrapping" disabled>
                         </div>
                     </div>
                   
                   
                   
                     <div class="col-12 col-sm-12 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Servicio Categoria</label>
                                    <select class="form-select" id="categoria" onchange="actsubcategoria()"></select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                     </div>
                     <div class="col-12 col-sm-12 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Servicio Subcategoria</label>
                                    <select class="form-select" id="subcategoria" onchange="actitem()"></select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                     </div>
                     <div class="col-12 col-sm-12 col-md-4 col-xl-4">
                                <div class="form-group mb-3"> 
                                    <label class="small mb-1 is-required">Servicio Item</label>
                                    <select class="form-select" id="item" onchange="validaritem()"></select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                     </div>
                     <div class="col-12 col-sm-12 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Tipo</label>
                                    <select class="form-select" id="itemfacturable" disabled>
                                         <option value="0" >S/I</option>
                                         <option value="1" >FACTURABLE</option>
                                         <option value="2" >NO FACTURABLE</option>

                                    </select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                     </div>

                     <div class="col-12">
                         <div class="form-group mb-3">
                             <label class="small mb-1 ">Notas</label>
                             <textarea rows="3" class="form-control" style="width: 100%; box-sizing: border-box;" id="notas"></textarea>
                             <small class="invalid-feedback">Error en este Campo</small>
                         </div>
                     </div>
                 </div>
             </div>
             <div class="card-footer d-flex justify-content-between">
                 <a class="btn btn-outline-dark" href=''>Return Back</a>
                 <button class="btn btn-dark" type="button" onclick="grabarSolicitudDetalle(); ">Crear Solicitud </button>
             </div>
         </div>
     </div>
 </main>
 <script>
     window.addEventListener("load", function() {  cargaSolicitudescreate(); });
 </script>
