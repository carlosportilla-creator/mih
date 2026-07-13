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
                             Panel Memo Detalle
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
                     <span>Tabla Detalle Honorarios</span>
                     <div class="text-dark small">
                         <span>OT: <?php echo $indice; ?></span> | <span>Manifiesto: <?php echo $dos; ?></span> | <span id="nombrepuerto">Puerto Embarque: </span> | <span id="nombrenave">Nave: </span>
                     </div>
                 </div>
             </div>
             <input type="hidden" id="indice" value="<?php echo $indice; ?>">
             <input type="hidden" id="estadodolar">
             <div class="card-body">
                 <div class="table-responsive" id="tablaDetalleHonorariosDspX1">
                     <table class="table table-bordered table-striped small text-truncate" style="width: 30%" id="tablaFacturas">
                         <thead>
                             <tr>
                                 <th scope="col" style="width: 10px;">FACTURA</th>
                                 <th scope="col" style="width: 30px;">VALOR</th>
                                 <th scope="col" style="width: 10px;" class="no-sort">Actions</th>
                             </tr>
                         </thead>
                         <tbody></tbody>
                     </table>
                 </div>
                 <div class="table-responsive" id="tablaDetalleHonorariosDspX2">
                     <table class="table table-bordered table-striped small text-truncate" style="width: 30%" id="tablaNotas">
                         <thead>
                             <tr>
                                 <th scope="col" style="width: 10px;">NOTA COBRO</th>
                                 <th scope="col" style="width: 10px;">VALOR</th>
                                 <th scope="col" style="width: 10px;" class="no-sort">Actions</th>
                             </tr>
                         </thead>
                         <tbody></tbody>
                     </table>
                 </div>

                 <div class="col-12">
                     <div class="row justify-content-end">
                         <!-- <div class="col-12 col-sm-12 col-md-8 col-lg-8 col-xl-8">
                                <label for="detalle" class="form-label">Detalle de Operacion a liquidar:</label>
                                <textarea class="form-control" id="dsp-detalle" rows="16" placeholder=""></textarea>
                            </div> -->
                         <!--div class="col-2">Tarifa</div>
                      <div class="col-2"><input type="text"  class="form-control" id="dsp-tarifa" value="0" disabled></div>
                      <div class="col-8"></div-->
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
                     <button class="btn btn-outline-dark" onclick="window.location.href='memo'">
                         <i data-feather="arrow-left" class="me-2"></i> Return Back
                     </button>
                     <button class="btn btn-danger" type="button" onclick="btnRevertirMemo()">
                         <i data-feather="x-circle" class="me-1"></i>Revertir Memo
                     </button>
                 </div>
                 <div class="d-flex gap-2">
                     <button class="btn btn-success" type="button" onclick="descargarExcelMemo()">
                         <i data-feather="download" class="me-1"></i>Descargar Excel
                     </button>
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
         <div id="impdet2"></div>
     </div>

 </main>

 <script>
     window.addEventListener("load", function() {
         dspdetalle();
     });
 </script>

 <?php require "includes/footer.php"; ?>