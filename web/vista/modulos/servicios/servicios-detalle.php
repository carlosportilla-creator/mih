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

<div>
  <main>
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
      <div class="container-xxl px-4">
        <div class="page-header-content pt-4">
          <div class="row align-items-center justify-content-between">
            <div class="col-xl-8 mt-4">
              <h1 class="page-header-title">
                <div class="page-header-icon"><i data-feather="globe"></i></div>Panel Servicios
              </h1>
              <div class="page-header-subtitle">
                <div class="small">
                  <span class="fw-500 text-white"> <?php echo date("l", time()); ?></span> <?php echo date("j F Y", time()); ?>
                </div>
              </div>
            </div>
            <div class="col-xl-4 mt-4 text-end">
              <a class="btn btn-sm btn-info" href="#" target="_blank">
                <i data-feather="link" class="me-1"></i>Anexo 51
              </a>
              <?php
              if ($auxDspCrear == "1") {
                // echo "<a class='btn btn-sm btn-light text-primary' href='agents-create'><i data-feather='plus' class='me-1'></i>Create Items</a>";
              }
              ?>
            </div>
          </div>
        </div>
      </div>
    </header>
    <div class="container-xxl px-4 mt-n10">
        <input type="hidden" id="indice" value="<?php echo $indice; ?>">
      <div class="card mb-4">
        <div class="card-header">Tabla Servicios</div>
        <div class="card-body">

         
          <hr class="mt-0 mb-4">
         
            <div class="row">
                 <div class="col-12 col-sm-12 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Categoria</label>
                                    <select class="form-select" id="categoria" onchange="actsubcategoria()"></select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                 </div>
                 <div class="col-12 col-sm-12 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Subcategoria</label>
                                    <select class="form-select" id="subcategoria" onchange="actitem()"></select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                 </div>
                 <div class="col-12 col-sm-12 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Item</label>
                                    <select class="form-select" id="item" ></select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                 </div>
                 <div class="col-12 col-sm-12 col-md-4 col-xl-12 "> 
                    
                        <button class="btn btn-primary btn-block" onclick="agregaritem()">Agregar ITEM</button>
                  
                </div>
                  <div class="col-12"><br>
              <div class="col-12">

                <div class="table-fluid">
                  <table class="table table-bordered small " style="width: 100%" id="table_servicios">
                    <thead>
                      <tr>
                        <th scope="col" id="id">ITEM</th>
                        <th scope="col">CATEGORIA</th>
                        <th scope="col">SUBCATEGORIA</th>
                        <th scope="col" class="no-sort" id="action">Actions</th>
                      </tr>
                    </thead>

                    <tbody id="tb">

                    </tbody>

                  </table>

                </div>
              </div>
            </div>
         
   
        </div>
      </div>
    </div>
  </main>
</div>
<input type="hidden" id="modId">
<script> window.addEventListener('load', function() { cargaServiciosDetalle(); }); </script>
<?php require 'includes/footer.php'; ?>