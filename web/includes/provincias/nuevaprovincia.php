<main>
  <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-xxl px-4">
      <div class="page-header-content">
        <div class="row align-items-center justify-content-between pt-3">
          <div class="col-auto mb-3">
            <h1 class="page-header-title">
              <div class="page-header-icon"> <i data-feather="globe"></i></div>
              Create Province <div id="idDsp"></div>
            </h1>
          </div>
          <div class="col-12 col-xl-auto mb-3">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb bg-transparent small m-0">
                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="provincias">Panel Province</a></li>
                <li class="breadcrumb-item active" aria-current="page">Create Province</li>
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
              <h3 class="h5">Edit Province: <span id="idDsp"></span> </h3>
              <p class="mt-1 text-muted">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Quasi voluptatem, sequi velit labore rem asperiores? Consequatur atque beatae molestiae enim esse, porro et a aliquid culpa similique labore alias quas.
              </p>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-8 mb-3" id="nav1">
        <div class="card mb-4">
          <div class="card-body">
            <div class="row">
              <div class="col-xl-3 col-sm-4 form-group mb-3">
                <div class="form-group">
                  <label class="small mb-1">Code Aduana</label>
                  <input type="number" class="form-control input-lg" id="nuevoCodigoProvincia" placeholder="Ingresar Codigo de Provincia" required>
                </div>
              </div>
              <div class="col-xl-5 col-sm-8 form-group mb-3">
                <div class="form-group">
                  <label class="small mb-1">Name</label>

                  <input type="text" class="form-control input-lg" id="nuevoNombreProvincia" placeholder="Ingresar Nombre de provincia" required>
                </div>
              </div>

              <div class="col-xl-4 col-sm-12 form-group mb-3">
                <div class="form-group">
                  <label class="small mb-1">Region</label>
                  <select class="form-select" name="nuevoNombreRegion" id="nuevoNombreRegion">
                    <?php
                    require "includes/regiones/regionesselect.php";
                    ?>
                  </select>
                </div>
              </div>
            </div>
          </div>
          <div class="card-footer d-flex justify-content-between">
            <a class="btn btn-light" href="">Return Back</a>
            <button class="btn btn-primary" type="button" onclick="grabarNuevaProvincia()">Create</button>
          </div>
        </div>
      </div>
    </div>
  </div>

</main>
