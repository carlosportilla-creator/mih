<main>
  <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-xxl px-4">
      <div class="page-header-content">
        <div class="row align-items-center justify-content-between pt-3">
          <div class="col-auto mb-3">
            <h1 class="page-header-title">
              <div class="page-header-icon"> <i data-feather="users"></i></div>
              Crear Via Transporte
            </h1>
          </div>
          <div class="col-12 col-xl-auto mb-3">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb bg-transparent small m-0">
                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="viatransporte">Vias Transportes</a></li>
                <li class="breadcrumb-item active" aria-current="page">Crear Via Transporte</li>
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
              <h3 class="h5">Crear Via Transporte</h3>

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

              <div class="col-8">
                <div class="form-group">
                  <label class="form-label">Nombre:</label>
                  <input type="text" class="form-control input-lg" id="nuevoNombreViat" placeholder="Ingresar Nombre " required>
                  <div class="invalid-feedback">Error en este Campo</div>
                </div>
              </div>

              <div class="col-4">
                <div class="form-group">
                  <label class="form-label">Codigo Aduana:</label>
                  <input type="text" class="form-control input-lg" id="nuevoCodigoViat" placeholder="Ingresar Codigo" required>
                  <div class="invalid-feedback">Error en este Campo</div>
                </div>
              </div>
            </div>
          </div>
          <footer class="card-footer d-flex justify-content-between">
            <a class="btn btn-outline-dark" href="">Return Back</a>
            <button class="btn btn-dark" type="button" onclick="grabarNuevoViat()">Crear</button>
          </footer>
        </div>
      </div>
    </div>

  </div>
</main>
