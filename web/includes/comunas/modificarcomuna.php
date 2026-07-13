<main>
  <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-xxl px-4">
      <div class="page-header-content">
        <div class="row align-items-center justify-content-between pt-3">
          <div class="col-auto mb-3">
            <h1 class="page-header-title">
              <div class="page-header-icon"> <i data-feather="globe"></i></div>
              Edit Commune: <div id="idDsp"></div>
            </h1>
          </div>
          <div class="col-12 col-xl-auto mb-3">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb bg-transparent small m-0">
                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="comunas">Panel Communes</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Commune</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>
  </header>

  <div class="container-xxl px-4 mt-4">

    <div class="row">
      <div class="col-lg-4 mb-3">
        <div class="px-4 px-sm-0">
          <div class="d-flex justify-content-between">
            <div>
              <h3 class="h5">Edit Region: <span id="idDsp"></span> </h3>

              <p class="mt-1 text-muted">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Quasi voluptatem, sequi velit labore rem asperiores? Consequatur atque beatae molestiae enim esse, porro et a aliquid culpa similique labore alias quas.

              </p>
              <ul>
                <li>Created At: <?php echo $value['fecha']; ?></li>
              </ul>

              <!-- Button trigger modal -->
              <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash-2 me-2">
                  <polyline points="3 6 5 6 21 6"></polyline>
                  <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                  <line x1="10" y1="11" x2="10" y2="17"></line>
                  <line x1="14" y1="11" x2="14" y2="17"></line>
                </svg> Delete
              </button>

              <!-- Modal -->
              <div class="modal fade" id="deleteModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="deleteModalLabel">Delete Alert</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      Está Eliminado (Nombre y ID), <strong>esta acción no tiene retorno</strong>, está seguro?
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancel</button>
                      <button type="button" class="btn btn-danger">Yes! I Understand</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-8 mb-3" id="nav1">
        <div class="card mb-4">
          <div class="card-body">
            <div class="row">
              <div class="col-xl-2 col-sm-3 mb-3">
                <div class="form-group">
                  <label class="small mb-1">Code Aduana</label>
                  <input type="number" class="form-control input-lg" id="modCodigoComuna">
                </div>
              </div>


              <div class="col-xl-10 col-sm-9 mb-3">
                <div class="form-group">
                  <label class="small mb-1">Nombre Comuna</label>
                  <input type="text" class="form-control input-lg" id="modNombreComuna">
                </div>
              </div>

              <div class="col-xl-4 col-sm-6 mb-3">
                <div class="form-group">
                  <label class="small mb-1">Region</label>
                  <select class="form-select" name="modNombreRegion" id="modNombreRegion" onchange="modselectprovincia()">
                    <?php
                    require "includes/regiones/regionesselect.php";
                    ?>
                  </select>

                </div>
              </div>

              <div class="col-xl-4 col-sm-6 mb-3">
                <div class="form-group">
                  <label class="small mb-1">Provincia</label>
                  <select class="form-select" name="modNombreProvincia" id="modNombreProvincia">
                  </select>
                </div>
              </div>

            </div>

            <div class="row">
              <hr>
              <div class="col-xl-4 col-sm-6 form-group mb-3">
                <label class="small mb-1">Created At</label>
                <input type="date" name="fecha" id="fecha" class="form-control form-control-sm" value="<?php echo $value['fecha']; ?>" disabled>
                <div class="invalid-feedback">Error en este Campo</div>
              </div>

              <div class="col-xl-4 col-sm-6 form-group mb-3">
                <label class="small mb-1">Updated At</label>
                <input type="date" name="fecha" id="fecha" class="form-control form-control-sm" value="<?php echo $value['fechamodificacion']; ?>" disabled>
                <div class="invalid-feedback">Error en este Campo</div>
              </div>

              <div class="col-xl-4 col-sm-6 form-group mb-3">
                <label class="small mb-1">Status</label>
                <div class="d-flex flex-row">
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1" checked>
                    <label class="form-check-label" for="inlineRadio1">Active</label>
                  </div>
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2">
                    <label class="form-check-label" for="inlineRadio2">Inactive
                    </label>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="card-footer d-flex justify-content-between">
            <a class="btn btn-outline-dark" href="">Return Back</a>
            <button class="btn btn-success" type="button" onclick="grabarActComuna()">Update</button>
          </div>
        </div>
      </div>
    </div>

  </div>

</main>
