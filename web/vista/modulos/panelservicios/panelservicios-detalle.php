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
                              Panel Solicitudes Servicio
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


      <input type="hidden" id="indice" value="<?php echo $indice; ?>">
      <input type="hidden" id="ot">
      <input type="hidden" id="cliente">
      <div class="container-xxl px-4 mt-n10">
          <div class="card mb-4">
              <div class="card-header">Panel Certificados</div>
              <div class="card-body">
                  <div class="table-responsive">
                      <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaPanelServiciosDetalle">
                          <thead>
                              <tr>
                                  <th scope="col" class="no-sort" style="width: 30px;">#</th>
                                  <th scope="col" style="width: 30px;">ID</th>
                                  <th scope="col" style="width: 30px;">OT</th>
                                  <th scope="col">Instructivo</th>
                                  <th scope="col" style="width: 30px;">Cliente</th>
                                  <th scope="col" style="width: 30px;">Motonave</th>
                                  <th scope="col" style="width: 30px;">ITEM</th>
                                  <th scope="col" style="width: 30px;">TIPO</th>
                                  <th scope="col" class="no-sort" style="width: 30px;">Actions</th>
                              </tr>
                          </thead>
                          <tbody></tbody>
                      </table>
                  </div>
              </div>
              <div class="card-footer d-flex justify-content-between">
                  <div class="d-flex gap-2">
                      <a class="btn btn-outline-dark" href="panelservicios">Return Back</a>
                  </div>
                  <div class="d-flex gap-2">
                      <button class="btn btn-success" id="btnprocesar" type="button" onclick="procesar()">Procesar Servicios</button>
                  </div>
              </div>
          </div>
      </div>
  </main>

  <div class="modal fade" id="liquidarModal" tabindex="-1" aria-labelledby="detalleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-xl">
          <div class="modal-content">
              <header class="modal-header">
                  <h5 class="modal-title" id="observacionModalLabel">PROCESAR</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </header>
              <div class="modal-body">
                  <div class="row">

                      <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                          <div class="form-group mb-3">
                              <label class="small mb-1">FACTURA</label>
                              <input type="text" class="form-control" id="dspfactura">
                          </div>
                      </div>
                      <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                          <div class="form-group mb-3">
                              <label class="small mb-1">DOLAR</label>
                              <input type="text" class="form-control" id="dspdolar">
                          </div>
                      </div>
                  </div>
              </div>
              <footer class="modal-footer d-block">
                  <div class="d-flex justify-content-between">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                      <button class="btn btn-dark" type="button" onclick="procesarservicios()">GRABAR</button>
                  </div>
              </footer>
          </div>
      </div>
  </div>

  <script>
      window.addEventListener("load", function() {
          cargasolicitudesdetalle();
      });
  </script>
  <?php require "includes/footer.php"; ?>